#!/usr/bin/env python3
"""
HNH Enterprise ERP — logo.svg vector tracer (Phase 6.2).

Reads the classified grid produced by tests/branding_generate.js
(assets/branding/.grid.json, 960x480 nearest-palette classes) and emits a
clean vector `assets/branding/logo.svg`:

  - white background rect
  - marching-squares contours per colour class (navy/cyan/red/yellow/steel)
  - even-odd fill so holes (e.g. text inside the navy band) render correctly
  - Ramer-Douglas-Peucker simplification to keep the file lean

Usage: python tests/branding_trace.py
"""

import json
import os
import sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
GRID = os.path.join(ROOT, 'assets', 'branding', '.grid.json')
OUT = os.path.join(ROOT, 'assets', 'branding', 'logo.svg')

FILLS = {
    'N': '#001828',   # navy (dominant brand colour)
    'C': '#00c0c8',   # cyan / teal
    'R': '#f90100',   # red accent
    'Y': '#f8f900',   # yellow accent
    'S': '#9fb7cc',   # steel / light blue
}

# --- marching squares case table: for each 4-bit corner index, the edges
# --- crossed. Edges: 0=top(c0-c1) 1=right(c1-c2) 2=bottom(c2-c3) 3=left(c3-c0)
CASES = {
    0: [], 1: [0, 3], 2: [0, 1], 3: [1, 3],
    4: [1, 2], 5: [0, 3, 1, 2], 6: [0, 2], 7: [2, 3],
    8: [2, 3], 9: [0, 2], 10: [0, 1, 2, 3], 11: [1, 2],
    12: [1, 3], 13: [0, 1], 14: [0, 3], 15: [],
}


def load_grid(path):
    g = json.load(open(path, encoding='utf-8'))
    return g['W'], g['H'], g['rows']


def mask_for(rows, W, H, cls):
    m = [[0] * (W + 2) for _ in range(H + 2)]
    for y in range(H):
        row = rows[y]
        base = m[y + 1]
        for x in range(W):
            if row[x] == cls:
                base[x + 1] = 1
    return m


def trace_class(mask, W, H):
    """Return list of loops; each loop is a list of (x, y) points."""
    segments = []
    for j in range(H):
        for i in range(W):
            idx = (mask[j + 1][i + 1]
                   | (mask[j + 1][i + 2] << 1)
                   | (mask[j + 2][i + 2] << 2)
                   | (mask[j + 2][i + 1] << 3))
            edges = CASES[idx]
            for k in range(0, len(edges), 2):
                a, b = edges[k], edges[k + 1]
                # edge midpoints (in grid coordinates)
                pts = {
                    0: ((i + 1) + 0.0, j + 0.5),      # top mid
                    1: (i + 1 + 0.5, (j + 1) + 0.0),  # right mid
                    2: ((i + 1) + 0.0, j + 1 + 0.5),  # bottom mid
                    3: (i + 0.5, (j + 1) + 0.0),      # left mid
                }
                segments.append((pts[a], pts[b]))
    # stitch segments into loops
    from collections import defaultdict
    adj = defaultdict(list)
    for s, e in segments:
        adj[s].append(e)
        adj[e].append(s)
    loops = []
    used = set()
    for start, nbrs in adj.items():
        if start in used:
            continue
        loop = [start]
        used.add(start)
        cur = start
        prev = None
        for _ in range(len(adj)):
            nxt = None
            for cand in adj[cur]:
                if cand not in used or cand == prev:
                    if cand not in used:
                        nxt = cand
                        break
            if nxt is None:
                for cand in adj[cur]:
                    if cand == prev:
                        continue
                    nxt = cand
                    break
            if nxt is None or nxt == start:
                break
            loop.append(nxt)
            used.add(nxt)
            prev, cur = cur, nxt
        if len(loop) >= 3:
            loops.append(loop)
    return loops


def rdp(points, eps=0.7):
    """Ramer-Douglas-Peucker simplification."""
    if len(points) < 3:
        return points
    def dist(p, a, b):
        (x1, y1), (x2, y2) = a, b
        dx, dy = x2 - x1, y2 - y1
        if dx == 0 and dy == 0:
            return ((p[0] - x1) ** 2 + (p[1] - y1) ** 2) ** 0.5
        t = ((p[0] - x1) * dx + (p[1] - y1) * dy) / (dx * dx + dy * dy)
        t = max(0.0, min(1.0, t))
        qx, qy = x1 + t * dx, y1 + t * dy
        return ((p[0] - qx) ** 2 + (p[1] - qy) ** 2) ** 0.5
    def rec(pts):
        if len(pts) <= 2:
            return pts
        dmax, idx = -1, 0
        for i in range(1, len(pts) - 1):
            d = dist(pts[i], pts[0], pts[-1])
            if d > dmax:
                dmax, idx = d, i
        if dmax > eps:
            left = rec(pts[:idx + 1])
            right = rec(pts[idx:])
            return left[:-1] + right
        return [pts[0], pts[-1]]
    return rec(points)


def loop_bbox(loop):
    xs = [p[0] for p in loop]
    ys = [p[1] for p in loop]
    return max(xs) - min(xs), max(ys) - min(ys)


def path_d(loops, min_extent=3.5):
    parts = []
    for loop in loops:
        w, h = loop_bbox(loop)
        if w < min_extent or h < min_extent:
            continue  # drop speckle / antialiasing dots
        pts = rdp(loop, eps=1.0)
        if len(pts) < 3:
            continue
        d = 'M ' + ' '.join('%.1f %.1f' % p for p in pts) + ' Z'
        parts.append(d)
    return parts


def main():
    W, H, rows = load_grid(GRID)
    print('grid %dx%d' % (W, H))
    shapes = []
    for cls, fill in FILLS.items():
        mask = mask_for(rows, W, H, cls)
        loops = trace_class(mask, W, H)
        total = sum(len(l) for l in loops)
        print('%-4s loops=%d points=%d' % (cls, len(loops), total))
        if not loops:
            continue
        parts = path_d(loops)
        if parts:
            shapes.append(
                '<path d="%s" fill="%s" fill-rule="evenodd"/>'
                % (' '.join(parts), fill)
            )
            print('  kept %d loops for %s' % (len(parts), cls))
    svg = (
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 %d %d" '
        'role="img" aria-label="HNH Enterprise ERP" '
        'width="%d" height="%d">\n'
        '  <!-- HNH Enterprise ERP brand lockup (vectorized from the official '
        'master, identity preserved) -->\n'
        '  <rect x="0" y="0" width="%d" height="%d" fill="#ffffff"/>\n'
        '  %s\n'
        '</svg>\n'
    ) % (W, H, W, H, W, H, '\n  '.join(shapes))
    with open(OUT, 'w', encoding='utf-8') as f:
        f.write(svg)
    print('wrote', OUT, os.path.getsize(OUT), 'bytes')


if __name__ == '__main__':
    main()
