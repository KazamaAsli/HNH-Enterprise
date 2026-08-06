<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.8: TRAINING & MAINTENANCE - PARTICIPANTS
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Training_participant extends Cl_Controller {

    private $access_controller = '497';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Training_model');
        $this->load->model('User_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        $method = $this->uri->segment(2);
        $permissions = array(
            'add' => 'add', 'updateAttendance' => 'update', 'updateCompletion' => 'update', 'delete' => 'delete',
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
            $this->session->set_flashdata('exception_er', lang('training_participant_post_only'));
            redirect('Training/index');
        }
        $training_id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('training_id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $encrypted_training_id = $this->custom->encrypt_decrypt($training_id, 'encrypt');

        $training = $this->Training_model->getTrainingById($training_id, $company_id);
        if (!$training) {
            $this->denyToList();
        }

        $this->form_validation->set_rules('participant_id', lang('participant'), 'required|integer');

        if ($this->form_validation->run() === true) {
            $participant_id = htmlspecialcharscustom($this->input->post('participant_id'));
            $existing = $this->Training_model->getParticipants($training_id);
            $duplicate = false;
            foreach ($existing as $p) {
                if ((string)$p->participant_id === (string)$participant_id) {
                    $duplicate = true;
                    break;
                }
            }
            if ($duplicate) {
                $this->session->set_flashdata('exception_er', lang('participant_already_added'));
                $this->trainingRedirect($encrypted_training_id);
                return;
            }
            $data = array('participant_id' => $participant_id);
            $result = $this->Training_model->insertParticipant($data, $training_id, $company_id, $this->session->userdata('user_id'));
            $this->session->set_flashdata('exception', $result['success'] ? lang('insertion_success') : lang('training_save_failed'));
        } else {
            $this->session->set_flashdata('exception_er', lang('training_participant_validation_error'));
        }
        $this->trainingRedirect($encrypted_training_id);
    }

    public function updateAttendance() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('training_participant_post_only'));
            redirect('Training/index');
        }
        $id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $attendance_status = htmlspecialcharscustom($this->input->post('attendance_status'));

        $participant = $this->Training_model->getParticipantById($id, $company_id);
        if (!$participant) {
            $this->denyToList();
        }
        $encrypted_training_id = $this->custom->encrypt_decrypt($participant->training_id, 'encrypt');

        if (!in_array($attendance_status, array('Pending', 'Attended', 'Absent'), true)) {
            $this->session->set_flashdata('exception_er', lang('invalid_attendance_status'));
            $this->trainingRedirect($encrypted_training_id);
        }
        $result = $this->Training_model->updateParticipantAttendance($id, $company_id, $attendance_status, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', $result['success'] ? lang('update_success') : lang('training_save_failed'));
        $this->trainingRedirect($encrypted_training_id);
    }

    public function updateCompletion() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('training_participant_post_only'));
            redirect('Training/index');
        }
        $id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $completion_status = htmlspecialcharscustom($this->input->post('completion_status'));

        $participant = $this->Training_model->getParticipantById($id, $company_id);
        if (!$participant) {
            $this->denyToList();
        }
        $encrypted_training_id = $this->custom->encrypt_decrypt($participant->training_id, 'encrypt');

        if (!in_array($completion_status, array('Pending', 'Completed', 'Failed'), true)) {
            $this->session->set_flashdata('exception_er', lang('invalid_completion_status'));
            $this->trainingRedirect($encrypted_training_id);
        }
        $result = $this->Training_model->updateParticipantCompletion($id, $company_id, $completion_status, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', $result['success'] ? lang('update_success') : lang('training_save_failed'));
        $this->trainingRedirect($encrypted_training_id);
    }

    public function delete() {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('training_participant_post_only'));
            redirect('Training/index');
        }
        $id = $this->custom->encrypt_decrypt(htmlspecialcharscustom($this->input->post('id')), 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $participant = $this->Training_model->getParticipantById($id, $company_id);
        if (!$participant) {
            $this->denyToList();
        }
        $encrypted_training_id = $this->custom->encrypt_decrypt($participant->training_id, 'encrypt');

        $result = $this->Training_model->deleteParticipant($id, $company_id, $this->session->userdata('user_id'));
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
