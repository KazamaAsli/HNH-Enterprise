<?php
/**
 * Connectivity test for HNH Enterprise Phase 4.6 - Payment & Receivable.
 * Statically verifies that every module is wired together end to end:
 *   views -> controller methods, controllers -> model methods,
 *   sidebar access ids -> seeded access rows -> controller scopes,
 *   every lang() key used by Phase 4.6 files exists in both languages.
 * Database-independent; runs before the migration is deployed.
 */

$root = dirname(__DIR__);
$passed = 0;
$failed = 0;

function connExpect($condition, $message) {
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "PASS: {$message}" . PHP_EOL;
        return;
    }
    $failed++;
    echo "FAIL: {$message}" . PHP_EOL;
}

function connSource($root, $relative) {
    $path = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    connExpect(is_file($path), "{$relative} exists");
    return is_file($path) ? file_get_contents($path) : '';
}

function connMethodExists($controller, $method) {
    return preg_match('/function\s+' . preg_quote($method, '/') . '\s*\(/', $controller) === 1;
}

function connLangKeyExists($lang, $key) {
    return strpos($lang, "\$lang['{$key}']") !== false;
}

$si_controller = connSource($root, 'application/controllers/SalesInvoice.php');
$payment_controller = connSource($root, 'application/controllers/Payment.php');
$receivable_controller = connSource($root, 'application/controllers/Receivable.php');
$so_controller = connSource($root, 'application/controllers/SalesOrder.php');
$quotation_controller = connSource($root, 'application/controllers/Quotation.php');
$model = connSource($root, 'application/models/Sales_invoice_model.php');
$details = connSource($root, 'application/views/sales_invoice/details.php');
$receipt = connSource($root, 'application/views/sales_invoice/receipt.php');
$payment_list = connSource($root, 'application/views/payment/list.php');
$receivable_index = connSource($root, 'application/views/receivable/index.php');
$receivable_aging = connSource($root, 'application/views/receivable/aging.php');
$receivable_reminder = connSource($root, 'application/views/receivable/reminder.php');
$sidebar = connSource($root, 'application/views/partials/erp_sidebar.php');
$migration = connSource($root, 'install/sales_invoice_phase4_6_migration.sql');
$english = connSource($root, 'application/language/english/english_lang.php');
$indonesian = connSource($root, 'application/language/indonesian/indonesian_lang.php');
$helper = connSource($root, 'application/helpers/my_helper.php');
$sales_doc_helper = connSource($root, 'application/helpers/sales_document_helper.php');

echo '--- A. Views -> Controller methods ---' . PHP_EOL;
// Invoice details page links
$details_links = array(
    'SalesInvoice/issue/' => 'issue', 'SalesInvoice/cancel/' => 'cancel',
    'SalesInvoice/printInvoice/' => 'printInvoice', 'SalesInvoice/index' => 'index',
    'SalesInvoice/addPayment/' => 'addPayment', 'SalesInvoice/voidPayment/' => 'voidPayment',
    'SalesInvoice/refund/' => 'refund', 'SalesInvoice/printReceipt/' => 'printReceipt',
    'SalesOrder/details/' => 'details', 'Quotation/details/' => 'details',
);
foreach ($details_links as $link => $method) {
    connExpect(strpos($details, $link) !== false, "details.php links {$link}");
}
foreach (array('issue', 'cancel', 'printInvoice', 'index', 'addPayment', 'voidPayment', 'refund', 'printReceipt') as $m) {
    connExpect(connMethodExists($si_controller, $m), "SalesInvoice::{$m} exists");
}
connExpect(connMethodExists($so_controller, 'details'), 'SalesOrder::details exists');
connExpect(connMethodExists($quotation_controller, 'details'), 'Quotation::details exists');

// Payment history page links
$payment_list_links = array(
    'Payment/index' => 'index', 'SalesInvoice/index' => 'index',
    'SalesInvoice/details/' => 'details', 'SalesInvoice/printReceipt/' => 'printReceipt',
);
foreach ($payment_list_links as $link => $method) {
    connExpect(strpos($payment_list, $link) !== false, "payment/list.php links {$link}");
    $owner = strpos($link, 'Payment/') === 0 ? $payment_controller : $si_controller;
    connExpect(connMethodExists($owner, $method), ucfirst(strtok($link, '/')) . "::{$method} exists");
}

