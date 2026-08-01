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

    function mount($, win, doc) {
        const $body = $("body");
        const $featureSaleModal = $(".cus_pos_modal_feature_sale_modal");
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

        function syncFeatureSaleModalState() {
            const featureSaleOpen = $featureSaleModal.hasClass("active");

            $body.toggleClass("pos-feature-sale-open", featureSaleOpen);

            if (featureSaleOpen && controller.isOpen()) {
                controller.close(false);
            }
        }

        syncFeatureSaleModalState();

        if (
            $featureSaleModal.get(0) &&
            typeof win.MutationObserver === "function"
        ) {
            new win.MutationObserver(syncFeatureSaleModalState).observe(
                $featureSaleModal.get(0),
                {
                    attributes: true,
                    attributeFilter: ["class"]
                }
            );
        }

        $(doc)
            .off(".posCategory")
            .on("click.posCategory", ".pos-category-trigger", function (event) {
                event.preventDefault();
                event.stopPropagation();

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
});
