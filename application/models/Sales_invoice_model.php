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
        $this->db->select('i.*, so.sales_order_no, so.quotation_id, q.quotation_no, c.company_name as customer_name, c.customer_code, u1.full_name as created_by_name, u2.full_name as updated_by_name');
        $this->db->from('tbl_sales_invoices i');
        $this->db->join('tbl_sales_orders so', 'so.id = i.sales_order_id', 'left');
        $this->db->join('tbl_quotations q', 'q.id = so.quotation_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = i.customer_id', 'left');
        $this->db->join('tbl_users u1', 'u1.id = i.created_by', 'left');
        $this->db->join('tbl_users u2', 'u2.id = i.updated_by', 'left');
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
        $this->db->where_in('so.status', array('Approved', 'Completed'));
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

    public function getSalesOrderItems($sales_order_id) {
        $this->db->select('soi.*, ps.name as product_name');
        $this->db->from('tbl_sales_order_items soi');
        $this->db->join('tbl_products_services ps', 'ps.id = soi.product_service_id', 'left');
        $this->db->where('soi.sales_order_id', $sales_order_id);
        $this->db->where('soi.del_status', 'Live');
        $this->db->order_by('soi.id', 'ASC');
        return $this->db->get()->result();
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

        if (!in_array($sales_order->status, array('Approved', 'Completed'), true)) {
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
        return array('success' => true, 'status' => $new_status, 'balance_due' => $balance_due);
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
}
