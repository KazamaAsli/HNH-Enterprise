<?php
/**
 * Static contract test for HNH Enterprise Phase 4.9 (Accounting Foundation).
 *
 * This test is intentionally database-independent. Runtime behavior is
 * verified separately against the local application database.
 */

$root = dirname(__DIR__);
$passed = 0;
$failed = 0;

function expectTrue($condition, $message) {
    global $passed, $failed;
    if ($condition) {
        $passed++;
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

$migration = source($root, 'install/accounting_phase4_9_migration.sql');
$freshSchema = source($root, 'install/database.sql');
$installerSchema = source($root, 'install/includes/database.sql');
$model = source($root, 'application/models/Accounting_model.php');
$accountingController = source($root, 'application/controllers/Accounting.php');
$coaController = source($root, 'application/controllers/Chart_of_accounts.php');
$journalController = source($root, 'application/controllers/Journal.php');
$glController = source($root, 'application/controllers/General_ledger.php');
$tbController = source($root, 'application/controllers/Trial_balance.php');
$plController = source($root, 'application/controllers/Profit_loss.php');
$bsController = source($root, 'application/controllers/Balance_sheet.php');
$cfController = source($root, 'application/controllers/Cash_flow.php');
$closingController = source($root, 'application/controllers/Closing.php');
$sidebar = source($root, 'application/views/partials/erp_sidebar.php');
$english = source($root, 'application/language/english/english_lang.php');
$indonesian = source($root, 'application/language/indonesian/indonesian_lang.php');

// ---- Migration: all five tables in all three schema locations ----
foreach (array(
    'tbl_chart_of_accounts',
    'tbl_journals',
    'tbl_journal_lines',
    'tbl_accounting_closings',
    'tbl_accounting_sequences',
) as $table) {
    expectTrue(strpos($migration, $table) !== false, "migration defines {$table}");
    expectTrue(strpos($freshSchema, $table) !== false, "fresh schema defines {$table}");
    expectTrue(strpos($installerSchema, $table) !== false, "installer schema defines {$table}");
}

// ---- Migration: finance category account mapping + access matrix + module ----
expectTrue(strpos($migration, 'account_id') !== false, 'migration maps finance categories to accounts');
expectTrue(strpos($migration, "(527, 'accounting'") !== false, 'migration seeds accounting access 527');
expectTrue(strpos($migration, "(552, 'cash_flow'") !== false, 'migration seeds cash_flow access 552');
expectTrue(strpos($migration, "(553, '', 'view'") !== false, 'migration seeds access 553');
expectTrue(strpos($migration, "VALUES (21, 'accounting'") !== false || strpos($migration, "INSERT INTO `tbl_main_modules` (`id`, `name`) VALUES (21, 'accounting')") !== false, 'migration registers main module 21');
expectTrue(strpos($freshSchema, "VALUES (21, 'accounting'") !== false || strpos($freshSchema, "INSERT IGNORE INTO `tbl_main_modules` (`id`, `name`) VALUES (21, 'accounting')") !== false, 'fresh schema registers main module 21');
expectTrue(strpos($installerSchema, "VALUES (21, 'accounting'") !== false || strpos($installerSchema, "INSERT IGNORE INTO `tbl_main_modules` (`id`, `name`) VALUES (21, 'accounting')") !== false, 'installer schema registers main module 21');
expectTrue(strpos($freshSchema, "(527, 'accounting'") !== false, 'fresh schema seeds access 527');
expectTrue(strpos($installerSchema, "(527, 'accounting'") !== false, 'installer schema seeds access 527');
expectTrue(strpos($freshSchema, "INSERT INTO `tbl_chart_of_accounts`") !== false, 'fresh schema seeds default COA');
expectTrue(strpos($installerSchema, "INSERT INTO `tbl_chart_of_accounts`") !== false, 'installer schema seeds default COA');

// ---- Model: COA + journal engine + reports + closing ----
expectTrue(strpos($model, 'function ensureDefaultAccounts') !== false, 'model seeds default accounts');
expectTrue(strpos($model, 'function getChartOfAccounts') !== false && strpos($model, 'function insertAccount') !== false && strpos($model, 'function deleteAccount') !== false, 'model manages Chart of Accounts');
expectTrue(strpos($model, 'function reserveJournalNumber') !== false && strpos($model, 'FOR UPDATE') !== false, 'journal number reservation is atomic');
expectTrue(strpos($model, 'function postJournal') !== false && strpos($model, 'trans_begin()') !== false && strpos($model, 'trans_commit()') !== false && strpos($model, 'trans_rollback()') !== false, 'journal posting is transactional');
expectTrue(strpos($model, 'function validateJournalLines') !== false && strpos($model, 'unbalanced') !== false, 'journal balance rule is enforced');
expectTrue(strpos($model, 'function getJournalLines') !== false && strpos($model, 'function getJournalsByCompanyId') !== false, 'model reads journals');
expectTrue(strpos($model, 'function getGeneralLedger') !== false, 'model exposes General Ledger');
expectTrue(strpos($model, 'function getTrialBalance') !== false, 'model exposes Trial Balance');
expectTrue(strpos($model, 'function getProfitLoss') !== false, 'model exposes Profit & Loss');
expectTrue(strpos($model, 'function getBalanceSheet') !== false, 'model exposes Balance Sheet');
expectTrue(strpos($model, 'function getCashFlow') !== false, 'model exposes Cash Flow');
expectTrue(strpos($model, 'function closePeriod') !== false && strpos($model, 'function reopenPeriod') !== false, 'model exposes period closing');
expectTrue(strpos($model, 'function syncFinanceJournal') !== false, 'model syncs finance journals');
expectTrue(strpos($model, 'function syncInvoiceJournal') !== false, 'model syncs invoice journals');
expectTrue(strpos($model, 'function syncPaymentJournal') !== false, 'model syncs payment journals');
expectTrue(strpos($model, 'function isAccountingReady') !== false, 'model guards on migration readiness');

// ---- Controllers: access IDs, permissions, whitelists ----
expectTrue(strpos($accountingController, "private \$access_controller = '527';") !== false, 'Accounting controller gates on access 527');
expectTrue(strpos($coaController, "private \$access_controller = '532';") !== false, 'Chart_of_accounts controller gates on access 532');
expectTrue(strpos($journalController, "private \$access_controller = '537';") !== false, 'Journal controller gates on access 537');
expectTrue(strpos($glController, "private \$access_controller = '542';") !== false, 'General_ledger controller gates on access 542');
expectTrue(strpos($tbController, "private \$access_controller = '544';") !== false, 'Trial_balance controller gates on access 544');
expectTrue(strpos($closingController, "private \$access_controller = '546';") !== false, 'Closing controller gates on access 546');
expectTrue(strpos($plController, "private \$access_controller = '548';") !== false, 'Profit_loss controller gates on access 548');
expectTrue(strpos($bsController, "private \$access_controller = '550';") !== false, 'Balance_sheet controller gates on access 550');
expectTrue(strpos($cfController, "private \$access_controller = '552';") !== false, 'Cash_flow controller gates on access 552');
expectTrue(strpos($coaController, 'in_list[Asset,Liability,Equity,Revenue,Expense]') !== false, 'account type is whitelisted in controller');
expectTrue(strpos($journalController, 'validateJournalLines') !== false, 'journal controller validates balance before posting');
expectTrue(strpos($closingController, 'closing_post_only') !== false, 'closing actions are POST-only');
expectTrue(strpos($closingController, 'closePeriod') !== false && strpos($closingController, 'reopenPeriod') !== false, 'closing controller exposes both actions');

// ---- Auto-posting hooks from Finance / Invoice / Payment ----
$financeIncome = source($root, 'application/controllers/Finance_income.php');
$financeExpense = source($root, 'application/controllers/Finance_expense.php');
$salesInvoice = source($root, 'application/controllers/SalesInvoice.php');
$invoiceModel = source($root, 'application/models/Sales_invoice_model.php');
expectTrue(strpos($financeIncome, 'load->model(\'Accounting_model\')') !== false && strpos($financeIncome, 'syncJournalForTransaction') !== false, 'Finance income hooks accounting sync');
expectTrue(strpos($financeExpense, 'load->model(\'Accounting_model\')') !== false && strpos($financeExpense, 'syncJournalForTransaction') !== false, 'Finance expense hooks accounting sync');
expectTrue(strpos($salesInvoice, 'syncInvoiceJournalById') !== false, 'invoice issue posts the journal');
expectTrue(strpos($salesInvoice, 'syncPaymentJournalById') !== false, 'payment posting posts the journal');
expectTrue(strpos($salesInvoice, 'removeJournalBySource') !== false, 'invoice cancel / payment void removes journals');
expectTrue(strpos($invoiceModel, 'payment_allocation_id') !== false, 'payment registration returns allocation id for journaling');

// ---- Views ----
$coaList = source($root, 'application/views/chart_of_accounts/list.php');
$coaForm = source($root, 'application/views/chart_of_accounts/add_edit.php');
$journalList = source($root, 'application/views/journal/list.php');
$journalForm = source($root, 'application/views/journal/add_edit.php');
$journalDetails = source($root, 'application/views/journal/details.php');
$glList = source($root, 'application/views/general_ledger/list.php');
$tbList = source($root, 'application/views/trial_balance/list.php');
$plList = source($root, 'application/views/profit_loss/list.php');
$bsList = source($root, 'application/views/balance_sheet/list.php');
$cfList = source($root, 'application/views/cash_flow/list.php');
$closingList = source($root, 'application/views/closing/list.php');
$accountingDashboard = source($root, 'application/views/accounting/dashboard.php');
expectTrue(strpos($coaList, 'id="datatable"') !== false, 'COA list uses DataTable');
expectTrue(strpos($coaList, 'Chart_of_accounts/addEdit') !== false && strpos($coaList, 'Chart_of_accounts/delete') !== false, 'COA list wires add/edit/delete');
expectTrue(strpos($coaForm, 'name="account_code"') !== false && strpos($coaForm, 'name="account_type"') !== false, 'COA form contains code + type');
expectTrue(strpos($journalList, 'id="datatable"') !== false && strpos($journalList, 'Journal/details') !== false, 'journal list uses DataTable with details');
expectTrue(strpos($journalForm, 'name="account_id[]"') !== false && strpos($journalForm, 'name="debit[]"') !== false && strpos($journalForm, 'name="credit[]"') !== false, 'journal form has line entry fields');
expectTrue(strpos($journalDetails, '$lines') !== false && strpos($journalDetails, 'total_debit') !== false, 'journal details render lines + totals');
expectTrue(strpos($glList, 'General_ledger/index') !== false && strpos($glList, 'balance') !== false, 'GL view renders running balance');
expectTrue(strpos($tbList, 'Trial_balance/index') !== false, 'Trial Balance view renders');
expectTrue(strpos($plList, 'total_revenue') !== false && strpos($plList, 'net_income') !== false, 'P&L view shows totals');
expectTrue(strpos($bsList, 'total_assets') !== false && strpos($bsList, 'total_liabilities') !== false, 'Balance Sheet view shows sections');
expectTrue(strpos($cfList, 'opening_balance') !== false && strpos($cfList, 'closing_balance') !== false, 'Cash Flow view shows balances');
expectTrue(strpos($closingList, 'Closing/closePeriod') !== false && strpos($closingList, 'Closing/reopenPeriod') !== false, 'closing view wires close/reopen');
expectTrue(strpos($accountingDashboard, 'chart_of_accounts') !== false && strpos($accountingDashboard, 'profit_loss') !== false, 'accounting dashboard renders');
expectTrue(strpos($sidebar, 'data-access="view-527"') !== false && strpos($sidebar, 'Accounting/index') !== false, 'sidebar contains Accounting dashboard');
expectTrue(strpos($sidebar, 'data-access="view-532"') !== false && strpos($sidebar, 'Chart_of_accounts/index') !== false, 'sidebar contains Chart of Accounts');
expectTrue(strpos($sidebar, 'data-access="update-546"') !== false && strpos($sidebar, 'Closing/index') !== false, 'sidebar contains Closing');

// ---- Translation keys (both languages) ----
foreach (array('accounting', 'accounting_dashboard', 'chart_of_accounts', 'add_account', 'account_code', 'account_name', 'account_type', 'account_type_asset', 'account_type_liability', 'account_type_equity', 'account_type_revenue', 'account_type_expense', 'journal', 'add_journal', 'journal_details', 'journal_no', 'journal_date', 'journal_lines', 'general_ledger', 'trial_balance', 'profit_loss', 'balance_sheet', 'cash_flow', 'closing', 'close_period', 'reopen_period', 'period', 'debit', 'credit', 'balance', 'select_account', 'total', 'total_revenue', 'total_expense', 'net_income', 'assets', 'liabilities', 'equity', 'total_assets', 'total_liabilities', 'total_equity', 'opening_balance', 'closing_balance', 'net_cash_flow', 'inflow', 'outflow', 'net', 'source', 'source_finance_income', 'source_finance_expense', 'source_sales_invoice', 'source_payment', 'source_manual', 'source_closing', 'source_opening') as $key) {
    expectTrue(strpos($english, '$lang[\'' . $key . '\']') !== false, "english has {$key}");
    expectTrue(strpos($indonesian, '$lang[\'' . $key . '\']') !== false, "indonesian has {$key}");
}

// ---- No custom CSS in Phase 4.9 views ----
$all_views = $coaList . $coaForm . $journalList . $journalForm . $journalDetails . $glList . $tbList . $plList . $bsList . $cfList . $closingList . $accountingDashboard;
expectTrue(strpos($all_views, '<style>') === false, 'Phase 4.9 views introduce no custom CSS');

echo PHP_EOL . "Assertions: " . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
