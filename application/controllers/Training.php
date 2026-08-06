<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.8: TRAINING & MAINTENANCE - TRAINING
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Training extends Cl_Controller {

    private $access_controller = '492';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Training_model');
        $this->load->model('User_model');
        $this->load->model('Customer_model');
        $this->load->model('Project_model');
        $this->load->model('Sales_order_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        $method = $this->uri->segment(2);
        $permissions = array(
            '' => 'view', 'index' => 'view', 'details' => 'view', 'export' => 'view',
            'calendar' => 'view',
            // addEdit without an id creates a training (add); with an id edits (update).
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
        $data['trainings'] = $this->Training_model->getTrainingsByCompanyId($company_id, $filters);
        $data['filters'] = $filters;
        $data['customers'] = $this->Customer_model->getCustomersByCompanyId($company_id);
        $data['projects'] = $this->Project_model->getProjectsByCompanyId($company_id);
        $data['main_content'] = $this->load->view('training/list', $data, true);
        $this->load->view('userHome', $data);
    }

    public function calendar() {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['trainings'] = $this->Training_model->getTrainingsForCalendar($company_id);
        $data['main_content'] = $this->load->view('training/calendar', $data, true);
        $this->load->view('userHome', $data);
    }

    public function addEdit($encrypted_id = '') {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $training = ($id !== '' && $id) ? $this->Training_model->getTrainingById($id, $company_id) : '';
        if ($id !== '' && $id && !$training) {
            $this->denyToList();
        }

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('title', lang('training_title'), 'required|max_length[200]');
            $this->form_validation->set_rules('description', lang('description'), 'max_length[5000]');
            $this->form_validation->set_rules('customer_id', lang('customer'), 'integer');
            $this->form_validation->set_rules('project_id', lang('project'), 'integer');
            $this->form_validation->set_rules('sales_order_id', lang('sales_order'), 'integer');
            $this->form_validation->set_rules('trainer_id', lang('trainer'), 'integer');
            $this->form_validation->set_rules('location', lang('location'), 'max_length[200]');
            $this->form_validation->set_rules('schedule_start', lang('schedule_start'), 'max_length[20]');
            $this->form_validation->set_rules('schedule_end', lang('schedule_end'), 'max_length[20]');

            $additional_error = $this->validateScheduleFields();

            if ($this->form_validation->run() === true && $additional_error === '') {
                $header = array(
                    'title' => htmlspecialcharscustom($this->input->post('title')),
                    'description' => htmlspecialcharscustom($this->input->post('description')),
                    'customer_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('customer_id'))),
                    'project_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('project_id'))),
                    'sales_order_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('sales_order_id'))),
                    'trainer_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('trainer_id'))),
                    'location' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('location'))),
                    'schedule_start' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('schedule_start'))),
                    'schedule_end' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('schedule_end'))),
                );

                if ($training) {
                    $result = $this->Training_model->updateTraining($header, $id, $company_id, $this->session->userdata('user_id'));
                    if ($result['success']) {
                        $this->session->set_flashdata('exception', lang('update_success'));
                        redirect('Training/details/' . $encrypted_id);
                    }
                } else {
                    $result = $this->Training_model->createTraining($header, $company_id, $this->session->userdata('user_id'));
                    if ($result['success']) {
                        $this->session->set_flashdata('exception', lang('insertion_success'));
                        redirect('Training/details/' . $this->custom->encrypt_decrypt($result['id'], 'encrypt'));
                    }
                    $additional_error = $this->saveErrorMessage($result['error']);
                }
            }

            $this->renderForm($encrypted_id, $training, $additional_error);
            return;
        }

        $this->renderForm($encrypted_id, $training);
    }

    public function details($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $training = $this->Training_model->getTrainingById($id, $company_id);
        if (!$training) {
            $this->denyToList();
        }

        $data = array();
        $data['item'] = $training;
        $data['participants'] = $this->Training_model->getParticipants($id);
        $data['checklist'] = $this->Training_model->getChecklistItems($id);
        $data['checklist_progress'] = $this->Training_model->getChecklistProgress($id);
        $data['materials'] = $this->Training_model->getMaterials($id);
        $data['logs'] = $this->Training_model->getTrainingLogs($id);
        $data['users'] = $this->User_model->getUsersByCompanyId($company_id);
        $data['main_content'] = $this->load->view('training/details', $data, true);
        $this->load->view('userHome', $data);
    }

    public function updateStatus($encrypted_id) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('training_status_post_only'));
            redirect('Training/index');
        }
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $status = htmlspecialcharscustom($this->input->post('status'));

        $allowed = array('Scheduled', 'In Progress', 'Completed', 'Cancelled');
        if (!in_array($status, $allowed, true)) {
            $this->session->set_flashdata('exception_er', lang('invalid_training_status'));
            redirect('Training/details/' . $encrypted_id);
        }

        $result = $this->Training_model->changeTrainingStatus($id, $company_id, $status, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', $result['success'] ? lang('update_success') : lang('training_save_failed'));
        redirect('Training/details/' . $encrypted_id);
    }

    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $training = $this->Training_model->getTrainingById($id, $company_id);
        if ($training) {
            $this->Training_model->insertTrainingLog($id, 'Training deleted', $training->title, $this->session->userdata('user_id'), $company_id);
        }
        $this->Training_model->deleteTraining($id, $company_id, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Training/index');
    }

    public function export() {
        $company_id = $this->session->userdata('company_id');
        $trainings = $this->Training_model->getTrainingsByCompanyId($company_id, $this->readFilters());

        $this->load->library('excel');
        $excel = new PHPExcel();
        $excel->setActiveSheetIndex(0);
        $sheet = $excel->getActiveSheet();
        $headers = array(
            lang('training_number'), lang('training_title'), lang('trainer'), lang('location'),
            lang('schedule_start'), lang('schedule_end'), lang('status')
        );
        foreach ($headers as $column => $label) {
            $sheet->setCellValueByColumnAndRow($column, 1, $label);
        }
        $row = 2;
        foreach ($trainings as $training) {
            $values = array(
                $training->training_no,
                $training->title,
                $training->trainer_name,
                $training->location,
                $training->schedule_start,
                $training->schedule_end,
                $training->status,
            );
            foreach ($values as $column => $value) {
                $sheet->setCellValueByColumnAndRow($column, $row, $value);
            }
            $row++;
        }

        $file_name = 'Trainings-' . $company_id . '-' . date('Y-m-d') . '.xlsx';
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

    private function renderForm($encrypted_id, $training, $item_error = '') {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['encrypted_id'] = $encrypted_id;
        $data['item'] = $training;
        $data['users'] = $this->User_model->getUsersByCompanyId($company_id);
        $data['customers'] = $this->Customer_model->getCustomersByCompanyId($company_id);
        $data['projects'] = $this->Project_model->getProjectsByCompanyId($company_id);
        $data['sales_orders'] = $this->Sales_order_model->getSalesOrdersByCompanyId($company_id);
        $data['item_error'] = $item_error;
        $data['main_content'] = $this->load->view('training/add_edit', $data, true);
        $this->load->view('userHome', $data);
    }

    private function validateScheduleFields() {
        $start_date = htmlspecialcharscustom($this->input->post('schedule_start'));
        $end_date = htmlspecialcharscustom($this->input->post('schedule_end'));
        if ($start_date !== '' && !isValidIsoDate($start_date)) {
            return lang('invalid_schedule_start');
        }
        if ($end_date !== '' && !isValidIsoDate($end_date)) {
            return lang('invalid_schedule_end');
        }
        if ($start_date && $end_date && strtotime($end_date) < strtotime($start_date)) {
            return lang('schedule_end_must_follow_start');
        }
        return '';
    }

    private function readFilters() {
        return array(
            'search' => htmlspecialcharscustom($this->input->get('search')),
            'status' => htmlspecialcharscustom($this->input->get('status')),
            'customer_id' => htmlspecialcharscustom($this->input->get('customer_id')),
            'project_id' => htmlspecialcharscustom($this->input->get('project_id')),
        );
    }

    private function saveErrorMessage($error) {
        $messages = array(
            'training_not_found' => lang('training_not_found'),
            'number_generation_failed' => lang('training_number_failed'),
            'insert_failed' => lang('training_save_failed'),
            'transaction_failed' => lang('training_save_failed'),
        );
        return isset($messages[$error]) ? $messages[$error] : lang('training_save_failed');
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
        redirect('Training/index');
        exit;
    }
}
