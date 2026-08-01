"use strict";

const assert = require("node:assert/strict");
const test = require("node:test");
const {
    createController,
    mount
} = require("../assets/POS/js/pos-category-navigation.js");

function createFixture(options = {}) {
    const calls = [];
    const trigger = { id: "category-trigger" };
    const adapter = {
        isMobile: () => options.mobile !== false,
        showProducts: () => calls.push(["showProducts"]),
        setOpen: (open) => calls.push(["setOpen", open]),
        focusPanel: () => calls.push(["focusPanel"]),
        restoreFocus: (element) => calls.push(["restoreFocus", element]),
        syncActive: (categoryId) => calls.push(["syncActive", categoryId])
    };

    return {
        adapter,
        calls,
        controller: createController(adapter),
        trigger
    };
}

function createMountFixture(options = {}) {
    const handlers = [];
    const calls = [];
    const body = { classes: new Set(), attrs: {} };
    const featureSaleModal = {
        classes: new Set(options.featureSaleModalOpen ? ["active"] : []),
        attrs: {}
    };
    const mainRight = { attrs: {}, visible: false };
    const surface = { classes: new Set(), attrs: {} };
    const panel = { classes: new Set(), attrs: {} };
    const showProduct = { attrs: {} };
    let modalObserverCallback = null;
    const trigger = {
        classes: new Set(["pos-category-trigger"]),
        attrs: {},
        focus: () => {}
    };
    const doc = {};
    const win = {
        matchMedia: () => ({ matches: Boolean(options.mobile) }),
        setTimeout: (callback) => callback(),
        MutationObserver: class {
            constructor(callback) {
                modalObserverCallback = callback;
            }

            observe() {}
        }
    };

    function wrap(elements, eventTarget) {
        return {
            addClass(className) {
                elements.forEach((element) => element.classes.add(className));
                return this;
            },
            attr(name, value) {
                if (value === undefined) {
                    return elements[0] && elements[0].attrs[name];
                }
                elements.forEach((element) => {
                    element.attrs[name] = value;
                });
                return this;
            },
            closest() {
                return wrap([]);
            },
            filter() {
                return this;
            },
            find() {
                return wrap([]);
            },
            first() {
                return wrap(elements.slice(0, 1));
            },
            get(index) {
                return elements[index];
            },
            hasClass(className) {
                return Boolean(elements[0] && elements[0].classes.has(className));
            },
            off() {
                return this;
            },
            on(eventName, selectorOrHandler, handler) {
                handlers.push({
                    eventName,
                    handler: handler || selectorOrHandler,
                    selector: typeof selectorOrHandler === "string" ? selectorOrHandler : null,
                    target: eventTarget
                });
                return this;
            },
            removeAttr(name) {
                elements.forEach((element) => delete element.attrs[name]);
                return this;
            },
            removeClass(className) {
                elements.forEach((element) => element.classes.delete(className));
                return this;
            },
            toggleClass(className, enabled) {
                elements.forEach((element) => {
                    if (enabled) {
                        element.classes.add(className);
                    } else {
                        element.classes.delete(className);
                    }

                    if (element === surface && className === "active") {
                        calls.push(["setOpen", enabled, mainRight.visible]);
                    }
                });
                return this;
            },
            trigger(eventName) {
                elements.forEach((element) => {
                    if (element === showProduct && eventName === "click") {
                        mainRight.visible = true;
                        calls.push(["showProducts"]);
                    }
                });
                return this;
            }
        };
    }

    function $(target) {
        if (target === doc || target === win) {
            return wrap([], target);
        }
        if (target === "body") {
            return wrap([body]);
        }
        if (target === "#pos-category-surface") {
            return wrap([surface]);
        }
        if (target === "#pos-category-panel") {
            return wrap([panel]);
        }
        if (target === ".cus_pos_modal_feature_sale_modal") {
            return wrap([featureSaleModal]);
        }
        if (target === ".pos-category-trigger") {
            return wrap([trigger]);
        }
        if (target === ".show_product") {
            return wrap([showProduct]);
        }
        if (target === trigger) {
            return wrap([trigger]);
        }
        return wrap([]);
    }

    return {
        $,
        body,
        calls,
        doc,
        featureSaleModal,
        handlers,
        mainRight,
        surface,
        trigger,
        triggerModalMutation() {
            if (modalObserverCallback) {
                modalObserverCallback();
            }
        },
        win
    };
}

