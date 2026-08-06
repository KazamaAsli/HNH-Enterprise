# Phase 6.0 — Enterprise UI/UX Modernization (Implementation Plan)

> **Source of truth:** `docs/MASTER_CONSTITUTION.md` (locked roadmap)
> **Design system:** UI UX Pro Max (https://github.com/nextlevelbuilder/ui-ux-pro-max-skill)
> Persisted system: `design-system/hnh-enterprise-erp/MASTER.md`

## Principles (from the Master Constitution + Pro Max)

- Business logic, controllers, models, routes, DB, translation keys and workflow
  are **untouched**. UI/UX only.
- Adapt the Pro Max design language — never copy verbatim.
- Clean Architecture, SOLID, DRY, KISS; reuse existing components; no CSS/JS duplication.
- Refactor, don't rewrite. Every change stays responsive (375/768/1024/1440) and
  keeps light/dark mode consistent.
- Pro Max priorities that drive this plan:
  1. Accessibility (contrast 4.5:1, focus rings, keyboard nav, aria-labels)
  2. Touch & interaction (≥44px targets, loading feedback, cursor-pointer)
  3. Performance (skeleton loading, no layout shift, lazy assets)
  4. Typography & color (semantic tokens, no raw hex in components)
  5. Animation (150–300ms, transform/opacity, reduced-motion)
  6. Forms & feedback (visible labels, inline errors, toast 3–5s auto-dismiss)
  7. Empty states (message + action, never blank)

## UI UX Pro Max — Installation (TUGAS 2, verified)

The official `ui-ux-pro-max` skill from `nextlevelbuilder/ui-ux-pro-max-skill`
(Anthropic Agent Skills format) is installed in this repository at
`.agents/skills/ui-ux-pro-max/`:

    npx skills add nextlevelbuilder/ui-ux-pro-max-skill --skill ui-ux-pro-max --yes

Verified: `SKILL.md` + `data/*.csv` (styles, colors, fonts, product types, UX
guidelines, motion, charts, stacks) + `references/` (quick-reference,
pro-rules) + `scripts/search.py`. The search tool runs locally:

    python .agents/skills/ui-ux-pro-max/scripts/search.py "<query>" --domain ux

The repository is used as a **design reference + design-intelligence
database** only — no runtime dependency is added to the application.

## Status

- ✅ **Dark/Light Mode Foundation** — `enterpriseTheme.css` + `enterpriseTheme.js`
  (html[data-theme], localStorage per-user, OS fallback, anti-FOUC)
- ✅ **Premium Dashboard** — KPI grid, income/expense chart, recent transactions,
  project progress, top receivables, empty states
- ✅ **Enterprise UI Kit** — `hnhUi.js` (toast + empty state + skeleton) adopted by
  every page via `userHome.php` without touching views
- ✅ **Enterprise Sidebar (6.1)** — `hnhSidebar.js` + CSS §23/§24 in
  `enterpriseTheme.css`. Desktop: mini rail (icon only) with hover-to-expand /
  hover-to-collapse, pin/unpin (remembered per-user), floating tooltip,
  smooth width/icon/text transitions, nested-menu animation, keyboard access
  (focus expands, Escape collapses). Mobile: drawer + dimmed overlay
  backdrop with tap-outside auto-close. Replaces the AdminLTE push-menu
  wiring removed in Phase 3.7.
- ✅ **Phase 6.1 browser-verified (bug-fix round)** — `tests/phase6_1_sidebar_ui_test.js`
  logs in with the seeded demo account and verifies the contract end-to-end in
  headless Chrome (26/26 checks, 0 console errors). Fixes found & applied:
  - `userHomeNavbar.css`: removed the `display:none !important` desktop hide of
    `admin-mobile-menu-trigger` (was defeating the Phase 6.1 re-show rule).
  - `enterpriseTheme.css`: un-hides `.menu-trigger-box` above 1026px
    (`!important` — `newDesign/style.css` hides the whole box there) and hides
    the now-redundant `.om` quick-links grid button (screen-list shows inline
    on desktop, so no duplicated quick actions).
  - `userHome.php`: pin icon `data-feather="pin"` → `data-feather="map-pin"`
    (the legacy feather bundle has no `pin` glyph — it made `feather.replace()`
    throw `toSvg` and abort icon replacement page-wide).
  - `hnhSidebar.js`: `feather.replace()` wrapped in try/catch so a bad icon
    elsewhere can never break the rail state sync.
  - Screenshots: `docs/screenshots/phase6_1/*.png` (dashboard, mini rail,
    hover-expanded, pinned, mobile drawer).
- ✅ **Phase 6.2 Branding Identity (finalized)** — production brand assets in
  `assets/branding/` derived from the official logo master (single source):
  - Assets: `logo.png` (1024×512 wide master), `logo.svg` (vector traced from
    the raster via `tests/branding_trace.py`, ~93% class fidelity), `logo-1024…64`
    (square app icons), `favicon.ico` (16/32/48/64), `apple-touch-icon.png`,
    `android-chrome-192x192.png`/`512x512.png`, `logo-wide-256.png` (light
    variant for email/print headers), `site.webmanifest`.
  - Regeneration: `node tests/branding_generate.js` (Chrome canvas resampling
    + emblem detection) → `python tests/branding_trace.py` (SVG) → favicon/manifest
    builder. Build intermediates `.grid.json`, `.emblem-box.json`, `.favicon-src/`
    live in `assets/branding/` (hidden, needed for regeneration).
  - Migrated every surface: app shell (favicon + PWA + manifest + title),
    login + 5 forgot-password views, sidebar/navbar/dashboard, mail templates,
    invoice/receipt print headers, 3 error pages, 2 updater views, print_server
    + qr_code utilities, installer logo. Browser title defaults to
    "HNH Enterprise ERP".
  - Removed obsolete logos: `images/hnh_logo.svg`, `images/favicon.ico`,
    `assets/media/logo.png` (audit: zero remaining app references). Seeded
    whitelabel logo/favicon FILES (same filenames, DB untouched) were replaced
    with the new brand so live pages show it. `tests/phase6_2_branding_test.php`
    (58 assertions) guards assets + all surfaces.
  - Known limitations (documented): the logo source is RGB without alpha, so
    the lockup renders as a white card in dark mode; the original 1774×887
    concept was superseded by the 1024×512 production master (original was not
    under git).

## Remaining roadmap targets (locked order)

### A. Component system (foundation layer)
- [x] A1 Design-token alignment: status/semantic tokens + elevation/radius scale
      in `enterpriseTheme.css` (light + dark blocks)
- [x] A2 Empty-state component standard (`hnh-empty-state` + auto-injection into
      empty DataTables/plain tables; translated label via `data-hnh-no-data`)
- [x] A3 Toast notification system (auto-dismiss 3–6.5s, `aria-live`, `role=alert`,
      dark-aware, converts legacy `.alert-wrapper .alert` banners globally)
- [x] A4 Skeleton loading (`.hnh-skeleton` shimmer + reveal, reduced-motion safe)

### B. Page components
- [x] B1 Professional tables (header band owned by userHomePolish.css; additions:
      action-button groups w/ 44px touch targets, DataTables toolbar focus,
      dark status badges, empty-state rows)
- [x] B2 Professional forms (error state, disabled, focus-visible rings; base
      fields stay in userHomePolish.css — DRY)
- [x] B3 Modern card language (owned by userHomePolish.css, verified token-driven)

### C. Navigation & interaction
- [x] C1 Sidebar modern audit + **Phase 6.1 mini rail, hover-to-expand /
      collapse, pin/unpin, tooltips, menu animation, mobile overlay**
      (hnhSidebar.js + enterpriseTheme.css §23; active/hover/focus-visible/
      reduced-motion verified)
- [x] C2 Fast navigation (sidebar active sync + create-action move already in
      list_create_action.js — verified, no changes needed)
- [x] C3 Animation tokens (`--hnh-duration-*`, `--hnh-ease`) + button press
      feedback + reduced-motion consistency

### D. Reports & performance
- [x] D1 Report polish (tfoot totals bands with semantic colors, stat-card radius)
- [x] D2 Performance (fonts already local, single global JS module, no reflow)
- [x] D3 Responsive audit (375/768/1024/1440 — toast safe-area, table density)

### E. Audit & finalize
- [x] E1 Phase 6 audit against every roadmap target
- [x] E2 Full regression suite (PHP + node)
- [x] E3 **Browser UI test** (headless Chrome, login + sidebar contract +
      console-error sweep) + visual screenshots
- [x] E4 Summary + Phase 6 COMPLETE declaration

## Workflow per step (constitution)

Analisis → Implementasi → Testing (lint, JS check, tests) → Bug fix → Review → Ringkasan

## Do / Don't

- **Do:** use `var(--hnh-*)` tokens; SVG icons (feather already in project); CSS
  transitions on transform/opacity only; aria labels; cursor-pointer.
- **Don't:** raw hex in new components; emoji as icons; instant state changes;
  animating width/height; layout-shifting hovers; breaking `data-theme` parity.
