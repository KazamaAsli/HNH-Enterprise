<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Minimal Midtrans Snap client for CodeIgniter 3.
 *
 * The server key is only used on the backend. Payment state is changed only
 * after a signed Midtrans notification or a direct GET Status response.
 */
class Midtrans_service
{
    protected $CI;
    protected $config;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->config->load('integrations');
        $this->config = (array) $this->CI->config->item('midtrans');
    }

    public function isEnabled()
    {
        return !empty($this->config['enabled'])
            && !empty($this->config['company_id'])
            && !empty($this->config['server_key'])
            && !empty($this->config['client_key']);
    }

    public function getClientKey()
    {
        return isset($this->config['client_key']) ? $this->config['client_key'] : '';
    }

    public function getSnapJsUrl()
    {
        return isset($this->config['snap_js_url']) ? $this->config['snap_js_url'] : '';
    }

    /**
     * Read-only credential check. A valid key returns 404 for the deliberately
     * unknown order ID, while an invalid key returns 401.
     */
    public function testConnection()
    {
        if (!$this->isEnabled()) {
            return $this->failure('Midtrans belum dikonfigurasi lengkap atau belum diaktifkan.', 503);
        }

        $probe_order_id = 'CODECAYON-CONNECTION-TEST-' . gmdate('YmdHis')
            . '-' . substr(bin2hex(random_bytes(6)), 0, 12);
        $result = $this->request(
            'GET',
            rtrim($this->config['status_api_url'], '/')
                . '/' . rawurlencode($probe_order_id) . '/status'
        );

        if ((int) $result['http_code'] === 404) {
            return array(
                'success' => true,
                'message' => 'Server Key Midtrans diterima oleh Status API.',
                'http_code' => 404,
            );
        }
        if (!empty($result['success'])) {
            return array(
                'success' => true,
                'message' => 'Koneksi ke Status API Midtrans berhasil.',
                'http_code' => (int) $result['http_code'],
            );
        }
        return $result;
    }

    public function getKitchenSale($sale_id)
    {
        return $this->CI->db
            ->where('id', (int) $sale_id)
            ->get('tbl_kitchen_sales')
            ->row();
    }

    public function isPaidMidtransSale($sale)
    {
        if (!$sale) {
            return false;
        }
        $details = $this->decodePaymentDetails($sale->online_payment_details);
        return isset($details['payment_type'])
            && strcasecmp((string) $details['payment_type'], 'Midtrans') === 0
            && $this->paymentIsPaid($details);
    }

    public function createForKitchenSale($sale_id, $encoded_sale_id)
    {
        if (!$this->isEnabled()) {
            return $this->failure('Midtrans belum dikonfigurasi.', 503);
        }

        $lock_name = 'codecayon:midtrans:' . (int) $sale_id;
        if (!$this->acquireLock($lock_name)) {
            return $this->failure('Pembuatan transaksi Midtrans sedang diproses.', 409);
        }

        try {
            return $this->createForKitchenSaleLocked($sale_id, $encoded_sale_id);
        } finally {
            $this->releaseLock($lock_name);
        }
    }

    protected function createForKitchenSaleLocked($sale_id, $encoded_sale_id)
    {
        $sale = $this->getKitchenSale($sale_id);
        if (!$sale) {
            return $this->failure('Pesanan tidak ditemukan.', 404);
        }
        if ((int) $sale->company_id !== (int) $this->config['company_id']) {
            return $this->failure('Pesanan bukan milik perusahaan yang dikonfigurasi untuk Midtrans.', 409);
        }
        if ($sale->del_status === 'Live' && $this->paymentIsPaid($sale->online_payment_details)) {
            return $this->failure(
                'Pesanan sudah dibayar.',
                409
            );
        }

        $raw_amount = (float) $sale->total_payable;
        if (abs($raw_amount - round($raw_amount)) > 0.00001) {
            return $this->failure('Nilai transaksi IDR harus berupa bilangan bulat.', 422);
        }
        $amount = (int) round($raw_amount);
        if ($amount <= 0) {
            return $this->failure('Nilai pembayaran tidak valid.', 422);
        }

        $company = $this->CI->db
            ->select('currency')
            ->where('id', (int) $sale->company_id)
            ->get('tbl_companies')
            ->row();
        $currency = $company ? strtoupper(trim((string) $company->currency)) : '';
        if (!in_array($currency, array('IDR', 'RP', 'RP.', 'RUPIAH'), true)) {
            return $this->failure('Midtrans hanya dapat digunakan untuk transaksi IDR.', 422);
        }

        $payment_details = $this->decodePaymentDetails($sale->online_payment_details);
        if (!empty($payment_details['snap_token'])
            && in_array($this->paymentStatus($payment_details), array('created', 'pending'), true)) {
            return array(
                'success' => true,
                'token' => $payment_details['snap_token'],
                'redirect_url' => isset($payment_details['redirect_url']) ? $payment_details['redirect_url'] : '',
                'order_id' => $payment_details['midtrans_order_id'],
                'http_code' => 200,
            );
        }

        $previous_status = $this->paymentStatus($payment_details);
        // A failed/aborted create never delivered a token to the browser.
        // Use a fresh order ID because Midtrans rejects re-creation of an
        // order ID that may already exist after an ambiguous network timeout.
        $terminal_statuses = array(
            'deny',
            'cancel',
            'expire',
            'failure',
            'create_failed',
            'creating',
        );
        $is_new_attempt = in_array($previous_status, $terminal_statuses, true);
        $attempt = isset($payment_details['attempt']) ? (int) $payment_details['attempt'] : 1;
        if ($attempt < 1) {
            $attempt = 1;
        } elseif ($is_new_attempt) {
            $attempt++;
        }
        $random_code = preg_replace('/[^A-Za-z0-9._~-]/', '', (string) $sale->random_code);
        if ($random_code === '') {
            $random_code = substr(hash('sha256', $sale->id . '|' . $sale->sale_no), 0, 12);
        }
        $midtrans_order_id = !$is_new_attempt && !empty($payment_details['midtrans_order_id'])
            ? (string) $payment_details['midtrans_order_id']
            : substr('POS-' . (int) $sale->id . '-' . $random_code . '-' . $attempt, 0, 50);

        $customer = $this->CI->db
            ->where('id', (int) $sale->customer_id)
            ->get('tbl_customers')
            ->row();

        $payload = array(
            'transaction_details' => array(
                'order_id' => $midtrans_order_id,
                'gross_amount' => $amount,
            ),
            'credit_card' => array(
                'secure' => true,
            ),
            'callbacks' => array(
                'finish' => base_url('midtrans/finish?order_id=' . rawurlencode($encoded_sale_id)),
            ),
            'custom_field1' => (string) $sale->id,
            'custom_field2' => substr((string) $sale->sale_no, 0, 255),
        );

        if ($customer) {
            $customer_details = array(
                'first_name' => substr(trim((string) $customer->name), 0, 255),
                'email' => filter_var($customer->email, FILTER_VALIDATE_EMAIL) ? $customer->email : '',
                'phone' => substr(trim((string) $customer->phone), 0, 255),
                'billing_address' => array(
                    'first_name' => substr(trim((string) $customer->name), 0, 255),
                    'email' => filter_var($customer->email, FILTER_VALIDATE_EMAIL) ? $customer->email : '',
                    'phone' => substr(trim((string) $customer->phone), 0, 255),
                    'address' => substr(trim((string) $customer->address), 0, 200),
                ),
            );
            $payload['customer_details'] = $this->removeEmptyValues($customer_details);
        }

        $payment_details = array(
            'payment_type' => 'Midtrans',
            'order_id' => (int) $sale->id,
            'midtrans_order_id' => $midtrans_order_id,
            'txn_id' => $midtrans_order_id,
            'amount' => $amount,
            'attempt' => $attempt,
            'transaction_status' => 'creating',
            'payment_date' => date('Y-m-d'),
        );
        if (!$this->updatePaymentDetails($sale->id, $payment_details)) {
            return $this->failure('Gagal menyimpan transaksi Midtrans sebelum pembayaran.', 500);
        }
        $this->recordMidtransLog(
            $sale,
            $midtrans_order_id,
            'creating',
            $attempt,
            array(
                'transaction_details' => $payload['transaction_details'],
                'custom_field1' => $payload['custom_field1'],
                'custom_field2' => $payload['custom_field2'],
            )
        );

        $headers = array();
        $notification_url = base_url('midtrans/notification');
        if (stripos($notification_url, 'https://') === 0) {
            $headers[] = 'X-Append-Notification: ' . $notification_url;
        }

        $response = $this->request(
            'POST',
            $this->config['snap_api_url'],
            $payload,
            $headers
        );

        if (!$response['success']) {
            $payment_details['transaction_status'] = 'create_failed';
            $payment_details['last_error'] = $response['error'];
            $this->updatePaymentDetails($sale->id, $payment_details);
            $this->recordMidtransLog(
                $sale,
                $midtrans_order_id,
                'create_failed',
                $attempt,
                null,
                $response['body'],
                $response['error']
            );
            return $response;
        }

        $body = $response['body'];
        if (empty($body['token'])) {
            $payment_details['transaction_status'] = 'create_failed';
            $payment_details['last_error'] = 'Midtrans tidak mengembalikan Snap token.';
            $this->updatePaymentDetails($sale->id, $payment_details);
            $this->recordMidtransLog(
                $sale,
                $midtrans_order_id,
                'create_failed',
                $attempt,
                null,
                $body,
                $payment_details['last_error']
            );
            return $this->failure($payment_details['last_error'], 502);
        }

        $payment_details['snap_token'] = $body['token'];
        $payment_details['redirect_url'] = isset($body['redirect_url']) ? $body['redirect_url'] : '';
        $payment_details['transaction_status'] = 'created';
        unset($payment_details['last_error']);
        if (!$this->updatePaymentDetails($sale->id, $payment_details)) {
            $this->recordMidtransLog(
                $sale,
                $midtrans_order_id,
                'storage_failed',
                $attempt,
                null,
                array(
                    'token_received' => true,
                    'redirect_url' => $payment_details['redirect_url'],
                ),
                'Snap token diterima tetapi gagal disimpan.'
            );
            return $this->failure('Snap token diterima tetapi gagal disimpan. Silakan coba lagi.', 500);
        }
        $this->recordMidtransLog(
            $sale,
            $midtrans_order_id,
            'created',
            $attempt,
            null,
            array(
                'token_received' => true,
                'redirect_url' => $payment_details['redirect_url'],
            )
        );

        return array(
            'success' => true,
            'token' => $body['token'],
            'redirect_url' => $payment_details['redirect_url'],
            'order_id' => $midtrans_order_id,
            'http_code' => $response['http_code'],
        );
    }

    public function handleNotification($raw_body)
    {
        if (!$this->isEnabled()) {
            return $this->failure('Midtrans belum dikonfigurasi.', 503);
        }

        $notification = json_decode($raw_body, true);
        if (!is_array($notification)) {
            return $this->failure('Payload JSON tidak valid.', 400);
        }

        $required = array('order_id', 'status_code', 'gross_amount', 'signature_key', 'transaction_status');
        foreach ($required as $field) {
            if (!isset($notification[$field])) {
                return $this->failure('Field notifikasi tidak lengkap.', 400);
            }
        }

        if (!$this->verifySignature(
            $notification['order_id'],
            $notification['status_code'],
            $notification['gross_amount'],
            $notification['signature_key']
        )) {
            return $this->failure('Signature Midtrans tidak valid.', 401);
        }

        return $this->applyStatus($notification, 'notification');
    }

    public function refreshKitchenSale($sale_id)
    {
        $sale = $this->getKitchenSale($sale_id);
        if (!$sale) {
            return $this->failure('Pesanan tidak ditemukan.', 404);
        }

        $payment_details = $this->decodePaymentDetails($sale->online_payment_details);
        if (empty($payment_details['midtrans_order_id'])) {
            return $this->failure('Transaksi Midtrans tidak ditemukan.', 404);
        }

        $response = $this->getStatus($payment_details['midtrans_order_id']);
        if (!$response['success']) {
            if ($sale->del_status === 'Live' && $this->paymentIsPaid($sale->online_payment_details)) {
                return array('success' => true, 'paid' => true, 'pending' => false, 'http_code' => 200);
            }
            return $response;
        }

        return $this->applyStatus($response['body'], 'status_api');
    }

    public function getStatus($midtrans_order_id)
    {
        if (!$this->isEnabled()) {
            return $this->failure('Midtrans belum dikonfigurasi.', 503);
        }

        $url = rtrim($this->config['status_api_url'], '/')
            . '/' . rawurlencode($midtrans_order_id) . '/status';

        return $this->request('GET', $url);
    }

    public function verifySignature($order_id, $status_code, $gross_amount, $signature_key)
    {
        $expected = self::calculateSignature(
            $order_id,
            $status_code,
            $gross_amount,
            $this->config['server_key']
        );

        return is_string($signature_key) && hash_equals($expected, $signature_key);
    }

    public static function calculateSignature($order_id, $status_code, $gross_amount, $server_key)
    {
        return hash(
            'sha512',
            (string) $order_id
            . (string) $status_code
            . (string) $gross_amount
            . (string) $server_key
        );
    }

    protected function applyStatus($status, $source)
    {
        if (empty($status['order_id']) || empty($status['transaction_status'])) {
            return $this->failure('Status transaksi tidak lengkap.', 400);
        }

        $sale_id = $this->saleIdFromMidtransOrder($status['order_id']);
        if (!$sale_id) {
            return $this->failure('Format order_id Midtrans tidak dikenali.', 404);
        }

        $sale = $this->getKitchenSale($sale_id);
        if (!$sale) {
            if ($this->updateMidtransLogByOrder($status['order_id'], $status)) {
                return array(
                    'success' => true,
                    'paid' => self::isSuccessfulStatus($status),
                    'pending' => strtolower((string) $status['transaction_status']) === 'pending',
                    'ignored' => true,
                    'http_code' => 200,
                );
            }
            return $this->failure('Pesanan lokal tidak ditemukan.', 404);
        }

        $payment_details = $this->decodePaymentDetails($sale->online_payment_details);
        if (empty($payment_details['midtrans_order_id'])
            || !hash_equals((string) $payment_details['midtrans_order_id'], (string) $status['order_id'])) {
            return $this->failure('Transaksi Midtrans tidak cocok dengan pesanan lokal.', 409);
        }

        $raw_expected_amount = (float) $sale->total_payable;
        if (abs($raw_expected_amount - round($raw_expected_amount)) > 0.00001) {
            return $this->failure('Nilai transaksi lokal bukan nominal IDR yang valid.', 409);
        }
        $expected_amount = (int) round($raw_expected_amount);
        $received_amount = isset($status['gross_amount']) ? (int) round((float) $status['gross_amount']) : 0;
        if ($expected_amount <= 0 || $expected_amount !== $received_amount) {
            return $this->failure('Nominal Midtrans tidak cocok dengan total pesanan.', 409);
        }

        $previously_paid = $this->paymentIsPaid($sale->online_payment_details);
        $transaction_status = strtolower((string) $status['transaction_status']);
        $is_paid = self::isSuccessfulStatus($status);

        // These states cannot legitimately replace an already settled payment.
        // A delayed/out-of-order notification must not make a fulfilled order
        // look unpaid. Refund and chargeback states are handled separately.
        if ($previously_paid && in_array(
            $transaction_status,
            array('pending', 'authorize', 'deny', 'cancel', 'expire', 'failure'),
            true
        )) {
            return array(
                'success' => true,
                'paid' => true,
                'pending' => false,
                'ignored' => true,
                'http_code' => 200,
            );
        }
        $is_refund = in_array(
            $transaction_status,
            array('refund', 'partial_refund', 'chargeback'),
            true
        );
        $refund_amount = 0;
        $remaining_paid_amount = (float) $sale->total_payable;
        if ($is_refund) {
            $refund_amount = isset($status['refund_amount'])
                ? max(0, (float) $status['refund_amount'])
                : (float) $sale->total_payable;
            if (in_array($transaction_status, array('refund', 'chargeback'), true)) {
                $refund_amount = (float) $sale->total_payable;
            }
            $refund_amount = min((float) $sale->total_payable, $refund_amount);
            $remaining_paid_amount = max(0, (float) $sale->total_payable - $refund_amount);
        }

        $safe_status = $status;
        unset($safe_status['signature_key']);
        $payment_details = array_merge($payment_details, array(
            'payment_type' => 'Midtrans',
            'txn_id' => isset($status['transaction_id']) ? $status['transaction_id'] : $status['order_id'],
            'midtrans_order_id' => $status['order_id'],
            'amount' => $received_amount,
            'transaction_status' => $transaction_status,
            'status_code' => isset($status['status_code']) ? (string) $status['status_code'] : '',
            'fraud_status' => isset($status['fraud_status']) ? $status['fraud_status'] : '',
            'payment_date' => date('Y-m-d'),
            'details' => 'Midtrans ' . $transaction_status,
            'is_paid' => $is_refund
                ? ($remaining_paid_amount > 0 ? 1 : 0)
                : ($is_paid ? 1 : ($previously_paid ? 1 : 0)),
            'status_source' => $source,
            'midtrans_response' => $safe_status,
        ));
        if ($is_refund) {
            $payment_details['refund_amount'] = $refund_amount;
            $payment_details['remaining_paid_amount'] = $remaining_paid_amount;
        }

        $sale_update = array(
            'online_payment_details' => json_encode($payment_details, JSON_UNESCAPED_SLASHES),
        );

        if ($is_paid) {
            $sale_update['del_status'] = 'Live';
            $sale_update['paid_amount'] = (float) $sale->total_payable;
            $sale_update['due_amount'] = 0;
            $sale_update['status'] = 'Paid';
        } elseif ($is_refund && $previously_paid) {
            $sale_update['paid_amount'] = $remaining_paid_amount;
            $sale_update['due_amount'] = 0;
            if ($transaction_status === 'partial_refund' && $remaining_paid_amount > 0) {
                $sale_update['status'] = 'Partially Refunded';
            } elseif ($transaction_status === 'chargeback') {
                $sale_update['status'] = 'Chargeback';
            } else {
                $sale_update['status'] = 'Refunded';
            }
        } elseif (!$previously_paid) {
            if ($transaction_status === 'pending') {
                $sale_update['status'] = 'Payment Pending';
            } elseif (in_array($transaction_status, array('deny', 'cancel', 'expire', 'failure'), true)) {
                $sale_update['status'] = 'Payment ' . ucfirst($transaction_status);
            }
        }

        $this->CI->db->trans_start();
        $this->CI->db->where('id', $sale->id)->update('tbl_kitchen_sales', $sale_update);

        if ($is_paid) {
            $this->CI->db
                ->where('sales_id', $sale->id)
                ->update('tbl_kitchen_sales_details', array('del_status' => 'Live'));

            if (!$previously_paid) {
                $this->CI->db->insert('tbl_notifications', array(
                    'notification' => 'Online order paid via Midtrans, Order Number: ' . $sale->sale_no,
                    'sale_id' => $sale->id,
                    'waiter_id' => $sale->waiter_id,
                    'outlet_id' => $sale->outlet_id,
                ));
            }
        }
        $this->CI->db->trans_complete();

        if (!$this->CI->db->trans_status()) {
            return $this->failure('Gagal memperbarui status pesanan.', 500);
        }

        $this->updateMidtransLogByOrder($status['order_id'], $status);

        return array(
            'success' => true,
            'paid' => $is_refund
                ? $remaining_paid_amount > 0
                : ($is_paid || $previously_paid),
            'pending' => !$is_paid && $transaction_status === 'pending',
            'transaction_status' => $transaction_status,
            'http_code' => 200,
        );
    }

    public static function isSuccessfulStatus($status)
    {
        $transaction_status = isset($status['transaction_status'])
            ? strtolower((string) $status['transaction_status'])
            : '';
        $status_code = isset($status['status_code']) ? (string) $status['status_code'] : '';
        $fraud_status = isset($status['fraud_status'])
            ? strtolower((string) $status['fraud_status'])
            : '';

        if ($status_code !== '200') {
            return false;
        }
        if ($transaction_status === 'settlement') {
            return $fraud_status === '' || $fraud_status === 'accept';
        }

        return $transaction_status === 'capture' && $fraud_status === 'accept';
    }

    protected function paymentIsPaid($json)
    {
        $details = $this->decodePaymentDetails($json);
        if (array_key_exists('is_paid', $details)) {
            return (int) $details['is_paid'] === 1;
        }

        return self::isSuccessfulStatus($details);
    }

    protected function paymentStatus($details)
    {
        return isset($details['transaction_status'])
            ? strtolower((string) $details['transaction_status'])
            : '';
    }

    protected function saleIdFromMidtransOrder($order_id)
    {
        if (preg_match('/^POS-([0-9]+)-[A-Za-z0-9._~-]+-[0-9]+$/', (string) $order_id, $matches)) {
            return (int) $matches[1];
        }
        return 0;
    }

    protected function updatePaymentDetails($sale_id, $details)
    {
        return $this->CI->db
            ->where('id', (int) $sale_id)
            ->update('tbl_kitchen_sales', array(
                'online_payment_details' => json_encode($details, JSON_UNESCAPED_SLASHES),
            ));
    }

    protected function decodePaymentDetails($json)
    {
        if (is_array($json)) {
            return $json;
        }
        $decoded = json_decode((string) $json, true);
        return is_array($decoded) ? $decoded : array();
    }

    protected function removeEmptyValues($values)
    {
        foreach ($values as $key => $value) {
            if (is_array($value)) {
                $value = $this->removeEmptyValues($value);
                if (empty($value)) {
                    unset($values[$key]);
                } else {
                    $values[$key] = $value;
                }
            } elseif ($value === '' || $value === null) {
                unset($values[$key]);
            }
        }
        return $values;
    }

    protected function request($method, $url, $payload = null, $extra_headers = array())
    {
        $headers = array(
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Basic ' . base64_encode($this->config['server_key'] . ':'),
        );
        $headers = array_merge($headers, $extra_headers);

        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_CONNECTTIMEOUT => max(1, (int) $this->config['connect_timeout']),
            CURLOPT_TIMEOUT => max(1, (int) $this->config['timeout']),
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ));
        if ($payload !== null) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_SLASHES));
        }

        $raw_body = curl_exec($curl);
        $curl_error = curl_error($curl);
        $http_code = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($raw_body === false) {
            return $this->failure('Koneksi ke Midtrans gagal: ' . $curl_error, 502);
        }

        $body = json_decode($raw_body, true);
        if ($http_code < 200 || $http_code >= 300) {
            $message = is_array($body) && !empty($body['status_message'])
                ? $body['status_message']
                : 'Midtrans mengembalikan HTTP ' . $http_code . '.';
            return $this->failure($message, $http_code ?: 502, $body);
        }

        if (!is_array($body)) {
            return $this->failure('Respons Midtrans bukan JSON yang valid.', 502);
        }

        return array(
            'success' => true,
            'body' => $body,
            'http_code' => $http_code,
        );
    }

    protected function acquireLock($lock_name)
    {
        $row = $this->CI->db
            ->query('SELECT GET_LOCK(?, 0) AS acquired', array(substr($lock_name, 0, 64)))
            ->row();
        return $row && (int) $row->acquired === 1;
    }

    protected function releaseLock($lock_name)
    {
        $this->CI->db->query('SELECT RELEASE_LOCK(?)', array(substr($lock_name, 0, 64)));
    }

    protected function failure($message, $http_code, $body = null)
    {
        return array(
            'success' => false,
            'error' => $message,
            'body' => $body,
            'http_code' => (int) $http_code,
        );
    }

    protected function recordMidtransLog(
        $sale,
        $order_id,
        $status,
        $attempt,
        $request_payload = null,
        $response_payload = null,
        $last_error = null
    ) {
        if (!$this->CI->db->table_exists('tbl_integration_logs')) {
            return false;
        }

        $existing = $this->CI->db
            ->where('provider', 'midtrans')
            ->where('entity_type', 'kitchen_sale')
            ->where('entity_id', (int) $sale->id)
            ->get('tbl_integration_logs')
            ->row();

        $data = array(
            'reference' => substr((string) $sale->sale_no, 0, 100),
            'external_id' => substr((string) $order_id, 0, 100),
            'status' => substr((string) $status, 0, 30),
            'attempts' => max(1, (int) $attempt),
            'last_error' => $last_error,
            'updated_at' => date('Y-m-d H:i:s'),
        );
        if ($request_payload !== null) {
            $data['request_payload'] = json_encode(
                $request_payload,
                JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            );
        }
        if ($response_payload !== null) {
            $data['response_payload'] = json_encode(
                $response_payload,
                JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            );
        }

        if ($existing) {
            return $this->CI->db
                ->where('id', $existing->id)
                ->update('tbl_integration_logs', $data);
        }

        $data['provider'] = 'midtrans';
        $data['entity_type'] = 'kitchen_sale';
        $data['entity_id'] = (int) $sale->id;
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->CI->db->insert('tbl_integration_logs', $data);
    }

    protected function updateMidtransLogByOrder($order_id, $status)
    {
        if (!$this->CI->db->table_exists('tbl_integration_logs')) {
            return false;
        }

        $log = $this->CI->db
            ->where('provider', 'midtrans')
            ->where('entity_type', 'kitchen_sale')
            ->where('external_id', (string) $order_id)
            ->get('tbl_integration_logs')
            ->row();
        if (!$log) {
            return false;
        }

        $safe_status = $status;
        unset($safe_status['signature_key']);
        return $this->CI->db
            ->where('id', $log->id)
            ->update('tbl_integration_logs', array(
                'status' => substr(strtolower((string) $status['transaction_status']), 0, 30),
                'last_error' => null,
                'response_payload' => json_encode(
                    $safe_status,
                    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
                ),
                'updated_at' => date('Y-m-d H:i:s'),
            ));
    }
}
