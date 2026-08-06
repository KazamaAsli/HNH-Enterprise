<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.9: ACCOUNTING FOUNDATION
  # Chart of Accounts, Journal, General Ledger, Trial Balance,
  # Profit & Loss, Balance Sheet, Cash Flow, Closing.
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Accounting_model extends CI_Model {

    const TYPE_ASSET = 'Asset';
    const TYPE_LIABILITY = 'Liability';
    const TYPE_EQUITY = 'Equity';
    const TYPE_REVENUE = 'Revenue';
    const TYPE_EXPENSE = 'Expense';

    const SOURCE_FINANCE_INCOME = 'finance_income';
    const SOURCE_FINANCE_EXPENSE = 'finance_expense';
    const SOURCE_SALES_INVOICE = 'sales_invoice';
    const SOURCE_PAYMENT = 'payment';
    const SOURCE_MANUAL = 'manual';
    const SOURCE_CLOSING = 'closing';
    const SOURCE_OPENING = 'opening';

    const CLOSING_OPEN = 'Open';
    const CLOSING_CLOSED = 'Closed';

    /* ============================================================
       CHART OF ACCOUNTS
    ============================================================ */

    /**
     * Ensure the default system Chart of Accounts exists for a company.
     * Idempotent: only inserts accounts that are missing.
     * @access public
     * @return int number of accounts created
     * @param int
     */
    public function ensureDefaultAccounts($company_id) {
        $defaults = array(
            array('code' => '1000', 'name' => 'Kas', 'type' => self::TYPE_ASSET, 'system' => 1),
            array('code' => '1100', 'name' => 'Piutang Usaha', 'type' => self::TYPE_ASSET, 'system' => 1),
            array('code' => '1200', 'name' => 'Persediaan', 'type' => self::TYPE_ASSET, 'system' => 0),
            array('code' => '1300', 'name' => 'Aset Tetap', 'type' => self::TYPE_ASSET, 'system' => 0),
            array('code' => '2000', 'name' => 'Hutang Usaha', 'type' => self::TYPE_LIABILITY, 'system' => 1),
            array('code' => '2100', 'name' => 'Hutang Pajak', 'type' => self::TYPE_LIABILITY, 'system' => 0),
            array('code' => '3000', 'name' => 'Modal', 'type' => self::TYPE_EQUITY, 'system' => 1),
            array('code' => '3100', 'name' => 'Laba Ditahan', 'type' => self::TYPE_EQUITY, 'system' => 1),
            array('code' => '4000', 'name' => 'Pendapatan Penjualan', 'type' => self::TYPE_REVENUE, 'system' => 1),
            array('code' => '4100', 'name' => 'Pendapatan Lain-lain', 'type' => self::TYPE_REVENUE, 'system' => 1),
            array('code' => '5000', 'name' => 'Beban Operasional', 'type' => self::TYPE_EXPENSE, 'system' => 1),
            array('code' => '5100', 'name' => 'Beban Gaji', 'type' => self::TYPE_EXPENSE, 'system' => 0),
            array('code' => '5200', 'name' => 'Beban Sewa', 'type' => self::TYPE_EXPENSE, 'system' => 0),
            array('code' => '5300', 'name' => 'Beban Transport', 'type' => self::TYPE_EXPENSE, 'system' => 0),
            array('code' => '5400', 'name' => 'Beban Internet & Listrik', 'type' => self::TYPE_EXPENSE, 'system' => 0),
            array('code' => '5500', 'name' => 'Beban Pemasaran', 'type' => self::TYPE_EXPENSE, 'system' => 0),
        );
        $created = 0;
        foreach ($defaults as $acc) {
            $this->db->where('company_id', $company_id);
            $this->db->where('account_code', $acc['code']);
            $this->db->where('del_status', 'Live');
            $exists = $this->db->get('tbl_chart_of_accounts')->row();
            if ($exists) {
                continue;
            }
            $this->db->insert('tbl_chart_of_accounts', array(
                'account_code' => $acc['code'],
                'account_name' => $acc['name'],
                'account_type' => $acc['type'],
                'is_system' => $acc['system'],
                'is_active' => 1,
                'company_id' => $company_id,
                'created_date' => date('Y-m-d H:i:s'),
                'del_status' => 'Live',
            ));
            $created++;
        }
        return $created;
    }

    /**
     * List Chart of Accounts, optional type filter.
     * @access public
     * @return object
     * @param int
     * @param string
     */
    public function getChartOfAccounts($company_id, $type = '') {
        $this->db->select('*');
        $this->db->from('tbl_chart_of_accounts');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        if ($type != '') {
            $this->db->where('account_type', $type);
        }
        $this->db->order_by('account_code', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Get one account by id (company scoped).
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getAccountById($id, $company_id = null) {
        $this->db->select('*');
        $this->db->from('tbl_chart_of_accounts');
        $this->db->where('id', $id);
        if ($company_id) {
            $this->db->where('company_id', $company_id);
        }
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    /**
     * Find a live account by code (company scoped).
     * @access public
     * @return object
     * @param int
     * @param string
     */
    public function getAccountByCode($company_id, $code) {
        $this->db->select('*');
        $this->db->from('tbl_chart_of_accounts');
        $this->db->where('company_id', $company_id);
        $this->db->where('account_code', $code);
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    /**
     * Create an account.
     * @access public
     * @return bool
     * @param array
     */
    public function insertAccount($data) {
        return $this->db->insert('tbl_chart_of_accounts', $data);
    }

    /**
     * Update an account (company scoped).
     * @access public
     * @return bool
     * @param array
     * @param int
     * @param int
     */
    public function updateAccount($data, $id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        return $this->db->update('tbl_chart_of_accounts', $data);
    }

    /**
     * Soft-delete an account. System accounts (used by the journal engine)
     * cannot be deleted.
     * @access public
     * @return array {success, error}
     * @param int
     * @param int
     */
    public function deleteAccount($id, $company_id) {
        $account = $this->getAccountById($id, $company_id);
        if (!$account) {
            return array('success' => false, 'error' => 'account_not_found');
        }
        if ((int)$account->is_system === 1) {
            return array('success' => false, 'error' => 'system_account_protected');
        }
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_chart_of_accounts', array('del_status' => 'Deleted'));
        return array('success' => true, 'error' => '');
    }

    /**
     * Find the account mapped to a finance category (or the fallback by type).
     * @access public
     * @return object
     * @param int
     * @param int
     * @param string
     */
    public function resolveCategoryAccount($company_id, $category_id, $type) {
        if ($category_id) {
            $this->db->select('c.*, coa.id as account_id, coa.account_code, coa.account_name, coa.account_type');
            $this->db->from('tbl_finance_categories c');
            $this->db->join('tbl_chart_of_accounts coa', 'coa.id = c.account_id', 'left');
            $this->db->where('c.id', $category_id);
            $this->db->where('c.company_id', $company_id);
            $row = $this->db->get()->row();
            if ($row && $row->account_id) {
                return $row;
            }
        }
        $fallback = ($type === 'income') ? '4100' : '5000';
        return $this->getAccountByCode($company_id, $fallback);
    }

    /**
     * Resolve the cash (petty cash) account; falls back to 1000 Kas.
     * @access public
     * @return object
     * @param int
     */
    public function getCashAccount($company_id) {
        return $this->getAccountByCode($company_id, '1000');
    }

    /* ============================================================
       READINESS GUARD
    ============================================================ */

    /**
     * True when the accounting tables exist (migration applied) and the
     * default Chart of Accounts is seeded for the company. Auto-posting
     * hooks call this first so older installations without the Phase 4.9
     * migration never break.
     * @access public
     * @return bool
     * @param int
     */
    public function isAccountingReady($company_id) {
        if (!$this->db->table_exists('tbl_chart_of_accounts')) {
            return false;
        }
        $this->ensureDefaultAccounts($company_id);
        return true;
    }

    /* ============================================================
       JOURNAL NUMBERING (atomic reservation)
    ============================================================ */

    /**
     * Reserve the next journal number JRN-YYYYMM-000001 atomically.
     * @access public
     * @return string|false
     * @param int
     */
    public function reserveJournalNumber($company_id) {
        $period = date('Y-m');
        $now = date('Y-m-d H:i:s');
        $this->db->query(
            "INSERT INTO tbl_accounting_sequences (company_id, period, last_number, updated_date)
             VALUES (?, ?, 0, ?)
             ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)",
            array($company_id, $period, $now)
        );
        $sequence = $this->db->query(
            'SELECT last_number FROM tbl_accounting_sequences
             WHERE company_id = ? AND period = ? FOR UPDATE',
            array($company_id, $period)
        )->row();
        if (!$sequence) {
            return false;
        }
        $next = ((int)$sequence->last_number) + 1;
        $this->db->where('company_id', $company_id);
        $this->db->where('period', $period);
        $this->db->update('tbl_accounting_sequences', array(
            'last_number' => $next,
            'updated_date' => $now,
        ));
        return 'JRN-' . $period . '-' . str_pad($next, 6, '0', STR_PAD_LEFT);
    }

    /* ============================================================
       JOURNAL POSTING ENGINE
    ============================================================ */

    /**
     * Validate that a journal line set is balanced (debits == credits)
     * and that every line carries exactly one non-zero side.
     * @access public
     * @return array {ok, debit, credit, error}
     * @param array
     */
    public function validateJournalLines($lines) {
        $debit = 0.0;
        $credit = 0.0;
        foreach ($lines as $line) {
            $d = isset($line['debit']) ? (float)$line['debit'] : 0.0;
            $c = isset($line['credit']) ? (float)$line['credit'] : 0.0;
            if ($d < 0 || $c < 0) {
                return array('ok' => false, 'debit' => $debit, 'credit' => $credit, 'error' => 'negative_amount');
            }
            if ($d > 0 && $c > 0) {
                return array('ok' => false, 'debit' => $debit, 'credit' => $credit, 'error' => 'both_sides');
            }
            if ($d == 0 && $c == 0) {
                return array('ok' => false, 'debit' => $debit, 'credit' => $credit, 'error' => 'zero_amount');
            }
            $debit += $d;
            $credit += $c;
        }
        if (abs($debit - $credit) > 0.009) {
            return array('ok' => false, 'debit' => $debit, 'credit' => $credit, 'error' => 'unbalanced');
        }
        return array('ok' => true, 'debit' => $debit, 'credit' => $credit, 'error' => '');
    }

    /**
     * Post a journal (header + lines) inside a transaction. The journal
     * number is reserved atomically and the balance rule is enforced.
     * @access public
     * @return array {success, id, journal_no, error}
     * @param int
     * @param array  journal header {journal_date, source_type, source_id, note}
     * @param array  journal lines [{account_id, debit, credit}]
     * @param int
     */
    public function postJournal($company_id, $header, $lines, $user_id) {
        $valid = $this->validateJournalLines($lines);
        if (!$valid['ok']) {
            return array('success' => false, 'id' => 0, 'journal_no' => '', 'error' => $valid['error']);
        }

        $source_type = isset($header['source_type']) ? $header['source_type'] : self::SOURCE_MANUAL;
        $source_id = isset($header['source_id']) ? $header['source_id'] : null;
        $journal_date = isset($header['journal_date']) && $header['journal_date'] != ''
            ? $header['journal_date']
            : date('Y-m-d');

        $this->db->trans_begin();

        $journal_no = $this->reserveJournalNumber($company_id);
        if (!$journal_no) {
            $this->db->trans_rollback();
            return array('success' => false, 'id' => 0, 'journal_no' => '', 'error' => 'number_generation_failed');
        }

        // idempotency: never duplicate a source-backed journal
        if ($source_id !== null && $source_id !== '') {
            $this->db->where('company_id', $company_id);
            $this->db->where('source_type', $source_type);
            $this->db->where('source_id', $source_id);
            $this->db->where('del_status', 'Live');
            $existing = $this->db->get('tbl_journals')->row();
            if ($existing) {
                $this->db->trans_rollback();
                return array('success' => false, 'id' => $existing->id, 'journal_no' => $existing->journal_no, 'error' => 'source_already_posted');
            }
        }

        $this->db->insert('tbl_journals', array(
            'journal_no' => $journal_no,
            'journal_date' => $journal_date,
            'source_type' => $source_type,
            'source_id' => $source_id,
            'note' => isset($header['note']) ? $header['note'] : null,
            'company_id' => $company_id,
            'created_by' => $user_id,
            'created_date' => date('Y-m-d H:i:s'),
            'del_status' => 'Live',
        ));
        $journal_id = $this->db->insert_id();

        foreach ($lines as $line) {
            $this->db->insert('tbl_journal_lines', array(
                'journal_id' => $journal_id,
                'account_id' => $line['account_id'],
                'debit' => round(isset($line['debit']) ? (float)$line['debit'] : 0, 2),
                'credit' => round(isset($line['credit']) ? (float)$line['credit'] : 0, 2),
                'company_id' => $company_id,
                'del_status' => 'Live',
            ));
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'id' => 0, 'journal_no' => '', 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true, 'id' => $journal_id, 'journal_no' => $journal_no, 'error' => '');
    }

    /**
     * Remove a source-backed journal. Auto-generated journals are fully
     * reproducible from their source, so the header is hard-deleted (the
     * lines cascade via fk_journal_lines_journal) — a soft delete would keep
     * the row occupying uq_company_source and block the re-post on edit.
     * Used when the source transaction is edited, voided or deleted.
     * @access public
     * @return bool
     * @param int
     * @param string
     * @param int
     */
    public function removeJournalBySource($company_id, $source_type, $source_id) {
        $this->db->where('company_id', $company_id);
        $this->db->where('source_type', $source_type);
        $this->db->where('source_id', $source_id);
        $this->db->delete('tbl_journals');
        return $this->db->affected_rows() > 0;
    }

    /**
     * Get journals by company scope with optional filters.
     * @access public
     * @return object
     * @param int
     * @param array
     */
    public function getJournalsByCompanyId($company_id, $filters = array()) {
        $this->db->select('j.*, u.full_name as created_by_name');
        $this->db->from('tbl_journals j');
        $this->db->join('tbl_users u', 'u.id = j.created_by', 'left');
        $this->db->where('j.company_id', $company_id);
        $this->db->where('j.del_status', 'Live');

        if (!empty($filters['search'])) {
            $term = $filters['search'];
            $this->db->group_start();
            $this->db->like('j.journal_no', $term);
            $this->db->or_like('j.note', $term);
            $this->db->group_end();
        }
        if (!empty($filters['source_type'])) {
            $this->db->where('j.source_type', $filters['source_type']);
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('j.journal_date >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('j.journal_date <=', $filters['date_to']);
        }

        $this->db->order_by('j.id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Get a journal header by id (company scoped).
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getJournalById($id, $company_id = null) {
        $this->db->select('j.*, u.full_name as created_by_name');
        $this->db->from('tbl_journals j');
        $this->db->join('tbl_users u', 'u.id = j.created_by', 'left');
        $this->db->where('j.id', $id);
        if ($company_id) {
            $this->db->where('j.company_id', $company_id);
        }
        $this->db->where('j.del_status', 'Live');
        return $this->db->get()->row();
    }

    /**
     * Get journal lines with account context for a journal.
     * @access public
     * @return object
     * @param int
     */
    public function getJournalLines($journal_id) {
        $this->db->select('jl.*, coa.account_code, coa.account_name, coa.account_type');
        $this->db->from('tbl_journal_lines jl');
        $this->db->join('tbl_chart_of_accounts coa', 'coa.id = jl.account_id', 'left');
        $this->db->where('jl.journal_id', $journal_id);
        $this->db->where('jl.del_status', 'Live');
        $this->db->order_by('jl.id', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Delete a journal (soft). Source-backed journals are deleted via
     * removeJournalBySource so the source flow stays in charge.
     * @access public
     * @return array {success, error}
     * @param int
     * @param int
     */
    public function deleteJournal($id, $company_id) {
        $journal = $this->getJournalById($id, $company_id);
        if (!$journal) {
            return array('success' => false, 'error' => 'journal_not_found');
        }
        if ($journal->source_type !== self::SOURCE_MANUAL && $journal->source_id) {
            return array('success' => false, 'error' => 'source_journal_protected');
        }
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_journals', array('del_status' => 'Deleted'));
        return array('success' => true, 'error' => '');
    }

    /* ============================================================
       AUTO-POSTING FROM FINANCE / INVOICE / PAYMENT
    ============================================================ */

    /**
     * Post (or re-post) the journal for a finance income transaction:
     * Dr Kas | Cr revenue account (from category mapping, fallback 4100).
     * @access public
     * @return array {success, error}
     * @param object  finance transaction row
     * @param int
     * @param int
     */
    public function syncFinanceIncomeJournal($transaction, $company_id, $user_id) {
        $this->removeJournalBySource($company_id, self::SOURCE_FINANCE_INCOME, $transaction->id);
        $cash = $this->getCashAccount($company_id);
        $revenue = $this->resolveCategoryAccount($company_id, $transaction->category_id, 'income');
        if (!$cash || !$revenue) {
            return array('success' => false, 'error' => 'account_missing');
        }
        $amount = (float)$transaction->amount;
        $result = $this->postJournal($company_id, array(
            'journal_date' => $transaction->transaction_date,
            'source_type' => self::SOURCE_FINANCE_INCOME,
            'source_id' => $transaction->id,
            'note' => $transaction->transaction_no . ' - ' . $transaction->note,
        ), array(
            array('account_id' => $cash->id, 'debit' => $amount, 'credit' => 0),
            array('account_id' => $revenue->id, 'debit' => 0, 'credit' => $amount),
        ), $user_id);
        if (!$result['success']) {
            return array('success' => false, 'error' => $result['error']);
        }
        return array('success' => true, 'error' => '');
    }

    /**
     * Route a finance transaction to the correct auto-posting sync by type.
     * @access public
     * @return array {success, error}
     * @param object  finance transaction row
     * @param int
     * @param int
     */
    public function syncFinanceJournal($transaction, $company_id, $user_id) {
        if (!$transaction) {
            return array('success' => false, 'error' => 'transaction_missing');
        }
        if ($transaction->type === 'income') {
            return $this->syncFinanceIncomeJournal($transaction, $company_id, $user_id);
        }
        if ($transaction->type === 'expense') {
            return $this->syncFinanceExpenseJournal($transaction, $company_id, $user_id);
        }
        return array('success' => false, 'error' => 'invalid_transaction_type');
    }

    /**
     * Post (or re-post) the journal for a finance expense transaction:
     * Dr expense account (from category mapping, fallback 5000) | Cr Kas.
     * @access public
     * @return array {success, error}
     * @param object  finance transaction row
     * @param int
     * @param int
     */
    public function syncFinanceExpenseJournal($transaction, $company_id, $user_id) {
        $this->removeJournalBySource($company_id, self::SOURCE_FINANCE_EXPENSE, $transaction->id);
        $cash = $this->getCashAccount($company_id);
        $expense = $this->resolveCategoryAccount($company_id, $transaction->category_id, 'expense');
        if (!$cash || !$expense) {
            return array('success' => false, 'error' => 'account_missing');
        }
        $amount = (float)$transaction->amount;
        $result = $this->postJournal($company_id, array(
            'journal_date' => $transaction->transaction_date,
            'source_type' => self::SOURCE_FINANCE_EXPENSE,
            'source_id' => $transaction->id,
            'note' => $transaction->transaction_no . ' - ' . $transaction->note,
        ), array(
            array('account_id' => $expense->id, 'debit' => $amount, 'credit' => 0),
            array('account_id' => $cash->id, 'debit' => 0, 'credit' => $amount),
        ), $user_id);
        if (!$result['success']) {
            return array('success' => false, 'error' => $result['error']);
        }
        return array('success' => true, 'error' => '');
    }

    /**
     * Post (or re-post) the journal for an issued sales invoice:
     * Dr Piutang Usaha (grand_total) | Cr Pendapatan Penjualan + Hutang Pajak.
     * @access public
     * @return array {success, error}
     * @param object  sales invoice row
     * @param int
     * @param int
     */
    public function syncInvoiceJournal($invoice, $company_id, $user_id) {
        $this->removeJournalBySource($company_id, self::SOURCE_SALES_INVOICE, $invoice->id);
        $receivable = $this->getAccountByCode($company_id, '1100');
        $revenue = $this->getAccountByCode($company_id, '4000');
        if (!$receivable || !$revenue) {
            return array('success' => false, 'error' => 'account_missing');
        }
        $total = (float)$invoice->grand_total;
        $tax = (float)$invoice->tax_amount;
        $revenue_amount = round($total - $tax, 2);
        $lines = array(
            array('account_id' => $receivable->id, 'debit' => $total, 'credit' => 0),
            array('account_id' => $revenue->id, 'debit' => 0, 'credit' => $revenue_amount),
        );
        if ($tax > 0) {
            $tax_account = $this->getAccountByCode($company_id, '2100');
            if (!$tax_account) {
                return array('success' => false, 'error' => 'tax_account_missing');
            }
            $lines[] = array('account_id' => $tax_account->id, 'debit' => 0, 'credit' => $tax);
        }
        $result = $this->postJournal($company_id, array(
            'journal_date' => $invoice->invoice_date,
            'source_type' => self::SOURCE_SALES_INVOICE,
            'source_id' => $invoice->id,
            'note' => $invoice->invoice_no . ' - ' . ($invoice->billing_name ? $invoice->billing_name : ''),
        ), $lines, $user_id);
        if (!$result['success']) {
            return array('success' => false, 'error' => $result['error']);
        }
        return array('success' => true, 'error' => '');
    }

    /**
     * Post (or re-post) the journal for a received payment allocation:
     * Dr Kas | Cr Piutang Usaha.
     * @access public
     * @return array {success, error}
     * @param object  payment allocation row
     * @param int
     * @param int
     */
    public function syncPaymentJournal($payment, $company_id, $user_id) {
        $this->removeJournalBySource($company_id, self::SOURCE_PAYMENT, $payment->id);
        $cash = $this->getCashAccount($company_id);
        $receivable = $this->getAccountByCode($company_id, '1100');
        if (!$cash || !$receivable) {
            return array('success' => false, 'error' => 'account_missing');
        }
        $amount = (float)$payment->amount;
        $result = $this->postJournal($company_id, array(
            'journal_date' => $payment->payment_date,
            'source_type' => self::SOURCE_PAYMENT,
            'source_id' => $payment->id,
            'note' => $payment->payment_reference . ' - ' . ($payment->invoice_no ? $payment->invoice_no : ''),
        ), array(
            array('account_id' => $cash->id, 'debit' => $amount, 'credit' => 0),
            array('account_id' => $receivable->id, 'debit' => 0, 'credit' => $amount),
        ), $user_id);
        if (!$result['success']) {
            return array('success' => false, 'error' => $result['error']);
        }
        return array('success' => true, 'error' => '');
    }

    /**
     * Post (or re-post) the journal for an invoice by id (only when the
     * invoice is live and not draft/cancelled).
     * @access public
     * @return array {success, error}
     * @param int
     * @param int
     * @param int
     */
    public function syncInvoiceJournalById($invoice_id, $company_id, $user_id) {
        $this->db->select('*');
        $this->db->from('tbl_sales_invoices');
        $this->db->where('id', $invoice_id);
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $invoice = $this->db->get()->row();
        if (!$invoice) {
            return array('success' => false, 'error' => 'invoice_not_found');
        }
        if (in_array($invoice->status, array('Draft', 'Cancelled'), true)) {
            return array('success' => true, 'error' => '');
        }
        return $this->syncInvoiceJournal($invoice, $company_id, $user_id);
    }

    /**
     * Post (or re-post) the journal for a payment allocation by id.
     * @access public
     * @return array {success, error}
     * @param int
     * @param int
     * @param int
     */
    public function syncPaymentJournalById($payment_id, $company_id, $user_id) {
        $this->db->select('p.*, i.invoice_no');
        $this->db->from('tbl_sales_invoice_payment_allocations p');
        $this->db->join('tbl_sales_invoices i', 'i.id = p.sales_invoice_id', 'left');
        $this->db->where('p.id', $payment_id);
        $this->db->where('p.company_id', $company_id);
        $this->db->where('p.del_status', 'Live');
        $payment = $this->db->get()->row();
        if (!$payment) {
            return array('success' => false, 'error' => 'payment_not_found');
        }
        if ($payment->status !== 'Posted') {
            $this->removeJournalBySource($company_id, self::SOURCE_PAYMENT, $payment->id);
            return array('success' => true, 'error' => '');
        }
        return $this->syncPaymentJournal($payment, $company_id, $user_id);
    }

    /* ============================================================
       GENERAL LEDGER
    ============================================================ */

    /**
     * General Ledger: journal lines for one account (or all accounts) within
     * a date range, with a running balance.
     * @access public
     * @return object
     * @param int
     * @param int|string  account id or '' for all
     * @param string
     * @param string
     */
    public function getGeneralLedger($company_id, $account_id = '', $from = '', $to = '') {
        $this->db->select('jl.id as line_id, j.journal_no, j.journal_date, j.source_type, j.note,
                           coa.account_code, coa.account_name, coa.account_type,
                           jl.debit, jl.credit');
        $this->db->from('tbl_journal_lines jl');
        $this->db->join('tbl_journals j', 'j.id = jl.journal_id', 'inner');
        $this->db->join('tbl_chart_of_accounts coa', 'coa.id = jl.account_id', 'left');
        $this->db->where('jl.company_id', $company_id);
        $this->db->where('jl.del_status', 'Live');
        $this->db->where('j.del_status', 'Live');
        if ($account_id != '') {
            $this->db->where('jl.account_id', $account_id);
        }
        if ($from != '') {
            $this->db->where('j.journal_date >=', $from);
        }
        if ($to != '') {
            $this->db->where('j.journal_date <=', $to);
        }
        $this->db->order_by('coa.account_code', 'ASC');
        $this->db->order_by('j.journal_date', 'ASC');
        $this->db->order_by('j.id', 'ASC');
        $rows = $this->db->get()->result();

        // running balance per account based on normal balance side
        $balance = array();
        foreach ($rows as $row) {
            $key = $row->account_code;
            if (!isset($balance[$key])) {
                $balance[$key] = 0.0;
            }
            $dr = (float)$row->debit;
            $cr = (float)$row->credit;
            $balance[$key] += $dr - $cr;
            $row->balance = round($balance[$key], 2);
        }
        return $rows;
    }

    /* ============================================================
       TRIAL BALANCE
    ============================================================ */

    /**
     * Trial Balance: per-account debit/credit totals with net balance.
     * @access public
     * @return object
     * @param int
     * @param string
     * @param string
     */
    public function getTrialBalance($company_id, $from = '', $to = '') {
        $this->db->select('coa.id, coa.account_code, coa.account_name, coa.account_type,
                           COALESCE(SUM(jl.debit), 0) as total_debit,
                           COALESCE(SUM(jl.credit), 0) as total_credit');
        $this->db->from('tbl_journal_lines jl');
        $this->db->join('tbl_journals j', 'j.id = jl.journal_id', 'inner');
        $this->db->join('tbl_chart_of_accounts coa', 'coa.id = jl.account_id', 'left');
        $this->db->where('jl.company_id', $company_id);
        $this->db->where('jl.del_status', 'Live');
        $this->db->where('j.del_status', 'Live');
        if ($from != '') {
            $this->db->where('j.journal_date >=', $from);
        }
        if ($to != '') {
            $this->db->where('j.journal_date <=', $to);
        }
        $this->db->group_by('coa.id, coa.account_code, coa.account_name, coa.account_type');
        $this->db->order_by('coa.account_code', 'ASC');
        $rows = $this->db->get()->result();
        foreach ($rows as $row) {
            $row->net_balance = round((float)$row->total_debit - (float)$row->total_credit, 2);
        }
        return $rows;
    }

    /* ============================================================
       PROFIT & LOSS
    ============================================================ */

    /**
     * Profit & Loss for a period: revenue lines, expense lines and totals.
     * @access public
     * @return array {rows, total_revenue, total_expense, net}
     * @param int
     * @param string
     * @param string
     */
    public function getProfitLoss($company_id, $from = '', $to = '') {
        $this->db->select('coa.account_code, coa.account_name,
                           COALESCE(SUM(jl.debit), 0) as total_debit,
                           COALESCE(SUM(jl.credit), 0) as total_credit');
        $this->db->from('tbl_journal_lines jl');
        $this->db->join('tbl_journals j', 'j.id = jl.journal_id', 'inner');
        $this->db->join('tbl_chart_of_accounts coa', 'coa.id = jl.account_id', 'left');
        $this->db->where('jl.company_id', $company_id);
        $this->db->where('jl.del_status', 'Live');
        $this->db->where('j.del_status', 'Live');
        $this->db->where_in('coa.account_type', array(self::TYPE_REVENUE, self::TYPE_EXPENSE));
        if ($from != '') {
            $this->db->where('j.journal_date >=', $from);
        }
        if ($to != '') {
            $this->db->where('j.journal_date <=', $to);
        }
        $this->db->group_by('coa.account_code, coa.account_name');
        $this->db->order_by('coa.account_code', 'ASC');
        $rows = $this->db->get()->result();

        $total_revenue = 0.0;
        $total_expense = 0.0;
        foreach ($rows as $row) {
            // revenue is credit-natured, expense is debit-natured
            if ($row->account_type === self::TYPE_REVENUE) {
                $row->amount = round((float)$row->total_credit - (float)$row->total_debit, 2);
                $total_revenue += $row->amount;
            } else {
                $row->amount = round((float)$row->total_debit - (float)$row->total_credit, 2);
                $total_expense += $row->amount;
            }
        }
        return array(
            'rows' => $rows,
            'total_revenue' => round($total_revenue, 2),
            'total_expense' => round($total_expense, 2),
            'net' => round($total_revenue - $total_expense, 2),
        );
    }

    /* ============================================================
       BALANCE SHEET
    ============================================================ */

    /**
     * Balance Sheet as of a date: asset/liability/equity balances plus the
     * accumulated P&L for the period up to the date.
     * @access public
     * @return array
     * @param int
     * @param string
     */
    public function getBalanceSheet($company_id, $as_of = '') {
        $as_of = ($as_of == '') ? date('Y-m-d') : $as_of;
        $from = substr($as_of, 0, 7) . '-01';

        $this->db->select('coa.id, coa.account_code, coa.account_name, coa.account_type,
                           COALESCE(SUM(jl.debit), 0) as total_debit,
                           COALESCE(SUM(jl.credit), 0) as total_credit');
        $this->db->from('tbl_journal_lines jl');
        $this->db->join('tbl_journals j', 'j.id = jl.journal_id', 'inner');
        $this->db->join('tbl_chart_of_accounts coa', 'coa.id = jl.account_id', 'left');
        $this->db->where('jl.company_id', $company_id);
        $this->db->where('jl.del_status', 'Live');
        $this->db->where('j.del_status', 'Live');
        $this->db->where('j.journal_date <=', $as_of);
        $this->db->where_in('coa.account_type', array(self::TYPE_ASSET, self::TYPE_LIABILITY, self::TYPE_EQUITY));
        $this->db->group_by('coa.id, coa.account_code, coa.account_name, coa.account_type');
        $this->db->order_by('coa.account_code', 'ASC');
        $rows = $this->db->get()->result();

        $assets = array();
        $liabilities = array();
        $equity = array();
        $total_assets = 0.0;
        $total_liabilities = 0.0;
        $total_equity = 0.0;
        foreach ($rows as $row) {
            // normal-side convention: assets are debit-natured, liabilities
            // and equity are credit-natured
            $balance = round((float)$row->total_debit - (float)$row->total_credit, 2);
            if ($row->account_type === self::TYPE_LIABILITY || $row->account_type === self::TYPE_EQUITY) {
                $balance = round((float)$row->total_credit - (float)$row->total_debit, 2);
            }
            $row->balance = $balance;
            if ($row->account_type === self::TYPE_ASSET) {
                $assets[] = $row;
                $total_assets += $balance;
            } elseif ($row->account_type === self::TYPE_LIABILITY) {
                $liabilities[] = $row;
                $total_liabilities += $balance;
            } else {
                $equity[] = $row;
                $total_equity += $balance;
            }
        }

        $pl = $this->getProfitLoss($company_id, $from, $as_of);
        $retained = round($total_equity + $pl['net'], 2);

        return array(
            'assets' => $assets,
            'liabilities' => $liabilities,
            'equity' => $equity,
            'total_assets' => round($total_assets, 2),
            'total_liabilities' => round($total_liabilities, 2),
            'total_equity' => round($total_equity, 2),
            'total_liabilities_equity' => round($total_liabilities + $total_equity + $pl['net'], 2),
            'net_income' => $pl['net'],
            'retained_earnings' => $retained,
            'as_of' => $as_of,
        );
    }

    /* ============================================================
       CASH FLOW
    ============================================================ */

    /**
     * Cash Flow summary: cash movement through the 1000 Kas account within a
     * period, grouped by source type.
     * @access public
     * @return array {rows, inflow, outflow, net, opening, closing}
     * @param int
     * @param string
     * @param string
     */
    public function getCashFlow($company_id, $from = '', $to = '') {
        $from = ($from == '') ? date('Y-m-01') : $from;
        $to = ($to == '') ? date('Y-m-d') : $to;

        $cash = $this->getCashAccount($company_id);
        $opening = 0.0;
        if ($cash) {
            $this->db->select('COALESCE(SUM(jl.debit), 0) as total_debit, COALESCE(SUM(jl.credit), 0) as total_credit');
            $this->db->from('tbl_journal_lines jl');
            $this->db->join('tbl_journals j', 'j.id = jl.journal_id', 'inner');
            $this->db->where('jl.account_id', $cash->id);
            $this->db->where('jl.company_id', $company_id);
            $this->db->where('jl.del_status', 'Live');
            $this->db->where('j.del_status', 'Live');
            $this->db->where('j.journal_date <', $from);
            $before = $this->db->get()->row();
            $opening = round((float)$before->total_debit - (float)$before->total_credit, 2);
        }

        if (!$cash) {
            return array(
                'rows' => array(),
                'inflow' => 0.0,
                'outflow' => 0.0,
                'net' => 0.0,
                'opening' => $opening,
                'closing' => $opening,
                'from' => $from,
                'to' => $to,
            );
        }

        $this->db->select('j.source_type,
                           COALESCE(SUM(jl.debit), 0) as inflow,
                           COALESCE(SUM(jl.credit), 0) as outflow');
        $this->db->from('tbl_journal_lines jl');
        $this->db->join('tbl_journals j', 'j.id = jl.journal_id', 'inner');
        $this->db->where('jl.account_id', $cash->id);
        $this->db->where('jl.company_id', $company_id);
        $this->db->where('jl.del_status', 'Live');
        $this->db->where('j.del_status', 'Live');
        $this->db->where('j.journal_date >=', $from);
        $this->db->where('j.journal_date <=', $to);
        $this->db->group_by('j.source_type');
        $this->db->order_by('j.source_type', 'ASC');
        $rows = $this->db->get()->result();

        $total_in = 0.0;
        $total_out = 0.0;
        foreach ($rows as $row) {
            $row->inflow = round((float)$row->inflow, 2);
            $row->outflow = round((float)$row->outflow, 2);
            $row->net = round($row->inflow - $row->outflow, 2);
            $total_in += $row->inflow;
            $total_out += $row->outflow;
        }
        return array(
            'rows' => $rows,
            'inflow' => round($total_in, 2),
            'outflow' => round($total_out, 2),
            'net' => round($total_in - $total_out, 2),
            'opening' => $opening,
            'closing' => round($opening + $total_in - $total_out, 2),
            'from' => $from,
            'to' => $to,
        );
    }

    /* ============================================================
       CLOSING (PERIOD)
    ============================================================ */

    /**
     * List period closings for the company.
     * @access public
     * @return object
     * @param int
     */
    public function getClosings($company_id) {
        $this->db->select('c.*, u.full_name as closed_by_name');
        $this->db->from('tbl_accounting_closings c');
        $this->db->join('tbl_users u', 'u.id = c.closed_by', 'left');
        $this->db->where('c.company_id', $company_id);
        $this->db->where('c.del_status', 'Live');
        $this->db->order_by('c.period', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Whether a period is closed.
     * @access public
     * @return bool
     * @param int
     * @param string
     */
    public function isPeriodClosed($company_id, $period) {
        $this->db->select('id');
        $this->db->from('tbl_accounting_closings');
        $this->db->where('company_id', $company_id);
        $this->db->where('period', $period);
        $this->db->where('status', self::CLOSING_CLOSED);
        $this->db->where('del_status', 'Live');
        return (bool)$this->db->get()->row();
    }

    /**
     * Close a period (creates the closing row and a closing journal entry
     * transferring net income to retained earnings).
     * @access public
     * @return array {success, error}
     * @param int
     * @param string
     * @param int
     * @param string
     */
    public function closePeriod($company_id, $period, $user_id, $notes = '') {
        if (!preg_match('/^\d{4}-\d{2}$/', $period)) {
            return array('success' => false, 'error' => 'invalid_period');
        }
        if ($this->isPeriodClosed($company_id, $period)) {
            return array('success' => false, 'error' => 'period_already_closed');
        }
        $this->db->trans_begin();

        $from = $period . '-01';
        $to = date('Y-m-t', strtotime($from));
        $pl = $this->getProfitLoss($company_id, $from, $to);

        // Close P&L into retained earnings when there is a non-zero net.
        if (abs($pl['net']) > 0.009) {
            $retained = $this->getAccountByCode($company_id, '3100');
            $net = $pl['net'];
            if (!$retained) {
                $this->db->trans_rollback();
                return array('success' => false, 'error' => 'retained_account_missing');
            }
            // Build one closing entry: Dr/Cr each P&L account to zero,
            // balancing against retained earnings.
            $lines = array();
            $dr = 0.0;
            $cr = 0.0;
            foreach ($pl['rows'] as $row) {
                if (abs($row->amount) <= 0.009) {
                    continue;
                }
                $account = $this->getAccountByCode($company_id, $row->account_code);
                if (!$account) {
                    continue;
                }
                $abs_amount = abs($row->amount);
                if ($row->account_type === self::TYPE_REVENUE) {
                    // revenue has credit balance -> debit to close (a negative
                    // amount means a debit balance, so credit it instead)
                    if ($row->amount > 0) {
                        $lines[] = array('account_id' => $account->id, 'debit' => $abs_amount, 'credit' => 0);
                        $dr += $abs_amount;
                    } else {
                        $lines[] = array('account_id' => $account->id, 'debit' => 0, 'credit' => $abs_amount);
                        $cr += $abs_amount;
                    }
                } else {
                    // expense has debit balance -> credit to close
                    if ($row->amount > 0) {
                        $lines[] = array('account_id' => $account->id, 'debit' => 0, 'credit' => $abs_amount);
                        $cr += $abs_amount;
                    } else {
                        $lines[] = array('account_id' => $account->id, 'debit' => $abs_amount, 'credit' => 0);
                        $dr += $abs_amount;
                    }
                }
            }
            if (abs($dr - $cr) > 0.009) {
                // the difference goes to retained earnings
                if ($dr > $cr) {
                    $lines[] = array('account_id' => $retained->id, 'debit' => 0, 'credit' => round($dr - $cr, 2));
                } else {
                    $lines[] = array('account_id' => $retained->id, 'debit' => round($cr - $dr, 2), 'credit' => 0);
                }
            }
            if (!empty($lines)) {
                $journal = $this->postJournal($company_id, array(
                    'journal_date' => $to,
                    'source_type' => self::SOURCE_CLOSING,
                    'source_id' => null,
                    'note' => lang('closing_entry_note') . ' ' . $period,
                ), $lines, $user_id);
                if (!$journal['success'] && $journal['error'] !== 'source_already_posted') {
                    $this->db->trans_rollback();
                    return array('success' => false, 'error' => $journal['error']);
                }
            }
        }

        $this->db->insert('tbl_accounting_closings', array(
            'company_id' => $company_id,
            'period' => $period,
            'status' => self::CLOSING_CLOSED,
            'closed_by' => $user_id,
            'closed_date' => date('Y-m-d H:i:s'),
            'notes' => $notes,
            'del_status' => 'Live',
        ));

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true, 'error' => '');
    }

    /**
     * Re-open a closed period (removes the closing row only; the closing
     * journal stays as an audit trail).
     * @access public
     * @return array {success, error}
     * @param int
     * @param string
     */
    public function reopenPeriod($company_id, $period) {
        $this->db->where('company_id', $company_id);
        $this->db->where('period', $period);
        $this->db->where('del_status', 'Live');
        $this->db->update('tbl_accounting_closings', array('del_status' => 'Deleted'));
        return array('success' => true, 'error' => '');
    }
}
