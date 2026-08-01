"use strict";

const assert = require("node:assert/strict");
const fs = require("node:fs");
const os = require("node:os");
const path = require("node:path");
const { pathToFileURL } = require("node:url");
const { spawnSync } = require("node:child_process");
const test = require("node:test");

const chromeCandidates = [
    process.env.CHROME_BIN,
    "C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe",
    "C:\\Program Files (x86)\\Google\\Chrome\\Application\\chrome.exe",
    "/usr/bin/google-chrome",
    "/usr/bin/chromium",
    "/usr/bin/chromium-browser"
].filter(Boolean);
const chromePath = chromeCandidates.find((candidate) => fs.existsSync(candidate));
const renderedLayouts = new Map();

function renderLayout(width, height) {
    const cacheKey = `${width}x${height}`;

    if (renderedLayouts.has(cacheKey)) {
        return renderedLayouts.get(cacheKey);
    }

    const css = [
        "../assets/POS/css/style.css",
        "../assets/POS/css/style2.css",
        "../assets/POS/css/customModal.css",
        "../assets/POS/css/pos-redesign.css"
    ]
        .map((relativePath) =>
            fs.readFileSync(path.resolve(__dirname, relativePath), "utf8")
        )
        .join("\n");
    const tempRoot = fs.mkdtempSync(path.join(os.tmpdir(), "pos-responsive-layout-"));
    const fixturePath = path.join(tempRoot, "fixture.html");
    const profilePath = path.join(tempRoot, "chrome-profile");
    const html = `<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>${css}</style>
    <style>
        * { box-sizing: border-box; }
        html, body { width: 100%; height: 100%; margin: 0; }
        body.pos-redesign { overflow: hidden; }
        #main_part { height: 100vh !important; }
        #main_part > .left_item { height: 100%; }
        .main_middle { display: flex; min-height: 0; flex-direction: column; }
        .main_center { height: 210px !important; flex: 1 1 auto; }
        .test-open {
            animation-delay: -2s !important;
            animation-duration: 0.001s !important;
            transition: none !important;
        }
        .test-long-content { height: 620px; padding: 12px; }
    </style>
</head>
<body class="pos-redesign">
    <div id="main_part">
        <div class="left_item">
            <aside class="main_left"></aside>
            <section class="main_middle" style="display: block">
                <div class="main_center">
                    <div class="order_table_holder">
                        <div class="order_table_header_row">
                            <div class="single_header_column" id="single_order_item">Item</div>
                            <div class="single_header_column" id="single_order_price">Price</div>
                            <div class="single_header_column" id="single_order_qty">Qty</div>
                            <div class="single_header_column" id="single_order_discount">Discount</div>
                            <div class="single_header_column" id="single_order_total">Total</div>
                        </div>
                        <div class="order_holder">
                            <div class="single_order">
                                <div class="first_portion">
                                    <div class="single_order_column first_column">
                                        <i class="fas fa-pencil-alt"></i>
                                        <span>Nama menu yang cukup panjang</span>
                                    </div>
                                    <div class="single_order_column second_column"><span>125.000</span></div>
                                    <div class="single_order_column third_column">
                                        <i class="fal fa-minus"></i><span class="qty_item_custom">1</span><i class="fal fa-plus"></i>
                                    </div>
                                    <div class="single_order_column forth_column">
                                        <input class="discount_cart_input" value="0">
                                    </div>
                                    <div class="single_order_column fifth_column">
                                        <span>125.000</span><i class="fal fa-times removeCartItem"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="bottom_absolute">
                    <div class="bottom__info">
                        <div class="payable"><h1>Total payable <span id="total_payable">125.000</span></h1></div>
                        <div class="main_bottom">
                            <div class="button_group">
                                <button id="cancel_button"><i class="fas fa-times"></i><span>Cancel</span></button>
                                <button id="hold_sale"><i class="fas fa-hand-rock"></i><span>Hold</span></button>
                                <button id="quick-invoice" data-type="1" class="place_order_operation no-need-for-waiter">
                                    <i class="fas fa-utensils"></i><span>Quick Invoice / Faktur Langsung</span>
                                </button>
                                <button id="place-order" data-type="2" class="place_order_operation">
                                    <i class="fas fa-utensils"></i><span>Place Order / Simpan Pesanan</span>
                                </button>
                                <button id="self-order-skipped" data-type="1" class="self_order_skip place_order_operation">
                                    <span>Quick Invoice hidden in self-order</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <main class="main_right"></main>
    </div>

    <div id="generic-modal" class="modal active test-open">
        <div class="modal-content">
            <h1>Popup title <a class="alertCloseIcon">×</a></h1>
            <div class="modal-body-content test-long-content">Scrollable popup content</div>
            <div class="btn__box"><button class="cancel">Cancel</button><button>Save</button></div>
        </div>
    </div>

    <div id="custom-modal" class="cus_pos_modal active test-open">
        <header class="pos__modal__header">
            <h3 class="pos__modal__title">Self-order popup</h3>
            <a class="pos__modal__close">×</a>
        </header>
        <div class="pos__modal__body">
            <div class="default_inner_body">
                <div class="hold_sale">
                    <div class="left_item"><div class="table__overlap">Order list</div></div>
                    <div class="right_item"><div class="table__overlap">Order details</div></div>
                </div>
            </div>
        </div>
        <footer class="pos__modal__footer">
            <div class="left_box"><button>Modify order</button></div>
            <div class="right_box"><button>Pay</button><button>Cancel</button></div>
        </footer>
    </div>

    <pre id="result"></pre>
    <script>
        const rect = (element) => {
            const value = element.getBoundingClientRect();
            return {
                top: Math.round(value.top),
                right: Math.round(value.right),
                bottom: Math.round(value.bottom),
                left: Math.round(value.left),
                width: Math.round(value.width),
                height: Math.round(value.height)
            };
        };
        const quickInvoice = document.getElementById("quick-invoice");
        const placeOrder = document.getElementById("place-order");
        const firstPortion = document.querySelector(".first_portion");
        const firstColumn = firstPortion.querySelector(".first_column");
        const customModal = document.getElementById("custom-modal");
        const genericModal = document.getElementById("generic-modal");
        const customBody = customModal.querySelector(".pos__modal__body");
        const customFooter = customModal.querySelector(".pos__modal__footer");
        const result = {
            viewport: { width: innerWidth, height: innerHeight },
            actionGridColumns: getComputedStyle(document.querySelector(".button_group")).gridTemplateColumns.split(" ").length,
            quickInvoice: {
                rect: rect(quickInvoice),
                display: getComputedStyle(quickInvoice).display,
                visibility: getComputedStyle(quickInvoice).visibility,
                opacity: getComputedStyle(quickInvoice).opacity,
                clippedX: quickInvoice.scrollWidth > quickInvoice.clientWidth,
                clippedY: quickInvoice.scrollHeight > quickInvoice.clientHeight,
                whiteSpace: getComputedStyle(quickInvoice).whiteSpace
            },
            placeOrder: {
                rect: rect(placeOrder),
                display: getComputedStyle(placeOrder).display,
                visibility: getComputedStyle(placeOrder).visibility,
                opacity: getComputedStyle(placeOrder).opacity,
                clippedX: placeOrder.scrollWidth > placeOrder.clientWidth,
                clippedY: placeOrder.scrollHeight > placeOrder.clientHeight
            },
            selfOrderSkippedDisplay: getComputedStyle(document.getElementById("self-order-skipped")).display,
            cart: {
                mainMiddleDisplay: getComputedStyle(document.querySelector(".main_middle")).display,
                headerDisplay: getComputedStyle(document.querySelector(".order_table_header_row")).display,
                firstPortionDisplay: getComputedStyle(firstPortion).display,
                firstColumnRect: rect(firstColumn),
                firstPortionRect: rect(firstPortion),
                firstColumnGridStart: getComputedStyle(firstColumn).gridColumnStart,
                firstColumnGridEnd: getComputedStyle(firstColumn).gridColumnEnd
            },
            genericModal: {
                rect: rect(genericModal),
                contentOverflow: getComputedStyle(genericModal.querySelector(".modal-content")).overflow,
                bodyOverflowY: getComputedStyle(genericModal.querySelector(".modal-body-content")).overflowY
            },
            customModal: {
                rect: rect(customModal),
                bodyOverflowY: getComputedStyle(customBody).overflowY,
                footerOverflow: customFooter.scrollWidth > customFooter.clientWidth,
                footerButtonMinHeight: getComputedStyle(customFooter.querySelector("button")).minHeight
            }
        };
        document.getElementById("result").textContent = btoa(JSON.stringify(result));
    </script>
</body>
</html>`;

    fs.writeFileSync(fixturePath, html, "utf8");

    try {
        const browser = spawnSync(
            chromePath,
            [
                "--headless=new",
                "--disable-gpu",
                "--no-sandbox",
                `--user-data-dir=${profilePath}`,
                `--window-size=${width},${height}`,
                "--dump-dom",
                pathToFileURL(fixturePath).href
            ],
            {
                encoding: "utf8",
                timeout: 30000
            }
        );

        assert.equal(browser.status, 0, browser.stderr);

        const match = browser.stdout.match(
            /<pre id="result">([A-Za-z0-9+/=]+)<\/pre>/
        );
        assert.ok(match, "Browser fixture did not return responsive layout metrics");

        const layout = JSON.parse(Buffer.from(match[1], "base64").toString("utf8"));
        renderedLayouts.set(cacheKey, layout);
        return layout;
    } finally {
        fs.rmSync(tempRoot, { force: true, recursive: true });
    }
}

