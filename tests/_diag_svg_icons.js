'use strict';
/* Render the new logo SVGs with headless Chrome (pipe CDP) and sample pixels. */
const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');

const root = path.resolve(__dirname, '..');
const chromePath = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const runtimeDir = path.join(root, 'tests', '.chrome-icons');

class Cdp {
    constructor(b) {
        this.input = b.stdio[3]; this.output = b.stdio[4];
        this.nextId = 1; this.pending = new Map(); this.buffer = Buffer.alloc(0); this.sessionId = null;
        this.output.on('data', (c) => this._read(c));
        b.on('exit', () => this._rejectAll(new Error('chrome exited')));
    }
    _read(chunk) {
        this.buffer = Buffer.concat([this.buffer, chunk]);
        let d;
        while ((d = this.buffer.indexOf(0)) !== -1) {
            const raw = this.buffer.subarray(0, d).toString('utf8');
            this.buffer = this.buffer.subarray(d + 1);
            if (!raw) continue;
            const m = JSON.parse(raw);
            if (m.id && this.pending.has(m.id)) {
                const p = this.pending.get(m.id); this.pending.delete(m.id);
                m.error ? p.reject(new Error(m.error.message)) : p.resolve(m.result || {});
            }
        }
    }
    _rejectAll(e) { for (const p of this.pending.values()) p.reject(e); this.pending.clear(); }
    send(method, params = {}, useSession = true) {
        const id = this.nextId++;
        const cmd = { id, method, params };
        if (useSession && this.sessionId) cmd.sessionId = this.sessionId;
        const p = new Promise((res, rej) => this.pending.set(id, { resolve: res, reject: rej }));
        this.input.write(Buffer.concat([Buffer.from(JSON.stringify(cmd), 'utf8'), Buffer.from([0])]));
        return p;
    }
    async attach() {
        const t = await this.send('Target.getTargets', {}, false);
        const page = t.targetInfos.find((x) => x.type === 'page');
        const a = await this.send('Target.attachToTarget', { targetId: page.targetId, flatten: true }, false);
        this.sessionId = a.sessionId;
    }
}

async function main() {
    const chrome = spawn(chromePath, [
        '--headless=new', '--disable-gpu', '--no-sandbox', '--no-first-run',
        '--remote-debugging-pipe', `--user-data-dir=${runtimeDir}`, '--window-size=900,900', 'about:blank',
    ], { stdio: ['ignore', 'ignore', 'ignore', 'pipe', 'pipe'] });
    const c = new Cdp(chrome);
    try {
        await c.attach();
        await c.send('Page.enable'); await c.send('Runtime.enable');

        const files = ['logo-icon.svg', 'favicon.svg', 'logo-light.svg', 'logo-dark.svg'];
        for (const f of files) {
            const url = 'file:///' + path.join(root, 'assets', 'branding', f).replace(/\\/g, '/');
            await c.send('Page.navigate', { url });
            await new Promise((r) => setTimeout(r, 600));
            const expr = `(() => {
                const svg = document.querySelector('svg');
                if (!svg) return JSON.stringify({ file: ${JSON.stringify(f)}, error: 'no svg' });
                const vb = svg.viewBox.baseVal;
                const c2 = document.createElementNS('http://www.w3.org/1999/xhtml', 'canvas');
                c2.width = 256; c2.height = 256;
                const ctx = c2.getContext('2d');
                ctx.fillStyle = '#0f172a'; ctx.fillRect(0, 0, 256, 256);
                ctx.drawImage(svg, 0, 0, 256, 256);
                const px = ctx.getImageData(0, 0, 256, 256).data;
                let cyan = 0, navy = 0, white = 0, steel = 0;
                for (let i = 0; i < px.length; i += 4) {
                    const R = px[i], G = px[i+1], B = px[i+2], A = px[i+3];
                    if (A < 10) continue;
                    if (Math.abs(R - 0) < 40 && Math.abs(G - 192) < 50 && Math.abs(B - 200) < 50) cyan++;
                    else if (R < 55 && G < 60 && B < 75) navy++;
                    else if (R > 200 && G > 200 && B > 200) white++;
                    else if (Math.abs(R - 159) < 40 && Math.abs(G - 183) < 40 && Math.abs(B - 204) < 40) steel++;
                }
                const total = px.length / 4;
                const pct = (n) => Math.round((n / total) * 1000) / 10;
                return JSON.stringify({ file: ${JSON.stringify(f)}, vb: (vb ? vb.width : 0) + 'x' + (vb ? vb.height : 0),
                    cyan: pct(cyan), navy: pct(navy), white: pct(white), steel: pct(steel) });
            })()`;
            const res = await c.send('Runtime.evaluate', { expression: expr, returnByValue: true });
            console.log(res.result && res.result.value ? res.result.value : JSON.stringify(res));
        }
    } finally {
        chrome.kill();
    }
}

main().catch((e) => { console.error(e); process.exit(1); });
