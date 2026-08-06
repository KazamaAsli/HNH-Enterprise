<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.8: TRAINING & MAINTENANCE - WARRANTIES
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Warranty extends Cl_Controller {

    private $access_controller = '514';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Maintenance_model');
        $this->load->model('Customer_model');
        $this->load->model('Products_services_model');
        $this->load->model('Sales_invoice_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        $method = $this->uri->segment(2);
        $permissions = array(
            '' => 'view', 'index' => 'view', 'addEdit' => ($this->uri->segment(3)) ? 'update' : 'add',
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
        $data['warranties'] = $this->Maintenance_model->getWarrantiesByCompanyId($company_id, $filters);
        $data['filters'] = $filters;
        $data['main_content'] = $this->load->view('warranty/list', $data, true);
        $this->load->view('userHome', $data);
    }

    public function addEdit($encrypted_id = '') {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $warranty = ($id !== '' && $id) ? $this->Maintenance_model->getWarrantyById($id, $company_id) : '';
        if ($id !== '' && $id && !$warranty) {
            $this->denyToList();
        }

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('product_service_id', lang('product_service'), 'integer');
            $this->form_validation->set_rules('customer_id', lang('customer'), 'integer');
            $this->form_validation->set_rules('sales_invoice_id', lang('sales_invoice'), 'integer');
            $this->form_validation->set_rules('start_date', lang('start_date'), 'max_length[20]');
            $this->form_validation->set_rules('end_date', lang('end_date'), 'max_length[20]');
            $this->form_validation->set_rules('description', lang('description'), 'max_length[5000]');

            $additional_error = $this->validateWarrantyDates();

            if ($this->form_validation->run() === true && $additional_error === '') {
                $header = array(
                    'product_service_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('product_service_id'))),
                    'customer_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('customer_id'))),
                    'sales_invoice_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('sales_invoice_id'))),
                    'start_date' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('start_date'))),
                    'end_date' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('end_date'))),
                    'description' => htmlspecialcharscustom($this->input->post('description')),
                );

                if ($warranty) {
                    $result = $this->Maintenance_model->updateWarranty($header, $id, $company_id, $this->session->userdata('user_id'));
                    if ($result['success']) {
                        $this->session->set_flashdata('exception', lang('update_success'));
                        redirect('Warranty/index');
                    }
                    $additional_error = $this->saveErrorMessage($result['error']);
                } else {
                    $result = $this->Maintenance_model->createWarranty($header, $company_id, $this->session->userdata('user_id'));
                    if ($result['success']) {
                        $this->session->set_flashdata('exception', lang('insertion_success'));
                        redirect('Warranty/index');
                    }
                    $additional_error = $this->saveErrorMessage($result['error']);
                }
            }

            $this->renderForm($encrypted_id, $warranty, $additional_error);
            return;
        }

        $this->renderForm($encrypted_id, $warranty);
    }

    public function updateStatus($encrypted_id) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('warranty_status_post_only'));
            redirect('Warranty/index');
        }
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $status = htmlspecialcharscustom($this->input->post('status'));

        $allowed = array('Active', 'Expired', 'Claimed');
        if (!in_array($status, $allowed, true)) {
            $this->session->set_flashdata('exception_er', lang('invalid_warranty_status'));
            redirect('Warranty/index');
        }

        $result = $this->Maintenance_model->changeWarrantyStatus($id, $company_id, $status, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', $result['success'] ? lang('update_success') : lang('warranty_save_failed'));
        redirect('Warranty/index');
    }

    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $this->Maintenance_model->deleteWarranty($id, $company_id, $this->session->userdata('user_id'));
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Warranty/index');
    }

    private function renderForm($encrypted_id, $warranty, $item_error = '') {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['encrypted_id'] = $encrypted_id;
        $data['item'] = $warranty;
        $data['products_services'] = $this->Products_services_model->getProductsServicesByCompanyId($company_id);
        $data['customers'] = $this->Customer_model->getCustomersByCompanyId($company_id);
        $data['sales_invoices'] = $this->Sales_invoice_model->getInvoicesByCompanyId($company_id);
        $data['item_error'] = $item_error;
        $data['main_content'] = $this->load->view('warranty/add_edit', $data, true);
        $this->load->view('userHome', $data);
    }

    private function validateWarrantyDates() {
        $start_date = htmlspecialcharscustom($this->input->post('start_date'));
        $end_date = htmlspecialcharscustom($this->input->post('end_date'));
        if ($start_date !== '' && !isValidIsoDate($start_date)) {
            return lang('invalid_start_date');
        }
        if ($end_date !== '' && !isValidIsoDate($end_date)) {
            return lang('invalid_end_date');
        }
        if ($start_date && $end_date && strtotime($end_date) < strtotime($start_date)) {
            return lang('warranty_end_must_follow_start');
        }
        return '';
    }

    private function readFilters() {
        return array(
            'search' => htmlspecialcharscustom($this->input->get('search')),
            'status' => htmlspecialcharscustom($this->input->get('status')),
        );
    }

    private function saveErrorMessage($error) {
        $messages = array(
            'warranty_not_found' => lang('warranty_not_found'),
            'number_generation_failed' => lang('warranty_number_failed'),
            'insert_failed' => lang('warranty_save_failed'),
            'transaction_failed' => lang('warranty_save_failed'),
        );
        return isset($messages[$error]) ? $messages[$error] : lang('warranty_save_failed');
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
        redirect('Warranty/index');
        exit;
    }
}
