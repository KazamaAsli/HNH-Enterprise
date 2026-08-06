<?php
/**
 * Connectivity test for HNH Enterprise Phase 5.0 (Products & Services Enhancement).
 *
 * Verifies that every link in the Products & Services module resolves:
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

$psController = source($root, 'application/controllers/Products_services.php');
$catController = source($root, 'application/controllers/Product_category.php');
$brandController = source($root, 'application/controllers/Product_brand.php');
$plController = source($root, 'application/controllers/Price_list.php');
$unitController = source($root, 'application/controllers/Unit.php');
$psModel = source($root, 'application/models/Products_services_model.php');
$catModel = source($root, 'application/models/Product_category_model.php');
$brandModel = source($root, 'application/models/Product_brand_model.php');
$plModel = source($root, 'application/models/Price_list_model.php');

$psList = source($root, 'application/views/products_services/list.php');
$psForm = source($root, 'application/views/products_services/add_edit.php');
$catList = source($root, 'application/views/product_category/list.php');
$catForm = source($root, 'application/views/product_category/add_edit.php');
$brandList = source($root, 'application/views/product_brand/list.php');
$brandForm = source($root, 'application/views/product_brand/add_edit.php');
$plList = source($root, 'application/views/price_list/list.php');
$plForm = source($root, 'application/views/price_list/add_edit.php');
$unitList = source($root, 'application/views/master/Unit/Units.php');
$unitForm = source($root, 'application/views/master/Unit/addEditUnit.php');
$quotationForm = source($root, 'application/views/quotation/add_edit.php');
$sidebar = source($root, 'application/views/partials/erp_sidebar.php');
$migration = source($root, 'install/products_services_phase5_0_migration.sql');
$english = source($root, 'application/language/english/english_lang.php');
$indonesian = source($root, 'application/language/indonesian/indonesian_lang.php');

// ---- View -> Controller links ----
$viewHaystack = $psList . $psForm . $catList . $catForm . $brandList . $brandForm . $plList . $plForm . $unitList . $unitForm;
foreach (array(
    'Product_category/index', 'Product_category/addEdit', 'Product_category/delete',
    'Product_brand/index', 'Product_brand/addEdit', 'Product_brand/delete',
    'Price_list/index', 'Price_list/addEdit', 'Price_list/delete',
    'Products_services/index', 'Products_services/addEdit', 'Products_services/delete',
    'Unit/Units', 'Unit/addEditUnit', 'Unit/deleteUnit',
) as $link) {
    expectTrue(strpos($viewHaystack, $link) !== false, "link {$link} resolves");
}

// ---- Controller -> Model method calls ----
$modelMethods = array(
    'getProductsServicesByCompanyId', 'getDataById', 'getBySku', 'insertProduct', 'updateProduct', 'delete',
    'syncVariants', 'syncBundleItems', 'getVariantsByProductId', 'getBundleItems', 'filterIdsByCompany', 'getCategoriesByCompanyId',
    'insertCategory', 'updateCategory', 'getBrandsByCompanyId', 'insertBrand', 'updateBrand',
    'getPriceListsByCompanyId', 'insertPriceList', 'updatePriceList', 'getPriceListItems', 'syncPriceListItems',
);
$allControllers = $psController . $catController . $brandController . $plController . $unitController;
foreach ($modelMethods as $method) {
    $defined = strpos($psModel, "function {$method}(") !== false ||
        strpos($catModel, "function {$method}(") !== false ||
        strpos($brandModel, "function {$method}(") !== false ||
        strpos($plModel, "function {$method}(") !== false;
    $invoked = strpos($allControllers, "->{$method}(") !== false;
    expectTrue($defined, "model method {$method} is defined");
    expectTrue($invoked, "model method {$method} is invoked by a controller");
}

// ---- Access ID consistency (sidebar <-> migration <-> controllers) ----
foreach (array('554', '559', '564') as $id) {
    expectTrue(strpos($migration, "({$id}, ") !== false, "migration seeds access {$id}");
}
expectTrue(strpos($sidebar, 'data-access="view-375"') !== false, 'sidebar gates Products on 375');
expectTrue(strpos($sidebar, 'data-access="view-554"') !== false, 'sidebar gates Categories on 554');
expectTrue(strpos($sidebar, 'data-access="view-559"') !== false, 'sidebar gates Brands on 559');
expectTrue(strpos($sidebar, 'data-access="view-564"') !== false, 'sidebar gates Price Lists on 564');
expectTrue(strpos($sidebar, 'data-access="view-212"') !== false, 'sidebar gates Units on 212');
expectTrue(strpos($sidebar, 'Product_category/index') !== false, 'sidebar links to categories');
expectTrue(strpos($sidebar, 'Product_brand/index') !== false, 'sidebar links to brands');
expectTrue(strpos($sidebar, 'Price_list/index') !== false, 'sidebar links to price lists');
expectTrue(strpos($sidebar, 'Unit/Units') !== false, 'sidebar links to units');

// ---- Quotation integration: SKU + price auto-fill ----
expectTrue(strpos($quotationForm, 'data-price=') !== false, 'quotation product select exposes data-price');
expectTrue(strpos($quotationForm, '$p->sku') !== false, 'quotation product select shows SKU');
expectTrue(strpos($quotationForm, "\$name.data('price')") !== false, 'quotation auto-fills price from product');

// ---- Language keys used by the module exist in EN and ID ----
$allModuleSource = $psController . $catController . $brandController . $plController . $unitController .
    $psList . $psForm . $catList . $catForm . $brandList . $brandForm . $plList . $plForm . $unitList . $unitForm . $sidebar;
preg_match_all("/lang\('([a-z_0-9]+)'/", $allModuleSource, $matches);
$usedKeys = array_unique(array_filter($matches[1]));
$usedKeys = array_diff($usedKeys, array(
    // shared keys already covered by earlier phases
    'view', 'add', 'update', 'delete', 'sn', 'actions', 'edit', 'status', 'active',
    'inactive', 'name', 'type', 'description', 'price', 'qty', 'submit', 'back',
    'search', 'filter', 'all_types', 'yes', 'no', 'default', 'hours', 'category',
    'unit', 'units', 'unit_name', 'category_name', 'barcode', 'select_product',
    'insertion_success', 'update_success', 'delete_success', 'menu_not_permit_access',
    'product', 'service', 'product_service', 'products_services', 'add_product_service',
    'edit_product_service', 'export', 'download', 'print', 'upload', 'date',
    'select', 'all', 'details', 'cancel', 'close', 'company',
));
foreach ($usedKeys as $key) {
    if ($key === '') continue;
    expectTrue(strpos($english, "\$lang['{$key}']") !== false, "EN has {$key}");
    expectTrue(strpos($indonesian, "\$lang['{$key}']") !== false, "ID has {$key}");
}

echo PHP_EOL . "Phase 5.0 Connectivity Assertions: " . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
