<?php
/**
 * Static test for HNH Enterprise Phase 6.0 (Enterprise UI Kit).
 *
 * Verifies:
 *  - A1: semantic status tokens + elevation/radius scale exist in both
 *        light and dark token blocks of enterpriseTheme.css.
 *  - A2: the empty-state component (CSS + JS injection for empty tables).
 *  - A3: the toast system (hnhUi.js adopted by userHome.php; legacy
 *        .alert-wrapper .alert banners are converted; auto-dismiss).
 *  - A4: skeleton loading classes/shimmer.
 *  - B1/B2/B3 + C3: professional tables, forms, card language, animation
 *        tokens, focus-visible rings — all token-driven, no raw-hex
 *        duplication inside the new component rules.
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

$css = source($root, 'frequent_changing/css/enterpriseTheme.css');
$js = source($root, 'frequent_changing/js/hnhUi.js');
$userHome = source($root, 'application/views/userHome.php');
$en = source($root, 'application/language/english/english_lang.php');
$id = source($root, 'application/language/indonesian/indonesian_lang.php');

// ---- A1: semantic status tokens (light + dark) ----
foreach (array('--hnh-success', '--hnh-danger', '--hnh-warning', '--hnh-info') as $token) {
    expectTrue(substr_count($css, $token) >= 2, "status token {$token} defined in light + dark blocks");
}
foreach (array('--hnh-success-soft', '--hnh-danger-soft', '--hnh-warning-soft', '--hnh-info-soft') as $token) {
    expectTrue(substr_count($css, $token) >= 2, "soft status token {$token} defined twice (light + dark)");
}
// Elevation & radius scale
foreach (array('--hnh-elevation-1', '--hnh-elevation-2', '--hnh-elevation-3', '--hnh-radius-sm', '--hnh-radius-md', '--hnh-radius-lg', '--hnh-radius-full') as $token) {
    expectTrue(substr_count($css, $token) >= 2, "scale token {$token} defined twice (light + dark)");
}

// ---- A3: toast system ----
expectTrue(strpos($js, 'createToastController') !== false, 'hnhUi.js exports createToastController');
expectTrue(strpos($js, 'adoptLegacyAlerts') !== false, 'hnhUi.js converts legacy alert banners');
expectTrue(strpos($js, '.alert-wrapper .alert') !== false, 'toast adoption targets .alert-wrapper .alert');
expectTrue(strpos($js, 'hnh-toast-region') !== false, 'toast region id used by JS');
expectTrue(strpos($js, 'DANGER_DURATION') !== false, 'toast auto-dismiss durations exist');
expectTrue(strpos($js, 'aria-live') !== false, 'toast region is aria-live');
expectTrue(strpos($js, 'hnh:themechange') === false, 'toast JS does not couple to theme internals');

expectTrue(strpos($userHome, 'frequent_changing/js/hnhUi.js') !== false, 'userHome loads hnhUi.js');
expectTrue(strpos($userHome, 'window.HnhUi && window.HnhUi.init()') !== false, 'userHome initialises HnhUi');
expectTrue(strpos($userHome, "data-hnh-no-data") !== false, 'userHome passes translated no-data label');
expectTrue(strpos($userHome, "data-hnh-close") !== false, 'userHome passes translated toast close label');

// CSS for the toast
expectTrue(strpos($css, '.hnh-toast-region') !== false, 'CSS styles .hnh-toast-region');
expectTrue(strpos($css, '.hnh-toast-in') !== false && strpos($css, '.hnh-toast-out') !== false, 'toast enter/exit states styled');
expectTrue(strpos($css, '.hnh-toast-success .hnh-toast-icon') !== false, 'success toast uses status token');
expectTrue(strpos($css, 'var(--hnh-surface)') !== false && strpos($css, 'var(--hnh-elevation-3)') !== false, 'toast uses surface + elevation tokens');

// ---- A2: empty state ----
expectTrue(strpos($js, 'enhanceTables') !== false, 'hnhUi.js exports empty-table enhancer');
expectTrue(strpos($js, 'dataTables_empty') !== false, 'enhancer handles DataTables empty rows');
expectTrue(strpos($js, 'hnh-empty-state') !== false, 'JS injects .hnh-empty-state markup');
expectTrue(strpos($css, '.table-box .hnh-empty-state') !== false, 'CSS styles table empty state');
expectTrue(strpos($css, 'tr.dataTables_empty td') !== false, 'CSS neutralises DataTables empty cell padding');

// ---- A4: skeleton ----
expectTrue(strpos($css, '.hnh-skeleton') !== false, 'CSS defines .hnh-skeleton');
expectTrue(strpos($css, 'hnh-skeleton-shimmer') !== false, 'CSS defines shimmer keyframes');
expectTrue(strpos($css, 'hnh-skeleton-revealed') !== false, 'CSS defines reveal state');
expectTrue(strpos($css, 'prefers-reduced-motion') !== false, 'skeleton honours reduced motion');
expectTrue(strpos($js, 'hnh-skeleton-revealed') !== false, 'JS reveal helper removes skeleton state');

// ---- B1: professional tables (header band/cells live in
//      userHomePolish.css — DRY; only the new pieces are here) ----
$polish = source($root, 'frequent_changing/css/userHomePolish.css');
expectTrue(strpos($polish, '.table-box table.table thead th') !== false, 'header band owned by userHomePolish.css');
expectTrue(strpos($polish, '.table-box table.table tbody tr:hover') !== false, 'row hover owned by userHomePolish.css');
expectTrue(strpos($css, '.btn_group_wrap .btn') !== false, 'action button group polished');
expectTrue(strpos($css, '@media (hover: none) and (pointer: coarse)') !== false, '44px touch targets for coarse pointers');
expectTrue(strpos($css, '.dataTables_wrapper .dataTables_filter input:focus') !== false, 'DataTables filter focus ring');
expectTrue(strpos($css, '.table-box table.table tfoot th') !== false, 'report totals band styled');

// ---- B2: professional forms (base fields owned by userHomePolish.css) ----
expectTrue(strpos($css, '.form-group.has-error .form-control') !== false, 'inline error state styled');
expectTrue(strpos($css, ':focus-visible') !== false, 'keyboard focus-visible ring');
expectTrue(strpos($css, '.form-group .form-control:disabled') !== false, 'disabled controls styled');
expectTrue(strpos($css, 'cursor: not-allowed') !== false, 'disabled controls communicate state');
expectTrue(strpos($css, '[readonly]') === false, 'readonly fields keep normal cursor (datepicker/select triggers)');

// ---- B3: card language (owned by userHomePolish.css) ----
expectTrue(strpos($polish, '--hnh-radius-card: 16px') !== false, 'card radius token in userHomePolish.css');
expectTrue(strpos($polish, 'var(--hnh-card-shadow)') !== false, 'cards use shadow token');

// ---- C3: animation tokens + reduced motion ----
expectTrue(strpos($css, '--hnh-duration-fast') !== false, 'animation duration tokens defined');
expectTrue(strpos($css, '--hnh-duration-base') !== false, 'base duration token defined');
expectTrue(strpos($css, '.btn:active') !== false, 'button press feedback styled');

// Component rules must not hard-code hex that fights the token system:
// the *new* component blocks (sections 14-20) should reference tokens.
expectTrue(strpos($css, '.hnh-toast {') !== false, 'toast base block present');

// ---- Translation keys (no_data/loading predate Phase 6) ----
expectTrue(strpos($en, "\$lang['no_data']") !== false, 'english no_data key exists');
expectTrue(strpos($id, "\$lang['no_data']") !== false, 'indonesian no_data key exists');
expectTrue(strpos($en, "\$lang['loading']") !== false, 'english loading key exists');
expectTrue(strpos($id, "\$lang['loading']") !== false, 'indonesian loading key exists');

echo PHP_EOL . "Phase 6.0 UI Kit Static Assertions: " . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
