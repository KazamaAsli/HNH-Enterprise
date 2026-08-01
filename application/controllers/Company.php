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
  # This is Company Controller (HNH Enterprise Company Core)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Company extends Cl_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Authentication_model');
        $this->load->model('Common_model');
        $this->load->model('Company_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        //start check access function
        $segment_2 = $this->uri->segment(2);
        $controller = "372";
        $function = "";

        if ($segment_2 == "index" || $segment_2 == "") {
            // viewing the profile = "view", saving it = "update"
            $function = ($this->input->post('submit')) ? "update" : "view";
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
     * Company Profile page
     * @access public
     * @return void
     * @param no
     */
    public function index() {
        $company_id = $this->session->userdata('company_id');

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('company_name', lang('company_name'), 'required|max_length[200]');
            $this->form_validation->set_rules('email', lang('email'), 'valid_email|max_length[120]');
            $this->form_validation->set_rules('phone', lang('phone'), 'max_length[50]');
            $this->form_validation->set_rules('website', lang('website'), 'max_length[200]');
            $this->form_validation->set_rules('tax_number', lang('tax_number'), 'max_length[100]');
            $this->form_validation->set_rules('logo', lang('logo'), 'callback_validate_logo|max_length[500]');
            $this->form_validation->set_rules('favicon', lang('favicon'), 'callback_validate_favicon|max_length[500]');

            if ($this->form_validation->run() == TRUE) {
                $data = array();
                $data['company_name'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('company_name')));
                $data['email'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('email')));
                $data['phone'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('phone')));
                $data['website'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('website')));
                $data['address'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('address')));
                $data['description'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('description')));
                $data['tax_number'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('tax_number')));

                if ($_FILES['logo']['name'] != "") {
                    $data['logo'] = $this->session->userdata('company_logo');
                    $this->session->unset_userdata('company_logo');
                } else {
                    $data['logo'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('logo_p')));
                }
                if ($_FILES['favicon']['name'] != "") {
                    $data['favicon'] = $this->session->userdata('company_favicon');
                    $this->session->unset_userdata('company_favicon');
                } else {
                    $data['favicon'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('favicon_p')));
                }

                $this->Company_model->saveCompanyProfile($data, $company_id);
                $this->session->set_flashdata('exception', lang('update_success'));
                redirect('Company/index');
            } else {
                $data = array();
                $data['company_profile'] = $this->Company_model->getCompanyProfile($company_id);
                $data['main_content'] = $this->load->view('company/profile', $data, TRUE);
                $this->load->view('userHome', $data);
            }
        } else {
            $data = array();
            $data['company_profile'] = $this->Company_model->getCompanyProfile($company_id);
            $data['main_content'] = $this->load->view('company/profile', $data, TRUE);
            $this->load->view('userHome', $data);
        }
    }

    /**
     * validate logo
     * @access public
     * @return bool
     * @param no
     */
    public function validate_logo() {
        if ($_FILES['logo']['name'] != "") {
            $config['upload_path'] = './images';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = '1000';
            $config['encrypt_name'] = TRUE;
            $config['detect_mime'] = TRUE;
            $this->load->library('upload', $config);
            if ($this->upload->do_upload("logo")) {
                $upload_info = $this->upload->data();
                $file_name = $upload_info['file_name'];
                $this->session->set_userdata('company_logo', $file_name);
            } else {
                $this->form_validation->set_message('validate_logo', $this->upload->display_errors());
                return FALSE;
            }
        }
    }

    /**
     * validate favicon
     * @access public
     * @return bool
     * @param no
     */
    public function validate_favicon() {
        if ($_FILES['favicon']['name'] != "") {
            $config['upload_path'] = './images';
            $config['allowed_types'] = 'jpg|jpeg|png|ico';
            $config['max_size'] = '1000';
            $config['encrypt_name'] = TRUE;
            $config['detect_mime'] = TRUE;
            $this->load->library('upload', $config);
            if ($this->upload->do_upload("favicon")) {
                $upload_info = $this->upload->data();
                $file_name = $upload_info['file_name'];
                $this->session->set_userdata('company_favicon', $file_name);
            } else {
                $this->form_validation->set_message('validate_favicon', $this->upload->display_errors());
                return FALSE;
            }
        }
    }
}
