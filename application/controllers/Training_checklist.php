<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.8: TRAINING & MAINTENANCE - CHECKLIST
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Training_checklist extends Cl_Controller {

    private $access_controller = '501';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Training_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        $method = $this->uri->segment(2);
        $permissions = array(
            'add' => 'add', 'toggle' => 'update', 'delete' => 'delete',
        );
        if (!isset($permissions[$method])) {
            $this->denyAccess();
            return;
        }
        if (!checkAccess($this->access_controller, $permissions[$method])) {
            $this->denyAccess();
        }
    }

    private function trainingRedirect($encrypted_training_id) {
        redirect('Training/details/' . $encrypted_training_id);
    }

    public function add() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('training_checklist_post_only'));
            redirect('Training/index');
        }
        $training_id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('training_id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $encrypted_training_id = $this->custom->encrypt_decrypt($training_id, 'encrypt');

        $training = $this->Training_model->getTrainingById($training_id, $company_id);
        if (!$training) {
            $this->denyToList();
        }

        $this->form_validation->set_rules('item_name', lang('checklist_item'), 'required|max_length[200]');

        if ($this->form_validation->run() === true) {
            $data = array('item_name' => htmlspecialcharscustom($this->input->post('item_name')));
            $result = $this->Training_model->insertChecklistItem($data, $training_id, $company_id, $this->session->userdata('user_id'));
            $this->session->set_flashdata('exception', $result['success'] ? lang('insertion_success') : lang('training_save_failed'));
        } else {
            $this->session->set_flashdata('exception_er', lang('training_checklist_validation_error'));
        }
        $this->trainingRedirect($encrypted_training_id);
    }

    public function toggle() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('training_checklist_post_only'));
            redirect('Training/index');
        }
        $id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $is_checked = (int)htmlspecialcharscustom($this->input->post('is_checked'));

        $item = $this->Training_model->getChecklistItemById($id, $company_id);
        if (!$item) {
            $this->denyToList();
        }
        $encrypted_training_id = $this->custom->encrypt_decrypt($item->training_id, 'encrypt');

        $result = $this->Training_model->toggleChecklistItem($id, $company_id, $is_checked, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', $result['success'] ? lang('update_success') : lang('training_save_failed'));
        $this->trainingRedirect($encrypted_training_id);
    }

    public function delete() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('training_checklist_post_only'));
            redirect('Training/index');
        }
        $id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $item = $this->Training_model->getChecklistItemById($id, $company_id);
        if (!$item) {
            $this->denyToList();
        }
        $encrypted_training_id = $this->custom->encrypt_decrypt($item->training_id, 'encrypt');

        $result = $this->Training_model->deleteChecklistItem($id, $company_id, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', $result['success'] ? lang('delete_success') : lang('training_save_failed'));
        $this->trainingRedirect($encrypted_training_id);
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }

    private function denyToList() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Training/index');
        exit;
    }
}
