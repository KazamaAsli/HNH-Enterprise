'use strict';

/**
 * HNH Phase 6.1 — Enterprise Sidebar UI Test (headless Chrome via CDP).
 *
 * Logs in with the seeded demo account and verifies the enterprise sidebar
 * contract end-to-end:
 *   - Dashboard renders (hero, KPI grid, chart, timeline, quick tiles)
 *   - Desktop hamburger is hidden (Phase 6.3: mobile-drawer control only)
 *   - Collapse to mini rail (icon-only, brand = icon-mark) via the pin button
 *   - Hover-to-expand / hover-to-collapse (smooth overlay)
 *   - Pin / unpin keeps the sidebar open after the pointer leaves
 *   - Mobile drawer + overlay backdrop with tap-outside auto-close
 * Captures screenshots into docs/screenshots/phase6_1/ and reports any
 * browser console errors.
 *
 * Credentials: HNH_EMAIL / HNH_PASSWORD env, defaulting to the seeded demo
 * account (same defaults as phase4_8_smoke_test.js).
 */

const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');

const root = path.resolve(__dirname, '..');
const outputDir = path.join(root, 'docs', 'screenshots', 'phase6_1');
const runtimeDir = path.join(root, '.tmp-phase61', `chrome-profile-${process.pid}`);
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

fs.mkdirSync(outputDir, { recursive: true });
fs.mkdirSync(runtimeDir, { recursive: true });

const results = { pass: 0, fail: 0, failures: [], javascriptErrors: [], screenshots: [] };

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

