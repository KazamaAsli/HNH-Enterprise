<?php
/*
  ###########################################################
  # PRODUCT NAME: 	HNH Enterprise
  ###########################################################
  # AUTHER:		HNH Enterprise
  ###########################################################
  # EMAIL:		info@hnh-enterprise.com
  ###########################################################
  # COPYRIGHTS:		RESERVED BY HNH ENTERPRISE
  ###########################################################
  # WEBSITE:		https://hnh-enterprise.com
  ###########################################################
  # This is Customer Controller (Phase 4.2 - Customer Management Foundation)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer extends Cl_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Authentication_model');
        $this->load->model('Common_model');
        $this->load->model('Customer_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        //start check access function
        $segment_2 = $this->uri->segment(2);
        $segment_3 = $this->uri->segment(3);
        $controller = "446";
        $function = "";

        if ($segment_2 == "index" || $segment_2 == "") {
            $function = "view";
        } elseif ($segment_2 == "addEdit") {
            $function = ($segment_3) ? "update" : "add";
        } elseif ($segment_2 == "delete") {
            $function = "delete";
        } elseif ($segment_2 == "details") {
            $function = "view";
        } elseif ($segment_2 == "export") {
            $function = "view";
        } else {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Authentication/userProfile');
        }

        if (!checkAccess($controller, $function)) {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Authentication/userProfile');
        }
        //end check access function
    }

    /**
     * list customers with search / status filter
     * @access public
     * @return void
     */
    public function index() {
        $company_id = $this->session->userdata('company_id');

        $filters = array();
        $filters['search'] = htmlspecialcharscustom($this->input->get('search'));
        $filters['status'] = htmlspecialcharscustom($this->input->get('status'));

        $data = array();
        $data['customers'] = $this->Customer_model->getCustomersByCompanyId($company_id, $filters);
        $data['filters'] = $filters;
        $data['main_content'] = $this->load->view('customer/list', $data, TRUE);
        $this->load->view('userHome', $data);
    }

    /**
     * add / edit customer
     * @access public
     * @return void
     * @param string
     */
    public function addEdit($encrypted_id = "") {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $item = ($id != "") ? $this->Customer_model->getCustomerById($id, $company_id) : '';
        if ($id != "" && !$item) {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Customer/index');
        }

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('company_name', lang('company_name'), 'required|max_length[200]');
            $this->form_validation->set_rules('contact_person', lang('contact_person'), 'max_length[150]');
            $this->form_validation->set_rules('phone', lang('phone'), 'max_length[50]');
            $this->form_validation->set_rules('whatsapp', lang('whatsapp'), 'max_length[50]');
            $this->form_validation->set_rules('email', lang('email'), 'valid_email|max_length[120]');
            $this->form_validation->set_rules('city', lang('city'), 'max_length[100]');
            $this->form_validation->set_rules('province', lang('province'), 'max_length[100]');
            $this->form_validation->set_rules('postal_code', lang('postal_code'), 'max_length[20]');
            $this->form_validation->set_rules('npwp', lang('npwp'), 'max_length[50]');
            $this->form_validation->set_rules('status', lang('status'), 'required|in_list[Active,Inactive]');

            if ($this->form_validation->run() == TRUE) {
                $data = array();
                $data['company_name'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('company_name')));
                $data['contact_person'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('contact_person')));
                $data['phone'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('phone')));
                $data['whatsapp'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('whatsapp')));
                $data['email'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('email')));
                $data['address'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('address')));
                $data['city'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('city')));
                $data['province'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('province')));
                $data['postal_code'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('postal_code')));
                $data['npwp'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('npwp')));
                $data['notes'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('notes')));
                $data['status'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('status')));

                if ($id == "") {
                    $data['customer_code'] = $this->Customer_model->getNextCustomerCode($company_id);
                    $data['company_id'] = $company_id;
                    $data['created_by'] = $this->session->userdata('user_id');
                    $data['created_date'] = date('Y-m-d H:i:s');
                    $data['updated_date'] = date('Y-m-d H:i:s');
                    $data['del_status'] = 'Live';
                    $this->Customer_model->insertCustomer($data);
                    $this->session->set_flashdata('exception', lang('insertion_success'));
                } else {
                    $data['updated_date'] = date('Y-m-d H:i:s');
                    $this->Customer_model->updateCustomer($data, $id, $company_id);
                    $this->session->set_flashdata('exception', lang('update_success'));
                }
                redirect('Customer/index');
            } else {
                $data = array();
                $data['encrypted_id'] = $encrypted_id;
                $data['item'] = $item;
                $data['main_content'] = $this->load->view('customer/add_edit', $data, TRUE);
                $this->load->view('userHome', $data);
            }
        } else {
            $data = array();
            $data['encrypted_id'] = $encrypted_id;
            $data['item'] = $item;
            $data['main_content'] = $this->load->view('customer/add_edit', $data, TRUE);
            $this->load->view('userHome', $data);
        }
    }

    /**
     * customer detail page (info + history placeholders)
     * @access public
     * @return void
     * @param string
     */
    public function details($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $item = $this->Customer_model->getCustomerById($id, $company_id);
        if (!$item) {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Customer/index');
        }

        $data = array();
        $data['item'] = $item;
        $data['main_content'] = $this->load->view('customer/details', $data, TRUE);
        $this->load->view('userHome', $data);
    }

    /**
     * delete customer (soft delete)
     * @access public
     * @return void
     * @param string
     */
    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $this->Customer_model->deleteCustomer($id, $company_id);
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Customer/index');
    }

    /**
     * export customers to Excel (respects active filters)
     * @access public
     * @return void
     */
    public function export() {
        $company_id = $this->session->userdata('company_id');

        $filters = array();
        $filters['search'] = htmlspecialcharscustom($this->input->get('search'));
        $filters['status'] = htmlspecialcharscustom($this->input->get('status'));

        $customers = $this->Customer_model->getCustomersByCompanyId($company_id, $filters);

        $fileName = 'Customers-' . $company_id . '-' . date('Y-m-d') . '.xlsx';

        // load excel library
        $this->load->library('excel');
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        // set Header
        $objPHPExcel->getActiveSheet()->SetCellValue('A1', lang('customer_code'));
        $objPHPExcel->getActiveSheet()->SetCellValue('B1', lang('company_name'));
        $objPHPExcel->getActiveSheet()->SetCellValue('C1', lang('contact_person'));
        $objPHPExcel->getActiveSheet()->SetCellValue('D1', lang('phone'));
        $objPHPExcel->getActiveSheet()->SetCellValue('E1', lang('whatsapp'));
        $objPHPExcel->getActiveSheet()->SetCellValue('F1', lang('email'));
        $objPHPExcel->getActiveSheet()->SetCellValue('G1', lang('city'));
        $objPHPExcel->getActiveSheet()->SetCellValue('H1', lang('province'));
        $objPHPExcel->getActiveSheet()->SetCellValue('I1', lang('postal_code'));
        $objPHPExcel->getActiveSheet()->SetCellValue('J1', lang('npwp'));
        $objPHPExcel->getActiveSheet()->SetCellValue('K1', lang('status'));
        // set Row
        $rowCount = 2;
        foreach ($customers as $value) {
            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $value->customer_code);
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $value->company_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $value->contact_person);
            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $value->phone);
            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $value->whatsapp);
            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $value->email);
            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $value->city);
            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $value->province);
            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $value->postal_code);
            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $value->npwp);
            $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $value->status);
            $rowCount++;
        }
        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
        $objWriter->save("asset/excel/" . $fileName);
        // download file
        header("Content-Type: application/vnd.ms-excel");
        redirect(base_url() . "asset/excel/" . $fileName);
    }
}
