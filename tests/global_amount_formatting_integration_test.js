const test = require("node:test");
const assert = require("node:assert/strict");
const fs = require("node:fs");
const path = require("node:path");

const root = path.join(__dirname, "..");

function source(relativePath) {
    return fs.readFileSync(path.join(root, relativePath), "utf8");
}

test("admin layout exposes every number-format setting and loads the shared formatter", () => {
    const layout = source("application/views/userHome.php");

    for (const id of [
        "ir_precision",
        "decimals_separator",
        "thousands_separator",
        "hidden_currency",
        "currency_position",
    ]) {
        assert.match(layout, new RegExp(`id=["']${id}["']`));
    }
    assert.match(layout, /assets\/js\/app-number-format\.js/);
});

test("today summary returns machine values and formats them only in the browser", () => {
    const model = source("application/models/Report_model.php");
    const summaryStart = model.indexOf("public function todaySummaryReport");
    const summaryEnd = model.indexOf("public function dailySummaryReportPaymentMethod", summaryStart);
    const summary = model.slice(summaryStart, summaryEnd);
    const browser = source("frequent_changing/js/user_home_buttom.js");

    assert.doesNotMatch(summary, /getAmtP(?:Custom)?\(/);
    assert.match(browser, /formatAppAmount\(/);
    assert.doesNotMatch(browser, /currency\s*\+\s*data\s*\./);
});

test("dashboard and self-order calculations stay raw until presentation", () => {
    const dashboardController = source("application/controllers/Dashboard.php");
    const dashboardBrowser = source("frequent_changing/js/dashboard_chart_custom.js");
    const selfOrder = source("assets/website/js/order.js");

    assert.doesNotMatch(dashboardController, /set_total_[1-4]'\]\s*=\s*getAmtP/);
    assert.match(dashboardBrowser, /formatAppAmount\(/);
    assert.doesNotMatch(dashboardBrowser, /\.toFixed\(2\)/);
    assert.doesNotMatch(dashboardBrowser, /\.spincrement\(/);
    assert.match(dashboardBrowser, /function displayCount\(value\)/);
    assert.match(dashboardBrowser, /set_total_3"\)\.html\(displayCount\(/);
    assert.match(dashboardBrowser, /set_total_4"\)\.html\(displayCount\(/);
    assert.match(dashboardBrowser, /set_today_total_3"\)\.html\(displayCount\(/);
    assert.match(dashboardBrowser, /set_today_total_4"\)\.html\(displayCount\(/);
    assert.match(selfOrder, /show_total_amount"\)\.html\(displayAmount\(total\)\)/);
    assert.doesNotMatch(selfOrder, /show_total_amount"\)\.html\(currency\s*\+/);
    assert.match(
        selfOrder,
        /let total_amount = readDisplayedAmount\(\$\("\.checkout_grand_total"\)\.eq\(1\)\)/
    );
    assert.match(
        selfOrder,
        /let checkout_delivery_fee = readDisplayedAmount\(\$\("\.checkout_delivery_fee"\)\)/
    );
    assert.match(
        selfOrder,
        /let checkout_sub_total = readDisplayedAmount\(\$\("\.checkout_sub_total"\)\)/
    );
});

test("inventory bridges machine totals into the shared presentation formatter", () => {
    const inventoryViews = [
        "application/views/inventory/inventory.php",
        "application/views/inventory/inventory_food_menu.php",
        "application/views/inventory/inventoryAlertList.php",
        "application/views/report/inventoryAlertList.php",
    ];
    const browser = source("frequent_changing/js/inventory.js");

    for (const relativePath of inventoryViews) {
        assert.match(source(relativePath), /getAmtMachine\(\$grandTotal\)/);
    }
    assert.match(browser, /formatAppAmount\(\$\('#grandTotal'\)\.val\(\)/);
});

test("currency helpers use the active company number-format settings", () => {
    const helper = source("application/helpers/my_helper.php");
    const customStart = helper.indexOf("function getAmtCustom($amount)");
    const customEnd = helper.indexOf("function getAmtCustomC", customStart);
    const customHelper = helper.slice(customStart, customEnd);

    assert.match(customHelper, /getCompanyInfo\(\)/);
    assert.doesNotMatch(customHelper, /getCompanyInfo\(1\)/);
});

test("JavaScript product payloads keep canonical machine amounts", () => {
    const payloadViews = [
        "application/views/sale/POS/main_screen.php",
        "application/views/frontend/website_layout.php",
        "application/views/frontend/menu-item.php",
        "application/views/frontend_text/website_layout.php",
        "application/views/frontend_text/menu-item.php",
    ];

    for (const relativePath of payloadViews) {
        const view = source(relativePath);
        const payloadLines = view
            .split(/\r?\n/)
            .filter((line) => /javascript_ob|menu_modifier_price|price:'/.test(line));
        assert.ok(payloadLines.length > 0, `${relativePath} has product payloads`);
        assert.doesNotMatch(
            payloadLines.join("\n"),
            /getAmtP(?:Custom)?\(/,
            `${relativePath} must not localize calculation payloads`
        );
    }
});

test("previously raw monetary table cells use the shared PHP formatter", () => {
    const refund = source("application/views/sale/refund.php");
    const denominations = source("application/views/master/denomination/denominations.php");
    const variations = source("application/views/master/foodMenu/editFoodMenu.php");

    assert.match(refund, /getAmtP\(\$sale->total_payable\)/);
    assert.match(refund, /getAmtP\(\$pi->price\)/);
    assert.match(refund, /getAmtP\(\$pi->vat\)/);
    assert.match(refund, /getAmtP\(\$pi->discount\)/);
    assert.match(denominations, /getAmtP\(\$value->amount\)/);
    assert.match(variations, /getAmtP\(\$value->sale_price\)/);
    assert.match(variations, /getAmtP\(\$value->sale_price_take_away\)/);
    assert.match(
        variations,
        /formatAmountListForCompany\(\$value->sale_price_delivery/
    );
});

test("variation price previews keep localized display separate from edit values", () => {
    const variationView = source("application/views/master/foodMenu/editFoodMenu.php");

    for (const relativePath of [
        "frequent_changing/js/add_food_menu.js",
        "frequent_changing/js/edit_food_menu.js",
    ]) {
        const script = source(relativePath);
        assert.match(script, /data-raw-amount/);
        assert.match(script, /data-raw-amount-list/);
        assert.match(script, /formatAppAmount\(/);
        assert.match(script, /formatAppAmountList\(/);
        assert.match(script, /formatAppMachineAmount\(/);
        assert.doesNotMatch(script, /let sale_price = .*find\("td:eq\(4\)"\)\.text\(\)/);
        assert.match(
            script,
            /let sale_price_delivery = readVariationAmountList\(.*td:eq\(6\)/
        );
        assert.match(script, /variationAmountListCell\(m_sale_price_delivery\)/);
    }

    assert.match(variationView, /data-raw-amount="<\?php echo escape_output\(getAmtMachine\(\$value->sale_price\)\)/);
    assert.match(variationView, /data-raw-amount-list="<\?php echo escape_output\(\$value->sale_price_delivery\)/);
    assert.match(variationView, /formatAmountListForCompany\(\$value->sale_price_delivery/);
});

test("refund and register scripts localize visible totals without parsing display text as raw", () => {
    const refund = source("frequent_changing/js/refund.js");
    const register = source("frequent_changing/js/opening_register.js");
    const registerView = source("application/views/register/openRegister.php");

    assert.match(refund, /parseAppAmount\(/);
    assert.match(refund, /formatAppAmount\(/);
    assert.doesNotMatch(refund, /Number\(\$\("#row_(?:price|discount|vat)_/);
    assert.match(register, /formatAppAmount\(total_amount\)/);
    assert.match(registerView, /total_opening_balance[^>]*>[\s\S]*getAmtP\(0\)/);
});

test("detail and printable report amounts use the shared PHP formatter", () => {
    const modifier = source("application/views/master/modifier/modifierDetails.php");
    const menuSales = source("application/views/report/foodMenuSaleDetailsByCategories.php");
    const daily = source("application/views/report/printDailySummaryReport.php");
    const vat = source("application/views/report/vatReport.php");

    assert.match(modifier, /getAmtP\(\$food_menu_details->price\)/);
    assert.match(modifier, /getAmtP\(\$fmi->cost\)/);
    assert.match(modifier, /getAmtP\(\$fmi->total\)/);
    assert.match(modifier, /getAmtP\(\$food_menu_details->total_cost\)/);
    assert.match(menuSales, /getAmtP\(\$value->sale_price\)/);
    assert.match(daily, /getAmtP\(\$sum_of_eamount\)/);
    assert.match(daily, /getAmtP\(\$sum_of_samount\)/);
    assert.match(daily, /getAmtP\(\$sum_of_camount\)/);
    assert.match(daily, /getAmtP\(\$sum_of_wamount\)/);
    assert.match(vat, /getAmtP\(\$value1->tax_field_amount\)/);
    assert.doesNotMatch(daily, /getAmtCustom\(/);
    assert.doesNotMatch(vat, /getAmtCustom\(/);
});

test("primary standalone sales layouts share the same formatter settings", () => {
    const layouts = [
        [
            "application/views/sale/POS/main_screen.php",
            "application/views/sale/POS/hidden_input_html.php",
        ],
        ["application/views/frontend/website_layout.php"],
        ["application/views/frontend_text/website_layout.php"],
        ["application/views/authentication/customer_panel.php"],
    ];

    for (const relativePaths of layouts) {
        const layout = relativePaths.map(source).join("\n");
        assert.match(layout, /decimals_separator/);
        assert.match(layout, /thousands_separator/);
        assert.match(layout, /app-number-format\.js/);
    }
});

test("POS localizes legacy amount nodes while preserving raw calculation reads", () => {
    const layout = source("application/views/sale/POS/main_screen.php");
    const adapter = source("assets/POS/js/pos-number-format.js");
    const adapterIndex = layout.indexOf("assets/POS/js/pos-number-format.js");
    const legacyIndex = layout.indexOf("frequent_changing/js/pos_script_v7.3.js");

    assert.ok(adapterIndex > -1 && adapterIndex < legacyIndex);
    assert.match(adapter, /data-app-raw-amount/);
    assert.match(adapter, /formatAppAmount/);
    assert.match(adapter, /originalHtml/);
    assert.match(adapter, /item_price_table_/);
    assert.match(adapter, /#finalize_total_payable/);
    assert.match(adapter, /#split_left_total_payable/);
    assert.match(adapter, /trim\(\) === ""/);
    assert.match(
        layout,
        /data-amount="<\?=escape_output\(\$value->amount\)\?>"[^>]*>[\s\S]*?getAmtP\(\$value->amount\)/
    );
});
