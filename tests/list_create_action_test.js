"use strict";

const assert = require("node:assert/strict");
const fs = require("node:fs");
const path = require("node:path");
const test = require("node:test");
const vm = require("node:vm");

const scriptPath = path.resolve(
    __dirname,
    "../frequent_changing/js/list_create_action.js"
);

class FakeClassList {
    constructor(initialValue) {
        this.values = new Set(
            String(initialValue || "")
                .split(/\s+/)
                .filter(Boolean)
        );
    }

    add(value) {
        this.values.add(value);
    }

    remove(value) {
        this.values.delete(value);
    }

    contains(value) {
        return this.values.has(value);
    }

    toString() {
        return Array.from(this.values).join(" ");
    }
}

class FakeElement {
    constructor(tagName, attributes = {}) {
        this.tagName = tagName.toUpperCase();
        this.attributes = {};
        this.children = [];
        this.classList = new FakeClassList();
        this.parentNode = null;
        this.textContent = "";

        Object.entries(attributes).forEach(([name, value]) => {
            this.setAttribute(name, value);
        });
    }

    get className() {
        return this.classList.toString();
    }

    set className(value) {
        this.classList = new FakeClassList(value);
        this.attributes.class = value;
    }

    get href() {
        return this.getAttribute("href") || "";
    }

    set href(value) {
        this.setAttribute("href", value);
    }

    setAttribute(name, value) {
        this.attributes[name] = String(value);
        if (name === "class") {
            this.classList = new FakeClassList(value);
        }
    }

    getAttribute(name) {
        return Object.prototype.hasOwnProperty.call(this.attributes, name)
            ? this.attributes[name]
            : null;
    }

    appendChild(child) {
        child.parentNode = this;
        this.children.push(child);
        return child;
    }

    remove() {
        if (!this.parentNode) {
            return;
        }

        this.parentNode.children = this.parentNode.children.filter(
            (child) => child !== this
        );
        this.parentNode = null;
    }

    cloneNode(deep) {
        const clone = new FakeElement(this.tagName, this.attributes);
        clone.textContent = this.textContent;

        if (deep) {
            this.children.forEach((child) => clone.appendChild(child.cloneNode(true)));
        }

        return clone;
    }

    querySelector(selector) {
        return this.querySelectorAll(selector)[0] || null;
    }

    querySelectorAll(selector) {
        const selectors = selector.split(",").map((part) => part.trim());
        const matches = [];

        function elementMatches(element) {
            return selectors.some((part) => {
                if (part === "a[href]") {
                    return element.tagName === "A" && Boolean(element.href);
                }
                if (part.startsWith(".")) {
                    return element.classList.contains(part.slice(1));
                }
                return element.tagName === part.toUpperCase();
            });
        }

        function visit(element) {
            element.children.forEach((child) => {
                if (elementMatches(child)) {
                    matches.push(child);
                }
                visit(child);
            });
        }

        visit(this);
        return matches;
    }
}

class FakeDocument {
    constructor(menu, header) {
        this.readyState = "complete";
        this.menu = menu;
        this.header = header;
    }

    createElement(tagName) {
        return new FakeElement(tagName);
    }

    querySelectorAll(selector) {
        if (
            selector.includes(".admin-sidebar .treeview-menu") ||
            selector.includes("#pos__sidebar .sub__menu__list")
        ) {
            return [this.menu];
        }
        if (selector === ".content-wrapper .content-header") {
            return [this.header];
        }
        return [];
    }
}

function appendLink(item, href, label) {
    const link = item.appendChild(new FakeElement("a", { href }));
    link.textContent = label;
    return link;
}

