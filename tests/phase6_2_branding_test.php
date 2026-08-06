<?php
/**
 * Static test for HNH Enterprise Phase 6.2 (Branding Identity finalization)
 * — updated for the OFFICIAL brand asset set in assets/branding/.
 *
 * Verifies:
 *  - All official assets exist in assets/branding/
 *  - site.webmanifest is valid JSON and references the official icons
 *  - Every ERP surface (login, forgot password, shell, mail, print, error,
 *    updater) references assets/branding/ official files only
 *  - No obsolete logo references remain (logo.png, logo.svg, logo-icon.svg,
 *    favicon.svg, android-chrome-*, apple-touch-icon.png, logo-wide-256.png)
 *  - Browser title fallback is "HNH Enterprise ERP"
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

function pngSize($root, $relative) {
    $path = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    if (!is_file($path)) {
        return null;
    }
    $h = file_get_contents($path, false, null, 0, 26);
    if (strlen($h) < 26 || substr($h, 0, 8) !== "\x89PNG\r\n\x1a\n") {
        return false;
    }
    $w = unpack('N', substr($h, 16, 4))[1];
    $ht = unpack('N', substr($h, 20, 4))[1];
    return array($w, $ht);
}

$brand = 'assets/branding/';

// ---- required official assets exist (and are valid PNGs) ----
$officialPngs = array(
    'logo-main.png', 'icon-mark.png', 'mini-sidebar.png',
    'horizontal-light.png', 'horizontal-dark.png',
    'splash-light.png', 'splash-dark.png', 'login-screen.png',
    'app-icon-512.png', 'favicon-16.png', 'favicon-32.png', 'favicon.png',
);
foreach ($officialPngs as $file) {
    $size = pngSize($root, $brand . $file);
    expectTrue(is_array($size) && count($size) === 2, "{$file} is a valid PNG (got " . ($size ? implode('x', $size) : 'missing') . ')');
}

// favicon.ico is a real multi-size ICO container (16/32/48/64) rebuilt from .favicon-src/
$ico = source($root, $brand . 'favicon.ico');
$icoHead = strlen($ico) >= 6 ? unpack('vreserved/vtype/vcount', substr($ico, 0, 6)) : array('type' => 0, 'count' => 0);
expectTrue(strlen($ico) >= 6 && $icoHead['reserved'] === 0 && $icoHead['type'] === 1 && $icoHead['count'] >= 3, 'favicon.ico is a valid multi-image ICO container (' . $icoHead['count'] . ' images)');

// favicon-16.png / favicon-32.png must be the emblem at exact 16x16 / 32x32
// (the old oversized 1254x1254 lockup caused blurry/artifact tab icons)
$f16 = pngSize($root, $brand . 'favicon-16.png');
$f32 = pngSize($root, $brand . 'favicon-32.png');
expectTrue(is_array($f16) && $f16[0] === 16 && $f16[1] === 16, 'favicon-16.png is exactly 16x16 (got ' . ($f16 ? implode('x', $f16) : 'missing') . ')');
expectTrue(is_array($f32) && $f32[0] === 32 && $f32[1] === 32, 'favicon-32.png is exactly 32x32 (got ' . ($f32 ? implode('x', $f32) : 'missing') . ')');

$manifest = json_decode(source($root, $brand . 'site.webmanifest'), true);
expectTrue(is_array($manifest), 'site.webmanifest is valid JSON');
expectTrue(isset($manifest['name']) && $manifest['name'] === 'HNH Enterprise ERP', 'manifest name = HNH Enterprise ERP');
expectTrue(isset($manifest['icons']) && count($manifest['icons']) >= 3, 'manifest declares icons');
if (isset($manifest['icons']) && is_array($manifest['icons'])) {
    $refs = array_column($manifest['icons'], 'src');
    expectTrue(in_array('app-icon-512.png', $refs, true), 'manifest references app-icon-512.png');
}

// ---- userHome.php shell ----
$u = source($root, 'application/views/userHome.php');
expectTrue(strpos($u, "'HNH Enterprise ERP'") !== false, 'userHome title fallback = HNH Enterprise ERP');
expectTrue(strpos($u, 'assets/branding/favicon.ico') !== false, 'userHome favicon fallback -> assets/branding');
expectTrue(strpos($u, 'assets/branding/site.webmanifest') !== false, 'userHome manifest -> assets/branding/site.webmanifest');
expectTrue(strpos($u, 'assets/branding/favicon-16.png') !== false, 'userHome favicon-16 link');
expectTrue(strpos($u, 'assets/branding/favicon-32.png') !== false, 'userHome favicon-32 link');
expectTrue(strpos($u, 'assets/branding/app-icon-512.png') !== false, 'userHome app-icon-512 link');
expectTrue(strpos($u, 'assets/branding/logo-main.png') !== false, 'userHome sidebar/brand use assets/branding/logo-main.png');
expectTrue(strpos($u, 'assets/branding/icon-mark.png') !== false, 'userHome brand mark / header / preloader use icon-mark.png');
expectTrue(strpos($u, 'id="site_logo" value="' . "<?php echo base_url(); ?>assets/branding/logo-main.png") !== false, 'userHome site_logo -> assets/branding/logo-main.png');

// ---- login + forgot password ----
$login = source($root, 'application/views/authentication/login.php');
expectTrue(strpos($login, 'assets/branding/logo-main.png') !== false, 'login system_logo -> assets/branding/logo-main.png');
expectTrue(strpos($login, 'assets/branding/favicon.ico') !== false, 'login favicon -> assets/branding');
expectTrue(strpos($login, 'assets/branding/favicon-32.png') !== false, 'login favicon-32 link');
expectTrue(strpos($login, 'brightness(0) invert(1)') === false, 'login no longer inverts the logo to a silhouette');

foreach (array('forgotPassword.php', 'forgotPasswordStepOne.php', 'forgotPasswordStepTwo.php',
               'forgotPasswordStepFinal.php', 'forgotPasswordSuccess.php') as $f) {
    $fp = source($root, 'application/views/authentication/' . $f);
    expectTrue(strpos($fp, 'assets/branding/logo-main.png') !== false, "{$f} system_logo -> assets/branding/logo-main.png");
    expectTrue(strpos($fp, 'assets/branding/favicon.ico') !== false, "{$f} favicon -> assets/branding/favicon.ico");
}

// ---- mail templates ----
foreach (array('signup-template.php', 'manual-payment.php') as $f) {
    $mt = source($root, 'application/views/mail-template/' . $f);
    expectTrue(strpos($mt, 'assets/branding/logo-main.png') !== false, "{$f} logo fallback -> assets/branding/logo-main.png");
}

// ---- print / PDF headers (horizontal-light on white paper) ----
$print = source($root, 'application/views/sales_invoice/print.php');
$receipt = source($root, 'application/views/sales_invoice/receipt.php');
expectTrue(strpos($print, 'assets/branding/horizontal-light.png') !== false, 'invoice print header shows horizontal-light brand logo');
expectTrue(strpos($receipt, 'assets/branding/horizontal-light.png') !== false, 'receipt print header shows horizontal-light brand logo');

// ---- error pages ----
foreach (array('error_general.php', 'error_404.php', 'error_db.php') as $f) {
    $e = source($root, 'application/views/errors/html/' . $f);
    expectTrue(strpos($e, 'HNH Enterprise ERP') !== false, "{$f} branded title");
    expectTrue(strpos($e, 'assets/branding/favicon.ico') !== false, "{$f} branded favicon");
    expectTrue(strpos($e, 'assets/branding/logo-main.png') !== false, "{$f} branded logo");
}

// ---- updater views ----
$up1 = source($root, 'application/views/updater/update_view.php');
$up2 = source($root, 'application/views/updater/uninstallLicense.php');
expectTrue(strpos($up1, 'assets/branding/favicon.ico') !== false, 'update_view favicon -> assets/branding');
expectTrue(strpos($up2, 'assets/branding/favicon.ico') !== false, 'uninstallLicense favicon -> assets/branding');

// ---- installer uses official assets ----
$inst = source($root, 'install/index.php');
expectTrue(strpos($inst, 'assets/branding/logo-main.png') !== false, 'installer logo -> assets/branding/logo-main.png');
expectTrue(strpos($inst, 'assets/branding/favicon.ico') !== false, 'installer favicon -> assets/branding/favicon.ico');
expectTrue(strpos($inst, 'assets/branding/favicon-16.png') !== false, 'installer favicon-16 (16x16)');
expectTrue(strpos($inst, 'assets/branding/favicon-32.png') !== false, 'installer favicon-32 (32x32)');

// ---- no obsolete references ----
$oldPatterns = array(
    'assets/branding/logo.png',
    'assets/branding/logo.svg',
    'assets/branding/logo-icon.svg',
    'assets/branding/logo-light.svg',
    'assets/branding/logo-dark.svg',
    'assets/branding/favicon.svg',
    'assets/branding/android-chrome-',
    'assets/branding/apple-touch-icon.png',
    'assets/branding/logo-wide-256.png',
    'assets/branding/logo-1024',
    'hnh_logo.svg',
    'images/logo.png',
    '"images/favicon.ico"',
    "'images/favicon.ico'",
    'assets/media/logo.png',
);
$scanDirs = array('application/views', 'frequent_changing', 'install');
$hits = array();
foreach ($scanDirs as $dir) {
    $base = $root . '/' . $dir;
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $file) {
        if (!in_array($file->getExtension(), array('php', 'js', 'html', 'css'))) {
            continue;
        }
        $content = file_get_contents($file->getPathname());
        foreach ($oldPatterns as $pat) {
            if (strpos($content, $pat) !== false) {
                $hits[] = $dir . '/' . $it->getSubPathname() . ' => ' . $pat;
            }
        }
    }
}
expectTrue(count($hits) === 0, 'no obsolete logo references remain (' . implode('; ', $hits) . ')');

// ---- legacy obsolete files remain removed ----
expectTrue(!is_file($root . '/images/hnh_logo.svg'), 'images/hnh_logo.svg removed');
expectTrue(!is_file($root . '/images/favicon.ico'), 'images/favicon.ico removed');
expectTrue(!is_file($root . '/assets/media/logo.png'), 'assets/media/logo.png removed');

echo PHP_EOL . "Phase 6.2 Branding Static Assertions: " . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
