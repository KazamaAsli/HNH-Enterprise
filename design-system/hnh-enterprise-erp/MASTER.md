# Design System Master File

> **LOGIC:** When building a specific page, first check `design-system/pages/[page-name].md`.
> If that file exists, its rules **override** this Master file.
> If not, strictly follow the rules below.

---

**Project:** HNH Enterprise ERP
**Generated:** 2026-08-05 17:44:23
**Category:** Smart Home/IoT Dashboard

---

## Global Rules

### Color Palette

| Role | Hex | CSS Variable |
|------|-----|--------------|
| Primary | `#0F172A` | `--color-primary` |
| On Primary | `#FFFFFF` | `--color-on-primary` |
| Secondary | `#1E293B` | `--color-secondary` |
| Accent/CTA | `#22C55E` | `--color-accent` |
| Background | `#020617` | `--color-background` |
| Foreground | `#F8FAFC` | `--color-foreground` |
| Muted | `#1A1E2F` | `--color-muted` |
| Border | `#334155` | `--color-border` |
| Destructive | `#EF4444` | `--color-destructive` |
| Ring | `#0F172A` | `--color-ring` |

**Color Notes:** Dark bg + green positive indicators

### Typography

- **Heading Font:** Fira Code
- **Body Font:** Fira Sans
- **Mood:** dashboard, data, analytics, code, technical, precise
- **Google Fonts:** [Fira Code + Fira Sans](https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600;700&family=Fira+Sans:wght@300;400;500;600;700&display=swap)

**CSS Import:**
```css
@import url('https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600;700&family=Fira+Sans:wght@300;400;500;600;700&display=swap');
```

### Spacing Variables

| Token | Value | Usage |
|-------|-------|-------|
| `--space-xs` | `4px` / `0.25rem` | Tight gaps |
| `--space-sm` | `8px` / `0.5rem` | Icon gaps, inline spacing |
| `--space-md` | `16px` / `1rem` | Standard padding |
| `--space-lg` | `24px` / `1.5rem` | Section padding |
| `--space-xl` | `32px` / `2rem` | Large gaps |
| `--space-2xl` | `48px` / `3rem` | Section margins |
| `--space-3xl` | `64px` / `4rem` | Hero padding |

### Shadow Depths

| Level | Value | Usage |
|-------|-------|-------|
| `--shadow-sm` | `0 1px 2px rgba(0,0,0,0.05)` | Subtle lift |
| `--shadow-md` | `0 4px 6px rgba(0,0,0,0.1)` | Cards, buttons |
| `--shadow-lg` | `0 10px 15px rgba(0,0,0,0.1)` | Modals, dropdowns |
| `--shadow-xl` | `0 20px 25px rgba(0,0,0,0.15)` | Hero images, featured cards |

---

## Component Specs

### Buttons

```css
/* Primary Button */
.btn-primary {
  background: #22C55E;
  color: white;
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  transition: all 200ms ease;
  cursor: pointer;
}

.btn-primary:hover {
  opacity: 0.9;
  transform: translateY(-1px);
}

/* Secondary Button */
.btn-secondary {
  background: transparent;
  color: #0F172A;
  border: 2px solid #0F172A;
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  transition: all 200ms ease;
  cursor: pointer;
}
```

### Cards

```css
.card {
  background: #020617;
  border-radius: 12px;
  padding: 24px;
  box-shadow: var(--shadow-md);
  transition: all 200ms ease;
  cursor: pointer;
}

.card:hover {
  box-shadow: var(--shadow-lg);
  transform: translateY(-2px);
}
```

### Inputs

```css
.input {
  padding: 12px 16px;
  border: 1px solid #E2E8F0;
  border-radius: 8px;
  font-size: 16px;
  transition: border-color 200ms ease;
}

.input:focus {
  border-color: #0F172A;
  outline: none;
  box-shadow: 0 0 0 3px #0F172A20;
}
```

### Modals