test("mobile category action opens Products before the category surface", () => {
    const fixture = createFixture();

    fixture.controller.openFrom(fixture.trigger);

    assert.deepEqual(fixture.calls, [
        ["showProducts"],
        ["setOpen", true],
        ["focusPanel"]
    ]);
    assert.equal(fixture.controller.isOpen(), true);
});

test("desktop category action does not change the active POS pane", () => {
    const fixture = createFixture({ mobile: false });

    fixture.controller.openFrom(fixture.trigger);

    assert.deepEqual(fixture.calls, [
        ["setOpen", true],
        ["focusPanel"]
    ]);
});

test("selecting a category synchronizes state, closes, and restores focus", () => {
    const fixture = createFixture();

    fixture.controller.openFrom(fixture.trigger);
    fixture.calls.length = 0;
    fixture.controller.select("17");

    assert.deepEqual(fixture.calls, [
        ["syncActive", "17"],
        ["setOpen", false],
        ["restoreFocus", fixture.trigger]
    ]);
    assert.equal(fixture.controller.isOpen(), false);
});

test("toggle closes an open surface without reopening Products", () => {
    const fixture = createFixture();

    fixture.controller.openFrom(fixture.trigger);
    fixture.calls.length = 0;
    fixture.controller.toggleFrom(fixture.trigger);

    assert.deepEqual(fixture.calls, [
        ["setOpen", false],
        ["restoreFocus", fixture.trigger]
    ]);
});

test("Category trigger click does not bubble to the legacy window closer", () => {
    const fixture = createMountFixture();
    const controller = mount(fixture.$, fixture.win, fixture.doc);
    const triggerHandler = fixture.handlers.find(
        (entry) =>
            entry.target === fixture.doc &&
            entry.eventName === "click.posCategory" &&
            entry.selector === ".pos-category-trigger"
    ).handler;
    const event = {
        currentTarget: fixture.trigger,
        preventDefault() {},
        propagationStopped: false,
        stopPropagation() {
            this.propagationStopped = true;
        },
        target: fixture.trigger
    };

    triggerHandler(event);

    if (!event.propagationStopped) {
        fixture.surface.classes.delete("active");
    }

    assert.equal(event.propagationStopped, true);
    assert.equal(fixture.surface.classes.has("active"), true);
    assert.equal(controller.isOpen(), true);
});

test("mounted mobile Category trigger shows Products before opening its panel", () => {
    const fixture = createMountFixture({ mobile: true });
    mount(fixture.$, fixture.win, fixture.doc);
    const triggerHandler = fixture.handlers.find(
        (entry) =>
            entry.target === fixture.doc &&
            entry.eventName === "click.posCategory" &&
            entry.selector === ".pos-category-trigger"
    ).handler;

    triggerHandler({
        currentTarget: fixture.trigger,
        preventDefault() {},
        stopPropagation() {},
        target: fixture.trigger
    });

    assert.deepEqual(fixture.calls.slice(0, 2), [
        ["showProducts"],
        ["setOpen", true, true]
    ]);
    assert.equal(fixture.mainRight.visible, true);
    assert.equal(fixture.surface.classes.has("active"), true);
});

test("feature sales modal hides the responsive Category trigger behind it", () => {
    const fixture = createMountFixture({ featureSaleModalOpen: true });

    mount(fixture.$, fixture.win, fixture.doc);

    assert.equal(fixture.body.classes.has("pos-feature-sale-open"), true);

    fixture.featureSaleModal.classes.delete("active");
    fixture.triggerModalMutation();

    assert.equal(fixture.body.classes.has("pos-feature-sale-open"), false);
});

const fs = require("node:fs");
const path = require("node:path");

const viewSource = fs.readFileSync(
    path.resolve(__dirname, "../application/views/sale/POS/main_screen.php"),
    "utf8"
);
const browserSource = fs.readFileSync(
    path.resolve(__dirname, "../assets/POS/js/pos-category-navigation.js"),
    "utf8"
);

