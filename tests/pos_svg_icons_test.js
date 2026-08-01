const assert = require("node:assert/strict");
const fs = require("node:fs");
const path = require("node:path");
const test = require("node:test");

const root = path.resolve(__dirname, "..");
const modulePath = path.join(root, "assets", "POS", "js", "pos-svg-icons.js");
const viewPath = path.join(root, "application", "views", "sale", "POS", "main_screen.php");
const legacyScriptPath = path.join(root, "frequent_changing", "js", "pos_script_v7.3.js");
const cssPath = path.join(root, "assets", "POS", "css", "pos-redesign.css");

function loadModule() {
    assert.ok(
        fs.existsSync(modulePath),
        "pos-svg-icons.js must exist to replace POS icon-font glyphs with inline SVG"
    );
    delete require.cache[require.resolve(modulePath)];
    return require(modulePath);
}

test("POS icon markup is an explicit, accessible inline SVG", () => {
    const icons = loadModule();
    const markup = icons.getSvgMarkup("fas fa-shopping-bag");

    assert.match(markup, /^<svg\b/);
    assert.match(markup, /width="24"/);
    assert.match(markup, /height="24"/);
    assert.match(markup, /viewBox="0 0 24 24"/);
    assert.match(markup, /aria-hidden="true"/);
});

test("every Font Awesome icon currently used by POS has a named SVG mapping", () => {
    const icons = loadModule();
    const feather = require(path.join(root, "assets", "dist", "js", "feather.min.js"));
    const source = [
        fs.readFileSync(viewPath, "utf8"),
        fs.readFileSync(legacyScriptPath, "utf8"),
    ].join("\n");
    const names = new Set();
    const pattern = /\bfa(?:s|r|l|b)?\s+(fa-[a-z0-9-]+)/gi;
    let match;

    while ((match = pattern.exec(source))) {
        names.add(match[1]);
    }

    assert.ok(names.size > 20, "the fixture should cover the real POS icon set");
    for (const name of names) {
        const iconKey = icons.getIconKey(name);
        assert.notEqual(iconKey, "fallback", `missing SVG mapping for ${name}`);
        assert.ok(feather.icons[iconKey], `Feather has no SVG named ${iconKey} for ${name}`);
    }
});

test("dynamic icon class changes replace the existing SVG without replacing its wrapper", () => {
    const icons = loadModule();
    const attributes = new Map();
    const element = {
        className: "fas fa-expand-arrows-alt",
        innerHTML: "",
        classList: {
            add(name) {
                if (!element.className.includes(name)) {
                    element.className += ` ${name}`;
                }
            },
        },
        getAttribute(name) {
            return attributes.get(name) || null;
        },
        setAttribute(name, value) {
            attributes.set(name, value);
        },
        querySelector(selector) {
            return selector === "svg" && this.innerHTML.includes("<svg") ? {} : null;
        },
    };

    assert.equal(icons.hydrateElement(element), true);
    assert.equal(attributes.get("data-pos-svg-icon"), "fa-expand-arrows-alt");

    element.className = "fas fa-times pos-svg-icon";
    assert.equal(icons.hydrateElement(element), true);
    assert.equal(attributes.get("data-pos-svg-icon"), "fa-times");
    assert.match(element.innerHTML, /<svg/);
});

test("SVG hydration preserves any visible label inside a legacy icon wrapper", () => {
    const icons = loadModule();
    const attributes = new Map();
    const element = {
        className: "fal fa-expand-arrows-alt",
        innerHTML: "Fullscreen",
        classList: { add() {} },
        getAttribute(name) {
            return attributes.get(name) || null;
        },
        setAttribute(name, value) {
            attributes.set(name, value);
        },
        querySelector() {
            return null;
        },
    };

    icons.hydrateElement(element);

    assert.match(element.innerHTML, /<svg/);
    assert.match(element.innerHTML, /Fullscreen/);
});

test("the SVG hydrator remains loaded for dynamically inserted POS content", () => {
    loadModule();
    const viewSource = fs.readFileSync(viewPath, "utf8");
    const cssSource = fs.readFileSync(cssPath, "utf8");

    assert.match(viewSource, /pos-svg-icons\.js/);
    assert.match(cssSource, /\.pos-svg-icon::before/);
    assert.match(cssSource, /content:\s*none\s*!important/);
});
