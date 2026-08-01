<?php
$project_root = dirname(__DIR__);
$test_root = sys_get_temp_dir() . DIRECTORY_SEPARATOR
    . 'codecayon-integration-config-' . bin2hex(random_bytes(6));
$application_path = $test_root . DIRECTORY_SEPARATOR . 'application' . DIRECTORY_SEPARATOR;
$config_path = $application_path . 'config' . DIRECTORY_SEPARATOR;

mkdir($config_path, 0700, true);
file_put_contents(
    $test_root . DIRECTORY_SEPARATOR . '.env',
    "MIDTRANS_ENABLED=false\nMIDTRANS_COMPANY_ID=8\nJURNAL_COMPANY_ID=8\n"
);
file_put_contents(
    $config_path . 'integrations.env',
    "MIDTRANS_ENABLED=true\n"
    . "MIDTRANS_COMPANY_ID=9\n"
    . "MIDTRANS_SERVER_KEY=protected-server\n"
    . "MIDTRANS_CLIENT_KEY=protected-client\n"
    . "JURNAL_ENABLED=true\n"
    . "JURNAL_COMPANY_ID=9\n"
    . "MEKARI_API_CLIENT_ID=protected-client-id\n"
    . "MEKARI_API_CLIENT_SECRET=protected-secret\n"
);

define('BASEPATH', __DIR__);
define('FCPATH', $test_root . DIRECTORY_SEPARATOR);
define('APPPATH', $application_path);

foreach (array(
    'MIDTRANS_ENABLED',
    'MIDTRANS_COMPANY_ID',
    'MIDTRANS_SERVER_KEY',
    'MIDTRANS_CLIENT_KEY',
    'JURNAL_ENABLED',
    'JURNAL_COMPANY_ID',
    'MEKARI_API_CLIENT_ID',
    'MEKARI_API_CLIENT_SECRET',
) as $key) {
    putenv($key);
    unset($_ENV[$key], $_SERVER[$key]);
}

require $project_root . '/application/config/integrations.php';

$success = !empty($config['midtrans']['enabled'])
    && $config['midtrans']['company_id'] === 9
    && $config['midtrans']['server_key'] === 'protected-server'
    && !empty($config['jurnal_mekari']['enabled'])
    && $config['jurnal_mekari']['company_id'] === 9
    && $config['jurnal_mekari']['client_secret'] === 'protected-secret';

unlink($config_path . 'integrations.env');
unlink($test_root . DIRECTORY_SEPARATOR . '.env');
rmdir($config_path);
rmdir($application_path);
rmdir($test_root);

if (!$success) {
    fwrite(STDERR, "Protected integration config test failed.\n");
    exit(1);
}

echo "Protected integration config test passed.\n";
