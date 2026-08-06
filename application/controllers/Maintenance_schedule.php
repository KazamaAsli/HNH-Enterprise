<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.8: TRAINING & MAINTENANCE - MAINTENANCE SCHEDULES
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Maintenance_schedule extends Cl_Controller {

    private $access_controller = '522';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Maintenance_model');
        $this->load->model('Customer_model');
        $this->load->model('Products_services_model');
        $this->load->model('Project_model');
        $this->load->model('User_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        $method = $this->uri->segment(2);
        $permissions = array(
            '' => 'view', 'index' => 'view', 'details' => 'view', 'export' => 'view',
            // addEdit without an id creates a schedule (add); with an id edits (update).
            'addEdit' => ($this->uri->segment(3)) ? 'update' : 'add',
            'updateStatus' => 'update', 'delete' => 'delete',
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
        $data['schedules'] = $this->Maintenance_model->getMaintenanceSchedulesByCompanyId($company_id, $filters);
        $data['filters'] = $filters;
        $data['main_content'] = $this->load->view('maintenance_schedule/list', $data, true);
        $this->load->view('userHome', $data);
    }

    public function details($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $schedule = $this->Maintenance_model->getMaintenanceScheduleById($id, $company_id);
        if (!$schedule) {
            $this->denyToList();
        }

        $data = array();
        $data['item'] = $schedule;
        $data['logs'] = $this->Maintenance_model->getMaintenanceLogs($id);
        $data['main_content'] = $this->load->view('maintenance_schedule/details', $data, true);
        $this->load->view('userHome', $data);
    }

    public function addEdit($encrypted_id = '') {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $schedule = ($id !== '' && $id) ? $this->Maintenance_model->getMaintenanceScheduleById($id, $company_id) : '';
        if ($id !== '' && $id && !$schedule) {
            $this->denyToList();
        }

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('title', lang('maintenance_title'), 'required|max_length[200]');
            $this->form_validation->set_rules('maintenance_type', lang('maintenance_type'), 'in_list[Preventive,Corrective]');
            $this->form_validation->set_rules('product_service_id', lang('product_service'), 'integer');
            $this->form_validation->set_rules('customer_id', lang('customer'), 'integer');
            $this->form_validation->set_rules('project_id', lang('project'), 'integer');
            $this->form_validation->set_rules('assignee_id', lang('assignee'), 'integer');
            $this->form_validation->set_rules('schedule_date', lang('schedule_date'), 'max_length[20]');
            $this->form_validation->set_rules('start_date', lang('start_date'), 'max_length[20]');
            $this->form_validation->set_rules('end_date', lang('end_date'), 'max_length[20]');
            $this->form_validation->set_rules('description', lang('description'), 'max_length[5000]');

            $additional_error = $this->validateDates();

            if ($this->form_validation->run() === true && $additional_error === '') {
                $header = array(
                    'title' => htmlspecialcharscustom($this->input->post('title')),
                    'maintenance_type' => htmlspecialcharscustom($this->input->post('maintenance_type')),
                    'product_service_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('product_service_id'))),
                    'customer_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('customer_id'))),
                    'project_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('project_id'))),
                    'assignee_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('assignee_id'))),
                    'schedule_date' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('schedule_date'))),
                    'start_date' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('start_date'))),
                    'end_date' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('end_date'))),
                    'description' => htmlspecialcharscustom($this->input->post('description')),
                );

                if ($schedule) {
                    $result = $this->Maintenance_model->updateMaintenanceSchedule($header, $id, $company_id, $this->session->userdata('user_id'));
                    if ($result['success']) {
                        $this->session->set_flashdata('exception', lang('update_success'));
                        redirect('Maintenance_schedule/details/' . $encrypted_id);
                    }
                    $additional_error = $this->saveErrorMessage($result['error']);
                } else {
                    $result = $this->Maintenance_model->createMaintenanceSchedule($header, $company_id, $this->session->userdata('user_id'));
                    if ($result['success']) {
                        $this->session->set_flashdata('exception', lang('insertion_success'));
                        redirect('Maintenance_schedule/details/' . $this->custom->encrypt_decrypt($result['id'], 'encrypt'));
                    }
                    $additional_error = $this->saveErrorMessage($result['error']);
                }
            }

            $this->renderForm($encrypted_id, $schedule, $additional_error);
            return;
        }

        $this->renderForm($encrypted_id, $schedule);
    }

    public function updateStatus($encrypted_id) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('maintenance_status_post_only'));
            redirect('Maintenance_schedule/index');
        }
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $status = htmlspecialcharscustom($this->input->post('status'));

        $allowed = array('Scheduled', 'In Progress', 'Completed', 'Cancelled');
        if (!in_array($status, $allowed, true)) {
            $this->session->set_flashdata('exception_er', lang('invalid_maintenance_status'));
            redirect('Maintenance_schedule/index');
        }

        $result = $this->Maintenance_model->changeMaintenanceStatus($id, $company_id, $status, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', $result['success'] ? lang('update_success') : lang('maintenance_save_failed'));
        redirect('Maintenance_schedule/details/' . $encrypted_id);
    }

    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $this->Maintenance_model->deleteMaintenanceSchedule($id, $company_id, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Maintenance_schedule/index');
    }

    public function export() {
        $company_id = $this->session->userdata('company_id');
        $schedules = $this->Maintenance_model->getMaintenanceSchedulesByCompanyId($company_id, $this->readFilters());

        $this->load->library('excel');
        $excel = new PHPExcel();
        $excel->setActiveSheetIndex(0);
        $sheet = $excel->getActiveSheet();
        $headers = array(
            lang('maintenance_number'), lang('maintenance_type'), lang('maintenance_title'),
            lang('product_service'), lang('customer'), lang('assignee'), lang('schedule_date'), lang('status')
        );
        foreach ($headers as $column => $label) {
            $sheet->setCellValueByColumnAndRow($column, 1, $label);
        }
        $row = 2;
        foreach ($schedules as $schedule) {
            $values = array(
                $schedule->schedule_no,
                $schedule->maintenance_type,
                $schedule->title,
                $schedule->product_service_name,
                $schedule->customer_name,
                $schedule->assignee_name,
                $schedule->schedule_date,
                $schedule->status,
            );
            foreach ($values as $column => $value) {
                $sheet->setCellValueByColumnAndRow($column, $row, $value);
            }
            $row++;
        }

        $file_name = 'MaintenanceSchedules-' . $company_id . '-' . date('Y-m-d') . '.xlsx';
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

    private function renderForm($encrypted_id, $schedule, $item_error = '') {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['encrypted_id'] = $encrypted_id;
        $data['item'] = $schedule;
        $data['products_services'] = $this->Products_services_model->getProductsServicesByCompanyId($company_id);
        $data['customers'] = $this->Customer_model->getCustomersByCompanyId($company_id);
        $data['projects'] = $this->Project_model->getProjectsByCompanyId($company_id);
        $data['users'] = $this->User_model->getUsersByCompanyId($company_id);
        $data['item_error'] = $item_error;
        $data['main_content'] = $this->load->view('maintenance_schedule/add_edit', $data, true);
        $this->load->view('userHome', $data);
    }

    private function validateDates() {
        $schedule_date = htmlspecialcharscustom($this->input->post('schedule_date'));
        $start_date = htmlspecialcharscustom($this->input->post('start_date'));
        $end_date = htmlspecialcharscustom($this->input->post('end_date'));
        if ($schedule_date !== '' && !isValidIsoDate($schedule_date)) {
            return lang('invalid_schedule_date');
        }
        if ($start_date !== '' && !isValidIsoDate($start_date)) {
            return lang('invalid_start_date');
        }
        if ($end_date !== '' && !isValidIsoDate($end_date)) {
            return lang('invalid_end_date');
        }
        if ($start_date && $end_date && strtotime($end_date) < strtotime($start_date)) {
            return lang('maintenance_end_must_follow_start');
        }
        return '';
    }

    private function readFilters() {
        return array(
            'search' => htmlspecialcharscustom($this->input->get('search')),
            'status' => htmlspecialcharscustom($this->input->get('status')),
            'maintenance_type' => htmlspecialcharscustom($this->input->get('maintenance_type')),
        );
    }

    private function saveErrorMessage($error) {
        $messages = array(
            'maintenance_not_found' => lang('maintenance_not_found'),
            'number_generation_failed' => lang('maintenance_number_failed'),
            'insert_failed' => lang('maintenance_save_failed'),
            'transaction_failed' => lang('maintenance_save_failed'),
        );
        return isset($messages[$error]) ? $messages[$error] : lang('maintenance_save_failed');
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
        redirect('Maintenance_schedule/index');
        exit;
    }
}
