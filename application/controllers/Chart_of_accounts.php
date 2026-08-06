<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.9: ACCOUNTING FOUNDATION - CHART OF ACCOUNTS
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Chart_of_accounts extends Cl_Controller {

    private $access_controller = '532';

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
            '' => 'view', 'index' => 'view',
            // addEdit without an id creates an account; with an id edits it.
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
        $this->Accounting_model->ensureDefaultAccounts($company_id);
        $type = htmlspecialcharscustom($this->input->get('type'));

        $data = array();
        $data['accounts'] = $this->Accounting_model->getChartOfAccounts($company_id, $type);
        $data['account_types'] = array(
            'Asset' => lang('account_type_asset'),
            'Liability' => lang('account_type_liability'),
            'Equity' => lang('account_type_equity'),
            'Revenue' => lang('account_type_revenue'),
            'Expense' => lang('account_type_expense'),
        );
        $data['filter_type'] = $type;
        $data['main_content'] = $this->load->view('chart_of_accounts/list', $data, true);
        $this->load->view('userHome', $data);
    }

    public function addEdit($encrypted_id = '') {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $item = ($id !== '' && $id) ? $this->Accounting_model->getAccountById($id, $company_id) : '';
        if ($id !== '' && $id && !$item) {
            $this->denyToList();
        }

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('account_code', lang('account_code'), 'required|max_length[20]');
            $this->form_validation->set_rules('account_name', lang('account_name'), 'required|max_length[200]');
            $this->form_validation->set_rules('account_type', lang('account_type'), 'required|in_list[Asset,Liability,Equity,Revenue,Expense]');

            if ($this->form_validation->run() == TRUE) {
                $data = array();
                $data['account_code'] = htmlspecialcharscustom($this->input->post('account_code'));
                $data['account_name'] = htmlspecialcharscustom($this->input->post('account_name'));
                $data['account_type'] = htmlspecialcharscustom($this->input->post('account_type'));
                $data['is_active'] = htmlspecialcharscustom($this->input->post('is_active')) ? 1 : 0;

                $code = $data['account_code'];
                $duplicate = $this->Accounting_model->getAccountByCode($company_id, $code);
                if ($duplicate && $duplicate->id != $id) {
                    $this->session->set_flashdata('exception_er', lang('account_code_exists'));
                    redirect('Chart_of_accounts/index');
                }

                if ($id == '') {
                    $data['is_system'] = 0;
                    $data['company_id'] = $company_id;
                    $data['created_by'] = $this->session->userdata('user_id');
                    $data['created_date'] = date('Y-m-d H:i:s');
                    $data['updated_date'] = date('Y-m-d H:i:s');
                    $data['del_status'] = 'Live';
                    $this->Accounting_model->insertAccount($data);
                    $this->session->set_flashdata('exception', lang('insertion_success'));
                } else {
                    $data['updated_date'] = date('Y-m-d H:i:s');
                    $this->Accounting_model->updateAccount($data, $id, $company_id);
                    $this->session->set_flashdata('exception', lang('update_success'));
                }
                redirect('Chart_of_accounts/index');
            } else {
                $this->renderForm($encrypted_id, $item);
            }
        } else {
            $this->renderForm($encrypted_id, $item);
        }
    }

    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $result = $this->Accounting_model->deleteAccount($id, $company_id);
        if ($result['success']) {
            $this->session->set_flashdata('exception', lang('delete_success'));
        } else {
            $this->session->set_flashdata('exception_er', lang($result['error']));
        }
        redirect('Chart_of_accounts/index');
    }

    private function renderForm($encrypted_id, $item) {
        $data = array();
        $data['encrypted_id'] = $encrypted_id;
        $data['item'] = $item;
        $data['account_types'] = array(
            'Asset' => lang('account_type_asset'),
            'Liability' => lang('account_type_liability'),
            'Equity' => lang('account_type_equity'),
            'Revenue' => lang('account_type_revenue'),
            'Expense' => lang('account_type_expense'),
        );
        $data['main_content'] = $this->load->view('chart_of_accounts/add_edit', $data, true);
        $this->load->view('userHome', $data);
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }

    private function denyToList() {
        $this->session->set_flashdata('exception_er', lang('account_not_found'));
        redirect('Chart_of_accounts/index');
        exit;
    }
}