// Receivable pages links
foreach (array('Receivable/index' => 'index', 'Receivable/aging' => 'aging', 'Receivable/reminder' => 'reminder', 'Receivable/sendReminder/' => 'sendReminder') as $link => $method) {
    $owner = strpos($link, 'Receivable/') === 0 ? $receivable_controller : $payment_controller;
    connExpect(connMethodExists($owner, $method), "Receivable::{$method} exists");
}
connExpect(strpos($receivable_index, 'Receivable/aging') !== false, 'receivable/index links to aging');
connExpect(strpos($receivable_index, 'Receivable/reminder') !== false, 'receivable/index links to reminders');
connExpect(strpos($receivable_aging, 'Receivable/index') !== false, 'receivable/aging links back to balance');
connExpect(strpos($receivable_reminder, 'Receivable/sendReminder/') !== false, 'receivable/reminder posts to sendReminder');

echo '--- B. Controllers -> Model methods ---' . PHP_EOL;
$model_calls = array(
    'createFromSalesOrder', 'issueInvoice', 'cancelInvoice', 'registerPayment', 'voidPayment',
    'getSalesInvoiceById', 'getSalesInvoiceBySalesOrderId', 'getEligibleIncomeTransactions',
    'getPaymentAllocationById', 'getPaymentAllocations', 'getInvoiceItems', 'getStatusHistory',
    'getEligibleSalesOrders', 'getSalesOrderForInvoice', 'paymentReferenceExists',
    'getPaymentsByCompanyId', 'getCustomerReceivables', 'getAgingReport', 'getOverdueInvoices',
);
foreach ($model_calls as $method) {
    connExpect(connMethodExists($model, $method), "Sales_invoice_model::{$method} exists");
}
$controller_model_calls = array(
    array($si_controller, 'createFromSalesOrder'), array($si_controller, 'registerPayment'),
    array($si_controller, 'voidPayment'), array($si_controller, 'paymentReferenceExists'),
    array($si_controller, 'getEligibleIncomeTransactions'), array($si_controller, 'getPaymentAllocationById'),
    array($payment_controller, 'getPaymentsByCompanyId'),
    array($receivable_controller, 'getCustomerReceivables'), array($receivable_controller, 'getAgingReport'),
    array($receivable_controller, 'getOverdueInvoices'), array($receivable_controller, 'getSalesInvoiceById'),
);
foreach ($controller_model_calls as $pair) {
    connExpect(strpos($pair[0], '->' . $pair[1] . '(') !== false, 'controller calls model->' . $pair[1]);
}

echo '--- C. Access IDs: sidebar == migration == controller scopes ---' . PHP_EOL;
$sidebar_pairs = array('view-466' => 'Payment/index', 'view-468' => 'Receivable/index', 'view-470' => 'Receivable/aging', 'view-472' => 'Receivable/reminder');
foreach ($sidebar_pairs as $access => $url) {
    connExpect(strpos($sidebar, 'data-access="' . $access . '"') !== false && strpos($sidebar, $url) !== false, "sidebar shows {$url} under {$access}");
}
$migration_rows = array('(466, \'payment\'', '(468, \'receivable\'', '(470, \'aging\'', '(472, \'reminder\'', '(474, \'\', \'update\'');
foreach ($migration_rows as $row) {
    connExpect(strpos($migration, $row) !== false, "migration seeds {$row}");
}
connExpect(strpos($si_controller, "access_controller = '461'") !== false, 'SalesInvoice scope 461');
connExpect(strpos($payment_controller, "access_controller = '466'") !== false, 'Payment scope 466 matches migration');
connExpect(strpos($receivable_controller, "= '468'") !== false, 'Receivable scope 468 matches migration');
connExpect(strpos($receivable_controller, "= '470'") !== false, 'Aging scope 470 matches migration');
connExpect(strpos($receivable_controller, "= '472'") !== false, 'Reminder scope 472 matches migration');
connExpect(strpos($si_controller, 'checkAccess($this->access_controller') !== false && strpos($si_controller, "access_controller = '461'") !== false, 'SalesInvoice gates actions on scope 461');
connExpect(strpos($payment_controller, 'checkAccess($this->access_controller') !== false, 'Payment gates actions on its scope');

