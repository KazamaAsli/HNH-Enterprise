(function (root, factory) {
    "use strict";

    var api = factory(root);

    if (typeof module === "object" && module.exports) {
        module.exports = api;
        return;
    }

    root.PosSvgIcons = api;
    if (root.document) {
        api.mount(root, root.document);
    }
})(typeof globalThis !== "undefined" ? globalThis : this, function (root) {
    "use strict";

    var ICON_MAP = {
        "fa-align-justify": "align-justify",
        "fa-angle-down": "chevron-down",
        "fa-bags-shopping": "package",
        "fa-ban": "slash",
        "fa-bars": "menu",
        "fa-bell": "bell",
        "fa-border-all": "grid",
        "fa-calendar-alt": "calendar",
        "fa-carrot": "coffee",
        "fa-cash-register": "credit-card",
        "fa-chevron-left": "chevron-left",
        "fa-chevron-right": "chevron-right",
        "fa-clone": "copy",
        "fa-code-branch": "git-branch",
        "fa-desktop": "monitor",
        "fa-edit": "edit-3",
        "fa-envelope": "mail",
        "fa-exchange-alt": "repeat",
        "fa-expand-arrows-alt": "maximize",
        "fa-eye": "eye",
        "fa-file": "file",
        "fa-file-alt": "file-text",
        "fa-file-invoice": "file-text",
        "fa-folder-open": "folder",
        "fa-glass": "coffee",
        "fa-globe": "globe",
        "fa-hand-rock": "stop-circle",
        "fa-history": "clock",
        "fa-info": "info",
        "fa-info-circle": "info",
        "fa-knife-kitchen": "scissors",
        "fa-layer-group": "layers",
        "fa-minus": "minus",
        "fa-pencil-alt": "edit-3",
        "fa-plus": "plus",
        "fa-poo": "alert-circle",
        "fa-print": "printer",
        "fa-qrcode": "grid",
        "fa-question-circle": "help-circle",
        "fa-refresh": "rotate-cw",
        "fa-registered": "circle",
        "fa-search": "search",
        "fa-shield-alt": "shield",
        "fa-shopping-bag": "shopping-bag",
        "fa-sign-in": "log-in",
        "fa-sign-out": "log-out",
        "fa-sync": "refresh-cw",
        "fa-sync-alt": "refresh-cw",
        "fa-table": "grid",
        "fa-tachometer-alt-fast": "activity",
        "fa-ticket": "tag",
        "fa-times": "x",
        "fa-times-circle": "x-circle",
        "fa-trash-alt": "trash-2",
        "fa-truck": "truck",
        "fa-user": "user",
        "fa-utensils": "coffee",
        "fa-whatsapp": "message-circle",
    };

    var ignoredClasses = {
        "fa-fw": true,
        "fa-lg": true,
        "fa-spin": true,
        "fa-pulse": true,
        "fa-border": true,
        "fa-inverse": true,
    };

    var fallbackPaths = {
        plus: '<path d="M12 5v14M5 12h14"/>',
        minus: '<path d="M5 12h14"/>',
        x: '<path d="M18 6 6 18M6 6l12 12"/>',
        "chevron-down": '<path d="m6 9 6 6 6-6"/>',
        "chevron-left": '<path d="m15 18-6-6 6-6"/>',
        "chevron-right": '<path d="m9 18 6-6-6-6"/>',
        menu: '<path d="M4 6h16M4 12h16M4 18h16"/>',
        search: '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
        "trash-2": '<path d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 11v5M14 11v5"/>',
        fallback: '<rect x="4" y="4" width="16" height="16" rx="3"/><path d="M8 12h8"/>',
    };

    function getIconName(className) {
        var matches = String(className || "").match(/(?:^|\s)(fa-[a-z0-9-]+)(?=\s|$)/gi) || [];

        for (var index = 0; index < matches.length; index += 1) {
            var name = matches[index].trim().toLowerCase();
            if (!ignoredClasses[name] && !/^fa-(?:[1-9]x|rotate-|flip-)/.test(name)) {
                return name;
            }
        }

        return "";
    }

    function getIconKey(className) {
        return ICON_MAP[getIconName(className)] || "fallback";
    }

    function getSvgMarkup(className, featherLibrary) {
        var key = getIconKey(className);
        var library = featherLibrary || (root && root.feather);

        if (
            library &&
            library.icons &&
            library.icons[key] &&
            typeof library.icons[key].toSvg === "function"
        ) {
            return library.icons[key].toSvg({
                width: 24,
                height: 24,
                "aria-hidden": "true",
                focusable: "false",
                "data-pos-svg": "true",
            });
        }

        return (
            '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" data-pos-svg="true" ' +
            'viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" ' +
            'stroke-linecap="round" stroke-linejoin="round" focusable="false" aria-hidden="true">' +
            (fallbackPaths[key] || fallbackPaths.fallback) +
            "</svg>"
        );
    }

    function hydrateElement(element, featherLibrary) {
        var iconName = getIconName(element.className);

        if (!iconName) {
            return false;
        }

        if (
            element.getAttribute("data-pos-svg-icon") === iconName &&
            element.querySelector('svg[data-pos-svg="true"]')
        ) {
            return true;
        }

        var preservedContent = String(element.innerHTML || "").replace(
            /<svg\b[^>]*\bdata-pos-svg=["']true["'][^>]*>[\s\S]*?<\/svg>/i,
            ""
        );
        element.innerHTML =
            getSvgMarkup(element.className, featherLibrary) + preservedContent;
        element.classList.add("pos-svg-icon");
        element.setAttribute("data-pos-svg-icon", iconName);
        element.setAttribute("aria-hidden", "true");

        return true;
    }

    function hydrateNode(node, featherLibrary) {
        if (!node || node.nodeType !== 1) {
            return;
        }

        if (node.matches && node.matches("i, span")) {
            hydrateElement(node, featherLibrary);
        }

        if (node.querySelectorAll) {
            Array.prototype.forEach.call(
                node.querySelectorAll("i.fa, i.fas, i.far, i.fal, i.fab, span.fa, span.fas, span.far, span.fal, span.fab"),
                function (element) {
                    hydrateElement(element, featherLibrary);
                }
            );
        }
    }

    function mount(windowNode, documentNode) {
        var hydrate = function () {
            hydrateNode(documentNode.body, windowNode.feather);
        };

        if (documentNode.readyState === "loading") {
            documentNode.addEventListener("DOMContentLoaded", hydrate, { once: true });
        } else {
            hydrate();
        }

        if (windowNode.MutationObserver) {
            var observer = new windowNode.MutationObserver(function (mutations) {
                mutations.forEach(function (mutation) {
                    if (mutation.type === "attributes") {
                        hydrateElement(mutation.target, windowNode.feather);
                        return;
                    }

                    Array.prototype.forEach.call(mutation.addedNodes, function (node) {
                        hydrateNode(node, windowNode.feather);
                    });
                });
            });

            var observe = function () {
                if (documentNode.body) {
                    observer.observe(documentNode.body, {
                        childList: true,
                        subtree: true,
                        attributes: true,
                        attributeFilter: ["class"],
                    });
                }
            };

            if (documentNode.body) {
                observe();
            } else {
                documentNode.addEventListener("DOMContentLoaded", observe, { once: true });
            }
        }
    }

    return {
        getIconName: getIconName,
        getIconKey: getIconKey,
        getSvgMarkup: getSvgMarkup,
        hydrateElement: hydrateElement,
        hydrateNode: hydrateNode,
        mount: mount,
    };
});
