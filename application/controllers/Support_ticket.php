<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.8: TRAINING & MAINTENANCE - SUPPORT TICKETS
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Support_ticket extends Cl_Controller {

    private $access_controller = '509';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Maintenance_model');
        $this->load->model('Customer_model');
        $this->load->model('User_model');
        $this->load->model('Project_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        $method = $this->uri->segment(2);
        $permissions = array(
            '' => 'view', 'index' => 'view', 'details' => 'view', 'export' => 'view',
            // addEdit without an id creates a ticket (add); with an id edits (update).
            'addEdit' => ($this->uri->segment(3)) ? 'update' : 'add',
            'updateStatus' => 'update', 'delete' => 'delete',
            'slaTerms' => 'view',
            // saveSlaTerm without an id creates an SLA term (add); with an id edits (update).
            'saveSlaTerm' => ($this->uri->segment(3)) ? 'update' : 'add',
            'deleteSlaTerm' => 'delete',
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
        $filters = $this->readFilters();

        $data = array();
        $data['tickets'] = $this->Maintenance_model->getTicketsByCompanyId($company_id, $filters);
        $data['filters'] = $filters;
        $data['main_content'] = $this->load->view('support_ticket/list', $data, true);
        $this->load->view('userHome', $data);
    }

    public function addEdit($encrypted_id = '') {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $ticket = ($id !== '' && $id) ? $this->Maintenance_model->getTicketById($id, $company_id) : '';
        if ($id !== '' && $id && !$ticket) {
            $this->denyToList();
        }

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('subject', lang('ticket_subject'), 'required|max_length[200]');
            $this->form_validation->set_rules('description', lang('description'), 'max_length[5000]');
            $this->form_validation->set_rules('resolution', lang('resolution'), 'max_length[5000]');
            $this->form_validation->set_rules('priority', lang('priority'), 'in_list[Low,Normal,High,Critical]');
            $this->form_validation->set_rules('requester_id', lang('requester'), 'integer');
            $this->form_validation->set_rules('assignee_id', lang('assignee'), 'integer');
            $this->form_validation->set_rules('customer_id', lang('customer'), 'integer');
            $this->form_validation->set_rules('project_id', lang('project'), 'integer');
            $this->form_validation->set_rules('warranty_id', lang('warranty'), 'integer');
            $this->form_validation->set_rules('sla_term_id', lang('sla_term'), 'integer');

            $item_error = '';
            if ($this->form_validation->run() === true) {
                $header = $this->readTicketPost($ticket);
                if ($ticket) {
                    $result = $this->Maintenance_model->updateTicket($header, $id, $company_id, $this->session->userdata('user_id'));
                    if ($result['success']) {
                        $this->session->set_flashdata('exception', lang('update_success'));
                        redirect('Support_ticket/details/' . $encrypted_id);
                    }
                    $item_error = $this->saveErrorMessage($result['error']);
                } else {
                    $result = $this->Maintenance_model->createTicket($header, $company_id, $this->session->userdata('user_id'));
                    if ($result['success']) {
                        $this->session->set_flashdata('exception', lang('insertion_success'));
                        redirect('Support_ticket/details/' . $this->custom->encrypt_decrypt($result['id'], 'encrypt'));
                    }
                    $item_error = $this->saveErrorMessage($result['error']);
                }
            }

            $this->renderForm($encrypted_id, $ticket, $item_error);
            return;
        }

        $this->renderForm($encrypted_id, $ticket);
    }

    public function details($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $ticket = $this->Maintenance_model->getTicketById($id, $company_id);
        if (!$ticket) {
            $this->denyToList();
        }

        $data = array();
        $data['item'] = $ticket;
        $data['logs'] = $this->Maintenance_model->getTicketLogs($id);
        $data['users'] = $this->User_model->getUsersByCompanyId($company_id);
        $data['main_content'] = $this->load->view('support_ticket/details', $data, true);
        $this->load->view('userHome', $data);
    }

    public function updateStatus($encrypted_id) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('ticket_status_post_only'));
            redirect('Support_ticket/index');
        }
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $status = htmlspecialcharscustom($this->input->post('status'));

        $allowed = array('Open', 'In Progress', 'Resolved', 'Closed');
        if (!in_array($status, $allowed, true)) {
            $this->session->set_flashdata('exception_er', lang('invalid_ticket_status'));
            redirect('Support_ticket/details/' . $encrypted_id);
        }

        $result = $this->Maintenance_model->changeTicketStatus($id, $company_id, $status, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', $result['success'] ? lang('update_success') : lang('ticket_save_failed'));
        redirect('Support_ticket/details/' . $encrypted_id);
    }

    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $this->Maintenance_model->deleteTicket($id, $company_id, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Support_ticket/index');
    }

    public function export() {
        $company_id = $this->session->userdata('company_id');
        $tickets = $this->Maintenance_model->getTicketsByCompanyId($company_id, $this->readFilters());

        $this->load->library('excel');
        $excel = new PHPExcel();
        $excel->setActiveSheetIndex(0);
        $sheet = $excel->getActiveSheet();
        $headers = array(
            lang('ticket_number'), lang('ticket_subject'), lang('priority'), lang('status'),
            lang('requester'), lang('assignee'), lang('customer'), lang('sla_resolution_due')
        );
        foreach ($headers as $column => $label) {
            $sheet->setCellValueByColumnAndRow($column, 1, $label);
        }
        $row = 2;
        foreach ($tickets as $ticket) {
            $values = array(
                $ticket->ticket_no,
                $ticket->subject,
                $ticket->priority,
                $ticket->status,
                $ticket->requester_name,
                $ticket->assignee_name,
                $ticket->customer_name,
                $ticket->sla_resolution_due,
            );
            foreach ($values as $column => $value) {
                $sheet->setCellValueByColumnAndRow($column, $row, $value);
            }
            $row++;
        }

        $file_name = 'SupportTickets-' . $company_id . '-' . date('Y-m-d') . '.xlsx';
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $file_name . '"');
        header('Cache-Control: max-age=0');
        $writer = new PHPExcel_Writer_Excel2007($excel);
        $writer->save('php://output');
        exit;
    }

    /* SLA term management is kept on the same permission (update/add/delete on the module). */

    public function slaTerms() {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['sla_terms'] = $this->Maintenance_model->getSlaTerms($company_id);
        $data['main_content'] = $this->load->view('support_ticket/sla_terms', $data, true);
        $this->load->view('userHome', $data);
    }

    public function saveSlaTerm($encrypted_id = '') {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('sla_term_post_only'));
            redirect('Support_ticket/slaTerms');
        }
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $this->form_validation->set_rules('sla_name', lang('sla_name'), 'required|max_length[100]');
        $this->form_validation->set_rules('response_hours', lang('response_hours'), 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('resolution_hours', lang('resolution_hours'), 'required|integer|greater_than[0]');

        if ($this->form_validation->run() === true) {
            $data = array(
                'sla_name' => htmlspecialcharscustom($this->input->post('sla_name')),
                'response_hours' => (int)htmlspecialcharscustom($this->input->post('response_hours')),
                'resolution_hours' => (int)htmlspecialcharscustom($this->input->post('resolution_hours')),
            );
            if ($id !== '' && $id) {
                $result = $this->Maintenance_model->updateSlaTerm($data, $id, $company_id);
            } else {
                $result = $this->Maintenance_model->insertSlaTerm($data, $company_id, $this->session->userdata('user_id'));
            }
            $this->session->set_flashdata('exception', $result['success'] ? lang('update_success') : lang('ticket_save_failed'));
        } else {
            $this->session->set_flashdata('exception_er', lang('sla_term_validation_error'));
        }
        redirect('Support_ticket/slaTerms');
    }

    public function deleteSlaTerm($encrypted_id) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('sla_term_post_only'));
            redirect('Support_ticket/slaTerms');
        }
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $this->Maintenance_model->deleteSlaTerm($id, $company_id);
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Support_ticket/slaTerms');
    }

    private function renderForm($encrypted_id, $ticket, $item_error = '') {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['encrypted_id'] = $encrypted_id;
        $data['item'] = $ticket;
        $data['customers'] = $this->Customer_model->getCustomersByCompanyId($company_id);
        $data['users'] = $this->User_model->getUsersByCompanyId($company_id);
        $data['projects'] = $this->Project_model->getProjectsByCompanyId($company_id);
        $data['warranties'] = $this->Maintenance_model->getWarrantiesByCompanyId($company_id);
        $data['sla_terms'] = $this->Maintenance_model->getSlaTerms($company_id);
        $data['item_error'] = $item_error;
        $data['main_content'] = $this->load->view('support_ticket/add_edit', $data, true);
        $this->load->view('userHome', $data);
    }

    private function readTicketPost($existing = '') {
        $company_id = $this->session->userdata('company_id');
        $sla_term_id = $this->emptyToNull(htmlspecialcharscustom($this->input->post('sla_term_id')));
        $sla_term = $sla_term_id ? $this->Maintenance_model->getSlaTermById($sla_term_id, $company_id) : '';
        $sla_response_due = null;
        $sla_resolution_due = null;
        if ($sla_term) {
            $now = date('Y-m-d H:i:s');
            if ($existing && $existing->sla_term_id == $sla_term_id && $existing->sla_response_due) {
                // Preserve the original SLA clock unless the SLA term actually changed.
                $sla_response_due = $existing->sla_response_due;
                $sla_resolution_due = $existing->sla_resolution_due;
            } else {
                $sla_response_due = date('Y-m-d H:i:s', strtotime('+' . (int)$sla_term->response_hours . ' hours', strtotime($now)));
                $sla_resolution_due = date('Y-m-d H:i:s', strtotime('+' . (int)$sla_term->resolution_hours . ' hours', strtotime($now)));
            }
        }
        return array(
            'subject' => htmlspecialcharscustom($this->input->post('subject')),
            'description' => htmlspecialcharscustom($this->input->post('description')),
            'resolution' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('resolution'))),
            'priority' => htmlspecialcharscustom($this->input->post('priority')),
            'requester_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('requester_id'))),
            'assignee_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('assignee_id'))),
            'customer_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('customer_id'))),
            'project_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('project_id'))),
            'warranty_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('warranty_id'))),
            'sla_term_id' => $sla_term_id,
            'sla_response_due' => $sla_response_due,
            'sla_resolution_due' => $sla_resolution_due,
        );
    }

    private function readFilters() {
        return array(
            'search' => htmlspecialcharscustom($this->input->get('search')),
            'status' => htmlspecialcharscustom($this->input->get('status')),
            'priority' => htmlspecialcharscustom($this->input->get('priority')),
        );
    }

    private function saveErrorMessage($error) {
        $messages = array(
            'ticket_not_found' => lang('ticket_not_found'),
            'number_generation_failed' => lang('ticket_number_failed'),
            'insert_failed' => lang('ticket_save_failed'),
            'transaction_failed' => lang('ticket_save_failed'),
        );
        return isset($messages[$error]) ? $messages[$error] : lang('ticket_save_failed');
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
        redirect('Support_ticket/index');
        exit;
    }
}
