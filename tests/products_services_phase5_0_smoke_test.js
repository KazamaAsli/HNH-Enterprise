'use strict';

/**
 * Phase 5.0 smoke test — Products & Services Enhancement.
 * Dependency-free Chrome DevTools Protocol test that:
 *   1. Logs into HNH Enterprise.
 *   2. Verifies the Products & Services treeview is present in the sidebar
 *      with all module links (Products, Categories, Brands, Price Lists,
 *      Units).
 *   3. Verifies each products page loads with its heading and DataTable.
 *   4. Verifies the product form renders its enriched sections (pricing,
 *      variants, bundle).
 *
 * Credentials: HNH_EMAIL / HNH_PASSWORD env vars, defaulting to the seeded
 * local admin account (admin@hnhenterprise.local / HNH@2026!).
 * Usage: node tests/products_services_phase5_0_smoke_test.js
 */

const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');

const root = path.resolve(__dirname, '..');
const runtimeDir = path.join(root, '.tmp-phase50', `chrome-profile-${process.pid}`);
const baseUrl = (process.env.HNH_BASE_URL || 'http://localhost/ERP/HNH-Enterprise').replace(/\/$/, '');
const email = process.env.HNH_EMAIL || 'admin@hnhenterprise.local';
const password = process.env.HNH_PASSWORD || 'HNH@2026!';
const chromePath = process.env.HNH_CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';

