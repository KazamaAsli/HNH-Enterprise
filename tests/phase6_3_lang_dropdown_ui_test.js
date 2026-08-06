'use strict';

/**
 * HNH Phase 6.3 — Language dropdown + login branding UI test (headless Chrome CDP).
 *
 * Verifies:
 *   - Login page brand logo renders (no broken image), title is "HNH Enterprise ERP"
 *   - After login, the navbar language button shows a plain label (no flag emoji)
 *   - The language dropdown contains exactly "English" and "Bahasa Indonesia"
 *     (no flag emojis, no "GB"/"ID"/"EN" letter codes)
 */

const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');

const root = path.resolve(__dirname, '..');
const runtimeDir = path.join(root, '.tmp-phase63', `chrome-profile-${process.pid}`);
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

const results = { pass: 0, fail: 0, failures: [], javascriptErrors: [], langOptions: [], langButton: '' };

function check(condition, label) {
    if (condition) {
        results.pass++;
        console.log(`PASS: ${label}`);
    } else {
        results.fail++;
        results.failures.push(label);
        console.log(`FAIL: ${label}`);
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
        browser.on('exit', (code) => this.rejectPending(new Error(`Chrome exited unexpectedly (${code}).`)));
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

    send(method, params = {}, useSession = true) {
        const id = this.nextId++;
        const command = { id, method, params };
        if (useSession && this.sessionId) command.sessionId = this.sessionId;
        const response = new Promise((resolve, reject) => this.pending.set(id, { resolve, reject }));
        this.input.write(Buffer.concat([Buffer.from(JSON.stringify(command), 'utf8'), Buffer.from([0])]));
        return response;
    }

    on(method, listener) {
        const listeners = this.listeners.get(method) || [];
        listeners.push(listener);
        this.listeners.set(method, listeners);
    }

    waitFor(method, timeout = 15000) {
        return new Promise((resolve, reject) => {
            const timer = setTimeout(() => reject(new Error(`Timed out waiting for ${method}`)), timeout);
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
        `--user-data-dir=${runtimeDir}`, '--window-size=1440,1100', 'about:blank',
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
            const message = d?.exception?.description || d?.text || 'Uncaught exception';
            const url = d?.url ? ` @${d.url}:${d.lineNumber}` : '';
            results.javascriptErrors.push(`[${pageLabel}] ${message.split('\n')[0]}${url}`);
        });
        client.on('Runtime.consoleAPICalled', (params) => {
            if (params.type === 'error') {
                const text = (params.args || []).map((a) => a.value !== undefined ? String(a.value) : a.description || '').join(' ');
                if (text) results.javascriptErrors.push(`[${pageLabel}] console.error: ${text.split('\n')[0]}`);
            }
        });

        async function navigate(url) {
            pageLabel = url.split('/').pop() || url;
            const loaded = client.waitFor('Page.loadEventFired');
            await client.send('Page.navigate', { url });
            await loaded;
            await delay(1200);
        }

        async function evaluate(expression) {
            const response = await client.send('Runtime.evaluate', { expression, awaitPromise: true, returnByValue: true });
            if (response.exceptionDetails) throw new Error(response.exceptionDetails.text || 'Evaluation failed.');
            return response.result ? response.result.value : undefined;
        }

        /* ---------------- 1. Login page branding ---------------- */
        await navigate(`${baseUrl}/Authentication/index`);

        const title = await evaluate('document.title');
        check(/HNH Enterprise ERP/.test(title), `Login page title = "${title}"`);

        const loginLogo = await evaluate(`(() => {
            const img = document.querySelector('.auth-left-logo img');
            if (!img) return { found: false };
            return {
                found: true,
                loaded: img.complete && img.naturalWidth > 0,
                src: img.getAttribute('src')
            };
        })()`);
        check(loginLogo && loginLogo.found, 'Login page has brand logo element');
        check(loginLogo && loginLogo.loaded, 'Login brand logo loads (no 404)');
        // The whitelabel override (DB) may point at images/<hash>.png — Phase 6.2
        // replaced that seeded file with the new brand, so BOTH paths are official.
        check(loginLogo && (/logo-main\.png/.test(loginLogo.src) || /\/images\//.test(loginLogo.src)), `Login logo src is an official brand file (${loginLogo && loginLogo.src})`);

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
        check(!/Authentication\/index/i.test(loggedInUrl), 'Login succeeded');
        if (/Authentication\/index/i.test(loggedInUrl)) {
            console.error('Login failed — aborting.');
            return;
        }

        /* ---------------- 3. Language dropdown (navbar) ---------------- */
        await navigate(`${baseUrl}/Dashboard/dashboard`);

        const buttonText = await evaluate(`(() => {
            const btn = document.querySelector('.admin-language-button');
            if (!btn) return '';
            return btn.textContent.replace(/\\s+/g, ' ').trim();
        })()`);
        results.langButton = buttonText;
        check(buttonText.length > 0, `Language button shows a label ("${buttonText}")`);
        check(!/[🇬🇧🇮🇩]/.test(buttonText), `Language button has no flag emoji (got "${buttonText}")`);
        check(!/\b(GB|ID|EN)\b/i.test(buttonText), `Language button has no GB/ID/EN letter codes (got "${buttonText}")`);

        await evaluate(`(() => {
            const btn = document.querySelector('.admin-language-button');
            if (btn) btn.click();
            return true;
        })()`);
        await delay(500);

        const options = await evaluate(`(() => {
            const items = Array.from(document.querySelectorAll('.lang-dropdown-menu li a span'));
            return items.map((el) => el.textContent.trim());
        })()`);
        results.langOptions = options;
        check(options.length === 2, `Dropdown has exactly 2 options (${options.length}: ${JSON.stringify(options)})`);
        check(options.indexOf('English') !== -1, 'Dropdown contains "English"');
        check(options.indexOf('Bahasa Indonesia') !== -1, 'Dropdown contains "Bahasa Indonesia"');
        const allClean = options.every((label) =>
            !/[🇬🇧🇮🇩]/.test(label) && !/\b(GB|ID|EN)\b/i.test(label)
        );
        check(allClean, 'All dropdown options are plain labels (no flags / GB / ID / EN)');

        /* ---------------- 4. Summary ---------------- */
        check(results.javascriptErrors.length === 0, `No JavaScript console errors (${results.javascriptErrors.length})`);

        process.stdout.write(JSON.stringify({
            pass: results.pass,
            fail: results.fail,
            failures: results.failures,
            langButton: results.langButton,
            langOptions: results.langOptions,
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
            // Windows file handles may briefly be held by Chrome — ignore.
        }
    }
}

main().catch((error) => {
    console.error(error.stack || error.message);
    process.exitCode = 1;
});
