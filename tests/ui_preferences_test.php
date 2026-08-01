<?php
$root = dirname(__DIR__);

function failUiPreferencesTest($message)
{
    fwrite(STDERR, 'UI preferences test failed: ' . $message . PHP_EOL);
    exit(1);
}

function assertSourceHas($source, $needle, $label)
{
    if (strpos($source, $needle) === false) {
        failUiPreferencesTest($label . ' missing: ' . $needle);
    }
}

$white_label_controller = file_get_contents($root . '/application/controllers/WhiteLabel.php');
$white_label_view = file_get_contents($root . '/application/views/authentication/WhiteLabel.php');
$theme = file_get_contents($root . '/application/views/partials/white_label_theme.php');
$pos_view = file_get_contents($root . '/application/views/sale/POS/main_screen.php');
$pos_js = file_get_contents($root . '/frequent_changing/js/pos_script_v7.3.js');
$pos_redesign_js = file_get_contents($root . '/assets/POS/js/pos-redesign.js');
$font_css = $root . '/assets/css/app-typography.css';

assertSourceHas($white_label_controller, "set_rules('pos_font_size'", 'White Label validation');
assertSourceHas($white_label_controller, "userdata('company_id') != 1", 'Super Admin guard');
assertSourceHas($white_label_view, 'name="pos_font_size"', 'White Label font field');
assertSourceHas($theme, '--pos-base-font-size', 'POS font CSS variable');

if (!is_file($font_css)) {
    failUiPreferencesTest('global typography stylesheet belum tersedia.');
}

if (preg_match('/class=["\'][^"\']*item_price[^"\']*["\']/', $pos_view)) {
    failUiPreferencesTest('harga produk masih dirender pada initial POS product card.');
}
if (strpos($pos_js, 'class="item_price"') !== false
    || strpos($pos_js, "class='item_price'") !== false) {
    failUiPreferencesTest('harga produk masih dirender oleh generator POS JavaScript.');
}
if (strpos($pos_redesign_js, 'item_price') !== false) {
    failUiPreferencesTest('harga produk masih masuk accessible name kartu.');
}
if (strpos($pos_view, "base_url().'images/image_thumb.png'") !== false) {
    failUiPreferencesTest('produk tanpa gambar masih dipaksa memakai placeholder.');
}

echo 'UI preferences tests passed.' . PHP_EOL;
