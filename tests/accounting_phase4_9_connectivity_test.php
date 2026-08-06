<?php
/**
 * Connectivity test for HNH Enterprise Phase 4.9 (Accounting Foundation).
 *
 * Verifies that every link in the Accounting module resolves:
 * views -> controllers -> model, access IDs are consistent, and all
 * language keys used by the module exist in both languages.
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
    return is_file($path) ? file_get_contents($path) : '';
}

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
$sidebar = source($root, 'application/views/partials/erp_sidebar.php');
$migration = source($root, 'install/accounting_phase4_9_migration.sql');
$english = source($root, 'application/language/english/english_lang.php');
$indonesian = source($root, 'application/language/indonesian/indonesian_lang.php');

// ---- View -> Controller links ----
foreach (array('Chart_of_accounts/index', 'Chart_of_accounts/addEdit', 'Chart_of_accounts/delete', 'Journal/index', 'Journal/addEdit', 'Journal/details', 'Journal/delete', 'General_ledger/index', 'Trial_balance/index', 'Profit_loss/index', 'Balance_sheet/index', 'Cash_flow/index', 'Closing/closePeriod', 'Closing/reopenPeriod') as $link) {
    $haystack = $coaList . $coaForm . $journalList . $journalForm . $journalDetails . $glList . $tbList . $plList . $bsList . $cfList . $closingList . $accountingDashboard;
    expectTrue(strpos($haystack, $link) !== false, "link {$link} resolves");
}

// ---- Controller -> Model method calls ----
$financeIncome = source($root, 'application/controllers/Finance_income.php');
$financeExpense = source($root, 'application/controllers/Finance_expense.php');
$salesInvoice = source($root, 'application/controllers/SalesInvoice.php');
$modelMethods = array(
    'ensureDefaultAccounts', 'getChartOfAccounts', 'getAccountById', 'getAccountByCode',
    'insertAccount', 'updateAccount', 'deleteAccount', 'getCashAccount',
    'reserveJournalNumber', 'validateJournalLines', 'postJournal', 'removeJournalBySource',
    'getJournalsByCompanyId', 'getJournalById', 'getJournalLines', 'deleteJournal',
    'getGeneralLedger', 'getTrialBalance', 'getProfitLoss', 'getBalanceSheet', 'getCashFlow',
    'getClosings', 'isPeriodClosed', 'closePeriod', 'reopenPeriod',
    'syncFinanceJournal', 'syncInvoiceJournalById', 'syncPaymentJournalById', 'isAccountingReady',
);
// Methods only invoked internally by other model methods (or by the
// Finance / SalesInvoice auto-posting hooks) are allowed as internal calls.
$internalCalls = array('getCashAccount', 'reserveJournalNumber', 'removeJournalBySource', 'isPeriodClosed');
$externalHookCalls = array('syncFinanceJournal', 'syncInvoiceJournalById', 'syncPaymentJournalById', 'isAccountingReady');
foreach ($modelMethods as $method) {
    expectTrue(strpos($model, "function {$method}") !== false, "model defines {$method}");
    $invoked = strpos($accountingController, "->{$method}(") !== false ||
        strpos($coaController, "->{$method}(") !== false ||
        strpos($journalController, "->{$method}(") !== false ||
        strpos($glController, "->{$method}(") !== false ||
        strpos($tbController, "->{$method}(") !== false ||
        strpos($plController, "->{$method}(") !== false ||
        strpos($bsController, "->{$method}(") !== false ||
        strpos($cfController, "->{$method}(") !== false ||
        strpos($closingController, "->{$method}(") !== false;
    if (in_array($method, $internalCalls, true)) {
        $invoked = $invoked || strpos($model, "\$this->{$method}(") !== false;
    }
    if (in_array($method, $externalHookCalls, true)) {
        $invoked = $invoked || strpos($financeIncome, "->{$method}(") !== false ||
            strpos($financeExpense, "->{$method}(") !== false ||
            strpos($salesInvoice, "->{$method}(") !== false;
    }
    expectTrue($invoked, "model method {$method} is invoked");
}

// ---- Access ID consistency (sidebar <-> migration <-> controllers) ----
foreach (array('527', '532', '537', '542', '544', '546', '548', '550', '552') as $id) {
    expectTrue(strpos($migration, "({$id}, ") !== false, "migration seeds access {$id}");
}
expectTrue(strpos($accountingController, "private \$access_controller = '527';") !== false, 'Accounting controller uses access 527');
expectTrue(strpos($coaController, "private \$access_controller = '532';") !== false, 'Chart_of_accounts controller uses access 532');
expectTrue(strpos($journalController, "private \$access_controller = '537';") !== false, 'Journal controller uses access 537');
expectTrue(strpos($glController, "private \$access_controller = '542';") !== false, 'General_ledger controller uses access 542');
expectTrue(strpos($tbController, "private \$access_controller = '544';") !== false, 'Trial_balance controller uses access 544');
expectTrue(strpos($closingController, "private \$access_controller = '546';") !== false, 'Closing controller uses access 546');
expectTrue(strpos($plController, "private \$access_controller = '548';") !== false, 'Profit_loss controller uses access 548');
expectTrue(strpos($bsController, "private \$access_controller = '550';") !== false, 'Balance_sheet controller uses access 550');
expectTrue(strpos($cfController, "private \$access_controller = '552';") !== false, 'Cash_flow controller uses access 552');
expectTrue(strpos($sidebar, 'data-access="view-527"') !== false, 'sidebar gates Accounting view on 527');
expectTrue(strpos($sidebar, 'data-access="view-532"') !== false, 'sidebar gates Chart of Accounts on 532');
expectTrue(strpos($sidebar, 'data-access="view-537"') !== false, 'sidebar gates Journal on 537');
expectTrue(strpos($sidebar, 'data-access="view-542"') !== false, 'sidebar gates GL on 542');
expectTrue(strpos($sidebar, 'data-access="view-544"') !== false, 'sidebar gates Trial Balance on 544');
expectTrue(strpos($sidebar, 'data-access="update-546"') !== false, 'sidebar gates Closing on 546');
expectTrue(strpos($sidebar, 'data-access="view-548"') !== false, 'sidebar gates P&L on 548');
expectTrue(strpos($sidebar, 'data-access="view-550"') !== false, 'sidebar gates Balance Sheet on 550');
expectTrue(strpos($sidebar, 'data-access="view-552"') !== false, 'sidebar gates Cash Flow on 552');
expectTrue(strpos($migration, "VALUES (21, 'accounting'") !== false || strpos($migration, "INSERT INTO `tbl_main_modules` (`id`, `name`) VALUES (21, 'accounting')") !== false, 'migration registers main module 21');

// ---- Language keys used by module exist in EN and ID ----
$allModuleSource = $accountingController . $coaController . $journalController . $glController . $tbController . $plController . $bsController . $cfController . $closingController . $coaList . $coaForm . $journalList . $journalForm . $journalDetails . $glList . $tbList . $plList . $bsList . $cfList . $closingList . $accountingDashboard . $sidebar;
preg_match_all("/lang\\('([a-z_0-9]+)'/", $allModuleSource, $matches);
$usedKeys = array_unique(array_filter($matches[1]));
$usedKeys = array_diff($usedKeys, array(
    // shared keys already covered by earlier phases
    'view', 'add', 'update', 'delete', 'sn', 'actions', 'edit', 'delete', 'status', 'active',
    'inactive', 'note', 'notes', 'total', 'amount', 'submit', 'cancel', 'close', 'filter',
    'detail', 'no_data_yet', 'no_data', 'insertion_success', 'update_success', 'delete_success',
    'menu_not_permit_access', 'created_date', 'search', 'company', 'yes', 'no', 'back',
    'name', 'user', 'users', 'export', 'all_types', 'date', 'processing', 'description',
    'email', 'phone', 'print', 'download', 'upload', 'reset',
    // dynamic prefix keys (lang('journal_' . $error) / lang('closing_' . $error))
    'journal_', 'closing_',
));
foreach ($usedKeys as $key) {
    if ($key === '') continue;
    expectTrue(strpos($english, "\$lang['{$key}']") !== false, "EN has {$key}");
    expectTrue(strpos($indonesian, "\$lang['{$key}']") !== false, "ID has {$key}");
}

echo PHP_EOL . "Connectivity Assertions: " . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
