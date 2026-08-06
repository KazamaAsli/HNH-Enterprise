<?php
/**
 * Static test for HNH Enterprise Phase 6.1 (Enterprise Sidebar).
 *
 * Contract under test (UI UX Pro Max design language):
 *  - Mini rail (icon only) + hover-to-expand / hover-to-collapse
 *  - Pin / unpin with remembered state (localStorage "hnh_sidebar")
 *  - Floating tooltip in mini mode, smooth width/icon/text transitions
 *  - Nested menu animation, mobile drawer overlay backdrop
 *  - Keyboard access (focus expands), reduced-motion safety
 *
 * Verifies hnhSidebar.js, enterpriseTheme.css §23/§24, userHome.php wiring
 * and the translation keys in both supported languages.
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

$sidebarJs = source($root, 'frequent_changing/js/hnhSidebar.js');
$themeCss = source($root, 'frequent_changing/css/enterpriseTheme.css');
$userHome = source($root, 'application/views/userHome.php');
$dashboard = source($root, 'application/views/dashboard/enterprise_dashboard.php');
$en = source($root, 'application/language/english/english_lang.php');
$id = source($root, 'application/language/indonesian/indonesian_lang.php');

// ---- hnhSidebar.js contract ----
expectTrue($sidebarJs !== '', 'hnhSidebar.js exists and is not empty');
expectTrue(strpos($sidebarJs, 'createController') !== false, 'JS exposes a testable createController factory');
expectTrue(strpos($sidebarJs, "hnh_sidebar") !== false, 'JS uses the hnh_sidebar localStorage key');
expectTrue(strpos($sidebarJs, 'hnh-sidebar-collapsed') !== false, 'JS toggles the collapsed body-of-html class');
expectTrue(strpos($sidebarJs, 'hnh-sidebar-hover-expand') !== false, 'JS drives the hover-to-expand class');
expectTrue(strpos($sidebarJs, 'doc.documentElement') !== false && strpos($sidebarJs, 'classList.toggle(COLLAPSE_CLASS') !== false, 'JS toggles classes on <html> (anti-FOUC compatible)');
expectTrue(strpos($sidebarJs, 'querySelector("[data-feather]")') !== false, 'JS swaps the icon via [data-feather] (works after feather.replace)');
expectTrue(strpos($sidebarJs, 'data-hnh-sidebar-pin') !== false, 'JS binds the pin/unpin button');
expectTrue(strpos($sidebarJs, 'sidebar-open') !== false, 'JS keeps the mobile drawer (sidebar-open) behaviour');
expectTrue(strpos($sidebarJs, 'hnh-drawer-overlay') !== false, 'JS ensures the mobile drawer overlay');
expectTrue(strpos($sidebarJs, 'Escape') !== false, 'JS collapses the hover state on Escape');
expectTrue(strpos($sidebarJs, 'module.exports') !== false, 'JS is UMD (testable in node)');
expectTrue(strpos($sidebarJs, 'hnh:sidebarchange') !== false, 'JS dispatches hnh:sidebarchange');

// ---- enterpriseTheme.css contract ----
expectTrue(strpos($themeCss, '--hnh-sidebar-width: 270px') !== false, 'CSS defines the expanded sidebar token');
expectTrue(strpos($themeCss, '--hnh-sidebar-mini-width: 78px') !== false, 'CSS defines the mini sidebar token');
expectTrue(strpos($themeCss, 'html.hnh-sidebar-collapsed:not(.hnh-sidebar-hover-expand) .admin-navbar-redesign .admin-sidebar') !== false, 'CSS styles the mini rail (excludes hover-expand)');
expectTrue(strpos($themeCss, 'hnh-sidebar-hover-expand .admin-navbar-redesign .admin-sidebar') !== false, 'CSS expands the rail on hover (overlay)');
expectTrue(strpos($themeCss, 'html.hnh-sidebar-collapsed .admin-navbar-redesign .admin-command-header') !== false, 'CSS offsets the header in mini mode (persisted only — hover overlays)');
expectTrue(strpos($themeCss, 'html.hnh-sidebar-collapsed .admin-navbar-redesign .content-wrapper') !== false, 'CSS offsets the content wrapper in mini mode (persisted only)');
expectTrue(strpos($themeCss, '.hnh-sidebar-pin') !== false, 'CSS styles the pin button');
expectTrue(strpos($themeCss, 'html:not(.hnh-sidebar-collapsed) .admin-navbar-redesign .hnh-sidebar-pin') !== false, 'CSS highlights the pin when pinned');
expectTrue(strpos($themeCss, '.hnh-sidebar-tooltip') !== false, 'CSS styles the rail tooltip');
expectTrue(strpos($themeCss, 'hnh-menu-in') !== false, 'CSS animates nested menu opens');
expectTrue(strpos($themeCss, '.hnh-drawer-overlay') !== false, 'CSS styles the mobile drawer backdrop');
expectTrue(strpos($themeCss, 'prefers-reduced-motion') !== false, 'CSS honours prefers-reduced-motion');
expectTrue(strpos($themeCss, '--hnh-surface') !== false, 'component styling is token-driven (no raw-hex duplication)');
expectTrue(strpos($themeCss, 'admin-mobile-menu-trigger') !== false
    && strpos($themeCss, 'display: none !important') !== false
    && strpos($themeCss, '@media (max-width: 767.98px)') !== false
    && strpos($themeCss, 'display: inline-flex') !== false,
    'CSS hides the hamburger on desktop (>=768px) and re-shows it on mobile (drawer only)');
expectTrue(strpos($themeCss, '@media (min-width: 768px)') !== false && strpos($themeCss, '.menu-trigger-box') !== false, 'CSS hides the desktop .menu-trigger-box (desktop = Mini Rail + Hover Expand + Pin/Unpin only)');
expectTrue(strpos($themeCss, '.menu-trigger-box .admin-nav-icon-button.om') !== false, 'CSS keeps the defensive .om quick-links hide rule (button removed from markup)');

// ---- Phase 6.3 — header tidy + branding wiring ----
expectTrue(strpos($userHome, 'admin-quick-actions') === false, 'empty quick-links ul removed from the header');
expectTrue(strpos($userHome, 'dashboard_greeting_title') !== false, 'dashboard greeting uses translation keys (no hardcoded copy)');
// Official assets/branding files only (Phase 6.2 final set):
// logo-main.png (full lockup), icon-mark.png (mini rail / greeting / preloader).
expectTrue(strpos($userHome, 'assets/branding/icon-mark.png') !== false, 'userHome uses icon-mark.png (mini rail / greeting / preloader emblem)');
expectTrue(strpos($userHome, 'assets/branding/logo-main.png') !== false, 'userHome uses logo-main.png (full lockup)');
expectTrue(strpos($userHome, 'hnh-brand-mark') !== false, 'sidebar renders the emblem mark for the mini rail');

// ---- Dashboard refinements (quick actions + timeline) ----
expectTrue(strpos($themeCss, '.hnh-quick-tile') !== false, 'CSS styles the quick-action tiles');
expectTrue(strpos($themeCss, '.hnh-widget-list.hnh-timeline') !== false, 'CSS styles the activity timeline');
expectTrue(strpos($dashboard, 'hnh-quick-grid') !== false, 'Dashboard uses the quick-action grid');
expectTrue(strpos($dashboard, 'hnh-quick-tile') !== false, 'Dashboard renders quick-action tiles');
expectTrue(strpos($dashboard, 'hnh-timeline') !== false, 'Dashboard marks recent transactions as a timeline');

// ---- userHome.php wiring ----
expectTrue(strpos($userHome, 'data-hnh-sidebar-toggle') !== false, 'toggle button carries data-hnh-sidebar-toggle');
expectTrue(strpos($userHome, 'aria-controls="admin-primary-sidebar"') !== false, 'toggle button points at the sidebar');
expectTrue(strpos($userHome, 'data-hnh-sidebar-pin') !== false, 'pin button is rendered in the sidebar');
expectTrue(strpos($userHome, 'data-feather="map-pin"') !== false, 'pin button icon exists in the loaded feather bundle (map-pin)');
expectTrue(strpos($userHome, 'data-feather="pin"') === false, 'pin button no longer uses the invalid "pin" icon name');
expectTrue(strpos($userHome, 'data-animation-speed="0"') !== false, 'AdminLTE accordion animation is delegated to CSS');
expectTrue(strpos($userHome, 'hnh-drawer-overlay') !== false, 'drawer overlay element is rendered');
expectTrue(strpos($userHome, 'collapse_sidebar') !== false, 'toggle button uses collapse_sidebar key');
expectTrue(strpos($userHome, 'expand_sidebar') !== false, 'toggle button uses expand_sidebar key');
expectTrue(strpos($userHome, 'pin_sidebar') !== false, 'pin button uses pin_sidebar key');
expectTrue(strpos($userHome, 'unpin_sidebar') !== false, 'pin button uses unpin_sidebar key');
expectTrue(strpos($userHome, 'hnhSidebar.js') !== false, 'userHome.php loads hnhSidebar.js');
expectTrue(strpos($userHome, 'HnhSidebar.init()') !== false, 'userHome.php initialises the sidebar controller');
expectTrue(strpos($userHome, "localStorage.getItem('hnh_sidebar')") !== false, 'userHome.php pre-applies the collapsed class (anti-FOUC)');
expectTrue(strpos($userHome, 'data-toggle="push-menu"') === false, 'push-menu is no longer used for the menu trigger');
expectTrue(strpos($userHome, 'sidebar collapse/minimize feature removed permanently') === false, 'stale Phase 3.7 comment removed');

// ---- Translation keys ----
foreach (array('collapse_sidebar', 'expand_sidebar', 'pin_sidebar', 'unpin_sidebar') as $key) {
    expectTrue(strpos($en, "\$lang['{$key}']") !== false, "english lang has {$key}");
    expectTrue(strpos($id, "\$lang['{$key}']") !== false, "indonesian lang has {$key}");
}

echo PHP_EOL . "Phase 6.1 Sidebar Static Assertions: " . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
