const test = require("node:test");
const assert = require("node:assert/strict");
const fs = require("node:fs");
const path = require("node:path");
const vm = require("node:vm");

function createElement(id, textContent = "") {
    const attributes = {};
    return {
        id,
        nodeType: 1,
        tagName: "SPAN",
        children: [],
        textContent,
        matches(selector) {
            return selector.includes(`#${id}`)
                || (id.includes("total_payable") && selector.includes('[id*="total_payable"]'));
        },
        setAttribute(name, value) {
            attributes[name] = String(value);
        },
        getAttribute(name) {
            return Object.hasOwn(attributes, name) ? attributes[name] : null;
        },
        removeAttribute(name) {
            delete attributes[name];
        },
    };
}

function loadPosFormatter(initialAmount = "1234.50") {
    const amount = createElement("finalize_total_payable", initialAmount);
    const settings = {
        ir_precision: { value: "2" },
        decimals_separator: { value: "," },
        thousands_separator: { value: "." },
    };
    const document = {
        body: {},
        getElementById(id) {
            return settings[id] || null;
        },
        querySelectorAll() {
            return [amount];
        },
    };

    class JQueryCollection {
        constructor(elements) {
            this.length = elements.length;
            elements.forEach((element, index) => {
                this[index] = element;
            });
        }

        each(callback) {
            for (let index = 0; index < this.length; index += 1) {
                callback.call(this[index], index, this[index]);
            }
            return this;
        }

        html(value) {
            if (arguments.length === 0) {
                return this.length ? this[0].textContent : undefined;
            }
            return this.each(function () {
                this.textContent = String(value);
            });
        }

        text(value) {
            return arguments.length === 0
                ? this.html()
                : this.html(value);
        }
    }

    function jQuery(element) {
        return new JQueryCollection(element ? [element] : []);
    }
    jQuery.fn = JQueryCollection.prototype;

    const window = { document, jQuery };
    const context = { window };
    vm.runInNewContext(
        fs.readFileSync(
            path.join(__dirname, "..", "assets", "js", "app-number-format.js"),
            "utf8"
        ),
        context
    );
    vm.runInNewContext(
        fs.readFileSync(
            path.join(__dirname, "..", "assets", "POS", "js", "pos-number-format.js"),
            "utf8"
        ),
        context
    );

    return { amount, $: jQuery };
}

test("POS displays configured separators but exposes canonical values to legacy calculations", () => {
    const { amount, $ } = loadPosFormatter();

    assert.equal(amount.textContent, "1.234,50");
    assert.equal($(amount).html(), "1234.5");

    $(amount).html(9876.5);

    assert.equal(amount.textContent, "9.876,50");
    assert.equal($(amount).html(), "9876.5");
    assert.equal(amount.getAttribute("data-app-raw-amount"), "9876.5");
});

test("POS preserves percentage values instead of converting them to monetary amounts", () => {
    const { amount, $ } = loadPosFormatter();

    $(amount).html("10%");

    assert.equal(amount.textContent, "10%");
    assert.equal($(amount).html(), "10%");
    assert.equal(amount.getAttribute("data-app-raw-amount"), null);
});

test("POS allows legacy scripts to clear amount nodes without rendering zero", () => {
    const { amount, $ } = loadPosFormatter();

    $(amount).html("");

    assert.equal(amount.textContent, "");
    assert.equal($(amount).html(), "");
    assert.equal(amount.getAttribute("data-app-raw-amount"), null);
});

test("POS keeps initially empty amount nodes empty", () => {
    const { amount, $ } = loadPosFormatter("");

    assert.equal(amount.textContent, "");
    assert.equal($(amount).html(), "");
    assert.equal(amount.getAttribute("data-app-raw-amount"), null);
});
