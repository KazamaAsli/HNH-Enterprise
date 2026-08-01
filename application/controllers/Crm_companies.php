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
  # This is Crm_companies Controller (Phase 3 - CRM Foundation)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Crm_companies extends Cl_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Authentication_model');
        $this->load->model('Common_model');
        $this->load->model('Crm_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        //start check access function
        $segment_2 = $this->uri->segment(2);
        $segment_3 = $this->uri->segment(3);
        $controller = "387";
        $function = "";

        if ($segment_2 == "index" || $segment_2 == "") {
            $function = "view";
        } elseif ($segment_2 == "addEdit") {
            $function = ($segment_3) ? "update" : "add";
        } elseif ($segment_2 == "delete") {
            $function = "delete";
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
     * list page
     * @access public
     * @return void
     */
    public function index() {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['companies'] = $this->Crm_model->getCrmCompaniesByCompanyId($company_id);
        $data['main_content'] = $this->load->view('crm_companies/list', $data, TRUE);
        $this->load->view('userHome', $data);
    }

    /**
     * add / edit company
     * @access public
     * @return void
     * @param string
     */
    public function addEdit($encrypted_id = "") {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        // company-scoped ownership check
        $item = ($id != "") ? $this->Crm_model->getCrmCompanyById($id, $company_id) : '';
        if ($id != "" && !$item) {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Crm_companies/index');
        }

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('name', lang('name'), 'required|max_length[200]');
            $this->form_validation->set_rules('business_type', lang('business_type'), 'max_length[120]');
            $this->form_validation->set_rules('owner', lang('owner'), 'max_length[120]');
            $this->form_validation->set_rules('phone', lang('phone'), 'max_length[50]');
            $this->form_validation->set_rules('whatsapp', lang('whatsapp'), 'max_length[50]');
            $this->form_validation->set_rules('email', lang('email'), 'valid_email|max_length[120]');
            $this->form_validation->set_rules('website', lang('website'), 'max_length[200]');

            if ($this->form_validation->run() == TRUE) {
                $data = array();
                $data['name'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('name')));
                $data['business_type'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('business_type')));
                // Owner is free-text business data (Phase 3.1 UAT) - no longer bound to system users
                $data['owner'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('owner')));
                $data['owner_id'] = NULL;
                $data['phone'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('phone')));
                $data['whatsapp'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('whatsapp')));
                $data['email'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('email')));
                $data['website'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('website')));
                $data['address'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('address')));
                $data['notes'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('notes')));

                if ($id == "") {
                    $data['company_id'] = $company_id;
                    $data['created_by'] = $this->session->userdata('user_id');
                    $data['created_date'] = date('Y-m-d H:i:s');
                    $data['updated_date'] = date('Y-m-d H:i:s');
                    $data['del_status'] = 'Live';
                    $this->Crm_model->insertCrmCompany($data);
                    $this->session->set_flashdata('exception', lang('insertion_success'));
                } else {
                    $data['updated_date'] = date('Y-m-d H:i:s');
                    $this->Crm_model->updateCrmCompany($data, $id, $company_id);
                    $this->session->set_flashdata('exception', lang('update_success'));
                }
                redirect('Crm_companies/index');
            } else {
                $data = array();
                $data['encrypted_id'] = $encrypted_id;
                $data['item'] = $item;
                $data['owner_suggestions'] = $this->Crm_model->getOwnerSuggestions($company_id);
                $data['main_content'] = $this->load->view('crm_companies/add_edit', $data, TRUE);
                $this->load->view('userHome', $data);
            }
        } else {
            $data = array();
            $data['encrypted_id'] = $encrypted_id;
            $data['item'] = $item;
            $data['owner_suggestions'] = $this->Crm_model->getOwnerSuggestions($company_id);
            $data['main_content'] = $this->load->view('crm_companies/add_edit', $data, TRUE);
            $this->load->view('userHome', $data);
        }
    }

    /**
     * delete company (soft delete)
     * @access public
     * @return void
     * @param string
     */
    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $this->Crm_model->deleteCrmCompany($id, $company_id);
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Crm_companies/index');
    }
}