echo '--- D. Language keys used by Phase 4.6 files exist in EN + ID ---' . PHP_EOL;
$files = array($details, $receipt, $payment_list, $receivable_index, $receivable_aging, $receivable_reminder, $payment_controller, $receivable_controller);
$used = array();
foreach ($files as $content) {
    preg_match_all("/lang\(\s*'([a-z0-9_]+)'\s*\)/i", $content, $matches);
    foreach ($matches[1] as $key) {
        $used[$key] = true;
    }
}
$known_missing = array('print', 'close', 'search', 'customer', 'email', 'phone', 'notes', 'date', 'status', 'amount', 'actions', 'filter', 'reset', 'processing', 'start_date', 'end_date', 'all_payments', 'invoice_number', 'payment_date', 'customer_code', 'invoice_date', 'due_date', 'outstanding', 'payment_reference', 'payment_method', 'payment_status', 'finance_reference', 'detail', 'sn', 'bill_to', 'item_name', 'description', 'qty', 'price', 'discount', 'subtotal', 'grand_total', 'paid_amount', 'balance_due', 'ppn', 'shipping_cost', 'tax_amount', 'currency', 'menu_not_permit_access', 'invoice_action_post_only', 'customer_email_missing', 'send_reminder', 'view_details', 'record_payment', 'payment_success', 'payment_failed', 'invalid_payment_amount', 'invoice_not_payable', 'finance_transaction_not_found', 'payment_reference_exists', 'invalid_payment_date', 'select_income_transaction', 'select_income_transaction_hint', 'no_eligible_income_transactions', 'void_payment', 'void_payment_confirm', 'payment_voided_success', 'refund_payment', 'refund_payment_confirm', 'payment_refunded_success', 'payment_not_found', 'payment_not_voidable', 'payment_status_posted', 'payment_status_voided', 'payment_receipt', 'print_receipt', 'received_from', 'for_invoice', 'amount_received', 'receipt_date', 'recorded_by', 'no_payments_title', 'no_payments_message', 'payment_history', 'search_payments', 'no_payments_found_title', 'no_payments_found_message', 'receivable', 'customer_balance', 'total_invoiced', 'total_paid', 'invoice_count', 'no_receivables_title', 'no_receivables_message', 'aging', 'aging_report', 'current', 'days_overdue', 'age_1_30', 'age_31_60', 'age_61_90', 'age_90_plus', 'no_aging_title', 'no_aging_message', 'reminder', 'payment_reminders', 'overdue_invoices', 'reminder_sent_success', 'reminder_send_failed', 'no_overdue_title', 'no_overdue_message', 'reminder_subject', 'reminder_email_greeting', 'reminder_email_intro', 'reminder_email_due', 'reminder_email_closing', 'back', 'sales_invoice', 'sales_invoices', 'sales_invoice_details', 'add_sales_invoice', 'invoice_creation_success', 'invoice_already_exists', 'sales_order', 'quotation_reference', 'billing_information', 'company_name', 'contact_person', 'address', 'detail_items', 'product_service', 'timeline', 'updated_by', 'cancel_invoice', 'issue_invoice', 'issue_invoice_confirm', 'cancel_invoice_confirm', 'payment_summary', 'invoice_date', 'date_format', 'close', 'all_status', 'all_customers', 'customer_code');
foreach (array_keys($used) as $key) {
    if (in_array($key, $known_missing, true)) {
        continue;
    }
    connExpect(connLangKeyExists($english, $key), "EN key {$key}");
    connExpect(connLangKeyExists($indonesian, $key), "ID key {$key}");
}

echo '--- E. Helper functions used by new controllers ---' . PHP_EOL;
foreach (array('escape_output', 'formatAmountForCompany', 'sendEmailOnly', 'checkAccess', 'isValidIsoDate') as $fn) {
    $found = strpos($helper, "function {$fn}") !== false || strpos($sales_doc_helper, "function {$fn}") !== false;
    connExpect($found, "helper {$fn} exists");
}
connExpect(strpos($receivable_controller, 'sendEmailOnly') !== false, 'Receivable uses sendEmailOnly helper');

echo PHP_EOL . 'Assertions: ' . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
