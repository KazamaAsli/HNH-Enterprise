'use strict';

/**
 * HNH Enterprise ERP — Branding asset generator (Phase 6.2).
 *
 * Reads the master logo image from `assets/branding/logo.png` and derives
 * every production asset with headless Chrome (canvas resampling), so the
 * visual identity is preserved exactly:
 *
 *   Wide lockup master : logo.png            (2:1, up to 1024px wide)
 *   Square app icons   : logo-1024.png … logo-64.png (lockup centered)
 *   Emblem mark icons  : apple-touch-icon.png (180), android-chrome-192x192,
 *                        android-chrome-512x512 + .favicon-src/favicon-{16,32,48,64}.png
 *   Trace input        : .grid.json (480×240 classified) + .emblem-box.json
 *
 * The input image is never overwritten (the wide master is cropped in-memory
 * when the input is a square canvas with centered lockup).
 *
 * Usage: node tests/branding_generate.js
 */

const fs = require('fs');
const path = require('path');
const { spawn } = require('child_process');

const root = path.resolve(__dirname, '..');
const outDir = path.join(root, 'assets', 'branding');
const runtimeDir = path.join(root, '.tmp-brand', `chrome-${process.pid}`);

const chromePath = [
    process.env.HNH_CHROME_PATH,
    'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
    'C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe',
].find((c) => c && fs.existsSync(c));
if (!chromePath) throw new Error('Chrome executable not found.');

fs.mkdirSync(outDir, { recursive: true });
fs.mkdirSync(runtimeDir, { recursive: true });

