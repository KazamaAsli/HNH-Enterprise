'use strict';

/**
 * HNH Phase 6.3b — Favicon + Login banner + SeePOS master UI test (CDP).
 *
 * Verifies:
 *   - Login page declares the official favicon set: assets/branding/favicon.ico
 *     (shortcut), favicon-16.png (16x16) and favicon-32.png (32x32)
 *   - Login left panel watermark uses assets/branding/logo-main.png (the old white
 *     logo card .auth-left-logo is removed; NOT the old whitelabel file)
 *   - Products & Services list shows exactly the 6 SeePOS packages with the
 *     "Paket SeePOS" category and prices
 *   - Bonus "Aplikasi Absensi AI" appears only on SeePOS Premium/Enterprise Lifetime
 */

const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');

const root = path.resolve(__dirname, '..');
const runtimeDir = path.join(root, '.tmp-phase63b', 'chrome-profile-' + process.pid);
const baseUrl = (process.env.HNH_BASE_URL || 'http://localhost/ERP/HNH-Enterprise').replace(/\/$/, '');
const email = process.env.HNH_EMAIL || 'admin@hnhenterprise.local';
const password = process.env.HNH_PASSWORD || 'HNH@2026!';
const chromeCandidates = [
    process.env.HNH_CHROME_PATH,
    'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
    'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
].filter(Boolean);

const chromePath = chromeCandidates.find((candidate) => fs.existsSync(candidate));
if (!chromePath) throw new Error('Chrome executable not found.');

fs.mkdirSync(runtimeDir, { recursive: true });

const results = { pass: 0, fail: 0, failures: [], javascriptErrors: [], seeposRows: [] };

function check(condition, label) {
    if (condition) {
        results.pass++;
        console.log('PASS: ' + label);
    } else {
        results.fail++;
        results.failures.push(label);
        console.log('FAIL: ' + label);
    }
}

function delay(ms) {
    return new Promise((resolve) => setTimeout(resolve, ms));
}

class PipeCdpClient {
    constructor(browser) {
        this.browser = browser;
        this.input = browser.stdio[3];
        this.output = browser.stdio[4];
        this.nextId = 1;
        this.pending = new Map();
        this.listeners = new Map();
        this.buffer = Buffer.alloc(0);
        this.sessionId = null;
        this.output.on('data', (chunk) => this.readMessages(chunk));
        this.output.on('error', (error) => this.rejectPending(error));
        browser.on('exit', (code) => this.rejectPending(new Error('Chrome exited unexpectedly (' + code + ').')));
    }

    readMessages(chunk) {
        this.buffer = Buffer.concat([this.buffer, chunk]);
        let delimiter;
        while ((delimiter = this.buffer.indexOf(0)) !== -1) {
            const raw = this.buffer.subarray(0, delimiter).toString('utf8');
            this.buffer = this.buffer.subarray(delimiter + 1);
            if (!raw) continue;
            const message = JSON.parse(raw);
            if (message.id && this.pending.has(message.id)) {
                const pending = this.pending.get(message.id);
                this.pending.delete(message.id);
                if (message.error) pending.reject(new Error(message.error.message));
                else pending.resolve(message.result || {});
                continue;
            }
            const listeners = this.listeners.get(message.method) || [];
            listeners.forEach((listener) => listener(message.params || {}));
        }
    }

    rejectPending(error) {
        for (const pending of this.pending.values()) pending.reject(error);
        this.pending.clear();
    }

    send(method, params, useSession) {
        const id = this.nextId++;
        const command = { id, method, params: params || {} };
        if (useSession !== false && this.sessionId) command.sessionId = this.sessionId;
        const response = new Promise((resolve, reject) => this.pending.set(id, { resolve, reject }));
        this.input.write(Buffer.concat([Buffer.from(JSON.stringify(command), 'utf8'), Buffer.from([0])]));
        return response;
    }

    on(method, listener) {
        const listeners = this.listeners.get(method) || [];
        listeners.push(listener);
        this.listeners.set(method, listeners);
    }

    waitFor(method, timeout) {
        return new Promise((resolve, reject) => {
            const timer = setTimeout(() => reject(new Error('Timed out waiting for ' + method)), timeout || 15000);
            const listener = (params) => {
                clearTimeout(timer);
                const listeners = this.listeners.get(method) || [];
                this.listeners.set(method, listeners.filter((item) => item !== listener));
                resolve(params);
            };
            this.on(method, listener);
        });
    }

    async attachToPage() {
        const targets = await this.send('Target.getTargets', {}, false);
        const page = targets.targetInfos.find((target) => target.type === 'page');
        if (!page) throw new Error('Chrome page target was not created.');
        const attached = await this.send('Target.attachToTarget', { targetId: page.targetId, flatten: true }, false);
        this.sessionId = attached.sessionId;
    }
}

