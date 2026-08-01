<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CLI maintenance commands for external integrations.
 *
 * Examples:
 *   php index.php Integration migrate
 *   php index.php Integration syncJurnal 123
 *   php index.php Integration syncJurnal expense 123
 *   php index.php Integration backfillJurnal
 *   php index.php Integration processJurnal 50
 *   php index.php Integration retryJurnal 50
 */
class Integration extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!is_cli()) {
            show_404();
        }
        $this->load->library('jurnal_mekari');
    }

    public function syncJurnal($entity_type_or_sale_id = 0, $entity_id = 0)
    {
        if ((int) $entity_id < 1 && is_numeric($entity_type_or_sale_id)) {
            $entity_type = 'sale';
            $entity_id = (int) $entity_type_or_sale_id;
        } else {
            $entity_type = (string) $entity_type_or_sale_id;
            $entity_id = (int) $entity_id;
        }
        $result = $this->jurnal_mekari->syncEntity($entity_type, $entity_id);
        $this->writeResult($result);
    }

    public function migrate()
    {
        if ($this->integrationLogTableExists()) {
            $issues = $this->integrationSchemaIssues();
            $this->writeResult(array(
                'success' => empty($issues),
                'message' => empty($issues)
                    ? 'Tabel tbl_integration_logs sudah tersedia dan strukturnya valid.'
                    : null,
                'error' => empty($issues)
                    ? null
                    : 'Struktur tbl_integration_logs tidak lengkap: ' . implode(', ', $issues),
            ));
            return;
        }

        $migration_file = FCPATH . 'docs/database/2026_07_28_payment_accounting_integrations.sql';
        if (!is_readable($migration_file)) {
            $this->writeResult(array(
                'success' => false,
                'error' => 'File migrasi integrasi tidak ditemukan.',
            ));
            return;
        }

        $success = $this->db->query(file_get_contents($migration_file));
        $table_exists = $this->integrationLogTableExists();
        $issues = $table_exists ? $this->integrationSchemaIssues() : array('table');
        $this->writeResult(array(
            'success' => (bool) $success && $table_exists && empty($issues),
            'message' => $success && $table_exists && empty($issues)
                ? 'Migrasi integrasi selesai.'
                : null,
            'error' => $success && $table_exists && empty($issues)
                ? null
                : 'Migrasi integrasi gagal atau skemanya tidak lengkap: ' . implode(', ', $issues),
        ));
    }

    public function retryJurnal($limit = 50)
    {
        $this->processJurnal($limit);
    }

    public function processJurnal($limit = 50)
    {
        $this->writeResult($this->jurnal_mekari->processPending($limit));
    }

    public function backfillJurnal()
    {
        $result = $this->jurnal_mekari->enqueueAllActiveTransactions();
        if (!empty($result['success'])) {
            $result['message'] .= ' Jalankan processJurnal untuk mengirim antrean.';
        }
        $this->writeResult($result);
    }

    protected function writeResult($result)
    {
        echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        echo PHP_EOL;
        if (empty($result['success'])) {
            exit(1);
        }
    }

    protected function integrationLogTableExists()
    {
        return $this->db
            ->query("SHOW TABLES LIKE 'tbl_integration_logs'")
            ->num_rows() > 0;
    }

    protected function integrationSchemaIssues()
    {
        $required_fields = array(
            'id',
            'provider',
            'entity_type',
            'entity_id',
            'reference',
            'external_id',
            'external_secondary_id',
            'status',
            'attempts',
            'last_error',
            'request_payload',
            'response_payload',
            'created_at',
            'updated_at',
        );
        $fields = $this->db->list_fields('tbl_integration_logs');
        $issues = array();
        foreach ($required_fields as $field) {
            if (!in_array($field, $fields, true)) {
                $issues[] = 'column:' . $field;
            }
        }

        $indexes = $this->db->query('SHOW INDEX FROM tbl_integration_logs')->result();
        $index_names = array();
        foreach ($indexes as $index) {
            $index_names[(string) $index->Key_name] = true;
        }
        foreach (array('PRIMARY', 'uq_integration_entity', 'idx_integration_status') as $index_name) {
            if (empty($index_names[$index_name])) {
                $issues[] = 'index:' . $index_name;
            }
        }
        return $issues;
    }
}
