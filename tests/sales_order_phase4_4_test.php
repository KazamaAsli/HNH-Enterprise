<?php
/**
 * Static contract test for HNH Enterprise Phase 4.4.
 *
 * This test is intentionally database-independent. Runtime conversion and CRUD
 * are verified separately against the local application database.
 */

$root = dirname(__DIR__);
$passed = 0;
$failed = 0;

function expectTrue($condition, $message) {
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "PASS: {$message}" . PHP_EOL;
        return;
    }
    $failed++;
    echo "FAIL: {$message}" . PHP_EOL;
}

function source($root, $relative) {
    $path = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    expectTrue(is_file($path), "{$relative} exists");
    return is_file($path) ? file_get_contents($path) : '';
}

$controller = source($root, 'application/controllers/SalesOrder.php');
$model = source($root, 'application/models/Sales_order_model.php');
$list = source($root, 'application/views/sales_order/list.php');
$form = source($root, 'application/views/sales_order/add_edit.php');
$details = source($root, 'application/views/sales_order/details.php');
$quotationDetails = source($root, 'application/views/quotation/details.php');
$sidebar = source($root, 'application/views/partials/erp_sidebar.php');
$migration = source($root, 'install/sales_order_phase4_4_migration.sql');
$freshSchema = source($root, 'install/database.sql');
$installerSchema = source($root, 'install/includes/database.sql');
$english = source($root, 'application/language/english/english_lang.php');
$indonesian = source($root, 'application/language/indonesian/indonesian_lang.php');

foreach (array('tbl_sales_orders', 'tbl_sales_order_items', 'tbl_sales_order_status_history', 'tbl_sales_order_sequences') as $table) {
    expectTrue(strpos($migration, $table) !== false, "migration defines {$table}");
    expectTrue(strpos($freshSchema, $table) !== false, "fresh schema defines {$table}");
    expectTrue(strpos($installerSchema, $table) !== false, "installer schema defines {$table}");
}

expectTrue(strpos($migration, 'UNIQUE KEY `uq_sales_order_quotation` (`quotation_id`)') !== false, 'one Quotation can produce only one Sales Order');
expectTrue(strpos($migration, 'SO number') !== false || strpos($migration, 'Monthly, company-scoped sequence') !== false, 'migration documents monthly numbering');
expectTrue(strpos($migration, "(456, 'sales_order'") !== false && strpos($migration, "(460, '', 'delete'") !== false, 'Sales Order access matrix is seeded');

expectTrue(strpos($model, 'FOR UPDATE') !== false, 'conversion and updates lock source rows');
expectTrue(strpos($model, 'trans_begin()') !== false && strpos($model, 'trans_commit()') !== false && strpos($model, 'trans_rollback()') !== false, 'conversion is transactional');
expectTrue(strpos($model, "status !== 'Approved'") !== false, 'only Approved Quotations can convert');
expectTrue(strpos($model, "'status' => 'Converted'") !== false, 'successful conversion marks Quotation Converted');
expectTrue(strpos($model, "return 'SO-' . \$period . '-' . str_pad(\$next, 6") !== false, 'number format is SO-YYYYMM-000001');
expectTrue(strpos($model, "'customer_id' => \$quotation->customer_id") !== false, 'customer is copied from Quotation');
expectTrue(strpos($model, "'source_quotation_item_id' => \$quotation_item->id") !== false, 'item lineage is copied from Quotation');
expectTrue(strpos($model, "'grand_total' => \$quotation->grand_total") !== false, 'grand total is copied from Quotation');
expectTrue(strpos($model, 'isValidStatusTransition') !== false, 'status workflow is enforced in model');

expectTrue(strpos($controller, "redirect('Quotation/index')") !== false && strpos($controller, 'Sales Orders must be created') === false, 'standalone form redirects to Quotation workflow');
expectTrue(strpos($controller, "'search'") !== false && strpos($controller, "'customer_id'") !== false && strpos($controller, "'date_from'") !== false && strpos($controller, "'date_to'") !== false, 'controller accepts all list filters');
expectTrue(strpos($controller, "writer->save('php://output')") !== false, 'export streams XLSX without leaving generated files');
expectTrue(strpos($controller, "'internal_pic_id'") !== false && strpos($controller, 'emptyToNull') !== false, 'internal PIC is optional');

foreach (array('search', 'customer_id', 'status', 'date_from', 'date_to') as $field) {
    expectTrue(strpos($list, 'name="' . $field . '"') !== false, "list exposes {$field} filter");
}
expectTrue(strpos($list, 'id="datatable"') !== false, 'list uses project DataTable pagination');
expectTrue(strpos($list, 'SalesOrder/export') !== false, 'list exposes export');
expectTrue(strpos($list, 'SalesOrder/details') !== false && strpos($list, 'SalesOrder/addEdit') !== false && strpos($list, 'SalesOrder/delete') !== false, 'list exposes detail, edit, and delete');

expectTrue(strpos($form, 'readonly') !== false && strpos($form, 'quotation_reference') !== false, 'form preserves Customer and Quotation references');
expectTrue(strpos($form, 'source_quotation_item_id[]') !== false, 'form preserves Quotation item lineage');
expectTrue(strpos($form, 'target_completion_date') !== false && strpos($form, 'internal_pic_id') !== false && strpos($form, 'internal_notes') !== false, 'form contains Execution fields');
expectTrue(strpos($details, '$timeline') !== false && strpos($details, 'quotation_reference') !== false, 'details show timeline and Quotation reference');
expectTrue(strpos($quotationDetails, 'id="convert-to-sales-order"') !== false, 'Quotation details contain Convert to Sales Order action');
expectTrue(strpos($sidebar, 'data-access="view-456"') !== false && strpos($sidebar, 'SalesOrder/index') !== false, 'Sales sidebar contains Sales Order child');

expectTrue(strpos($list, '<style>') === false && strpos($form, '<style>') === false && strpos($details, '<style>') === false, 'Sales Order views introduce no custom CSS');
expectTrue(strpos($english, "\$lang['sales_order']") !== false && strpos($indonesian, "\$lang['sales_order']") !== false, 'English and Indonesian labels are available');

echo PHP_EOL . "Assertions: " . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
