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
let renderedStyles;

function renderProductCardStyles() {
    const css = [
        "../assets/POS/css/style.css",
        "../assets/POS/css/style2.css",
        "../assets/POS/css/pos-redesign.css"
    ]
        .map((relativePath) =>
            fs.readFileSync(path.resolve(__dirname, relativePath), "utf8")
        )
        .join("\n");
    const tempRoot = fs.mkdtempSync(path.join(os.tmpdir(), "pos-product-card-"));
    const fixturePath = path.join(tempRoot, "fixture.html");
    const profilePath = path.join(tempRoot, "chrome-profile");
    const html = `<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>${css}</style>
    <style>
        :root {
            --pos-base-font-size: 20px;
        }

        body.pos-redesign {
            font-size: var(--pos-base-font-size);
        }

        body.pos-redesign button,
        body.pos-redesign input,
        body.pos-redesign select,
        body.pos-redesign textarea,
        body.pos-redesign .item_name {
            font-size: var(--pos-base-font-size);
        }
    </style>
</head>
<body class="pos-redesign">
    <div id="main_part">
        <main class="main_right">
            <form class="search-category-form">
                <input id="search" aria-label="Search">
                <div class="cat-list-wrapper">
                    <button class="pos-category-trigger pos-category-trigger--toolbar bg__purple" type="button">
                        <span>Category</span>
                    </button>
                    <div class="pos-category-panel">
                        <ul class="list-of-item">
                            <li><a href="#">All Categories</a></li>
                        </ul>
                    </div>
                </div>
            </form>
            <div id="main_item_holder">
                <div class="category-list">
                    <ul class="list-of-item">
                        <li><a href="#">All Categories</a></li>
                    </ul>
                </div>
                <div id="secondary_item_holder">
                    <div class="category_items">
                        <div class="specific_category_items_holder">
                            <div id="with-image" class="single_item">
                                <img alt="Nasi Goreng" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='120'/%3E">
                                <p class="item_name">Nasi Goreng</p>
                            </div>
                            <div id="without-image" class="single_item no-product-image">
                                <p class="item_name">Menu Tanpa Gambar</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <pre id="result"></pre>
    <script>
        const withImageName = document.querySelector("#with-image .item_name");
        const withoutImageCard = document.querySelector("#without-image");
        const withoutImageName = withoutImageCard.querySelector(".item_name");
        const withImageStyle = getComputedStyle(withImageName);
        const withoutImageStyle = getComputedStyle(withoutImageName);
        const cardStyle = getComputedStyle(withoutImageCard);
        const searchForm = document.querySelector(".search-category-form");
        const itemHolder = document.getElementById("main_item_holder");
        const categoryTrigger = document.querySelector(".pos-category-trigger");
        const categoryOption = document.querySelector(".pos-category-panel .list-of-item a");
        const cardInnerWidth =
            withoutImageCard.clientWidth -
            parseFloat(cardStyle.paddingLeft) -
            parseFloat(cardStyle.paddingRight);
        const cardInnerHeight =
            withoutImageCard.clientHeight -
            parseFloat(cardStyle.paddingTop) -
            parseFloat(cardStyle.paddingBottom);
        const result = {
            menuFontSize: withImageStyle.fontSize,
            categoryTriggerFontSize: getComputedStyle(categoryTrigger).fontSize,
            categoryOptionFontSize: getComputedStyle(categoryOption).fontSize,
            firstProductRowGap: Math.round(
                document.getElementById("with-image").getBoundingClientRect().top -
                categoryTrigger.getBoundingClientRect().bottom
            ),
            catalogGap: Math.round(
                itemHolder.getBoundingClientRect().top -
                searchForm.getBoundingClientRect().bottom
            ),
            withImageTextAlign: withImageStyle.textAlign,
            withoutImageTextAlign: withoutImageStyle.textAlign,
            withoutImageDisplay: withoutImageStyle.display,
            withoutImageAlignItems: withoutImageStyle.alignItems,
            withoutImageJustifyContent: withoutImageStyle.justifyContent,
            withoutImageFlexGrow: withoutImageStyle.flexGrow,
            fillsCardWidth:
                Math.abs(withoutImageName.getBoundingClientRect().width - cardInnerWidth) <= 1,
            fillsCardHeight:
                Math.abs(withoutImageName.getBoundingClientRect().height - cardInnerHeight) <= 1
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
                "--window-size=800,600",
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
        assert.ok(match, "Browser fixture did not return computed styles");

        return JSON.parse(Buffer.from(match[1], "base64").toString("utf8"));
    } finally {
        fs.rmSync(tempRoot, { force: true, recursive: true });
    }
}

function getProductCardStyles() {
    if (!renderedStyles) {
        renderedStyles = renderProductCardStyles();
    }

    return renderedStyles;
}

test(
    "POS product names are centered and image-less names fill their card",
    { skip: chromePath ? false : "Chrome/Chromium is not installed" },
    () => {
        const styles = getProductCardStyles();

        assert.equal(styles.withImageTextAlign, "center");
        assert.equal(styles.withoutImageTextAlign, "center");
        assert.equal(styles.withoutImageDisplay, "flex");
        assert.equal(styles.withoutImageAlignItems, "center");
        assert.equal(styles.withoutImageJustifyContent, "center");
        assert.equal(styles.withoutImageFlexGrow, "1");
        assert.equal(styles.fillsCardWidth, true);
        assert.equal(styles.fillsCardHeight, true);
    }
);

test(
    "POS menu names follow the configured white-label font size",
    { skip: chromePath ? false : "Chrome/Chromium is not installed" },
    () => {
        const styles = getProductCardStyles();

        assert.equal(styles.menuFontSize, "20px");
    }
);

test(
    "POS category toolbar has no empty gap below it",
    { skip: chromePath ? false : "Chrome/Chromium is not installed" },
    () => {
        const styles = getProductCardStyles();

        assert.equal(styles.catalogGap, 0);
    }
);

test(
    "first POS product row starts directly below the Category toolbar",
    { skip: chromePath ? false : "Chrome/Chromium is not installed" },
    () => {
        const styles = getProductCardStyles();

        assert.equal(styles.firstProductRowGap, 0);
    }
);

test(
    "POS Category trigger keeps a normal control font when menu font is customized",
    { skip: chromePath ? false : "Chrome/Chromium is not installed" },
    () => {
        const styles = getProductCardStyles();

        assert.equal(styles.categoryTriggerFontSize, "14px");
    }
);

test(
    "POS Category dropdown keeps a normal option font when menu font is customized",
    { skip: chromePath ? false : "Chrome/Chromium is not installed" },
    () => {
        const styles = getProductCardStyles();

        assert.equal(styles.categoryOptionFontSize, "14px");
    }
);