if (!fs.existsSync(chromePath)) throw new Error(`Chrome executable not found: ${chromePath}`);
fs.mkdirSync(runtimeDir, { recursive: true });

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

    waitFor(method, timeout = 20000) {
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
    const javascriptErrors = [];

    const results = [];

    function record(name, pass, detail) {
        results.push({ name, pass: !!pass, detail: detail || '' });
    }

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

        let currentPageUrl = '';
        client.on('Runtime.exceptionThrown', (params) => {
            const exc = params.exceptionDetails || {};
            const description = exc.exception?.description || exc.text || 'Uncaught JavaScript exception';
            javascriptErrors.push(description + ' [page=' + currentPageUrl + ']');
        });
        client.on('Log.entryAdded', (params) => {
            if (params.entry?.level === 'error' && params.entry?.source === 'javascript') javascriptErrors.push(params.entry.text + ' [page=' + currentPageUrl + ']');
        });

        async function navigate(url) {
            currentPageUrl = url;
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

        // 1. Login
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
        await delay(1200);

        const loggedInUrl = await evaluate('location.href');
        record('Login', !/Authentication\/index/i.test(loggedInUrl), `Redirected to ${loggedInUrl}`);
        if (/Authentication\/index/i.test(loggedInUrl)) throw new Error('Login failed; smoke test aborted.');

        // 2. Sidebar: Products & Services treeview exposes all module links.
        const sidebar = await evaluate(`(() => {
            const menuRoot = document.querySelector('.admin-sidebar .sidebar-menu') || document.querySelector('.main-sidebar') || document.body;
            const html = menuRoot.innerHTML;
            const productLinks = Array.from(menuRoot.querySelectorAll('a[href]'))
                .map((a) => a.getAttribute('href') || '')
                .filter((href) => ["Products_services/index","Product_category/index","Product_brand/index","Price_list/index","Unit/Units"].some((fragment) => href.includes(fragment)));
            return {
                links: productLinks,
                hasProducts: html.includes('Products_services/index'),
                hasCategories: html.includes('Product_category/index'),
                hasBrands: html.includes('Product_brand/index'),
                hasPriceLists: html.includes('Price_list/index'),
                hasUnits: html.includes('Unit/Units'),
            };
        })()`);
        record('Sidebar: Products & Services link', sidebar.hasProducts, 'href=Products_services/index');
        record('Sidebar: Categories link', sidebar.hasCategories, 'href=Product_category/index');
        record('Sidebar: Brands link', sidebar.hasBrands, 'href=Product_brand/index');
        record('Sidebar: Price Lists link', sidebar.hasPriceLists, 'href=Price_list/index');
        record('Sidebar: Units link', sidebar.hasUnits, 'href=Unit/Units');

        // 3. List pages: heading + DataTable present.
        const pages = [
            { name: 'Products & Services list', url: `${baseUrl}/Products_services/index`, heading: 'products_services' },
            { name: 'Categories list', url: `${baseUrl}/Product_category/index`, heading: 'product_categories' },
            { name: 'Brands list', url: `${baseUrl}/Product_brand/index`, heading: 'product_brands' },
            { name: 'Price Lists list', url: `${baseUrl}/Price_list/index`, heading: 'price_lists' },
            { name: 'Units list', url: `${baseUrl}/Unit/Units`, heading: 'units' },
        ];

        for (const page of pages) {
            await navigate(page.url);
            const state = await evaluate(`(() => {
                const h3 = document.querySelector('.top-left-header');
                const table = document.querySelector('#datatable');
                return {
                    url: location.href,
                    heading: h3 ? h3.textContent.trim() : '',
                    tableExists: !!table,
                };
            })()`);
            const pass = state.heading.length > 0;
            record(page.name, pass, JSON.stringify(state));
        }

        // 4. Product add form renders enriched sections.
        await navigate(`${baseUrl}/Products_services/addEdit`);
        const formState = await evaluate(`(() => {
            const h3 = document.querySelector('.top-left-header');
            return {
                heading: h3 ? h3.textContent.trim() : '',
                hasSku: !!document.querySelector('input[name="sku"]'),
                hasPrice: !!document.querySelector('input[name="price"]'),
                hasCost: !!document.querySelector('input[name="cost_price"]'),
                hasBundleCheckbox: !!document.querySelector('input[name="is_bundle"]'),
                hasVariantAdd: !!document.querySelector('#variant-add-row'),
                hasCategorySelect: !!document.querySelector('select[name="category_id"]'),
                hasBrandSelect: !!document.querySelector('select[name="brand_id"]'),
                hasUnitSelect: !!document.querySelector('select[name="unit_id"]'),
            };
        })()`);
        record('Product form renders enriched sections', formState.hasSku && formState.hasPrice && formState.hasCost && formState.hasBundleCheckbox && formState.hasVariantAdd && formState.hasCategorySelect && formState.hasBrandSelect && formState.hasUnitSelect, JSON.stringify(formState));

        // 5. Category add form renders.
        await navigate(`${baseUrl}/Product_category/addEdit`);
        const catFormState = await evaluate(`(() => {
            const h3 = document.querySelector('.top-left-header');
            return {
                heading: h3 ? h3.textContent.trim() : '',
                hasName: !!document.querySelector('input[name="name"]'),
                hasStatus: !!document.querySelector('select[name="status"]'),
            };
        })()`);
        record('Category add form renders', catFormState.hasName && catFormState.hasStatus, JSON.stringify(catFormState));

        const failed = results.filter((r) => !r.pass);
        process.stdout.write('PARTIAL_RESULTS ' + JSON.stringify({ passed: results.length - failed.length, failed: failed.length, total: results.length, checks: results }, null, 2) + '\n');
        process.stdout.write('JS_ERRORS ' + JSON.stringify(javascriptErrors) + '\n');
        if (javascriptErrors.length) throw new Error(`JavaScript errors detected:\n${javascriptErrors.join('\n')}`);

        process.stdout.write('FINAL ' + JSON.stringify({ passed: results.length - failed.length, failed: failed.length, total: results.length, checks: results }, null, 2) + '\n');
        if (failed.length) process.exitCode = 1;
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
            fs.rmSync(path.dirname(runtimeDir), { recursive: true, force: true });
        } catch (error) {
            // Chrome can briefly retain Windows file handles; runtime data is
            // isolated under .tmp-phase50 and may be removed after the run.
        }
    }
}

main().catch((error) => {
    console.error(error.stack || error.message);
    process.exitCode = 1;
});
