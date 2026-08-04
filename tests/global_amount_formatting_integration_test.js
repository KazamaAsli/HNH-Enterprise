const test = require("node:test");
const assert = require("node:assert/strict");
const fs = require("node:fs");
const path = require("node:path");

const root = path.join(__dirname, "..");
const source = (relativePath) => fs.readFileSync(path.join(root, relativePath), "utf8");

test("admin layout exposes every number-format setting and shared formatter", () => {
    const layout = source("application/views/userHome.php");
    for (const id of ["ir_precision", "decimals_separator", "thousands_separator", "hidden_currency", "currency_position"]) {
        assert.match(layout, new RegExp(`id=["']${id}["']`));
    }
    assert.match(layout, /assets\/js\/app-number-format\.js/);
    assert.doesNotMatch(layout, /assets\/POS/);
});

test("dashboard remains an ERP dashboard without legacy sales widgets", () => {
    const controller = source("application/controllers/Dashboard.php");
    const view = source("application/views/dashboard/enterprise_dashboard.php");
    assert.match(controller, /dashboard\/enterprise_dashboard/);
    assert.doesNotMatch(controller, /get_sale_report_charge|comparison_sale_report/);
    assert.doesNotMatch(view, /Sale\/POS|recent_sales|sale_by_payment/);
});

test("inventory bridges machine totals into the shared presentation formatter", () => {
    const views = [
        "application/views/inventory/inventory.php",
        "application/views/inventory/inventory_food_menu.php",
        "application/views/inventory/inventoryAlertList.php",
        "application/views/report/inventoryAlertList.php",
    ];
    for (const relativePath of views) assert.match(source(relativePath), /getAmtMachine\(\$grandTotal\)/);
    assert.match(source("frequent_changing/js/inventory.js"), /formatAppAmount\(\$\('#grandTotal'\)\.val\(\)/);
});

test("currency helpers use active company number-format settings", () => {
    const helper = source("application/helpers/my_helper.php");
    const start = helper.indexOf("function getAmtCustom($amount)");
    const end = helper.indexOf("function getAmtCustomC", start);
    const customHelper = helper.slice(start, end);
    assert.match(customHelper, /getCompanyInfo\(\)/);
    assert.doesNotMatch(customHelper, /getCompanyInfo\(1\)/);
});

test("finance and sales documents use company-aware amount formatting", () => {
    for (const relativePath of [
        "application/views/finance/dashboard.php",
        "application/views/sales_order/list.php",
        "application/views/sales_order/details.php",
        "application/views/sales_invoice/list.php",
        "application/views/sales_invoice/details.php",
    ]) {
        assert.match(source(relativePath), /formatAmountForCompany|getAmtP/);
    }
});

test("standalone admin layout has no restaurant POS asset dependency", () => {
    const layout = source("application/views/userHome.php");
    assert.doesNotMatch(layout, /assets\/POS|pos_script|Kitchen\/panel|Waiter\/panel|Sale\/POS/);
});
