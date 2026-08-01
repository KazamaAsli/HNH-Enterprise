# Persistent Category Navigation Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Keep a Category action available in the main POS and QR self-order catalogue at every supported viewport, with a mobile action that switches to Products and opens an accessible category sheet.

**Architecture:** Keep the existing PHP-rendered category data and legacy product-filter handlers as the source of truth. Add a small dependency-free category-navigation controller that coordinates responsive triggers, pane switching, open/close state, focus, and synchronized active styling; the current category rail remains available on wide desktop.

**Tech Stack:** CodeIgniter 3 PHP views, jQuery 3.3.1, plain CSS, Node.js built-in `node:test`

## Global Constraints

- Apply the same component to normal POS and QR self-order through `application/views/sale/POS/main_screen.php`.
- Do not change category queries, sorting, permissions, or controller/model data.
- Preserve `.category_button` and `.button_category_show_all1` as the authoritative legacy filtering hooks.
- Category must be reachable at 360, 390, 768, 1024, and 1366 pixel widths.
- Mobile Category must switch to Products before opening the category sheet.
- Interactive targets must be at least 44 by 44 pixels with at least 8 pixels between adjacent targets where space permits.
- Keep the Category button and category rail visible and synchronized at 1300 pixels and above.
- Do not add npm, Composer, or frontend framework dependencies.
- Respect `prefers-reduced-motion`.
- The current workspace is not a Git repository; each task ends with a verification checkpoint instead of a commit.

---

## File Structure

- Create `assets/POS/js/pos-category-navigation.js`
  - Owns category UI state and DOM event orchestration only.
  - Calls the existing Products control and category links instead of
    reimplementing product filtering.
- Create `tests/pos_category_navigation_test.js`
  - Uses `node:test` for pure-controller behavior and static integration
    contracts.
- Modify `application/views/sale/POS/main_screen.php`
  - Adds mobile, My Orders modal, and toolbar triggers; accessible responsive
    panel markup; category data attributes; and the new script include.
- Modify `assets/POS/css/pos-redesign.css`
  - Adds the persistent trigger, popover, bottom sheet, backdrop, focus,
    breakpoint, and reduced-motion styling.
- Modify `assets/POS/js/pos-redesign.js`
  - Removes the old rail-only active-state ownership after the new shared
    controller takes over.

---

### Task 1: Build the Testable Category State Controller

**Files:**
- Create: `tests/pos_category_navigation_test.js`
- Create: `assets/POS/js/pos-category-navigation.js`

**Interfaces:**
- Produces: `PosCategoryNavigation.createController(adapter)`
- Adapter methods:
  - `isMobile(): boolean`
  - `showProducts(): void`
  - `setOpen(open: boolean): void`
  - `focusPanel(): void`
  - `restoreFocus(trigger: object|null): void`
  - `syncActive(categoryId: string): void`
- Controller methods:
  - `openFrom(trigger: object|null): void`
  - `toggleFrom(trigger: object|null): void`
  - `close(restoreFocus?: boolean): void`
  - `select(categoryId: string): void`
  - `isOpen(): boolean`

- [ ] **Step 1: Write failing controller tests**

Create `tests/pos_category_navigation_test.js`:

