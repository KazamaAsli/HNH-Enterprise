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
  # This is Crm_timeline Controller (Phase 3 - CRM Foundation)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Crm_timeline extends Cl_Controller {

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
        $controller = "407";
        $function = "";

        if ($segment_2 == "index" || $segment_2 == "") {
            $function = "view";
        } elseif ($segment_2 == "lead" && $segment_3) {
            // view timeline of a specific lead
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
     * timeline list (all leads, or filtered by lead)
     * @access public
     * @return void
     * @param string
     */
    public function index($encrypted_lead_id = "") {
        $company_id = $this->session->userdata('company_id');

        $lead_id = '';
        $selected_lead = '';
        if ($encrypted_lead_id != "") {
            $lead_id = $this->custom->encrypt_decrypt($encrypted_lead_id, 'decrypt');
            // company-scoped check
            $selected_lead = $this->Crm_model->getLeadById($lead_id, $company_id);
            if (!$selected_lead) {
                $lead_id = '';
            }
        }

        $data = array();
        $data['timeline'] = $this->Crm_model->getTimelineByCompanyId($company_id, $lead_id);
        $data['leads'] = $this->Crm_model->getLeadsByCompanyId($company_id);
        $data['selected_lead_id'] = $lead_id;
        $data['main_content'] = $this->load->view('crm_timeline/list', $data, TRUE);
        $this->load->view('userHome', $data);
    }
}