test(
    "Quick Invoice and Place Order stay visible without clipped labels on tablet",
    { skip: chromePath ? false : "Chrome/Chromium is not installed" },
    () => {
        const layout = renderLayout(1024, 600);

        assert.equal(layout.actionGridColumns, 2);
        assert.notEqual(layout.quickInvoice.display, "none");
        assert.equal(layout.quickInvoice.visibility, "visible");
        assert.notEqual(layout.quickInvoice.opacity, "0");
        assert.ok(layout.quickInvoice.rect.width > 0);
        assert.ok(layout.quickInvoice.rect.height >= 44);
        assert.equal(layout.quickInvoice.whiteSpace, "normal");
        assert.equal(layout.quickInvoice.clippedX, false);
        assert.equal(layout.quickInvoice.clippedY, false);
        assert.equal(layout.placeOrder.clippedX, false);
        assert.equal(layout.placeOrder.clippedY, false);
        assert.notEqual(layout.placeOrder.display, "none");
        assert.equal(layout.placeOrder.visibility, "visible");
        assert.notEqual(layout.placeOrder.opacity, "0");
        assert.ok(layout.placeOrder.rect.width > 0);
        assert.ok(layout.placeOrder.rect.height >= 44);
        assert.equal(layout.selfOrderSkippedDisplay, "none");
        assert.ok(layout.quickInvoice.rect.bottom <= layout.viewport.height);
        assert.ok(layout.placeOrder.rect.bottom <= layout.viewport.height);
    }
);