function createFixture(options = {}) {
    const currentUrl =
        options.currentUrl ||
        "http://localhost/CODECAYON/Kitchen/kitchens";
    const addUrl =
        options.addUrl ||
        "http://localhost/CODECAYON/Kitchen/addEditKitchen";
    const listUrl =
        options.listUrl ||
        "http://localhost/CODECAYON/Kitchen/kitchens";
    const wrapper = new FakeElement("li", { class: "treeview" });
    const parentLink = wrapper.appendChild(new FakeElement("a", { href: "#" }));
    parentLink.textContent = "Kitchen";
    const menu = wrapper.appendChild(new FakeElement("ul", { class: "treeview-menu" }));
    const header = new FakeElement("section", { class: "content-header" });
    const row = header.appendChild(new FakeElement("div", { class: "row" }));
    row.appendChild(new FakeElement("h2", { class: "top-left-header" }));

    let addItem = null;
    if (!options.withoutCreatePermission) {
        addItem = menu.appendChild(
            new FakeElement("li", { "data-access": "add-98" })
        );
        appendLink(addItem, addUrl, "Add Kitchen");
    }

    const listItem = menu.appendChild(
        new FakeElement("li", { "data-access": "view-98" })
    );
    appendLink(listItem, listUrl, "List Kitchen");

    if (options.existingHeaderAction) {
        appendLink(header, addUrl, "Add Kitchen");
    }

    const document = new FakeDocument(menu, header);
    const window = {
        location: { href: currentUrl },
        SIDEBAR_LIST_LABEL: options.listLabel || "",
        feather: {
            calls: 0,
            replace() {
                this.calls += 1;
            }
        }
    };

    return {
        addItem,
        addUrl,
        document,
        header,
        listItem,
        listUrl,
        menu,
        parentLink,
        window,
        wrapper
    };
}

function runProductionScript(fixture) {
    let source = fs.readFileSync(scriptPath, "utf8");

    if (process.env.LIST_CREATE_ACTION_MUTATION === "keep-sidebar-item") {
        source = source.replace("item.remove();", "");
    }

    vm.runInNewContext(source, {
        Array,
        URL,
        console,
        decodeURIComponent,
        document: fixture.document,
        window: fixture.window
    });
}

test("moves the permitted Add action from the sidebar to its matching list header", () => {
    const fixture = createFixture();

    runProductionScript(fixture);

    assert.deepEqual(fixture.menu.children, [fixture.listItem]);
    assert.equal(
        fixture.header.classList.contains("list-create-action-host"),
        true
    );

    const action = fixture.header.querySelector(".list-create-action");
    const button = action.querySelector(".list-create-action__button");
    const icon = button.children[0];

    assert.equal(button.href, fixture.addUrl);
    assert.equal(button.getAttribute("aria-label"), "Add Kitchen");
    assert.equal(icon.getAttribute("data-feather"), "plus");
    assert.equal(fixture.window.feather.calls, 1);
});

test("does not duplicate an Add action already rendered by the list page", () => {
    const fixture = createFixture({ existingHeaderAction: true });

    runProductionScript(fixture);

    assert.deepEqual(fixture.menu.children, [fixture.listItem]);
    assert.equal(
        fixture.header.querySelectorAll("a[href]").filter(
            (link) => link.href === fixture.addUrl
        ).length,
        1
    );
    assert.equal(fixture.header.querySelector(".list-create-action"), null);
});

test("does not expose an Add action when its permission item is absent", () => {
    const fixture = createFixture({ withoutCreatePermission: true });

    runProductionScript(fixture);

    assert.deepEqual(fixture.menu.children, [fixture.listItem]);
    assert.equal(fixture.header.querySelector(".list-create-action"), null);
});

test("matches list routes across index.php, case, and trailing-slash differences", () => {
    const fixture = createFixture({
        currentUrl: "http://localhost/CODECAYON/index.php/kitchen/kitchens/",
        listUrl: "http://localhost/CODECAYON/Kitchen/kitchens"
    });

    runProductionScript(fixture);

    assert.ok(fixture.header.querySelector(".list-create-action__button"));
});

test("removes the List prefix from visible sidebar labels", () => {
    const fixture = createFixture({ withoutCreatePermission: true });

    runProductionScript(fixture);

    assert.equal(fixture.listItem.querySelector("a").textContent, "Kitchen");
});

test("removes the translated list prefix from sidebar labels", () => {
    const fixture = createFixture({
        withoutCreatePermission: true,
        listLabel: "Daftar"
    });
    fixture.listItem.querySelector("a").textContent = "Daftar Kitchen";

    runProductionScript(fixture);

    assert.equal(fixture.listItem.querySelector("a").textContent, "Kitchen");
});

test("turns a dropdown with one remaining menu into a direct link", () => {
    const fixture = createFixture({ withoutCreatePermission: true });

    runProductionScript(fixture);

    assert.equal(fixture.parentLink.href, fixture.listUrl);
    assert.equal(fixture.wrapper.classList.contains("treeview"), false);
    assert.equal(fixture.menu.parentNode, null);
});
