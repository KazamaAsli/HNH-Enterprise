<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin-only configuration and read-only connection checks for integrations.
 *
 * Values are stored in application/config/integrations.env, protected by the
 * application directory access rule. Web-server environment variables keep
 * their higher priority and cannot be changed here.
 */
class IntegrationSettings extends Cl_Controller
{
    protected $env_file;

    protected $managed_keys = array(
        'MIDTRANS_ENABLED',
        'MIDTRANS_COMPANY_ID',
        'MIDTRANS_IS_PRODUCTION',
        'MIDTRANS_SERVER_KEY',
        'MIDTRANS_CLIENT_KEY',
        'MIDTRANS_CONNECT_TIMEOUT',
        'MIDTRANS_TIMEOUT',
        'JURNAL_ENABLED',
        'JURNAL_COMPANY_ID',
        'JURNAL_BASE_URL',
        'MEKARI_API_CLIENT_ID',
        'MEKARI_API_CLIENT_SECRET',
        'JURNAL_SOURCE',
        'JURNAL_TRANSACTION_PREFIX',
        'JURNAL_PRODUCT_NAME',
        'JURNAL_DEFAULT_CUSTOMER_NAME',
        'JURNAL_CREATE_RECEIVE_PAYMENT',
        'JURNAL_PAYMENT_METHOD_NAME',
        'JURNAL_PAYMENT_METHOD_ID',
        'JURNAL_DEPOSIT_TO_NAME',
        'JURNAL_PAYMENT_ACCOUNT_MAP',
        'JURNAL_TRANSACTION_ACCOUNT_MAP',
        'JURNAL_EXPENSE_ACCOUNT_MAP',
        'JURNAL_ACCOUNTS_RECEIVABLE_NAME',
        'JURNAL_ACCOUNTS_PAYABLE_NAME',
        'JURNAL_INVENTORY_ACCOUNT_NAME',
        'JURNAL_PRODUCTION_INVENTORY_ACCOUNT_NAME',
        'JURNAL_DEFAULT_EXPENSE_ACCOUNT_NAME',
        'JURNAL_WASTE_ACCOUNT_NAME',
        'JURNAL_INVENTORY_ADJUSTMENT_LOSS_NAME',
        'JURNAL_INVENTORY_ADJUSTMENT_GAIN_NAME',
        'JURNAL_SALES_RETURN_ACCOUNT_NAME',
        'JURNAL_CONNECT_TIMEOUT',
        'JURNAL_TIMEOUT',
    );

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
            exit;
        }
        if ($this->session->userdata('role') !== 'Admin'
            || (int) $this->session->userdata('user_id') !== 1
            || (int) $this->session->userdata('company_id') !== 1) {
            redirect('access-denied');
            exit;
        }

        $this->env_file = APPPATH . 'config/integrations.env';
        $this->config->load('integrations');
        $this->load->library('midtrans_service');
        $this->load->library('jurnal_mekari');
    }

    public function index()
    {
        if (strtoupper($this->input->method(true)) === 'POST') {
            $this->save();
            return;
        }

        $data = array(
            'midtrans' => (array) $this->config->item('midtrans'),
            'jurnal' => (array) $this->config->item('jurnal_mekari'),
            'company_id' => (int) $this->session->userdata('company_id'),
            'form_token' => $this->formToken(),
            'environment_overrides' => $this->environmentOverrides(),
            'env_file_exists' => is_file($this->env_file),
            'env_file_writable' => is_file($this->env_file)
                ? is_writable($this->env_file)
                : is_writable(dirname($this->env_file)),
            'test_result' => $this->session->flashdata('integration_test_result'),
            'jurnal_queue_summary' => $this->jurnal_mekari->getQueueSummary(),
        );
        $data['main_content'] = $this->load->view('integration/settings', $data, true);
        $this->load->view('userHome', $data);
    }

    public function testMidtrans()
    {
        if (strtoupper($this->input->method(true)) !== 'POST') {
            show_error('Method Not Allowed', 405);
            return;
        }
        if (!$this->validFormToken()) {
            $this->setTestResult('Midtrans', false, 'Token formulir tidak valid. Muat ulang halaman.', 403);
            redirect('integration/settings');
            return;
        }

        $config = (array) $this->config->item('midtrans');
        if ((int) $config['company_id'] !== (int) $this->session->userdata('company_id')) {
            $this->setTestResult(
                'Midtrans',
                false,
                'MIDTRANS_COMPANY_ID tidak sama dengan perusahaan pada sesi admin.',
                409
            );
            redirect('integration/settings');
            return;
        }

        $result = $this->midtrans_service->testConnection();
        $this->setTestResult(
            'Midtrans',
            !empty($result['success']),
            !empty($result['success'])
                ? (isset($result['message']) ? $result['message'] : 'Koneksi Midtrans berhasil.')
                : (isset($result['error']) ? $result['error'] : 'Koneksi Midtrans gagal.'),
            isset($result['http_code']) ? (int) $result['http_code'] : 0
        );
        redirect('integration/settings');
    }

    public function testJurnal()
    {
        if (strtoupper($this->input->method(true)) !== 'POST') {
            show_error('Method Not Allowed', 405);
            return;
        }
        if (!$this->validFormToken()) {
            $this->setTestResult('Mekari Jurnal', false, 'Token formulir tidak valid. Muat ulang halaman.', 403);
            redirect('integration/settings');
            return;
        }

        $config = (array) $this->config->item('jurnal_mekari');
        if ((int) $config['company_id'] !== (int) $this->session->userdata('company_id')) {
            $this->setTestResult(
                'Mekari Jurnal',
                false,
                'JURNAL_COMPANY_ID tidak sama dengan perusahaan pada sesi admin.',
                409
            );
            redirect('integration/settings');
            return;
        }

        $result = $this->jurnal_mekari->testConnection();
        $this->setTestResult(
            'Mekari Jurnal',
            !empty($result['success']),
            !empty($result['success'])
                ? (isset($result['message']) ? $result['message'] : 'Koneksi Mekari Jurnal berhasil.')
                : (isset($result['error']) ? $result['error'] : 'Koneksi Mekari Jurnal gagal.'),
            isset($result['http_code']) ? (int) $result['http_code'] : 0
        );
        redirect('integration/settings');
    }

    public function processJurnal()
    {
        if (strtoupper($this->input->method(true)) !== 'POST') {
            show_error('Method Not Allowed', 405);
            return;
        }
        if (!$this->validFormToken()) {
            $this->setTestResult(
                'Antrean Mekari Jurnal',
                false,
                'Token formulir tidak valid. Muat ulang halaman.',
                403
            );
            redirect('integration/settings');
            return;
        }

        $result = $this->jurnal_mekari->processPending(25);
        $message = 'Diproses: ' . (int) (isset($result['processed']) ? $result['processed'] : 0)
            . ', berhasil: ' . (int) (isset($result['succeeded']) ? $result['succeeded'] : 0)
            . ', gagal: ' . (int) (isset($result['failed']) ? $result['failed'] : 0) . '.';
        $this->setTestResult(
            'Antrean Mekari Jurnal',
            !empty($result['success']),
            $message,
            !empty($result['success']) ? 200 : 500
        );
        redirect('integration/settings');
    }

    public function backfillJurnal()
    {
        if (strtoupper($this->input->method(true)) !== 'POST') {
            show_error('Method Not Allowed', 405);
            return;
        }
        if (!$this->validFormToken()) {
            $this->setTestResult(
                'Backfill Mekari Jurnal',
                false,
                'Token formulir tidak valid. Muat ulang halaman.',
                403
            );
            redirect('integration/settings');
            return;
        }

        $result = $this->jurnal_mekari->enqueueAllActiveTransactions();
        $message = !empty($result['success'])
            ? 'Baru diantrikan: ' . (int) $result['queued']
                . ', sudah ada: ' . (int) $result['skipped']
                . ', gagal: ' . (int) $result['failed'] . '.'
            : (isset($result['error']) ? $result['error'] : 'Backfill gagal.');
        $this->setTestResult(
            'Backfill Mekari Jurnal',
            !empty($result['success']),
            $message,
            !empty($result['success']) ? 200 : 500
        );
        redirect('integration/settings');
    }

    protected function save()
    {
        if (!$this->validFormToken()) {
            $this->session->set_flashdata('integration_error', 'Token formulir tidak valid. Muat ulang halaman.');
            redirect('integration/settings');
            return;
        }

        $company_id = (int) $this->session->userdata('company_id');
        $midtrans = (array) $this->config->item('midtrans');
        $jurnal = (array) $this->config->item('jurnal_mekari');
        $midtrans_enabled = $this->hasEnvironmentOverride('MIDTRANS_ENABLED')
            ? !empty($midtrans['enabled'])
            : $this->postedBoolean('midtrans_enabled');
        $jurnal_enabled = $this->hasEnvironmentOverride('JURNAL_ENABLED')
            ? !empty($jurnal['enabled'])
            : $this->postedBoolean('jurnal_enabled');
        $midtrans_server_key = $this->postedValue('midtrans_server_key', 255);
        $jurnal_client_secret = $this->postedValue('jurnal_client_secret', 255);

        $updates = array(
            'MIDTRANS_ENABLED' => $this->envBoolean($midtrans_enabled),
            'MIDTRANS_COMPANY_ID' => (string) $company_id,
            'MIDTRANS_IS_PRODUCTION' => $this->envBoolean(
                $this->postedBoolean('midtrans_is_production')
            ),
            'MIDTRANS_CLIENT_KEY' => $this->postedValue('midtrans_client_key', 255),
            'MIDTRANS_CONNECT_TIMEOUT' => (string) $this->postedInteger(
                'midtrans_connect_timeout',
                1,
                30,
                5
            ),
            'MIDTRANS_TIMEOUT' => (string) $this->postedInteger(
                'midtrans_timeout',
                1,
                60,
                12
            ),
            'JURNAL_ENABLED' => $this->envBoolean($jurnal_enabled),
            'JURNAL_COMPANY_ID' => (string) $company_id,
            'JURNAL_BASE_URL' => $this->input->post('jurnal_environment', true) === 'production'
                ? 'https://api.mekari.com'
                : 'https://sandbox-api.mekari.com',
            'MEKARI_API_CLIENT_ID' => $this->postedValue('jurnal_client_id', 255),
            'JURNAL_SOURCE' => $this->postedValue('jurnal_source', 255),
            'JURNAL_TRANSACTION_PREFIX' => $this->postedValue('jurnal_transaction_prefix', 30),
            'JURNAL_PRODUCT_NAME' => $this->postedValue('jurnal_product_name', 255),
            'JURNAL_DEFAULT_CUSTOMER_NAME' => $this->postedValue(
                'jurnal_default_customer_name',
                255
            ),
            'JURNAL_CREATE_RECEIVE_PAYMENT' => $this->envBoolean(
                $this->postedBoolean('jurnal_create_receive_payment')
            ),
            'JURNAL_PAYMENT_METHOD_NAME' => $this->postedValue(
                'jurnal_payment_method_name',
                255
            ),
            'JURNAL_PAYMENT_METHOD_ID' => $this->postedValue('jurnal_payment_method_id', 100),
            'JURNAL_DEPOSIT_TO_NAME' => $this->postedValue('jurnal_deposit_to_name', 255),
            'JURNAL_PAYMENT_ACCOUNT_MAP' => $this->postedValue(
                'jurnal_payment_account_map',
                4000
            ),
            'JURNAL_TRANSACTION_ACCOUNT_MAP' => $this->postedValue(
                'jurnal_transaction_account_map',
                4000
            ),
            'JURNAL_EXPENSE_ACCOUNT_MAP' => $this->postedValue(
                'jurnal_expense_account_map',
                4000
            ),
            'JURNAL_ACCOUNTS_RECEIVABLE_NAME' => $this->postedValue(
                'jurnal_accounts_receivable_name',
                255
            ),
            'JURNAL_ACCOUNTS_PAYABLE_NAME' => $this->postedValue(
                'jurnal_accounts_payable_name',
                255
            ),
            'JURNAL_INVENTORY_ACCOUNT_NAME' => $this->postedValue(
                'jurnal_inventory_account_name',
                255
            ),
            'JURNAL_PRODUCTION_INVENTORY_ACCOUNT_NAME' => $this->postedValue(
                'jurnal_production_inventory_account_name',
                255
            ),
            'JURNAL_DEFAULT_EXPENSE_ACCOUNT_NAME' => $this->postedValue(
                'jurnal_default_expense_account_name',
                255
            ),
            'JURNAL_WASTE_ACCOUNT_NAME' => $this->postedValue(
                'jurnal_waste_account_name',
                255
            ),
            'JURNAL_INVENTORY_ADJUSTMENT_LOSS_NAME' => $this->postedValue(
                'jurnal_inventory_adjustment_loss_name',
                255
            ),
            'JURNAL_INVENTORY_ADJUSTMENT_GAIN_NAME' => $this->postedValue(
                'jurnal_inventory_adjustment_gain_name',
                255
            ),
            'JURNAL_SALES_RETURN_ACCOUNT_NAME' => $this->postedValue(
                'jurnal_sales_return_account_name',
                255
            ),
            'JURNAL_CONNECT_TIMEOUT' => (string) $this->postedInteger(
                'jurnal_connect_timeout',
                1,
                30,
                5
            ),
            'JURNAL_TIMEOUT' => (string) $this->postedInteger('jurnal_timeout', 1, 60, 12),
        );

        // Empty password fields intentionally retain the previously configured secret.
        if ($midtrans_server_key !== '') {
            $updates['MIDTRANS_SERVER_KEY'] = $midtrans_server_key;
        } elseif (!is_file($this->env_file)
            && !$this->hasEnvironmentOverride('MIDTRANS_SERVER_KEY')
            && !empty($midtrans['server_key'])) {
            // Migrate a legacy root .env secret into the protected file.
            $updates['MIDTRANS_SERVER_KEY'] = trim((string) $midtrans['server_key']);
        }
        if ($jurnal_client_secret !== '') {
            $updates['MEKARI_API_CLIENT_SECRET'] = $jurnal_client_secret;
        } elseif (!is_file($this->env_file)
            && !$this->hasEnvironmentOverride('MEKARI_API_CLIENT_SECRET')
            && !empty($jurnal['client_secret'])) {
            // Migrate a legacy root .env secret into the protected file.
            $updates['MEKARI_API_CLIENT_SECRET'] = trim((string) $jurnal['client_secret']);
        }

        $effective_midtrans_company = $this->hasEnvironmentOverride('MIDTRANS_COMPANY_ID')
            ? (int) $midtrans['company_id']
            : $company_id;
        $effective_jurnal_company = $this->hasEnvironmentOverride('JURNAL_COMPANY_ID')
            ? (int) $jurnal['company_id']
            : $company_id;
        $effective_midtrans_server_key = $midtrans_server_key !== ''
            ? $midtrans_server_key
            : (isset($midtrans['server_key']) ? trim((string) $midtrans['server_key']) : '');
        $effective_midtrans_client_key = $this->hasEnvironmentOverride('MIDTRANS_CLIENT_KEY')
            ? (isset($midtrans['client_key']) ? trim((string) $midtrans['client_key']) : '')
            : $updates['MIDTRANS_CLIENT_KEY'];
        $effective_jurnal_secret = $jurnal_client_secret !== ''
            ? $jurnal_client_secret
            : (isset($jurnal['client_secret']) ? trim((string) $jurnal['client_secret']) : '');
        $effective_jurnal_client_id = $this->hasEnvironmentOverride('MEKARI_API_CLIENT_ID')
            ? (isset($jurnal['client_id']) ? trim((string) $jurnal['client_id']) : '')
            : $updates['MEKARI_API_CLIENT_ID'];
        $effective_payment_method_name = $this->hasEnvironmentOverride('JURNAL_PAYMENT_METHOD_NAME')
            ? (isset($jurnal['payment_method_name']) ? trim((string) $jurnal['payment_method_name']) : '')
            : $updates['JURNAL_PAYMENT_METHOD_NAME'];
        $effective_payment_method_id = $this->hasEnvironmentOverride('JURNAL_PAYMENT_METHOD_ID')
            ? (isset($jurnal['payment_method_id']) ? trim((string) $jurnal['payment_method_id']) : '')
            : $updates['JURNAL_PAYMENT_METHOD_ID'];
        $effective_deposit_to_name = $this->hasEnvironmentOverride('JURNAL_DEPOSIT_TO_NAME')
            ? (isset($jurnal['deposit_to_name']) ? trim((string) $jurnal['deposit_to_name']) : '')
            : $updates['JURNAL_DEPOSIT_TO_NAME'];

        $errors = array();
        if ($midtrans_enabled) {
            if ($effective_midtrans_company !== $company_id) {
                $errors[] = 'MIDTRANS_COMPANY_ID harus sama dengan perusahaan pada sesi admin.';
            }
            if ($effective_midtrans_server_key === '' || $effective_midtrans_client_key === '') {
                $errors[] = 'Server Key dan Client Key Midtrans wajib diisi saat integrasi aktif.';
            }
        }
        if ($jurnal_enabled) {
            if ($effective_jurnal_company !== $company_id) {
                $errors[] = 'JURNAL_COMPANY_ID harus sama dengan perusahaan pada sesi admin.';
            }
            if ($effective_jurnal_client_id === '' || $effective_jurnal_secret === '') {
                $errors[] = 'Client ID dan Client Secret Mekari wajib diisi saat integrasi aktif.';
            }
            if ($effective_payment_method_name === '' && $effective_payment_method_id === '') {
                $errors[] = 'Nama atau ID metode pembayaran Jurnal wajib diisi.';
            }
            if ($effective_deposit_to_name === '') {
                $errors[] = 'Nama akun deposit Jurnal wajib diisi.';
            }
            $effective_accounts = array();
            foreach (array(
                'JURNAL_ACCOUNTS_RECEIVABLE_NAME' => 'Akun piutang',
                'JURNAL_ACCOUNTS_PAYABLE_NAME' => 'Akun hutang',
                'JURNAL_INVENTORY_ACCOUNT_NAME' => 'Akun persediaan',
                'JURNAL_PRODUCTION_INVENTORY_ACCOUNT_NAME' => 'Akun persediaan hasil produksi',
                'JURNAL_DEFAULT_EXPENSE_ACCOUNT_NAME' => 'Akun expense default',
                'JURNAL_WASTE_ACCOUNT_NAME' => 'Akun waste',
                'JURNAL_INVENTORY_ADJUSTMENT_LOSS_NAME' => 'Akun rugi adjustment',
                'JURNAL_INVENTORY_ADJUSTMENT_GAIN_NAME' => 'Akun laba adjustment',
                'JURNAL_SALES_RETURN_ACCOUNT_NAME' => 'Akun retur penjualan',
            ) as $key => $label) {
                $effective = $this->hasEnvironmentOverride($key)
                    ? (isset($jurnal[$this->configKeyForEnvironment($key)])
                        ? trim((string) $jurnal[$this->configKeyForEnvironment($key)])
                        : '')
                    : trim((string) $updates[$key]);
                if ($effective === '') {
                    $errors[] = $label . ' Jurnal wajib diisi.';
                }
                $effective_accounts[$key] = $effective;
            }
            if (!empty($effective_accounts['JURNAL_INVENTORY_ACCOUNT_NAME'])
                && strcasecmp(
                    $effective_accounts['JURNAL_INVENTORY_ACCOUNT_NAME'],
                    $effective_accounts['JURNAL_PRODUCTION_INVENTORY_ACCOUNT_NAME']
                ) === 0) {
                $errors[] = 'Akun persediaan bahan dan hasil produksi harus berbeda.';
            }
            foreach (array(
                'JURNAL_PAYMENT_ACCOUNT_MAP' => 'Mapping akun pembayaran',
                'JURNAL_TRANSACTION_ACCOUNT_MAP' => 'Mapping akun per jenis transaksi',
                'JURNAL_EXPENSE_ACCOUNT_MAP' => 'Mapping akun expense',
            ) as $key => $label) {
                $effective = $this->hasEnvironmentOverride($key)
                    ? (isset($jurnal[$this->configKeyForEnvironment($key)])
                        ? (string) $jurnal[$this->configKeyForEnvironment($key)]
                        : '{}')
                    : (string) $updates[$key];
                if (!$this->validJsonMap($effective)) {
                    $errors[] = $label . ' harus berupa objek JSON yang valid.';
                }
            }
            if (!$this->db->table_exists('tbl_integration_logs')) {
                $errors[] = 'Tabel antrean integrasi belum tersedia. Jalankan php index.php Integration migrate.';
            }
        }

        if (!empty($errors)) {
            $this->session->set_flashdata('integration_error', implode(' ', $errors));
            redirect('integration/settings');
            return;
        }

        foreach ($updates as $key => $value) {
            if ($this->hasEnvironmentOverride($key)) {
                unset($updates[$key]);
            }
        }

        $write_result = $this->writeEnvironmentFile($updates);
        if (!$write_result['success']) {
            $this->session->set_flashdata('integration_error', $write_result['error']);
            redirect('integration/settings');
            return;
        }

        $this->session->set_flashdata(
            'integration_success',
            'Konfigurasi integrasi berhasil disimpan. Secret kosong dipertahankan tanpa ditampilkan.'
        );
        redirect('integration/settings');
    }

    protected function writeEnvironmentFile($updates)
    {
        if (is_file($this->env_file) && !is_writable($this->env_file)) {
            return array(
                'success' => false,
                'error' => 'File application/config/integrations.env tidak dapat ditulis oleh web server.',
            );
        }
        if (!is_file($this->env_file) && !is_writable(dirname($this->env_file))) {
            return array(
                'success' => false,
                'error' => 'Folder application/config tidak dapat membuat file konfigurasi.',
            );
        }

        $lines = is_file($this->env_file)
            ? file($this->env_file, FILE_IGNORE_NEW_LINES)
            : array();
        if ($lines === false) {
            return array('success' => false, 'error' => 'File konfigurasi integrasi tidak dapat dibaca.');
        }

        $output = array();
        $written = array();
        foreach ($lines as $line) {
            if (preg_match('/^\s*(?:export\s+)?([A-Za-z_][A-Za-z0-9_]*)\s*=/', $line, $matches)
                && array_key_exists($matches[1], $updates)) {
                if (empty($written[$matches[1]])) {
                    $output[] = $matches[1] . '=' . $updates[$matches[1]];
                    $written[$matches[1]] = true;
                }
                continue;
            }
            $output[] = $line;
        }

        $missing = array();
        foreach ($updates as $key => $value) {
            if (empty($written[$key])) {
                $missing[] = $key . '=' . $value;
            }
        }
        if (!empty($missing)) {
            if (!empty($output) && end($output) !== '') {
                $output[] = '';
            }
            $output[] = '# Midtrans and Mekari Jurnal integration settings';
            $output = array_merge($output, $missing);
        }

        $content = implode(PHP_EOL, $output) . PHP_EOL;
        $temp_file = dirname($this->env_file) . DIRECTORY_SEPARATOR
            . '.integrations.tmp.' . bin2hex(random_bytes(8)) . '.env';
        $bytes = file_put_contents($temp_file, $content, LOCK_EX);
        if ($bytes === false) {
            return array('success' => false, 'error' => 'Gagal menulis file konfigurasi integrasi.');
        }
        @chmod($temp_file, 0600);

        if (!@rename($temp_file, $this->env_file)) {
            // Windows cannot always replace an existing destination via rename.
            $bytes = file_put_contents($this->env_file, $content, LOCK_EX);
            @unlink($temp_file);
            if ($bytes === false) {
                return array('success' => false, 'error' => 'Gagal mengganti file konfigurasi integrasi.');
            }
        }
        @chmod($this->env_file, 0600);
        return array('success' => true);
    }

    protected function postedValue($name, $max_length)
    {
        $value = trim((string) $this->input->post($name, true));
        $value = str_replace(array("\r", "\n", "\0"), '', $value);
        return function_exists('mb_substr')
            ? mb_substr($value, 0, $max_length)
            : substr($value, 0, $max_length);
    }

    protected function postedInteger($name, $minimum, $maximum, $default)
    {
        $value = filter_var($this->input->post($name, true), FILTER_VALIDATE_INT);
        if ($value === false) {
            $value = $default;
        }
        return max($minimum, min($maximum, (int) $value));
    }

    protected function postedBoolean($name)
    {
        return filter_var($this->input->post($name, true), FILTER_VALIDATE_BOOLEAN);
    }

    protected function validJsonMap($value)
    {
        $decoded = json_decode(trim((string) $value));
        return json_last_error() === JSON_ERROR_NONE && is_object($decoded);
    }

    protected function configKeyForEnvironment($key)
    {
        $map = array(
            'JURNAL_ACCOUNTS_RECEIVABLE_NAME' => 'accounts_receivable_name',
            'JURNAL_ACCOUNTS_PAYABLE_NAME' => 'accounts_payable_name',
            'JURNAL_INVENTORY_ACCOUNT_NAME' => 'inventory_account_name',
            'JURNAL_PRODUCTION_INVENTORY_ACCOUNT_NAME' => 'production_inventory_account_name',
            'JURNAL_DEFAULT_EXPENSE_ACCOUNT_NAME' => 'default_expense_account_name',
            'JURNAL_WASTE_ACCOUNT_NAME' => 'waste_account_name',
            'JURNAL_INVENTORY_ADJUSTMENT_LOSS_NAME' => 'inventory_adjustment_loss_name',
            'JURNAL_INVENTORY_ADJUSTMENT_GAIN_NAME' => 'inventory_adjustment_gain_name',
            'JURNAL_SALES_RETURN_ACCOUNT_NAME' => 'sales_return_account_name',
            'JURNAL_PAYMENT_ACCOUNT_MAP' => 'payment_account_map',
            'JURNAL_TRANSACTION_ACCOUNT_MAP' => 'transaction_account_map',
            'JURNAL_EXPENSE_ACCOUNT_MAP' => 'expense_account_map',
        );
        return isset($map[$key]) ? $map[$key] : strtolower($key);
    }

    protected function envBoolean($value)
    {
        return $value ? 'true' : 'false';
    }

    protected function environmentOverrides()
    {
        $overrides = array();
        foreach ($this->managed_keys as $key) {
            if ($this->hasEnvironmentOverride($key)) {
                $overrides[$key] = true;
            }
        }
        return $overrides;
    }

    protected function hasEnvironmentOverride($key)
    {
        return getenv($key) !== false
            || array_key_exists($key, $_ENV)
            || array_key_exists($key, $_SERVER);
    }

    protected function formToken()
    {
        $token = $this->session->userdata('integration_settings_token');
        if (!is_string($token) || strlen($token) < 32) {
            $token = bin2hex(random_bytes(32));
            $this->session->set_userdata('integration_settings_token', $token);
        }
        return $token;
    }

    protected function validFormToken()
    {
        $stored = (string) $this->session->userdata('integration_settings_token');
        $posted = (string) $this->input->post('integration_token', true);
        $valid = $stored !== '' && $posted !== '' && hash_equals($stored, $posted);
        if ($valid) {
            $this->session->unset_userdata('integration_settings_token');
        }
        return $valid;
    }

    protected function setTestResult($provider, $success, $message, $http_code)
    {
        $this->session->set_flashdata('integration_test_result', array(
            'provider' => $provider,
            'success' => (bool) $success,
            'message' => (string) $message,
            'http_code' => (int) $http_code,
        ));
    }
}
