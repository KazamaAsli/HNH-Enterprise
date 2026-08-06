<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 5.0: UNIT MASTER (PRODUCTS & SERVICES)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Unit extends Cl_Controller {

    private $access_controller = '212';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        $method = $this->uri->segment(2);
        $permissions = array(
            '' => 'view', 'Units' => 'view',
            'addEditUnit' => ($this->uri->segment(3)) ? 'update' : 'add',
            'deleteUnit' => 'delete',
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
     * Units list
     * @access public
     * @return void
     */
    public function Units() {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['Units'] = $this->Common_model->getAllByCompanyId($company_id, 'tbl_units');
        $data['main_content'] = $this->load->view('master/Unit/Units', $data, true);
        $this->load->view('userHome', $data);
    }

    /**
     * delete unit (soft delete)
     * @access public
     * @return void
     * @param string
     */
    public function deleteUnit($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $this->Common_model->deleteStatusChange($id, 'tbl_units');
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Unit/Units');
    }

    /**
     * add / edit unit
     * @access public
     * @return void
     * @param string
     */
    public function addEditUnit($encrypted_id = '') {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('unit_name', lang('unit_name'), 'required|max_length[20]');
            $this->form_validation->set_rules('status', lang('status'), 'required|in_list[Active,Inactive]');

            if ($this->form_validation->run() == TRUE) {
                $data = array();
                $data['unit_name'] = htmlspecialcharscustom($this->input->post('unit_name'));
                $data['description'] = htmlspecialcharscustom($this->input->post('description'));
                $data['status'] = htmlspecialcharscustom($this->input->post('status'));
                $data['updated_date'] = date('Y-m-d H:i:s');
                if ($id == '') {
                    $data['company_id'] = $company_id;
                    $data['created_date'] = date('Y-m-d H:i:s');
                    $data['del_status'] = 'Live';
                    $this->Common_model->insertInformation($data, 'tbl_units');
                    $this->session->set_flashdata('exception', lang('insertion_success'));
                } else {
                    $this->Common_model->updateInformation($data, $id, 'tbl_units');
                    $this->session->set_flashdata('exception', lang('update_success'));
                }
                redirect('Unit/Units');
            } else {
                $this->renderForm($encrypted_id, $id);
            }
        } else {
            $this->renderForm($encrypted_id, $id);
        }
    }

    private function renderForm($encrypted_id, $id) {
        $data = array();
        $data['encrypted_id'] = $encrypted_id;
        $data['Units'] = ($id !== '') ? $this->Common_model->getDataById($id, 'tbl_units') : '';
        $data['main_content'] = $this->load->view('master/Unit/addEditUnit', $data, true);
        $this->load->view('userHome', $data);
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }
}