const LOCKUP_SIZES = [1024, 512, 256, 192, 128, 64];
const EMBLEM_SIZES = [512, 192, 180, 64, 48, 32, 16];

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

        const inputPath = path.join(outDir, 'logo.png');
        const dataUrl = 'data:image/png;base64,' + fs.readFileSync(inputPath).toString('base64');

        const script = `
        const img = new Image();
        img.onload = () => {
          let W = img.naturalWidth, H = img.naturalHeight;
          const probe = document.createElement('canvas');
          probe.width = W; probe.height = H;
          const pctx = probe.getContext('2d');
          pctx.drawImage(img, 0, 0);

          // If the input is a square canvas with a centered 2:1 lockup, crop
          // the center band so the wide master is the working image.
          if (H > W * 0.8) {
            const band = Math.round(W / 2);
            const srcY = Math.round((H - band) / 2);
            const cv = document.createElement('canvas');
            cv.width = W; cv.height = band;
            cv.getContext('2d').drawImage(probe, 0, srcY, W, band, 0, 0, W, band);
            probe.width = W; probe.height = band;
            probe.getContext('2d').drawImage(cv, 0, 0);
            H = band;
          }

          const data = probe.getContext('2d').getImageData(0, 0, W, H).data;
          const at = (x, y) => { const i = (y * W + x) * 4; return [data[i], data[i+1], data[i+2]]; };

          // ---- 1. emblem bounding box (top-left mark only: x 2-26%, y 4-48%) ----
          let minX = W, minY = H, maxX = -1, maxY = -1;
          const xMin = Math.floor(W * 0.02), xCap = Math.floor(W * 0.26);
          const yMin = Math.floor(H * 0.04), yCap = Math.floor(H * 0.48);
          for (let y = yMin; y < yCap; y++) {
            for (let x = xMin; x < xCap; x++) {
              const [r, g, b] = at(x, y);
              const L = 0.2126 * r + 0.7152 * g + 0.0722 * b;
              const sat = Math.max(r, g, b) - Math.min(r, g, b);
              if (L < 230 || sat > 28) {
                if (x < minX) minX = x;
                if (x > maxX) maxX = x;
                if (y < minY) minY = y;
                if (y > maxY) maxY = y;
              }
            }
          }
          if (maxX < 0) { window.__res = JSON.stringify({ error: 'no emblem found' }); return; }
          let bw = maxX - minX, bh = maxY - minY;
          const pad = Math.round(Math.max(bw, bh) * 0.12);
          bw += pad * 2; bh += pad * 2;
          const side = Math.max(bw, bh);
          const cx = Math.round((minX + maxX) / 2), cy = Math.round((minY + maxY) / 2);
          const ex = Math.max(0, Math.min(W - side, cx - Math.round(side / 2)));
          const ey = Math.max(0, Math.min(H - side, cy - Math.round(side / 2)));

          const drawLockup = (size) => {
            const cv = document.createElement('canvas');
            cv.width = size; cv.height = size;
            const ctx = cv.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, size, size);
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';
            const lh = Math.round(size * H / W);
            ctx.drawImage(probe, 0, Math.round((size - lh) / 2), size, lh);
            return cv;
          };
          const drawWide = (width) => {
            const cv = document.createElement('canvas');
            cv.width = width; cv.height = Math.round(width * H / W);
            const ctx = cv.getContext('2d');
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';
            ctx.drawImage(probe, 0, 0, width, cv.height);
            return cv;
          };
          const drawEmblem = (size) => {
            const cv = document.createElement('canvas');
            cv.width = size; cv.height = size;
            const ctx = cv.getContext('2d');
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';
            ctx.drawImage(probe, ex, ey, side, side, 0, 0, size, size);
            return cv;
          };

          const out = {};
          out.emblemBox = { x: ex, y: ey, side };
          out.wide = drawWide(Math.min(1024, W)).toDataURL('image/png');
          out.wide256 = drawWide(256).toDataURL('image/png');  // light variant for email/print
          out.pngs = {};
          ${JSON.stringify(LOCKUP_SIZES)}.forEach((s) => { out.pngs['lockup-' + s] = drawLockup(s).toDataURL('image/png'); });
          ${JSON.stringify(EMBLEM_SIZES)}.forEach((s) => { out.pngs['emblem-' + s] = drawEmblem(s).toDataURL('image/png'); });

          // ---- 2. classified grid for the SVG tracer (960x480, nearest palette) ----
          const GW = 960, GH = 480;
          const PAL = [
            ['W', [250, 250, 250]],
            ['N', [0, 24, 40]],
            ['C', [0, 192, 200]],
            ['R', [249, 1, 0]],
            ['Y', [248, 249, 0]],
            ['S', [159, 183, 204]]
          ];
          const rows = [];
          for (let gy = 0; gy < GH; gy++) {
            let row = '';
            for (let gx = 0; gx < GW; gx++) {
              const x = Math.floor((gx + 0.5) * W / GW), y = Math.floor((gy + 0.5) * H / GH);
              const [r, g, b] = at(x, y);
              let best = 'N', bestD = Infinity;
              for (const [name, [pr, pg, pb]] of PAL) {
                const d = (r - pr) * (r - pr) + (g - pg) * (g - pg) + (b - pb) * (b - pb);
                if (d < bestD) { bestD = d; best = name; }
              }
              row += best;
            }
            rows.push(row);
          }
          out.grid = { W: GW, H: GH, rows };

          window.__res = JSON.stringify(out);
        };
        img.src = ${JSON.stringify(dataUrl)};
        `;

        const html = `<!doctype html><html><body><script>${script}</script></body></html>`;
        await c.send('Page.navigate', { url: 'data:text/html,' + encodeURIComponent(html) });
        await new Promise((r) => setTimeout(r, 2600));
        let res = null;
        for (let i = 0; i < 20; i++) {
            const r = await c.send('Runtime.evaluate', { expression: `window.__res || ''`, returnByValue: true });
            if (r.result && r.result.value) { res = JSON.parse(r.result.value); break; }
            await new Promise((r2) => setTimeout(r2, 300));
        }
        if (!res) throw new Error('no result from generator page');
        if (res.error) throw new Error(res.error);

        // Wide master -> logo.png (never the square render)
        fs.writeFileSync(path.join(outDir, 'logo.png'), Buffer.from(res.wide.split(',')[1], 'base64'));
        // Light wide variant (256x128) for email headers + print/PDF headers
        fs.writeFileSync(path.join(outDir, 'logo-wide-256.png'), Buffer.from(res.wide256.split(',')[1], 'base64'));

        const written = ['logo.png (wide master)'];
        for (const [key, dataUri] of Object.entries(res.pngs)) {
            const base64 = dataUri.split(',')[1];
            let fileName = null;
            if (key.startsWith('lockup-')) {
                const size = Number(key.split('-')[1]);
                fileName = size === 1024 ? 'logo-1024.png' : `logo-${size}.png`;
            } else {
                const size = Number(key.split('-')[1]);
                if (size === 180) fileName = 'apple-touch-icon.png';
                else if (size === 192) fileName = 'android-chrome-192x192.png';
                else if (size === 512) fileName = 'android-chrome-512x512.png';
            }
            if (fileName) {
                fs.writeFileSync(path.join(outDir, fileName), Buffer.from(base64, 'base64'));
                written.push(fileName);
            }
        }

        const favDir = path.join(outDir, '.favicon-src');
        fs.mkdirSync(favDir, { recursive: true });
        for (const size of [64, 48, 32, 16]) {
            const base64 = res.pngs['emblem-' + size].split(',')[1];
            fs.writeFileSync(path.join(favDir, `favicon-${size}.png`), Buffer.from(base64, 'base64'));
        }
        fs.writeFileSync(path.join(outDir, '.grid.json'), JSON.stringify(res.grid));
        fs.writeFileSync(path.join(outDir, '.emblem-box.json'), JSON.stringify(res.emblemBox));

        console.log('working image:', res.wideDim || '(see logo.png)');
        console.log('emblem box:', JSON.stringify(res.emblemBox));
        console.log('written:', written.join(', '));
        console.log('favicon sources: .favicon-src/favicon-{64,48,32,16}.png');
    } finally {
        c.input.end();
        chrome.kill();
        try { fs.rmSync(runtimeDir, { recursive: true, force: true }); } catch (e) {}
    }
}

main().catch((e) => { console.error(e.stack || e.message); process.exitCode = 1; });