test("POS view exposes mobile and toolbar category triggers for one panel", () => {
    assert.match(viewSource, /pos-category-trigger--mobile/);
    assert.match(viewSource, /pos-category-trigger--modal/);
    assert.match(viewSource, /pos-category-trigger--toolbar/);
    assert.match(viewSource, /id="pos-category-panel"/);
    assert.match(viewSource, /aria-controls="pos-category-panel"/);
    assert.match(viewSource, /data-category-id="all"/);
    assert.match(viewSource, /data-category-id="'\s*\.\s*\$category_id/);
});

test("POS view loads the category controller after the POS redesign script", () => {
    const redesignIndex = viewSource.indexOf("assets/POS/js/pos-redesign.js");
    const categoryIndex = viewSource.indexOf(
        "assets/POS/js/pos-category-navigation.js"
    );

    assert.ok(redesignIndex >= 0);
    assert.ok(categoryIndex > redesignIndex);
});

test("browser orchestration reuses Products and legacy category hooks", () => {
    assert.match(browserSource, /function mount\(\$, win, doc\)/);
    assert.match(browserSource, /\.show_product/);
    assert.match(browserSource, /\.category_button/);
    assert.match(browserSource, /\.button_category_show_all1/);
    assert.match(browserSource, /\.cus_pos_modal\.active/);
    assert.match(browserSource, /keydown\.posCategory/);
    assert.match(browserSource, /orientationchange\.posCategory/);
});

const cssSource = fs.readFileSync(
    path.resolve(__dirname, "../assets/POS/css/pos-redesign.css"),
    "utf8"
);

test("category CSS keeps touch targets and the wide trigger visible", () => {
    assert.match(
        cssSource,
        /\.pos-category-trigger[\s\S]*min-height:\s*44px/
    );
    assert.match(
        cssSource,
        /@media \(min-width:\s*1300px\)[\s\S]*cat-list-wrapper[\s\S]*display:\s*block\s*!important/
    );
});

test("mobile category CSS defines a sheet and five actions without a backdrop", () => {
    assert.match(
        cssSource,
        /@media \(max-width:\s*700px\)[\s\S]*grid-template-columns:\s*repeat\(5/
    );
    assert.match(
        cssSource,
        /@media \(max-width:\s*700px\)[\s\S]*pos-category-panel[\s\S]*position:\s*fixed/
    );
    assert.doesNotMatch(cssSource, /pos-category-backdrop/);
    assert.doesNotMatch(viewSource, /pos-category-backdrop/);
});

test("feature sales modal CSS leaves only its Category trigger visible", () => {
    assert.match(
        cssSource,
        /body\.pos-redesign\.pos-feature-sale-open[\s\S]*pos-category-trigger--mobile[\s\S]*pos-category-trigger--toolbar[\s\S]*display:\s*none\s*!important/
    );
});

test("category motion honors reduced-motion preferences", () => {
    assert.match(
        cssSource,
        /@media \(prefers-reduced-motion:\s*reduce\)[\s\S]*pos-category-panel/
    );
});

test("mobile category CSS keeps the product ancestor visible while the sheet is open", () => {
    assert.match(
        cssSource,
        /@media \(max-width:\s*700px\)[\s\S]*body\.pos-redesign\.pos-category-open[\s\S]*#main_part[\s\S]*\.main_right\s*\{[\s\S]*display:\s*block\s*!important/
    );
});

test("category CSS restores the desktop rail at 1300px and wider", () => {
    assert.match(
        cssSource,
        /@media \(min-width:\s*1300px\)[\s\S]*#main_item_holder[\s\S]*category-list\s*\{[\s\S]*display:\s*block\s*!important/
    );
});

const redesignSource = fs.readFileSync(
    path.resolve(__dirname, "../assets/POS/js/pos-redesign.js"),
    "utf8"
);

test("legacy POS redesign no longer owns category active state", () => {
    assert.doesNotMatch(
        redesignSource,
        /\.category-list \.button_category_show_all1[\s\S]*aria-current/
    );
    assert.doesNotMatch(
        redesignSource,
        /click\.posRedesign[\s\S]*\.category-list \.category_button/
    );
});
