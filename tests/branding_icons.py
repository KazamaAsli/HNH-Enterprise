#!/usr/bin/env python3
"""
HNH Enterprise ERP — logo icon & variant assets (Phase 6.2 final polish).

Reads the classified grid produced by tests/branding_generate.js
(assets/branding/.grid.json, 960x480 nearest-palette) and the emblem crop
box (assets/branding/.emblem-box.json) and emits:

  - assets/branding/logo-icon.svg  — emblem on a white rounded square
    (mini sidebar, loading / splash, browser-tab icon, app icon)
  - assets/branding/favicon.svg    — same emblem artwork for the browser tab
  - assets/branding/logo-light.svg — full lockup, white card (light surfaces)
  - assets/branding/logo-dark.svg  — full lockup white card + hairline border
    so it separates cleanly from dark surfaces

The emblem is traced with the same marching-squares + RDP pipeline as
tests/branding_trace.py so the vector identity matches the raster master.

Usage: python tests/branding_icons.py
"""

import json
import os
import sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
GRID = os.path.join(ROOT, 'assets', 'branding', '.grid.json')
EMBLEM = os.path.join(ROOT, 'assets', 'branding', '.emblem-box.json')
OUT_DIR = os.path.join(ROOT, 'assets', 'branding')

sys.path.insert(0, os.path.join(ROOT, 'tests'))
import branding_trace as bt  # noqa: E402  (reuse the shared tracer pipeline)

# Classes that exist in the current grid (verified: C cyan, N navy, S steel, W white bg)
FILLS = {k: v for k, v in bt.FILLS.items() if k in ('C', 'N', 'S')}
BG = 'W'


def crop_masks(rows, x0, y0, side):
    """Per-class binary masks for the emblem crop region."""
    masks = {}
    for j in range(side):
        for i in range(side):
            cls = rows[y0 + j][x0 + i]
            if cls == BG:
                continue
            if cls not in FILLS:
                continue
            masks.setdefault(cls, [[0] * (side + 2) for _ in range(side + 2)])
            masks[cls][j + 1][i + 1] = 1
    return masks


def paths_from_masks(masks, side):
    """Trace all masks into a single even-odd path group."""
    shapes = []
    for cls in sorted(masks):
        loops = bt.trace_class(masks[cls], side, side)
        parts = bt.path_d(loops, min_extent=2.2)
        if parts:
            shapes.append(
                '<path d="%s" fill="%s" fill-rule="evenodd"/>'
                % (' '.join(parts), FILLS[cls])
            )
    return shapes


def emblem_svg(shapes, with_card=True, label='HNH Enterprise'):
    """Emblem artwork: white rounded square (card) + emblem paths."""
    rect = ''
    if with_card:
        rect = ('  <rect x="6" y="6" width="245" height="245" rx="58" '
                'fill="#ffffff"/>\n')
    return (
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 257 257" '
        'role="img" aria-label="%s" width="257" height="257">\n'
        '  <!-- %s brand emblem (vectorized from the official master) -->\n'
        '%s'
        '  %s\n'
        '</svg>\n'
    ) % (label, label, rect, '\n  '.join(shapes))


def full_lockup_svg(border=False):
    """Full lockup trace (same as branding_trace) with optional hairline border."""
    W, H, rows = bt.load_grid(GRID)
    shapes = []
    for cls in sorted(FILLS):
        mask = bt.mask_for(rows, W, H, cls)
        loops = bt.trace_class(mask, W, H)
        parts = bt.path_d(loops)
        if parts:
            shapes.append(
                '<path d="%s" fill="%s" fill-rule="evenodd"/>'
                % (' '.join(parts), FILLS[cls])
            )
    rect = '  <rect x="0" y="0" width="%d" height="%d" fill="#ffffff"/>' % (W, H)
    if border:
        rect += ('\n  <rect x="0.5" y="0.5" width="%d" height="%d" fill="none" '
                 'stroke="rgba(148,163,184,.45)" stroke-width="1"/>' % (W - 1, H - 1))
    return (
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 %d %d" '
        'role="img" aria-label="HNH Enterprise ERP" width="%d" height="%d">\n'
        '  %s\n'
        '  %s\n'
        '</svg>\n'
    ) % (W, H, W, H, rect, '\n  '.join(shapes))


def main():
    W, H, rows = bt.load_grid(GRID)
    emblem = json.load(open(EMBLEM, encoding='utf-8'))
    x0, y0, side = emblem['x'], emblem['y'], emblem['side']
    print('emblem crop x=%d y=%d side=%d' % (x0, y0, side))

    masks = crop_masks(rows, x0, y0, side)
    print('emblem classes:', sorted(masks))
    shapes = paths_from_masks(masks, side)

    out = [
        ('logo-icon.svg', emblem_svg(shapes, with_card=True), True),
        ('favicon.svg', emblem_svg(shapes, with_card=True), True),
        ('logo-light.svg', full_lockup_svg(border=False), False),
        ('logo-dark.svg', full_lockup_svg(border=True), False),
    ]
    for name, svg, _ in out:
        path = os.path.join(OUT_DIR, name)
        with open(path, 'w', encoding='utf-8') as f:
            f.write(svg)
        print('wrote %s (%d bytes, %d paths)' % (name, os.path.getsize(path), len(svg.split('<path')) - 1))


if __name__ == '__main__':
    main()
