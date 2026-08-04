<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.7: PROJECT MANAGEMENT - MILESTONES
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Project_milestone extends Cl_Controller {

    private $access_controller = '480';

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
            'add' => 'add', 'update' => 'update', 'updateStatus' => 'update', 'delete' => 'delete',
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
            $this->session->set_flashdata('exception_er', lang('project_milestone_post_only'));
            redirect('Project/index');
        }
        $project_id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('project_id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $encrypted_project_id = $this->custom->encrypt_decrypt($project_id, 'encrypt');

        $project = $this->Project_model->getProjectById($project_id, $company_id);
        if (!$project) {
            $this->denyToList();
        }

        $this->form_validation->set_rules('milestone_name', lang('milestone_name'), 'required|max_length[200]');
        $this->form_validation->set_rules('description', lang('description'), 'max_length[2000]');
        $this->form_validation->set_rules('due_date', lang('due_date'), 'max_length[20]');

        if ($this->form_validation->run() === true) {
            $due_date = htmlspecialcharscustom($this->input->post('due_date'));
            if ($due_date !== '' && !isValidIsoDate($due_date)) {
                $this->session->set_flashdata('exception_er', lang('invalid_due_date'));
                $this->projectRedirect($encrypted_project_id);
            }
            $data = array(
                'milestone_name' => htmlspecialcharscustom($this->input->post('milestone_name')),
                'description' => htmlspecialcharscustom($this->input->post('description')),
                'due_date' => $due_date,
            );
            $result = $this->Project_model->insertMilestone($data, $project_id, $company_id, $this->session->userdata('user_id'));
            if ($result['success']) {
                $this->session->set_flashdata('exception', lang('insertion_success'));
            } else {
                $this->session->set_flashdata('exception_er', lang('project_save_failed'));
            }
        } else {
            $this->session->set_flashdata('exception_er', lang('project_milestone_validation_error'));
        }
        $this->projectRedirect($encrypted_project_id);
    }

    public function update() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('project_milestone_post_only'));
            redirect('Project/index');
        }
        $id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $milestone = $this->Project_model->getMilestoneById($id, $company_id);
        if (!$milestone) {
            $this->denyToList();
        }
        $encrypted_project_id = $this->custom->encrypt_decrypt($milestone->project_id, 'encrypt');

        $this->form_validation->set_rules('milestone_name', lang('milestone_name'), 'required|max_length[200]');
        $this->form_validation->set_rules('description', lang('description'), 'max_length[2000]');
        $this->form_validation->set_rules('due_date', lang('due_date'), 'max_length[20]');

        if ($this->form_validation->run() === true) {
            $due_date = htmlspecialcharscustom($this->input->post('due_date'));
            if ($due_date !== '' && !isValidIsoDate($due_date)) {
                $this->session->set_flashdata('exception_er', lang('invalid_due_date'));
                $this->projectRedirect($encrypted_project_id);
            }
            $data = array(
                'milestone_name' => htmlspecialcharscustom($this->input->post('milestone_name')),
                'description' => htmlspecialcharscustom($this->input->post('description')),
                'due_date' => $due_date,
            );
            $result = $this->Project_model->updateMilestone($data, $id, $company_id, $this->session->userdata('user_id'));
            if ($result['success']) {
                $this->session->set_flashdata('exception', lang('update_success'));
            } else {
                $this->session->set_flashdata('exception_er', lang('project_save_failed'));
            }
        } else {
            $this->session->set_flashdata('exception_er', lang('project_milestone_validation_error'));
        }
        $this->projectRedirect($encrypted_project_id);
    }

    public function updateStatus() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('project_milestone_post_only'));
            redirect('Project/index');
        }
        $id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $status = htmlspecialcharscustom($this->input->post('status'));

        $milestone = $this->Project_model->getMilestoneById($id, $company_id);
        if (!$milestone) {
            $this->denyToList();
        }
        $encrypted_project_id = $this->custom->encrypt_decrypt($milestone->project_id, 'encrypt');

        if (!in_array($status, array('Pending', 'Achieved', 'Skipped'), true)) {
            $this->session->set_flashdata('exception_er', lang('invalid_milestone_status'));
            $this->projectRedirect($encrypted_project_id);
        }
        $result = $this->Project_model->changeMilestoneStatus($id, $company_id, $status, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', $result['success'] ? lang('update_success') : lang('project_save_failed'));
        $this->projectRedirect($encrypted_project_id);
    }

    public function delete() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('project_milestone_post_only'));
            redirect('Project/index');
        }
        $id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $milestone = $this->Project_model->getMilestoneById($id, $company_id);
        if (!$milestone) {
            $this->denyToList();
        }
        $encrypted_project_id = $this->custom->encrypt_decrypt($milestone->project_id, 'encrypt');

        $result = $this->Project_model->deleteMilestone($id, $company_id, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', $result['success'] ? lang('delete_success') : lang('project_save_failed'));
        $this->projectRedirect($encrypted_project_id);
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
