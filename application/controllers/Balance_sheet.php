<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.9: ACCOUNTING FOUNDATION - BALANCE SHEET
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Balance_sheet extends Cl_Controller {

    private $access_controller = '550';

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
        $as_of = htmlspecialcharscustom($this->input->get('as_of'));
        $as_of = ($as_of != '') ? $as_of : date('Y-m-d');

        $data = array();
        $data['bs'] = $this->Accounting_model->getBalanceSheet($company_id, $as_of);
        $data['main_content'] = $this->load->view('balance_sheet/list', $data, true);
        $this->load->view('userHome', $data);
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }
}
