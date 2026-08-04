<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.7: PROJECT MANAGEMENT - TASKS
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Project_task extends Cl_Controller {

    private $access_controller = '484';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Project_model');
        $this->load->model('User_model');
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
            $this->session->set_flashdata('exception_er', lang('project_task_post_only'));
            redirect('Project/index');
        }
        $project_id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('project_id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $encrypted_project_id = $this->custom->encrypt_decrypt($project_id, 'encrypt');

        $project = $this->Project_model->getProjectById($project_id, $company_id);
        if (!$project) {
            $this->denyToList();
        }

        $this->form_validation->set_rules('task_name', lang('task_name'), 'required|max_length[200]');
        $this->form_validation->set_rules('description', lang('description'), 'max_length[2000]');
        $this->form_validation->set_rules('milestone_id', lang('milestone'), 'integer');
        $this->form_validation->set_rules('pic_id', lang('internal_pic'), 'integer');
        $this->form_validation->set_rules('status', lang('status'), 'in_list[To Do,In Progress,Done,Blocked]');
        $this->form_validation->set_rules('progress_percent', lang('progress'), 'integer|greater_than_equal_to[0]|less_than_equal_to[100]');
        $this->form_validation->set_rules('start_date', lang('start_date'), 'max_length[20]');
        $this->form_validation->set_rules('due_date', lang('due_date'), 'max_length[20]');

        if ($this->form_validation->run() === true) {
            $additional_error = $this->validateExecutionFields($project_id, $company_id);
            if ($additional_error === '') {
                $data = $this->readTaskPost();
                $result = $this->Project_model->insertTask($data, $project_id, $company_id, $this->session->userdata('user_id'));
                $this->session->set_flashdata('exception', $result['success'] ? lang('insertion_success') : lang('project_save_failed'));
                $this->projectRedirect($encrypted_project_id);
            }
            $this->session->set_flashdata('exception_er', $additional_error);
            $this->projectRedirect($encrypted_project_id);
        }
        $this->session->set_flashdata('exception_er', lang('project_task_validation_error'));
        $this->projectRedirect($encrypted_project_id);
    }

    public function update() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('project_task_post_only'));
            redirect('Project/index');
        }
        $id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $task = $this->Project_model->getTaskById($id, $company_id);
        if (!$task) {
            $this->denyToList();
        }
        $encrypted_project_id = $this->custom->encrypt_decrypt($task->project_id, 'encrypt');

        $this->form_validation->set_rules('task_name', lang('task_name'), 'required|max_length[200]');
        $this->form_validation->set_rules('description', lang('description'), 'max_length[2000]');
        $this->form_validation->set_rules('milestone_id', lang('milestone'), 'integer');
        $this->form_validation->set_rules('pic_id', lang('internal_pic'), 'integer');
        $this->form_validation->set_rules('status', lang('status'), 'in_list[To Do,In Progress,Done,Blocked]');
        $this->form_validation->set_rules('progress_percent', lang('progress'), 'integer|greater_than_equal_to[0]|less_than_equal_to[100]');
        $this->form_validation->set_rules('start_date', lang('start_date'), 'max_length[20]');
        $this->form_validation->set_rules('due_date', lang('due_date'), 'max_length[20]');

        if ($this->form_validation->run() === true) {
            $additional_error = $this->validateExecutionFields($task->project_id, $company_id);
            if ($additional_error === '') {
                $data = $this->readTaskPost();
                $result = $this->Project_model->updateTask($data, $id, $company_id, $this->session->userdata('user_id'));
                $this->session->set_flashdata('exception', $result['success'] ? lang('update_success') : lang('project_save_failed'));
                $this->projectRedirect($encrypted_project_id);
            }
            $this->session->set_flashdata('exception_er', $additional_error);
            $this->projectRedirect($encrypted_project_id);
        }
        $this->session->set_flashdata('exception_er', lang('project_task_validation_error'));
        $this->projectRedirect($encrypted_project_id);
    }

    public function updateStatus() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('project_task_post_only'));
            redirect('Project/index');
        }
        $id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $status = htmlspecialcharscustom($this->input->post('status'));

        $task = $this->Project_model->getTaskById($id, $company_id);
        if (!$task) {
            $this->denyToList();
        }
        $encrypted_project_id = $this->custom->encrypt_decrypt($task->project_id, 'encrypt');

        if (!in_array($status, array('To Do', 'In Progress', 'Done', 'Blocked'), true)) {
            $this->session->set_flashdata('exception_er', lang('invalid_task_status'));
            $this->projectRedirect($encrypted_project_id);
        }
        $result = $this->Project_model->changeTaskStatus($id, $company_id, $status, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', $result['success'] ? lang('update_success') : lang('project_save_failed'));
        $this->projectRedirect($encrypted_project_id);
    }

    public function delete() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('project_task_post_only'));
            redirect('Project/index');
        }
        $id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $task = $this->Project_model->getTaskById($id, $company_id);
        if (!$task) {
            $this->denyToList();
        }
        $encrypted_project_id = $this->custom->encrypt_decrypt($task->project_id, 'encrypt');

        $result = $this->Project_model->deleteTask($id, $company_id, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', $result['success'] ? lang('delete_success') : lang('project_save_failed'));
        $this->projectRedirect($encrypted_project_id);
    }

    private function readTaskPost() {
        return array(
            'milestone_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('milestone_id'))),
            'task_name' => htmlspecialcharscustom($this->input->post('task_name')),
            'description' => htmlspecialcharscustom($this->input->post('description')),
            'pic_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('pic_id'))),
            'status' => htmlspecialcharscustom($this->input->post('status')),
            'progress_percent' => htmlspecialcharscustom($this->input->post('progress_percent')),
            'start_date' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('start_date'))),
            'due_date' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('due_date'))),
        );
    }

    private function validateExecutionFields($project_id, $company_id) {
        $start_date = htmlspecialcharscustom($this->input->post('start_date'));
        $due_date = htmlspecialcharscustom($this->input->post('due_date'));
        if ($start_date !== '' && !isValidIsoDate($start_date)) {
            return lang('invalid_start_date');
        }
        if ($due_date !== '' && !isValidIsoDate($due_date)) {
            return lang('invalid_due_date');
        }
        if ($start_date && $due_date && strtotime($due_date) < strtotime($start_date)) {
            return lang('target_date_must_follow_start_date');
        }
        $milestone_id = htmlspecialcharscustom($this->input->post('milestone_id'));
        if ($milestone_id !== '') {
            $milestone = $this->Project_model->getMilestoneById($milestone_id, $company_id);
            if (!$milestone || (int)$milestone->project_id !== (int)$project_id) {
                return lang('invalid_milestone');
            }
        }
        $pic_id = htmlspecialcharscustom($this->input->post('pic_id'));
        if ($pic_id !== '') {
            $valid_user = false;
            foreach ($this->User_model->getUsersByCompanyId($company_id) as $user) {
                if ((string)$user->id === (string)$pic_id) {
                    $valid_user = true;
                    break;
                }
            }
            if (!$valid_user) {
                return lang('invalid_internal_pic');
            }
        }
        return '';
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
