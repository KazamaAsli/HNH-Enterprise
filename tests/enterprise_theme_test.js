"use strict";

const assert = require("node:assert/strict");
const test = require("node:test");
const fs = require("node:fs");
const path = require("node:path");

const {
    createController
} = require("../frequent_changing/js/enterpriseTheme.js");

function createFixture(options = {}) {
    let stored = options.stored || null;
    const calls = [];
    const adapter = {
        getStored: () => stored,
        setStored: (value) => {
            stored = value;
            calls.push(["setStored", value]);
        },
        systemPrefersDark: () => options.systemDark === true,
        apply: (theme) => calls.push(["apply", theme])
    };
    const controller = createController(adapter);
    return { adapter, calls, controller };
}

test("no stored preference follows the OS dark preference", () => {
    const fixture = createFixture({ systemDark: true });

    assert.equal(fixture.controller.current(), "dark");
    fixture.controller.apply();

    assert.deepEqual(fixture.calls, [["apply", "dark"]]);
});

test("no stored preference follows the OS light preference", () => {
    const fixture = createFixture({ systemDark: false });

    assert.equal(fixture.controller.current(), "light");
});

test("explicit dark preference overrides the OS light preference", () => {
    const fixture = createFixture({ stored: "dark", systemDark: false });

    assert.equal(fixture.controller.current(), "dark");
});

test("explicit light preference overrides the OS dark preference", () => {
    const fixture = createFixture({ stored: "light", systemDark: true });

    assert.equal(fixture.controller.current(), "light");
});

test("toggle flips dark to light and persists it", () => {
    const fixture = createFixture({ stored: "dark" });

    const next = fixture.controller.toggle();

    assert.equal(next, "light");
    assert.deepEqual(fixture.calls, [
        ["setStored", "light"],
        ["apply", "light"]
    ]);
    assert.equal(fixture.controller.current(), "light");
});

test("toggle flips light to dark and persists it", () => {
    const fixture = createFixture({ stored: "light" });

    const next = fixture.controller.toggle();

    assert.equal(next, "dark");
    assert.deepEqual(fixture.calls, [
        ["setStored", "dark"],
        ["apply", "dark"]
    ]);
});

test("toggle from system-following state pins an explicit choice", () => {
    const fixture = createFixture({ stored: null, systemDark: true });

    const next = fixture.controller.toggle();

    assert.equal(next, "light");
    assert.deepEqual(fixture.calls, [
        ["setStored", "light"],
        ["apply", "light"]
    ]);
});

test("setExplicit rejects invalid values and keeps the current theme", () => {
    const fixture = createFixture({ stored: "dark" });

    const result = fixture.controller.setExplicit("sepia");

    assert.equal(result, "dark");
    assert.deepEqual(fixture.calls, []);
});

test("setExplicit accepts valid themes", () => {
    const fixture = createFixture({ stored: null, systemDark: true });

    const result = fixture.controller.setExplicit("light");

    assert.equal(result, "light");
    assert.deepEqual(fixture.calls, [
        ["setStored", "light"],
        ["apply", "light"]
    ]);
});

// ---- Static integration contract ----
const userHomeSource = fs.readFileSync(
    path.resolve(__dirname, "../application/views/userHome.php"),
    "utf8"
);
const themeCssSource = fs.readFileSync(
    path.resolve(__dirname, "../frequent_changing/css/enterpriseTheme.css"),
    "utf8"
);

test("userHome loads theme assets after the polish stylesheet", () => {
    const polishIndex = userHomeSource.indexOf("userHomePolish.css");
    const cssIndex = userHomeSource.indexOf("enterpriseTheme.css");
    const jsIndex = userHomeSource.indexOf("enterpriseTheme.js");

    assert.ok(polishIndex >= 0);
    assert.ok(cssIndex > polishIndex);
    assert.ok(jsIndex >= 0);
});

test("anti-FOUC script runs before the first stylesheet", () => {
    const scriptIndex = userHomeSource.indexOf("localStorage.getItem('hnh_theme')");
    const jqueryIndex = userHomeSource.indexOf("jquery.min.js");
    const firstCssIndex = userHomeSource.indexOf("currency-flags.css");

    assert.ok(scriptIndex >= 0);
    assert.ok(scriptIndex < jqueryIndex);
    assert.ok(scriptIndex < firstCssIndex);
});

test("dark theme CSS declares slate surfaces for the admin shell", () => {
    assert.match(themeCssSource, /data-theme="dark"[\s\S]*--hnh-canvas: #0F172A/);
    assert.match(themeCssSource, /data-theme="dark"[\s\S]*--hnh-surface: #1E293B/);
    assert.match(themeCssSource, /admin-sidebar[\s\S]*data-theme="dark"/);
    assert.match(themeCssSource, /prefers-reduced-motion/);
});

test("dark CSS targets the bundled SweetAlert v1 classes", () => {
    assert.match(themeCssSource, /\.sweet-alert/);
    assert.doesNotMatch(themeCssSource, /\.swal2-popup/);
});

test("theme transition class is wired in the JS controller", () => {
    const themeJsSource = fs.readFileSync(
        path.resolve(__dirname, "../frequent_changing/js/enterpriseTheme.js"),
        "utf8"
    );

    assert.match(themeJsSource, /hnh-theme-transition/);
    assert.match(themeJsSource, /animateSwitch\(\)/);
    assert.match(themeJsSource, /prefers-reduced-motion/);
});

test("language dropdown keeps its responsive width rule", () => {
    const responsiveCss = fs.readFileSync(
        path.resolve(__dirname, "../frequent_changing/css/userHomeResponsive.css"),
        "utf8"
    );

    assert.match(responsiveCss, /\.menu-list \.lang-dropdown/);
    assert.doesNotMatch(
        responsiveCss,
        /\.menu-list li:first-child\s*\{[\s\S]*?width: 110px/
    );
});
