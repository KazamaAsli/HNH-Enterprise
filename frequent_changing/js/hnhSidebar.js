/**
 * HNH Phase 6.1 — Enterprise Sidebar Controller
 *
 * Premium enterprise sidebar behaviour (UI UX Pro Max design language):
 *
 *   Desktop (>= 768px)
 *     - The navbar menu button collapses the rail to a 78px icon-only mini
 *       sidebar or expands it back (persisted per user, "hnh_sidebar").
 *     - Mini mode: only icons show. Hovering the rail smoothly expands the
 *       sidebar (hover-to-expand); leaving it smoothly collapses it back
 *       (hover-to-collapse). A floating tooltip previews the label during
 *       the brief moment before expansion.
 *     - The pin button (bottom of the sidebar) pins the expanded state so it
 *       stays open after the pointer leaves (unpin returns to mini).
 *     - Keyboard: focusing the sidebar temporarily expands it so labels and
 *       submenus stay reachable; Escape collapses the hover state.
 *   Mobile (< 768px)
 *     - The same button opens/closes the drawer (body.sidebar-open) with a
 *       dimmed overlay backdrop; tapping outside auto-closes it.
 *
 * State lives on <html> (like data-theme): the persisted preference is
 * `hnh-sidebar-collapsed`; the transient hover state is
 * `hnh-sidebar-hover-expand`. An inline head script pre-applies the
 * persisted class before first paint (no CLS flash).
 *
 * Export (UMD):
 *   HnhSidebar.createController(adapter)  -> pure state controller (tested)
 *   HnhSidebar.init()                     -> browser wiring
 */

