/**
 * HNH Phase 6.0 — Enterprise Theme Controller
 *
 * Drives `data-theme` on <html> ("light" | "dark") for the whole admin
 * shell. Preferences are per-user and stored in localStorage so the mode
 * survives page navigation and browser restarts.
 *
 * Behaviour:
 *  - No stored preference -> follow the OS `prefers-color-scheme`.
 *  - First toggle pins an explicit "light" | "dark" choice.
 *  - The toggle is a two-state switch (dark <-> light).
 *  - Preference changes in another tab are honoured via the storage event.
 *
 * Exported (UMD):
 *   EnterpriseTheme.createController(adapter)  -> pure controller (tested)
 *   EnterpriseTheme.init()                     -> browser wiring
 */

(function (root, factory) {
    "use strict";

    var api = factory();

    if (typeof module === "object" && module.exports) {
        module.exports = api;
    }

    if (root) {
        root.EnterpriseTheme = api;
    }
})(typeof window !== "undefined" ? window : null, function () {
    "use strict";

    var STORAGE_KEY = "hnh_theme";

    /**
     * Pure state controller. All side effects go through the adapter so the
     * logic can be unit-tested without a DOM.
     *
     * Adapter interface:
     *   getStored(): string|null          stored preference ("dark"|"light"|null)
     *   setStored(value: string): void    persist the preference
     *   systemPrefersDark(): boolean      OS-level prefers-color-scheme
     *   apply(theme: string): void        paint the UI ("dark"|"light")
     */
    function createController(adapter) {
        function resolve() {
            var stored = adapter.getStored();
            if (stored === "dark") {
                return "dark";
            }
            if (stored === "light") {
                return "light";
            }
            return adapter.systemPrefersDark() ? "dark" : "light";
        }

        function current() {
            return resolve();
        }

        function apply() {
            adapter.apply(current());
        }

        function toggle() {
            var next = current() === "dark" ? "light" : "dark";
            adapter.setStored(next);
            adapter.apply(next);
            return next;
        }

        function setExplicit(theme) {
            if (theme !== "dark" && theme !== "light") {
                return current();
            }
            adapter.setStored(theme);
            adapter.apply(theme);
            return theme;
        }

        return {
            current: current,
            apply: apply,
            setExplicit: setExplicit,
            toggle: toggle
        };
    }

    /**
     * Browser wiring: reads storage, applies on load, binds the toggle
     * button and keeps OS/system mode in sync when no explicit choice is set.
     */
    function init() {
        var win = window;
        var doc = document;

        if (!doc.documentElement) {
            return null;
        }

        function getStored() {
            try {
                var v = win.localStorage.getItem(STORAGE_KEY);
                return v === "dark" || v === "light" ? v : null;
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

        function systemPrefersDark() {
            return !!(win.matchMedia && win.matchMedia("(prefers-color-scheme: dark)").matches);
        }

        // Animate the switch (unless the user prefers reduced motion). The
        // class is added on the <html> element and removed after the CSS
        // transition duration defined in enterpriseTheme.css.
        var transitionTimer = null;
        function animateSwitch() {
            var html = doc.documentElement;
            var reduceMotion = win.matchMedia && win.matchMedia("(prefers-reduced-motion: reduce)").matches;
            if (reduceMotion) {
                return;
            }
            if (transitionTimer) {
                win.clearTimeout(transitionTimer);
            }
            html.classList.add("hnh-theme-transition");
            transitionTimer = win.setTimeout(function () {
                html.classList.remove("hnh-theme-transition");
                transitionTimer = null;
            }, 320);
        }

        function apply(theme) {
            var html = doc.documentElement;
            html.setAttribute("data-theme", theme);

            var toggles = doc.querySelectorAll("[data-hnh-theme-toggle]");
            for (var i = 0; i < toggles.length; i++) {
                var btn = toggles[i];
                btn.setAttribute("aria-pressed", String(theme === "dark"));
            }

            // Fire a hook other scripts can listen to without coupling.
            if (typeof win.CustomEvent === "function") {
                win.dispatchEvent(new win.CustomEvent("hnh:themechange", {
                    detail: { theme: theme }
                }));
            }
        }

        var controller = createController({
            getStored: getStored,
            setStored: setStored,
            systemPrefersDark: systemPrefersDark,
            apply: apply
        });

        // Apply immediately so icons/colors are correct on load.
        controller.apply();

        // Toggle buttons (one in the navbar today, could be more later).
        doc.addEventListener("click", function (event) {
            var trigger = event.target && event.target.closest
                ? event.target.closest("[data-hnh-theme-toggle]")
                : null;
            if (trigger) {
                event.preventDefault();
                animateSwitch();
                controller.toggle();
            }
        });

        // Keep system-following mode live when the OS theme changes
        // (only matters while no explicit preference is stored).
        if (win.matchMedia) {
            var mq = win.matchMedia("(prefers-color-scheme: dark)");
            var onChange = function () {
                if (getStored() === null) {
                    controller.apply();
                }
            };
            if (typeof mq.addEventListener === "function") {
                mq.addEventListener("change", onChange);
            } else if (typeof mq.addListener === "function") {
                mq.addListener(onChange);
            }
        }

        // Cross-tab sync.
        win.addEventListener("storage", function (event) {
            if (event.key === STORAGE_KEY) {
                controller.apply();
            }
        });

        return controller;
    }

    return {
        STORAGE_KEY: STORAGE_KEY,
        createController: createController,
        init: init
    };
});
