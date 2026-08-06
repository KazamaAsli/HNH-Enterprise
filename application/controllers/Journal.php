<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.9: ACCOUNTING FOUNDATION - JOURNAL
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Journal extends Cl_Controller {

    private $access_controller = '537';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Accounting_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        $method = $this->uri->segment(2);
        $permissions = array(
            '' => 'view', 'index' => 'view', 'details' => 'view',
            // addEdit without an id creates a journal; with an id edits it.
            'addEdit' => ($this->uri->segment(3)) ? 'update' : 'add',
            'delete' => 'delete',
        );
        if (!isset($permissions[$method])) {
            $this->denyAccess();
            return;
        }
        if (!checkAccess($this->access_controller, $permissions[$method])) {
            $this->denyAccess();
        }
    }

    public function index() {
        $company_id = $this->session->userdata('company_id');
        $filters = array(
            'search' => htmlspecialcharscustom($this->input->get('search')),
            'source_type' => htmlspecialcharscustom($this->input->get('source_type')),
            'date_from' => htmlspecialcharscustom($this->input->get('date_from')),
            'date_to' => htmlspecialcharscustom($this->input->get('date_to')),
        );
        $data = array();
        $data['journals'] = $this->Accounting_model->getJournalsByCompanyId($company_id, $filters);
        $data['filters'] = $filters;
        $data['main_content'] = $this->load->view('journal/list', $data, true);
        $this->load->view('userHome', $data);
    }

    public function details($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $journal = $this->Accounting_model->getJournalById($id, $company_id);
        if (!$journal) {
            $this->denyToList();
        }
        $data = array();
        $data['item'] = $journal;
        $data['lines'] = $this->Accounting_model->getJournalLines($id);
        $data['main_content'] = $this->load->view('journal/details', $data, true);
        $this->load->view('userHome', $data);
    }

    public function addEdit($encrypted_id = '') {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $item = ($id !== '' && $id) ? $this->Accounting_model->getJournalById($id, $company_id) : '';
        if ($id !== '' && $id && !$item) {
            $this->denyToList();
        }

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('journal_date', lang('journal_date'), 'required|max_length[20]');
            $this->form_validation->set_rules('note', lang('note'), 'max_length[1000]');

            // dynamic line validation: account_id[], debit[], credit[]
            $account_ids = $this->input->post('account_id');
            $debits = $this->input->post('debit');
            $credits = $this->input->post('credit');

            $lines = array();
            $has_error = false;
            if (is_array($account_ids)) {
                foreach ($account_ids as $idx => $account_id) {
                    if ($account_id == '') {
                        continue;
                    }
                    $d = isset($debits[$idx]) ? (float)$debits[$idx] : 0.0;
                    $c = isset($credits[$idx]) ? (float)$credits[$idx] : 0.0;
                    if ($d <= 0 && $c <= 0) {
                        $has_error = true;
                        continue;
                    }
                    $account = $this->Accounting_model->getAccountById($account_id, $company_id);
                    if (!$account) {
                        $has_error = true;
                        continue;
                    }
                    $lines[] = array(
                        'account_id' => $account_id,
                        'debit' => $d,
                        'credit' => $c,
                    );
                }
            }

            $journal_date = htmlspecialcharscustom($this->input->post('journal_date'));
            $note = htmlspecialcharscustom($this->input->post('note'));

            if ($this->form_validation->run() == TRUE && !$has_error && !empty($lines)) {
                $valid = $this->Accounting_model->validateJournalLines($lines);
                if (!$valid['ok']) {
                    $this->session->set_flashdata('exception_er', lang('journal_' . $valid['error']));
                    $this->renderForm($encrypted_id, $item, $lines);
                    return;
                }

                if ($id == '') {
                    $result = $this->Accounting_model->postJournal($company_id, array(
                        'journal_date' => $journal_date,
                        'source_type' => 'manual',
                        'source_id' => null,
                        'note' => $note,
                    ), $lines, $this->session->userdata('user_id'));
                    if ($result['success']) {
                        $this->session->set_flashdata('exception', lang('insertion_success'));
                        redirect('Journal/details/' . $this->custom->encrypt_decrypt($result['id'], 'encrypt'));
                    }
                    $this->session->set_flashdata('exception_er', lang('journal_' . $result['error']));
                    $this->renderForm($encrypted_id, $item, $lines);
                    return;
                }

                // editing an existing manual journal: post the replacement first,
                // then remove the old one only on success (no data loss on failure)
                $result = $this->Accounting_model->postJournal($company_id, array(
                    'journal_date' => $journal_date,
                    'source_type' => 'manual',
                    'source_id' => null,
                    'note' => $note,
                ), $lines, $this->session->userdata('user_id'));
                if ($result['success']) {
                    $this->Accounting_model->deleteJournal($id, $company_id);
                    $this->session->set_flashdata('exception', lang('update_success'));
                    redirect('Journal/details/' . $this->custom->encrypt_decrypt($result['id'], 'encrypt'));
                }
                $this->session->set_flashdata('exception_er', lang('journal_' . $result['error']));
                $this->renderForm($encrypted_id, $item, $lines);
                return;
            }

            $error_msg = strip_tags(validation_errors());
            if ($error_msg == '' && ($has_error || empty($lines))) {
                $error_msg = lang('journal_invalid_lines');
            }
            $this->session->set_flashdata('exception_er', $error_msg);
            $this->renderForm($encrypted_id, $item, $lines);
            return;
        }

        $this->renderForm($encrypted_id, $item);
    }

    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $result = $this->Accounting_model->deleteJournal($id, $company_id);
        if ($result['success']) {
            $this->session->set_flashdata('exception', lang('delete_success'));
        } else {
            $this->session->set_flashdata('exception_er', lang($result['error']));
        }
        redirect('Journal/index');
    }

    private function renderForm($encrypted_id, $item, $lines = array()) {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['encrypted_id'] = $encrypted_id;
        $data['item'] = $item;
        $data['accounts'] = $this->Accounting_model->getChartOfAccounts($company_id);

        $existing_lines = array();
        if ($item && empty($lines)) {
            foreach ($this->Accounting_model->getJournalLines($item->id) as $line) {
                $existing_lines[] = array(
                    'account_id' => $line->account_id,
                    'debit' => $line->debit,
                    'credit' => $line->credit,
                );
            }
        } elseif (!empty($lines)) {
            $existing_lines = $lines;
        }
        if (empty($existing_lines)) {
            $existing_lines[] = array('account_id' => '', 'debit' => '', 'credit' => '');
            $existing_lines[] = array('account_id' => '', 'debit' => '', 'credit' => '');
        }
        $data['lines'] = $existing_lines;
        $data['main_content'] = $this->load->view('journal/add_edit', $data, true);
        $this->load->view('userHome', $data);
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }

    private function denyToList() {
        $this->session->set_flashdata('exception_er', lang('journal_not_found'));
        redirect('Journal/index');
        exit;
    }
}
