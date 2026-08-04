<?php
/**
 * Static contract test for HNH Enterprise Phase 4.6 - Payment & Receivable.
 * Database-independent so it can run before the migration is deployed.
 */

$root = dirname(__DIR__);
$passed = 0;
$failed = 0;

function paymentExpect($condition, $message) {
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "PASS: {$message}" . PHP_EOL;
        return;
    }
    $failed++;
    echo "FAIL: {$message}" . PHP_EOL;
}

function paymentSource($root, $relative) {
    $path = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    paymentExpect(is_file($path), "{$relative} exists");
    return is_file($path) ? file_get_contents($path) : '';
}

$controller = paymentSource($root, 'application/controllers/SalesInvoice.php');
$paymentController = paymentSource($root, 'application/controllers/Payment.php');
$receivableController = paymentSource($root, 'application/controllers/Receivable.php');
$model = paymentSource($root, 'application/models/Sales_invoice_model.php');
$details = paymentSource($root, 'application/views/sales_invoice/details.php');
$receipt = paymentSource($root, 'application/views/sales_invoice/receipt.php');
$paymentList = paymentSource($root, 'application/views/payment/list.php');
$receivableIndex = paymentSource($root, 'application/views/receivable/index.php');
$receivableAging = paymentSource($root, 'application/views/receivable/aging.php');
$receivableReminder = paymentSource($root, 'application/views/receivable/reminder.php');
$sidebar = paymentSource($root, 'application/views/partials/erp_sidebar.php');
$migration = paymentSource($root, 'install/sales_invoice_phase4_6_migration.sql');
$freshSchema = paymentSource($root, 'install/database.sql');
$installerSchema = paymentSource($root, 'install/includes/database.sql');
$english = paymentSource($root, 'application/language/english/english_lang.php');
$indonesian = paymentSource($root, 'application/language/indonesian/indonesian_lang.php');

// ---------- Migration & schema ----------
paymentExpect(strpos($migration, "(17, 'payment'") !== false, 'migration seeds Payment main module');
paymentExpect(strpos($migration, "(466, 'payment'") !== false && strpos($migration, "(472, 'reminder'") !== false && strpos($migration, "(474, '', 'update'") !== false, 'migration seeds payment/reminder access rows incl. update');
paymentExpect(strpos($migration, 'INSERT IGNORE') !== false, 'migration is idempotent');
paymentExpect(strpos($freshSchema, "VALUES (17, 'payment')") !== false, 'fresh schema seeds Payment main module');
paymentExpect(strpos($installerSchema, "VALUES (17, 'payment')") !== false, 'installer schema seeds Payment main module');
paymentExpect(strpos($freshSchema, "(466, 'payment'") !== false && strpos($freshSchema, "(473, '', 'view'") !== false, 'fresh schema seeds 466-473 access rows');
paymentExpect(strpos($installerSchema, "(466, 'payment'") !== false && strpos($installerSchema, "(473, '', 'view'") !== false, 'installer schema seeds 466-473 access rows');

// ---------- Model (payment entry + receivable) ----------
paymentExpect(strpos($model, 'function registerPayment') !== false, 'model keeps registerPayment entry point');
paymentExpect(strpos($model, 'function voidPayment') !== false, 'model adds voidPayment');
paymentExpect(strpos($model, 'payment_not_voidable') !== false, 'voidPayment guards non-posted allocations');
paymentExpect(strpos($model, "'status' => 'Voided'") !== false, 'voidPayment marks allocation Voided');
paymentExpect(strpos($model, 'function paymentReferenceExists') !== false, 'model detects duplicate payment references');
paymentExpect(strpos($model, 'function getEligibleIncomeTransactions') !== false && strpos($model, "type', 'income'") !== false, 'model offers unlinked Finance income only');
paymentExpect(strpos($model, 'function getPaymentAllocationById') !== false, 'model reads a single allocation for receipts');
paymentExpect(strpos($model, 'function getPaymentsByCompanyId') !== false, 'model lists payment history across invoices');
paymentExpect(strpos($model, 'function getCustomerReceivables') !== false && strpos($model, 'balance_due >') !== false, 'model aggregates customer balance');
paymentExpect(strpos($model, 'function getAgingReport') !== false, 'model provides aging source data');
paymentExpect(strpos($model, 'function getOverdueInvoices') !== false && strpos($model, 'due_date <') !== false, 'model lists overdue invoices for reminders');

// ---------- SalesInvoice controller actions ----------
foreach (array('addPayment', 'voidPayment', 'refund', 'printReceipt') as $action) {
    paymentExpect(strpos($controller, "public function {$action}") !== false, "SalesInvoice exposes {$action}");
}
paymentExpect(strpos($controller, "'addPayment' => 'update'") !== false && strpos($controller, "'printReceipt' => 'view'") !== false, 'payment actions are permission-mapped');
paymentExpect(substr_count($controller, "strtolower(\$this->input->method()) !== 'post'") >= 3, 'payment and void/refund actions are POST-only');
paymentExpect(strpos($controller, 'paymentReferenceExists') !== false, 'controller guards duplicate payment reference');
paymentExpect(strpos($controller, 'paymentErrorMessage') !== false && strpos($controller, 'invoice_not_payable') !== false, 'payment errors are mapped to translated messages');
paymentExpect(strpos($controller, "getPaymentAllocationById") !== false && strpos($controller, "sales_invoice/receipt") !== false, 'printReceipt loads the receipt view');

