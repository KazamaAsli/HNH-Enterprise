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
  # This is Crm_follow_ups Controller (Phase 3 - CRM Foundation)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Crm_follow_ups extends Cl_Controller {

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
        $controller = "402";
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
        $data['follow_ups'] = $this->Crm_model->getFollowUpsByCompanyId($company_id);
        $data['main_content'] = $this->load->view('crm_follow_ups/list', $data, TRUE);
        $this->load->view('userHome', $data);
    }

    /**
     * add / edit follow up
     * @access public
     * @return void
     * @param string
     */
    public function addEdit($encrypted_id = "") {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        // company-scoped ownership check
        $item = ($id != "") ? $this->Crm_model->getFollowUpById($id, $company_id) : '';
        if ($id != "" && !$item) {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Crm_follow_ups/index');
        }

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('lead_id', lang('lead'), 'required');
            $this->form_validation->set_rules('follow_up_date', lang('follow_up_date'), 'required');
            $this->form_validation->set_rules('pic_name', lang('pic'), 'max_length[120]');
            $this->form_validation->set_rules('status', lang('status'), 'required|in_list[Pending,Done,Cancelled]');

            if ($this->form_validation->run() == TRUE) {
                $data = array();
                $data['lead_id'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('lead_id')));
                $data['follow_up_date'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('follow_up_date')));
                $data['follow_up_time'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('follow_up_time')));
                // PIC is free-text business data (Phase 3.1 UAT) - same mechanism as Activity
                $data['pic_name'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('pic_name')));
                $data['pic_id'] = NULL;
                $data['notes'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('notes')));
                $data['reminder'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('reminder')));
                $data['status'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('status')));

                if ($id == "") {
                    $data['company_id'] = $company_id;
                    $data['created_by'] = $this->session->userdata('user_id');
                    $data['created_date'] = date('Y-m-d H:i:s');
                    $data['updated_date'] = date('Y-m-d H:i:s');
                    $data['del_status'] = 'Live';
                    $this->Crm_model->insertFollowUp($data, $company_id);
                    $this->session->set_flashdata('exception', lang('insertion_success'));
                } else {
                    $data['updated_date'] = date('Y-m-d H:i:s');
                    $this->Crm_model->updateFollowUp($data, $id, $company_id);
                    $this->session->set_flashdata('exception', lang('update_success'));
                }
                redirect('Crm_follow_ups/index');
            } else {
                $data = array();
                $data['encrypted_id'] = $encrypted_id;
                $data['item'] = $item;
                $data['leads'] = $this->Crm_model->getLeadsByCompanyId($company_id);
                $data['pic_suggestions'] = $this->Crm_model->getPicSuggestions($company_id);
                $data['main_content'] = $this->load->view('crm_follow_ups/add_edit', $data, TRUE);
                $this->load->view('userHome', $data);
            }
        } else {
            $data = array();
            $data['encrypted_id'] = $encrypted_id;
            $data['item'] = $item;
            $data['leads'] = $this->Crm_model->getLeadsByCompanyId($company_id);
            $data['pic_suggestions'] = $this->Crm_model->getPicSuggestions($company_id);
            $data['main_content'] = $this->load->view('crm_follow_ups/add_edit', $data, TRUE);
            $this->load->view('userHome', $data);
        }
    }

    /**
     * delete follow up (soft delete)
     * @access public
     * @return void
     * @param string
     */
    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $this->Crm_model->deleteFollowUp($id, $company_id);
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Crm_follow_ups/index');
    }
}
