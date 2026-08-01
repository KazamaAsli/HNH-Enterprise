<?php
define('BASEPATH', __DIR__);
define('FCPATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);

putenv('MIDTRANS_ENABLED=true');
putenv('MIDTRANS_COMPANY_ID=7');
putenv('MIDTRANS_SERVER_KEY=server-test');
putenv('MIDTRANS_CLIENT_KEY=client-test');
putenv('JURNAL_ENABLED=true');
putenv('JURNAL_COMPANY_ID=7');
putenv('MEKARI_API_CLIENT_ID=client-test');
putenv('MEKARI_API_CLIENT_SECRET=secret-test');
putenv('JURNAL_PAYMENT_ACCOUNT_MAP={"1":"Kas","4":"Bank BCA"}');
putenv('JURNAL_TRANSACTION_ACCOUNT_MAP={"expense":"Kas Kecil","default":"Kas"}');
putenv('JURNAL_PRODUCTION_INVENTORY_ACCOUNT_NAME=Persediaan Produksi');

require dirname(__DIR__) . '/application/config/integrations.php';

if (empty($config['midtrans']['enabled'])
    || $config['midtrans']['company_id'] !== 7
    || empty($config['jurnal_mekari']['enabled'])
    || $config['jurnal_mekari']['company_id'] !== 7
    || $config['jurnal_mekari']['payment_account_map'] !== '{"1":"Kas","4":"Bank BCA"}'
    || $config['jurnal_mekari']['transaction_account_map']
        !== '{"expense":"Kas Kecil","default":"Kas"}'
    || $config['jurnal_mekari']['production_inventory_account_name'] !== 'Persediaan Produksi'
    || $config['jurnal_mekari']['accounts_payable_name'] !== 'Hutang Usaha') {
    fwrite(STDERR, "Integration environment config test failed.\n");
    exit(1);
}

echo "Integration environment config test passed.\n";
