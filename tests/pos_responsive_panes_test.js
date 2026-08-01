const assert = require("node:assert/strict");
const fs = require("node:fs");
const path = require("node:path");
const test = require("node:test");

const root = path.resolve(__dirname, "..");
const modulePath = path.join(root, "assets", "POS", "js", "pos-responsive-panes.js");
const viewPath = path.join(root, "application", "views", "sale", "POS", "main_screen.php");

function loadModule() {
    assert.ok(
        fs.existsSync(modulePath),
        "pos-responsive-panes.js must exist so mobile product/cart navigation can close running orders"
    );
    delete require.cache[require.resolve(modulePath)];
    return require(modulePath);
}

test("selecting product closes the responsive running-order pane and overlay", () => {
    const panes = loadModule();
    const calls = [];

    panes.closeRunningOrders({
        closeRunningOrders: () => calls.push("close"),
        resetTrigger: () => calls.push("reset"),
        hideOverlay: () => calls.push("overlay"),
    });

    assert.deepEqual(calls, ["close", "reset", "overlay"]);
});

test("responsive pane handler covers both product and cart navigation", () => {
    const panes = loadModule();
    assert.match(panes.selector, /\.show_product/);
    assert.match(panes.selector, /\.show_cart_list/);

    const viewSource = fs.readFileSync(viewPath, "utf8");
    assert.match(viewSource, /pos-responsive-panes\.js/);
});
