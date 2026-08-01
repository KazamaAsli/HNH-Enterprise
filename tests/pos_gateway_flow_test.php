<?php
$root = dirname(__DIR__);

function failPosGatewayFlowTest($message)
{
    fwrite(STDERR, 'POS gateway flow test failed: ' . $message . PHP_EOL);
    exit(1);
}

function sourceContainsAll($source, array $needles, $label)
{
    foreach ($needles as $needle) {
        if (strpos($source, $needle) === false) {
            failPosGatewayFlowTest($label . ' missing: ' . $needle);
        }
    }
}

$view = file_get_contents($root . '/application/views/sale/POS/main_screen.php');
$pos_js = file_get_contents($root . '/frequent_changing/js/pos_script_v7.3.js');
$sale = file_get_contents($root . '/application/controllers/Sale.php');
$gateway = file_get_contents($root . '/application/controllers/MidtransGateway.php');
$service = file_get_contents($root . '/application/libraries/Midtrans_service.php');

sourceContainsAll($view, array(
    'self_order_payment_modal',
    'data-payment-choice="cashier"',
    'data-payment-choice="midtrans"',
    'pos_midtrans_payment',
), 'payment UI');

sourceContainsAll($pos_js, array(
    'openSelfOrderPaymentChoice',
    'reopenSelfOrderPaymentChoice',
    'startMidtransPayment',
    'payment_choice',
    'midtrans/status',
    'transaction.paid',
), 'POS payment JavaScript');

sourceContainsAll($sale, array(
    "payment_choice",
    "'midtrans'",
    "'cashier'",
    "'encoded_sale_id'",
    '$should_return_json',
), 'self-order persistence');

sourceContainsAll($gateway, array(
    'public function status()',
    'ownsSale',
    'isPaidMidtransSale',
    "'paid' => true",
    "userdata('self_order_ran_code')",
    "userdata('user_id')",
), 'gateway authorization');

if (strpos($service, "strcasecmp((string) \$sale->is_online_order, 'Yes') !== 0") !== false) {
    failPosGatewayFlowTest('Midtrans service masih membatasi transaksi ke online-order website.');
}

echo 'POS gateway flow tests passed.' . PHP_EOL;
