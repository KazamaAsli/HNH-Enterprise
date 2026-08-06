'use strict';

/**
 * Phase 4.8 smoke test — Training & Maintenance.
 * Dependency-free Chrome DevTools Protocol test that:
 *   1. Logs into HNH Enterprise.
 *   2. Verifies the Training and Maintenance menus are present in the sidebar.
 *   3. Verifies each list page (Training, Support Ticket, Warranty,
 *      Maintenance Reminder) loads with its heading and DataTable.
 *
 * Credentials: HNH_EMAIL / HNH_PASSWORD env vars, defaulting to the seeded
 * local admin account (admin@hnhenterprise.local / HNH@2026!).
 * Usage: node tests/phase4_8_smoke_test.js
 */

const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');

const root = path.resolve(__dirname, '..');
const runtimeDir = path.join(root, '.tmp-phase48', `chrome-profile-${process.pid}`);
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

        // 2. Sidebar menus: Training and Maintenance must be present with their child links.
        const sidebar = await evaluate(`(() => {
            const menuRoot = document.querySelector('.admin-sidebar .sidebar-menu') || document.querySelector('.main-sidebar') || document.body;
            const html = menuRoot.innerHTML;
            const links = Array.from(menuRoot.querySelectorAll('a[href]'))
                .map((a) => ({ href: a.getAttribute('href') || '', text: (a.textContent || '').trim() }))
                .filter((x) => x.href.toLowerCase().includes('training') || x.href.toLowerCase().includes('support_ticket') || x.href.toLowerCase().includes('warranty') || x.href.toLowerCase().includes('maintenance_reminder'));
            const whatsappLink = menuRoot.querySelector('a[href*="whatsappSetting"]');
            const emailLink = menuRoot.querySelector('a[href*="emailSetting"]');
            return {
                links,
                hasTraining: html.includes('Training/index'),
                hasSupportTicket: html.includes('Support_ticket/index'),
                hasWarranty: html.includes('Warranty/index'),
                hasReminder: html.includes('Maintenance_reminder/index'),
                hasMaintenanceSchedule: html.includes('Maintenance_schedule/index'),
                hasWhatsappSetting: !!whatsappLink,
                hasEmailSetting: !!emailLink,
                whatsappAccess: whatsappLink ? whatsappLink.closest('li').getAttribute('data-access') : '',
                emailAccess: emailLink ? emailLink.closest('li').getAttribute('data-access') : '',
            };
        })()`);
        record('Sidebar: Training menu link', sidebar.hasTraining, JSON.stringify(sidebar.links));
        record('Sidebar: Support Ticket link', sidebar.hasSupportTicket, 'href=Support_ticket/index');
        record('Sidebar: Warranty link', sidebar.hasWarranty, 'href=Warranty/index');
        record('Sidebar: Maintenance Reminder link', sidebar.hasReminder, 'href=Maintenance_reminder/index');
        record('Sidebar: Maintenance Schedule link', sidebar.hasMaintenanceSchedule, 'href=Maintenance_schedule/index');
        record('Sidebar: WhatsApp Setting visible', sidebar.hasWhatsappSetting && sidebar.whatsappAccess === 'all_setting-358', `data-access=${sidebar.whatsappAccess}`);
        record('Sidebar: Email Setting visible', sidebar.hasEmailSetting && sidebar.emailAccess === 'all_setting-358', `data-access=${sidebar.emailAccess}`);

        // 3. List pages: verify heading + DataTable present on each page.
        const pages = [
            { name: 'Training list page', url: `${baseUrl}/Training/index`, heading: 'trainings', tableId: 'datatable' },
            { name: 'Support Ticket list page', url: `${baseUrl}/Support_ticket/index`, heading: 'support_tickets', tableId: 'datatable' },
            { name: 'Warranty list page', url: `${baseUrl}/Warranty/index`, heading: 'warranties', tableId: 'datatable' },
            { name: 'Maintenance Reminder list page', url: `${baseUrl}/Maintenance_reminder/index`, heading: 'maintenance_reminders', tableId: 'datatable' },
            { name: 'Maintenance Schedule list page', url: `${baseUrl}/Maintenance_schedule/index`, heading: 'maintenance_schedules', tableId: 'datatable' },
        ];

        for (const page of pages) {
            await navigate(page.url);
            const state = await evaluate(`(() => {
                const h3 = document.querySelector('.top-left-header');
                const table = document.querySelector('#${page.tableId}');
                const datatableInit = typeof jQuery === 'function' && !!jQuery.fn.DataTable && !!jQuery('#${page.tableId}').length && !!jQuery('#${page.tableId}').data('DataTable');
                return {
                    url: location.href,
                    title: document.title,
                    heading: h3 ? h3.textContent.trim() : '',
                    tableExists: !!table,
                    datatableInit,
                    rowCount: table ? table.querySelectorAll('tbody tr').length : 0,
                };
            })()`);
            const pass = state.tableExists && state.heading.length > 0 && state.rowCount >= 1;
            record(page.name, pass, JSON.stringify(state));
        }

        // 4. Add/Edit forms render for the two main modules.
        const forms = [
            { name: 'Training add/edit form', url: `${baseUrl}/Training/addEdit`, heading: 'add_training' },
            { name: 'Support Ticket add/edit form', url: `${baseUrl}/Support_ticket/addEdit`, heading: 'add_ticket' },
            { name: 'Warranty add/edit form', url: `${baseUrl}/Warranty/addEdit`, heading: 'add_warranty' },
            { name: 'Maintenance Schedule add/edit form', url: `${baseUrl}/Maintenance_schedule/addEdit`, heading: 'add_maintenance' },
        ];
        for (const form of forms) {
            await navigate(form.url);
            const state = await evaluate(`(() => {
                const h3 = document.querySelector('.top-left-header');
                const hasForm = !!document.querySelector('form');
                const inputs = document.querySelectorAll('form input, form select, form textarea').length;
                return { url: location.href, heading: h3 ? h3.textContent.trim() : '', hasForm, inputs };
            })()`);
            record(form.name, state.hasForm && state.inputs > 0, JSON.stringify(state));
        }

        if (javascriptErrors.length) throw new Error(`JavaScript errors detected:\n${javascriptErrors.join('\n')}`);

        const failed = results.filter((r) => !r.pass);
        process.stdout.write(JSON.stringify({ passed: results.length - failed.length, failed: failed.length, total: results.length, checks: results }, null, 2) + '\n');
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
            // isolated under .tmp-phase48 and may be removed after the run.
        }
    }
}

main().catch((error) => {
    console.error(error.stack || error.message);
    process.exitCode = 1;
});
