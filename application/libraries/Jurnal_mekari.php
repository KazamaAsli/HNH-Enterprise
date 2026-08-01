<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Mekari Jurnal sales invoice and receive-payment synchronization.
 *
 * A local integration log makes the workflow retryable. The invoice ID is
 * stored before a receive-payment request is attempted, so a payment failure
 * never causes the invoice to be created twice on retry.
 */
class Jurnal_mekari
{
    protected $CI;
    protected $config;
    protected $table = 'tbl_integration_logs';
    protected $generic_entity_types = array(
        'purchase',
        'expense',
        'supplier_payment',
        'customer_due_receive',
        'waste',
        'inventory_adjustment',
        'production',
        'sale_refund',
    );

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->config->load('integrations');
        $this->config = (array) $this->CI->config->item('jurnal_mekari');
    }

    public function isEnabled()
    {
        return !empty($this->config['enabled'])
            && !empty($this->config['company_id'])
            && !empty($this->config['client_id'])
            && !empty($this->config['client_secret'])
            && !empty($this->config['base_url']);
    }

    /**
     * Read-only HMAC credential and connectivity check.
     */
    public function testConnection()
    {
        if (!$this->isEnabled()) {
            return $this->failure('Mekari Jurnal belum dikonfigurasi lengkap atau belum diaktifkan.');
        }

        $result = $this->request(
            'GET',
            '/public/jurnal/api/v1/sales_invoices',
            null,
            null
        );
        if (!empty($result['success'])) {
            return array(
                'success' => true,
                'message' => 'Credential HMAC diterima oleh API Mekari Jurnal.',
                'http_code' => (int) $result['http_code'],
            );
        }
        return $result;
    }

    public function syncSale($sale_id)
    {
        if (!$this->isEnabled()) {
            return $this->failure('Sinkronisasi Mekari Jurnal belum dikonfigurasi.');
        }
        if (!$this->CI->db->table_exists($this->table)) {
            return $this->failure(
                'Tabel tbl_integration_logs belum tersedia. Jalankan migrasi integrasi terlebih dahulu.'
            );
        }

        $lock_name = 'codecayon:jurnal:' . (int) $sale_id;
        if (!$this->acquireLock($lock_name)) {
            return $this->failure('Sinkronisasi Jurnal untuk penjualan ini sedang diproses.', true);
        }

        try {
            return $this->syncSaleLocked($sale_id);
        } finally {
            $this->releaseLock($lock_name);
        }
    }

    /**
     * Store an accounting event in the same database transaction as its source
     * record. No HTTP request is made here; a CLI worker or the admin action
     * processes the event after the local transaction commits.
     */
    public function enqueueEntity(
        $entity_type,
        $entity_id,
        $company_id,
        $outlet_id = 0,
        $requeue_existing = true
    )
    {
        $entity_type = trim((string) $entity_type);
        $entity_id = (int) $entity_id;
        $company_id = (int) $company_id;

        if (!$this->isEnabled()) {
            return array('success' => true, 'skipped' => true, 'message' => 'Jurnal tidak aktif.');
        }
        if ($company_id !== (int) $this->config['company_id']) {
            return array(
                'success' => true,
                'skipped' => true,
                'message' => 'Perusahaan tidak memakai credential Jurnal ini.',
            );
        }
        if (!$this->isSupportedEntity($entity_type) || $entity_id < 1) {
            return $this->failure('Jenis atau ID transaksi Jurnal tidak valid.');
        }
        if (!$this->CI->db->table_exists($this->table)) {
            return $this->failure(
                'Tabel tbl_integration_logs belum tersedia. Jalankan migrasi integrasi terlebih dahulu.'
            );
        }

        $reference = $this->buildEntityReference($entity_type, $entity_id, $company_id);
        $existing = $this->getEntityLog($entity_type, $entity_id);
        $now = date('Y-m-d H:i:s');

        if ($existing) {
            if (!$requeue_existing) {
                return array(
                    'success' => true,
                    'already_queued' => true,
                    'log_id' => (int) $existing->id,
                );
            }
            $status = (string) $existing->status === 'processing'
                ? 'processing'
                : 'pending';
            $updated = $this->CI->db
                ->where('id', (int) $existing->id)
                ->update($this->table, array(
                    'reference' => $reference,
                    'status' => $status,
                    'last_error' => null,
                    'updated_at' => $now,
                ));
            return $updated
                ? array('success' => true, 'queued' => true, 'log_id' => (int) $existing->id)
                : $this->failure('Gagal memperbarui antrean Jurnal.');
        }

        $inserted = $this->CI->db->insert($this->table, array(
            'provider' => 'jurnal_mekari',
            'entity_type' => $entity_type,
            'entity_id' => $entity_id,
            'reference' => $reference,
            'status' => 'pending',
            'attempts' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ));
        if (!$inserted) {
            return $this->failure('Gagal menambahkan transaksi ke antrean Jurnal.');
        }

        return array(
            'success' => true,
            'queued' => true,
            'log_id' => (int) $this->CI->db->insert_id(),
            'outlet_id' => (int) $outlet_id,
        );
    }

    /**
     * Queue every active accounting transaction for the configured company.
     *
     * Existing outbox rows are preserved so a backfill never reopens a synced
     * or manual-review item. New/edited transactions still use enqueueEntity()
     * with its default requeue behavior from their controller transaction.
     */
    public function enqueueAllActiveTransactions($batch_size = 500)
    {
        if (!$this->isEnabled()) {
            return $this->failure('Sinkronisasi Mekari Jurnal belum dikonfigurasi.');
        }
        if (!$this->CI->db->table_exists($this->table)) {
            return $this->failure('Tabel tbl_integration_logs belum tersedia.');
        }

        $batch_size = max(1, min(1000, (int) $batch_size));
        $company_id = (int) $this->config['company_id'];
        $sources = array(
            'sale' => array(
                'table' => 'tbl_sales',
                'direct_company' => true,
                'conditions' => array('t.order_status' => 3),
            ),
            'purchase' => array('table' => 'tbl_purchase'),
            'expense' => array('table' => 'tbl_expenses'),
            'supplier_payment' => array('table' => 'tbl_supplier_payments'),
            'customer_due_receive' => array(
                'table' => 'tbl_customer_due_receives',
                'direct_company' => true,
            ),
            'waste' => array('table' => 'tbl_wastes'),
            'inventory_adjustment' => array('table' => 'tbl_inventory_adjustment'),
            'production' => array(
                'table' => 'tbl_production',
                'conditions' => array('t.status' => 1),
            ),
            'sale_refund' => array(
                'table' => 'tbl_sales',
                'direct_company' => true,
                'conditions' => array('t.total_refund >' => 0),
            ),
        );

        $queued = 0;
        $skipped = 0;
        $failed = 0;
        $by_type = array();

        foreach ($sources as $entity_type => $source) {
            $last_id = 0;
            $by_type[$entity_type] = array('queued' => 0, 'skipped' => 0, 'failed' => 0);
            do {
                $query = $this->CI->db
                    ->select(
                        't.id, t.outlet_id'
                        . (!empty($source['direct_company'])
                            ? ', t.company_id'
                            : ', o.company_id')
                    )
                    ->from($source['table'] . ' t');
                if (empty($source['direct_company'])) {
                    $query->join('tbl_outlets o', 'o.id = t.outlet_id', 'left');
                    $query->where('o.company_id', $company_id);
                } else {
                    $query->where('t.company_id', $company_id);
                }
                $query
                    ->where('t.del_status', 'Live')
                    ->where('t.id >', $last_id);
                foreach (isset($source['conditions']) ? $source['conditions'] : array()
                    as $field => $value) {
                    $query->where($field, $value);
                }
                $rows = $query
                    ->order_by('t.id', 'ASC')
                    ->limit($batch_size)
                    ->get()
                    ->result();

                foreach ($rows as $row) {
                    $last_id = (int) $row->id;
                    $result = $this->enqueueEntity(
                        $entity_type,
                        $row->id,
                        $row->company_id,
                        $row->outlet_id,
                        false
                    );
                    if (!empty($result['queued'])) {
                        $queued++;
                        $by_type[$entity_type]['queued']++;
                    } elseif (!empty($result['success'])) {
                        $skipped++;
                        $by_type[$entity_type]['skipped']++;
                    } else {
                        $failed++;
                        $by_type[$entity_type]['failed']++;
                    }
                }
            } while (count($rows) === $batch_size);
        }

        return array(
            'success' => $failed === 0,
            'queued' => $queued,
            'skipped' => $skipped,
            'failed' => $failed,
            'by_type' => $by_type,
            'message' => 'Seluruh transaksi aktif sudah diperiksa dan dimasukkan ke antrean.',
        );
    }

    public function syncEntity($entity_type, $entity_id)
    {
        $entity_type = trim((string) $entity_type);
        if ($entity_type === 'sale') {
            return $this->syncSale($entity_id);
        }
        if (!$this->isEnabled()) {
            return $this->failure('Sinkronisasi Mekari Jurnal belum dikonfigurasi.');
        }
        if (!$this->isSupportedEntity($entity_type) || (int) $entity_id < 1) {
            return $this->failure('Jenis atau ID transaksi Jurnal tidak valid.');
        }
        if (!$this->CI->db->table_exists($this->table)) {
            return $this->failure('Tabel tbl_integration_logs belum tersedia.');
        }

        $lock_name = 'codecayon:jurnal:' . $entity_type . ':' . (int) $entity_id;
        if (!$this->acquireLock($lock_name)) {
            return $this->failure('Transaksi Jurnal sedang diproses.', true);
        }

        try {
            return $this->syncGenericEntityLocked($entity_type, (int) $entity_id);
        } finally {
            $this->releaseLock($lock_name);
        }
    }

    public function processPending($limit = 50)
    {
        if (!$this->CI->db->table_exists($this->table)) {
            return $this->failure('Tabel tbl_integration_logs belum tersedia.');
        }

        $limit = max(1, min(500, (int) $limit));
        $logs = $this->CI->db
            ->select('entity_type, entity_id')
            ->where('provider', 'jurnal_mekari')
            ->group_start()
                ->where_in('status', array('pending', 'error', 'invoice_created'))
                ->or_group_start()
                    ->where('status', 'processing')
                    ->where('updated_at <', date('Y-m-d H:i:s', time() - 600))
                ->group_end()
            ->group_end()
            ->order_by('updated_at', 'ASC')
            ->limit($limit)
            ->get($this->table)
            ->result();

        $results = array();
        $succeeded = 0;
        $failed = 0;
        foreach ($logs as $log) {
            $key = (string) $log->entity_type . ':' . (string) $log->entity_id;
            $results[$key] = $this->syncEntity($log->entity_type, $log->entity_id);
            if (!empty($results[$key]['success'])) {
                $succeeded++;
            } else {
                $failed++;
            }
        }

        return array(
            'success' => $failed === 0,
            'processed' => count($results),
            'succeeded' => $succeeded,
            'failed' => $failed,
            'results' => $results,
        );
    }

    public function getQueueSummary()
    {
        if (!$this->CI->db->table_exists($this->table)) {
            return array();
        }

        $rows = $this->CI->db
            ->select('entity_type, status, COUNT(*) AS total', false)
            ->where('provider', 'jurnal_mekari')
            ->group_by(array('entity_type', 'status'))
            ->order_by('entity_type', 'ASC')
            ->get($this->table)
            ->result();

        $summary = array();
        foreach ($rows as $row) {
            if (!isset($summary[$row->entity_type])) {
                $summary[$row->entity_type] = array();
            }
            $summary[$row->entity_type][$row->status] = (int) $row->total;
        }
        return $summary;
    }

    protected function syncGenericEntityLocked($entity_type, $entity_id)
    {
        $log = $this->getEntityLog($entity_type, $entity_id);
        if (!$log) {
            $company_id = $this->entityCompanyId($entity_type, $entity_id);
            $queued = $this->enqueueEntity($entity_type, $entity_id, $company_id);
            if (empty($queued['success'])) {
                return $queued;
            }
            $log = $this->getEntityLog($entity_type, $entity_id);
        }
        if (!$log) {
            return $this->failure('Log antrean Jurnal tidak ditemukan.');
        }

        $event = $this->buildAccountingEvent($entity_type, $entity_id);
        if (!empty($event['skipped'])) {
            $this->updateLog($log->id, array(
                'status' => 'skipped',
                'last_error' => null,
            ));
            return $event;
        }
        if (empty($event['success'])) {
            $this->updateLog($log->id, array(
                'status' => 'error',
                'last_error' => isset($event['error']) ? $event['error'] : null,
            ));
            return $event;
        }

        if ((int) $event['company_id'] !== (int) $this->config['company_id']) {
            $this->updateLog($log->id, array('status' => 'skipped', 'last_error' => null));
            return array(
                'success' => true,
                'skipped' => true,
                'message' => 'Transaksi bukan milik perusahaan yang dipetakan ke Jurnal.',
            );
        }

        $payload = $event['payload'];
        $payload_hash = hash('sha256', $this->encode($payload));
        $previous_meta = $this->decode($log->request_payload);
        if ((string) $log->status === 'synced'
            && !empty($previous_meta['sync_meta']['payload_hash'])
            && hash_equals((string) $previous_meta['sync_meta']['payload_hash'], $payload_hash)) {
            return array(
                'success' => true,
                'already_synced' => true,
                'external_id' => (string) $log->external_id,
            );
        }
        if (!empty($log->external_id)
            && !empty($previous_meta['sync_meta']['payload_hash'])
            && !hash_equals((string) $previous_meta['sync_meta']['payload_hash'], $payload_hash)) {
            $error = 'Nilai transaksi berubah setelah journal entry dibuat; '
                . 'buat reversal lalu sinkronkan ulang atau rekonsiliasi manual.';
            $this->updateLog($log->id, array(
                'status' => 'manual_review',
                'last_error' => $error,
            ));
            return $this->failure($error);
        }

        $attempts = (int) $log->attempts + 1;
        $this->updateLog($log->id, array(
            'status' => 'processing',
            'attempts' => $attempts,
            'last_error' => null,
        ));

        $path = '/public/jurnal/api/v1/journal_entries';
        $method = 'POST';
        $idempotency_key = hash(
            'sha256',
            'jurnal|' . $entity_type . '|' . $entity_id . '|' . $payload_hash
        );
        $response = $this->request($method, $path, $payload, $idempotency_key);
        $request_meta = array(
            'sync_meta' => array(
                'payload_hash' => $payload_hash,
                'transaction_no' => $event['transaction_no'],
                'debit_total' => $event['debit_total'],
                'credit_total' => $event['credit_total'],
                'account_lines' => $this->sanitizeAccountingLines(
                    $payload['journal_entry']['transaction_account_lines_attributes']
                ),
            ),
        );

        if (empty($response['success'])) {
            $this->updateLog($log->id, array(
                'status' => 'error',
                'last_error' => $response['error'],
                'request_payload' => $this->encode($request_meta),
                'response_payload' => $this->encode($this->responseSummary($response)),
            ));
            return $response;
        }

        $external_id = !empty($log->external_id)
            ? (string) $log->external_id
            : $this->extractId($response['body'], 'journal_entry');
        if ($external_id === null || $external_id === '') {
            $error = 'Mekari Jurnal tidak mengembalikan ID journal entry.';
            $this->updateLog($log->id, array(
                'status' => 'error',
                'last_error' => $error,
                'request_payload' => $this->encode($request_meta),
                'response_payload' => $this->encode($this->responseSummary($response)),
            ));
            return $this->failure($error);
        }

        $this->updateLog($log->id, array(
            'external_id' => (string) $external_id,
            'status' => 'synced',
            'last_error' => null,
            'request_payload' => $this->encode($request_meta),
            'response_payload' => $this->encode(array(
                'http_code' => (int) $response['http_code'],
                'external_id' => (string) $external_id,
            )),
        ));

        return array(
            'success' => true,
            'external_id' => (string) $external_id,
            'entity_type' => $entity_type,
            'entity_id' => $entity_id,
        );
    }

    protected function buildAccountingEvent($entity_type, $entity_id)
    {
        if (substr($entity_type, -5) === '_void') {
            return $this->buildVoidAccountingEvent(substr($entity_type, 0, -5), $entity_id);
        }

        switch ($entity_type) {
            case 'purchase':
                return $this->buildPurchaseEvent($entity_id);
            case 'expense':
                return $this->buildExpenseEvent($entity_id);
            case 'supplier_payment':
                return $this->buildSupplierPaymentEvent($entity_id);
            case 'customer_due_receive':
                return $this->buildCustomerDueReceiveEvent($entity_id);
            case 'waste':
                return $this->buildWasteEvent($entity_id);
            case 'inventory_adjustment':
                return $this->buildInventoryAdjustmentEvent($entity_id);
            case 'production':
                return $this->buildProductionEvent($entity_id);
            case 'sale_refund':
                return $this->buildSaleRefundEvent($entity_id);
        }
        return $this->failure('Jenis transaksi Jurnal belum didukung.');
    }

    protected function buildPurchaseEvent($entity_id, $allow_deleted = false)
    {
        $row = $this->CI->db
            ->select('p.*, s.name AS supplier_name, o.company_id')
            ->from('tbl_purchase p')
            ->join('tbl_suppliers s', 's.id = p.supplier_id', 'left')
            ->join('tbl_outlets o', 'o.id = p.outlet_id', 'left')
            ->where('p.id', (int) $entity_id)
            ->get()
            ->row();
        $invalid = $this->validateAccountingRow($row, $allow_deleted, 'Pembelian');
        if ($invalid) {
            return $invalid;
        }

        $amount = round(max(0, (float) $row->grand_total), 2);
        $paid = round(min($amount, max(0, (float) $row->paid)), 2);
        $due = round($amount - $paid, 2);
        if ($amount <= 0) {
            return $this->skipped('Nilai pembelian nol.');
        }

        $description = 'Pembelian ' . (string) $row->reference_no;
        if (trim((string) $row->supplier_name) !== '') {
            $description .= ' - ' . trim((string) $row->supplier_name);
        }
        $lines = array(
            $this->debitLine($this->config['inventory_account_name'], $amount, $description),
        );
        if ($paid > 0) {
            $lines[] = $this->creditLine(
                $this->paymentAccountName($row->payment_id, 'purchase'),
                $paid,
                'Pembayaran tunai ' . $description
            );
        }
        if ($due > 0) {
            $lines[] = $this->creditLine(
                $this->config['accounts_payable_name'],
                $due,
                'Hutang supplier ' . $description
            );
        }

        return $this->journalEvent(
            'purchase',
            $row->id,
            $row->company_id,
            $row->date,
            $description,
            $lines
        );
    }

    protected function buildExpenseEvent($entity_id, $allow_deleted = false)
    {
        $row = $this->CI->db
            ->select('e.*, c.name AS category_name, o.company_id')
            ->from('tbl_expenses e')
            ->join('tbl_expense_items c', 'c.id = e.category_id', 'left')
            ->join('tbl_outlets o', 'o.id = e.outlet_id', 'left')
            ->where('e.id', (int) $entity_id)
            ->get()
            ->row();
        $invalid = $this->validateAccountingRow($row, $allow_deleted, 'Expense');
        if ($invalid) {
            return $invalid;
        }

        $amount = round(max(0, (float) $row->amount), 2);
        if ($amount <= 0) {
            return $this->skipped('Nilai expense nol.');
        }
        $description = 'Expense ' . trim((string) $row->category_name) . ' #' . (int) $row->id;
        $lines = array(
            $this->debitLine(
                $this->expenseAccountName($row->category_id),
                $amount,
                $description
            ),
            $this->creditLine(
                $this->paymentAccountName($row->payment_id, 'expense'),
                $amount,
                $description
            ),
        );
        return $this->journalEvent(
            'expense',
            $row->id,
            $row->company_id,
            $row->date,
            $description,
            $lines
        );
    }

    protected function buildSupplierPaymentEvent($entity_id, $allow_deleted = false)
    {
        $row = $this->CI->db
            ->select('p.*, s.name AS supplier_name, o.company_id')
            ->from('tbl_supplier_payments p')
            ->join('tbl_suppliers s', 's.id = p.supplier_id', 'left')
            ->join('tbl_outlets o', 'o.id = p.outlet_id', 'left')
            ->where('p.id', (int) $entity_id)
            ->get()
            ->row();
        $invalid = $this->validateAccountingRow($row, $allow_deleted, 'Pembayaran supplier');
        if ($invalid) {
            return $invalid;
        }

        $amount = round(max(0, (float) $row->amount), 2);
        if ($amount <= 0) {
            return $this->skipped('Nilai pembayaran supplier nol.');
        }
        $description = 'Pembayaran supplier ' . trim((string) $row->supplier_name)
            . ' #' . (int) $row->id;
        $lines = array(
            $this->debitLine($this->config['accounts_payable_name'], $amount, $description),
            $this->creditLine(
                $this->paymentAccountName($row->payment_id, 'supplier_payment'),
                $amount,
                $description
            ),
        );
        return $this->journalEvent(
            'supplier_payment',
            $row->id,
            $row->company_id,
            $row->date,
            $description,
            $lines
        );
    }

    protected function buildCustomerDueReceiveEvent($entity_id, $allow_deleted = false)
    {
        $row = $this->CI->db
            ->select('r.*, c.name AS customer_name')
            ->from('tbl_customer_due_receives r')
            ->join('tbl_customers c', 'c.id = r.customer_id', 'left')
            ->where('r.id', (int) $entity_id)
            ->get()
            ->row();
        $invalid = $this->validateAccountingRow($row, $allow_deleted, 'Penerimaan piutang');
        if ($invalid) {
            return $invalid;
        }

        $amount = round(max(0, (float) $row->amount), 2);
        if ($amount <= 0) {
            return $this->skipped('Nilai penerimaan piutang nol.');
        }
        $description = 'Penerimaan piutang ' . trim((string) $row->customer_name)
            . ' ' . trim((string) $row->reference_no);
        $lines = array(
            $this->debitLine(
                $this->paymentAccountName($row->payment_id, 'customer_due_receive'),
                $amount,
                $description
            ),
            $this->creditLine($this->config['accounts_receivable_name'], $amount, $description),
        );
        return $this->journalEvent(
            'customer_due_receive',
            $row->id,
            $row->company_id,
            $row->only_date,
            $description,
            $lines
        );
    }

    protected function buildWasteEvent($entity_id, $allow_deleted = false)
    {
        $row = $this->CI->db
            ->select('w.*, o.company_id')
            ->from('tbl_wastes w')
            ->join('tbl_outlets o', 'o.id = w.outlet_id', 'left')
            ->where('w.id', (int) $entity_id)
            ->get()
            ->row();
        $invalid = $this->validateAccountingRow($row, $allow_deleted, 'Waste');
        if ($invalid) {
            return $invalid;
        }

        $amount = round(max(0, (float) $row->total_loss), 2);
        if ($amount <= 0) {
            return $this->skipped('Nilai waste nol.');
        }
        $description = 'Waste persediaan ' . trim((string) $row->reference_no);
        $lines = array(
            $this->debitLine($this->config['waste_account_name'], $amount, $description),
            $this->creditLine($this->config['inventory_account_name'], $amount, $description),
        );
        return $this->journalEvent(
            'waste',
            $row->id,
            $row->company_id,
            $row->date,
            $description,
            $lines
        );
    }

    protected function buildInventoryAdjustmentEvent($entity_id, $allow_deleted = false)
    {
        $row = $this->CI->db
            ->select('a.*, o.company_id')
            ->from('tbl_inventory_adjustment a')
            ->join('tbl_outlets o', 'o.id = a.outlet_id', 'left')
            ->where('a.id', (int) $entity_id)
            ->get()
            ->row();
        $invalid = $this->validateAccountingRow($row, $allow_deleted, 'Penyesuaian persediaan');
        if ($invalid) {
            return $invalid;
        }

        $items_query = $this->CI->db
            ->select('d.consumption_amount, d.consumption_status, i.consumption_unit_cost')
            ->from('tbl_inventory_adjustment_ingredients d')
            ->join('tbl_ingredients i', 'i.id = d.ingredient_id', 'left')
            ->where('d.inventory_adjustment_id', (int) $entity_id);
        if (!$allow_deleted) {
            $items_query->where('d.del_status', 'Live');
        }
        $items = $items_query->get()->result();
        $plus = 0.0;
        $minus = 0.0;
        foreach ($items as $item) {
            $value = max(0, (float) $item->consumption_amount)
                * max(0, (float) $item->consumption_unit_cost);
            if ((string) $item->consumption_status === 'Plus') {
                $plus += $value;
            } elseif ((string) $item->consumption_status === 'Minus') {
                $minus += $value;
            }
        }
        $plus = round($plus, 2);
        $minus = round($minus, 2);
        if ($plus <= 0 && $minus <= 0) {
            return $this->skipped(
                'Penyesuaian persediaan tidak memiliki valuasi. Isi consumption unit cost terlebih dahulu.'
            );
        }

        $description = 'Penyesuaian persediaan ' . trim((string) $row->reference_no);
        $lines = array();
        if ($plus > 0) {
            $lines[] = $this->debitLine($this->config['inventory_account_name'], $plus, $description);
            $lines[] = $this->creditLine(
                $this->config['inventory_adjustment_gain_name'],
                $plus,
                $description
            );
        }
        if ($minus > 0) {
            $lines[] = $this->debitLine(
                $this->config['inventory_adjustment_loss_name'],
                $minus,
                $description
            );
            $lines[] = $this->creditLine(
                $this->config['inventory_account_name'],
                $minus,
                $description
            );
        }
        return $this->journalEvent(
            'inventory_adjustment',
            $row->id,
            $row->company_id,
            $row->date,
            $description,
            $lines
        );
    }

    protected function buildProductionEvent($entity_id, $allow_deleted = false)
    {
        $row = $this->CI->db
            ->select('p.*, o.company_id')
            ->from('tbl_production p')
            ->join('tbl_outlets o', 'o.id = p.outlet_id', 'left')
            ->where('p.id', (int) $entity_id)
            ->get()
            ->row();
        $invalid = $this->validateAccountingRow($row, $allow_deleted, 'Produksi');
        if ($invalid) {
            return $invalid;
        }
        if (!$allow_deleted && (int) $row->status !== 1) {
            return $this->skipped('Produksi masih draft.');
        }

        $items_query = $this->CI->db
            ->select(
                'SUM(d.quantity_amount * i.consumption_unit_cost) AS total_value',
                false
            )
            ->from('tbl_production_ingredients d')
            ->join('tbl_ingredients i', 'i.id = d.ingredient_id', 'left')
            ->where('d.production_id', (int) $entity_id);
        if (!$allow_deleted) {
            $items_query->where('d.del_status', 'Live');
        }
        $valuation = $items_query->get()->row();
        $amount = $valuation && isset($valuation->total_value)
            ? round(max(0, (float) $valuation->total_value), 2)
            : 0.0;

        if ($amount <= 0) {
            $consumption_query = $this->CI->db
                ->select(
                    'SUM(c.consumption * '
                    . 'COALESCE(NULLIF(c.cost, 0), i.consumption_unit_cost)) AS total_value',
                    false
                )
                ->from('tbl_sale_consumptions_of_menus c')
                ->join('tbl_ingredients i', 'i.id = c.ingredient_id', 'left')
                ->where('c.production_id', (int) $entity_id);
            if (!$allow_deleted) {
                $consumption_query->where('c.del_status', 'Live');
            }
            $consumption = $consumption_query->get()->row();
            $amount = $consumption && isset($consumption->total_value)
                ? round(max(0, (float) $consumption->total_value), 2)
                : 0.0;
        }

        if ($amount <= 0) {
            return $this->skipped(
                'Produksi tidak memiliki valuasi. Isi consumption unit cost terlebih dahulu.'
            );
        }
        if (strcasecmp(
            trim((string) $this->config['production_inventory_account_name']),
            trim((string) $this->config['inventory_account_name'])
        ) === 0) {
            return $this->failure(
                'Akun persediaan bahan dan hasil produksi harus berbeda.'
            );
        }

        $description = 'Produksi persediaan ' . trim((string) $row->reference_no);
        $lines = array(
            $this->debitLine(
                $this->config['production_inventory_account_name'],
                $amount,
                $description
            ),
            $this->creditLine(
                $this->config['inventory_account_name'],
                $amount,
                $description
            ),
        );
        return $this->journalEvent(
            'production',
            $row->id,
            $row->company_id,
            $row->date,
            $description,
            $lines
        );
    }

    protected function buildSaleRefundEvent($entity_id, $allow_deleted = false)
    {
        $row = $this->CI->db
            ->where('id', (int) $entity_id)
            ->get('tbl_sales')
            ->row();
        $invalid = $this->validateAccountingRow($row, $allow_deleted, 'Refund penjualan');
        if ($invalid) {
            return $invalid;
        }

        $amount = round(max(0, (float) $row->total_refund), 2);
        if ($amount <= 0) {
            return $this->skipped('Nilai refund nol.');
        }
        $description = 'Refund penjualan ' . trim((string) $row->sale_no);
        $lines = array(
            $this->debitLine($this->config['sales_return_account_name'], $amount, $description),
            $this->creditLine(
                $this->paymentAccountName($row->refund_payment_id, 'sale_refund'),
                $amount,
                $description
            ),
        );
        return $this->journalEvent(
            'sale_refund',
            $row->id,
            $row->company_id,
            $row->refund_date_time,
            $description,
            $lines
        );
    }

    protected function buildVoidAccountingEvent($base_type, $entity_id)
    {
        if (!in_array($base_type, $this->generic_entity_types, true)
            || $base_type === 'sale_refund') {
            return $this->failure('Pembatalan transaksi ini belum didukung.');
        }

        $original = $this->getEntityLog($base_type, $entity_id);
        if (!$original || empty($original->external_id)) {
            return $this->skipped('Transaksi asal belum pernah tersinkron; reversal tidak diperlukan.');
        }

        $original_meta = $this->decode($original->request_payload);
        if (!empty($original_meta['sync_meta']['account_lines'])
            && is_array($original_meta['sync_meta']['account_lines'])) {
            $lines = $this->reverseAccountingLines(
                $original_meta['sync_meta']['account_lines']
            );
            return $this->journalEvent(
                $base_type . '_void',
                $entity_id,
                $this->entityCompanyId($base_type, $entity_id),
                date('Y-m-d'),
                'Reversal ' . str_replace('_', ' ', $base_type) . ' #' . (int) $entity_id,
                $lines
            );
        }

        switch ($base_type) {
            case 'purchase':
                $event = $this->buildPurchaseEvent($entity_id, true);
                break;
            case 'expense':
                $event = $this->buildExpenseEvent($entity_id, true);
                break;
            case 'supplier_payment':
                $event = $this->buildSupplierPaymentEvent($entity_id, true);
                break;
            case 'customer_due_receive':
                $event = $this->buildCustomerDueReceiveEvent($entity_id, true);
                break;
            case 'waste':
                $event = $this->buildWasteEvent($entity_id, true);
                break;
            case 'inventory_adjustment':
                $event = $this->buildInventoryAdjustmentEvent($entity_id, true);
                break;
            case 'production':
                $event = $this->buildProductionEvent($entity_id, true);
                break;
            default:
                return $this->failure('Pembatalan transaksi ini belum didukung.');
        }
        if (empty($event['success'])) {
            return $event;
        }

        $lines =& $event['payload']['journal_entry']['transaction_account_lines_attributes'];
        $lines = $this->reverseAccountingLines($lines);

        $event['payload']['journal_entry']['transaction_date'] = date('d-m-Y');
        $event['payload']['journal_entry']['transaction_no'] = $this->transactionNo(
            $base_type . '_void',
            $entity_id,
            $event['company_id']
        );
        $event['payload']['journal_entry']['memo'] = 'Reversal: '
            . $event['payload']['journal_entry']['memo'];
        $event['transaction_no'] = $event['payload']['journal_entry']['transaction_no'];
        return $event;
    }

    protected function journalEvent(
        $entity_type,
        $entity_id,
        $company_id,
        $date,
        $memo,
        $lines
    ) {
        $debit = 0.0;
        $credit = 0.0;
        foreach ($lines as $line) {
            $debit += isset($line['debit']) ? (float) $line['debit'] : 0;
            $credit += isset($line['credit']) ? (float) $line['credit'] : 0;
        }
        $debit = round($debit, 2);
        $credit = round($credit, 2);
        if ($debit <= 0 || abs($debit - $credit) > 0.009) {
            return $this->failure('Jurnal transaksi tidak seimbang.');
        }

        $transaction_no = $this->transactionNo($entity_type, $entity_id, $company_id);
        return array(
            'success' => true,
            'company_id' => (int) $company_id,
            'transaction_no' => $transaction_no,
            'debit_total' => $debit,
            'credit_total' => $credit,
            'payload' => self::makeJournalEntryPayload(
                $this->normalizeJournalDate($date),
                $transaction_no,
                $memo,
                $lines
            ),
        );
    }

    public static function makeJournalEntryPayload($date, $transaction_no, $memo, $lines)
    {
        return array(
            'journal_entry' => array(
                'transaction_date' => (string) $date,
                'transaction_no' => substr((string) $transaction_no, 0, 100),
                'memo' => substr((string) $memo, 0, 500),
                'transaction_account_lines_attributes' => array_values($lines),
            ),
        );
    }

    public static function decodeAccountMap($json)
    {
        $decoded = json_decode(trim((string) $json), true);
        return is_array($decoded) ? $decoded : array();
    }

    protected function debitLine($account_name, $amount, $description)
    {
        return array(
            'account_name' => substr(trim((string) $account_name), 0, 255),
            'debit' => round((float) $amount, 2),
            'description' => substr(trim((string) $description), 0, 255),
        );
    }

    protected function creditLine($account_name, $amount, $description)
    {
        return array(
            'account_name' => substr(trim((string) $account_name), 0, 255),
            'credit' => round((float) $amount, 2),
            'description' => substr(trim((string) $description), 0, 255),
        );
    }

    public static function resolvePaymentAccountName(
        $payment_account_map,
        $transaction_account_map,
        $payment_id,
        $entity_type,
        $default_account_name
    )
    {
        $map = self::decodeAccountMap($payment_account_map);
        $key = (string) (int) $payment_id;
        $account_name = self::accountNameFromMap($map, $key);
        if ($account_name !== '') {
            return $account_name;
        }

        $transaction_map = self::decodeAccountMap($transaction_account_map);
        $account_name = self::accountNameFromMap(
            $transaction_map,
            trim((string) $entity_type)
        );
        if ($account_name !== '') {
            return $account_name;
        }
        $account_name = self::accountNameFromMap($transaction_map, 'default');
        if ($account_name !== '') {
            return $account_name;
        }

        return trim((string) $default_account_name);
    }

    protected static function accountNameFromMap($map, $key)
    {
        if (!isset($map[$key])) {
            return '';
        }
        if (is_array($map[$key]) && !empty($map[$key]['account_name'])) {
            return trim((string) $map[$key]['account_name']);
        }
        if (is_string($map[$key]) && trim($map[$key]) !== '') {
            return trim($map[$key]);
        }
        return '';
    }

    protected function paymentAccountName($payment_id, $entity_type = '')
    {
        return self::resolvePaymentAccountName(
            isset($this->config['payment_account_map'])
                ? $this->config['payment_account_map']
                : '{}',
            isset($this->config['transaction_account_map'])
                ? $this->config['transaction_account_map']
                : '{}',
            $payment_id,
            $entity_type,
            isset($this->config['deposit_to_name'])
                ? $this->config['deposit_to_name']
                : ''
        );
    }

    protected function expenseAccountName($category_id)
    {
        $map = self::decodeAccountMap($this->config['expense_account_map']);
        $key = (string) (int) $category_id;
        if (isset($map[$key]) && is_string($map[$key]) && trim($map[$key]) !== '') {
            return trim($map[$key]);
        }
        return trim((string) $this->config['default_expense_account_name']);
    }

    protected function transactionNo($entity_type, $entity_id, $company_id)
    {
        $raw = $this->config['transaction_prefix']
            . '-' . (int) $company_id
            . '-' . strtoupper(str_replace('_', '-', (string) $entity_type))
            . '-' . (int) $entity_id;
        $value = preg_replace('/[^A-Za-z0-9._~-]/', '-', $raw);
        return substr(preg_replace('/-+/', '-', trim($value, '-')), 0, 100);
    }

    protected function validateAccountingRow($row, $allow_deleted, $label)
    {
        if (!$row) {
            return $this->failure($label . ' tidak ditemukan.');
        }
        if (!$allow_deleted && isset($row->del_status) && (string) $row->del_status !== 'Live') {
            return $this->skipped($label . ' sudah dihapus.');
        }
        return null;
    }

    protected function skipped($message)
    {
        return array(
            'success' => true,
            'skipped' => true,
            'message' => (string) $message,
            'http_code' => 200,
        );
    }

    protected function normalizeJournalDate($value)
    {
        $timestamp = strtotime((string) $value);
        return $timestamp ? date('d-m-Y', $timestamp) : date('d-m-Y');
    }

    protected function isSupportedEntity($entity_type)
    {
        if ($entity_type === 'sale') {
            return true;
        }
        if (in_array($entity_type, $this->generic_entity_types, true)) {
            return true;
        }
        if (substr($entity_type, -5) === '_void') {
            return in_array(substr($entity_type, 0, -5), $this->generic_entity_types, true);
        }
        return false;
    }

    protected function getEntityLog($entity_type, $entity_id)
    {
        return $this->CI->db
            ->where('provider', 'jurnal_mekari')
            ->where('entity_type', (string) $entity_type)
            ->where('entity_id', (int) $entity_id)
            ->get($this->table)
            ->row();
    }

    protected function buildEntityReference($entity_type, $entity_id, $company_id)
    {
        return $this->transactionNo($entity_type, $entity_id, $company_id);
    }

    protected function entityCompanyId($entity_type, $entity_id)
    {
        $table_map = array(
            'sale' => 'tbl_sales',
            'sale_refund' => 'tbl_sales',
            'purchase' => 'tbl_purchase',
            'expense' => 'tbl_expenses',
            'supplier_payment' => 'tbl_supplier_payments',
            'customer_due_receive' => 'tbl_customer_due_receives',
            'waste' => 'tbl_wastes',
            'inventory_adjustment' => 'tbl_inventory_adjustment',
            'production' => 'tbl_production',
        );
        $base_type = substr($entity_type, -5) === '_void'
            ? substr($entity_type, 0, -5)
            : $entity_type;
        if (!isset($table_map[$base_type])) {
            return 0;
        }
        $row = $this->CI->db
            ->where('id', (int) $entity_id)
            ->get($table_map[$base_type])
            ->row();
        if (!$row) {
            return 0;
        }
        if (isset($row->company_id) && (int) $row->company_id > 0) {
            return (int) $row->company_id;
        }
        if (!isset($row->outlet_id)) {
            return 0;
        }
        $outlet = $this->CI->db
            ->select('company_id')
            ->where('id', (int) $row->outlet_id)
            ->get('tbl_outlets')
            ->row();
        return $outlet ? (int) $outlet->company_id : 0;
    }

    protected function responseSummary($response)
    {
        return array(
            'success' => !empty($response['success']),
            'http_code' => isset($response['http_code']) ? (int) $response['http_code'] : 0,
            'error' => isset($response['error']) ? (string) $response['error'] : null,
        );
    }

    protected function sanitizeAccountingLines($lines)
    {
        $sanitized = array();
        foreach ((array) $lines as $line) {
            $item = array(
                'account_name' => isset($line['account_name'])
                    ? substr(trim((string) $line['account_name']), 0, 255)
                    : '',
            );
            if (isset($line['debit'])) {
                $item['debit'] = round((float) $line['debit'], 2);
            }
            if (isset($line['credit'])) {
                $item['credit'] = round((float) $line['credit'], 2);
            }
            $sanitized[] = $item;
        }
        return $sanitized;
    }

    protected function reverseAccountingLines($lines)
    {
        $reversed = array();
        foreach ((array) $lines as $line) {
            $item = array(
                'account_name' => isset($line['account_name'])
                    ? substr(trim((string) $line['account_name']), 0, 255)
                    : '',
                'description' => 'Reversal transaksi CODECAYON',
            );
            if (isset($line['debit'])) {
                $item['credit'] = round((float) $line['debit'], 2);
            }
            if (isset($line['credit'])) {
                $item['debit'] = round((float) $line['credit'], 2);
            }
            $reversed[] = $item;
        }
        return $reversed;
    }

    protected function syncSaleLocked($sale_id)
    {
        $sale = $this->CI->db
            ->where('id', (int) $sale_id)
            ->where('del_status', 'Live')
            ->get('tbl_sales')
            ->row();

        if (!$sale) {
            return $this->failure('Data penjualan tidak ditemukan.');
        }
        if ((int) $sale->company_id !== (int) $this->config['company_id']) {
            return array(
                'success' => true,
                'skipped' => true,
                'message' => 'Penjualan bukan milik perusahaan yang dipetakan ke credential Jurnal.',
                'http_code' => 200,
            );
        }
        if ((int) $sale->order_status !== 3) {
            return $this->failure('Penjualan belum ditutup; sinkronisasi ditunda.', true);
        }

        $reference = $this->buildReference($sale);
        $log = $this->getOrCreateLog($sale->id, $reference);
        if (!$log) {
            return $this->failure('Gagal membuat log sinkronisasi Jurnal.');
        }

        $request_log = $this->decode($log->request_payload);
        $response_log = $this->decode($log->response_payload);
        $paid_amount = $this->getPaidAmount($sale);
        $sync_meta = isset($request_log['sync_meta']) && is_array($request_log['sync_meta'])
            ? $request_log['sync_meta']
            : array();
        $synced_paid_amount = $this->syncedPaidAmount($request_log);
        $synced_total = isset($sync_meta['synced_total'])
            ? (float) $sync_meta['synced_total']
            : (float) $sale->total_payable;

        if (!empty($log->external_id)
            && abs($synced_total - (float) $sale->total_payable) > 0.009) {
            $error = 'Total penjualan berubah setelah invoice Jurnal dibuat; rekonsiliasi manual diperlukan.';
            $this->updateLog($log->id, array(
                'status' => 'manual_review',
                'last_error' => $error,
            ));
            return $this->failure($error);
        }
        if ($paid_amount + 0.009 < $synced_paid_amount) {
            $error = 'Pembayaran penjualan berkurang; credit memo/refund Jurnal harus direkonsiliasi manual.';
            $this->updateLog($log->id, array(
                'status' => 'manual_review',
                'last_error' => $error,
            ));
            return $this->failure($error);
        }
        if (!empty($sync_meta['pending_paid_target'])
            && $paid_amount + 0.009 < (float) $sync_meta['pending_paid_target']) {
            $error = 'Pembayaran berkurang saat receive payment Jurnal masih tertunda; rekonsiliasi manual diperlukan.';
            $this->updateLog($log->id, array(
                'status' => 'manual_review',
                'last_error' => $error,
            ));
            return $this->failure($error);
        }
        if ($log->status === 'synced'
            && (empty($this->config['create_receive_payment'])
                || $paid_amount <= $synced_paid_amount + 0.009)) {
            return array(
                'success' => true,
                'already_synced' => true,
                'invoice_id' => $log->external_id,
                'payment_id' => $log->external_secondary_id,
                'synced_paid_amount' => $synced_paid_amount,
            );
        }

        $attempts = (int) $log->attempts + 1;
        $this->updateLog($log->id, array(
            'status' => 'processing',
            'attempts' => $attempts,
            'last_error' => null,
        ));

        $customer = $this->CI->db
            ->where('id', (int) $sale->customer_id)
            ->get('tbl_customers')
            ->row();

        $invoice_id = $log->external_id;

        if (!$invoice_id) {
            $invoice_payload = $this->buildInvoicePayload($sale, $customer, $reference);
            $request_log['sales_invoice'] = array(
                'payload_hash' => hash('sha256', $this->encode($invoice_payload)),
                'transaction_no' => $reference,
            );
            $invoice_response = $this->request(
                'POST',
                '/public/jurnal/api/v1/sales_invoices/',
                $invoice_payload,
                hash('sha256', 'jurnal|sale|' . $sale->id . '|invoice')
            );
            $response_log['sales_invoice'] = $this->responseSummary($invoice_response);

            if (!$invoice_response['success']) {
                $this->markError($log->id, $invoice_response['error'], $request_log, $response_log);
                return $invoice_response;
            }

            $invoice_id = $this->extractId($invoice_response['body'], 'sales_invoice');
            if (!$invoice_id) {
                $error = 'Mekari Jurnal tidak mengembalikan ID sales invoice.';
                $this->markError($log->id, $error, $request_log, $response_log);
                return $this->failure($error);
            }

            $this->updateLog($log->id, array(
                'external_id' => (string) $invoice_id,
                'status' => 'invoice_created',
                'request_payload' => $this->encode($request_log),
                'response_payload' => $this->encode($response_log),
            ));
        }

        $payment_id = $log->external_secondary_id;
        $payment_target = $synced_paid_amount;
        $payment_amount = 0;
        $payment_key = '';
        if (!empty($this->config['create_receive_payment']) && $paid_amount > $synced_paid_amount + 0.009) {
            if (!empty($sync_meta['pending_payment_key'])
                && isset($sync_meta['pending_paid_target'], $sync_meta['pending_payment_amount'])
                && (float) $sync_meta['pending_paid_target'] > $synced_paid_amount + 0.009) {
                $payment_target = (float) $sync_meta['pending_paid_target'];
                $payment_amount = (float) $sync_meta['pending_payment_amount'];
                $payment_key = (string) $sync_meta['pending_payment_key'];
            } else {
                $payment_target = $paid_amount;
                $payment_amount = $payment_target - $synced_paid_amount;
                $payment_key = hash(
                    'sha256',
                    'jurnal|sale|' . $sale->id . '|payment|'
                    . number_format($payment_target, 2, '.', '')
                );
                $sync_meta['pending_paid_target'] = $payment_target;
                $sync_meta['pending_payment_amount'] = $payment_amount;
                $sync_meta['pending_payment_key'] = $payment_key;
                $request_log['sync_meta'] = $sync_meta;
                $this->updateLog($log->id, array(
                    'external_id' => (string) $invoice_id,
                    'status' => 'invoice_created',
                    'request_payload' => $this->encode($request_log),
                    'response_payload' => $this->encode($response_log),
                ));
            }
        }

        if ($payment_amount > 0) {
            $payment_payload = $this->buildPaymentPayload(
                $sale,
                $invoice_id,
                $payment_amount,
                $reference,
                $payment_target
            );
            $request_log['receive_payment'] = array(
                'payload_hash' => hash('sha256', $this->encode($payment_payload)),
                'amount' => round($payment_amount, 2),
            );
            $payment_response = $this->request(
                'POST',
                '/public/jurnal/api/v1/receive_payments',
                $payment_payload,
                $payment_key
            );
            $response_log['receive_payment'] = $this->responseSummary($payment_response);

            if (!$payment_response['success']) {
                $this->updateLog($log->id, array(
                    'external_id' => (string) $invoice_id,
                    'status' => 'invoice_created',
                    'last_error' => $payment_response['error'],
                    'request_payload' => $this->encode($request_log),
                    'response_payload' => $this->encode($response_log),
                ));
                return $payment_response;
            }

            $payment_id = $this->extractId($payment_response['body'], 'receive_payment');
            if (!$payment_id) {
                $error = 'Mekari Jurnal tidak mengembalikan ID receive payment.';
                $this->updateLog($log->id, array(
                    'external_id' => (string) $invoice_id,
                    'status' => 'invoice_created',
                    'last_error' => $error,
                    'request_payload' => $this->encode($request_log),
                    'response_payload' => $this->encode($response_log),
                ));
                return $this->failure($error);
            }

            $synced_paid_amount = $payment_target;
            $sync_meta['synced_paid_amount'] = $synced_paid_amount;
            unset(
                $sync_meta['pending_paid_target'],
                $sync_meta['pending_payment_amount'],
                $sync_meta['pending_payment_key']
            );
        }

        if (empty($this->config['create_receive_payment'])) {
            $synced_paid_amount = $paid_amount;
            $sync_meta['synced_paid_amount'] = $synced_paid_amount;
        }
        $sync_meta['synced_total'] = (float) $sale->total_payable;
        $request_log['sync_meta'] = $sync_meta;
        $this->updateLog($log->id, array(
            'external_id' => (string) $invoice_id,
            'external_secondary_id' => $payment_id ? (string) $payment_id : null,
            'status' => 'synced',
            'last_error' => null,
            'request_payload' => $this->encode($request_log),
            'response_payload' => $this->encode($response_log),
        ));

        return array(
            'success' => true,
            'invoice_id' => $invoice_id,
            'payment_id' => $payment_id,
            'synced_paid_amount' => $synced_paid_amount,
        );
    }

    public function buildAuthorization($method, $path_with_query, $date)
    {
        return self::calculateAuthorization(
            $method,
            $path_with_query,
            $date,
            $this->config['client_id'],
            $this->config['client_secret']
        );
    }

    public static function calculateAuthorization($method, $path_with_query, $date, $client_id, $client_secret)
    {
        $request_line = strtoupper($method) . ' ' . $path_with_query . ' HTTP/1.1';
        $payload = 'date: ' . $date . "\n" . $request_line;
        $signature = base64_encode(hash_hmac(
            'sha256',
            $payload,
            $client_secret,
            true
        ));

        return 'hmac username="' . $client_id
            . '", algorithm="hmac-sha256", headers="date request-line", signature="'
            . $signature . '"';
    }

    public static function calculateDigest($body)
    {
        return 'SHA-256=' . base64_encode(hash('sha256', (string) $body, true));
    }

    protected function buildInvoicePayload($sale, $customer, $reference)
    {
        $transaction_date = $this->normalizeDate($sale->sale_date);
        $customer_name = $customer && trim((string) $customer->name) !== ''
            ? trim((string) $customer->name)
            : $this->config['default_customer_name'];

        $invoice = array(
            'transaction_date' => $transaction_date,
            'due_date' => $transaction_date,
            'transaction_no' => $reference,
            'reference_no' => substr((string) $sale->sale_no, 0, 100),
            'custom_id' => 'CODECAYON-SALE-' . (int) $sale->id,
            'person_name' => substr($customer_name, 0, 255),
            'source' => substr($this->config['source'], 0, 255),
            'memo' => 'Sinkronisasi otomatis penjualan #' . $sale->sale_no,
            'transaction_lines_attributes' => array(
                array(
                    'quantity' => 1,
                    'rate' => round((float) $sale->total_payable, 2),
                    'product_name' => substr($this->config['product_name'], 0, 255),
                    'description' => 'Penjualan POS #' . substr((string) $sale->sale_no, 0, 200),
                ),
            ),
        );

        if ($customer) {
            if (filter_var($customer->email, FILTER_VALIDATE_EMAIL)) {
                $invoice['email'] = $customer->email;
            }
            if (trim((string) $customer->address) !== '') {
                $invoice['address'] = substr(trim((string) $customer->address), 0, 500);
            }
        }

        return array('sales_invoice' => $invoice);
    }

    protected function buildPaymentPayload($sale, $invoice_id, $amount, $reference, $paid_target)
    {
        $target_key = preg_replace(
            '/[^0-9]/',
            '',
            number_format((float) $paid_target, 2, '.', '')
        );
        $payment = array(
            'transaction_date' => $this->normalizeDate($sale->sale_date),
            'records_attributes' => array(
                array(
                    'transaction_id' => (string) $invoice_id,
                    'amount' => round($amount, 2),
                ),
            ),
            'custom_id' => substr(
                'CODECAYON-PAY-' . (int) $sale->id . '-' . $target_key,
                0,
                100
            ),
            'is_draft' => false,
            'memo' => 'Pembayaran ' . $reference,
        );

        if ($this->config['payment_method_name'] !== '') {
            $payment['payment_method_name'] = $this->config['payment_method_name'];
        }
        if ($this->config['payment_method_id'] !== '') {
            $payment['payment_method_id'] = (string) $this->config['payment_method_id'];
        }
        $deposit_to_name = $this->paymentAccountName($sale->payment_method_id, 'sale');
        if ($deposit_to_name !== '') {
            $payment['deposit_to_name'] = $deposit_to_name;
        }

        return array('receive_payment' => $payment);
    }

    protected function getPaidAmount($sale)
    {
        $payment_sum = $this->CI->db
            ->select_sum('amount')
            ->where('sale_id', (int) $sale->id)
            ->where('del_status', 'Live')
            ->get('tbl_sale_payments')
            ->row();

        $paid_amount = max(
            (float) $sale->paid_amount,
            $payment_sum && isset($payment_sum->amount) ? (float) $payment_sum->amount : 0
        );
        $total = max(0, (float) $sale->total_payable);
        return min(max(0, $paid_amount), $total);
    }

    protected function syncedPaidAmount($request_log)
    {
        if (isset($request_log['sync_meta']['synced_paid_amount'])) {
            return max(0, (float) $request_log['sync_meta']['synced_paid_amount']);
        }
        if (isset(
            $request_log['receive_payment']['receive_payment']['records_attributes'][0]['amount']
        )) {
            return max(
                0,
                (float) $request_log['receive_payment']['receive_payment']['records_attributes'][0]['amount']
            );
        }
        return 0.0;
    }

    protected function buildReference($sale)
    {
        $raw = $this->config['transaction_prefix']
            . '-' . (int) $sale->company_id
            . '-' . (string) $sale->sale_no;
        $reference = preg_replace('/[^A-Za-z0-9._~-]/', '-', $raw);
        $reference = preg_replace('/-+/', '-', $reference);
        return substr(trim($reference, '-'), 0, 50);
    }

    protected function getOrCreateLog($sale_id, $reference)
    {
        $log = $this->CI->db
            ->where('provider', 'jurnal_mekari')
            ->where('entity_type', 'sale')
            ->where('entity_id', (int) $sale_id)
            ->get($this->table)
            ->row();

        if ($log) {
            return $log;
        }

        $this->CI->db->insert($this->table, array(
            'provider' => 'jurnal_mekari',
            'entity_type' => 'sale',
            'entity_id' => (int) $sale_id,
            'reference' => $reference,
            'status' => 'pending',
            'attempts' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ));

        return $this->CI->db
            ->where('provider', 'jurnal_mekari')
            ->where('entity_type', 'sale')
            ->where('entity_id', (int) $sale_id)
            ->get($this->table)
            ->row();
    }

    protected function updateLog($log_id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->CI->db
            ->where('id', (int) $log_id)
            ->update($this->table, $data);
    }

    protected function markError($log_id, $error, $request_log, $response_log)
    {
        $this->updateLog($log_id, array(
            'status' => 'error',
            'last_error' => $error,
            'request_payload' => $this->encode($request_log),
            'response_payload' => $this->encode($response_log),
        ));
    }

    protected function request($method, $path_with_query, $payload = null, $idempotency_key = null)
    {
        $date = gmdate('D, d M Y H:i:s') . ' GMT';
        $authorization = $this->buildAuthorization($method, $path_with_query, $date);
        $url = rtrim($this->config['base_url'], '/') . $path_with_query;
        $body = $payload === null ? null : $this->encode($payload);
        $headers = array(
            'Accept: application/json',
            'Content-Type: application/json',
            'Date: ' . $date,
            'Authorization: ' . $authorization,
        );
        if ($body !== null) {
            $headers[] = 'Digest: ' . self::calculateDigest($body);
        }
        if ($idempotency_key !== null && $idempotency_key !== '') {
            $headers[] = 'X-Idempotency-Key: ' . $idempotency_key;
        }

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
        if ($body !== null) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
        }

        $raw_body = curl_exec($curl);
        $curl_error = curl_error($curl);
        $http_code = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($raw_body === false) {
            return array(
                'success' => false,
                'error' => 'Koneksi ke Mekari Jurnal gagal: ' . $curl_error,
                'body' => null,
                'http_code' => 502,
            );
        }

        $decoded = defined('JSON_BIGINT_AS_STRING')
            ? json_decode($raw_body, true, 512, JSON_BIGINT_AS_STRING)
            : json_decode($raw_body, true);
        $response_body = is_array($decoded) ? $decoded : array('raw' => $raw_body);
        if ($http_code < 200 || $http_code >= 300) {
            $error = $this->extractError($response_body, $http_code);
            return array(
                'success' => false,
                'error' => $error,
                'body' => $response_body,
                'http_code' => $http_code ?: 502,
            );
        }

        return array(
            'success' => true,
            'body' => $response_body,
            'http_code' => $http_code,
        );
    }

    protected function extractId($body, $root_key)
    {
        if (isset($body[$root_key]['id'])) {
            return $body[$root_key]['id'];
        }
        if (isset($body['data'][$root_key]['id'])) {
            return $body['data'][$root_key]['id'];
        }
        if (isset($body['data']['id'])) {
            return $body['data']['id'];
        }
        return isset($body['id']) ? $body['id'] : null;
    }

    protected function extractError($body, $http_code)
    {
        foreach (array('message', 'error', 'errors') as $key) {
            if (!empty($body[$key])) {
                return is_string($body[$key])
                    ? $body[$key]
                    : $this->encode($body[$key]);
            }
        }
        return 'Mekari Jurnal mengembalikan HTTP ' . $http_code . '.';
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

    protected function normalizeDate($value)
    {
        $timestamp = strtotime((string) $value);
        return $timestamp ? date('Y-m-d', $timestamp) : date('Y-m-d');
    }

    protected function encode($value)
    {
        return json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    protected function decode($value)
    {
        $decoded = json_decode((string) $value, true);
        return is_array($decoded) ? $decoded : array();
    }

    protected function failure($message, $deferred = false)
    {
        return array(
            'success' => false,
            'deferred' => $deferred,
            'error' => $message,
            'body' => null,
            'http_code' => $deferred ? 202 : 500,
        );
    }
}
