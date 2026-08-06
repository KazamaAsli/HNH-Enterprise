<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.9: ACCOUNTING FOUNDATION - CLOSING
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Closing extends Cl_Controller {

    private $access_controller = '546';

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
            'closePeriod' => 'update', 'reopenPeriod' => 'update',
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
        $data = array();
        $data['closings'] = $this->Accounting_model->getClosings($company_id);
        $data['main_content'] = $this->load->view('closing/list', $data, true);
        $this->load->view('userHome', $data);
    }

    public function closePeriod() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('closing_post_only'));
            redirect('Closing/index');
        }
        $company_id = $this->session->userdata('company_id');
        $period = htmlspecialcharscustom($this->input->post('period'));
        $notes = htmlspecialcharscustom($this->input->post('notes'));

        $result = $this->Accounting_model->closePeriod($company_id, $period, $this->session->userdata('user_id'), $notes);
        if ($result['success']) {
            $this->session->set_flashdata('exception', lang('period_closed_success'));
        } else {
            $this->session->set_flashdata('exception_er', lang('closing_' . $result['error']));
        }
        redirect('Closing/index');
    }

    public function reopenPeriod() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('closing_post_only'));
            redirect('Closing/index');
        }
        $company_id = $this->session->userdata('company_id');
        $period = htmlspecialcharscustom($this->input->post('period'));
        $result = $this->Accounting_model->reopenPeriod($company_id, $period);
        if ($result['success']) {
            $this->session->set_flashdata('exception', lang('period_reopened_success'));
        } else {
            $this->session->set_flashdata('exception_er', lang('closing_' . $result['error']));
        }
        redirect('Closing/index');
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }
}
