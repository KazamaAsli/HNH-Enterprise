const assert = require("node:assert/strict");
const fs = require("node:fs");
const path = require("node:path");
const test = require("node:test");

const root = path.resolve(__dirname, "..");
const modulePath = path.join(root, "assets", "POS", "js", "pos-sidebar-navigation.js");
const viewPath = path.join(root, "application", "views", "sale", "POS", "main_screen.php");
const cssPath = path.join(root, "assets", "POS", "css", "pos-redesign.css");
const legacyScriptPath = path.join(root, "frequent_changing", "js", "pos_script_v7.3.js");

function loadModule() {
    assert.ok(
        fs.existsSync(modulePath),
        "pos-sidebar-navigation.js must exist to derive active state from the exact current route"
    );
    delete require.cache[require.resolve(modulePath)];
    return require(modulePath);
}

test("sidebar uses an exact normalized route and never defaults to Settings", () => {
    const sidebar = loadModule();
    const links = [
        "http://codecayon.test/setting/index",
        "http://codecayon.test/setting/tax",
        "http://codecayon.test/inventory/index",
        "http://codecayon.test/POSChecker/posAndWaiterMiddleman",
    ];

    assert.equal(sidebar.findCurrentIndex("http://codecayon.test/Sale/POS", links), 3);
    assert.equal(sidebar.findCurrentIndex("http://codecayon.test/setting/tax/", links), 1);
    assert.equal(sidebar.normalizePath("http://codecayon.test/Inventory/index"), "/inventory");
});

test("the redirected Sale/POS route visibly selects the POS sidebar link", () => {
    const sidebar = loadModule();
    const links = [
        "http://codecayon.test/setting/index",
        "http://codecayon.test/POSChecker/posAndWaiterMiddleman",
    ];

    assert.equal(sidebar.findCurrentIndex("http://codecayon.test/Sale/POS/2/7", links), 1);
});

test("nested current links open every parent menu so the active button stays visible", () => {
    const sidebar = loadModule();
    const makeNode = (selector, parentElement = null) => {
        const classes = new Set();
        return {
            parentElement,
            classes,
            matches(query) {
                return query.split(",").map((item) => item.trim()).includes(selector);
            },
            classList: {
                add(...names) {
                    names.forEach((name) => classes.add(name));
                },
            },
        };
    };
    const sidebarRoot = makeNode("#pos__sidebar");
    const settings = makeNode(".have_sub_menu", sidebarRoot);
    const settingsList = makeNode("ul", settings);
    const printer = makeNode(".have_sub_sub_menu", settingsList);
    const printerList = makeNode("ul", printer);
    const currentItem = makeNode("li", printerList);
    const currentLink = makeNode("a", currentItem);

    sidebar.openCurrentAncestors(currentLink, sidebarRoot);

    assert.equal(settings.classes.has("active"), true);
    assert.equal(printer.classes.has("active"), true);
    assert.equal(settings.classes.has("is-current-parent"), true);
    assert.equal(printer.classes.has("is-current-parent"), true);
});

test("sidebar active state has an explicit current-page indicator", () => {
    loadModule();
    const viewSource = fs.readFileSync(viewPath, "utf8");
    const cssSource = fs.readFileSync(cssPath, "utf8");

    assert.match(viewSource, /pos-sidebar-navigation\.js/);
    assert.match(cssSource, /aria-current=["']page["']/);
    assert.match(cssSource, /is-current-parent/);
});

test("opening a POS sidebar group closes stale active sibling groups", () => {
    const source = fs.readFileSync(legacyScriptPath, "utf8");
    assert.match(
        source,
        /\$\(\s*["']\.have_sub_menu\s*>\s*\.open-trigger["']\s*\)\.on\(\s*["']click["']\s*,\s*function/
    );
    assert.match(
        source,
        /\.siblings\(\s*["']\.have_sub_menu["']\s*\)\.removeClass\(\s*["']active["']\s*\)/
    );
    assert.match(
        source,
        /\$current_sub_menu\s*=\s*\$\(this\)\.parent\(\)[\s\S]{0,200}\.siblings\(\s*["']\.have_sub_sub_menu["']\s*\)\.removeClass\(\s*["']active["']\s*\)/
    );
});

test("sidebar expand indicators are SVG rather than Font Awesome CSS glyphs", () => {
    const sidebar = loadModule();
    const viewSource = fs.readFileSync(viewPath, "utf8");

    assert.doesNotMatch(viewSource, /font-family:\s*["']fontAwesome["']/i);
    assert.doesNotMatch(viewSource, /\\f06[78]/i);
    assert.match(sidebar.getToggleSvgMarkup(), /^<svg\b/);
});
