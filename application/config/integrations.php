<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| External integrations
|--------------------------------------------------------------------------
| System environment variables take precedence over values in the root
| protected integration env file. Credentials must never be committed.
*/

$integration_env = function ($key, $default = null) {
    static $file_values = null;

    $system_value = getenv($key);
    if ($system_value !== false) {
        return $system_value;
    }
    if (isset($_ENV[$key])) {
        return $_ENV[$key];
    }
    if (isset($_SERVER[$key])) {
        return $_SERVER[$key];
    }

    if ($file_values === null) {
        $file_values = array();
        $protected_env_file = defined('APPPATH')
            ? APPPATH . 'config/integrations.env'
            : '';
        $legacy_env_file = defined('FCPATH') ? FCPATH . '.env' : '';
        $env_file = $protected_env_file && is_readable($protected_env_file)
            ? $protected_env_file
            : $legacy_env_file;

        if ($env_file && is_readable($env_file)) {
            $lines = file($env_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || strpos($line, '#') === 0) {
                    continue;
                }
                if (strpos($line, 'export ') === 0) {
                    $line = trim(substr($line, 7));
                }

                $separator = strpos($line, '=');
                if ($separator === false) {
                    continue;
                }

                $name = trim(substr($line, 0, $separator));
                $value = trim(substr($line, $separator + 1));
                if ($name === '') {
                    continue;
                }

                $length = strlen($value);
                if ($length >= 2) {
                    $first = $value[0];
                    $last = $value[$length - 1];
                    if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                        $value = substr($value, 1, -1);
                    }
                }
                $file_values[$name] = $value;
            }
        }
    }

    return array_key_exists($key, $file_values) ? $file_values[$key] : $default;
};

$integration_bool = function ($value, $default = false) {
    if ($value === null || $value === '') {
        return $default;
    }
    return filter_var($value, FILTER_VALIDATE_BOOLEAN);
};

$midtrans_production = $integration_bool($integration_env('MIDTRANS_IS_PRODUCTION', 'false'));

$config['midtrans'] = array(
    'enabled' => $integration_bool($integration_env('MIDTRANS_ENABLED', 'false')),
    'company_id' => (int) $integration_env('MIDTRANS_COMPANY_ID', 0),
    'is_production' => $midtrans_production,
    'server_key' => trim((string) $integration_env('MIDTRANS_SERVER_KEY', '')),
    'client_key' => trim((string) $integration_env('MIDTRANS_CLIENT_KEY', '')),
    'snap_api_url' => $midtrans_production
        ? 'https://app.midtrans.com/snap/v1/transactions'
        : 'https://app.sandbox.midtrans.com/snap/v1/transactions',
    'status_api_url' => $midtrans_production
        ? 'https://api.midtrans.com/v2'
        : 'https://api.sandbox.midtrans.com/v2',
    'snap_js_url' => $midtrans_production
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js',
    'connect_timeout' => (int) $integration_env('MIDTRANS_CONNECT_TIMEOUT', 5),
    'timeout' => (int) $integration_env('MIDTRANS_TIMEOUT', 12),
);

$config['jurnal_mekari'] = array(
    'enabled' => $integration_bool($integration_env('JURNAL_ENABLED', 'false')),
    'company_id' => (int) $integration_env('JURNAL_COMPANY_ID', 0),
    'base_url' => rtrim((string) $integration_env('JURNAL_BASE_URL', 'https://sandbox-api.mekari.com'), '/'),
    'client_id' => trim((string) $integration_env('MEKARI_API_CLIENT_ID', '')),
    'client_secret' => trim((string) $integration_env('MEKARI_API_CLIENT_SECRET', '')),
    'source' => trim((string) $integration_env('JURNAL_SOURCE', 'HNH Enterprise ERP')),
    'transaction_prefix' => trim((string) $integration_env('JURNAL_TRANSACTION_PREFIX', 'ERP')),
    'product_name' => trim((string) $integration_env('JURNAL_PRODUCT_NAME', 'Penjualan ERP')),
    'default_customer_name' => trim((string) $integration_env('JURNAL_DEFAULT_CUSTOMER_NAME', 'Pelanggan ERP')),
    'create_receive_payment' => $integration_bool($integration_env('JURNAL_CREATE_RECEIVE_PAYMENT', 'true'), true),
    'payment_method_name' => trim((string) $integration_env('JURNAL_PAYMENT_METHOD_NAME', 'Kas Tunai')),
    'payment_method_id' => trim((string) $integration_env('JURNAL_PAYMENT_METHOD_ID', '')),
    'deposit_to_name' => trim((string) $integration_env('JURNAL_DEPOSIT_TO_NAME', 'Kas')),
    /*
     * Accounting mappings use Jurnal account names. Local payment/category IDs
     * can override the defaults through JSON maps, for example:
     * {"1":"Kas","2":"Bank BCA","4":"Bank BCA"}
     */
    'payment_account_map' => trim((string) $integration_env('JURNAL_PAYMENT_ACCOUNT_MAP', '{}')),
    'transaction_account_map' => trim((string) $integration_env(
        'JURNAL_TRANSACTION_ACCOUNT_MAP',
        '{}'
    )),
    'expense_account_map' => trim((string) $integration_env('JURNAL_EXPENSE_ACCOUNT_MAP', '{}')),
    'accounts_receivable_name' => trim((string) $integration_env(
        'JURNAL_ACCOUNTS_RECEIVABLE_NAME',
        'Piutang Usaha'
    )),
    'accounts_payable_name' => trim((string) $integration_env(
        'JURNAL_ACCOUNTS_PAYABLE_NAME',
        'Hutang Usaha'
    )),
    'inventory_account_name' => trim((string) $integration_env(
        'JURNAL_INVENTORY_ACCOUNT_NAME',
        'Persediaan'
    )),
    'production_inventory_account_name' => trim((string) $integration_env(
        'JURNAL_PRODUCTION_INVENTORY_ACCOUNT_NAME',
        'Persediaan Barang Jadi'
    )),
    'default_expense_account_name' => trim((string) $integration_env(
        'JURNAL_DEFAULT_EXPENSE_ACCOUNT_NAME',
        'Beban Operasional'
    )),
    'waste_account_name' => trim((string) $integration_env(
        'JURNAL_WASTE_ACCOUNT_NAME',
        'Beban Persediaan Rusak'
    )),
    'inventory_adjustment_loss_name' => trim((string) $integration_env(
        'JURNAL_INVENTORY_ADJUSTMENT_LOSS_NAME',
        'Beban Penyesuaian Persediaan'
    )),
    'inventory_adjustment_gain_name' => trim((string) $integration_env(
        'JURNAL_INVENTORY_ADJUSTMENT_GAIN_NAME',
        'Pendapatan Penyesuaian Persediaan'
    )),
    'sales_return_account_name' => trim((string) $integration_env(
        'JURNAL_SALES_RETURN_ACCOUNT_NAME',
        'Retur Penjualan'
    )),
    'connect_timeout' => (int) $integration_env('JURNAL_CONNECT_TIMEOUT', 5),
    'timeout' => (int) $integration_env('JURNAL_TIMEOUT', 12),
);