```js
"use strict";

const assert = require("node:assert/strict");
const test = require("node:test");
const {
    createController
} = require("../assets/POS/js/pos-category-navigation.js");

function createFixture(options = {}) {
    const calls = [];
    const trigger = { id: "category-trigger" };
    const adapter = {
        isMobile: () => options.mobile !== false,
        showProducts: () => calls.push(["showProducts"]),
        setOpen: (open) => calls.push(["setOpen", open]),
        focusPanel: () => calls.push(["focusPanel"]),
        restoreFocus: (element) => calls.push(["restoreFocus", element]),
        syncActive: (categoryId) => calls.push(["syncActive", categoryId])
    };

    return {
        adapter,
        calls,
        controller: createController(adapter),
        trigger
    };
}

test("mobile category action opens Products before the category surface", () => {
    const fixture = createFixture();

    fixture.controller.openFrom(fixture.trigger);

    assert.deepEqual(fixture.calls, [
        ["showProducts"],
        ["setOpen", true],
        ["focusPanel"]
    ]);
    assert.equal(fixture.controller.isOpen(), true);
});

test("desktop category action does not change the active POS pane", () => {
    const fixture = createFixture({ mobile: false });

    fixture.controller.openFrom(fixture.trigger);

    assert.deepEqual(fixture.calls, [
        ["setOpen", true],
        ["focusPanel"]
    ]);
});

test("selecting a category synchronizes state, closes, and restores focus", () => {
    const fixture = createFixture();

    fixture.controller.openFrom(fixture.trigger);
    fixture.calls.length = 0;
    fixture.controller.select("17");

    assert.deepEqual(fixture.calls, [
        ["syncActive", "17"],
        ["setOpen", false],
        ["restoreFocus", fixture.trigger]
    ]);
    assert.equal(fixture.controller.isOpen(), false);
});

test("toggle closes an open surface without reopening Products", () => {
    const fixture = createFixture();

    fixture.controller.openFrom(fixture.trigger);
    fixture.calls.length = 0;
    fixture.controller.toggleFrom(fixture.trigger);

    assert.deepEqual(fixture.calls, [
        ["setOpen", false],
        ["restoreFocus", fixture.trigger]
    ]);
});
```

- [ ] **Step 2: Run the test and confirm the missing-module failure**

Run:

```powershell
node --test tests/pos_category_navigation_test.js
```

Expected: FAIL with `Cannot find module '../assets/POS/js/pos-category-navigation.js'`.

- [ ] **Step 3: Implement the minimal UMD controller**

Create `assets/POS/js/pos-category-navigation.js`:

```js
(function (root, factory) {
    "use strict";

    const api = factory();

    if (typeof module === "object" && module.exports) {
        module.exports = api;
    }

    if (root) {
        root.PosCategoryNavigation = api;
    }
})(typeof window !== "undefined" ? window : null, function () {
    "use strict";

    function createController(adapter) {
        let open = false;
        let lastTrigger = null;

        function close(restoreFocus) {
            if (!open) {
                return;
            }

            open = false;
            adapter.setOpen(false);

            if (restoreFocus !== false) {
                adapter.restoreFocus(lastTrigger);
            }
        }

        function openFrom(trigger) {
            lastTrigger = trigger || null;

            if (adapter.isMobile()) {
                adapter.showProducts();
            }

            open = true;
            adapter.setOpen(true);
            adapter.focusPanel();
        }

        function toggleFrom(trigger) {
            if (open) {
                close(true);
                return;
            }

            openFrom(trigger);
        }

        function select(categoryId) {
            adapter.syncActive(String(categoryId));
            close(true);
        }

        return {
            close,
            isOpen: function () {
                return open;
            },
            openFrom,
            select,
            toggleFrom
        };
    }

    return {
        createController
    };
});
```

- [ ] **Step 4: Run the controller tests**

Run:

```powershell
node --test tests/pos_category_navigation_test.js
node --check assets/POS/js/pos-category-navigation.js
```

Expected: four tests PASS and the syntax check exits with code 0.

- [ ] **Step 5: Record the Task 1 checkpoint**

Verify that only these new files are in scope:

```powershell
Get-Item tests\pos_category_navigation_test.js, assets\POS\js\pos-category-navigation.js |
    Select-Object FullName,Length
```

Expected: both files exist and have non-zero lengths.

---

### Task 2: Add Shared POS Markup and Browser Orchestration

**Files:**
- Modify: `tests/pos_category_navigation_test.js`
- Modify: `application/views/sale/POS/main_screen.php:321-330`
- Modify: `application/views/sale/POS/main_screen.php:983-1014`
- Modify: `application/views/sale/POS/main_screen.php:1336-1349`
- Modify: `application/views/sale/POS/main_screen.php:2737-2741`
- Modify: `application/views/sale/POS/main_screen.php:4653-4656`
- Modify: `assets/POS/js/pos-category-navigation.js`

**Interfaces:**
- Consumes: `createController(adapter)` from Task 1.
- Consumes: existing `.show_product`, `.category_button`, and
  `.button_category_show_all1` behavior.
