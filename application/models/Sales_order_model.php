<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.4: SALES ORDER MANAGEMENT
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales_order_model extends CI_Model {

    const STATUS_DRAFT = 'Draft';
    const STATUS_CONFIRMED = 'Confirmed';
    const STATUS_IN_PROGRESS = 'In Progress';
    const STATUS_COMPLETED = 'Completed';
    const STATUS_CANCELLED = 'Cancelled';

    /**
     * Return company-scoped Sales Orders with the filters used by list/export.
     */
    public function getSalesOrdersByCompanyId($company_id, $filters = array()) {
        $this->db->select('tbl_sales_orders.*, tbl_customers_master.company_name as customer_name, tbl_customers_master.customer_code, tbl_quotations.quotation_no, tbl_users.full_name as internal_pic_name');
        $this->db->from('tbl_sales_orders');
        $this->db->join('tbl_customers_master', 'tbl_customers_master.id = tbl_sales_orders.customer_id', 'left');
        $this->db->join('tbl_quotations', 'tbl_quotations.id = tbl_sales_orders.quotation_id', 'left');
        $this->db->join('tbl_users', 'tbl_users.id = tbl_sales_orders.internal_pic_id', 'left');
        $this->db->where('tbl_sales_orders.company_id', $company_id);
        $this->db->where('tbl_sales_orders.del_status', 'Live');

        if (!empty($filters['status'])) {
            $this->db->where('tbl_sales_orders.status', $filters['status']);
        }
        if (!empty($filters['customer_id'])) {
            $this->db->where('tbl_sales_orders.customer_id', $filters['customer_id']);
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('tbl_sales_orders.sales_order_date >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('tbl_sales_orders.sales_order_date <=', $filters['date_to']);
        }
        if (!empty($filters['search'])) {
            $term = $filters['search'];
            $this->db->group_start();
            $this->db->like('tbl_sales_orders.sales_order_no', $term);
            $this->db->or_like('tbl_quotations.quotation_no', $term);
            $this->db->or_like('tbl_customers_master.company_name', $term);
            $this->db->or_like('tbl_customers_master.customer_code', $term);
            $this->db->or_like('tbl_sales_orders.customer_pic', $term);
            $this->db->group_end();
        }

        $this->db->order_by('tbl_sales_orders.id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Return one Sales Order with its customer, Quotation and internal PIC.
     */
    public function getSalesOrderById($id, $company_id, $include_deleted = false) {
        $this->db->select('tbl_sales_orders.*, tbl_customers_master.company_name as customer_name, tbl_customers_master.customer_code, tbl_customers_master.address, tbl_customers_master.phone, tbl_customers_master.whatsapp, tbl_customers_master.email, tbl_customers_master.contact_person as master_customer_pic, tbl_customers_master.city, tbl_quotations.quotation_no, tbl_quotations.quotation_date, tbl_users.full_name as internal_pic_name');
        $this->db->from('tbl_sales_orders');
        $this->db->join('tbl_customers_master', 'tbl_customers_master.id = tbl_sales_orders.customer_id', 'left');
        $this->db->join('tbl_quotations', 'tbl_quotations.id = tbl_sales_orders.quotation_id', 'left');
        $this->db->join('tbl_users', 'tbl_users.id = tbl_sales_orders.internal_pic_id', 'left');
        $this->db->where('tbl_sales_orders.id', $id);
        $this->db->where('tbl_sales_orders.company_id', $company_id);
        if (!$include_deleted) {
            $this->db->where('tbl_sales_orders.del_status', 'Live');
        }
        return $this->db->get()->row();
    }

    /**
     * The unique Quotation reference makes conversion idempotent.
     */
    public function getSalesOrderByQuotationId($quotation_id, $company_id, $include_deleted = true) {
        $this->db->from('tbl_sales_orders');
        $this->db->where('quotation_id', $quotation_id);
        $this->db->where('company_id', $company_id);
        if (!$include_deleted) {
            $this->db->where('del_status', 'Live');
        }
        return $this->db->get()->row();
    }

    public function getSalesOrderItems($sales_order_id) {
        $this->db->select('tbl_sales_order_items.*, tbl_products_services.name as product_name');
        $this->db->from('tbl_sales_order_items');
        $this->db->join('tbl_products_services', 'tbl_products_services.id = tbl_sales_order_items.product_service_id', 'left');
        $this->db->where('tbl_sales_order_items.sales_order_id', $sales_order_id);
        $this->db->where('tbl_sales_order_items.del_status', 'Live');
        $this->db->order_by('tbl_sales_order_items.id', 'ASC');
        return $this->db->get()->result();
    }

    public function getStatusHistory($sales_order_id) {
        $this->db->select('tbl_sales_order_status_history.*, tbl_users.full_name as changed_by_name');
        $this->db->from('tbl_sales_order_status_history');
        $this->db->join('tbl_users', 'tbl_users.id = tbl_sales_order_status_history.changed_by', 'left');
        $this->db->where('tbl_sales_order_status_history.sales_order_id', $sales_order_id);
        $this->db->order_by('tbl_sales_order_status_history.id', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Reserve SO-YYYYMM-000001 atomically. Must run inside a transaction.
     */
    private function reserveNextSalesOrderNumber($company_id) {
        $period = date('Ym');
        $now = date('Y-m-d H:i:s');

        $this->db->query(
            'INSERT IGNORE INTO tbl_sales_order_sequences (company_id, period, last_number, updated_date) VALUES (?, ?, 0, ?)',
            array($company_id, $period, $now)
        );
        $sequence = $this->db->query(
            'SELECT last_number FROM tbl_sales_order_sequences WHERE company_id = ? AND period = ? FOR UPDATE',
            array($company_id, $period)
        )->row();

        if (!$sequence) {
            return false;
        }

        $next = ((int)$sequence->last_number) + 1;
        $this->db->where('company_id', $company_id);
        $this->db->where('period', $period);
        $this->db->update('tbl_sales_order_sequences', array(
            'last_number' => $next,
            'updated_date' => $now,
        ));

        return 'SO-' . $period . '-' . str_pad($next, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Convert an approved Quotation into one Sales Order and item snapshots.
     * The Quotation row is locked so concurrent clicks cannot create duplicates.
     *
     * @return array {success, id, created, error}
     */
    public function convertFromQuotation($quotation_id, $company_id, $created_by) {
        $this->db->trans_begin();

        $quotation = $this->db->query(
            "SELECT * FROM tbl_quotations WHERE id = ? AND company_id = ? AND del_status = 'Live' FOR UPDATE",
            array($quotation_id, $company_id)
        )->row();

        if (!$quotation) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'quotation_not_found');
        }

        $existing = $this->getSalesOrderByQuotationId($quotation_id, $company_id, true);
        if ($existing) {
            $this->db->trans_commit();
            if ($existing->del_status !== 'Live') {
                return array('success' => false, 'error' => 'sales_order_deleted');
            }
            return array('success' => true, 'id' => $existing->id, 'created' => false);
        }

        if ($quotation->status !== 'Approved') {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'quotation_must_be_approved');
        }

        $this->db->from('tbl_quotation_items');
        $this->db->where('quotation_id', $quotation_id);
        $this->db->where('del_status', 'Live');
        $this->db->order_by('id', 'ASC');
        $quotation_items = $this->db->get()->result();
        if (empty($quotation_items)) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'quotation_has_no_items');
        }

        $sales_order_no = $this->reserveNextSalesOrderNumber($company_id);
        if (!$sales_order_no) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'number_generation_failed');
        }

        $now = date('Y-m-d H:i:s');
        $header = array(
            'sales_order_no' => $sales_order_no,
            'sales_order_date' => date('Y-m-d'),
            'quotation_id' => $quotation->id,
            'customer_id' => $quotation->customer_id,
            'customer_pic' => $quotation->pic,
            'status' => self::STATUS_DRAFT,
            'subtotal' => $quotation->subtotal,
            'total_discount' => $quotation->total_discount,
            'ppn_percent' => $quotation->ppn_percent,
            'tax_amount' => $quotation->tax_amount,
            'grand_total' => $quotation->grand_total,
            'start_date' => null,
            'target_completion_date' => null,
            'internal_pic_id' => null,
            'internal_notes' => $quotation->notes,
            'notes_customer' => $quotation->notes_customer,
            'company_id' => $company_id,
            'created_by' => $created_by,
            'updated_by' => $created_by,
            'created_date' => $now,
            'updated_date' => $now,
            'del_status' => 'Live',
        );
        $this->db->insert('tbl_sales_orders', $header);
        $sales_order_id = $this->db->insert_id();

        if (!$sales_order_id) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'insert_failed');
        }

        foreach ($quotation_items as $quotation_item) {
            $this->db->insert('tbl_sales_order_items', array(
                'sales_order_id' => $sales_order_id,
                'source_quotation_item_id' => $quotation_item->id,
                'product_service_id' => $quotation_item->product_service_id,
                'item_name' => $quotation_item->item_name,
                'description' => $quotation_item->description,
                'qty' => $quotation_item->qty,
                'price' => $quotation_item->price,
                'discount' => $quotation_item->discount,
                'subtotal' => $quotation_item->subtotal,
                'del_status' => 'Live',
            ));
        }

        $this->insertStatusHistory(
            $sales_order_id,
            null,
            self::STATUS_DRAFT,
            'Created from Quotation ' . $quotation->quotation_no,
            $created_by,
            $now
        );

        $this->db->where('id', $quotation_id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_quotations', array(
            'status' => 'Converted',
            'updated_date' => $now,
        ));

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }

        $this->db->trans_commit();
        return array('success' => true, 'id' => $sales_order_id, 'created' => true);
    }

    /**
     * Update a Sales Order and its existing item snapshots atomically.
     */
    public function updateSalesOrder($id, $company_id, $header, $items, $updated_by) {
        $this->db->trans_begin();
        $current = $this->db->query(
            "SELECT * FROM tbl_sales_orders WHERE id = ? AND company_id = ? AND del_status = 'Live' FOR UPDATE",
            array($id, $company_id)
        )->row();

        if (!$current) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'sales_order_not_found');
        }
        if (!$this->isValidStatusTransition($current->status, $header['status'])) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'invalid_status_transition');
        }

        $now = date('Y-m-d H:i:s');
        $header['updated_by'] = $updated_by;
        $header['updated_date'] = $now;
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_sales_orders', $header);

        $this->db->where('sales_order_id', $id);
        $this->db->update('tbl_sales_order_items', array('del_status' => 'Deleted'));
        foreach ($items as $item) {
            $item['sales_order_id'] = $id;
            $item['del_status'] = 'Live';
            $this->db->insert('tbl_sales_order_items', $item);
        }

        if ($current->status !== $header['status']) {
            $this->insertStatusHistory(
                $id,
                $current->status,
                $header['status'],
                'Status updated',
                $updated_by,
                $now
            );
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true);
    }

    /**
     * Soft-delete an operational document. Completed orders remain immutable.
     */
    public function deleteSalesOrder($id, $company_id, $deleted_by) {
        $this->db->trans_begin();
        $current = $this->db->query(
            "SELECT * FROM tbl_sales_orders WHERE id = ? AND company_id = ? AND del_status = 'Live' FOR UPDATE",
            array($id, $company_id)
        )->row();
        if (!$current) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'sales_order_not_found');
        }
        if ($current->status === self::STATUS_COMPLETED) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'completed_order_cannot_be_deleted');
        }

        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_sales_orders', array(
            'status' => self::STATUS_CANCELLED,
            'updated_by' => $deleted_by,
            'updated_date' => $now,
            'del_status' => 'Deleted',
        ));
        $this->db->where('sales_order_id', $id);
        $this->db->update('tbl_sales_order_items', array('del_status' => 'Deleted'));

        if ($current->status !== self::STATUS_CANCELLED) {
            $this->insertStatusHistory(
                $id,
                $current->status,
                self::STATUS_CANCELLED,
                'Sales Order deleted',
                $deleted_by,
                $now
            );
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true);
    }

    public function isValidStatusTransition($from, $to) {
        if ($from === $to) {
            return true;
        }
        $transitions = array(
            self::STATUS_DRAFT => array(self::STATUS_CONFIRMED, self::STATUS_CANCELLED),
            self::STATUS_CONFIRMED => array(self::STATUS_IN_PROGRESS, self::STATUS_CANCELLED),
            self::STATUS_IN_PROGRESS => array(self::STATUS_COMPLETED, self::STATUS_CANCELLED),
            self::STATUS_COMPLETED => array(),
            self::STATUS_CANCELLED => array(),
        );
        return isset($transitions[$from]) && in_array($to, $transitions[$from], true);
    }

    private function insertStatusHistory($sales_order_id, $old_status, $new_status, $notes, $changed_by, $changed_date) {
        $this->db->insert('tbl_sales_order_status_history', array(
            'sales_order_id' => $sales_order_id,
            'old_status' => $old_status,
            'new_status' => $new_status,
            'notes' => $notes,
            'changed_by' => $changed_by,
            'changed_date' => $changed_date,
        ));
    }
}

