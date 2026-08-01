# PWA Design — SEEPOS (iRestora PLUS)

**Date:** 2026-07-26  
**Project:** iRestora PLUS Restaurant POS (CodeIgniter 3)

---

## Overview

Add PWA (Progressive Web App) installability to the full iRestora PLUS system so users can install it on their device homescreen. No offline support required — the app always requires an active internet connection. The PWA is installable-only with `display: standalone` so no browser toolbar appears.

---

## Architecture

Three components:

1. **`Manifest.php` controller** — CI controller serving `/manifest.json` as dynamic JSON. Reads app name, icons, and start URL from config. Supports white-label via existing `getWhiteLabel()` helper.

2. **`sw.js`** — Minimal service worker at project root. Required by browsers for installability. Does nothing except register `install` and `fetch` passthrough events.

3. **`userHome.php` layout injection** — Four lines added after existing `<head>` tags: `<link rel="manifest">`, two Apple meta tags, and a SW registration `<script>`.

---

## Manifest JSON (Dynamic)

Endpoint: `GET /manifest.json`  
Controller: `application/controllers/Manifest.php`

```json
{
  "name": "SEEPOS",
  "short_name": "SEEPOS",
  "start_url": "/authentication",
  "display": "standalone",
  "background_color": "#ffffff",
  "theme_color": "#ffffff",
  "icons": [
    { "src": "/assets/icons/icon-192.png", "sizes": "192x192", "type": "image/png" },
    { "src": "/assets/icons/icon-512.png", "sizes": "512x512", "type": "image/png" }
  ]
}
```

White-label support: if `getWhiteLabel()->site_name` is set, use it as `name` and `short_name`.

---

## Icons

Source: `assets/media/logo.png`  
Generated via PHP GD, saved as static files:

- `assets/icons/icon-192.png` — 192×192
- `assets/icons/icon-512.png` — 512×512

Generation runs once via a dedicated `generate_icons()` method on the Manifest controller, called during implementation setup.

---

## Service Worker

File: `sw.js` at project root.

```js
self.addEventListener('install', e => self.skipWaiting());
self.addEventListener('fetch', e => e.respondWith(fetch(e.request)));
```

Registered from `userHome.php` via inline script:

```js
if ('serviceWorker' in navigator) {
  navigator.serviceWorker.register('/sw.js');
}
```

---

## Layout Changes

File: `application/views/userHome.php`  
Inject after line 88 (after existing `<head>` assets):

```html
<link rel="manifest" href="<?php echo base_url(); ?>manifest.json">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="SEEPOS">
<script>if('serviceWorker' in navigator){navigator.serviceWorker.register('<?php echo base_url(); ?>sw.js');}</script>
```

---

## Routing

Add to `application/config/routes.php`:

```php
$route['manifest.json'] = 'Manifest/index';
```

---

## Files Changed / Created

| File | Action |
|------|--------|
| `application/controllers/Manifest.php` | Create |
| `application/config/routes.php` | Edit — add manifest route |
| `assets/icons/icon-192.png` | Generate from logo via PHP GD |
| `assets/icons/icon-512.png` | Generate from logo via PHP GD |
| `sw.js` | Create at root |
| `application/views/userHome.php` | Edit — inject 4 lines |

---

## Out of Scope

- Offline support (not requested)
- Push notifications
- Background sync
- Splash screen (not requested)
- Per-outlet different PWA configs (can be added later via white-label)