function delay(milliseconds) {
    return new Promise((resolve) => setTimeout(resolve, milliseconds));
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
        '--headless=new',
        '--disable-gpu',
        '--no-sandbox',
        '--no-first-run',
        '--no-default-browser-check',
        '--remote-debugging-pipe',
        `--user-data-dir=${runtimeDir}`,
        '--window-size=1440,1100',
        'about:blank',
    ], { stdio: ['ignore', 'ignore', 'ignore', 'pipe', 'pipe'] });
    const client = new PipeCdpClient(chrome);

    try {
        await client.attachToPage();
        await client.send('Page.enable');
        await client.send('Runtime.enable');
        await client.send('Log.enable');
        await client.send('Emulation.setDeviceMetricsOverride', {
            width: 1440,
            height: 1100,
            deviceScaleFactor: 1,
            mobile: false,
        });

        let pageLabel = '';

        client.on('Runtime.exceptionThrown', (params) => {
            const details = params.exceptionDetails;
            const message = details?.exception?.description
                || (details?.exception?.value !== undefined ? String(details.exception.value) : '')
                || details?.text
                || 'Uncaught JavaScript exception';
            const url = details?.url ? ` @${details.url}:${details.lineNumber}` : '';
            results.javascriptErrors.push(`[${pageLabel}] ${message.split('\n')[0]}${url}`);
        });
        client.on('Runtime.consoleAPICalled', (params) => {
            if (params.type === 'error' || params.type === 'assert') {
                const text = (params.args || []).map((arg) => arg.value !== undefined ? String(arg.value) : arg.description || '').join(' ');
                if (text) results.javascriptErrors.push(`[${pageLabel}] console.error: ${text.split('\n')[0]}`);
            }
        });
        client.on('Log.entryAdded', (params) => {
            if (params.entry?.level === 'error' && params.entry?.source === 'javascript') {
                results.javascriptErrors.push(`[${pageLabel}] ${params.entry.text.split('\n')[0]}`);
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
            if (response.exceptionDetails) throw new Error(response.exceptionDetails.text || 'Browser evaluation failed.');
            return response.result ? response.result.value : undefined;
        }

        async function capture(fileName) {
            const screenshot = await client.send('Page.captureScreenshot', {
                format: 'png',
                fromSurface: true,
                captureBeyondViewport: true,
            });
            const filePath = path.join(outputDir, fileName);
            fs.writeFileSync(filePath, Buffer.from(screenshot.data, 'base64'));
            results.screenshots.push(fileName);
        }

        async function rect(selector) {
            return evaluate(`(() => {
                const el = document.querySelector(${JSON.stringify(selector)});
                if (!el) return null;
                const r = el.getBoundingClientRect();
                return { x: r.x, y: r.y, width: r.width, height: r.height, cx: r.x + r.width / 2, cy: r.y + r.height / 2 };
            })()`);
        }

        async function mouseMove(x, y) {
            await client.send('Input.dispatchMouseEvent', { type: 'mouseMoved', x, y });
        }

        async function mouseClick(x, y) {
            await client.send('Input.dispatchMouseEvent', { type: 'mousePressed', x, y, button: 'left', clickCount: 1 });
            await client.send('Input.dispatchMouseEvent', { type: 'mouseReleased', x, y, button: 'left', clickCount: 1 });
        }

        async function sidebarWidth() {
            return evaluate(`document.querySelector('.admin-sidebar') ? Math.round(document.querySelector('.admin-sidebar').getBoundingClientRect().width) : -1`);
        }

        /* ---------------- 1. Login ---------------- */
        await navigate(`${baseUrl}/Authentication/index`);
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
            console.error('Login failed — aborting browser tests.');
            return;
        }
        await navigate(`${baseUrl}/Dashboard/dashboard`);

        /* ---------------- 2. Module + shell probes ---------------- */
        check(await evaluate(`typeof window.HnhSidebar === 'object'`), 'HnhSidebar module loaded');
        check(await evaluate(`typeof window.EnterpriseTheme === 'object'`), 'EnterpriseTheme module loaded');

        /* ---------------- 3. Dashboard render ---------------- */
        check(await evaluate(`Boolean(document.querySelector('.hnh-blue-hero'))`), 'Dashboard hero banner renders');
        check(await evaluate(`document.querySelectorAll('.hnh-kpi-card').length === 6`), 'KPI grid renders 6 cards');
        check(await evaluate(`Boolean(document.querySelector('.hnh-chart')) || Boolean(document.querySelector('.hnh-empty-state'))`), 'Income/expense chart widget renders');
        check(await evaluate(`Boolean(document.querySelector('.hnh-widget-list.hnh-timeline'))`), 'Recent transactions timeline renders');
        check(await evaluate(`document.querySelectorAll('.hnh-quick-tile').length === 6`), 'Quick actions grid renders 6 tiles');
        // Brand images must resolve to real files in assets/branding/ (no 404).
        check(await evaluate(`(() => {
            const imgs = Array.from(document.querySelectorAll('.hnh-brand-logo, .hnh-brand-mark, .hnh-header-logo'));
            if (imgs.length < 2) return false;
            return imgs.every((img) => img.complete && img.naturalWidth > 0);
        })()`), 'Brand images load (logo-main + icon-mark, no 404)');
        await capture('01-dashboard.png');

        /* ---------------- 3. Desktop hamburger hidden + collapse to mini rail ---------------- */
        // Phase 6.3 desktop contract (LOCKED): the hamburger is the mobile-drawer
        // control ONLY. On desktop it must be hidden; the rail is collapsed via
        // the pin button (unpin) and re-expanded via pin / hover.
        check(await evaluate(`(() => {
            const btn = document.querySelector('[data-hnh-sidebar-toggle]');
            if (!btn) return false;
            return getComputedStyle(btn).display === 'none';
        })()`), 'Desktop: hamburger hidden (mobile-only control)');

        const pinBtn = await rect('[data-hnh-sidebar-pin]');
        check(Boolean(pinBtn), 'Sidebar pin button found');
        if (pinBtn) {
            await mouseClick(pinBtn.cx, pinBtn.cy);
            await delay(700);
            check(await evaluate(`document.documentElement.classList.contains('hnh-sidebar-collapsed')`), 'Sidebar entered mini mode (class set)');
            check((await sidebarWidth()) <= 90, `Mini rail width ~78px (got ${await sidebarWidth()})`);
            check(await evaluate(`(() => {
                // Mini-rail CSS hides labels with width:0 + opacity:0 (fade),
                // so assert the rendered style, not offsetParent (which stays
                // non-null for opacity/width-based hiding).
                const span = document.querySelector('.admin-sidebar .sidebar-menu > li:not(.menu-header) > a > span');
                if (!span) return false;
                const cs = getComputedStyle(span);
                return cs.opacity === '0' && cs.width === '0px';
            })()`), 'Labels hidden in mini rail');
            check(await evaluate(`(() => {
                // Mini rail brand: full lockup + text hidden, ONLY the
                // icon-mark emblem stays (official assets/branding file).
                const logo = document.querySelector('.admin-sidebar-brand .hnh-brand-logo');
                const mark = document.querySelector('.admin-sidebar-brand .hnh-brand-mark');
                const text = document.querySelector('.admin-sidebar-brand .hnh-brand-text');
                if (!logo || !mark || !text) return false;
                return getComputedStyle(logo).display === 'none'
                    && getComputedStyle(mark).display !== 'none'
                    && getComputedStyle(text).display === 'none'
                    && mark.src.indexOf('icon-mark.png') !== -1;
            })()`), 'Mini rail brand: icon-mark only');
            await capture('02-mini-rail.png');
        }

        /* ---------------- 4. Hover-to-expand / hover-to-collapse ---------------- */
        if (pinBtn) {
            await mouseMove(30, 300); // enter the rail
            await delay(650);         // past the 220ms intent delay
            const expandedWidth = await sidebarWidth();
            check(expandedWidth >= 260, `Hover expands rail to ~270px (got ${expandedWidth})`);
            check(await evaluate(`document.documentElement.classList.contains('hnh-sidebar-hover-expand')`), 'Hover-expand class applied');
            await capture('03-hover-expanded.png');

            await mouseMove(800, 300); // leave the sidebar
            await delay(650);          // past the 140ms collapse grace
            check((await sidebarWidth()) <= 90, `Hover-collapse returns to mini rail (got ${await sidebarWidth()})`);
            check(await evaluate(`!document.documentElement.classList.contains('hnh-sidebar-hover-expand')`), 'Hover-expand class removed');
        }

        /* ---------------- 5. Pin / unpin ---------------- */
        if (pinBtn) {
            await mouseMove(30, 300);
            await delay(650);
            const pin = await rect('[data-hnh-sidebar-pin]');
            check(Boolean(pin), 'Pin button found while hover-expanded');
            if (pin) {
                await mouseClick(pin.cx, pin.cy);
                await delay(500);
                check(await evaluate(`!document.documentElement.classList.contains('hnh-sidebar-collapsed')`), 'Pin keeps sidebar open (collapsed class removed)');
                check((await sidebarWidth()) >= 260, `Pinned sidebar stays expanded (got ${await sidebarWidth()})`);
                await mouseMove(800, 300);
                await delay(650);
                check((await sidebarWidth()) >= 260, 'Sidebar stays expanded after pointer leaves (pinned)');
                await capture('04-pinned.png');

                const pinAgain = await rect('[data-hnh-sidebar-pin]');
                await mouseClick(pinAgain.cx, pinAgain.cy);
                await delay(500);
                check(await evaluate(`document.documentElement.classList.contains('hnh-sidebar-collapsed')`), 'Unpin returns to mini mode');
            }
        }

        /* ---------------- 6. Mobile drawer + overlay ---------------- */
        await client.send('Emulation.setDeviceMetricsOverride', {
            width: 390,
            height: 844,
            deviceScaleFactor: 2,
            mobile: true,
        });
        await navigate(`${baseUrl}/Dashboard/dashboard`);
        const mobileToggle = await rect('[data-hnh-sidebar-toggle]');
        check(Boolean(mobileToggle), 'Mobile: toggle button visible');
        if (mobileToggle) {
            await mouseClick(mobileToggle.cx, mobileToggle.cy);
            await delay(600);
            check(await evaluate(`document.body.classList.contains('sidebar-open')`), 'Mobile: drawer opens');
            check(await evaluate(`getComputedStyle(document.querySelector('.hnh-drawer-overlay')).opacity > 0.5`), 'Mobile: overlay backdrop visible');
            await capture('05-mobile-drawer.png');
            // Tap outside the drawer (>270px wide) on the overlay auto-closes.
            await mouseClick(360, 500);
            await delay(600);
            check(await evaluate(`!document.body.classList.contains('sidebar-open')`), 'Mobile: tap outside auto-closes drawer');
        }

        /* ---------------- 7. Console errors + summary ----------------
           Pre-existing app errors (present without Phase 6.1, on the login
           page / bower widgets) are allowed and reported separately:
             - feather.replace() toSvg failure: the legacy login page runs
               feather.replace() with an icon name missing from the bundle.
             - iCheck: the bower iCheck plugin is not loaded on this shell.
           Any other error (incl. all Phase 6.1 JS) is a hard failure. */
        const preexistingPatterns = [
            // Legacy feather icon gap on the LOGIN page only ([index]). Keep
            // the allowlist narrow so a genuine toSvg error from Phase 6.1
            // code on the dashboard is still treated as a hard failure.
            /\[index\].*toSvg/,
            /\.iCheck is not a function/,  // bower iCheck widget not loaded
        ];
        const newErrors = results.javascriptErrors.filter(
            (entry) => !preexistingPatterns.some((pattern) => pattern.test(entry))
        );
        check(newErrors.length === 0, `No new JavaScript console errors (${newErrors.length} new / ${results.javascriptErrors.length} total)`);

        process.stdout.write(JSON.stringify({
            pass: results.pass,
            fail: results.fail,
            failures: results.failures,
            javascriptErrors: results.javascriptErrors,
            newJavaScriptErrors: newErrors,
            screenshots: results.screenshots.sort(),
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
            // Chrome can briefly retain Windows file handles; runtime data is
            // isolated under .tmp-phase61 and may be removed after the run.
        }
    }
}

main().catch((error) => {
    console.error(error.stack || error.message);
    process.exitCode = 1;
});
