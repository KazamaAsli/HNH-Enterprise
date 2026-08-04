<?php
/** Static regression checks for the Sales Order and Sales Invoice refinement. */
$root = dirname(__DIR__);
$passed = 0;
$failed = 0;

function refinementSource($root, $relative) {
    $path = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    if (!is_file($path)) {
        throw new RuntimeException("Missing file: {$relative}");
    }
    return file_get_contents($path);
}

function refinementExpect($condition, $message) {
    global $passed, $failed;
    $condition ? $passed++ : $failed++;
    echo ($condition ? 'PASS: ' : 'FAIL: ') . $message . PHP_EOL;
}

$orderList = refinementSource($root, 'application/views/sales_order/list.php');
$orderForm = refinementSource($root, 'application/views/sales_order/add_edit.php');
$orderDetails = refinementSource($root, 'application/views/sales_order/details.php');
$invoiceList = refinementSource($root, 'application/views/sales_invoice/list.php');
$invoiceForm = refinementSource($root, 'application/views/sales_invoice/add.php');
$invoiceDetails = refinementSource($root, 'application/views/sales_invoice/details.php');
$invoiceModel = refinementSource($root, 'application/models/Sales_invoice_model.php');
$invoiceController = refinementSource($root, 'application/controllers/SalesInvoice.php');
$orderController = refinementSource($root, 'application/controllers/SalesOrder.php');
$uiScript = refinementSource($root, 'assets/js/sales-document-ui.js');
$statusHelper = refinementSource($root, 'application/helpers/sales_document_helper.php');

foreach (array($orderList, $orderDetails, $invoiceList, $invoiceDetails) as $view) {
    refinementExpect(strpos($view, 'sales_document/alerts') !== false, 'list/detail view uses shared alert rendering');
}
refinementExpect(strpos($orderList, "formatAmountForCompany(\$sales_order->grand_total, \$company)") !== false, 'Sales Order list reuses one company settings lookup');
refinementExpect(substr_count($orderList, 'getCompanyInfo()') === 1, 'Sales Order list has no per-row company query');
refinementExpect(strpos($orderList, 'no_sales_orders_title') !== false && strpos($invoiceList, 'no_sales_invoices_title') !== false, 'document lists expose empty states');
refinementExpect(strpos($orderDetails, 'no_timeline_title') !== false && strpos($invoiceDetails, 'no_timeline_title') !== false, 'detail timelines expose empty states');
refinementExpect(strpos($orderForm, 'data-invalid-discount') !== false, 'Sales Order form explains excessive line discounts');
refinementExpect(strpos($orderForm, '(placeholder)') === false, 'Sales Order form contains no placeholder copy');
refinementExpect(strpos($orderForm, 'formatAppAmount') !== false && strpos($invoiceForm, 'formatAppAmount') !== false, 'live totals use shared number formatting');
refinementExpect(strpos($orderForm . $invoiceForm . $invoiceDetails, 'data-sales-document-form') !== false, 'document forms opt into loading and duplicate-submit protection');
refinementExpect(strpos($uiScript, "dataset.submitting === 'true'") !== false && strpos($uiScript, "aria-busy") !== false, 'loading helper prevents duplicate submissions accessibly');
refinementExpect(strpos($statusHelper, 'salesDocumentStatusMeta') !== false, 'status presentation is centralized');
refinementExpect(substr_count($invoiceModel, 'function getSalesOrderItems') === 0, 'Invoice model no longer duplicates Sales Order item query');
refinementExpect(strpos($invoiceController, '$this->Sales_order_model->getSalesOrderItems') !== false, 'Invoice controller reuses Sales Order item query');
refinementExpect(strpos($invoiceModel, "join('tbl_users u1'") === false && strpos($invoiceModel, "join('tbl_users u2'") === false, 'Invoice detail query omits unused user joins');
refinementExpect(strpos($orderController, 'isValidIsoDate') !== false && strpos($invoiceController, 'isValidIsoDate') !== false, 'both documents share strict date validation');

echo PHP_EOL . 'Assertions: ' . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
