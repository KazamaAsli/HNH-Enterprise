<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.9: ACCOUNTING FOUNDATION - DASHBOARD
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Accounting extends Cl_Controller {

    private $access_controller = '527';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Accounting_model');
        $this->load->model('Finance_model');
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
        // seed the default Chart of Accounts the first time the module opens
        $this->Accounting_model->ensureDefaultAccounts($company_id);

        $data = array();
        $data['accounts'] = $this->Accounting_model->getChartOfAccounts($company_id);
        $data['journal_count'] = count($this->Accounting_model->getJournalsByCompanyId($company_id));
        $data['cash_balance'] = $this->Finance_model->getCashBalance($company_id);

        $today_from = date('Y-m-01');
        $today_to = date('Y-m-d');
        $data['trial_balance'] = $this->Accounting_model->getTrialBalance($company_id, $today_from, $today_to);
        $data['profit_loss'] = $this->Accounting_model->getProfitLoss($company_id, $today_from, $today_to);
        $data['main_content'] = $this->load->view('accounting/dashboard', $data, true);
        $this->load->view('userHome', $data);
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }
}
