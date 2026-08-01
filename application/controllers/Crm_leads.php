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
  # This is Crm_leads Controller (Phase 3 - CRM Foundation)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Crm_leads extends Cl_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Authentication_model');
        $this->load->model('Common_model');
        $this->load->model('Crm_model');
        $this->load->model('Products_services_model');
        $this->load->model('User_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        //start check access function
        $segment_2 = $this->uri->segment(2);
        $segment_3 = $this->uri->segment(3);
        $controller = "382";
        $function = "";

        if ($segment_2 == "index" || $segment_2 == "") {
            $function = "view";
        } elseif ($segment_2 == "addEdit") {
            $function = ($segment_3) ? "update" : "add";
        } elseif ($segment_2 == "delete") {
            $function = "delete";
        } elseif ($segment_2 == "changeStatus") {
            $function = "update";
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
     * list page with search/filter
     * @access public
     * @return void
     */
    public function index() {
        $company_id = $this->session->userdata('company_id');

        $filters = array();
        $filters['search'] = htmlspecialcharscustom($this->input->get('search'));
        $filters['status'] = htmlspecialcharscustom($this->input->get('status'));
        $filters['sales_pic_id'] = htmlspecialcharscustom($this->input->get('sales_pic_id'));
        $filters['interest_product_id'] = htmlspecialcharscustom($this->input->get('interest_product_id'));
        $filters['period'] = htmlspecialcharscustom($this->input->get('period'));

        $data = array();
        $data['leads'] = $this->Crm_model->getLeadsByCompanyId($company_id, $filters);
        $data['users'] = $this->User_model->getUsersByCompanyId($company_id);
        $data['products_services'] = $this->Products_services_model->getProductsServicesByCompanyId($company_id);
        $data['filters'] = $filters;
        $data['main_content'] = $this->load->view('crm_leads/list', $data, TRUE);
        $this->load->view('userHome', $data);
    }

    /**
     * add / edit lead
     * @access public
     * @return void
     * @param string
     */
    public function addEdit($encrypted_id = "") {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        // company-scoped ownership check
        $item = ($id != "") ? $this->Crm_model->getLeadById($id, $company_id) : '';
        if ($id != "" && !$item) {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Crm_leads/index');
        }

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('company_name', lang('company_name'), 'required|max_length[200]');
            $this->form_validation->set_rules('owner', lang('owner'), 'max_length[120]');
            $this->form_validation->set_rules('pic', lang('pic'), 'max_length[120]');
            $this->form_validation->set_rules('lead_date', lang('lead_date'), 'max_length[20]');
            $this->form_validation->set_rules('phone', lang('phone'), 'max_length[50]');
            $this->form_validation->set_rules('whatsapp', lang('whatsapp'), 'max_length[50]');
            $this->form_validation->set_rules('email', lang('email'), 'valid_email|max_length[120]');
            $this->form_validation->set_rules('business_type', lang('business_type'), 'max_length[120]');
            $this->form_validation->set_rules('source', lang('source'), 'max_length[120]');
            $this->form_validation->set_rules('status', lang('status'), 'required|in_list[New,Contacted,Meeting,Survey,Demo,Negotiation,Quotation,Won,Lost]');
            $this->form_validation->set_rules('priority', lang('priority'), 'required|in_list[Low,Medium,High]');

            if ($this->form_validation->run() == TRUE) {
                $data = array();
                $data['company_name'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('company_name')));
                // Owner is free-text business data (Phase 3.1 UAT) - no longer bound to system users
                $data['owner'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('owner')));
                // Lead Date: user-selectable, default today (supports legacy customer migration)
                $lead_date = htmlspecialcharscustom($this->input->post($this->security->xss_clean('lead_date')));
                $data['lead_date'] = ($lead_date != '') ? $lead_date : date('Y-m-d');
                $data['pic'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('pic')));
                $data['phone'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('phone')));
                $data['whatsapp'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('whatsapp')));
                $data['email'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('email')));
                $data['address'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('address')));
                $data['business_type'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('business_type')));
                $data['source'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('source')));
                $data['interest_product_id'] = $this->input->post('interest_product_id') ? htmlspecialcharscustom($this->input->post($this->security->xss_clean('interest_product_id'))) : NULL;
                $data['interest_service_id'] = $this->input->post('interest_service_id') ? htmlspecialcharscustom($this->input->post($this->security->xss_clean('interest_service_id'))) : NULL;
                $data['sales_pic_id'] = $this->input->post('sales_pic_id') ? htmlspecialcharscustom($this->input->post($this->security->xss_clean('sales_pic_id'))) : NULL;
                $data['status'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('status')));
                $data['priority'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('priority')));
                $data['notes'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('notes')));

                if ($id == "") {
                    $data['lead_number'] = $this->Crm_model->getNextLeadNumber($company_id);
                    $data['company_id'] = $company_id;
                    $data['created_by'] = $this->session->userdata('user_id');
                    $data['created_date'] = date('Y-m-d H:i:s');
                    $data['updated_date'] = date('Y-m-d H:i:s');
                    $data['del_status'] = 'Live';
                    $new_id = $this->Crm_model->insertLead($data);
                    // auto timeline: lead created
                    $this->Crm_model->insertTimeline($new_id, 'Lead Created', lang('lead_created'), $data['company_name'], $company_id);
                    $this->session->set_flashdata('exception', lang('insertion_success'));
                } else {
                    // status change -> auto timeline
                    $old_status = $item->status;
                    $data['updated_date'] = date('Y-m-d H:i:s');
                    $this->Crm_model->updateLead($data, $id);
                    if ($old_status != $data['status']) {
                        $this->Crm_model->insertTimeline($id, 'Status Changed', lang('status_changed'), $old_status . ' → ' . $data['status'], $company_id);
                    }
                    $this->session->set_flashdata('exception', lang('update_success'));
                }
                redirect('Crm_leads/index');
            } else {
                $data = array();
                $data['encrypted_id'] = $encrypted_id;
                $data['item'] = $item;
                $data['users'] = $this->User_model->getUsersByCompanyId($company_id);
                $data['owner_suggestions'] = $this->Crm_model->getOwnerSuggestions($company_id);
                $data['pic_suggestions'] = $this->Crm_model->getPicSuggestions($company_id);
                $data['products_services'] = $this->Products_services_model->getProductsServicesByCompanyId($company_id);
                $data['main_content'] = $this->load->view('crm_leads/add_edit', $data, TRUE);
                $this->load->view('userHome', $data);
            }
        } else {
            $data = array();
            $data['encrypted_id'] = $encrypted_id;
            $data['item'] = $item;
            $data['users'] = $this->User_model->getUsersByCompanyId($company_id);
            $data['owner_suggestions'] = $this->Crm_model->getOwnerSuggestions($company_id);
            $data['pic_suggestions'] = $this->Crm_model->getPicSuggestions($company_id);
            $data['products_services'] = $this->Products_services_model->getProductsServicesByCompanyId($company_id);
            $data['main_content'] = $this->load->view('crm_leads/add_edit', $data, TRUE);
            $this->load->view('userHome', $data);
        }
    }

    /**
     * change lead status quickly (auto timeline)
     * @access public
     * @return void
     * @param string
     * @param string
     */
    public function changeStatus($encrypted_id, $status) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $allowed = array('New', 'Contacted', 'Meeting', 'Survey', 'Demo', 'Negotiation', 'Quotation', 'Won', 'Lost');
        if (in_array($status, $allowed)) {
            $this->Crm_model->changeLeadStatus($id, $status, $company_id);
            $this->session->set_flashdata('exception', lang('update_success'));
        }
        redirect('Crm_leads/index');
    }

    /**
     * delete lead (soft delete)
     * @access public
     * @return void
     * @param string
     */
    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $this->Crm_model->deleteLead($id, $company_id);
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Crm_leads/index');
    }
}
