<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.7: PROJECT MANAGEMENT - ATTACHMENTS
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Project_attachment extends Cl_Controller {

    private $access_controller = '488';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Project_model');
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

    private function projectRedirect($encrypted_project_id) {
        redirect('Project/details/' . $encrypted_project_id);
    }

    public function add() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('project_attachment_post_only'));
            redirect('Project/index');
        }
        $project_id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('project_id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $encrypted_project_id = $this->custom->encrypt_decrypt($project_id, 'encrypt');

        $project = $this->Project_model->getProjectById($project_id, $company_id);
        if (!$project) {
            $this->denyToList();
        }

        $this->load->library('upload');
        $config = array();
        $config['upload_path'] = FCPATH . 'uploads/attachment/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf|doc|docx|xls|xlsx|csv|txt|zip';
        $config['max_size'] = 10240; // 10 MB
        $config['encrypt_name'] = true;

        if (!is_dir($config['upload_path'])) {
            @mkdir($config['upload_path'], 0775, true);
        }

        $this->upload->initialize($config);
        if (!$this->upload->do_upload('attachment_file')) {
            $this->session->set_flashdata('exception_er', $this->upload->display_errors('', ''));
            $this->projectRedirect($encrypted_project_id);
        }

        $upload_info = $this->upload->data();
        $data = array(
            'milestone_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('milestone_id'))),
            'task_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('task_id'))),
            'original_name' => $upload_info['orig_name'],
            'file_name' => $upload_info['file_name'],
            'file_path' => 'uploads/attachment/' . $upload_info['file_name'],
            'file_type' => $upload_info['file_type'],
            // The schema column is INT, so store raw bytes. Use $_FILES (exact
            // bytes) rather than CI's file_size which is a 2-decimal KB string
            // (e.g. "0.09" -> int 0 truncation, or double-rounding on *1024).
            'file_size' => isset($_FILES['attachment_file']['size']) ? (int)$_FILES['attachment_file']['size'] : 0,
        );
        $result = $this->Project_model->insertAttachment($data, $project_id, $company_id, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', $result['success'] ? lang('insertion_success') : lang('project_save_failed'));
        $this->projectRedirect($encrypted_project_id);
    }

    public function download($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $attachment = $this->Project_model->getAttachmentById($id, $company_id);
        if (!$attachment) {
            $this->denyToList();
        }

        $full_path = FCPATH . $attachment->file_path;
        if (!is_file($full_path)) {
            $this->session->set_flashdata('exception_er', lang('attachment_file_missing'));
            redirect('Project/details/' . $this->custom->encrypt_decrypt($attachment->project_id, 'encrypt'));
        }

        if (ob_get_length()) {
            ob_clean();
        }
        $this->load->helper('download');
        force_download($attachment->original_name, file_get_contents($full_path));
    }

    public function delete() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('project_attachment_post_only'));
            redirect('Project/index');
        }
        $id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $attachment = $this->Project_model->getAttachmentById($id, $company_id);
        if (!$attachment) {
            $this->denyToList();
        }
        $encrypted_project_id = $this->custom->encrypt_decrypt($attachment->project_id, 'encrypt');

        $full_path = FCPATH . $attachment->file_path;
        if (is_file($full_path)) {
            @unlink($full_path);
        }

        $result = $this->Project_model->deleteAttachment($id, $company_id, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', $result['success'] ? lang('delete_success') : lang('project_save_failed'));
        $this->projectRedirect($encrypted_project_id);
    }

    private function emptyToNull($value) {
        return $value === '' ? null : $value;
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }

    private function denyToList() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Project/index');
        exit;
    }
}
