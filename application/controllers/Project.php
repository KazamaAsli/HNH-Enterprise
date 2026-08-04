<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.7: PROJECT MANAGEMENT
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Project extends Cl_Controller {

    private $access_controller = '475';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Project_model');
        $this->load->model('Customer_model');
        $this->load->model('User_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        $method = $this->uri->segment(2);
        $permissions = array(
            '' => 'view', 'index' => 'view', 'details' => 'view', 'export' => 'view',
            // addEdit without an id creates a project (add); with an id edits (update).
            'addEdit' => ($this->uri->segment(3)) ? 'update' : 'add',
            'updateStatus' => 'update', 'delete' => 'delete',
            'convertFromSalesOrder' => 'add',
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
        $data['projects'] = $this->Project_model->getProjectsByCompanyId($company_id, $filters);
        $data['customers'] = $this->Customer_model->getCustomersByCompanyId($company_id);
        $data['filters'] = $filters;
        $data['main_content'] = $this->load->view('project/list', $data, true);
        $this->load->view('userHome', $data);
    }

    public function addEdit($encrypted_id = '') {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $project = ($id !== '' && $id) ? $this->Project_model->getProjectById($id, $company_id) : '';
        if ($id !== '' && $id && !$project) {
            $this->denyToList();
        }
        if ($project && !empty($project->sales_order_id)) {
            // Budget from an SO is linked to that SO; editing the header is
            // still allowed, but the budget/spent are shown as read-only info.
        }

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('project_name', lang('project_name'), 'required|max_length[200]');
            $this->form_validation->set_rules('description', lang('description'), 'max_length[5000]');
            $this->form_validation->set_rules('customer_id', lang('customer'), 'integer');
            $this->form_validation->set_rules('pic_id', lang('internal_pic'), 'integer');
            $this->form_validation->set_rules('budget', lang('budget'), 'numeric|greater_than_equal_to[0]');
            $this->form_validation->set_rules('start_date', lang('start_date'), 'max_length[20]');
            $this->form_validation->set_rules('target_completion_date', lang('target_completion_date'), 'max_length[20]');

            $additional_error = $this->validateExecutionFields();

            if ($this->form_validation->run() === true && $additional_error === '') {
                $header = array(
                    'project_name' => htmlspecialcharscustom($this->input->post('project_name')),
                    'description' => htmlspecialcharscustom($this->input->post('description')),
                    'customer_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('customer_id'))),
                    'pic_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('pic_id'))),
                    'budget' => (float)htmlspecialcharscustom($this->input->post('budget')),
                    'start_date' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('start_date'))),
                    'target_completion_date' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('target_completion_date'))),
                );

                if ($project) {
                    $result = $this->Project_model->updateProject($header, $id, $company_id, $this->session->userdata('user_id'));
                    if ($result['success']) {
                        $this->session->set_flashdata('exception', lang('update_success'));
                        redirect('Project/details/' . $encrypted_id);
                    }
                } else {
                    $result = $this->Project_model->createProject($header, $company_id, $this->session->userdata('user_id'));
                    if ($result['success']) {
                        $this->session->set_flashdata('exception', lang('insertion_success'));
                        redirect('Project/details/' . $this->custom->encrypt_decrypt($result['id'], 'encrypt'));
                    }
                    $additional_error = $this->saveErrorMessage($result['error']);
                }
            }

            $this->renderForm($encrypted_id, $project, $additional_error);
            return;
        }

        $this->renderForm($encrypted_id, $project);
    }

    public function details($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $project = $this->Project_model->getProjectById($id, $company_id);
        if (!$project) {
            $this->denyToList();
        }

        $data = array();
        $data['item'] = $project;
        $data['milestones'] = $this->Project_model->getMilestones($id);
        $data['tasks'] = $this->Project_model->getTasks($id);
        $data['attachments'] = $this->Project_model->getAttachments($id);
        $data['timeline'] = $this->Project_model->getActivityLog($id);
        $data['users'] = $this->User_model->getUsersByCompanyId($company_id);
        $data['main_content'] = $this->load->view('project/details', $data, true);
        $this->load->view('userHome', $data);
    }

    /**
     * Create a Project from one Sales Order (one-way, unique).
     */
    public function convertFromSalesOrder($encrypted_sales_order_id) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('project_conversion_post_only'));
            redirect('SalesOrder/details/' . $encrypted_sales_order_id);
        }
        $sales_order_id = $this->custom->encrypt_decrypt($encrypted_sales_order_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $user_id = $this->session->userdata('user_id');

        if (!$sales_order_id) {
            $this->session->set_flashdata('exception_er', lang('sales_order_not_found'));
            redirect('SalesOrder/index');
        }

        $result = $this->Project_model->createFromSalesOrder($sales_order_id, $company_id, $user_id);
        if (!$result['success']) {
            $this->session->set_flashdata('exception_er', $this->conversionErrorMessage($result['error']));
            redirect('SalesOrder/details/' . $encrypted_sales_order_id);
        }

        if (!empty($result['created'])) {
            $this->session->set_flashdata('exception', lang('project_conversion_success'));
        } else {
            $this->session->set_flashdata('exception', lang('project_already_exists'));
        }
        redirect('Project/details/' . $this->custom->encrypt_decrypt($result['id'], 'encrypt'));
    }

    public function updateStatus($encrypted_id) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('project_status_post_only'));
            redirect('Project/index');
        }
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $status = htmlspecialcharscustom($this->input->post('status'));

        $allowed = array('Not Started', 'In Progress', 'On Hold', 'Completed', 'Cancelled');
        if (!in_array($status, $allowed, true)) {
            $this->session->set_flashdata('exception_er', lang('invalid_project_status'));
            redirect('Project/details/' . $encrypted_id);
        }

        $result = $this->Project_model->changeProjectStatus($id, $company_id, $status, $this->session->userdata('user_id'));
        if ($result['success']) {
            $this->session->set_flashdata('exception', lang('update_success'));
        } else {
            $this->session->set_flashdata('exception_er', $this->saveErrorMessage($result['error']));
        }
        redirect('Project/details/' . $encrypted_id);
    }

    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $this->Project_model->deleteProject($id, $company_id, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Project/index');
    }

    public function export() {
        $company_id = $this->session->userdata('company_id');
        $projects = $this->Project_model->getProjectsByCompanyId($company_id, $this->readFilters());

        $this->load->library('excel');
        $excel = new PHPExcel();
        $excel->setActiveSheetIndex(0);
        $sheet = $excel->getActiveSheet();
        $headers = array(
            lang('project_number'), lang('project_name'), lang('customer'), lang('internal_pic'),
            lang('status'), lang('start_date'), lang('target_completion_date'), lang('budget'),
            lang('spent'), lang('progress')
        );
        foreach ($headers as $column => $label) {
            $sheet->setCellValueByColumnAndRow($column, 1, $label);
        }
        $row = 2;
        foreach ($projects as $project) {
            $values = array(
                $project->project_no,
                $project->project_name,
                $project->customer_name,
                $project->pic_name,
                $project->status,
                $project->start_date,
                $project->target_completion_date,
                $project->budget,
                $project->spent_amount,
                $project->progress_percent . '%',
            );
            foreach ($values as $column => $value) {
                $sheet->setCellValueByColumnAndRow($column, $row, $value);
            }
            $row++;
        }

        $file_name = 'Projects-' . $company_id . '-' . date('Y-m-d') . '.xlsx';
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

    private function renderForm($encrypted_id, $project, $item_error = '') {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['encrypted_id'] = $encrypted_id;
        $data['item'] = $project;
        $data['customers'] = $this->Customer_model->getCustomersByCompanyId($company_id);
        $data['users'] = $this->User_model->getUsersByCompanyId($company_id);
        $data['item_error'] = $item_error;
        $data['main_content'] = $this->load->view('project/add_edit', $data, true);
        $this->load->view('userHome', $data);
    }

    private function validateExecutionFields() {
        $start_date = htmlspecialcharscustom($this->input->post('start_date'));
        $target_date = htmlspecialcharscustom($this->input->post('target_completion_date'));
        if ($start_date !== '' && !isValidIsoDate($start_date)) {
            return lang('invalid_start_date');
        }
        if ($target_date !== '' && !isValidIsoDate($target_date)) {
            return lang('invalid_target_completion_date');
        }
        if ($start_date && $target_date && strtotime($target_date) < strtotime($start_date)) {
            return lang('target_date_must_follow_start_date');
        }
        return '';
    }

    private function readFilters() {
        return array(
            'search' => htmlspecialcharscustom($this->input->get('search')),
            'status' => htmlspecialcharscustom($this->input->get('status')),
        );
    }

    private function conversionErrorMessage($error) {
        $messages = array(
            'sales_order_not_found' => lang('sales_order_not_found'),
            'sales_order_not_eligible_for_project' => lang('sales_order_not_eligible_for_project'),
            'number_generation_failed' => lang('project_number_failed'),
            'insert_failed' => lang('project_conversion_failed'),
            'transaction_failed' => lang('project_conversion_failed'),
        );
        return isset($messages[$error]) ? $messages[$error] : lang('project_conversion_failed');
    }

    private function saveErrorMessage($error) {
        $messages = array(
            'project_not_found' => lang('project_not_found'),
            'number_generation_failed' => lang('project_number_failed'),
            'insert_failed' => lang('project_save_failed'),
            'transaction_failed' => lang('project_save_failed'),
        );
        return isset($messages[$error]) ? $messages[$error] : lang('project_save_failed');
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
