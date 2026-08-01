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
  # This is Products_services Controller (HNH Enterprise Company Core)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Products_services extends Cl_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Authentication_model');
        $this->load->model('Common_model');
        $this->load->model('Products_services_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        //start check access function
        $segment_2 = $this->uri->segment(2);
        $segment_3 = $this->uri->segment(3);
        $controller = "375";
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
     * @param no
     */
    public function index() {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['products_services'] = $this->Products_services_model->getProductsServicesByCompanyId($company_id);
        $data['main_content'] = $this->load->view('products_services/list', $data, TRUE);
        $this->load->view('userHome', $data);
    }

    /**
     * add / edit
     * @access public
     * @return void
     * @param string
     */
    public function addEdit($encrypted_id = "") {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        // company-scoped ownership check: an id must belong to this company
        // (covers GET display, POST update, and POST validation-failure paths)
        $item = ($id != "") ? $this->Products_services_model->getDataById($id, $company_id) : '';
        if ($id != "" && !$item) {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Products_services/index');
        }

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('name', lang('name'), 'required|max_length[200]');
            $this->form_validation->set_rules('type', lang('type'), 'required|in_list[PRODUCT,SERVICE]');
            $this->form_validation->set_rules('status', lang('status'), 'required|in_list[Active,Inactive]');

            if ($this->form_validation->run() == TRUE) {
                $data = array();
                $data['name'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('name')));
                $data['type'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('type')));
                $data['status'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('status')));
                $data['description'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('description')));

                if ($id == "") {
                    $data['company_id'] = $company_id;
                    $data['del_status'] = 'Live';
                    $this->Common_model->insertInformation($data, "tbl_products_services");
                    $this->session->set_flashdata('exception', lang('insertion_success'));
                } else {
                    // $item already verified to belong to this company above
                    $this->Common_model->updateInformation($data, $id, "tbl_products_services");
                    $this->session->set_flashdata('exception', lang('update_success'));
                }
                redirect('Products_services/index');
            } else {
                $data = array();
                $data['encrypted_id'] = $encrypted_id;
                $data['item'] = $item;
                $data['main_content'] = $this->load->view('products_services/add_edit', $data, TRUE);
                $this->load->view('userHome', $data);
            }
        } else {
            $data = array();
            $data['encrypted_id'] = $encrypted_id;
            $data['item'] = $item;
            $data['main_content'] = $this->load->view('products_services/add_edit', $data, TRUE);
            $this->load->view('userHome', $data);
        }
    }

    /**
     * delete
     * @access public
     * @return void
     * @param string
     */
    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $this->Products_services_model->delete($id, $company_id);
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Products_services/index');
    }
}
