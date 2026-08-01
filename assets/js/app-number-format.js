(function (root) {
    "use strict";

    function readSetting(id, fallback) {
        var element = root.document && root.document.getElementById(id);
        return element ? String(element.value) : fallback;
    }

    function escapeRegExp(value) {
        return String(value).replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
    }

    function getSettings(options) {
        options = options || {};
        var decimalSeparator = options.decimalSeparator !== undefined
            ? String(options.decimalSeparator)
            : readSetting("decimals_separator", ".");
        var thousandsSeparator = options.thousandsSeparator !== undefined
            ? String(options.thousandsSeparator)
            : readSetting("thousands_separator", "");

        if (!["", ".", ",", " "].includes(decimalSeparator)) {
            decimalSeparator = ".";
        }
        if (!["", ".", ",", " "].includes(thousandsSeparator)
            || (decimalSeparator !== "" && thousandsSeparator === decimalSeparator)) {
            thousandsSeparator = "";
        }

        return {
            precision: options.precision !== undefined
                ? String(options.precision)
                : readSetting("ir_precision", readSetting("precision", "2")),
            decimalSeparator: decimalSeparator,
            thousandsSeparator: thousandsSeparator
        };
    }

    function parseAppAmount(value, options) {
        if (typeof value === "number") {
            return Number.isFinite(value) ? value : 0;
        }

        var settings = getSettings(options);
        var text = String(value === null || value === undefined ? "" : value).trim();
        if (text === "") {
            return 0;
        }

        var accountingNegative = text.charAt(0) === "(" && text.slice(-1) === ")";
        text = text.replace(/[^0-9.,+\- ]/g, "").replace(/\s+/g, " ").trim();
        var negative = text.charAt(0) === "-" || accountingNegative;
        text = text.replace(/[()\-+]/g, "");

        var decimalSeparator = settings.decimalSeparator;
        var thousandsSeparator = settings.thousandsSeparator;
        var looksGrouped = false;
        if (thousandsSeparator) {
            var groupedPattern = new RegExp(
                "^\\d{1,3}(?:" + escapeRegExp(thousandsSeparator) + "\\d{3})+$"
            );
            var integerCandidate = decimalSeparator && text.includes(decimalSeparator)
                ? text.slice(0, text.lastIndexOf(decimalSeparator))
                : text;
            looksGrouped = groupedPattern.test(integerCandidate);
        }

        var hasConfiguredDecimal = decimalSeparator !== ""
            && text.includes(decimalSeparator)
            && decimalSeparator !== thousandsSeparator;
        var canonicalCandidate = Number(text);
        if (Number.isFinite(canonicalCandidate) && !hasConfiguredDecimal && !looksGrouped) {
            return negative ? -Math.abs(canonicalCandidate) : canonicalCandidate;
        }

        if (thousandsSeparator) {
            text = text.replace(
                new RegExp(escapeRegExp(thousandsSeparator), "g"),
                ""
            );
        }
        if (decimalSeparator && decimalSeparator !== ".") {
            var decimalIndex = text.lastIndexOf(decimalSeparator);
            if (decimalIndex !== -1) {
                text = text.slice(0, decimalIndex).replace(
                    new RegExp(escapeRegExp(decimalSeparator), "g"),
                    ""
                ) + "." + text.slice(decimalIndex + decimalSeparator.length);
            }
        }
        text = text.replace(/ /g, "");

        var amount = Number(text);
        if (!Number.isFinite(amount)) {
            amount = 0;
        }
        return negative ? -Math.abs(amount) : amount;
    }

    function machineNumber(value, options) {
        if (typeof value === "number") {
            return Number.isFinite(value) ? value : 0;
        }
        if (options && options.inputLocalized === true) {
            return parseAppAmount(value, options);
        }

        var amount = Number(String(value === null || value === undefined ? "" : value).trim());
        return Number.isFinite(amount) ? amount : parseAppAmount(value, options);
    }

    function roundHalfAwayFromZero(amount, digits) {
        var factor = Math.pow(10, digits);
        var absolute = Math.abs(amount);
        var scaled = absolute * factor;
        var tolerance = Number.EPSILON * Math.max(1, scaled) * 2;
        var rounded = Math.floor(scaled + 0.5 + tolerance) / factor;
        return amount < 0 ? -rounded : rounded;
    }

    function canonicalNumber(value, precision, decimalSeparator, options) {
        var amount = machineNumber(value, options);
        if (!Number.isFinite(amount)) {
            amount = 0;
        }

        if (precision === "" || decimalSeparator === "") {
            return String(Math.round((amount + Number.EPSILON) * 1e12) / 1e12);
        }

        var digits = /^\d+$/.test(precision) ? Number(precision) : 2;
        digits = Math.max(0, Math.min(6, digits));
        return roundHalfAwayFromZero(amount, digits).toFixed(digits);
    }

    function formatAppAmount(value, options) {
        options = options || {};
        var settings = getSettings(options);
        var precision = settings.precision;
        var decimalSeparator = settings.decimalSeparator || ".";
        var thousandsSeparator = settings.thousandsSeparator;
        if (thousandsSeparator === decimalSeparator) {
            thousandsSeparator = "";
        }
        var canonical = canonicalNumber(value, precision, settings.decimalSeparator, options);

        var negative = canonical.charAt(0) === "-";
        if (negative) {
            canonical = canonical.slice(1);
        }
        var parts = canonical.split(".");
        var integer = parts[0];
        if (thousandsSeparator) {
            integer = integer.replace(/\B(?=(\d{3})+(?!\d))/g, thousandsSeparator);
        }
        var formatted = (negative ? "-" : "") + integer;
        if (parts.length > 1 && parts[1] !== "") {
            formatted += decimalSeparator + parts[1];
        }

        if (options.currency) {
            formatted = options.currencyPosition === "Before Amount"
                ? options.currency + formatted
                : formatted + options.currency;
        }
        return formatted;
    }

    function formatAppAmountList(values, options) {
        options = options || {};
        var items = Array.isArray(values)
            ? values
            : String(values === null || values === undefined ? "" : values)
                .split(/\s*,\s*/);
        if (items.length === 1 && String(items[0]).trim() === "") {
            return "";
        }
        return items.map(function (value) {
            return formatAppAmount(String(value).trim(), options);
        }).join(options.itemSeparator || " / ");
    }

    function formatAppMachineAmount(value, options) {
        options = options || {};
        var settings = getSettings(options);
        return canonicalNumber(
            value,
            settings.precision,
            settings.decimalSeparator,
            options
        );
    }

    function setAppAmount(element, value, options) {
        if (!element) {
            return 0;
        }
        var rawAmount = machineNumber(value, options);
        element.setAttribute("data-app-raw-amount", String(rawAmount));
        element.textContent = formatAppAmount(rawAmount, options);
        return rawAmount;
    }

    function getAppAmount(element, options) {
        if (!element) {
            return 0;
        }
        var rawAmount = element.getAttribute("data-app-raw-amount");
        if (rawAmount !== null && rawAmount !== "") {
            var parsedRaw = Number(rawAmount);
            return Number.isFinite(parsedRaw) ? parsedRaw : 0;
        }
        return parseAppAmount(element.textContent, options);
    }

    function formatAppAmounts(container) {
        var scope = container || root.document;
        if (!scope || !scope.querySelectorAll) {
            return;
        }
        var elements = scope.querySelectorAll("[data-app-amount]");
        Array.prototype.forEach.call(elements, function (element) {
            var value = element.getAttribute("data-app-amount");
            var currency = element.getAttribute("data-app-currency") || "";
            var currencyPosition = element.getAttribute("data-app-currency-position")
                || readSetting("currency_position", "Before Amount");
            setAppAmount(element, value, {
                currency: currency,
                currencyPosition: currencyPosition
            });
        });
    }

    root.formatAppAmount = formatAppAmount;
    root.formatAppAmountList = formatAppAmountList;
    root.formatAppMachineAmount = formatAppMachineAmount;
    root.parseAppAmount = parseAppAmount;
    root.setAppAmount = setAppAmount;
    root.getAppAmount = getAppAmount;
    root.formatAppAmounts = formatAppAmounts;
})(window);
