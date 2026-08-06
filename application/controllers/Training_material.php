<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.8: TRAINING & MAINTENANCE - MATERIALS
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Training_material extends Cl_Controller {

    private $access_controller = '505';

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
            'add' => 'add', 'download' => 'view', 'delete' => 'delete',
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
            $this->session->set_flashdata('exception_er', lang('training_material_post_only'));
            redirect('Training/index');
        }
        $training_id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('training_id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $encrypted_training_id = $this->custom->encrypt_decrypt($training_id, 'encrypt');

        $training = $this->Training_model->getTrainingById($training_id, $company_id);
        if (!$training) {
            $this->denyToList();
        }

        $this->load->library('upload');
        $config = array();
        $config['upload_path'] = FCPATH . 'uploads/training_material/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf|doc|docx|xls|xlsx|csv|txt|zip|pptx|ppt|mp4|avi|mov|mkv|webm|mpg|mpeg';
        $config['max_size'] = 10240; // 10 MB
        $config['encrypt_name'] = true;

        if (!is_dir($config['upload_path'])) {
            @mkdir($config['upload_path'], 0775, true);
        }

        $this->upload->initialize($config);
        if (!$this->upload->do_upload('material_file')) {
            $this->session->set_flashdata('exception_er', $this->upload->display_errors('', ''));
            $this->trainingRedirect($encrypted_training_id);
        }

        $upload_info = $this->upload->data();
        $data = array(
            'original_name' => $upload_info['orig_name'],
            'file_name' => $upload_info['file_name'],
            'file_path' => 'uploads/training_material/' . $upload_info['file_name'],
            'file_type' => $upload_info['file_type'],
            'file_size' => isset($_FILES['material_file']['size']) ? (int)$_FILES['material_file']['size'] : 0,
        );
        $this->Training_model->insertTrainingLog($training_id, 'Material uploaded', $upload_info['orig_name'], $this->session->userdata('user_id'), $company_id);
        $result = $this->Training_model->insertMaterial($data, $training_id, $company_id, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', $result['success'] ? lang('insertion_success') : lang('training_save_failed'));
        $this->trainingRedirect($encrypted_training_id);
    }

    public function download($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $material = $this->Training_model->getMaterialById($id, $company_id);
        if (!$material) {
            $this->denyToList();
        }

        $full_path = FCPATH . $material->file_path;
        if (!is_file($full_path)) {
            $this->session->set_flashdata('exception_er', lang('attachment_file_missing'));
            redirect('Training/details/' . $this->custom->encrypt_decrypt($material->training_id, 'encrypt'));
        }

        if (ob_get_length()) {
            ob_clean();
        }
        $this->load->helper('download');
        force_download($material->original_name, file_get_contents($full_path));
    }

    public function delete() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('training_material_post_only'));
            redirect('Training/index');
        }
        $id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $material = $this->Training_model->getMaterialById($id, $company_id);
        if (!$material) {
            $this->denyToList();
        }
        $encrypted_training_id = $this->custom->encrypt_decrypt($material->training_id, 'encrypt');

        $full_path = FCPATH . $material->file_path;
        if (is_file($full_path)) {
            @unlink($full_path);
        }

        $this->Training_model->insertTrainingLog($material->training_id, 'Material deleted', $material->original_name, $this->session->userdata('user_id'), $company_id);
        $result = $this->Training_model->deleteMaterial($id, $company_id, $this->session->userdata('user_id'));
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
