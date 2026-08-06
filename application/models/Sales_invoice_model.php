<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.5: SALES INVOICE
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales_invoice_model extends CI_Model {

    const STATUS_DRAFT = 'Draft';
    const STATUS_UNPAID = 'Unpaid';
    const STATUS_PARTIALLY_PAID = 'Partially Paid';
    const STATUS_PAID = 'Paid';
    const STATUS_CANCELLED = 'Cancelled';

    public function getInvoicesByCompanyId($company_id, $filters = array()) {
        $this->db->select('i.*, so.sales_order_no, q.quotation_no, c.company_name as customer_name, c.customer_code');
        $this->db->from('tbl_sales_invoices i');
        $this->db->join('tbl_sales_orders so', 'so.id = i.sales_order_id', 'left');
        $this->db->join('tbl_quotations q', 'q.id = so.quotation_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = i.customer_id', 'left');
        $this->db->where('i.company_id', $company_id);
        $this->db->where('i.del_status', 'Live');

        if (!empty($filters['status'])) {
            $this->db->where('i.status', $filters['status']);
        }
        if (!empty($filters['customer_id'])) {
            $this->db->where('i.customer_id', $filters['customer_id']);
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('i.invoice_date >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('i.invoice_date <=', $filters['date_to']);
        }
        if (!empty($filters['search'])) {
            $term = $filters['search'];
            $this->db->group_start();
            $this->db->like('i.invoice_no', $term);
            $this->db->or_like('so.sales_order_no', $term);
            $this->db->or_like('q.quotation_no', $term);
            $this->db->or_like('i.billing_name', $term);
            $this->db->or_like('c.customer_code', $term);
            $this->db->group_end();
        }

        $this->db->order_by('i.id', 'DESC');
        return $this->db->get()->result();
    }

    public function getSalesInvoiceById($id, $company_id) {
        $this->db->select('i.*, so.sales_order_no, so.quotation_id, q.quotation_no, c.company_name as customer_name, c.customer_code');
        $this->db->from('tbl_sales_invoices i');
        $this->db->join('tbl_sales_orders so', 'so.id = i.sales_order_id', 'left');
        $this->db->join('tbl_quotations q', 'q.id = so.quotation_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = i.customer_id', 'left');
        $this->db->where('i.id', $id);
        $this->db->where('i.company_id', $company_id);
        $this->db->where('i.del_status', 'Live');
        return $this->db->get()->row();
    }

    public function getSalesInvoiceBySalesOrderId($sales_order_id, $company_id) {
        $this->db->from('tbl_sales_invoices');
        $this->db->where('sales_order_id', $sales_order_id);
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    public function getInvoiceItems($sales_invoice_id) {
        $this->db->select('ii.*, ps.name as product_name');
        $this->db->from('tbl_sales_invoice_items ii');
        $this->db->join('tbl_products_services ps', 'ps.id = ii.product_service_id', 'left');
        $this->db->where('ii.sales_invoice_id', $sales_invoice_id);
        $this->db->where('ii.del_status', 'Live');
        $this->db->order_by('ii.id', 'ASC');
        return $this->db->get()->result();
    }

    public function getStatusHistory($sales_invoice_id) {
        $this->db->select('h.*, u.full_name as changed_by_name');
        $this->db->from('tbl_sales_invoice_status_history h');
        $this->db->join('tbl_users u', 'u.id = h.changed_by', 'left');
        $this->db->where('h.sales_invoice_id', $sales_invoice_id);
        $this->db->order_by('h.id', 'ASC');
        return $this->db->get()->result();
    }

    public function getPaymentAllocations($sales_invoice_id) {
        $this->db->select('p.*, f.transaction_no as finance_transaction_no');
        $this->db->from('tbl_sales_invoice_payment_allocations p');
        $this->db->join('tbl_finance_transactions f', 'f.id = p.finance_transaction_id', 'left');
        $this->db->where('p.sales_invoice_id', $sales_invoice_id);
        $this->db->where('p.del_status', 'Live');
        $this->db->order_by('p.id', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Eligible source list. Existing invoices are excluded at query level and
     * checked again under a row lock during conversion.
     */
    public function getEligibleSalesOrders($company_id) {
        $this->db->select('so.*, c.company_name as customer_name, c.customer_code');
        $this->db->from('tbl_sales_orders so');
        $this->db->join('tbl_customers_master c', 'c.id = so.customer_id', 'left');
        $this->db->join('tbl_sales_invoices i', 'i.sales_order_id = so.id', 'left');
        $this->db->where('so.company_id', $company_id);
        $this->db->where('so.del_status', 'Live');
        // Sales Order workflow statuses (Phase 4.4): Draft | Confirmed | In Progress | Completed | Cancelled.
        // Invoicing is allowed for committed orders only (not Draft/Cancelled).
        $this->db->where_in('so.status', array('Confirmed', 'In Progress', 'Completed'));
        $this->db->where('i.id IS NULL', null, false);
        $this->db->order_by('so.id', 'DESC');
        return $this->db->get()->result();
    }

    public function getSalesOrderForInvoice($sales_order_id, $company_id) {
        $this->db->select('so.*, c.company_name as customer_name, c.customer_code, c.contact_person, c.phone, c.email, c.address');
        $this->db->from('tbl_sales_orders so');
        $this->db->join('tbl_customers_master c', 'c.id = so.customer_id', 'left');
        $this->db->where('so.id', $sales_order_id);
        $this->db->where('so.company_id', $company_id);
        $this->db->where('so.del_status', 'Live');
        return $this->db->get()->row();
    }

    /** Reserve INV-YYYYMM-000001 atomically inside the caller transaction. */
    private function reserveNextInvoiceNumber($company_id) {
        $period = date('Ym');
        $now = date('Y-m-d H:i:s');
        $this->db->query(
            'INSERT IGNORE INTO tbl_sales_invoice_sequences (company_id, period, last_number, updated_date) VALUES (?, ?, 0, ?)',
            array($company_id, $period, $now)
        );
        $sequence = $this->db->query(
            'SELECT last_number FROM tbl_sales_invoice_sequences WHERE company_id = ? AND period = ? FOR UPDATE',
            array($company_id, $period)
        )->row();
        if (!$sequence) {
            return false;
        }

        $next = ((int)$sequence->last_number) + 1;
        $this->db->where('company_id', $company_id);
        $this->db->where('period', $period);
        $this->db->update('tbl_sales_invoice_sequences', array(
            'last_number' => $next,
            'updated_date' => $now,
        ));
        return 'INV-' . $period . '-' . str_pad($next, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Create exactly one invoice snapshot from an eligible Sales Order.
     *
     * @return array {success, id, created, error}
     */
    public function createFromSalesOrder($sales_order_id, $company_id, $created_by, $input) {
        $this->db->trans_begin();
        $sales_order = $this->db->query(
            "SELECT so.*, c.company_name AS customer_name, c.contact_person, c.phone, c.email, c.address
             FROM tbl_sales_orders so
             LEFT JOIN tbl_customers_master c ON c.id = so.customer_id
             WHERE so.id = ? AND so.company_id = ? AND so.del_status = 'Live' FOR UPDATE",
            array($sales_order_id, $company_id)
        )->row();

        if (!$sales_order) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'sales_order_not_found');
        }

        $existing = $this->getSalesInvoiceBySalesOrderId($sales_order_id, $company_id);
        if ($existing) {
            $this->db->trans_commit();
            return array('success' => true, 'id' => $existing->id, 'created' => false);
        }

        if (!in_array($sales_order->status, array('Confirmed', 'In Progress', 'Completed'), true)) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'sales_order_not_eligible');
        }

        $this->db->from('tbl_sales_order_items');
        $this->db->where('sales_order_id', $sales_order_id);
        $this->db->where('del_status', 'Live');
        $this->db->order_by('id', 'ASC');
        $sales_order_items = $this->db->get()->result();
        if (empty($sales_order_items)) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'sales_order_has_no_items');
        }

        $subtotal = 0.00;
        $discount = 0.00;
        foreach ($sales_order_items as $item) {
            $gross = round((float)$item->qty * (float)$item->price, 2);
            $line_discount = round((float)$item->discount, 2);
            if ((float)$item->qty <= 0 || (float)$item->price < 0 || $line_discount < 0 || $line_discount > $gross) {
                $this->db->trans_rollback();
                return array('success' => false, 'error' => 'invalid_sales_order_totals');
            }
            $subtotal += $gross;
            $discount += $line_discount;
        }

        $subtotal = round($subtotal, 2);
        $discount = round($discount, 2);
        $ppn_percent = max(0, min(100, (float)$sales_order->ppn_percent));
        $tax_amount = round(($subtotal - $discount) * $ppn_percent / 100, 2);
        $shipping_cost = round(max(0, (float)$input['shipping_cost']), 2);
        $grand_total = round($subtotal - $discount + $tax_amount + $shipping_cost, 2);
        $invoice_no = $this->reserveNextInvoiceNumber($company_id);
        if (!$invoice_no) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'number_generation_failed');
        }

        $now = date('Y-m-d H:i:s');
        $this->db->insert('tbl_sales_invoices', array(
            'invoice_no' => $invoice_no,
            'invoice_date' => $input['invoice_date'],
            'due_date' => $input['due_date'] === '' ? null : $input['due_date'],
            'sales_order_id' => $sales_order_id,
            'customer_id' => $sales_order->customer_id,
            'status' => self::STATUS_DRAFT,
            'subtotal' => $subtotal,
            'total_discount' => $discount,
            'ppn_percent' => $ppn_percent,
            'tax_amount' => $tax_amount,
            'shipping_cost' => $shipping_cost,
            'grand_total' => $grand_total,
            'paid_amount' => 0,
            'balance_due' => $grand_total,
            'billing_name' => $sales_order->customer_name,
            'billing_contact' => $sales_order->contact_person,
            'billing_phone' => $sales_order->phone,
            'billing_email' => $sales_order->email,
            'billing_address' => $sales_order->address,
            'notes' => $input['notes'],
            'company_id' => $company_id,
            'created_by' => $created_by,
            'updated_by' => $created_by,
            'created_date' => $now,
            'updated_date' => $now,
            'del_status' => 'Live',
        ));
        $invoice_id = $this->db->insert_id();
        if (!$invoice_id) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'insert_failed');
        }

        foreach ($sales_order_items as $item) {
            $gross = round((float)$item->qty * (float)$item->price, 2);
            $this->db->insert('tbl_sales_invoice_items', array(
                'sales_invoice_id' => $invoice_id,
                'source_sales_order_item_id' => $item->id,
                'product_service_id' => $item->product_service_id,
                'item_name' => $item->item_name,
                'description' => $item->description,
                'qty' => $item->qty,
                'price' => $item->price,
                'discount' => $item->discount,
                'subtotal' => round($gross - (float)$item->discount, 2),
                'del_status' => 'Live',
            ));
        }

        $this->insertStatusHistory($invoice_id, null, self::STATUS_DRAFT, 'Created from Sales Order ' . $sales_order->sales_order_no, $created_by, $now);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true, 'id' => $invoice_id, 'created' => true);
    }

    public function issueInvoice($id, $company_id, $updated_by) {
        return $this->changeStatus($id, $company_id, self::STATUS_DRAFT, self::STATUS_UNPAID, 'Invoice issued', $updated_by);
    }

    public function cancelInvoice($id, $company_id, $updated_by) {
        $this->db->trans_begin();
        $invoice = $this->lockInvoice($id, $company_id);
        if (!$invoice) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'invoice_not_found');
        }
        if (!in_array($invoice->status, array(self::STATUS_DRAFT, self::STATUS_UNPAID), true) || (float)$invoice->paid_amount > 0) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'invoice_cannot_be_cancelled');
        }
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_sales_invoices', array(
            'status' => self::STATUS_CANCELLED,
            'balance_due' => 0,
            'updated_by' => $updated_by,
            'updated_date' => $now,
            'cancelled_date' => $now,
        ));
        $this->insertStatusHistory($id, $invoice->status, self::STATUS_CANCELLED, 'Invoice cancelled', $updated_by, $now);
        return $this->finishTransaction();
    }

    /**
     * Phase 4.6 integration point: post one payment allocation and update the
     * invoice balance/status atomically. Cash creation remains owned by Finance.
     */
    public function registerPayment($invoice_id, $company_id, $payment, $created_by) {
        $this->db->trans_begin();
        $invoice = $this->lockInvoice($invoice_id, $company_id);
        if (!$invoice) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'invoice_not_found');
        }
        if (!in_array($invoice->status, array(self::STATUS_UNPAID, self::STATUS_PARTIALLY_PAID), true)) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'invoice_not_payable');
        }

        $amount = round((float)$payment['amount'], 2);
        if ($amount <= 0 || $amount > round((float)$invoice->balance_due, 2)) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'invalid_payment_amount');
        }
        if (!empty($payment['finance_transaction_id'])) {
            $finance = $this->db->query(
                "SELECT id FROM tbl_finance_transactions WHERE id = ? AND company_id = ? AND type = 'income' AND del_status = 'Live' FOR UPDATE",
                array($payment['finance_transaction_id'], $company_id)
            )->row();
            if (!$finance) {
                $this->db->trans_rollback();
                return array('success' => false, 'error' => 'finance_transaction_not_found');
            }
        }

        $now = date('Y-m-d H:i:s');
        $this->db->insert('tbl_sales_invoice_payment_allocations', array(
            'sales_invoice_id' => $invoice_id,
            'payment_reference' => $payment['payment_reference'],
            'payment_date' => $payment['payment_date'],
            'amount' => $amount,
            'payment_method' => isset($payment['payment_method']) ? $payment['payment_method'] : null,
            'finance_transaction_id' => !empty($payment['finance_transaction_id']) ? $payment['finance_transaction_id'] : null,
            'notes' => isset($payment['notes']) ? $payment['notes'] : null,
            'status' => 'Posted',
            'company_id' => $company_id,
            'created_by' => $created_by,
            'created_date' => $now,
            'del_status' => 'Live',
        ));

        $paid_amount = round((float)$invoice->paid_amount + $amount, 2);
        $balance_due = max(0, round((float)$invoice->grand_total - $paid_amount, 2));
        $new_status = $balance_due == 0.00 ? self::STATUS_PAID : self::STATUS_PARTIALLY_PAID;
        $this->db->where('id', $invoice_id)->where('company_id', $company_id)->update('tbl_sales_invoices', array(
            'paid_amount' => $paid_amount,
            'balance_due' => $balance_due,
            'status' => $new_status,
            'updated_by' => $created_by,
            'updated_date' => $now,
        ));
        if ($invoice->status !== $new_status) {
            $this->insertStatusHistory($invoice_id, $invoice->status, $new_status, 'Payment posted: ' . $payment['payment_reference'], $created_by, $now);
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true, 'status' => $new_status, 'balance_due' => $balance_due, 'payment_allocation_id' => $this->db->insert_id());
    }

    private function changeStatus($id, $company_id, $expected_status, $new_status, $notes, $updated_by) {
        $this->db->trans_begin();
        $invoice = $this->lockInvoice($id, $company_id);
        if (!$invoice) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'invoice_not_found');
        }
        if ($invoice->status !== $expected_status) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'invalid_status_transition');
        }
        $now = date('Y-m-d H:i:s');
        $update = array('status' => $new_status, 'updated_by' => $updated_by, 'updated_date' => $now);
        if ($new_status === self::STATUS_UNPAID) {
            $update['issued_date'] = $now;
        }
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_sales_invoices', $update);
        $this->insertStatusHistory($id, $invoice->status, $new_status, $notes, $updated_by, $now);
        return $this->finishTransaction();
    }

    private function lockInvoice($id, $company_id) {
        return $this->db->query(
            "SELECT * FROM tbl_sales_invoices WHERE id = ? AND company_id = ? AND del_status = 'Live' FOR UPDATE",
            array($id, $company_id)
        )->row();
    }

    private function finishTransaction() {
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true);
    }

    private function insertStatusHistory($invoice_id, $old_status, $new_status, $notes, $changed_by, $changed_date) {
        $this->db->insert('tbl_sales_invoice_status_history', array(
            'sales_invoice_id' => $invoice_id,
            'old_status' => $old_status,
            'new_status' => $new_status,
            'notes' => $notes,
            'changed_by' => $changed_by,
            'changed_date' => $changed_date,
        ));
    }

    /* ============================================================
       PHASE 4.6 - PAYMENT & RECEIVABLE
    ============================================================ */

    /**
     * True when a live payment allocation already uses this reference.
     * @access public
     * @return bool
     * @param int
     * @param string
     */
    public function paymentReferenceExists($company_id, $payment_reference) {
        $this->db->from('tbl_sales_invoice_payment_allocations');
        $this->db->where('company_id', $company_id);
        $this->db->where('payment_reference', $payment_reference);
        $this->db->where('del_status', 'Live');
        return (bool)$this->db->get()->row();
    }

    /**
     * Income transactions that are not yet linked to a payment allocation.
     * Cash creation remains owned by Finance (Phase 4.1); this only offers
     * income rows the user already recorded in the Finance module.
     * @access public
     * @return object
     * @param int
     */
    public function getEligibleIncomeTransactions($company_id) {
        $this->db->select('t.*, c.name as category_name');
        $this->db->from('tbl_finance_transactions t');
        $this->db->join('tbl_finance_categories c', 'c.id = t.category_id', 'left');
        $this->db->where('t.company_id', $company_id);
        $this->db->where('t.del_status', 'Live');
        $this->db->where('t.type', 'income');
        $this->db->where("NOT EXISTS (SELECT 1 FROM tbl_sales_invoice_payment_allocations pa WHERE pa.finance_transaction_id = t.id)", null, false);
        $this->db->order_by('t.transaction_date', 'DESC');
        $this->db->order_by('t.id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Single payment allocation with invoice/customer/finance context.
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getPaymentAllocationById($payment_allocation_id, $company_id) {
        $this->db->select('p.*, i.invoice_no, i.invoice_date, i.billing_name, i.grand_total, c.company_name as customer_name, c.customer_code, f.transaction_no as finance_transaction_no, u.full_name as created_by_name');
        $this->db->from('tbl_sales_invoice_payment_allocations p');
        $this->db->join('tbl_sales_invoices i', 'i.id = p.sales_invoice_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = i.customer_id', 'left');
        $this->db->join('tbl_finance_transactions f', 'f.id = p.finance_transaction_id', 'left');
        $this->db->join('tbl_users u', 'u.id = p.created_by', 'left');
        $this->db->where('p.id', $payment_allocation_id);
        $this->db->where('p.company_id', $company_id);
        $this->db->where('p.del_status', 'Live');
        return $this->db->get()->row();
    }

    /**
     * Payment History: all payment allocations for the company, optional
     * search/date/status filters for the Payment module list.
     * @access public
     * @return object
     * @param int
     * @param array
     */
    public function getPaymentsByCompanyId($company_id, $filters = array()) {
        $this->db->select('p.*, i.invoice_no, i.invoice_date, i.billing_name, i.grand_total, i.balance_due, so.sales_order_no, c.company_name as customer_name, c.customer_code, f.transaction_no as finance_transaction_no, u.full_name as created_by_name');
        $this->db->from('tbl_sales_invoice_payment_allocations p');
        $this->db->join('tbl_sales_invoices i', 'i.id = p.sales_invoice_id', 'left');
        $this->db->join('tbl_sales_orders so', 'so.id = i.sales_order_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = i.customer_id', 'left');
        $this->db->join('tbl_finance_transactions f', 'f.id = p.finance_transaction_id', 'left');
        $this->db->join('tbl_users u', 'u.id = p.created_by', 'left');
        $this->db->where('p.company_id', $company_id);
        $this->db->where('p.del_status', 'Live');

        if (!empty($filters['search'])) {
            $term = $filters['search'];
            $this->db->group_start();
            $this->db->like('p.payment_reference', $term);
            $this->db->or_like('i.invoice_no', $term);
            $this->db->or_like('so.sales_order_no', $term);
            $this->db->or_like('c.company_name', $term);
            $this->db->group_end();
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('p.payment_date >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('p.payment_date <=', $filters['date_to']);
        }
        if (isset($filters['status']) && $filters['status'] !== '') {
            $this->db->where('p.status', $filters['status']);
        }
        $this->db->order_by('p.id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Reverse a posted payment allocation (void or refund) atomically.
     * Restores the invoice paid/balance/status and logs the change in the
     * invoice status history. Voiding does NOT touch the linked Finance
     * income transaction; cash correction stays owned by Finance.
     *
     * @return array {success, status, balance_due, error}
     * @param int
     * @param int
     * @param int
     * @param string
     * @param bool
     */
    public function voidPayment($payment_allocation_id, $company_id, $user_id, $notes = '', $is_refund = false) {
        $this->db->trans_begin();
        $allocation = $this->db->query(
            "SELECT * FROM tbl_sales_invoice_payment_allocations WHERE id = ? AND company_id = ? AND del_status = 'Live' FOR UPDATE",
            array($payment_allocation_id, $company_id)
        )->row();
        if (!$allocation) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'payment_not_found');
        }
        if ($allocation->status !== 'Posted') {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'payment_not_voidable');
        }
        $invoice = $this->db->query(
            "SELECT * FROM tbl_sales_invoices WHERE id = ? AND company_id = ? AND del_status = 'Live' FOR UPDATE",
            array($allocation->sales_invoice_id, $company_id)
        )->row();
        if (!$invoice) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'invoice_not_found');
        }

        $now = date('Y-m-d H:i:s');
        $combined_notes = trim($notes);
        $combined_notes = $combined_notes !== '' ? $combined_notes . ' | ' : '';
        $combined_notes .= $is_refund
            ? 'Refund of payment ' . $allocation->payment_reference
            : 'Void of payment ' . $allocation->payment_reference;
        $original_note = trim((string)$allocation->notes);
        if ($original_note !== '') {
            $combined_notes = $original_note . ' | ' . $combined_notes;
        }
        $this->db->where('id', $allocation->id)->update('tbl_sales_invoice_payment_allocations', array(
            'status' => 'Voided',
            'notes' => $combined_notes,
        ));

        $paid_amount = max(0, round((float)$invoice->paid_amount - (float)$allocation->amount, 2));
        $balance_due = round((float)$invoice->grand_total - $paid_amount, 2);
        $new_status = $balance_due == 0.00 ? self::STATUS_PAID : ($paid_amount > 0 ? self::STATUS_PARTIALLY_PAID : self::STATUS_UNPAID);
        $this->db->where('id', $invoice->id)->where('company_id', $company_id)->update('tbl_sales_invoices', array(
            'paid_amount' => $paid_amount,
            'balance_due' => $balance_due,
            'status' => $new_status,
            'updated_by' => $user_id,
            'updated_date' => $now,
        ));
        if ($invoice->status !== $new_status) {
            $this->insertStatusHistory($invoice->id, $invoice->status, $new_status, $combined_notes, $user_id, $now);
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true, 'status' => $new_status, 'balance_due' => $balance_due);
    }

    /**
     * Receivable summary per customer (automatic customer balance). Only live,
     * non-cancelled invoices with an outstanding balance are aggregated.
     * @access public
     * @return object
     * @param int
     */
    public function getCustomerReceivables($company_id) {
        $this->db->select('c.id as customer_id, c.company_name, c.customer_code, c.contact_person, c.phone, c.email, c.address, COUNT(i.id) as invoice_count, COALESCE(SUM(i.grand_total), 0) as total_invoiced, COALESCE(SUM(i.paid_amount), 0) as total_paid, COALESCE(SUM(i.balance_due), 0) as balance_due');
        $this->db->from('tbl_sales_invoices i');
        $this->db->join('tbl_customers_master c', 'c.id = i.customer_id', 'left');
        $this->db->where('i.company_id', $company_id);
        $this->db->where('i.del_status', 'Live');
        $this->db->where('i.status !=', self::STATUS_CANCELLED);
        $this->db->where('i.balance_due >', 0);
        $this->db->group_by('c.id');
        $this->db->order_by('balance_due', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Outstanding invoices used to compute the receivable aging report.
     * @access public
     * @return object
     * @param int
     */
    public function getAgingReport($company_id) {
        $this->db->select('i.*, c.company_name as customer_name, c.customer_code, c.email, so.sales_order_no');
        $this->db->from('tbl_sales_invoices i');
        $this->db->join('tbl_customers_master c', 'c.id = i.customer_id', 'left');
        $this->db->join('tbl_sales_orders so', 'so.id = i.sales_order_id', 'left');
        $this->db->where('i.company_id', $company_id);
        $this->db->where('i.del_status', 'Live');
        $this->db->where('i.status !=', self::STATUS_CANCELLED);
        $this->db->where('i.balance_due >', 0);
        $this->db->order_by('i.due_date', 'ASC');
        $this->db->order_by('i.invoice_date', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Overdue invoices (past due date with a live balance) for reminders.
     * @access public
     * @return object
     * @param int
     */
    public function getOverdueInvoices($company_id) {
        $this->db->select('i.*, c.company_name as customer_name, c.customer_code, c.email, so.sales_order_no');
        $this->db->from('tbl_sales_invoices i');
        $this->db->join('tbl_customers_master c', 'c.id = i.customer_id', 'left');
        $this->db->join('tbl_sales_orders so', 'so.id = i.sales_order_id', 'left');
        $this->db->where('i.company_id', $company_id);
        $this->db->where('i.del_status', 'Live');
        $this->db->where_in('i.status', array(self::STATUS_UNPAID, self::STATUS_PARTIALLY_PAID));
        $this->db->where('i.balance_due >', 0);
        $this->db->where('i.due_date IS NOT NULL', null, false);
        $this->db->where('i.due_date <', date('Y-m-d'));
        $this->db->order_by('i.due_date', 'ASC');
        return $this->db->get()->result();
    }
}