(function (root, factory) {
    "use strict";

    var api = factory();

    if (typeof module === "object" && module.exports) {
        module.exports = api;
    }

    if (root) {
        root.HnhSidebar = api;
    }
})(typeof window !== "undefined" ? window : null, function () {
    "use strict";

    var STORAGE_KEY = "hnh_sidebar";
    var COLLAPSED = "collapsed";
    var EXPANDED = "expanded";
    var DESKTOP_MIN_WIDTH = 768;            // matches the @media (min-width: 768px) grid
    var COLLAPSE_CLASS = "hnh-sidebar-collapsed";
    var HOVER_CLASS = "hnh-sidebar-hover-expand";
    var DRAWER_CLASS = "sidebar-open";
    var EXPAND_DELAY = 220;                 // hover-intent before the rail expands
    var COLLAPSE_DELAY = 140;               // grace period before collapsing back
    var TOOLTIP_DELAY = 80;                 // label preview before expansion kicks in

    /**
     * Pure state controller. Side effects go through the adapter so the
     * logic can be unit-tested without a DOM.
     *
     * Adapter interface:
     *   getStored(): string|null      stored preference ("collapsed"|"expanded"|null)
     *   setStored(value: string):void persist the preference
     *   apply(collapsed: boolean):void paint the UI
     */
    function createController(adapter) {
        function resolve() {
            return adapter.getStored() === COLLAPSED ? COLLAPSED : EXPANDED;
        }

        function current() {
            return resolve();
        }

        function apply() {
            adapter.apply(current() === COLLAPSED);
        }

        function set(value) {
            if (value !== COLLAPSED && value !== EXPANDED) {
                return current();
            }
            adapter.setStored(value);
            adapter.apply(value === COLLAPSED);
            return value;
        }

        function toggle() {
            return set(current() === COLLAPSED ? EXPANDED : COLLAPSED);
        }

        return {
            current: current,
            apply: apply,
            set: set,
            toggle: toggle
        };
    }

    /**
     * Browser wiring: persistence, navbar toggle + pin button, hover
     * expand/collapse, tooltips, keyboard access and the mobile drawer.
     */
    function init() {
        var win = window;
        var doc = document;

        if (!doc.body || !doc.documentElement) {
            return null;
        }

        var sidebar = doc.querySelector(".admin-sidebar");
        var body = doc.body;
        var html = doc.documentElement;

        /* ---------------- storage + mode helpers ---------------- */
        function getStored() {
            try {
                var v = win.localStorage.getItem(STORAGE_KEY);
                return v === COLLAPSED || v === EXPANDED ? v : null;
            } catch (e) {
                return null;
            }
        }

        function setStored(value) {
            try {
                win.localStorage.setItem(STORAGE_KEY, value);
            } catch (e) {
                /* storage unavailable (private mode) — keep in-memory only */
            }
        }

        function isDesktop() {
            return win.innerWidth >= DESKTOP_MIN_WIDTH;
        }

        function collapsedNow() {
            return isDesktop() && html.classList.contains(COLLAPSE_CLASS);
        }

        function hoverNow() {
            return html.classList.contains(HOVER_CLASS);
        }

        /* ---------------- buttons UI (hamburger + pin) ---------------- */
        function buttonLabels(src, attrExpanded, attrCollapsed) {
            if (!src) {
                return { expanded: "", collapsed: "" };
            }
            return {
                expanded: src.getAttribute(attrExpanded) || "",
                collapsed: src.getAttribute(attrCollapsed) || ""
            };
        }

        function syncToggleUI() {
            var desktop = isDesktop();
            var collapsed = desktop && html.classList.contains(COLLAPSE_CLASS);
            var drawerOpen = !desktop && body.classList.contains(DRAWER_CLASS);
            var expanded = desktop ? !collapsed : drawerOpen;

            var toggles = doc.querySelectorAll("[data-hnh-sidebar-toggle]");
            for (var i = 0; i < toggles.length; i++) {
                var btn = toggles[i];
                btn.setAttribute("aria-expanded", String(expanded));
                if (desktop) {
                    var labels = buttonLabels(
                        btn,
                        "data-hnh-sidebar-expanded-label",
                        "data-hnh-sidebar-collapsed-label"
                    );
                    btn.setAttribute("aria-label", collapsed ? labels.collapsed : labels.expanded);
                    btn.setAttribute("title", collapsed ? labels.collapsed : labels.expanded);
                    // Query [data-feather] (not i[data-feather]): feather.replace()
                    // swaps the <i> for an <svg> that keeps data-feather.
                    var icon = btn.querySelector("[data-feather]");
                    if (icon) {
                        icon.setAttribute("data-feather", collapsed ? "align-left" : "align-right");
                    }
                }
            }
            if (desktop && win.feather && typeof win.feather.replace === "function") {
                // Defensive: a bad data-feather name elsewhere on the page must
                // never abort the sidebar state sync (feather.replace throws).
                try {
                    win.feather.replace();
                } catch (e) {
                    /* icon replacement is cosmetic — keep the rail state correct */
                }
            }

            // Pin button: active (pinned) when the sidebar is expanded.
            var pin = doc.querySelector("[data-hnh-sidebar-pin]");
            if (pin) {
                var pinLabels = buttonLabels(
                    pin,
                    "data-hnh-sidebar-pin-label",
                    "data-hnh-sidebar-unpin-label"
                );
                var pinned = desktop && !collapsed;
                pin.setAttribute("aria-pressed", String(pinned));
                pin.setAttribute("aria-label", pinned ? pinLabels.collapsed : pinLabels.expanded);
                pin.setAttribute("title", pinned ? pinLabels.collapsed : pinLabels.expanded);
            }
        }

        function apply(collapsed) {
            html.classList.toggle(COLLAPSE_CLASS, collapsed);
            if (!collapsed) {
                // Pinned/expanded — no transient hover state on top of it.
                html.classList.remove(HOVER_CLASS);
            }
            hideTooltip();
            syncToggleUI();

            if (typeof win.CustomEvent === "function") {
                win.dispatchEvent(new win.CustomEvent("hnh:sidebarchange", {
                    detail: { collapsed: collapsed }
                }));
            }
        }

        var controller = createController({
            getStored: getStored,
            setStored: setStored,
            apply: apply
        });

        /* ---------------- floating tooltip (mini mode) ---------------- */
        var tooltip = null;
        var tooltipTimer = null;

        function ensureTooltip() {
            if (tooltip && tooltip.parentNode) {
                return tooltip;
            }
            tooltip = doc.createElement("div");
            tooltip.className = "hnh-sidebar-tooltip";
            tooltip.setAttribute("role", "tooltip");
            doc.body.appendChild(tooltip);
            return tooltip;
        }

        function showTooltip(label, link) {
            if (!collapsedNow() || hoverNow()) {
                return;
            }
            var tip = ensureTooltip();
            tip.textContent = label;
            var rect = link.getBoundingClientRect();
            tip.style.top = (rect.top + rect.height / 2) + "px";
            tip.style.left = (rect.right + 12) + "px";
            tip.classList.add("hnh-sidebar-tooltip-in");
        }

        function hideTooltip() {
            if (tooltip) {
                tooltip.classList.remove("hnh-sidebar-tooltip-in");
            }
            if (tooltipTimer) {
                win.clearTimeout(tooltipTimer);
                tooltipTimer = null;
            }
        }

        function initTooltips() {
            if (!sidebar) {
                return;
            }
            var links = sidebar.querySelectorAll(
                ".sidebar-menu > li:not(.menu-header) > a"
            );
            for (var i = 0; i < links.length; i++) {
                (function (link) {
                    var span = link.querySelector(":scope > span");
                    if (span && span.textContent.trim()) {
                        link.setAttribute("data-hnh-label", span.textContent.trim());
                    }
                    link.addEventListener("mouseenter", function () {
                        if (!collapsedNow() || hoverNow()) {
                            return;
                        }
                        var label = link.getAttribute("data-hnh-label");
                        if (!label) {
                            return;
                        }
                        if (tooltipTimer) {
                            win.clearTimeout(tooltipTimer);
                        }
                        tooltipTimer = win.setTimeout(function () {
                            showTooltip(label, link);
                        }, TOOLTIP_DELAY);
                    });
                    link.addEventListener("mouseleave", hideTooltip);
                })(links[i]);
            }
        }

        /* ---------------- hover expand / collapse (mini mode) ---------------- */
        var expandTimer = null;
        var collapseTimer = null;

        function expandHover() {
            if (!collapsedNow() || hoverNow()) {
                return;
            }
            hideTooltip();
            html.classList.add(HOVER_CLASS);
        }

        function collapseHover() {
            if (!hoverNow()) {
                return;
            }
            html.classList.remove(HOVER_CLASS);
            hideTooltip();
        }

        function bindHover() {
            if (!sidebar) {
                return;
            }

            sidebar.addEventListener("mouseenter", function () {
                if (!collapsedNow()) {
                    return;
                }
                if (collapseTimer) {
                    win.clearTimeout(collapseTimer);
                    collapseTimer = null;
                }
                if (hoverNow()) {
                    return;
                }
                if (expandTimer) {
                    win.clearTimeout(expandTimer);
                }
                expandTimer = win.setTimeout(expandHover, EXPAND_DELAY);
            });

            sidebar.addEventListener("mouseleave", function () {
                if (expandTimer) {
                    win.clearTimeout(expandTimer);
                    expandTimer = null;
                }
                if (!collapsedNow()) {
                    return;
                }
                if (collapseTimer) {
                    win.clearTimeout(collapseTimer);
                }
                collapseTimer = win.setTimeout(collapseHover, COLLAPSE_DELAY);
            });

            // Clicking a treeview parent while the rail is still mini: expand
            // the rail and suppress the legacy accordion handlers (menu.js
            // slideToggle + AdminLTE tree) so the submenu state stays clean.
            // Once the rail is expanded the native accordion takes over.
            sidebar.addEventListener("click", function (event) {
                var link = event.target && event.target.closest
                    ? event.target.closest(".treeview > a")
                    : null;
                if (!link) {
                    return;
                }
                if (!collapsedNow() || hoverNow()) {
                    return;
                }
                event.preventDefault();
                event.stopPropagation();
                if (expandTimer) {
                    win.clearTimeout(expandTimer);
                    expandTimer = null;
                }
                if (collapseTimer) {
                    win.clearTimeout(collapseTimer);
                    collapseTimer = null;
                }
                html.classList.add(HOVER_CLASS);
                hideTooltip();
            });
        }

        /* ---------------- keyboard access ---------------- */
        function bindKeyboard() {
            if (!sidebar) {
                return;
            }
            sidebar.addEventListener("focusin", function () {
                if (!collapsedNow()) {
                    return;
                }
                if (expandTimer) {
                    win.clearTimeout(expandTimer);
                    expandTimer = null;
                }
                if (collapseTimer) {
                    win.clearTimeout(collapseTimer);
                    collapseTimer = null;
                }
                html.classList.add(HOVER_CLASS);
                hideTooltip();
            });
            sidebar.addEventListener("focusout", function (event) {
                if (event.relatedTarget && sidebar.contains(event.relatedTarget)) {
                    return;
                }
                html.classList.remove(HOVER_CLASS);
                hideTooltip();
            });
            doc.addEventListener("keydown", function (event) {
                if (event.key === "Escape" || event.key === "Esc") {
                    html.classList.remove(HOVER_CLASS);
                    hideTooltip();
                }
            });
        }

        /* ---------------- pin button ---------------- */
        function bindPin() {
            doc.addEventListener("click", function (event) {
                var pin = event.target && event.target.closest
                    ? event.target.closest("[data-hnh-sidebar-pin]")
                    : null;
                if (!pin || !isDesktop()) {
                    return;
                }
                event.preventDefault();
                if (collapsedNow()) {
                    controller.set(EXPANDED);   // pin: keep it open
                } else {
                    controller.set(COLLAPSED);  // unpin: back to mini
                }
            });
        }

        /* ---------------- toggle button + mobile drawer ---------------- */
        function ensureOverlay() {
            var overlay = doc.querySelector(".hnh-drawer-overlay");
            if (overlay) {
                return overlay;
            }
            overlay = doc.createElement("div");
            overlay.className = "hnh-drawer-overlay";
            overlay.setAttribute("aria-hidden", "true");
            overlay.setAttribute("data-hnh-drawer-overlay", "1");
            doc.body.appendChild(overlay);
            return overlay;
        }

        doc.addEventListener("click", function (event) {
            var trigger = event.target && event.target.closest
                ? event.target.closest("[data-hnh-sidebar-toggle]")
                : null;
            if (!trigger) {
                return;
            }
            event.preventDefault();
            if (isDesktop()) {
                controller.toggle();
            } else {
                ensureOverlay();
                body.classList.toggle(DRAWER_CLASS);
                syncToggleUI();
            }
        });

        // Mobile: tapping the overlay or content outside the drawer closes it.
        doc.addEventListener("click", function (event) {
            if (isDesktop() || !body.classList.contains(DRAWER_CLASS)) {
                return;
            }
            var target = event.target;
            if (sidebar && sidebar.contains(target)) {
                return;
            }
            if (target && target.closest && target.closest("[data-hnh-sidebar-toggle]")) {
                return;
            }
            body.classList.remove(DRAWER_CLASS);
            syncToggleUI();
        });

        /* ---------------- load & resize ---------------- */
        controller.apply();
        initTooltips();
        bindHover();
        bindKeyboard();
        bindPin();

        win.addEventListener("resize", function () {
            if (isDesktop()) {
                // Re-apply the persisted preference when returning to desktop
                // and clear any leftover mobile drawer state.
                body.classList.remove(DRAWER_CLASS);
                controller.apply();
            } else {
                html.classList.remove(COLLAPSE_CLASS);
                html.classList.remove(HOVER_CLASS);
                hideTooltip();
                syncToggleUI();
            }
        });

        return controller;
    }

    return {
        STORAGE_KEY: STORAGE_KEY,
        COLLAPSED: COLLAPSED,
        EXPANDED: EXPANDED,
        createController: createController,
        init: init
    };
});
