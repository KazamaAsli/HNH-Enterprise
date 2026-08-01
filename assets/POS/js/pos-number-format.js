(function (root, $) {
    "use strict";

    if (!$ || !$.fn || !root.formatAppAmount || !root.parseAppAmount) {
        return;
    }

    var amountSelectors = [
        "[id^=\"item_price_table_\"]",
        "[id^=\"item_total_price_table_\"]",
        "[id^=\"item_discount_table\"]",
        "[id^=\"item_price_without_discount_\"]",
        "[id^=\"hold_item_price_table_\"]",
        "[id^=\"hold_item_total_price_table_\"]",
        "[id^=\"last_10_item_price_table_\"]",
        "[id^=\"last_10_item_total_price_table_\"]",
        "[id*=\"sub_total\"]",
        "[id*=\"total_payable\"]",
        "[id*=\"total_item_discount\"]",
        "[id*=\"all_items_discount\"]",
        "[id*=\"all_items_vat\"]",
        "[id*=\"delivery_charge\"]",
        "[id*=\"tips_amount\"]",
        "[id*=\"rounding_amount\"]",
        "#finalize_total_payable",
        "#show_discount_amount",
        "#show_charge_amount",
        "#show_vat_modal",
        "#finalize_previous_due",
        "#finalize_total_paid",
        "#finalize_total_due",
        "#change_amount_div_",
        "#split_left_discount",
        "#split_left_charge",
        "#split_left_tips",
        "#split_left_tax",
        "#split_left_total_payable",
        ".item_price_split",
        ".item_dis_split",
        ".item_total_split",
        ".discount_right_box",
        ".subtotal_right_box",
        ".tax_right_box",
        ".charge_right_box",
        ".tips_right_box",
        ".total_payable_right_box",
        ".all_items_vat_last_10_",
        ".all_items_discount_last_10_",
        ".delivery_charge_last_10_",
        ".tips_amount_last_10_",
        ".total_payable_last_10_",
        ".recent_sale_modal_details_vat_",
        ".sub_total_show_last_10_",
        ".sub_total_last_10_",
        ".total_item_discount_last_10_",
        ".discounted_sub_total_amount_last_10_",
        ".sub_total_discount_last_10_"
    ];
    var amountSelector = amountSelectors.join(",");
    var originalHtml = $.fn.html;
    var originalText = $.fn.text;

    function isAmountElement(element) {
        return !!(
            element
            && element.nodeType === 1
            && element.matches
            && !/^(INPUT|TEXTAREA|SELECT|OPTION)$/.test(element.tagName)
            && element.children.length === 0
            && element.matches(amountSelector)
        );
    }

    function isPercentageValue(value) {
        return typeof value === "string" && value.indexOf("%") !== -1;
    }

    function renderAmount(element, value, inputLocalized) {
        var rawAmount = inputLocalized
            ? root.parseAppAmount(value)
            : (Number.isFinite(Number(value)) ? Number(value) : root.parseAppAmount(value));
        element.setAttribute("data-app-raw-amount", String(rawAmount));
        element.textContent = root.formatAppAmount(rawAmount);
    }

    function rawAmount(element) {
        var value = element.getAttribute("data-app-raw-amount");
        return value === null || value === ""
            ? null
            : value;
    }

    function setContent(collection, value, originalMethod) {
        if (typeof value === "function") {
            return originalMethod.apply(collection, arguments);
        }

        collection.each(function () {
            var isEmptyValue = typeof value === "string" && value.trim() === "";
            if (
                isAmountElement(this)
                && !isEmptyValue
                && !isPercentageValue(value)
                && (typeof value === "number"
                    || (typeof value === "string" && !/<[a-z][\s\S]*>/i.test(value)))
            ) {
                renderAmount(this, value);
            } else {
                if (isAmountElement(this)) {
                    this.removeAttribute("data-app-raw-amount");
                }
                originalMethod.call($(this), value);
            }
        });
        return collection;
    }

    $.fn.html = function (value) {
        if (arguments.length === 0) {
            if (this.length && isAmountElement(this[0])) {
                var raw = rawAmount(this[0]);
                if (raw !== null) {
                    return raw;
                }
            }
            return originalHtml.apply(this, arguments);
        }
        if (typeof value === "function") {
            return originalHtml.apply(this, arguments);
        }
        return setContent(this, value, originalHtml);
    };

    $.fn.text = function (value) {
        if (arguments.length === 0) {
            if (this.length && isAmountElement(this[0])) {
                var raw = rawAmount(this[0]);
                if (raw !== null) {
                    return raw;
                }
            }
            return originalText.apply(this, arguments);
        }
        if (typeof value === "function") {
            return originalText.apply(this, arguments);
        }
        return setContent(this, value, originalText);
    };

    function formatExisting(container) {
        if (!container || !container.querySelectorAll) {
            return;
        }
        var elements = container.querySelectorAll(amountSelector);
        Array.prototype.forEach.call(elements, function (element) {
            if (
                isAmountElement(element)
                && rawAmount(element) === null
                && String(element.textContent).trim() !== ""
                && !isPercentageValue(element.textContent)
            ) {
                renderAmount(element, element.textContent, true);
            }
        });
        if (
            isAmountElement(container)
            && rawAmount(container) === null
            && String(container.textContent).trim() !== ""
            && !isPercentageValue(container.textContent)
        ) {
            renderAmount(container, container.textContent, true);
        }
    }

    formatExisting(root.document);

    if (root.MutationObserver && root.document && root.document.body) {
        new root.MutationObserver(function (mutations) {
            mutations.forEach(function (mutation) {
                Array.prototype.forEach.call(mutation.addedNodes || [], function (node) {
                    if (node.nodeType === 1) {
                        formatExisting(node);
                    }
                });
            });
        }).observe(root.document.body, { childList: true, subtree: true });
    }
})(window, window.jQuery);
