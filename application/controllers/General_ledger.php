<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.9: ACCOUNTING FOUNDATION - GENERAL LEDGER
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class General_ledger extends Cl_Controller {

    private $access_controller = '542';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Accounting_model');
        $this->Common_model->setDefaultTimezone();

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        $method = $this->uri->segment(2);
        $permissions = array(
            '' => 'view', 'index' => 'view',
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
            'account_id' => htmlspecialcharscustom($this->input->get('account_id')),
            'date_from' => htmlspecialcharscustom($this->input->get('date_from')),
            'date_to' => htmlspecialcharscustom($this->input->get('date_to')),
        );
        $date_from = $filters['date_from'] != '' ? $filters['date_from'] : date('Y-m-01');
        $date_to = $filters['date_to'] != '' ? $filters['date_to'] : date('Y-m-d');

        $data = array();
        $data['rows'] = $this->Accounting_model->getGeneralLedger($company_id, $filters['account_id'], $date_from, $date_to);
        $data['accounts'] = $this->Accounting_model->getChartOfAccounts($company_id);
        $data['filters'] = $filters;
        $data['date_from'] = $date_from;
        $data['date_to'] = $date_to;
        $data['main_content'] = $this->load->view('general_ledger/list', $data, true);
        $this->load->view('userHome', $data);
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }
}
