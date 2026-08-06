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
  # This is Finance_expense Controller (Phase 4.1 - Finance Foundation)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Finance_expense extends Cl_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Authentication_model');
        $this->load->model('Common_model');
        $this->load->model('Finance_model');
        $this->load->model('Project_model');
        $this->load->model('Accounting_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        //start check access function
        $segment_2 = $this->uri->segment(2);
        $segment_3 = $this->uri->segment(3);
        $controller = "434";
        $function = "";

        if ($segment_2 == "index" || $segment_2 == "") {
            $function = "view";
        } elseif ($segment_2 == "addEdit") {
            $function = ($segment_3) ? "update" : "add";
        } elseif ($segment_2 == "delete") {
            $function = "delete";
        } else {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Authentication/userProfile');
        }

        if (!checkAccess($controller, $function)) {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Authentication/userProfile');
        }
        //end check access function
    }

    /**
     * list expense
     * @access public
     * @return void
     */
    public function index() {
        $company_id = $this->session->userdata('company_id');
        $filters = array();
        $filters['search'] = htmlspecialcharscustom($this->input->get('search'));
        $filters['category_id'] = htmlspecialcharscustom($this->input->get('category_id'));
        $filters['period'] = htmlspecialcharscustom($this->input->get('period'));

        $data = array();
        $data['transactions'] = $this->Finance_model->getTransactionsByCompanyId($company_id, 'expense', $filters);
        $data['categories'] = $this->Finance_model->getCategoriesByCompanyId($company_id, 'expense');
        $data['filters'] = $filters;
        $data['main_content'] = $this->load->view('finance_expense/list', $data, TRUE);
        $this->load->view('userHome', $data);
    }

    /**
     * add / edit expense
     * @access public
     * @return void
     * @param string
     */
    public function addEdit($encrypted_id = "") {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $item = ($id != "") ? $this->Finance_model->getTransactionById($id, $company_id) : '';
        if ($id != "" && !$item) {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Finance_expense/index');
        }

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('category_id', lang('category'), 'required');
            $this->form_validation->set_rules('amount', lang('amount'), 'required|numeric|greater_than[0]');
            $this->form_validation->set_rules('transaction_date', lang('transaction_date'), 'required|max_length[20]');
            $this->form_validation->set_rules('note', lang('note'), 'max_length[500]');
            $this->form_validation->set_rules('project_id', lang('project'), 'integer');

            if ($this->form_validation->run() == TRUE) {
                $data = array();
                $data['type'] = 'expense';
                $data['category_id'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('category_id')));
                $project_id = htmlspecialcharscustom($this->input->post($this->security->xss_clean('project_id')));
                $data['project_id'] = ($project_id != '') ? $project_id : null;
                $data['amount'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('amount')));
                $data['note'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('note')));
                $tx_date = htmlspecialcharscustom($this->input->post($this->security->xss_clean('transaction_date')));
                $data['transaction_date'] = ($tx_date != '') ? $tx_date : date('Y-m-d');

                if ($id == "") {
                    $data['transaction_no'] = $this->Finance_model->getNextTransactionNumber($company_id);
                    $data['company_id'] = $company_id;
                    $data['created_by'] = $this->session->userdata('user_id');
                    $data['created_date'] = date('Y-m-d H:i:s');
                    $data['updated_date'] = date('Y-m-d H:i:s');
                    $data['del_status'] = 'Live';
                    $new_id = $this->Finance_model->insertTransaction($data);
                    if (!empty($data['project_id'])) {
                        $this->Project_model->refreshSpentAndProgress($data['project_id'], $company_id);
                    }
                    $this->syncJournalForTransaction($new_id, $company_id);
                    $this->session->set_flashdata('exception', lang('insertion_success'));
                } else {
                    $data['updated_date'] = date('Y-m-d H:i:s');
                    $this->Finance_model->updateTransaction($data, $id, $company_id);
                    $previous_project_id = $item->project_id ? $item->project_id : null;
                    $current_project_id = !empty($data['project_id']) ? $data['project_id'] : null;
                    $affected = array_unique(array_filter(array($current_project_id, $previous_project_id)));
                    foreach ($affected as $pid) {
                        $this->Project_model->refreshSpentAndProgress($pid, $company_id);
                    }
                    $this->syncJournalForTransaction($id, $company_id);
                    $this->session->set_flashdata('exception', lang('update_success'));
                }
                redirect('Finance_expense/index');
            } else {
                $data = array();
                $data['encrypted_id'] = $encrypted_id;
                $data['item'] = $item;
                $data['categories'] = $this->Finance_model->getCategoriesByCompanyId($company_id, 'expense');
                $data['projects'] = $this->Project_model->getProjectsByCompanyId($company_id);
                $data['main_content'] = $this->load->view('finance_expense/add_edit', $data, TRUE);
                $this->load->view('userHome', $data);
            }
        } else {
            $data = array();
            $data['encrypted_id'] = $encrypted_id;
            $data['item'] = $item;
            $data['categories'] = $this->Finance_model->getCategoriesByCompanyId($company_id, 'expense');
            $data['projects'] = $this->Project_model->getProjectsByCompanyId($company_id);
            $data['main_content'] = $this->load->view('finance_expense/add_edit', $data, TRUE);
            $this->load->view('userHome', $data);
        }
    }

    /**
     * delete expense (soft delete)
     * @access public
     * @return void
     * @param string
     */
    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        if ($this->Accounting_model->isAccountingReady($company_id)) {
            $this->Accounting_model->removeJournalBySource($company_id, 'finance_expense', $id);
        }
        $this->Finance_model->deleteTransaction($id, $company_id);
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Finance_expense/index');
    }

    /**
     * Keep the auto-posted journal in sync with the finance transaction.
     * @access private
     * @return void
     * @param int
     * @param int
     */
    private function syncJournalForTransaction($transaction_id, $company_id) {
        if (!$this->Accounting_model->isAccountingReady($company_id)) {
            return;
        }
        $transaction = $this->Finance_model->getTransactionById($transaction_id, $company_id);
        if (!$transaction) {
            return;
        }
        $this->Accounting_model->syncFinanceJournal($transaction, $company_id, $this->session->userdata('user_id'));
    }
}
