<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.6: PAYMENT & RECEIVABLE
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends Cl_Controller {

    private $access_controller = '466';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Sales_invoice_model');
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

    /**
     * Payment History across all invoices of the company.
     * @access public
     * @return void
     */
    public function index() {
        $company_id = $this->session->userdata('company_id');
        $filters = array(
            'search' => htmlspecialcharscustom($this->input->get('search')),
            'status' => htmlspecialcharscustom($this->input->get('status')),
            'date_from' => htmlspecialcharscustom($this->input->get('date_from')),
            'date_to' => htmlspecialcharscustom($this->input->get('date_to')),
        );
        $data = array();
        $data['payments'] = $this->Sales_invoice_model->getPaymentsByCompanyId($company_id, $filters);
        $data['filters'] = $filters;
        $data['main_content'] = $this->load->view('payment/list', $data, true);
        $this->load->view('userHome', $data);
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }
}
