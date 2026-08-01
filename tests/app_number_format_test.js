const test = require("node:test");
const assert = require("node:assert/strict");
const fs = require("node:fs");
const path = require("node:path");
const vm = require("node:vm");

function loadFormatter(settings = {}) {
    const elements = Object.fromEntries(
        Object.entries(settings).map(([id, value]) => [id, { value }])
    );
    const window = {
        document: {
            getElementById(id) {
                return elements[id] || null;
            },
        },
    };
    const source = fs.readFileSync(
        path.join(__dirname, "..", "assets", "js", "app-number-format.js"),
        "utf8"
    );
    vm.runInNewContext(source, { window });
    return window;
}

test("formats configured thousands and decimal separators", () => {
    const { formatAppAmount: format } = loadFormatter({
        precision: "2",
        decimals_separator: ",",
        thousands_separator: ".",
    });
    assert.equal(format(1234567.891), "1.234.567,89");
});

test("supports disabled precision and decimal separator safely", () => {
    const { formatAppAmount: format } = loadFormatter({
        precision: "",
        decimals_separator: "",
        thousands_separator: "",
    });
    assert.equal(format(1234.5), "1234.5");
});

test("does not reuse the fallback decimal point as a thousands separator", () => {
    const { formatAppAmount } = loadFormatter({
        precision: "2",
        decimals_separator: "",
        thousands_separator: ".",
    });

    assert.equal(formatAppAmount(1234.5), "1234.5");
});

test("keeps currency placement separate from the numeric value", () => {
    const { formatAppAmount: format } = loadFormatter({
        precision: "3",
        decimals_separator: ".",
        thousands_separator: " ",
    });
    assert.equal(
        format(-1234567.5, { currency: "Rp", currencyPosition: "Before Amount" }),
        "Rp-1 234 567.500"
    );
});

test("parses the configured display format back to a machine number", () => {
    const { parseAppAmount } = loadFormatter({
        precision: "2",
        decimals_separator: ",",
        thousands_separator: ".",
    });

    assert.equal(parseAppAmount("Rp 1.234.567,89"), 1234567.89);
    assert.equal(parseAppAmount("-9.876,50"), -9876.5);
    assert.equal(parseAppAmount("(1.234,50)"), -1234.5);
});

test("formats an explicitly localized value without turning it into zero", () => {
    const { formatAppAmount } = loadFormatter({
        precision: "2",
        decimals_separator: ",",
        thousands_separator: ".",
    });

    assert.equal(
        formatAppAmount("1.234,5", { inputLocalized: true }),
        "1.234,50"
    );
});

test("treats numeric strings as canonical machine values even when they resemble grouping", () => {
    const { formatAppAmount } = loadFormatter({
        precision: "3",
        decimals_separator: ",",
        thousands_separator: ".",
    });

    assert.equal(formatAppAmount("12.000"), "12,000");
});

test("stores a canonical raw value when rendering an amount element", () => {
    const attributes = {};
    const element = {
        textContent: "",
        setAttribute(name, value) {
            attributes[name] = String(value);
        },
        getAttribute(name) {
            return attributes[name] ?? null;
        },
    };
    const { setAppAmount, getAppAmount } = loadFormatter({
        precision: "2",
        decimals_separator: ",",
        thousands_separator: ".",
    });

    setAppAmount(element, 1234.5);

    assert.equal(element.textContent, "1.234,50");
    assert.equal(attributes["data-app-raw-amount"], "1234.5");
    assert.equal(getAppAmount(element), 1234.5);
});

test("emits separator-free machine values for forms and API payloads", () => {
    const { formatAppMachineAmount } = loadFormatter({
        precision: "3",
        decimals_separator: ",",
        thousands_separator: ".",
    });

    assert.equal(formatAppMachineAmount(12.3456), "12.346");
    assert.equal(
        formatAppMachineAmount(12.3456, {
            precision: "",
            decimalSeparator: ",",
        }),
        "12.3456"
    );
});

test("rounds midpoint amounts half away from zero like PHP", () => {
    const { formatAppAmount, formatAppMachineAmount } = loadFormatter({
        precision: "2",
        decimals_separator: ".",
        thousands_separator: "",
    });

    for (const [value, expected] of [
        [1.005, "1.01"],
        [-1.005, "-1.01"],
        [2.675, "2.68"],
        [-2.675, "-2.68"],
    ]) {
        assert.equal(formatAppAmount(value), expected);
        assert.equal(formatAppMachineAmount(value), expected);
    }
});

test("formats canonical amount lists item by item", () => {
    const { formatAppAmountList } = loadFormatter({
        precision: "2",
        decimals_separator: ",",
        thousands_separator: ".",
    });

    assert.equal(formatAppAmountList("10, 2000.5"), "10,00 / 2.000,50");
    assert.equal(formatAppAmountList(["1.005", "-2.675"]), "1,01 / -2,68");
});