test(
    "tablet cart keeps the menu name on a full-width row at the compact breakpoint",
    { skip: chromePath ? false : "Chrome/Chromium is not installed" },
    () => {
        const layout = renderLayout(768, 600);

        assert.equal(layout.cart.headerDisplay, "none");
        assert.equal(layout.cart.firstPortionDisplay, "grid");
        assert.equal(layout.cart.firstColumnGridStart, "1");
        assert.equal(layout.cart.firstColumnGridEnd, "-1");
        assert.ok(
            layout.cart.firstColumnRect.width >=
                layout.cart.firstPortionRect.width - 28
        );
    }
);

test(
    "mobile cart uses one full-width item row instead of split float columns",
    { skip: chromePath ? false : "Chrome/Chromium is not installed" },
    () => {
        const layout = renderLayout(390, 480);

        assert.equal(layout.cart.mainMiddleDisplay, "flex");
        assert.equal(layout.cart.headerDisplay, "none");
        assert.equal(layout.cart.firstPortionDisplay, "grid");
        assert.equal(layout.cart.firstColumnGridStart, "1");
        assert.equal(layout.cart.firstColumnGridEnd, "-1");
        assert.ok(
            layout.cart.firstColumnRect.width >=
                layout.cart.firstPortionRect.width - 28
        );
    }
);

test(
    "POS and self-order popups remain inside short mobile viewports and scroll internally",
    { skip: chromePath ? false : "Chrome/Chromium is not installed" },
    () => {
        const layout = renderLayout(390, 480);
        const viewport = layout.viewport;

        for (const modal of [layout.genericModal, layout.customModal]) {
            assert.ok(modal.rect.top >= 8);
            assert.ok(modal.rect.left >= 8);
            assert.ok(modal.rect.right <= viewport.width - 8);
            assert.ok(modal.rect.bottom <= viewport.height - 8);
        }

        assert.equal(layout.genericModal.contentOverflow, "hidden");
        assert.equal(layout.genericModal.bodyOverflowY, "auto");
        assert.equal(layout.customModal.bodyOverflowY, "auto");
        assert.equal(layout.customModal.footerOverflow, false);
        assert.equal(layout.customModal.footerButtonMinHeight, "44px");
    }
);
