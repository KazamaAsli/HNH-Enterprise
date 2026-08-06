<?php
/**
 * Static test for HNH Enterprise Phase 5.0 (Products & Services Enhancement).
 *
 * Verifies the migration file, the fresh-install schemas, the new
 * controllers/models and the permission seeding are consistent.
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

$migration = source($root, 'install/products_services_phase5_0_migration.sql');
$fresh = source($root, 'install/database.sql');
$installer = source($root, 'install/includes/database.sql');
$psController = source($root, 'application/controllers/Products_services.php');
$catController = source($root, 'application/controllers/Product_category.php');
$brandController = source($root, 'application/controllers/Product_brand.php');
$plController = source($root, 'application/controllers/Price_list.php');
$unitController = source($root, 'application/controllers/Unit.php');
$psModel = source($root, 'application/models/Products_services_model.php');
$catModel = source($root, 'application/models/Product_category_model.php');
$brandModel = source($root, 'application/models/Product_brand_model.php');
$plModel = source($root, 'application/models/Price_list_model.php');

// ---- Migration: new tables ----
foreach (array('tbl_product_categories', 'tbl_product_brands', 'tbl_product_variants', 'tbl_bundle_items', 'tbl_price_lists', 'tbl_price_list_items') as $table) {
    expectTrue(strpos($migration, "CREATE TABLE IF NOT EXISTS `{$table}`") !== false, "migration creates {$table}");
}

// ---- Migration: enriched products_services columns ----
foreach (array('category_id', 'brand_id', 'unit_id', 'sku', 'barcode', 'price', 'cost_price', 'margin_percent', 'tax_percent', 'discount_percent', 'benefits', 'deliverables', 'warranty_period', 'sla_response_hours', 'sla_resolution_hours', 'is_bundle', 'created_by', 'updated_date') as $column) {
    expectTrue(strpos($migration, "COLUMN_NAME = '{$column}'") !== false, "migration adds products_services.{$column}");
}
expectTrue(strpos($migration, 'uq_company_sku') !== false, 'migration adds unique SKU index');

// ---- Migration: access + main module seeding ----
expectTrue(strpos($migration, "VALUES (22, 'product')") !== false, 'migration registers main module 22');
foreach (array('554', '559', '564') as $id) {
    expectTrue(strpos($migration, "({$id}, ") !== false, "migration seeds access {$id}");
}
foreach (array('212', '215') as $id) {
    expectTrue(strpos($migration, "({$id}, ") !== false, "migration seeds unit access {$id}");
}
expectTrue(strpos($migration, "(215, '', 'view', 'view', 212") !== false, 'migration seeds unit view on 212');

// ---- Fresh & installer schemas carry the same structure ----
foreach (array('tbl_product_categories', 'tbl_product_brands', 'tbl_product_variants', 'tbl_bundle_items', 'tbl_price_lists', 'tbl_price_list_items') as $table) {
    expectTrue(strpos($fresh, "`{$table}`") !== false, "fresh schema has {$table}");
    expectTrue(strpos($installer, "`{$table}`") !== false, "installer schema has {$table}");
}
foreach (array('sku', 'cost_price', 'margin_percent', 'is_bundle', 'sla_resolution_hours') as $column) {
    expectTrue(strpos($fresh, "`{$column}`") !== false, "fresh schema has products_services.{$column}");
    expectTrue(strpos($installer, "`{$column}`") !== false, "installer schema has products_services.{$column}");
}
expectTrue(strpos($fresh, "(554, 'product_category'") !== false, 'fresh schema seeds access 554');
expectTrue(strpos($installer, "(554, 'product_category'") !== false, 'installer schema seeds access 554');
expectTrue(strpos($fresh, "(212, 'unit', '', 'unit', 0, 22") !== false, 'fresh schema reparents unit access to module 22');
expectTrue(strpos($installer, "(212, 'unit', '', 'unit', 0, 22") !== false, 'installer schema reparents unit access to module 22');
expectTrue(strpos($fresh, "VALUES (22, 'product')") !== false, 'fresh schema registers main module 22');
expectTrue(strpos($installer, "VALUES (22, 'product')") !== false, 'installer schema registers main module 22');

// ---- Controllers: methods ----
foreach (array('index', 'addEdit', 'delete') as $method) {
    expectTrue(strpos($catController, "public function {$method}(") !== false, "Product_category::{$method}");
    expectTrue(strpos($brandController, "public function {$method}(") !== false, "Product_brand::{$method}");
    expectTrue(strpos($plController, "public function {$method}(") !== false, "Price_list::{$method}");
    expectTrue(strpos($psController, "public function {$method}(") !== false, "Products_services::{$method}");
}
expectTrue(strpos($unitController, 'public function Units(') !== false, 'Unit::Units');
expectTrue(strpos($unitController, 'public function addEditUnit(') !== false, 'Unit::addEditUnit');
expectTrue(strpos($unitController, 'public function deleteUnit(') !== false, 'Unit::deleteUnit');

// ---- Controllers: access ids ----
expectTrue(strpos($catController, "private \$access_controller = '554';") !== false, 'Product_category uses access 554');
expectTrue(strpos($brandController, "private \$access_controller = '559';") !== false, 'Product_brand uses access 559');
expectTrue(strpos($plController, "private \$access_controller = '564';") !== false, 'Price_list uses access 564');
expectTrue(strpos($psController, "private \$access_controller = '375';") !== false, 'Products_services uses access 375');
expectTrue(strpos($unitController, "private \$access_controller = '212';") !== false, 'Unit uses access 212');

// ---- Models: methods ----
foreach (array('getProductsServicesByCompanyId', 'getDataById', 'getBySku', 'insertProduct', 'updateProduct', 'delete', 'syncVariants', 'syncBundleItems', 'getVariantsByProductId', 'getBundleItems', 'filterIdsByCompany', 'countByType') as $method) {
    expectTrue(strpos($psModel, "function {$method}(") !== false, "Products_services_model::{$method}");
}
foreach (array('getCategoriesByCompanyId', 'getDataById', 'insertCategory', 'updateCategory', 'delete') as $method) {
    expectTrue(strpos($catModel, "function {$method}(") !== false, "Product_category_model::{$method}");
}
foreach (array('getBrandsByCompanyId', 'getDataById', 'insertBrand', 'updateBrand', 'delete') as $method) {
    expectTrue(strpos($brandModel, "function {$method}(") !== false, "Product_brand_model::{$method}");
}
foreach (array('getPriceListsByCompanyId', 'getDataById', 'insertPriceList', 'updatePriceList', 'delete', 'getPriceListItems', 'syncPriceListItems') as $method) {
    expectTrue(strpos($plModel, "function {$method}(") !== false, "Price_list_model::{$method}");
}

echo PHP_EOL . "Phase 5.0 Static Assertions: " . ($passed + $failed) . ", passed: {$passed}, failed: {$failed}" . PHP_EOL;
exit($failed === 0 ? 0 : 1);