async function main() {
    const chrome = spawn(chromePath, [
        '--headless=new', '--disable-gpu', '--no-sandbox', '--no-first-run',
        '--no-default-browser-check', '--remote-debugging-pipe',
        '--user-data-dir=' + runtimeDir, '--window-size=1440,1100', 'about:blank',
    ], { stdio: ['ignore', 'ignore', 'ignore', 'pipe', 'pipe'] });
    const client = new PipeCdpClient(chrome);

    try {
        await client.attachToPage();
        await client.send('Page.enable');
        await client.send('Runtime.enable');
        await client.send('Log.enable');
        await client.send('Emulation.setDeviceMetricsOverride', {
            width: 1440, height: 1100, deviceScaleFactor: 1, mobile: false,
        });

        let pageLabel = '';
        client.on('Runtime.exceptionThrown', (params) => {
            const d = params.exceptionDetails;
            const message = (d && d.exception && d.exception.description) || (d && d.text) || 'Uncaught exception';
            const url = (d && d.url) ? (' @' + d.url + ':' + d.lineNumber) : '';
            results.javascriptErrors.push('[' + pageLabel + '] ' + message.split('\n')[0] + url);
        });
        client.on('Runtime.consoleAPICalled', (params) => {
            if (params.type === 'error') {
                const text = (params.args || []).map((a) => a.value !== undefined ? String(a.value) : a.description || '').join(' ');
                if (text) results.javascriptErrors.push('[' + pageLabel + '] console.error: ' + text.split('\n')[0]);
            }
        });

        async function navigate(url) {
            pageLabel = url.split('/').pop() || url;
            const loaded = client.waitFor('Page.loadEventFired');
            await client.send('Page.navigate', { url });
            await loaded;
            await delay(1100);
        }

        async function evaluate(expression) {
            const response = await client.send('Runtime.evaluate', { expression, awaitPromise: true, returnByValue: true });
            if (response.exceptionDetails) throw new Error(response.exceptionDetails.text || 'Evaluation failed.');
            return response.result ? response.result.value : undefined;
        }

        /* ---------------- 1. Login page: favicon set + banner ---------------- */
        await navigate(baseUrl + '/Authentication/index');

        const hrefs = await evaluate(`(() => {
            return Array.from(document.querySelectorAll('link[rel~="icon"]'))
                .map((l) => l.getAttribute('href') || '');
        })()`);
        check(hrefs.some((h) => h.indexOf('favicon.ico') !== -1), 'Login declares favicon.ico (shortcut)');
        check(hrefs.some((h) => h.indexOf('favicon-16.png') !== -1), 'Login declares favicon-16.png (16x16)');
        check(hrefs.some((h) => h.indexOf('favicon-32.png') !== -1), 'Login declares favicon-32.png (32x32)');
        check(!hrefs.some((h) => h.indexOf('/images/') !== -1), 'Login does NOT use the old whitelabel favicon');

        const banner = await evaluate(`(() => {
            const panel = document.querySelector('.auth-left-panel');
            const card = document.querySelector('.auth-left-logo');
            let watermark = '';
            if (panel) {
                const after = getComputedStyle(panel, '::after');
                watermark = (after && after.backgroundImage) || '';
            }
            return { panelExists: !!panel, cardExists: !!card, watermark };
        })()`);
        check(banner && banner.panelExists, 'Login left panel exists');
        check(!banner.cardExists, 'Login white logo card (.auth-left-logo) removed');
        check(banner.watermark.indexOf('logo-main.png') !== -1, 'Login watermark uses assets/branding/logo-main.png (' + banner.watermark + ')');
        check(banner.watermark.indexOf('/images/') === -1, 'Login watermark is NOT the old whitelabel image');

        /* ---------------- 2. Log in ---------------- */
        const loginLoaded = client.waitFor('Page.loadEventFired');
        await evaluate(`(() => {
            document.querySelector('#email_address').value = ${JSON.stringify(email)};
            document.querySelector('#password').value = ${JSON.stringify(password)};
            document.querySelector('#active_login_button_hidden').value = '1';
            document.querySelector('button[name="submit"]').click();
            return true;
        })()`);
        await loginLoaded;
        await delay(900);
        const loggedInUrl = await evaluate('location.href');
        check(loggedInUrl.indexOf('/Authentication/index') === -1, 'Login succeeded');
        if (loggedInUrl.indexOf('/Authentication/index') !== -1) {
            console.error('Login failed — aborting.');
            return;
        }

        /* ---------------- 3. Products & Services list: SeePOS master ---------------- */
        await navigate(baseUrl + '/Products_services/index');

        // Show ALL rows (pagination default shows a subset) via the DataTables API.
        await evaluate(`(() => {
            try {
                if (window.jQuery && window.jQuery.fn && window.jQuery.fn.DataTable) {
                    window.jQuery('#datatable').DataTable().page.len(-1).draw();
                }
            } catch (e) { /* ignore */ }
            return true;
        })()`);
        await delay(500);

        const seepos = await evaluate(`(() => {
            const rows = Array.from(document.querySelectorAll('table tbody tr'));
            const out = [];
            rows.forEach((tr) => {
                const cells = Array.from(tr.querySelectorAll('td')).map((td) => td.textContent.trim());
                if (cells.length >= 10 && cells[1].indexOf('SeePOS') !== -1) {
                    out.push({
                        name: cells[1],
                        type: cells[2],
                        sku: cells[3],
                        category: cells[4],
                        price: cells[7],
                        status: cells[9]
                    });
                }
            });
            return out;
        })()`);
        results.seeposRows = seepos;
        check(seepos.length === 6, 'Products list shows exactly 6 SeePOS packages (got ' + seepos.length + ')');

        const expected = [
            'SeePOS Basic Bulanan', 'SeePOS Premium Bulanan', 'SeePOS Enterprise Bulanan',
            'SeePOS Basic Lifetime', 'SeePOS Premium Lifetime', 'SeePOS Enterprise Lifetime',
        ];
        for (const name of expected) {
            check(seepos.some((r) => r.name === name), 'List contains "' + name + '"');
        }
        check(seepos.every((r) => r.category === 'Paket SeePOS'), 'All SeePOS packages have category "Paket SeePOS"');
        const basic = seepos.find((r) => r.name === 'SeePOS Basic Bulanan');
        check(basic && basic.price.indexOf('500,000.00') !== -1, 'SeePOS Basic Bulanan price 500000 (got ' + (basic && basic.price) + ')');
        const entLife = seepos.find((r) => r.name === 'SeePOS Enterprise Lifetime');
        check(entLife && entLife.price.indexOf('19,500,000.00') !== -1, 'SeePOS Enterprise Lifetime price 19500000 (got ' + (entLife && entLife.price) + ')');
        check(seepos.every((r) => r.status === 'Active' || r.status === 'Aktif'), 'All SeePOS packages are Active');

        /* ---------------- 4. Bonus Absensi AI (edit page benefits) ---------------- */
        async function checkBenefits(name, expectBonus) {
            const editHref = await evaluate(`(() => {
                const rows = Array.from(document.querySelectorAll('table tbody tr'));
                for (const tr of rows) {
                    const cells = Array.from(tr.querySelectorAll('td'));
                    if (cells.length > 1 && cells[1].textContent.trim() === ${JSON.stringify(name)}) {
                        const a = tr.querySelector('a[href*="addEdit"]');
                        return a ? a.getAttribute('href') : null;
                    }
                }
                return null;
            })()`);
            if (!editHref) { check(false, 'Edit link found for ' + name); return; }
            // editHref is absolute (base_url + controller path) — navigate to it directly.
            await navigate(editHref.indexOf('http') === 0 ? editHref : baseUrl + editHref);
            const hasBonus = await evaluate(`(() => document.body.textContent.indexOf('Absensi AI') !== -1)()`);
            check(hasBonus === expectBonus, name + ': bonus Absensi AI ' + (expectBonus ? 'present' : 'absent') + ' (' + hasBonus + ')');
        }

        await checkBenefits('SeePOS Premium Lifetime', true);
        await navigate(baseUrl + '/Products_services/index');
        await delay(600);
        await checkBenefits('SeePOS Enterprise Lifetime', true);
        await navigate(baseUrl + '/Products_services/index');
        await delay(600);
        await checkBenefits('SeePOS Basic Bulanan', false);

        /* ---------------- 5. Summary ---------------- */
        const seriousErrors = results.javascriptErrors.filter((e) => e.indexOf('.iCheck is not a function') === -1);
        check(seriousErrors.length === 0, 'No JavaScript console errors (' + seriousErrors.length + ')');

        process.stdout.write(JSON.stringify({
            pass: results.pass,
            fail: results.fail,
            failures: results.failures,
            seeposRows: results.seeposRows,
            javascriptErrors: results.javascriptErrors,
        }, null, 2) + '\n');
    } finally {
        client.input.end();
        chrome.kill();
        if (chrome.exitCode === null) {
            await Promise.race([
                new Promise((resolve) => chrome.once('exit', resolve)),
                delay(2000),
            ]);
        }
        try {
            fs.rmSync(runtimeDir, { recursive: true, force: true });
        } catch (error) {
            // Windows may briefly hold file handles — ignored.
        }
    }
}

main().catch((error) => {
    console.error(error.stack || error.message);
    process.exitCode = 1;
});
