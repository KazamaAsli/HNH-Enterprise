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
  # This is Finance_mutation Controller (Phase 4.1 - Finance Foundation)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Finance_mutation extends Cl_Controller {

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
        $controller = "439";
        $function = "";

        if ($segment_2 == "index" || $segment_2 == "") {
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
     * list all transactions (cash mutation / flow)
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
        $data['transactions'] = $this->Finance_model->getTransactionsByCompanyId($company_id, '', $filters);
        $data['categories'] = $this->Finance_model->getCategoriesByCompanyId($company_id);
        $data['filters'] = $filters;
        $data['main_content'] = $this->load->view('finance_mutation/list', $data, TRUE);
        $this->load->view('userHome', $data);
    }
}
