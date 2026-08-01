<?php
define('BASEPATH', __DIR__);

require_once dirname(__DIR__) . '/application/libraries/Jurnal_mekari.php';

function failJurnalCoverageTest($message)
{
    fwrite(STDERR, 'Jurnal transaction coverage test failed: ' . $message . PHP_EOL);
    exit(1);
}

$reflection = new ReflectionClass('Jurnal_mekari');
$instance = $reflection->newInstanceWithoutConstructor();
$property = $reflection->getProperty('generic_entity_types');
$property->setAccessible(true);
$supported = $property->getValue($instance);

$expected = array(
    'purchase',
    'expense',
    'supplier_payment',
    'customer_due_receive',
    'waste',
    'inventory_adjustment',
    'production',
    'sale_refund',
);
foreach ($expected as $entity_type) {
    if (!in_array($entity_type, $supported, true)) {
        failJurnalCoverageTest('entity ' . $entity_type . ' belum didukung.');
    }
}

$root = dirname(__DIR__);
$library = file_get_contents($root . '/application/libraries/Jurnal_mekari.php');
if (strpos($library, 'function enqueueAllActiveTransactions') === false
    || strpos($library, "case 'production':") === false) {
    failJurnalCoverageTest('backfill atau builder produksi tidak ditemukan.');
}

$controller_entities = array(
    'Purchase.php' => array('purchase', 'purchase_void'),
    'Expense.php' => array('expense', 'expense_void'),
    'SupplierPayment.php' => array('supplier_payment', 'supplier_payment_void'),
    'Customer_due_receive.php' => array(
        'customer_due_receive',
        'customer_due_receive_void',
    ),
    'Waste.php' => array('waste', 'waste_void'),
    'Inventory_adjustment.php' => array(
        'inventory_adjustment',
        'inventory_adjustment_void',
    ),
    'Production.php' => array('production', 'production_void'),
    'Sale.php' => array('sale', 'sale_refund'),
);
foreach ($controller_entities as $file => $entities) {
    $source = file_get_contents($root . '/application/controllers/' . $file);
    foreach ($entities as $entity_type) {
        if (strpos($source, "'" . $entity_type . "'") === false) {
            failJurnalCoverageTest($file . ' belum mengantrekan ' . $entity_type . '.');
        }
    }
}

$sale_source = file_get_contents($root . '/application/controllers/Sale.php');
$split_start = strpos($sale_source, 'public function add_sale_by_ajax_split');
$split_end = strpos($sale_source, 'public function push_online', $split_start);
$split_source = $split_start !== false && $split_end !== false
    ? substr($sale_source, $split_start, $split_end - $split_start)
    : '';
if (strpos($split_source, "enqueueEntity(\n                'sale'") === false) {
    failJurnalCoverageTest('split sale belum masuk antrean Jurnal.');
}

echo 'Jurnal transaction coverage test passed.' . PHP_EOL;