- Produces:
  - `.pos-category-trigger--mobile`
  - `.pos-category-trigger--modal`
  - `.pos-category-trigger--toolbar`
  - `#pos-category-surface`
  - `#pos-category-panel`
  - `[data-category-id]`
  - `PosCategoryNavigation.mount(jQuery, window, document)`

- [ ] **Step 1: Add failing markup and wiring contract tests**

Append to `tests/pos_category_navigation_test.js`:

```js
const fs = require("node:fs");
const path = require("node:path");

const viewSource = fs.readFileSync(
    path.resolve(__dirname, "../application/views/sale/POS/main_screen.php"),
    "utf8"
);
const browserSource = fs.readFileSync(
    path.resolve(__dirname, "../assets/POS/js/pos-category-navigation.js"),
    "utf8"
);

test("POS view exposes mobile and toolbar category triggers for one panel", () => {
    assert.match(viewSource, /pos-category-trigger--mobile/);
    assert.match(viewSource, /pos-category-trigger--modal/);
    assert.match(viewSource, /pos-category-trigger--toolbar/);
    assert.match(viewSource, /id="pos-category-panel"/);
    assert.match(viewSource, /aria-controls="pos-category-panel"/);
    assert.match(viewSource, /data-category-id="all"/);
    assert.match(viewSource, /data-category-id="'\s*\.\s*\$category_id/);
});

test("POS view loads the category controller after the POS redesign script", () => {
    const redesignIndex = viewSource.indexOf("assets/POS/js/pos-redesign.js");
    const categoryIndex = viewSource.indexOf(
        "assets/POS/js/pos-category-navigation.js"
    );

    assert.ok(redesignIndex >= 0);
    assert.ok(categoryIndex > redesignIndex);
});

test("browser orchestration reuses Products and legacy category hooks", () => {
    assert.match(browserSource, /function mount\(\$, win, doc\)/);
    assert.match(browserSource, /\.show_product/);
    assert.match(browserSource, /\.category_button/);
    assert.match(browserSource, /\.button_category_show_all1/);
    assert.match(browserSource, /\.cus_pos_modal\.active/);
    assert.match(browserSource, /keydown\.posCategory/);
    assert.match(browserSource, /orientationchange\.posCategory/);
});
```

- [ ] **Step 2: Run the focused test and confirm contract failures**

Run:

```powershell
node --test tests/pos_category_navigation_test.js
```

Expected: the four controller tests PASS and the new markup/wiring tests FAIL.

- [ ] **Step 3: Add stable category IDs to the server-rendered links**

In `application/views/sale/POS/main_screen.php`, replace the category loop body
with:

```php
foreach($menu_categories as $single_category){
    $category_id = escape_output($single_category->id);
    $category_name = getPlanText($single_category->category_name);
    $cateogry_slide_to_show .=
        '<li><a href="#" class="category_button"'
        .' id="button_category_'.$category_id.'"'
        .' data-category-id="'.$category_id.'">'
        .$category_name
        .'</a></li>';
}
```

Keep the legacy `button_category_{id}` ID because
`frequent_changing/js/pos_script_v7.3.js` derives the filtered product holder
from it.

- [ ] **Step 4: Add the persistent mobile Category trigger**

In `.top_header_for_mobile .for-mobile-mode`, insert immediately after the
existing `.show_product` button:

```php
<button
    type="button"
    class="pos-category-trigger pos-category-trigger--mobile bg__purple"
    aria-controls="pos-category-panel"
    aria-expanded="false">
    <i class="fas fa-layer-group" aria-hidden="true"></i>
    <span><?php echo lang('category'); ?></span>
</button>
```

This location makes the trigger available in both normal POS and QR
self-order because the mode branches occur around it rather than around the
new button.

- [ ] **Step 5: Add Category to the My Orders modal header**

In the header of `.cus_pos_modal_feature_sale_modal`, insert this button
between `.self_order_title` and `.pos__modal__close`:

```php
<button
    type="button"
    class="pos-category-trigger pos-category-trigger--modal bg__purple"
    aria-controls="pos-category-panel"
    aria-expanded="false">
    <i class="fas fa-layer-group" aria-hidden="true"></i>
    <span><?php echo lang('category'); ?></span>
</button>
```

