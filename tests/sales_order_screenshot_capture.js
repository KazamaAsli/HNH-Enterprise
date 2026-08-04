'use strict';

/**
 * Dependency-free Chrome DevTools Protocol smoke test and screenshot capture.
 * Required: HNH_EMAIL and HNH_PASSWORD environment variables.
 */

const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');

const root = path.resolve(__dirname, '..');
const outputDir = path.join(root, 'docs', 'screenshots', 'phase4_4');
const runtimeDir = path.join(root, '.tmp-phase44', `chrome-profile-${process.pid}`);
const baseUrl = (process.env.HNH_BASE_URL || 'http://localhost/ERP/HNH-Enterprise').replace(/\/$/, '');
const quotationId = process.env.HNH_QUOTATION_ID || '12';
const preserveConvertScreenshot = process.env.HNH_PRESERVE_CONVERT_SCREENSHOT === '1';
const email = process.env.HNH_EMAIL;
const password = process.env.HNH_PASSWORD;
const chromePath = process.env.HNH_CHROME_PATH || 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';

if (!email || !password) throw new Error('HNH_EMAIL and HNH_PASSWORD are required.');
if (!fs.existsSync(chromePath)) throw new Error(`Chrome executable not found: ${chromePath}`);
fs.mkdirSync(outputDir, { recursive: true });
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
    const javascriptErrors = [];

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

        client.on('Runtime.exceptionThrown', (params) => {
            javascriptErrors.push(params.exceptionDetails?.text || 'Uncaught JavaScript exception');
        });
        client.on('Log.entryAdded', (params) => {
            if (params.entry?.level === 'error' && params.entry?.source === 'javascript') javascriptErrors.push(params.entry.text);
        });

        async function navigate(url) {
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
            fs.writeFileSync(path.join(outputDir, fileName), Buffer.from(screenshot.data, 'base64'));
        }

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
        await delay(700);

        const loggedInUrl = await evaluate('location.href');
        if (/Authentication\/index/i.test(loggedInUrl)) throw new Error('Login failed; screenshots were not captured.');

        await navigate(`${baseUrl}/Quotation/details/${quotationId}`);
        if (!await evaluate('Boolean(document.querySelector("#convert-to-sales-order"))')) {
            throw new Error(`Convert button is unavailable for Quotation ${quotationId}.`);
        }
        if (!preserveConvertScreenshot) await capture('04-convert-from-quotation.png');

        const conversionLoaded = client.waitFor('Page.loadEventFired');
        await evaluate('document.querySelector("#convert-to-sales-order").click(); true');
        await conversionLoaded;
        await delay(700);
        const detailUrl = await evaluate('location.href');
        const detailMatch = detailUrl.match(/SalesOrder\/details\/([^/?#]+)/i);
        if (!detailMatch) throw new Error(`Conversion did not reach Sales Order details: ${detailUrl}`);
        const salesOrderId = detailMatch[1].replace(/\.html$/i, '');
        if (preserveConvertScreenshot) await navigate(detailUrl);
        await capture('03-detail-sales-order.png');

        await navigate(`${baseUrl}/SalesOrder/index`);
        await capture('01-list-sales-order.png');
        const pagination = await evaluate(`(() => {
            const table = jQuery('#datatable').DataTable();
            table.page.len(1).draw();
            const pages = table.page.info().pages;
            table.page('next').draw('page');
            return { pages, page: table.page.info().page };
        })()`);
        if (pagination.pages < 2 || pagination.page !== 1) throw new Error('DataTable pagination smoke test failed.');
        await navigate(`${baseUrl}/SalesOrder/addEdit/${salesOrderId}`);
        await capture('02-form-sales-order.png');

        if (javascriptErrors.length) throw new Error(`JavaScript errors detected:\n${javascriptErrors.join('\n')}`);
        process.stdout.write(JSON.stringify({ salesOrderId, pagination, screenshots: fs.readdirSync(outputDir).sort(), javascriptErrors: 0 }, null, 2) + '\n');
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
            // isolated under .tmp-phase44 and may be removed after the run.
        }
    }
}

main().catch((error) => {
    console.error(error.stack || error.message);
    process.exitCode = 1;
});
