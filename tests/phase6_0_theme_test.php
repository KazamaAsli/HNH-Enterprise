<?php
/**
 * Static test for HNH Enterprise Phase 6.0 (Enterprise UI/UX Foundation —
 * Dark/Light Theme Mode).
 *
 * Verifies the theme CSS/JS exist with the required contracts, the admin
 * shell (userHome.php) wires them (anti-FOUC inline script, stylesheet,
 * toggle button, controller init) and the translation keys are present in
 * both supported languages.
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

$themeCss = source($root, 'frequent_changing/css/enterpriseTheme.css');
$themeJs = source($root, 'frequent_changing/js/enterpriseTheme.js');
$userHome = source($root, 'application/views/userHome.php');
$en = source($root, 'application/language/english/english_lang.php');
$id = source($root, 'application/language/indonesian/indonesian_lang.php');

// ---- CSS contract ----
expectTrue($themeCss !== '', 'enterpriseTheme.css exists and is not empty');
expectTrue(strpos($themeCss, 'data-theme="dark"') !== false, 'CSS scopes dark rules behind html[data-theme="dark"]');
expectTrue(strpos($themeCss, 'data-theme="light"') !== false || strpos($themeCss, 'color-scheme: light') !== false, 'CSS declares the light color-scheme');
expectTrue(strpos($themeCss, '--hnh-canvas: #0F172A') !== false, 'CSS defines dark canvas token');
expectTrue(strpos($themeCss, '--hnh-surface: #1E293B') !== false, 'CSS defines dark surface token');
expectTrue(strpos($themeCss, 'admin-theme-toggle') !== false, 'CSS styles the navbar theme toggle');
expectTrue(strpos($themeCss, 'prefers-reduced-motion') !== false, 'CSS honours prefers-reduced-motion');

// ---- JS contract ----
expectTrue($themeJs !== '', 'enterpriseTheme.js exists and is not empty');
expectTrue(strpos($themeJs, 'hnh_theme') !== false, 'JS uses the hnh_theme localStorage key');
expectTrue(strpos($themeJs, 'createController') !== false, 'JS exposes a testable createController factory');
expectTrue(strpos($themeJs, 'prefers-color-scheme') !== false, 'JS falls back to prefers-color-scheme');
expectTrue(strpos($themeJs, 'hnh:themechange') !== false, 'JS dispatches hnh:themechange');
expectTrue(strpos($themeJs, 'module.exports') !== false, 'JS is UMD (testable in node)');

// ---- userHome.php wiring ----
expectTrue(strpos($userHome, 'enterpriseTheme.css') !== false, 'userHome.php loads enterpriseTheme.css last');
expectTrue(strpos($userHome, 'enterpriseTheme.js') !== false, 'userHome.php loads enterpriseTheme.js');
expectTrue(strpos($userHome, "localStorage.getItem('hnh_theme')") !== false, 'userHome.php has the anti-FOUC inline script');
expectTrue(strpos($userHome, 'data-theme') !== false, 'inline script sets data-theme on <html>');
expectTrue(strpos($userHome, 'data-hnh-theme-toggle') !== false, 'navbar exposes the theme toggle button');
expectTrue(strpos($userHome, 'toggle_dark_mode') !== false, 'toggle button label uses a translation key');
expectTrue(strpos($userHome, 'EnterpriseTheme.init()') !== false, 'userHome.php initialises the theme controller');

// ---- Translation keys ----
foreach (array('toggle_dark_mode', 'dark_mode', 'light_mode', 'account_menu') as $key) {
    expectTrue(strpos($en, "\$lang['{$key}']") !== false, "english lang has {$key}");
    expectTrue(strpos($id, "\$lang['{$key}']") !== false, "indonesian lang has {$key}");
}

echo PHP_EOL . "Phase 6.0 Theme Static Assertions: " . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
