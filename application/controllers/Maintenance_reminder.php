<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.8: TRAINING & MAINTENANCE - REMINDERS
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Maintenance_reminder extends Cl_Controller {

    private $access_controller = '519';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Maintenance_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        $method = $this->uri->segment(2);
        $permissions = array(
            '' => 'view', 'index' => 'view',
            'sendTicketReminder' => 'send', 'sendWarrantyReminder' => 'send',
            'sendTrainingReminder' => 'send', 'sendMaintenanceReminder' => 'send',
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
        $data['ticket_reminders'] = $this->Maintenance_model->getTicketReminders($company_id);
        $data['warranty_reminders'] = $this->Maintenance_model->getWarrantyExpiryReminders($company_id);
        $data['training_reminders'] = $this->Maintenance_model->getUpcomingTrainings($company_id, 7);
        $data['maintenance_reminders'] = $this->Maintenance_model->getMaintenanceScheduleReminders($company_id, 14);
        $data['main_content'] = $this->load->view('maintenance_reminder/list', $data, true);
        $this->load->view('userHome', $data);
    }

    /**
     * Email a training schedule reminder to the trainer (POST only).
     */
    public function sendTrainingReminder($encrypted_training_id) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('reminder_post_only'));
            redirect('Maintenance_reminder/index');
        }
        $training_id = $this->custom->encrypt_decrypt($encrypted_training_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $training = $this->Maintenance_model->getUpcomingTrainingById($training_id, $company_id);
        if (!$training) {
            $this->session->set_flashdata('exception_er', lang('training_not_found'));
            redirect('Maintenance_reminder/index');
        }

        $company = getCompanyInfo();
        $trainer_email = $this->Maintenance_model->getUserEmail($training->trainer_id, $company_id);
        if (empty($trainer_email)) {
            $this->session->set_flashdata('exception_er', lang('trainer_email_missing'));
            redirect('Maintenance_reminder/index');
        }

        $subject = lang('training_reminder_subject') . ' ' . $training->training_no;
        $body = lang('reminder_email_greeting') . ' ' . escape_output($training->trainer_name ?: '') . ',<br><br>'
            . lang('training_reminder_intro') . ' ' . escape_output($training->training_no) . ' '
            . lang('training_reminder_start') . ' ' . ($training->schedule_start ? escape_output(date('d M Y', strtotime($training->schedule_start))) : '-')
            . '.<br><br>' . lang('training_reminder_closing');
        $sent = sendEmailOnly($body, $trainer_email, '', $company->business_name, $subject);

        $this->session->set_flashdata('exception', $sent ? lang('reminder_sent') : lang('reminder_send_failed'));
        redirect('Maintenance_reminder/index');
    }

    /**
     * Email a maintenance schedule reminder to the assignee (POST only).
     */
    public function sendMaintenanceReminder($encrypted_schedule_id) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('reminder_post_only'));
            redirect('Maintenance_reminder/index');
        }
        $schedule_id = $this->custom->encrypt_decrypt($encrypted_schedule_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $schedule = $this->Maintenance_model->getMaintenanceScheduleById($schedule_id, $company_id);
        if (!$schedule) {
            $this->session->set_flashdata('exception_er', lang('maintenance_not_found'));
            redirect('Maintenance_reminder/index');
        }

        $company = getCompanyInfo();
        $assignee_email = $this->Maintenance_model->getUserEmail($schedule->assignee_id, $company_id);
        if (empty($assignee_email)) {
            $this->session->set_flashdata('exception_er', lang('assignee_email_missing'));
            redirect('Maintenance_reminder/index');
        }

        $subject = lang('maintenance_reminder_subject') . ' ' . $schedule->schedule_no;
        $body = lang('reminder_email_greeting') . ' ' . escape_output($schedule->assignee_name ?: '') . ',<br><br>'
            . lang('maintenance_reminder_intro') . ' ' . escape_output($schedule->schedule_no) . ' '
            . lang('maintenance_reminder_due') . ' ' . ($schedule->schedule_date ? escape_output(date('d M Y', strtotime($schedule->schedule_date))) : '-')
            . '.<br><br>' . lang('maintenance_reminder_closing');
        $sent = sendEmailOnly($body, $assignee_email, '', $company->business_name, $subject);

        $this->session->set_flashdata('exception', $sent ? lang('reminder_sent') : lang('reminder_send_failed'));
        redirect('Maintenance_reminder/index');
    }

    /**
     * Email an SLA reminder for one ticket to the assignee (POST only).
     */
    public function sendTicketReminder($encrypted_ticket_id) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('reminder_post_only'));
            redirect('Maintenance_reminder/index');
        }
        $ticket_id = $this->custom->encrypt_decrypt($encrypted_ticket_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $ticket = $this->Maintenance_model->getTicketById($ticket_id, $company_id);
        if (!$ticket) {
            $this->session->set_flashdata('exception_er', lang('ticket_not_found'));
            redirect('Maintenance_reminder/index');
        }

        $company = getCompanyInfo();
        $assignee_email = $this->Maintenance_model->getUserEmail($ticket->assignee_id, $company_id);
        if (empty($assignee_email)) {
            $this->session->set_flashdata('exception_er', lang('assignee_email_missing'));
            redirect('Maintenance_reminder/index');
        }

        $subject = lang('sla_reminder_subject') . ' ' . $ticket->ticket_no;
        $body = lang('reminder_email_greeting') . ' ' . escape_output($ticket->assignee_name ?: '') . ',<br><br>'
            . lang('sla_reminder_intro') . ' ' . escape_output($ticket->ticket_no) . ' '
            . lang('sla_reminder_due') . ' ' . ($ticket->sla_resolution_due ? escape_output(date('d M Y H:i', strtotime($ticket->sla_resolution_due))) : '-')
            . '.<br><br>' . lang('sla_reminder_closing');
        $sent = sendEmailOnly($body, $assignee_email, '', $company->business_name, $subject);

        $this->session->set_flashdata('exception', $sent ? lang('reminder_sent') : lang('reminder_send_failed'));
        redirect('Maintenance_reminder/index');
    }

    /**
     * Email an expiry reminder for one warranty to the customer (POST only).
     */
    public function sendWarrantyReminder($encrypted_warranty_id) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('reminder_post_only'));
            redirect('Maintenance_reminder/index');
        }
        $warranty_id = $this->custom->encrypt_decrypt($encrypted_warranty_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $warranty = $this->Maintenance_model->getWarrantyById($warranty_id, $company_id);
        if (!$warranty) {
            $this->session->set_flashdata('exception_er', lang('warranty_not_found'));
            redirect('Maintenance_reminder/index');
        }

        $company = getCompanyInfo();
        $customer_email = $this->Maintenance_model->getCustomerEmail($warranty->customer_id, $company_id);
        if (empty($customer_email)) {
            $this->session->set_flashdata('exception_er', lang('customer_email_missing'));
            redirect('Maintenance_reminder/index');
        }

        $subject = lang('warranty_reminder_subject') . ' ' . $warranty->warranty_no;
        $body = lang('reminder_email_greeting') . ' ' . escape_output($warranty->customer_name ?: '') . ',<br><br>'
            . lang('warranty_reminder_intro') . ' ' . escape_output($warranty->warranty_no) . ' '
            . lang('warranty_reminder_end') . ' ' . ($warranty->end_date ? escape_output(date('d M Y', strtotime($warranty->end_date))) : '-')
            . '.<br><br>' . lang('warranty_reminder_closing');
        $sent = sendEmailOnly($body, $customer_email, '', $company->business_name, $subject);

        $this->session->set_flashdata('exception', $sent ? lang('reminder_sent') : lang('reminder_send_failed'));
        redirect('Maintenance_reminder/index');
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }
}