This shared modal is used for My Orders in the QR flow. The trigger is also
safe in its normal POS feature-sales use because it only exits the modal and
returns to the already-visible catalogue.

- [ ] **Step 6: Replace the compact category wrapper with an accessible panel**

Replace the existing `.cat-list-wrapper` block inside `.search-category-form`
with:

```php
<div class="cat-list-wrapper" id="pos-category-surface">
    <button
        type="button"
        class="pos-category-trigger pos-category-trigger--toolbar bg__purple"
        aria-controls="pos-category-panel"
        aria-expanded="false">
        <span><?php echo lang('category'); ?></span>
        <i class="fas fa-angle-down" aria-hidden="true"></i>
    </button>

    <button
        type="button"
        class="pos-category-backdrop pos-category-dismiss"
        tabindex="-1"
        aria-hidden="true"></button>

    <div
        class="pos-category-panel"
        id="pos-category-panel"
        role="region"
        aria-labelledby="pos-category-title"
        aria-modal="false"
        tabindex="-1">
        <div class="pos-category-panel__header">
            <h2 id="pos-category-title"><?php echo lang('category'); ?></h2>
            <button
                type="button"
                class="pos-category-close pos-category-dismiss"
                aria-label="<?php echo lang('close'); ?>">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>
        <ul class="list-of-item" id="pos-category-options">
            <li>
                <a
                    href="#"
                    class="button_category_show_all1"
                    data-category-id="all"><?php echo lang('all'); ?></a>
            </li>
            <?php echo ($cateogry_slide_to_show)?>
        </ul>
    </div>
</div>
```

In the wide desktop rail, add `data-category-id="all"` to its existing All
link. The category links already receive their IDs from Step 3 because both
surfaces reuse `$cateogry_slide_to_show`.

- [ ] **Step 7: Add browser mounting and DOM adapter behavior**

Before the final `return` in `assets/POS/js/pos-category-navigation.js`, add a
`mount` function with these responsibilities:

```js
function mount($, win, doc) {
    const $body = $("body");
    const mobileQuery = win.matchMedia("(max-width: 700px)");
    let controller;

    function isMobile() {
        return mobileQuery.matches;
    }

    function syncActive(categoryId) {
        const selector =
            '[data-category-id="' + String(categoryId).replace(/"/g, '\\"') + '"]';

        $(".category_button, .button_category_show_all1")
            .removeClass("is-active")
            .removeAttr("aria-current");
        $(selector).addClass("is-active").attr("aria-current", "true");
    }

    function setOpen(open) {
        const mobile = isMobile();

        $("#pos-category-surface").toggleClass("active", open);
        $(".pos-category-trigger").attr("aria-expanded", String(open));
        $body.toggleClass("pos-category-open", open && mobile);
        $("#pos-category-panel")
            .attr("role", mobile ? "dialog" : "region")
            .attr("aria-modal", mobile && open ? "true" : "false");
    }

    function getFocusablePanelItems() {
        return $("#pos-category-panel")
            .find('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])')
            .filter(":visible");
    }

    controller = createController({
        isMobile,
        showProducts: function () {
            $(".show_product").first().trigger("click");
        },
        setOpen,
        focusPanel: function () {
            win.setTimeout(function () {
                if (isMobile()) {
                    $("#pos-category-panel").trigger("focus");
                }
            }, 0);
        },
        restoreFocus: function (trigger) {
            if (trigger && typeof trigger.focus === "function") {
                trigger.focus();
            }
        },
        syncActive
    });

    $(doc)
        .off(".posCategory")
        .on("click.posCategory", ".pos-category-trigger", function (event) {
            event.preventDefault();

            if ($(event.currentTarget).hasClass("pos-category-trigger--modal")) {
                $(".cus_pos_modal.active .pos__modal__close")
                    .first()
                    .trigger("click");
            }

            controller.toggleFrom(event.currentTarget);
        })
        .on("click.posCategory", ".pos-category-dismiss", function (event) {
            event.preventDefault();
            controller.close(true);
        })
        .on(
            "click.posCategory",
            ".category_button, .button_category_show_all1",
            function (event) {
                event.preventDefault();
                controller.select($(this).attr("data-category-id") || "all");
            }
        )
        .on("keydown.posCategory", function (event) {
            if (event.key === "Escape") {
                controller.close(true);
                return;
            }

            if (
                event.key !== "Tab" ||
                !controller.isOpen() ||
                !isMobile()
            ) {
                return;
            }

            const $items = getFocusablePanelItems();
            if (!$items.length) {
                event.preventDefault();
                $("#pos-category-panel").trigger("focus");
                return;
            }

            const first = $items.get(0);
            const last = $items.get($items.length - 1);

            if (event.shiftKey && doc.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && doc.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        })
        .on("click.posCategory", function (event) {
            if (
                controller.isOpen() &&
                !isMobile() &&
                !$(event.target).closest(
                    "#pos-category-surface, .pos-category-trigger"
                ).length
            ) {
                controller.close(false);
            }
        });

    $(win)
        .off(".posCategory")
        .on(
            "resize.posCategory orientationchange.posCategory",
            function () {
                controller.close(false);
            }
        );

    syncActive("all");
    return controller;
}
```

