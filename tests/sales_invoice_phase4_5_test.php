<?php
/**
 * Static contract test for HNH Enterprise Phase 4.5 - Sales Invoice.
 * Database-independent so it can run before the migration is deployed.
 */

$root = dirname(__DIR__);
$passed = 0;
$failed = 0;

function invoiceExpect($condition, $message) {
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "PASS: {$message}" . PHP_EOL;
        return;
    }
    $failed++;
    echo "FAIL: {$message}" . PHP_EOL;
}

function invoiceSource($root, $relative) {
    $path = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    invoiceExpect(is_file($path), "{$relative} exists");
    return is_file($path) ? file_get_contents($path) : '';
}

$controller = invoiceSource($root, 'application/controllers/SalesInvoice.php');
$model = invoiceSource($root, 'application/models/Sales_invoice_model.php');
$list = invoiceSource($root, 'application/views/sales_invoice/list.php');
$add = invoiceSource($root, 'application/views/sales_invoice/add.php');
$details = invoiceSource($root, 'application/views/sales_invoice/details.php');
$print = invoiceSource($root, 'application/views/sales_invoice/print.php');
$sidebar = invoiceSource($root, 'application/views/partials/erp_sidebar.php');
$migration = invoiceSource($root, 'install/sales_invoice_phase4_5_migration.sql');
$freshSchema = invoiceSource($root, 'install/database.sql');
$installerSchema = invoiceSource($root, 'install/includes/database.sql');
$english = invoiceSource($root, 'application/language/english/english_lang.php');
$indonesian = invoiceSource($root, 'application/language/indonesian/indonesian_lang.php');

$tables = array(
    'tbl_sales_invoice_sequences',
    'tbl_sales_invoices',
    'tbl_sales_invoice_items',
    'tbl_sales_invoice_status_history',
    'tbl_sales_invoice_payment_allocations',
);
foreach ($tables as $table) {
    invoiceExpect(strpos($migration, $table) !== false, "migration defines {$table}");
    invoiceExpect(strpos($freshSchema, $table) !== false, "fresh schema defines {$table}");
    invoiceExpect(strpos($installerSchema, $table) !== false, "installer schema defines {$table}");
}

invoiceExpect(strpos($migration, 'UNIQUE KEY `uq_sales_invoice_order` (`sales_order_id`)') !== false, 'database prevents duplicate invoice per Sales Order');
invoiceExpect(strpos($migration, 'uq_company_sales_invoice_no') !== false, 'invoice number is unique per company');
invoiceExpect(strpos($migration, 'fk_sales_invoices_order') !== false && strpos($migration, 'fk_sales_invoices_customer') !== false, 'invoice links Sales Order and Customer');
invoiceExpect(strpos($migration, 'fk_invoice_payments_finance') !== false, 'payment allocation links to Finance transaction');
invoiceExpect(strpos($migration, "(461, 'sales_invoice'") !== false && strpos($migration, "(465, '', 'cancel'") !== false, 'Sales Invoice permission matrix is seeded');

invoiceExpect(strpos($model, "array('Confirmed', 'In Progress', 'Completed')") !== false, 'only committed Sales Orders (Confirmed/In Progress/Completed) are eligible');
invoiceExpect(strpos($model, 'FOR UPDATE') !== false, 'source/order/payment rows use locks');
invoiceExpect(strpos($model, 'trans_begin()') !== false && strpos($model, 'trans_commit()') !== false && strpos($model, 'trans_rollback()') !== false, 'creation and status changes are transactional');
invoiceExpect(strpos($model, "return 'INV-' . \$period . '-' . str_pad(\$next, 6") !== false, 'number format is INV-YYYYMM-000001');
invoiceExpect(strpos($model, "'source_sales_order_item_id' => \$item->id") !== false, 'invoice preserves Sales Order item lineage');
invoiceExpect(strpos($model, "'billing_name' => \$sales_order->customer_name") !== false && strpos($model, "'customer_id' => \$sales_order->customer_id") !== false, 'Customer link and billing snapshot are stored');
invoiceExpect(strpos($model, '$subtotal - $discount + $tax_amount + $shipping_cost') !== false, 'grand total includes subtotal, discount, tax, and shipping');
foreach (array('STATUS_DRAFT', 'STATUS_UNPAID', 'STATUS_PARTIALLY_PAID', 'STATUS_PAID', 'STATUS_CANCELLED') as $status) {
    invoiceExpect(strpos($model, $status) !== false, "model defines {$status}");
}
invoiceExpect(strpos($model, 'function registerPayment') !== false && strpos($model, "type = 'income'") !== false, 'Phase 4.6 payment entry point validates Finance income');
invoiceExpect(strpos($model, "self::STATUS_PAID : self::STATUS_PARTIALLY_PAID") !== false, 'payment automatically updates paid/partial status');
invoiceExpect(strpos($model, "'balance_due' => 0") !== false, 'cancelled invoices leave no active receivable balance');

invoiceExpect(strpos($controller, "private \$access_controller = '461'") !== false, 'controller uses Sales Invoice permission scope');
invoiceExpect(strpos($controller, "strtolower(\$this->input->method()) !== 'post'") !== false, 'issue and cancel actions require POST');
invoiceExpect(strpos($controller, 'validateDates') !== false && strpos($controller, 'isValidIsoDate') !== false, 'invoice and due dates are validated');
invoiceExpect(strpos($controller, 'getSalesInvoiceBySalesOrderId') !== false, 'duplicate invoice redirects to the existing record');

foreach (array('search', 'customer_id', 'status', 'date_from', 'date_to') as $field) {
    invoiceExpect(strpos($list, 'name="' . $field . '"') !== false, "list exposes {$field} filter");
}
invoiceExpect(strpos($list, 'id="datatable"') !== false, 'invoice list uses project DataTable pagination');
invoiceExpect(strpos($add, 'name="sales_order_id"') !== false && strpos($add, 'name="shipping_cost"') !== false, 'add page selects Sales Order and accepts shipping');
invoiceExpect(strpos($details, 'SalesOrder/details') !== false && strpos($details, 'Quotation/details') !== false, 'details link source Sales Order and Quotation');
invoiceExpect(strpos($details, 'payment_summary') !== false && strpos($details, '$payments') !== false, 'details expose Finance/payment readiness');
invoiceExpect(strpos($print, 'window.print()') !== false && strpos($print, 'balance_due') !== false, 'print page is printable and includes outstanding balance');
invoiceExpect(strpos($sidebar, 'data-access="view-461"') !== false && strpos($sidebar, 'SalesInvoice/index') !== false, 'Sales menu contains Sales Invoice');
invoiceExpect(strpos($list, '<style>') === false && strpos($add, '<style>') === false && strpos($details, '<style>') === false, 'application views add no custom page CSS');

foreach (array('sales_invoice', 'invoice_unpaid', 'invoice_partially_paid', 'invoice_paid', 'invoice_cancelled') as $label) {
    invoiceExpect(strpos($english, "\$lang['{$label}']") !== false, "English label {$label} exists");
    invoiceExpect(strpos($indonesian, "\$lang['{$label}']") !== false, "Indonesian label {$label} exists");
}
invoiceExpect(strpos($indonesian, "\$lang['invoice_paid']='Lunas'") !== false, 'Indonesian Paid status is Lunas');

echo PHP_EOL . 'Assertions: ' . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
