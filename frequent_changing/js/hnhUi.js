/**
 * HNH Phase 6.0 — Enterprise UI Kit (HnhUi)
 *
 * One small module, three concerns (DRY, no duplication with other scripts):
 *   1. Toast notifications  — converts the legacy `.alert-wrapper .alert`
 *      flashdata banners that every list page renders into modern toasts
 *      (auto-dismiss 3-6s, aria-live, dark-mode aware). No view changes.
 *   2. Empty states        — injects a standard `.hnh-empty-state` row into
 *      DataTables or plain tables that have zero data rows.
 *   3. Skeleton            — `[data-hnh-skeleton]` shimmer + reveal helpers
 *      for async content.
 *
 * Exported (UMD):
 *   HnhUi.createToastController(adapter)  -> pure toast logic (unit tested)
 *   HnhUi.show(message, type)             -> browser shorthands
 *   HnhUi.success / info / warning / danger
 *   HnhUi.enhanceTables(root)             -> empty-state injection
 *   HnhUi.init()                          -> full browser wiring
 */

(function (root, factory) {
    "use strict";

    var api = factory();

    if (typeof module === "object" && module.exports) {
        module.exports = api;
    }

    if (root) {
        root.HnhUi = api;
    }
})(typeof window !== "undefined" ? window : null, function () {
    "use strict";

    var DEFAULT_DURATION = 4200; // success / info / warning
    var DANGER_DURATION = 6500;  // errors need a little longer to read

    var TYPES = ["success", "danger", "warning", "info", "default"];

    /* ------------------------------------------------------------
       Pure toast controller (side effects through the adapter)
       ------------------------------------------------------------ */
    function createToastController(adapter) {
        function normalize(type) {
            return TYPES.indexOf(type) !== -1 ? type : "default";
        }

        function show(message, type, duration) {
            var t = normalize(type);
            var ms = typeof duration === "number" && duration > 0
                ? duration
                : (t === "danger" ? DANGER_DURATION : DEFAULT_DURATION);
            return adapter.show(String(message == null ? "" : message), t, ms);
        }

        return {
            show: show,
            success: function (message, duration) { return show(message, "success", duration); },
            info: function (message, duration) { return show(message, "info", duration); },
            warning: function (message, duration) { return show(message, "warning", duration); },
            danger: function (message, duration) { return show(message, "danger", duration); },
            normalize: normalize,
            DEFAULT_DURATION: DEFAULT_DURATION,
            DANGER_DURATION: DANGER_DURATION
        };
    }

    /* ------------------------------------------------------------
       Browser side: region, toast markup, timers, adoption of
       legacy `.alert-wrapper .alert` flashdata banners.
       ------------------------------------------------------------ */
    function initToasts(doc, win) {
        var REGION_ID = "hnh-toast-region";
        var region = null;

        function ensureRegion() {
            if (region && region.parentNode) {
                return region;
            }
            region = doc.getElementById(REGION_ID);
            if (!region) {
                region = doc.createElement("div");
                region.id = REGION_ID;
                region.className = "hnh-toast-region";
                region.setAttribute("aria-live", "polite");
                region.setAttribute("aria-atomic", "false");
                doc.body.appendChild(region);
            }
            return region;
        }

        function iconFor(type) {
            switch (type) {
                case "success": return "check-circle";
                case "danger": return "alert-triangle";
                case "warning": return "alert-circle";
                case "info": return "info";
                default: return "bell";
            }
        }

        function buildToast(message, type) {
            var el = doc.createElement("div");
            el.className = "hnh-toast hnh-toast-" + type;
            el.setAttribute("role", type === "danger" ? "alert" : "status");

            var iconWrap = doc.createElement("span");
            iconWrap.className = "hnh-toast-icon";
            var icon = doc.createElement("i");
            icon.setAttribute("data-feather", iconFor(type));
            icon.setAttribute("aria-hidden", "true");
            iconWrap.appendChild(icon);

            var body = doc.createElement("span");
            body.className = "hnh-toast-body";
            body.textContent = message;

            var close = doc.createElement("button");
            close.type = "button";
            close.className = "hnh-toast-close";
            close.setAttribute("aria-label", closeLabel());
            var closeIcon = doc.createElement("i");
            closeIcon.setAttribute("data-feather", "x");
            closeIcon.setAttribute("aria-hidden", "true");
            close.appendChild(closeIcon);

            el.appendChild(iconWrap);
            el.appendChild(body);
            el.appendChild(close);
            return el;
        }

        function closeLabel() {
            if (doc.documentElement && doc.documentElement.getAttribute("data-hnh-close")) {
                return doc.documentElement.getAttribute("data-hnh-close");
            }
            return "Close";
        }

        function show(message, type, duration) {
            var box = ensureRegion();
            var el = buildToast(message, type);
            var timer = null;
            var dismissed = false;

            function dismiss() {
                if (dismissed) {
                    return;
                }
                dismissed = true;
                if (timer) {
                    win.clearTimeout(timer);
                }
                el.classList.add("hnh-toast-out");
                win.setTimeout(function () {
                    if (el.parentNode) {
                        el.parentNode.removeChild(el);
                    }
                }, 260);
            }

            // Pause the auto-dismiss while the pointer is over the toast.
            var hover = false;
            el.addEventListener("mouseenter", function () {
                hover = true;
                if (timer) { win.clearTimeout(timer); timer = null; }
            });
            el.addEventListener("mouseleave", function () {
                hover = false;
                if (!dismissed && !timer) {
                    timer = win.setTimeout(dismiss, duration);
                }
            });

            el.addEventListener("click", function (event) {
                var target = event.target;
                if (target && target.closest && target.closest(".hnh-toast-close")) {
                    dismiss();
                }
            });

            box.appendChild(el);
            // Force reflow so the enter transition actually plays.
            void el.offsetHeight;
            if (typeof win.requestAnimationFrame === "function") {
                win.requestAnimationFrame(function () {
                    el.classList.add("hnh-toast-in");
                });
            } else {
                win.setTimeout(function () {
                    el.classList.add("hnh-toast-in");
                }, 0);
            }

            if (win.feather && typeof win.feather.replace === "function") {
                win.feather.replace();
            }

            if (!hover) {
                timer = win.setTimeout(dismiss, duration);
            }

            return el;
        }

        /**
         * Adopt legacy flashdata banners: `section.alert-wrapper > div.alert`.
         * Every list/add-edit page renders exactly this shape, so a single
         * global pass modernises all of them without touching the views.
         * The original banner is removed (progressive enhancement: if JS is
         * off the inline alert still shows).
         */
        function adoptLegacyAlerts(root) {
            var wrappers = (root || doc).querySelectorAll(".alert-wrapper .alert");
            for (var i = 0; i < wrappers.length; i++) {
                var alertEl = wrappers[i];
                var message = (alertEl.textContent || "").trim();
                if (!message) {
                    continue;
                }
                var type = "default";
                if (alertEl.classList.contains("alert-success")) { type = "success"; }
                else if (alertEl.classList.contains("alert-danger")) { type = "danger"; }
                else if (alertEl.classList.contains("alert-warning")) { type = "warning"; }
                else if (alertEl.classList.contains("alert-info")) { type = "info"; }
                show(message, type);
                // Remove the whole `.alert-wrapper` section; guard the chain
                // so a second alert inside an already-detached section is
                // safe (its message still toasts above).
                if (alertEl.parentNode && alertEl.parentNode.parentNode) {
                    alertEl.parentNode.parentNode.removeChild(alertEl.parentNode);
                }
            }
        }

        return { show: show, adoptLegacyAlerts: adoptLegacyAlerts };
    }

    /* ------------------------------------------------------------
       Empty-state injection for tables with zero data rows.
       Runs on demand (root) and hooks DataTables draw events.
       Injected plain-table rows are tagged so a later enhance pass
       (or real data arriving via AJAX) can remove them again.
       ------------------------------------------------------------ */
    function enhanceTables(doc, root) {
        var scope = root || doc;
        var INJECTED_ATTR = "data-hnh-injected";

        function emptyMarkup() {
            var msg = "No data found";
            if (doc.documentElement && doc.documentElement.getAttribute("data-hnh-no-data")) {
                msg = doc.documentElement.getAttribute("data-hnh-no-data");
            }
            var svg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"' +
                ' stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
                '<rect x="3" y="3" width="18" height="18" rx="2"></rect>' +
                '<line x1="9" y1="9" x2="15" y2="15"></line>' +
                '<line x1="15" y1="9" x2="9" y2="15"></line></svg>';
            return '<div class="hnh-empty-state">' + svg + '<p>' + msg + '</p></div>';
        }

        function fillEmptyCell(cell) {
            if (!cell || cell.getAttribute("data-hnh-empty") === "1") {
                return;
            }
            cell.setAttribute("data-hnh-empty", "1");
            // Keep DataTables' own colspan (it spans all columns) and never
            // shrink it: the empty state must stretch across the table.
            cell.innerHTML = emptyMarkup();
        }

        function colCount(table) {
            return table.tHead && table.tHead.rows.length
                ? table.tHead.rows[0].cells.length
                : 1;
        }

        // Remove previously injected placeholder rows so real data (or a
        // repeated enhance pass) never stacks on top of a stale empty state.
        function stripInjected(table) {
            var rows = table.tBodies && table.tBodies.length
                ? table.tBodies[0].querySelectorAll("tr[" + INJECTED_ATTR + ']')
                : [];
            for (var i = rows.length - 1; i >= 0; i--) {
                if (rows[i].parentNode) {
                    rows[i].parentNode.removeChild(rows[i]);
                }
            }
        }

        function processTable(table) {
            stripInjected(table);

            // DataTables renders its own "empty" row (tr.dataTables_empty).
            var dtEmpty = table.querySelector("tr.dataTables_empty td, tr.dt-empty td");
            if (dtEmpty) {
                fillEmptyCell(dtEmpty);
                return;
            }
            // Plain server-rendered table: tbody present but zero rows.
            var body = table.tBodies && table.tBodies.length ? table.tBodies[0] : null;
            if (body && body.rows.length === 0 && table.tHead) {
                var row = doc.createElement("tr");
                var cell = doc.createElement("td");
                row.setAttribute(INJECTED_ATTR, "1");
                cell.colSpan = Math.max(1, colCount(table));
                cell.innerHTML = emptyMarkup();
                row.appendChild(cell);
                body.appendChild(row);
            }
        }

        function enhance() {
            var tables = scope.querySelectorAll(".table-box table.table, table.table");
            for (var i = 0; i < tables.length; i++) {
                processTable(tables[i]);
            }
        }

        return enhance;
    }

    /* ------------------------------------------------------------
       Skeleton helper: `[data-hnh-skeleton]` marks an element whose
       async content is not ready; `HnhUi.reveal(el)` removes the
       skeleton and fades the real content in.
       ------------------------------------------------------------ */
    function initSkeleton(doc) {
        function reveal(el) {
            if (!el) {
                return;
            }
            el.classList.remove("hnh-skeleton");
            el.classList.remove("hnh-skeleton-hidden");
            el.classList.add("hnh-skeleton-revealed");
        }

        function markLoading(el) {
            if (!el) {
                return;
            }
            el.classList.add("hnh-skeleton");
            el.classList.add("hnh-skeleton-hidden");
        }

        return { reveal: reveal, markLoading: markLoading };
    }

    /* ------------------------------------------------------------
       Public API
       ------------------------------------------------------------ */
    var api = {
        createToastController: createToastController,
        DEFAULT_DURATION: DEFAULT_DURATION,
        DANGER_DURATION: DANGER_DURATION,
        init: function () {
            var win = window;
            var doc = document;
            if (!doc || !doc.body) {
                return null;
            }

            var toasts = initToasts(doc, win);
            var enhanceEmpty = enhanceTables(doc);
            var skeleton = initSkeleton(doc);

            // Legacy flashdata banners -> toasts (after DOM ready).
            var adopt = function () { toasts.adoptLegacyAlerts(doc); };

            if (doc.readyState === "loading") {
                doc.addEventListener("DOMContentLoaded", adopt);
            } else {
                adopt();
            }
            // Catch banners rendered later (e.g. via AJAX partial refresh).
            win.setTimeout(adopt, 350);

            // Empty states on load + every DataTables draw.
            var runEnhance = function () { enhanceEmpty(); };
            if (doc.readyState === "loading") {
                doc.addEventListener("DOMContentLoaded", runEnhance);
            } else {
                runEnhance();
            }
            if (doc.addEventListener) {
                doc.addEventListener("draw.dt", runEnhance, true);
            }
            win.setTimeout(runEnhance, 350);

            return {
                show: toasts.show,
                enhanceTables: enhanceEmpty,
                skeleton: skeleton
            };
        },
        show: function () {
            /* Browser shorthand — needs window; guarded in init() only. */
            if (typeof window === "undefined" || !window.document) {
                return null;
            }
            var toasts = initToasts(window.document, window);
            return toasts.show.apply(toasts, arguments);
        }
    };

    // Convenience shorthands on the API itself (used after init too).
    var controller = createToastController({
        show: function (message, type, duration) {
            return api.show(message, type, duration);
        }
    });
    api.success = controller.success;
    api.info = controller.info;
    api.warning = controller.warning;
    api.danger = controller.danger;

    return api;
});
