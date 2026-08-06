"use strict";

const assert = require("node:assert/strict");
const test = require("node:test");
const fs = require("node:fs");
const path = require("node:path");

const {
    createToastController,
    DEFAULT_DURATION,
    DANGER_DURATION
} = require("../frequent_changing/js/hnhUi.js");

function createFixture(options = {}) {
    const shown = [];
    const adapter = {
        show: (message, type, duration) => {
            const entry = { message, type, duration };
            shown.push(entry);
            return entry;
        }
    };
    const controller = createToastController(adapter);
    return { shown, controller };
}

test("success shows with the default duration and success type", () => {
    const fixture = createFixture();

    fixture.controller.success("Saved");

    assert.equal(fixture.shown.length, 1);
    assert.equal(fixture.shown[0].type, "success");
    assert.equal(fixture.shown[0].message, "Saved");
    assert.equal(fixture.shown[0].duration, DEFAULT_DURATION);
});

test("danger uses a longer auto-dismiss duration", () => {
    const fixture = createFixture();

    fixture.controller.danger("Something failed");

    assert.equal(fixture.shown[0].type, "danger");
    assert.equal(fixture.shown[0].duration, DANGER_DURATION);
});

test("unknown types are normalised to default", () => {
    const fixture = createFixture();

    fixture.controller.show("hi", "neon");

    assert.equal(fixture.shown[0].type, "default");
});

test("explicit positive duration wins over the type default", () => {
    const fixture = createFixture();

    fixture.controller.show("ping", "info", 1500);

    assert.equal(fixture.shown[0].duration, 1500);
});

test("zero/negative explicit durations fall back to the type default", () => {
    const fixture = createFixture();

    fixture.controller.show("x", "danger", 0);

    assert.equal(fixture.shown[0].duration, DANGER_DURATION);
});

test("null and undefined messages are coerced to empty strings", () => {
    const fixture = createFixture();

    fixture.controller.info(null);
    fixture.controller.warning(undefined);

    assert.equal(fixture.shown[0].message, "");
    assert.equal(fixture.shown[1].message, "");
});

test("normalize maps the four supported types", () => {
    const fixture = createFixture();

    assert.equal(fixture.controller.normalize("success"), "success");
    assert.equal(fixture.controller.normalize("danger"), "danger");
    assert.equal(fixture.controller.normalize("warning"), "warning");
    assert.equal(fixture.controller.normalize("info"), "info");
});

// ---- Static integration contract ----
const uiJsSource = fs.readFileSync(
    path.resolve(__dirname, "../frequent_changing/js/hnhUi.js"),
    "utf8"
);
const userHomeSource = fs.readFileSync(
    path.resolve(__dirname, "../application/views/userHome.php"),
    "utf8"
);
const themeCssSource = fs.readFileSync(
    path.resolve(__dirname, "../frequent_changing/css/enterpriseTheme.css"),
    "utf8"
);

test("hnhUi exposes browser init and the empty-table enhancer", () => {
    assert.match(uiJsSource, /init:\s*function\s*\(\)/);
    assert.match(uiJsSource, /enhanceTables/);
    assert.match(uiJsSource, /dataTables_empty/);
});

test("userHome wires HnhUi after the theme controller", () => {
    const themeIndex = userHomeSource.indexOf("enterpriseTheme.js");
    const uiIndex = userHomeSource.indexOf("hnhUi.js");
    const initIndex = userHomeSource.indexOf("window.HnhUi && window.HnhUi.init()");

    assert.ok(themeIndex >= 0);
    assert.ok(uiIndex > themeIndex);
    assert.ok(initIndex >= 0);
});

test("userHome passes the translated empty-state label", () => {
    assert.match(userHomeSource, /data-hnh-no-data/);
    assert.match(userHomeSource, /lang\('no_data'\)/);
});

test("toast CSS is dark-mode aware via tokens only", () => {
    assert.match(themeCssSource, /\.hnh-toast-region/);
    assert.match(themeCssSource, /\.hnh-toast\s*\{[\s\S]*?var\(--hnh-surface\)/);
    assert.match(themeCssSource, /\.hnh-toast\s*\{[\s\S]*?var\(--hnh-elevation-3\)/);
    assert.match(themeCssSource, /\.hnh-toast\s*\{[\s\S]*?border: 1px solid var\(--hnh-border\)/);
});

test("empty-state and skeleton CSS honour reduced motion", () => {
    assert.match(themeCssSource, /\.hnh-skeleton/);
    assert.match(themeCssSource, /hnh-skeleton-shimmer/);
    assert.match(themeCssSource, /prefers-reduced-motion/);
});

test("skeleton helper classes exist in the JS reveal path", () => {
    assert.match(uiJsSource, /hnh-skeleton-revealed/);
    assert.match(uiJsSource, /hnh-skeleton-hidden/);
});

test("review fixes: DataTables colspan preserved, injected rows stripped", () => {
    // fillEmptyCell must NOT force colSpan = 1 (it would squash DataTables'
    // own full-width empty cell); only plain-table rows compute colSpan.
    const fillBody = uiJsSource.slice(uiJsSource.indexOf("function fillEmptyCell"), uiJsSource.indexOf("function colCount"));
    assert.doesNotMatch(fillBody, /colSpan\s*=\s*1/);
    // Injected placeholder rows are tagged and removed on the next pass.
    assert.match(uiJsSource, /data-hnh-injected/);
    assert.match(uiJsSource, /stripInjected/);
    // Legacy alert removal guards the parent chain.
    assert.match(uiJsSource, /alertEl\.parentNode\.parentNode/);
});

test("toast close button uses a translated aria-label", () => {
    assert.match(uiJsSource, /data-hnh-close/);
    assert.match(uiJsSource, /closeLabel\(\)/);
    assert.doesNotMatch(uiJsSource, /setAttribute\("aria-label", "Close"\)/);
});

test("requestAnimationFrame has a setTimeout fallback", () => {
    assert.match(uiJsSource, /requestAnimationFrame/);
    assert.match(uiJsSource, /setTimeout\(function \(\) \{\s*el\.classList\.add\("hnh-toast-in"\);/);
});
