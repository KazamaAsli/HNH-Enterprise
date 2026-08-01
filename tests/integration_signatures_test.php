<?php
define('BASEPATH', __DIR__);

require_once dirname(__DIR__) . '/application/libraries/Midtrans_service.php';
require_once dirname(__DIR__) . '/application/libraries/Jurnal_mekari.php';

function assertSameValue($expected, $actual, $label)
{
    if (!hash_equals((string) $expected, (string) $actual)) {
        fwrite(STDERR, $label . " failed.\nExpected: " . $expected . "\nActual:   " . $actual . "\n");
        exit(1);
    }
}

assertSameValue(
    '3bb40c7bb504b1b345cac56b65fb9f5c12558fe9e7d513c3db64622399f238bf'
        . 'dbb3324e9c0148ed51fd35835e6a8b8565b4ca22953e4e3d5afb0fcd8d488972',
    Midtrans_service::calculateSignature('order-101', '200', '10000.00', 'server-key'),
    'Midtrans SHA-512 signature'
);

assertSameValue(
    'hmac username="YOUR_MEKARI_API_CLIENT_ID", algorithm="hmac-sha256", '
        . 'headers="date request-line", signature="d4sL0agsjWTtg+3nJMrykO8C4UDWB2UqJS1MA6h63ts="',
    Jurnal_mekari::calculateAuthorization(
        'POST',
        '/v2/klikpajak/v1/efaktur/out?auto_approval=false',
        'Wed, 10 Nov 2021 07:24:29 GMT',
        'YOUR_MEKARI_API_CLIENT_ID',
        'YOUR_MEKARI_CLIENT_SECRET'
    ),
    'Mekari HMAC authorization'
);

assertSameValue(
    'SHA-256=k6I5cakU5erL8KjSUVTNownDwccvu5kU1Hxg88toFYg=',
    Jurnal_mekari::calculateDigest('{"hello":"world"}'),
    'Mekari request body digest'
);

assertSameValue(
    '1',
    Midtrans_service::isSuccessfulStatus(array(
        'transaction_status' => 'settlement',
        'status_code' => '200',
        'fraud_status' => 'accept',
    )) ? '1' : '0',
    'Midtrans successful status'
);

assertSameValue(
    '1',
    Midtrans_service::isSuccessfulStatus(array(
        'transaction_status' => 'settlement',
        'status_code' => '200',
    )) ? '1' : '0',
    'Midtrans non-card settlement without fraud status'
);

assertSameValue(
    '0',
    Midtrans_service::isSuccessfulStatus(array(
        'transaction_status' => 'capture',
        'status_code' => '200',
        'fraud_status' => 'challenge',
    )) ? '1' : '0',
    'Midtrans challenged card capture'
);

$midtransReflection = new ReflectionClass(Midtrans_service::class);
$midtransService = $midtransReflection->newInstanceWithoutConstructor();
$paymentIsPaid = $midtransReflection->getMethod('paymentIsPaid');
$paymentIsPaid->setAccessible(true);

assertSameValue(
    '0',
    $paymentIsPaid->invoke(
        $midtransService,
        json_encode(array(
            'transaction_status' => 'capture',
            'status_code' => '200',
            'fraud_status' => 'challenge',
            'is_paid' => 0,
        ))
    ) ? '1' : '0',
    'Midtrans persisted challenged capture must stay unpaid'
);

echo "Integration signature tests passed.\n";