```css
.modal-overlay {
  background: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(4px);
}

.modal {
  background: white;
  border-radius: 16px;
  padding: 32px;
  box-shadow: var(--shadow-xl);
  max-width: 500px;
  width: 90%;
}
```

---

## Component Specs — Sidebar (Mini / Collapsed)

> Persisted Phase 6.1 contract (UI UX Pro Max design language). Expanded
> rail = `270px`, mini rail = `78px`. All values come from tokens; never
> hard-code hex in new sidebar rules. State classes live on `<html>` (like
> `data-theme`): `hnh-sidebar-collapsed` (persisted preference) and
> `hnh-sidebar-hover-expand` (transient hover state).

| Token | Value | Usage |
|-------|-------|-------|
| `--hnh-sidebar-width` | `270px` | Expanded rail |
| `--hnh-sidebar-mini-width` | `78px` | Collapsed icon rail |

**States (desktop ≥ 768px):**

- Expanded / Pinned: full labels + Today widget + in-place submenus.
- Mini (`html.hnh-sidebar-collapsed`, not hover-expanded): icon-only rail;
  brand text, Today widget, labels and menu headers hidden; labels fade out
  (`opacity`), icons scale to 40px tiles; submenus are hidden (`!important`).
- Hover-expand (`html.hnh-sidebar-collapsed.hnh-sidebar-hover-expand`): the
  rail grows back to `270px` and **overlays** the content (content offsets
  stay at the mini width); all labels/submenus reappear.
- Mobile (< 768px): drawer only (`body.sidebar-open`) + `.hnh-drawer-overlay`
  backdrop; tapping outside auto-closes.

**Interaction rules:**

- Hover the rail for ~220ms → smooth expand; leave → smooth collapse after
  ~140ms grace. A floating tooltip previews the label before expansion.
- Pin button (bottom of the sidebar): pins the expanded state (persisted
  `localStorage.hnh_sidebar = expanded`); unpin returns to mini. Pinned
  shows a rotated/highlighted icon.
- Keyboard: focusing the sidebar temporarily expands it; `Escape` collapses
  the hover state.
- Nested menus animate via `hnh-menu-in` (240ms fade/slide); the AdminLTE
  accordion uses `data-animation-speed="0"` and CSS owns the motion.

**Transitions:** width (`var(--hnh-duration-base)`), icon tile
(width/height/padding/radius), label opacity (`var(--hnh-duration-fast)`) —
all honour `prefers-reduced-motion`.

**Rail tooltip:**

```css
.hnh-sidebar-tooltip {
  position: fixed;
  padding: 7px 12px;
  border-radius: var(--hnh-radius-sm);
  background: var(--hnh-surface);
  color: var(--hnh-heading);
  box-shadow: var(--hnh-elevation-2);
  opacity: 0;
  transform: translateY(-50%) translateX(-4px);
  transition: opacity 150ms, transform 150ms;
}
.hnh-sidebar-tooltip.hnh-sidebar-tooltip-in {
  opacity: 1;
  transform: translateY(-50%) translateX(0);
}
```

## Brand Identity — HNH Enterprise ERP (Phase 6.2)

> Single source of brand assets: `assets/branding/` (no logo duplication
> elsewhere). All ERP surfaces reference this folder only.

| Asset | Purpose |
|-------|---------|
| `logo.png` | Wide lockup master (1024×512) — web/print fallback |
| `logo.svg` | Vector lockup (login, sidebar, navbar) |
| `logo-1024/512/256/192/128/64.png` | Square app icons (lockup centered) |
| `logo-wide-256.png` | Light wide variant — email + print/PDF headers |
| `favicon.ico` | Multi-size 16/32/48/64 tab icon |
| `apple-touch-icon.png` (180) | iOS home screen |
| `android-chrome-192x192.png` / `512x512.png` | PWA icons |
| `site.webmanifest` | PWA manifest (name: HNH Enterprise ERP) |

