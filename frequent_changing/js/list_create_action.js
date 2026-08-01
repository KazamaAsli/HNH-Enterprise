(function () {
    "use strict";

    const sidebarListSelector = [
        ".admin-sidebar .treeview-menu",
        "#pos__sidebar .sub__menu__list"
    ].join(",");
    const listLabels = ["List", window.SIDEBAR_LIST_LABEL || ""]
        .filter(Boolean)
        .map(function (label) {
            return String(label).replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
        });
    const listPrefixPattern = new RegExp(
        "^\\s*(?:" + listLabels.join("|") + ")\\s+",
        "i"
    );

    function normalizePath(href) {
        try {
            const url = new URL(href, window.location.href);
            return decodeURIComponent(url.pathname)
                .replace(/\/index\.php(?=\/|$)/i, "")
                .replace(/\/+$/, "")
                .toLowerCase();
        } catch (error) {
            return "";
        }
    }

    function directLink(item) {
        return Array.from(item.children).find(function (child) {
            return child.tagName === "A";
        }) || null;
    }

    function isCreateItem(item, link) {
        const access = item.getAttribute("data-access") || "";
        const pathParts = normalizePath(link.href).split("/");
        const action = pathParts[pathParts.length - 1] || "";

        return access.indexOf("add-") === 0 || /^add(?:edit)?/i.test(action);
    }

    function findHeader() {
        const headers = document.querySelectorAll(".content-wrapper .content-header");

        return Array.from(headers).find(function (header) {
            return header.querySelector(".top-left-header, h1, h2, h3");
        }) || null;
    }

    function hasExistingAction(header, createPath) {
        return Array.from(header.querySelectorAll("a[href]")).some(function (link) {
            return normalizePath(link.href) === createPath;
        });
    }

    function addCreateAction(createLink) {
        const header = findHeader();
        const createPath = normalizePath(createLink.href);

        if (!header || !createPath || hasExistingAction(header, createPath)) {
            return;
        }

        const label = createLink.textContent.replace(/\s+/g, " ").trim();
        const action = document.createElement("div");
        const button = document.createElement("a");
        const icon = document.createElement("i");
        const text = document.createElement("span");

        action.className = "list-create-action";
        button.className = "new-btn btn list-create-action__button";
        button.href = createLink.href;
        button.setAttribute("aria-label", label);

        icon.setAttribute("data-feather", "plus");
        icon.setAttribute("aria-hidden", "true");
        text.textContent = label;

        button.appendChild(icon);
        button.appendChild(text);
        action.appendChild(button);
        header.classList.add("list-create-action-host");
        header.appendChild(action);

        if (window.feather && typeof window.feather.replace === "function") {
            window.feather.replace();
        }
    }

    function moveCreateActions() {
        const currentPath = normalizePath(window.location.href);
        let currentCreateLink = null;

        document.querySelectorAll(sidebarListSelector).forEach(function (menu) {
            const items = Array.from(menu.children).filter(function (child) {
                return child.tagName === "LI";
            });

            items.forEach(function (item, index) {
                const createLink = directLink(item);

                if (!createLink || !isCreateItem(item, createLink)) {
                    return;
                }

                const listItem = items[index + 1];
                const listLink = listItem ? directLink(listItem) : null;

                if (
                    !currentCreateLink &&
                    listLink &&
                    normalizePath(listLink.href) === currentPath
                ) {
                    currentCreateLink = createLink.cloneNode(true);
                }

                item.remove();
            });
        });

        if (currentCreateLink) {
            addCreateAction(currentCreateLink);
        }
    }

    function cleanListLabelsAndDirectMenus() {
        document.querySelectorAll(sidebarListSelector).forEach(function (menu) {
            const items = Array.from(menu.children).filter(function (child) {
                return child.tagName === "LI";
            });

            items.forEach(function (item) {
                const link = directLink(item);
                if (!link || isCreateItem(item, link)) {
                    return;
                }
                link.textContent = link.textContent.replace(listPrefixPattern, "");
            });

            if (items.length !== 1 || !menu.parentNode) {
                return;
            }

            const wrapper = menu.parentNode;
            const onlyLink = directLink(items[0]);
            const parentLink = directLink(wrapper);
            if (!onlyLink || !parentLink || !normalizePath(onlyLink.href)) {
                return;
            }

            parentLink.href = onlyLink.href;
            if (parentLink.removeAttribute) {
                parentLink.removeAttribute("data-toggle");
            }
            wrapper.classList.remove("treeview");
            wrapper.classList.remove("have_sub_menu");
            wrapper.classList.remove("menu_checker");
            menu.remove();
        });
    }

    function enhanceSidebars() {
        moveCreateActions();
        cleanListLabelsAndDirectMenus();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", enhanceSidebars);
    } else {
        enhanceSidebars();
    }

    if (window.setTimeout) {
        window.setTimeout(enhanceSidebars, 1100);
    }
})();
