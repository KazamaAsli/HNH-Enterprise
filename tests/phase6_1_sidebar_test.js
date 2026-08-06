"use strict";

const assert = require("node:assert/strict");
const test = require("node:test");
const fs = require("node:fs");
const path = require("node:path");

const {
    createController
} = require("../frequent_changing/js/hnhSidebar.js");

function createFixture(options = {}) {
    let stored = options.stored || null;
    const calls = [];
    const adapter = {
        getStored: () => stored,
        setStored: (value) => {
            stored = value;
            calls.push(["setStored", value]);
        },
        apply: (collapsed) => calls.push(["apply", collapsed])
    };
    const controller = createController(adapter);
    return { adapter, calls, controller };
}

test("no stored preference resolves to expanded", () => {
    const fixture = createFixture();

    assert.equal(fixture.controller.current(), "expanded");
    fixture.controller.apply();

    assert.deepEqual(fixture.calls, [["apply", false]]);
});

test("stored collapsed preference resolves to collapsed", () => {
    const fixture = createFixture({ stored: "collapsed" });

    assert.equal(fixture.controller.current(), "collapsed");
    fixture.controller.apply();

    assert.deepEqual(fixture.calls, [["apply", true]]);
});

test("toggle collapses and persists the preference", () => {
    const fixture = createFixture({ stored: null });

    const next = fixture.controller.toggle();

    assert.equal(next, "collapsed");
    assert.deepEqual(fixture.calls, [
        ["setStored", "collapsed"],
        ["apply", true]
    ]);
    assert.equal(fixture.controller.current(), "collapsed");
});

test("toggle expands and persists the preference", () => {
    const fixture = createFixture({ stored: "collapsed" });

    const next = fixture.controller.toggle();

    assert.equal(next, "expanded");
    assert.deepEqual(fixture.calls, [
        ["setStored", "expanded"],
        ["apply", false]
    ]);
});

test("set pins and unpins exactly like the pin button", () => {
    const fixture = createFixture({ stored: "collapsed" });

    // Pin: keep it open.
    fixture.controller.set("expanded");
    assert.equal(fixture.controller.current(), "expanded");

    // Unpin: back to mini.
    fixture.controller.set("collapsed");
    assert.equal(fixture.controller.current(), "collapsed");

    assert.deepEqual(fixture.calls, [
        ["setStored", "expanded"],
        ["apply", false],
        ["setStored", "collapsed"],
        ["apply", true]
    ]);
});

test("set rejects invalid values and keeps the current state", () => {
    const fixture = createFixture({ stored: "collapsed" });

    const result = fixture.controller.set("wide");

    assert.equal(result, "collapsed");
    assert.deepEqual(fixture.calls, []);
});

test("toggle is idempotent across repeated calls", () => {
    const fixture = createFixture({ stored: null });

    fixture.controller.toggle();
    fixture.controller.toggle();
    fixture.controller.toggle();

    assert.equal(fixture.controller.current(), "collapsed");
    assert.deepEqual(fixture.calls.slice(0, 2), [
        ["setStored", "collapsed"],
        ["apply", true]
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
const sidebarJsSource = fs.readFileSync(
    path.resolve(__dirname, "../frequent_changing/js/hnhSidebar.js"),
    "utf8"
);

test("userHome wires the sidebar controller after the UI kit", () => {
    const uiKitIndex = userHomeSource.indexOf("frequent_changing/js/hnhUi.js");
    const sidebarJsIndex = userHomeSource.indexOf("frequent_changing/js/hnhSidebar.js");
    const initIndex = userHomeSource.indexOf("HnhSidebar.init()");

    assert.ok(uiKitIndex >= 0);
    assert.ok(sidebarJsIndex > uiKitIndex);
    assert.ok(initIndex > sidebarJsIndex);
});

test("menu trigger no longer relies on AdminLTE push-menu", () => {
    assert.match(userHomeSource, /data-hnh-sidebar-toggle/);
    assert.doesNotMatch(userHomeSource, /data-toggle="push-menu"/);
});

test("mini rail CSS is desktop-guarded, hover-aware and token-driven", () => {
    const miniToken = themeCssSource.indexOf("--hnh-sidebar-mini-width: 78px");
    assert.ok(miniToken >= 0);

    const rest = themeCssSource.slice(miniToken);
    assert.match(rest, /@media \(min-width: 768px\)/);
    assert.match(rest, /hnh-sidebar-collapsed:not\(\.hnh-sidebar-hover-expand\)/);
    assert.match(rest, /hnh-sidebar-hover-expand .*admin-sidebar/);
    assert.match(rest, /hnh-sidebar-pin/);
    assert.match(rest, /hnh-menu-in/);
    assert.match(rest, /--hnh-surface/);
});

test("collapsed class lives on <html> and icons swap via [data-feather]", () => {
    // The module aliases document.documentElement as `html` and toggles the
    // persisted class there (same element the head anti-FOUC script targets).
    assert.match(sidebarJsSource, /var html = doc\.documentElement/);
    assert.match(sidebarJsSource, /classList\.toggle\(COLLAPSE_CLASS/);
    assert.match(sidebarJsSource, /querySelector\("\[data-feather\]"\)/);
});

test("pin button + drawer overlay are rendered by userHome", () => {
    assert.match(userHomeSource, /data-hnh-sidebar-pin/);
    assert.match(userHomeSource, /hnh-drawer-overlay/);
    assert.match(userHomeSource, /pin_sidebar/);
    assert.match(userHomeSource, /unpin_sidebar/);
});

test("userHome pre-applies the collapsed class before first paint", () => {
    const antiFoucIndex = userHomeSource.indexOf("localStorage.getItem('hnh_sidebar')");
    const jqueryIndex = userHomeSource.indexOf("jquery.min.js");
    const firstCssIndex = userHomeSource.indexOf("currency-flags.css");

    assert.ok(antiFoucIndex >= 0);
    assert.ok(antiFoucIndex < jqueryIndex);
    assert.ok(antiFoucIndex < firstCssIndex);
});

test("sidebar module is UMD and self-contained", () => {
    assert.match(sidebarJsSource, /module\.exports/);
    assert.match(sidebarJsSource, /createController/);
    assert.match(sidebarJsSource, /"hnh_sidebar"/);
});
