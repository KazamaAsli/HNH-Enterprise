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
  # This is Finance Controller (Phase 4.1 - Finance Foundation / Kas)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Finance extends Cl_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Authentication_model');
        $this->load->model('Common_model');
        $this->load->model('Finance_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        //start check access function
        $segment_2 = $this->uri->segment(2);
        $controller = "";
        $function = "";

        if ($segment_2 == "index" || $segment_2 == "") {
            $controller = "425";
            $function = "view";
        } elseif ($segment_2 == "kas") {
            $controller = "427";
            $function = "view";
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
     * Finance dashboard
     * @access public
     * @return void
     */
    public function index() {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['cash_balance'] = $this->Finance_model->getCashBalance($company_id);
        $data['month_income'] = $this->Finance_model->getMonthIncome($company_id);
        $data['month_expense'] = $this->Finance_model->getMonthExpense($company_id);
        $data['today_transactions'] = $this->Finance_model->getTodayTransactionsCount($company_id);
        $data['recent_transactions'] = $this->Finance_model->getRecentTransactions($company_id, 8);
        $data['has_transactions'] = $this->Finance_model->hasAnyTransaction($company_id);
        $data['main_content'] = $this->load->view('finance/dashboard', $data, TRUE);
        $this->load->view('userHome', $data);
    }

    /**
     * Kas dashboard (cash page)
     * @access public
     * @return void
     */
    public function kas() {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['cash_balance'] = $this->Finance_model->getCashBalance($company_id);
        $data['recent_transactions'] = $this->Finance_model->getRecentTransactions($company_id, 5);
        $data['has_transactions'] = $this->Finance_model->hasAnyTransaction($company_id);
        $data['main_content'] = $this->load->view('finance/kas', $data, TRUE);
        $this->load->view('userHome', $data);
    }
}