Expose and initialize it by changing the returned API to:

```js
const api = {
    createController,
    mount
};

if (
    typeof window !== "undefined" &&
    window.jQuery &&
    window.document
) {
    window.jQuery(function () {
        api.mount(window.jQuery, window, window.document);
    });
}

return api;
```

Keep this initialization inside the factory, after `mount` is defined.

- [ ] **Step 8: Load the browser module**

Immediately after the existing `pos-redesign.js` include in
`main_screen.php`, add:

```php
<script src="<?php echo base_url(); ?>assets/POS/js/pos-category-navigation.js?v=1.0"></script>
```

- [ ] **Step 9: Run markup, behavior, and syntax checks**

Run:

```powershell
node --test tests/pos_category_navigation_test.js
node --check assets/POS/js/pos-category-navigation.js
php -l application/views/sale/POS/main_screen.php
```

Expected: seven tests PASS, JavaScript syntax exits 0, and PHP reports
`No syntax errors detected`.

---

### Task 3: Implement the Responsive Popover and Mobile Bottom Sheet

**Files:**
- Modify: `tests/pos_category_navigation_test.js`
- Modify: `assets/POS/css/pos-redesign.css:871-1031`
- Modify: `assets/POS/css/pos-redesign.css:1685-1699`
- Modify: `assets/POS/css/pos-redesign.css:1713-1850`

**Interfaces:**
- Consumes: `.active` on `#pos-category-surface`, `body.pos-category-open`,
  and the markup hooks from Task 2.
- Produces:
  - Persistent toolbar trigger from 701px upward.
  - Mobile trigger and five-column navigation at 700px and below.
  - Anchored popover for 701px through compact desktop.
  - Fixed bottom sheet and backdrop for mobile.

- [ ] **Step 1: Add failing responsive CSS contract tests**

Append to `tests/pos_category_navigation_test.js`:

```js
const cssSource = fs.readFileSync(
    path.resolve(__dirname, "../assets/POS/css/pos-redesign.css"),
    "utf8"
);

test("category CSS keeps touch targets and the wide trigger visible", () => {
    assert.match(
        cssSource,
        /\.pos-category-trigger[\s\S]*min-height:\s*44px/
    );
    assert.match(
        cssSource,
        /@media \(min-width:\s*1300px\)[\s\S]*cat-list-wrapper[\s\S]*display:\s*block\s*!important/
    );
});

test("mobile category CSS defines a sheet, backdrop, and five actions", () => {
    assert.match(
        cssSource,
        /@media \(max-width:\s*700px\)[\s\S]*grid-template-columns:\s*repeat\(5/
    );
    assert.match(
        cssSource,
        /@media \(max-width:\s*700px\)[\s\S]*pos-category-panel[\s\S]*position:\s*fixed/
    );
    assert.match(
        cssSource,
        /pos-category-backdrop[\s\S]*position:\s*fixed/
    );
});

test("category motion honors reduced-motion preferences", () => {
    assert.match(
        cssSource,
        /@media \(prefers-reduced-motion:\s*reduce\)[\s\S]*pos-category-panel/
    );
});
```

- [ ] **Step 2: Run the focused test and confirm CSS failures**

Run:

