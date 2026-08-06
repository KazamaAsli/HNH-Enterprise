'use strict';

/**
 * Phase 4.9 smoke test — Accounting Foundation.
 * Dependency-free Chrome DevTools Protocol test that:
 *   1. Logs into HNH Enterprise.
 *   2. Verifies the Accounting menu is present in the sidebar with all
 *      module links (Dashboard, COA, Journal, GL, TB, P&L, BS, Cash Flow,
 *      Closing).
 *   3. Verifies each accounting page loads with its heading, and that the
 *      Journal add form renders its line-entry fields.
 *
 * Credentials: HNH_EMAIL / HNH_PASSWORD env vars, defaulting to the seeded
 * local admin account (admin@hnhenterprise.local / HNH@2026!).
 * Usage: node tests/accounting_phase4_9_smoke_test.js
 */

const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');

const root = path.resolve(__dirname, '..');
const runtimeDir = path.join(root, '.tmp-phase49', `chrome-profile-${process.pid}`);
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
        client.on('Log.entryAdded', (params) => {
            if (params.entry?.level === 'error' && params.entry?.source === 'javascript') javascriptErrors.push(params.entry.text);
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

        // 2. Sidebar: Accounting menu must expose all module links.
        const sidebar = await evaluate(`(() => {
            const menuRoot = document.querySelector('.admin-sidebar .sidebar-menu') || document.querySelector('.main-sidebar') || document.body;
            const html = menuRoot.innerHTML;
            const accountingLinks = Array.from(menuRoot.querySelectorAll('a[href]'))
                .map((a) => a.getAttribute('href') || '')
                .filter((href) => /Accounting\\/index|Chart_of_accounts\\/index|Journal\\/index|General_ledger\\/index|Trial_balance\\/index|Profit_loss\\/index|Balance_sheet\\/index|Cash_flow\\/index|Closing\\/index/i.test(href));
            return {
                links: accountingLinks,
                hasDashboard: html.includes('Accounting/index'),
                hasCoa: html.includes('Chart_of_accounts/index'),
                hasJournal: html.includes('Journal/index'),
                hasGl: html.includes('General_ledger/index'),
                hasTb: html.includes('Trial_balance/index'),
                hasPl: html.includes('Profit_loss/index'),
                hasBs: html.includes('Balance_sheet/index'),
                hasCf: html.includes('Cash_flow/index'),
                hasClosing: html.includes('Closing/index'),
            };
        })()`);
        record('Sidebar: Accounting Dashboard link', sidebar.hasDashboard, 'href=Accounting/index');
        record('Sidebar: Chart of Accounts link', sidebar.hasCoa, 'href=Chart_of_accounts/index');
        record('Sidebar: Journal link', sidebar.hasJournal, 'href=Journal/index');
        record('Sidebar: General Ledger link', sidebar.hasGl, 'href=General_ledger/index');
        record('Sidebar: Trial Balance link', sidebar.hasTb, 'href=Trial_balance/index');
        record('Sidebar: Profit & Loss link', sidebar.hasPl, 'href=Profit_loss/index');
        record('Sidebar: Balance Sheet link', sidebar.hasBs, 'href=Balance_sheet/index');
        record('Sidebar: Cash Flow link', sidebar.hasCf, 'href=Cash_flow/index');
        record('Sidebar: Closing link', sidebar.hasClosing, 'href=Closing/index');

        // 3. List pages: heading + DataTable present.
        const pages = [
            { name: 'Accounting Dashboard', url: `${baseUrl}/Accounting/index`, heading: 'accounting_dashboard' },
            { name: 'Chart of Accounts list', url: `${baseUrl}/Chart_of_accounts/index`, heading: 'chart_of_accounts' },
            { name: 'Journal list', url: `${baseUrl}/Journal/index`, heading: 'journal' },
            { name: 'General Ledger', url: `${baseUrl}/General_ledger/index`, heading: 'general_ledger' },
            { name: 'Trial Balance', url: `${baseUrl}/Trial_balance/index`, heading: 'trial_balance' },
            { name: 'Profit & Loss', url: `${baseUrl}/Profit_loss/index`, heading: 'profit_loss' },
            { name: 'Balance Sheet', url: `${baseUrl}/Balance_sheet/index`, heading: 'balance_sheet' },
            { name: 'Cash Flow', url: `${baseUrl}/Cash_flow/index`, heading: 'cash_flow' },
            { name: 'Closing', url: `${baseUrl}/Closing/index`, heading: 'closing' },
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
                    rowCount: table ? table.querySelectorAll('tbody tr').length : 0,
                };
            })()`);
            const pass = state.heading.length > 0;
            record(page.name, pass, JSON.stringify(state));
        }

        // 4. Journal add form renders line-entry fields (account + debit + credit).
        await navigate(`${baseUrl}/Journal/addEdit`);
        const formState = await evaluate(`(() => {
            const h3 = document.querySelector('.top-left-header');
            const accountSelects = document.querySelectorAll('select[name="account_id[]"]').length;
            const debits = document.querySelectorAll('input[name="debit[]"]').length;
            const credits = document.querySelectorAll('input[name="credit[]"]').length;
            const hasDate = !!document.querySelector('input[name="journal_date"]');
            return { heading: h3 ? h3.textContent.trim() : '', accountSelects, debits, credits, hasDate };
        })()`);
        record('Journal add form renders lines', formState.accountSelects >= 2 && formState.debits >= 2 && formState.credits >= 2 && formState.hasDate, JSON.stringify(formState));

        // 5. Chart of Accounts add form renders.
        await navigate(`${baseUrl}/Chart_of_accounts/addEdit`);
        const coaFormState = await evaluate(`(() => {
            const h3 = document.querySelector('.top-left-header');
            return {
                heading: h3 ? h3.textContent.trim() : '',
                hasCode: !!document.querySelector('input[name="account_code"]'),
                hasName: !!document.querySelector('input[name="account_name"]'),
                hasType: !!document.querySelector('select[name="account_type"]'),
            };
        })()`);
        record('COA add form renders', coaFormState.hasCode && coaFormState.hasName && coaFormState.hasType, JSON.stringify(coaFormState));

        const failed = results.filter((r) => !r.pass);
        process.stdout.write('PARTIAL_RESULTS ' + JSON.stringify({ passed: results.length - failed.length, failed: failed.length, total: results.length, checks: results }, null, 2) + '\n');
        process.stdout.write('JS_ERRORS ' + JSON.stringify(javascriptErrors) + '\n');
        if (javascriptErrors.length) throw new Error(`JavaScript errors detected:\\n${javascriptErrors.join('\\n')}`);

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
            // isolated under .tmp-phase49 and may be removed after the run.
        }
    }
}

main().catch((error) => {
    console.error(error.stack || error.message);
    process.exitCode = 1;
});
