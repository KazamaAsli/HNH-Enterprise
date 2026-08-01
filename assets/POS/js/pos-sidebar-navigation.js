(function (root, factory) {
    "use strict";

    var api = factory();

    if (typeof module === "object" && module.exports) {
        module.exports = api;
        return;
    }

    root.PosSidebarNavigation = api;
    if (root.document) {
        api.mount(root, root.document);
    }
})(typeof globalThis !== "undefined" ? globalThis : this, function () {
    "use strict";

    function normalizePath(href, baseHref) {
        try {
            var url = new URL(href, baseHref || "http://localhost/");
            var pathname = decodeURIComponent(url.pathname)
                .replace(/\/index\.php(?=\/|$)/i, "")
                .replace(/\/index\/?$/i, "")
                .replace(/\/+$/, "")
                .toLowerCase();

            return pathname || "/";
        } catch (error) {
            return "";
        }
    }

    function isNavigableHref(href) {
        var value = String(href || "").trim().toLowerCase();
        return Boolean(
            value &&
            value !== "#" &&
            value.indexOf("javascript:") !== 0 &&
            value.indexOf("mailto:") !== 0 &&
            value.indexOf("tel:") !== 0
        );
    }

    function canonicalPath(href, baseHref) {
        return normalizePath(href, baseHref).replace(
            /\/sale\/pos(?:\/.*)?$/i,
            "/poschecker/posandwaitermiddleman"
        );
    }

    function findCurrentIndex(currentHref, linkHrefs) {
        var currentPath = canonicalPath(currentHref, currentHref);

        if (!currentPath) {
            return -1;
        }

        for (var index = 0; index < linkHrefs.length; index += 1) {
            if (
                isNavigableHref(linkHrefs[index]) &&
                canonicalPath(linkHrefs[index], currentHref) === currentPath
            ) {
                return index;
            }
        }

        return -1;
    }

    function clearState(sidebar) {
        Array.prototype.forEach.call(
            sidebar.querySelectorAll(".active, .is-current, .is-current-parent"),
            function (item) {
                item.classList.remove("active", "is-current", "is-current-parent");
            }
        );

        Array.prototype.forEach.call(
            sidebar.querySelectorAll('[aria-current="page"]'),
            function (link) {
                link.removeAttribute("aria-current");
            }
        );
    }

    function openCurrentAncestors(currentLink, sidebar) {
        var ancestor = currentLink.parentElement;

        while (ancestor && ancestor !== sidebar) {
            if (
                ancestor.matches &&
                ancestor.matches(".have_sub_menu, .have_sub_sub_menu")
            ) {
                ancestor.classList.add("active", "is-current-parent");
            }
            ancestor = ancestor.parentElement;
        }
    }

    function getToggleSvgMarkup() {
        return (
            '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" ' +
            'viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" ' +
            'stroke-linecap="round" stroke-linejoin="round" focusable="false" aria-hidden="true">' +
            '<path d="m6 9 6 6 6-6"/></svg>'
        );
    }

    function installToggleIcons(documentNode) {
        Array.prototype.forEach.call(
            documentNode.querySelectorAll(
                "#pos__sidebar .have_sub_menu > .open-trigger, " +
                "#pos__sidebar .have_sub_sub_menu > .open-trigger"
            ),
            function (trigger) {
                var indicator = trigger.querySelector(".pos-sidebar-toggle-icon");

                if (!indicator) {
                    indicator = trigger.querySelector(".pull-right-container");
                }

                if (!indicator) {
                    indicator = documentNode.createElement("span");
                    trigger.appendChild(indicator);
                }

                indicator.className = "pos-sidebar-toggle-icon";
                indicator.setAttribute("aria-hidden", "true");
                indicator.innerHTML = getToggleSvgMarkup();
            }
        );
    }

    function syncCurrentState(documentNode, currentHref) {
        var sidebar = documentNode.querySelector("#pos__sidebar");

        if (!sidebar) {
            return null;
        }

        var links = Array.prototype.slice.call(
            sidebar.querySelectorAll("a[href]")
        );
        var currentIndex = findCurrentIndex(
            currentHref,
            links.map(function (link) {
                var rawHref = link.getAttribute("href");
                return rawHref === null ? link.href : rawHref;
            })
        );

        clearState(sidebar);

        if (currentIndex < 0) {
            return null;
        }

        var currentLink = links[currentIndex];
        var currentItem = currentLink.closest("li");

        currentLink.setAttribute("aria-current", "page");
        currentLink.classList.add("is-current");

        if (currentItem) {
            currentItem.classList.add("is-current");
        }

        openCurrentAncestors(currentLink, sidebar);

        return currentLink;
    }

    function mount(windowNode, documentNode) {
        var sync = function () {
            installToggleIcons(documentNode);
            syncCurrentState(documentNode, windowNode.location.href);
        };

        if (documentNode.readyState === "loading") {
            documentNode.addEventListener("DOMContentLoaded", sync, { once: true });
        } else {
            sync();
        }

        windowNode.setTimeout(sync, 1200);
        windowNode.addEventListener("popstate", sync);
    }

    return {
        normalizePath: normalizePath,
        canonicalPath: canonicalPath,
        findCurrentIndex: findCurrentIndex,
        openCurrentAncestors: openCurrentAncestors,
        getToggleSvgMarkup: getToggleSvgMarkup,
        installToggleIcons: installToggleIcons,
        syncCurrentState: syncCurrentState,
        mount: mount,
    };
});
