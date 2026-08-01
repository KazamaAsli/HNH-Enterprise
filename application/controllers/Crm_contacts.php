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
  # This is Crm_contacts Controller (Phase 3 - CRM Foundation)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Crm_contacts extends Cl_Controller {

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
        $controller = "392";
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
        $data['contacts'] = $this->Crm_model->getContactsByCompanyId($company_id);
        $data['main_content'] = $this->load->view('crm_contacts/list', $data, TRUE);
        $this->load->view('userHome', $data);
    }

    /**
     * add / edit contact
     * @access public
     * @return void
     * @param string
     */
    public function addEdit($encrypted_id = "") {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        // company-scoped ownership check
        $item = ($id != "") ? $this->Crm_model->getContactById($id, $company_id) : '';
        if ($id != "" && !$item) {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Crm_contacts/index');
        }

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('name', lang('name'), 'required|max_length[120]');
            $this->form_validation->set_rules('position', lang('position'), 'max_length[120]');
            $this->form_validation->set_rules('phone', lang('phone'), 'max_length[50]');
            $this->form_validation->set_rules('whatsapp', lang('whatsapp'), 'max_length[50]');
            $this->form_validation->set_rules('email', lang('email'), 'valid_email|max_length[120]');

            if ($this->form_validation->run() == TRUE) {
                $data = array();
                $data['crm_company_id'] = $this->input->post('crm_company_id') ? htmlspecialcharscustom($this->input->post($this->security->xss_clean('crm_company_id'))) : NULL;
                $data['lead_id'] = $this->input->post('lead_id') ? htmlspecialcharscustom($this->input->post($this->security->xss_clean('lead_id'))) : NULL;
                $data['name'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('name')));
                $data['position'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('position')));
                $data['phone'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('phone')));
                $data['whatsapp'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('whatsapp')));
                $data['email'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('email')));
                $data['is_primary'] = ($this->input->post('is_primary') == 'Yes') ? 'Yes' : 'No';

                if ($id == "") {
                    $data['company_id'] = $company_id;
                    $data['created_by'] = $this->session->userdata('user_id');
                    $data['created_date'] = date('Y-m-d H:i:s');
                    $data['updated_date'] = date('Y-m-d H:i:s');
                    $data['del_status'] = 'Live';
                    $this->Crm_model->insertContact($data);
                    $this->session->set_flashdata('exception', lang('insertion_success'));
                } else {
                    $data['updated_date'] = date('Y-m-d H:i:s');
                    $this->Crm_model->updateContact($data, $id, $company_id);
                    $this->session->set_flashdata('exception', lang('update_success'));
                }
                redirect('Crm_contacts/index');
            } else {
                $data = array();
                $data['encrypted_id'] = $encrypted_id;
                $data['item'] = $item;
                $data['companies'] = $this->Crm_model->getCrmCompaniesByCompanyId($company_id);
                $data['leads'] = $this->Crm_model->getLeadsByCompanyId($company_id);
                $data['main_content'] = $this->load->view('crm_contacts/add_edit', $data, TRUE);
                $this->load->view('userHome', $data);
            }
        } else {
            $data = array();
            $data['encrypted_id'] = $encrypted_id;
            $data['item'] = $item;
            $data['companies'] = $this->Crm_model->getCrmCompaniesByCompanyId($company_id);
            $data['leads'] = $this->Crm_model->getLeadsByCompanyId($company_id);
            $data['main_content'] = $this->load->view('crm_contacts/add_edit', $data, TRUE);
            $this->load->view('userHome', $data);
        }
    }

    /**
     * delete contact (soft delete)
     * @access public
     * @return void
     * @param string
     */
    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $this->Crm_model->deleteContact($id, $company_id);
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Crm_contacts/index');
    }
}