**Rules:**

- Every surface (login, shell, sidebar, navbar, mail, print, error, updater)
  takes its logo ONLY from `assets/branding/`.
- Browser title default = **HNH Enterprise ERP** (views normalize the stock
  "HNH Enterprise" whitelabel value; custom whitelabel names are respected).
- The lockup has a baked white background (RGB source, no alpha) — it renders
  as a white card in dark mode; this is intentional and consistent.
- Regenerate assets with `node tests/branding_generate.js` +
  `python tests/branding_trace.py` (committed tooling; build intermediates
  `.grid.json`, `.emblem-box.json`, `.favicon-src/` live under
  `assets/branding/`).
- Seeded whitelabel logo/favicon files under `images/` are copies of the brand
  assets (the DB references those filenames; the files carry the new brand).

**Sidebar rules:**

- Persist the collapsed preference per user (`localStorage.hnh_sidebar`).
- Dark mode reuses the same tokens — only the hover-expand shadow needs a
  dark variant (deeper black).
- Keep all collapsed rules inside `@media (min-width: 768px)`.
- Honour `prefers-reduced-motion` (0.01ms transitions, no menu animation).
- The tooltip must escape the rail's `overflow-x: hidden` (use `fixed`).
- Icons must exist in the legacy feather bundle: the pin button uses
  `data-feather="map-pin"` — the bundle has no `pin` glyph, and an unknown
  name makes `feather.replace()` throw and abort icon replacement page-wide.
- Desktop trigger: the hamburger doubles as the collapse control; keep
  `.menu-trigger-box` visible ≥1026px (`!important` beats
  `newDesign/style.css`) and hide the redundant `.om` grid button there.
- Verified end-to-end in headless Chrome (`tests/phase6_1_sidebar_ui_test.js`, 26/26).

---

## Style Guidelines

**Style:** Dark Mode (OLED)

**Keywords:** Dark theme, low light, high contrast, deep black, midnight blue, eye-friendly, OLED, night mode, power efficient

**Best For:** Night-mode apps, coding platforms, entertainment, eye-strain prevention, OLED devices, low-light

**Key Effects:** Minimal glow (text-shadow: 0 0 10px), dark-to-light transitions, low white emission, high readability, visible focus

### Page Pattern

**Pattern Name:** Real-Time / Operations Landing

- **Conversion Strategy:** For ops/security/iot products. Demo or sandbox link. Trust signals.
- **CTA Placement:** Primary CTA in nav + After metrics
- **Section Order:** 1. Hero (product + live preview or status), 2. Key metrics/indicators, 3. How it works, 4. CTA (Start trial / Contact)

---

## Anti-Patterns (Do NOT Use)

- ❌ Slow updates
- ❌ No automation

### Additional Forbidden Patterns

- ❌ **Emojis as icons** — Use SVG icons (Heroicons, Lucide, Simple Icons)
- ❌ **Missing cursor:pointer** — All clickable elements must have cursor:pointer
- ❌ **Layout-shifting hovers** — Avoid scale transforms that shift layout
- ❌ **Low contrast text** — Maintain 4.5:1 minimum contrast ratio
- ❌ **Instant state changes** — Always use transitions (150-300ms)
- ❌ **Invisible focus states** — Focus states must be visible for a11y

---

## Pre-Delivery Checklist

Before delivering any UI code, verify:

- [ ] No emojis used as icons (use SVG instead)
- [ ] All icons from consistent icon set (Heroicons/Lucide)
- [ ] `cursor-pointer` on all clickable elements
- [ ] Hover states with smooth transitions (150-300ms)
- [ ] Light mode: text contrast 4.5:1 minimum
- [ ] Focus states visible for keyboard navigation
- [ ] `prefers-reduced-motion` respected
- [ ] Responsive: 375px, 768px, 1024px, 1440px
- [ ] No content hidden behind fixed navbars
- [ ] No horizontal scroll on mobile