// ---------- New controllers ----------
paymentExpect(strpos($paymentController, "class Payment") !== false && strpos($paymentController, "access_controller = '466'") !== false, 'Payment controller uses 466 scope');
paymentExpect(strpos($paymentController, "payment/list") !== false, 'Payment controller renders payment/list');
paymentExpect(strpos($receivableController, "class Receivable") !== false, 'Receivable controller exists');
paymentExpect(strpos($receivableController, "'468'") !== false && strpos($receivableController, "'470'") !== false && strpos($receivableController, "'472'") !== false, 'Receivable controller uses 468/470/472 scopes');
paymentExpect(strpos($receivableController, 'function sendReminder') !== false && strpos($receivableController, 'sendEmailOnly') !== false, 'reminder sends email via existing helper');
paymentExpect(strpos($receivableController, 'reminder_subject') !== false && strpos($receivableController, 'reminder_email_closing') !== false, 'reminder body uses translation keys only');

// ---------- Views ----------
paymentExpect(strpos($details, 'recordPaymentModal') !== false, 'details exposes Record Payment modal');
paymentExpect(strpos($details, 'SalesInvoice/addPayment/') !== false, 'modal posts to addPayment');
paymentExpect(strpos($details, 'SalesInvoice/voidPayment/') !== false && strpos($details, 'SalesInvoice/refund/') !== false, 'details exposes void and refund actions');
paymentExpect(strpos($details, 'SalesInvoice/printReceipt/') !== false, 'details links to payment receipt');
paymentExpect(strpos($details, '$eligible_income') !== false && strpos($details, 'finance_transaction_id') !== false, 'modal lets the user link a Finance income transaction');
paymentExpect(strpos($details, 'no_payments_message') !== false, 'empty state now points to recording payments');
paymentExpect(strpos($receipt, 'payment_receipt') !== false && strpos($receipt, 'window.print()') !== false, 'receipt view is printable');
paymentExpect(strpos($paymentList, 'payment_reference') !== false && strpos($paymentList, 'printReceipt') !== false, 'payment history lists references with receipt links');
paymentExpect(strpos($receivableIndex, 'customer_balance') !== false, 'receivable view shows customer balance');
paymentExpect(strpos($receivableAging, 'age_90_plus') !== false, 'aging view has 90+ bucket');
paymentExpect(strpos($receivableReminder, 'sendReminder') !== false, 'reminder view posts to sendReminder');
foreach (array('payment/list.php', 'receivable/index.php', 'receivable/aging.php', 'receivable/reminder.php') as $view) {
    $content = paymentSource($root, 'application/views/' . $view);
    paymentExpect(strpos($content, '<style>') === false, "{$view} adds no inline page CSS");
}

// ---------- Sidebar ----------
paymentExpect(strpos($sidebar, 'data-access="view-466"') !== false && strpos($sidebar, 'Payment/index') !== false, 'sidebar contains Payment menu');
paymentExpect(strpos($sidebar, 'data-access="view-468"') !== false && strpos($sidebar, 'Receivable/index') !== false, 'sidebar contains Receivable menu');
paymentExpect(strpos($sidebar, 'data-access="view-470"') !== false && strpos($sidebar, 'Receivable/aging') !== false, 'sidebar contains Aging menu');
paymentExpect(strpos($sidebar, 'data-access="view-472"') !== false && strpos($sidebar, 'Receivable/reminder') !== false, 'sidebar contains Reminder menu');

// ---------- Language keys (English + Indonesian, no hardcoded text) ----------
$labels = array('payment', 'payment_history', 'record_payment', 'payment_success', 'invalid_payment_amount', 'invoice_not_payable', 'finance_transaction_not_found', 'payment_reference_exists', 'void_payment', 'payment_voided_success', 'refund_payment', 'payment_refunded_success', 'payment_status_posted', 'payment_status_voided', 'payment_receipt', 'print_receipt', 'recorded_by', 'receivable', 'customer_balance', 'outstanding', 'aging_report', 'days_overdue', 'age_90_plus', 'payment_reminders', 'send_reminder', 'reminder_sent_success', 'reminder_subject');
foreach ($labels as $label) {
    paymentExpect(strpos($english, "\$lang['{$label}']") !== false, "English label {$label} exists");
    paymentExpect(strpos($indonesian, "\$lang['{$label}']") !== false, "Indonesian label {$label} exists");
}

echo PHP_EOL . 'Assertions: ' . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