```powershell
node --test tests/pos_category_navigation_test.js
```

Expected: controller and markup tests PASS; the three new CSS tests FAIL.

- [ ] **Step 3: Add shared trigger, panel, and active-state styles**

Append a clearly labelled `Persistent category navigation` section to
`assets/POS/css/pos-redesign.css`:

```css
/* Persistent category navigation */
.pos-redesign .pos-category-trigger {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  min-width: 44px;
  min-height: 44px;
  touch-action: manipulation;
}

.pos-redesign .pos-category-trigger:focus-visible,
.pos-redesign .pos-category-close:focus-visible,
.pos-redesign .pos-category-panel .list-of-item a:focus-visible {
  outline: 3px solid var(--pos-primary-border);
  outline-offset: 2px;
}

.pos-redesign .pos-category-trigger[aria-expanded="true"] .fa-angle-down {
  transform: rotate(180deg);
}

.pos-redesign .pos-category-trigger .fa-angle-down {
  transition: transform 180ms ease;
}

.pos-redesign .pos-category-trigger--mobile {
  display: none;
}

.pos-redesign .pos-category-trigger--modal {
  margin-left: auto;
  padding: 0 14px;
}

.pos-redesign #main_part .main_right .search-category-form .cat-list-wrapper {
  display: block !important;
  position: relative;
  flex: 0 0 124px;
  width: 124px;
  margin-left: 0;
}

.pos-redesign .pos-category-panel {
  position: absolute;
  top: calc(100% + 6px);
  right: 0;
  width: min(280px, calc(100vw - 24px));
  max-height: min(60vh, 480px);
  padding: 8px;
  overflow: hidden;
  background: var(--pos-surface);
  border: 1px solid var(--pos-border);
  border-radius: var(--pos-radius-md);
  box-shadow: var(--pos-shadow-lg);
  opacity: 0;
  visibility: hidden;
  pointer-events: none;
  transform: translateY(8px);
  transition:
    opacity 180ms ease,
    transform 180ms ease,
    visibility 180ms ease;
  z-index: 80;
}

.pos-redesign .cat-list-wrapper.active .pos-category-panel {
  opacity: 1;
  visibility: visible;
  pointer-events: auto;
  transform: translateY(0);
}

.pos-redesign .pos-category-panel__header {
  display: none;
}

.pos-redesign .pos-category-panel .list-of-item {
  position: static !important;
  width: 100% !important;
  height: auto !important;
  max-height: min(56vh, 440px);
  margin: 0;
  padding: 0;
  overflow-y: auto;
  opacity: 1 !important;
  pointer-events: auto !important;
  transform: none !important;
  box-shadow: none !important;
}

.pos-redesign .pos-category-panel .list-of-item a {
  display: flex !important;
  align-items: center;
  min-height: 44px;
  padding: 10px 12px !important;
  white-space: normal;
}

.pos-redesign .pos-category-panel .list-of-item a.is-active,
.pos-redesign .category-list .list-of-item a.is-active {
  color: var(--pos-primary-strong) !important;
  background: var(--pos-primary-soft) !important;
  border-color: var(--pos-primary-border) !important;
}

.pos-redesign .pos-category-backdrop {
  display: none;
}

@media (min-width: 1300px) {
  .pos-redesign
    #main_part
    .main_right
    .search-category-form
    .cat-list-wrapper {
    display: block !important;
  }
}
```

- [ ] **Step 4: Add the mobile navigation and bottom-sheet styles**

Append after the shared rules:

