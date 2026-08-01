(function (root, factory) {
    "use strict";

    var api = factory();

    if (typeof module === "object" && module.exports) {
        module.exports = api;
        return;
    }

    root.PosResponsivePanes = api;
    if (root.jQuery && root.document) {
        root.jQuery(function () {
            api.mount(root.jQuery, root.document);
        });
    }
})(typeof globalThis !== "undefined" ? globalThis : this, function () {
    "use strict";

    var selector = ".show_product, .show_cart_list";

    function closeRunningOrders(adapter) {
        adapter.closeRunningOrders();
        adapter.resetTrigger();
        adapter.hideOverlay();
    }

    function createJqueryAdapter($) {
        return {
            closeRunningOrders: function () {
                $(".main_left").removeClass("active");
            },
            resetTrigger: function () {
                $(".show_running_order").attr("data-isActive", "false");
            },
            hideOverlay: function () {
                $(".overlayForCalculator").stop(true, true).hide();
            },
        };
    }

    function mount($, documentNode) {
        var $document = $(documentNode);

        $document
            .off("click.posResponsivePanes", selector)
            .on("click.posResponsivePanes", selector, function () {
                closeRunningOrders(createJqueryAdapter($));
            });
    }

    return {
        selector: selector,
        closeRunningOrders: closeRunningOrders,
        mount: mount,
    };
});
