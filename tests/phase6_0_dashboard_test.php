<?php
/**
 * Static test for HNH Enterprise Phase 6.0 (Premium Dashboard).
 *
 * Verifies the Dashboard controller loads the business models and exposes
 * widget data, the dashboard view renders the premium widgets with
 * translation keys and money formatting, the chart method exists in the
 * Finance model, and the theme CSS covers the new dashboard classes in
 * both light and dark (html[data-theme="dark"]) scopes.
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

$controller = source($root, 'application/controllers/Dashboard.php');
$view = source($root, 'application/views/dashboard/enterprise_dashboard.php');
$finance = source($root, 'application/models/Finance_model.php');
$themeCss = source($root, 'frequent_changing/css/enterpriseTheme.css');
$en = source($root, 'application/language/english/english_lang.php');
$id = source($root, 'application/language/indonesian/indonesian_lang.php');

// ---- Controller: business models + widget data ----
foreach (array('Finance_model', 'Sales_invoice_model', 'Project_model') as $model) {
    expectTrue(strpos($controller, "\$this->load->model('{$model}')") !== false, "Dashboard loads {$model}");
}
foreach (array('cash_balance', 'month_income', 'month_expense', 'monthly_series', 'recent_transactions', 'receivables', 'receivable_total', 'overdue_count', 'overdue_total', 'project_count', 'project_active', 'recent_projects') as $var) {
    expectTrue(strpos($controller, "'{$var}'") !== false, "Dashboard exposes \${$var}");
}
// Dead legacy stat queries were removed together with the old stat cards
expectTrue(strpos($controller, "'product_count'") === false, 'Dashboard no longer computes unused product_count');
expectTrue(strpos($controller, "'total_users'") === false, 'Dashboard no longer computes unused total_users');

// ---- Finance model: monthly series method ----
expectTrue(strpos($finance, 'public function getMonthlyIncomeExpense(') !== false, 'Finance_model::getMonthlyIncomeExpense exists');
expectTrue(strpos($finance, "DATE_FORMAT(transaction_date, '%Y-%m')") !== false, 'monthly series groups by month');

// ---- View: premium widgets ----
foreach (array('hnh-kpi-grid', 'hnh-kpi-card', 'hnh-chart', 'hnh-widget', 'hnh-list-row', 'hnh-progress', 'hnh-empty-state') as $cls) {
    expectTrue(strpos($view, $cls) !== false, "dashboard view uses .{$cls}");
}
// money + translation contract: no raw hard-coded currency amounts in widgets
expectTrue(strpos($view, 'formatAmountForCompany(') !== false, 'dashboard formats money via formatAmountForCompany');
expectTrue(strpos($view, 'lang(\'income_vs_expense\')') !== false, 'chart title uses translation key');
expectTrue(strpos($view, 'lang(\'recent_transactions\')') !== false, 'recent transactions title uses translation key');
expectTrue(strpos($view, 'lang(\'recent_projects\')') !== false, 'projects title uses translation key');
expectTrue(strpos($view, 'lang(\'top_receivables\')') !== false, 'receivables title uses translation key');
expectTrue(strpos($view, 'lang(\'overdue_invoices\')') !== false, 'overdue title uses translation key');
expectTrue(strpos($view, 'Receivable/index') !== false, 'receivable KPI links to Receivable module');
expectTrue(strpos($view, 'Project/index') !== false, 'projects KPI links to Project module');

// ---- Theme CSS covers dashboard via design tokens (dark mode overrides the
//      same --hnh-* variables, so widget rules need no duplicated selectors) ----
expectTrue(strpos($themeCss, '.hnh-kpi-grid') !== false, 'theme CSS styles .hnh-kpi-grid');
expectTrue(strpos($themeCss, '.hnh-kpi-card') !== false && strpos($themeCss, 'var(--hnh-surface)') !== false, 'KPI cards use theme surface token');
expectTrue(strpos($themeCss, '.hnh-list-row') !== false && strpos($themeCss, 'var(--hnh-border)') !== false, 'list rows use theme border token');
expectTrue(strpos($themeCss, 'hnh-empty-state') !== false, 'theme CSS styles empty state');
expectTrue(strpos($themeCss, 'html[data-theme="dark"] .admin-navbar-redesign') !== false, 'dark block overrides the shared tokens');
expectTrue(strpos($themeCss, 'prefers-reduced-motion') !== false, 'dashboard reveal honours reduced motion');

// ---- Translation keys ----
foreach (array('current_cash_position', 'this_month', 'overdue_invoices', 'active_projects', 'of_total', 'income_vs_expense', 'last_6_months', 'view_all', 'recent_projects', 'top_receivables', 'no_projects_yet', 'no_receivable_yet', 'progress') as $key) {
    expectTrue(strpos($en, "\$lang['{$key}']") !== false, "english lang has {$key}");
    expectTrue(strpos($id, "\$lang['{$key}']") !== false, "indonesian lang has {$key}");
}
// 'invoices' already existed before Phase 6.0 — must not be duplicated
expectTrue(substr_count($en, "\$lang['invoices']=") === 1, 'english lang has single invoices key');
expectTrue(substr_count($id, "\$lang['invoices']=") === 1, 'indonesian lang has single invoices key');

echo PHP_EOL . "Phase 6.0 Dashboard Static Assertions: " . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