```css
@media (max-width: 700px) {
  .pos-redesign .top_header_for_mobile .for-mobile-mode {
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 6px;
  }

  .pos-redesign .pos-category-trigger--mobile {
    display: inline-flex;
  }

  .pos-redesign
    #main_part
    .main_right
    .search-category-form
    .cat-list-wrapper {
    display: block !important;
    flex: 0 0 0;
    width: 0;
    margin: 0;
  }

  .pos-redesign .pos-category-trigger--toolbar {
    display: none;
  }

  .pos-redesign .pos-category-backdrop {
    position: fixed;
    inset: 0;
    display: block;
    width: 100vw;
    height: 100vh;
    padding: 0;
    background: rgba(15, 23, 42, 0.48);
    border: 0;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition:
      opacity 180ms ease,
      visibility 180ms ease;
    z-index: 89;
  }

  .pos-redesign .cat-list-wrapper.active .pos-category-backdrop {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
  }

  .pos-redesign .pos-category-panel {
    position: fixed;
    top: auto;
    right: 0;
    bottom: 0;
    left: 0;
    width: 100%;
    max-height: min(72vh, 560px);
    padding:
      12px
      12px
      calc(12px + env(safe-area-inset-bottom));
    border: 0;
    border-radius: 18px 18px 0 0;
    opacity: 1;
    visibility: visible;
    pointer-events: none;
    transform: translateY(105%);
    z-index: 90;
  }

  .pos-redesign .cat-list-wrapper.active .pos-category-panel {
    pointer-events: auto;
    transform: translateY(0);
  }

  .pos-redesign .pos-category-panel__header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 44px;
    margin-bottom: 8px;
  }

  .pos-redesign .pos-category-panel__header h2 {
    margin: 0;
    color: var(--pos-text);
    font-size: 18px;
  }

  .pos-redesign .pos-category-close {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    padding: 0;
    color: var(--pos-text);
    background: var(--pos-surface-subtle);
    border: 1px solid var(--pos-border);
    border-radius: 50%;
  }

  .pos-redesign .pos-category-panel .list-of-item {
    max-height: calc(min(72vh, 560px) - 76px);
  }

  body.pos-redesign.pos-category-open {
    overflow: hidden;
    overscroll-behavior: contain;
  }
}

@media (max-width: 420px) {
  .pos-redesign .top_header_for_mobile .for-mobile-mode {
    grid-template-columns: repeat(5, minmax(0, 1fr));
  }
}

@media (prefers-reduced-motion: reduce) {
  .pos-redesign .pos-category-panel,
  .pos-redesign .pos-category-backdrop,
  .pos-redesign .pos-category-trigger .fa-angle-down {
    transition: none !important;
  }
}
```

- [ ] **Step 5: Run CSS contracts and all focused checks**

Run:

```powershell
node --test tests/pos_category_navigation_test.js
node --check assets/POS/js/pos-category-navigation.js
```

Expected: all ten tests PASS and JavaScript syntax exits 0.

- [ ] **Step 6: Record the Task 3 checkpoint**

Confirm that the final appended rules override the legacy hide rules:

```powershell
rg -n "Persistent category navigation|repeat\\(5|pos-category-panel|prefers-reduced-motion" `
    assets/POS/css/pos-redesign.css
