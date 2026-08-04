<?php

$root = dirname(__DIR__);
$assertions = 0;
$failures = 0;

function cleanupExpect($condition, $message)
{
    global $assertions, $failures;
    $assertions++;
    if ($condition) {
        echo "PASS: {$message}\n";
        return;
    }
    $failures++;
    echo "FAIL: {$message}\n";
}

function cleanupSource($root, $path)
{
    $contents = file_get_contents($root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $path));
    return $contents === false ? '' : $contents;
}

$sidebar = cleanupSource($root, 'application/views/partials/erp_sidebar.php');
$routes = cleanupSource($root, 'application/config/routes.php');
$dashboard = cleanupSource($root, 'application/views/dashboard/enterprise_dashboard.php');
$layout = cleanupSource($root, 'application/views/userHome.php');

foreach (array('Dashboard/dashboard', 'Company/index', 'products_services', 'Crm/index', 'Finance/index', 'Quotation/index', 'Setting/index', 'Frontend/emailSetting') as $route) {
    cleanupExpect(stripos($sidebar, $route) !== false, "ERP sidebar contains {$route}");
}

foreach (array('Sale/POS', 'Waiter/', 'Kitchen/', 'POSChecker/', 'self-order', 'online-order', 'order-status-screen') as $legacyRoute) {
    cleanupExpect(stripos($sidebar . $routes, $legacyRoute) === false, "menu and routes omit {$legacyRoute}");
}

foreach (array(
    'application/controllers/Sale.php',
    'application/controllers/Waiter.php',
    'application/controllers/Kitchen.php',
    'application/controllers/POSChecker.php',
    'application/views/sale',
    'application/views/waiter',
    'application/views/kitchen',
    'assets/POS'
) as $removedPath) {
    cleanupExpect(!file_exists($root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $removedPath)), "removed {$removedPath}");
}

cleanupExpect(stripos($dashboard, 'recent sales') === false, 'ERP dashboard omits Recent Sales');
cleanupExpect(stripos($layout, 'assets/POS') === false, 'admin layout has no POS asset dependency');

echo "\nAssertions: {$assertions}, passed: " . ($assertions - $failures) . ", failed: {$failures}\n";
exit($failures === 0 ? 0 : 1);
