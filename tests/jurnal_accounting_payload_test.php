<?php
define('BASEPATH', __DIR__);

require_once dirname(__DIR__) . '/application/libraries/Jurnal_mekari.php';

function failAccountingPayloadTest($message)
{
    fwrite(STDERR, "Jurnal accounting payload test failed: " . $message . PHP_EOL);
    exit(1);
}

$lines = array(
    array(
        'account_name' => 'Beban Listrik',
        'debit' => 150000.25,
        'description' => 'Expense listrik #17',
    ),
    array(
        'account_name' => 'Bank BCA',
        'credit' => 150000.25,
        'description' => 'Expense listrik #17',
    ),
);
$payload = Jurnal_mekari::makeJournalEntryPayload(
    '28-07-2026',
    'ERP-1-EXPENSE-17',
    'Expense listrik #17',
    $lines
);

if (!isset($payload['journal_entry']['transaction_account_lines_attributes'])
    || $payload['journal_entry']['transaction_date'] !== '28-07-2026'
    || $payload['journal_entry']['transaction_no'] !== 'ERP-1-EXPENSE-17') {
    failAccountingPayloadTest('struktur journal_entry tidak sesuai.');
}

$debit = 0.0;
$credit = 0.0;
foreach ($payload['journal_entry']['transaction_account_lines_attributes'] as $line) {
    $debit += isset($line['debit']) ? (float) $line['debit'] : 0;
    $credit += isset($line['credit']) ? (float) $line['credit'] : 0;
}
if (abs($debit - $credit) > 0.009 || abs($debit - 150000.25) > 0.009) {
    failAccountingPayloadTest('debit dan kredit tidak seimbang.');
}

$map = Jurnal_mekari::decodeAccountMap(
    '{"1":"Kas","2":{"account_name":"Bank BCA"}}'
);
if (!isset($map['1'], $map['2']['account_name'])
    || $map['1'] !== 'Kas'
    || $map['2']['account_name'] !== 'Bank BCA') {
    failAccountingPayloadTest('mapping akun JSON tidak terbaca.');
}
if (Jurnal_mekari::decodeAccountMap('{invalid') !== array()) {
    failAccountingPayloadTest('JSON tidak valid harus menghasilkan mapping kosong.');
}

$payment_account = Jurnal_mekari::resolvePaymentAccountName(
    '{"1":"Bank BCA"}',
    '{"expense":"Kas Kecil","supplier_payment":"Bank BCA","default":"Kas"}',
    0,
    'expense',
    'Kas Utama'
);
if ($payment_account !== 'Kas Kecil') {
    failAccountingPayloadTest(
        'expense tanpa mapping payment_id harus memakai mapping jenis transaksi.'
    );
}

$payment_account = Jurnal_mekari::resolvePaymentAccountName(
    '{"1":"Bank BCA"}',
    '{"expense":"Kas Kecil","default":"Kas"}',
    1,
    'expense',
    'Kas Utama'
);
if ($payment_account !== 'Bank BCA') {
    failAccountingPayloadTest('mapping payment_id khusus harus tetap menjadi prioritas.');
}

$payment_account = Jurnal_mekari::resolvePaymentAccountName(
    '{}',
    '{"default":"Kas"}',
    null,
    'supplier_payment',
    'Kas Utama'
);
if ($payment_account !== 'Kas') {
    failAccountingPayloadTest('fallback default jenis transaksi tidak digunakan.');
}

echo "Jurnal accounting payload test passed." . PHP_EOL;