```

Expected: the shared rules and mobile/reduced-motion blocks are present after
the existing responsive rules.

---

### Task 4: Remove Competing Rail State and Verify Both POS Modes

**Files:**
- Modify: `tests/pos_category_navigation_test.js`
- Modify: `assets/POS/js/pos-redesign.js:243-246`
- Modify: `assets/POS/js/pos-redesign.js:268-280`
- Verify: all files changed in Tasks 1-3
- Update generated graph: `graphify-out/*`

**Interfaces:**
- Consumes: the new shared active-state synchronization from Task 2.
- Produces: one owner for category active styling, complete automated
  verification, responsive visual evidence, and an updated knowledge graph.

- [ ] **Step 1: Add a failing single-owner regression test**

Append to `tests/pos_category_navigation_test.js`:

```js
const redesignSource = fs.readFileSync(
    path.resolve(__dirname, "../assets/POS/js/pos-redesign.js"),
    "utf8"
);

test("legacy POS redesign no longer owns category active state", () => {
    assert.doesNotMatch(
        redesignSource,
        /\.category-list \.button_category_show_all1[\s\S]*aria-current/
    );
    assert.doesNotMatch(
        redesignSource,
        /click\.posRedesign[\s\S]*\.category-list \.category_button/
    );
});
```

- [ ] **Step 2: Run the test and confirm the duplicate-owner failure**

Run:

```powershell
node --test tests/pos_category_navigation_test.js
```

Expected: the new single-owner test FAILS against the current
`pos-redesign.js`.

- [ ] **Step 3: Remove the old rail-only active-state code**

From `assets/POS/js/pos-redesign.js`, delete:

```js
$(".category-list .button_category_show_all1")
  .first()
  .addClass("is-active")
  .attr("aria-current", "true");
```

Also delete the delegated
`click.posRedesign` handler for
`.category-list .category_button, .category-list .button_category_show_all1`.
Do not remove running-order accessibility or layout observers from the file.

- [ ] **Step 4: Run the complete automated verification set**

Run:

```powershell
node --test tests/list_create_action_test.js tests/pos_category_navigation_test.js
node --check assets/POS/js/pos-redesign.js
node --check assets/POS/js/pos-category-navigation.js
php -l application/views/sale/POS/main_screen.php
```

Expected:

- Existing list-create-action tests PASS.
- All persistent-category tests PASS.
- Both JavaScript syntax checks exit 0.
- PHP reports `No syntax errors detected`.

- [ ] **Step 5: Verify normal POS responsively**

Using an authenticated local session, open:

```text
http://localhost/CODECAYON/Sale/POS/{current-user-id}/{current-outlet-id}
```

At 360, 390, 768, 1024, and 1366 pixels verify:

1. Category is visible.
2. At mobile widths, open Cart and press Category.
3. Products becomes active before the bottom sheet opens.
4. Open the feature-sales modal, press Category, and verify the modal closes
   before the category surface opens.
5. Select a category and verify only its products remain.
6. Select All and verify the complete product list returns.
7. At 1366 pixels, verify both the Category button and category rail are
   visible and synchronized.
8. Verify Escape, backdrop, outside click, focus return, long-list scrolling,
   and no horizontal page overflow.

- [ ] **Step 6: Verify QR self-order responsively**

Open an existing generated table QR URL from the application's Table QR Code
Generator. At 360, 390, 768, 1024, and 1366 pixels repeat the Category,
filtering, All, Escape/backdrop, and overflow checks.

Also verify:

1. The mobile QR flow still opens Products initially.
2. Category remains visible after switching to Cart or My Orders.
3. From My Orders, pressing Category closes the modal, returns to Products,
   and opens the sheet.
4. Placing an order remains available after category interactions.

- [ ] **Step 7: Update and query the project graph**

Run:

```powershell
graphify update .
graphify query "POS QR self order persistent category navigation mobile" --budget 2500
```

Expected: update exits successfully and the query surfaces the POS view and
the new category-navigation script.

- [ ] **Step 8: Record the final checkpoint**

List the delivered files:

```powershell
Get-Item `
    application\views\sale\POS\main_screen.php, `
    assets\POS\css\pos-redesign.css, `
    assets\POS\js\pos-redesign.js, `
    assets\POS\js\pos-category-navigation.js, `
    tests\pos_category_navigation_test.js |
    Select-Object FullName,Length,LastWriteTime
```

Expected: all five files exist with non-zero lengths. No commit is attempted
because this workspace has no active Git repository.

---

## Self-Review

- **Spec coverage:** Tasks 2 and 3 make Category persistent in normal POS and
  QR self-order, including the My Orders modal; Task 2 implements
  Products-before-sheet behavior, Task 3 covers all specified breakpoints and
  accessibility styling, and Task 4 verifies filtering, All, focus,
  dismissal, and regressions.
- **Data integrity:** No controller, model, sorting, permission, or category
  query changes are planned.
- **Legacy compatibility:** Existing `.category_button`,
  `.button_category_show_all1`, and `button_category_{id}` hooks remain intact.
- **Single ownership:** The new module owns shared active state; Task 4 removes
  the previous rail-only owner.
- **Accessibility:** Native buttons, visible labels, 44px targets,
  `aria-controls`, `aria-expanded`, responsive dialog semantics, focus
  containment, focus restoration, Escape, backdrop, and reduced motion are
  covered.
- **Test coverage:** Pure state behavior, markup integration, responsive CSS
  contracts, single-owner regression, syntax checks, normal POS, and QR
  self-order verification are all explicit.
- **Placeholder scan:** Clear; no deferred work markers or undefined interfaces
  remain.
- **Type/name consistency:** `createController`, `mount`, `openFrom`,
  `toggleFrom`, `close`, `select`, `isOpen`, and all adapter method names match
  across tasks.
