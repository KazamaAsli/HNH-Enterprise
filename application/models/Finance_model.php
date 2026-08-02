<?php
/*
  ###########################################################
  # PRODUCT NAME: 	HNH Enterprise
  ###########################################################
  # AUTHER:		HNH Enterprise
  ###########################################################
  # EMAIL:		info@hnh-enterprise.com
  ###########################################################
  # COPYRIGHTS:		RESERVED BY HNH ENTERPRISE
  ###########################################################
  # WEBSITE:		https://hnh-enterprise.com
  ###########################################################
  # This is Finance_model Model (Phase 4.1 - Finance Foundation / Kas)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Finance_model extends CI_Model {

    /* ============================================================
       CATEGORIES
    ============================================================ */

    /**
     * get categories by company scope (optional type filter)
     * @access public
     * @return object
     * @param int
     * @param string
     */
    public function getCategoriesByCompanyId($company_id, $type = '') {
        $this->db->select('*');
        $this->db->from('tbl_finance_categories');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        if ($type != '') {
            $this->db->where('type', $type);
        }
        $this->db->order_by('name', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * get category by id (company scoped)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getCategoryById($id, $company_id = null) {
        $this->db->select('*');
        $this->db->from('tbl_finance_categories');
        $this->db->where('id', $id);
        if ($company_id) {
            $this->db->where('company_id', $company_id);
        }
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    public function insertCategory($data) {
        $this->db->insert('tbl_finance_categories', $data);
        return $this->db->insert_id();
    }

    public function updateCategory($data, $id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_finance_categories', $data);
    }

    public function deleteCategory($id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_finance_categories', array('del_status' => 'Deleted'));
    }

    /* ============================================================
       TRANSACTIONS (cash ledger)
    ============================================================ */

    /**
     * generate next transaction number (TX-YYYY-XXXX)
     * @access public
     * @return string
     * @param int
     */
    public function getNextTransactionNumber($company_id) {
        $year = date('Y');
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_finance_transactions');
        $this->db->where('company_id', $company_id);
        $row = $this->db->get()->row();
        $next = ($row && $row->total) ? ($row->total + 1) : 1;
        return 'TX-' . $year . '-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    /**
     * get transactions by company scope (optional type + filters)
     * @access public
     * @return object
     * @param int
     * @param string
     * @param array
     */
    public function getTransactionsByCompanyId($company_id, $type = '', $filters = array()) {
        $this->db->select('t.*, c.name as category_name');
        $this->db->from('tbl_finance_transactions t');
        $this->db->join('tbl_finance_categories c', 'c.id = t.category_id', 'left');
        $this->db->where('t.company_id', $company_id);
        $this->db->where('t.del_status', 'Live');

        if ($type != '') {
            $this->db->where('t.type', $type);
        }
        if (isset($filters['category_id']) && $filters['category_id'] != '') {
            $this->db->where('t.category_id', $filters['category_id']);
        }
        if (isset($filters['search']) && $filters['search'] != '') {
            $term = $filters['search'];
            $this->db->group_start();
            $this->db->like('t.transaction_no', $term);
            $this->db->or_like('t.note', $term);
            $this->db->or_like('c.name', $term);
            $this->db->group_end();
        }
        if (isset($filters['period']) && $filters['period'] != '') {
            if ($filters['period'] == 'today') {
                $this->db->where('t.transaction_date', date('Y-m-d'));
            } elseif ($filters['period'] == 'month') {
                $this->db->where('t.transaction_date >=', date('Y-m-01'));
            }
        }

        $this->db->order_by('t.id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * get transaction by id (company scoped)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getTransactionById($id, $company_id = null) {
        $this->db->select('t.*, c.name as category_name');
        $this->db->from('tbl_finance_transactions t');
        $this->db->join('tbl_finance_categories c', 'c.id = t.category_id', 'left');
        $this->db->where('t.id', $id);
        if ($company_id) {
            $this->db->where('t.company_id', $company_id);
        }
        $this->db->where('t.del_status', 'Live');
        return $this->db->get()->row();
    }

    public function insertTransaction($data) {
        $this->db->insert('tbl_finance_transactions', $data);
        return $this->db->insert_id();
    }

    public function updateTransaction($data, $id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_finance_transactions', $data);
    }

    public function deleteTransaction($id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_finance_transactions', array('del_status' => 'Deleted'));
    }

    /* ============================================================
       DASHBOARD STATS
    ============================================================ */

    /**
     * current cash balance = SUM(income) - SUM(expense)
     * (Kas is NOT required to have a balance; empty ledger returns 0)
     * @access public
     * @return float
     * @param int
     */
    public function getCashBalance($company_id) {
        $this->db->select("COALESCE(SUM(CASE WHEN type='income' THEN amount ELSE 0 END), 0) as total_in, COALESCE(SUM(CASE WHEN type='expense' THEN amount ELSE 0 END), 0) as total_out", false);
        $this->db->from('tbl_finance_transactions');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $row = $this->db->get()->row();
        return ($row) ? ($row->total_in - $row->total_out) : 0;
    }

    /**
     * total income for the current month
     * @access public
     * @return float
     * @param int
     */
    public function getMonthIncome($company_id) {
        return $this->_sumByTypePeriod($company_id, 'income', date('Y-m-01'), date('Y-m-t'));
    }

    /**
     * total expense for the current month
     * @access public
     * @return float
     * @param int
     */
    public function getMonthExpense($company_id) {
        return $this->_sumByTypePeriod($company_id, 'expense', date('Y-m-01'), date('Y-m-t'));
    }

    /**
     * whether the ledger has any live transaction at all
     * (drives the empty-state "Rp 0" rendering per Phase 4.1 spec)
     * @access public
     * @return bool
     * @param int
     */
    public function hasAnyTransaction($company_id) {
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_finance_transactions');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $row = $this->db->get()->row();
        return ($row && $row->total > 0);
    }

    /**
     * count transactions today
     * @access public
     * @return int
     * @param int
     */
    public function getTodayTransactionsCount($company_id) {
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_finance_transactions');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $this->db->where('transaction_date', date('Y-m-d'));
        $row = $this->db->get()->row();
        return ($row && $row->total) ? $row->total : 0;
    }

    /**
     * get recent transactions (limit)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getRecentTransactions($company_id, $limit = 5) {
        $this->db->select('t.*, c.name as category_name');
        $this->db->from('tbl_finance_transactions t');
        $this->db->join('tbl_finance_categories c', 'c.id = t.category_id', 'left');
        $this->db->where('t.company_id', $company_id);
        $this->db->where('t.del_status', 'Live');
        $this->db->order_by('t.id', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    /**
     * sum amount by type within a date range
     * @access private
     * @return float
     * @param int
     * @param string
     * @param string
     * @param string
     */
    private function _sumByTypePeriod($company_id, $type, $from, $to) {
        $this->db->select('COALESCE(SUM(amount), 0) as total', false);
        $this->db->from('tbl_finance_transactions');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $this->db->where('type', $type);
        $this->db->where('transaction_date >=', $from);
        $this->db->where('transaction_date <=', $to);
        $row = $this->db->get()->row();
        return ($row) ? $row->total : 0;
    }
}
