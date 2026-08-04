<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Cl_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Dashboard_model');
        $this->load->model('Company_model');
        $this->load->model('Products_services_model');
        $this->Common_model->setDefaultTimezone();

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }
        if (!$this->session->has_userdata('outlet_id')) {
            $this->session->set_flashdata('exception_2', lang('please_click_green_button'));
            $this->session->set_userdata('clicked_controller', $this->uri->segment(1));
            $this->session->set_userdata('clicked_method', $this->uri->segment(2));
            redirect('Outlet/outlets');
        }

        $this->session->set_userdata(array('active_menu_tmp' => ''));
    }

    public function dashboard() {
        if ($this->uri->segment(2) !== 'dashboard' || !checkAccess('1', 'view')) {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Authentication/userProfile');
            return;
        }

        $company_id = $this->session->userdata('company_id');
        $company_info = getCompanyInfo();
        $data = array(
            'company_info' => $company_info,
            'company_profile' => $this->Company_model->getCompanyProfileRow($company_id),
            'product_count' => $this->Products_services_model->countByType($company_id, 'PRODUCT'),
            'service_count' => $this->Products_services_model->countByType($company_id, 'SERVICE'),
        );

        $total_users = $this->Dashboard_model->countData('tbl_users');
        $total_roles = $this->Dashboard_model->countData('tbl_roles');
        $data['total_users'] = $total_users && isset($total_users->data_count) ? $total_users->data_count : 0;
        $data['total_roles'] = $total_roles && isset($total_roles->data_count) ? $total_roles->data_count : 0;

        $app_version = $this->session->userdata('system_version_number');
        if (!$app_version) {
            $version_file = FCPATH . 'version';
            $app_version = is_file($version_file) ? trim(file_get_contents($version_file)) : '1.0.0';
        }
        $data['system_status'] = array(
            'app_version' => $app_version,
            'php_version' => PHP_VERSION,
            'ci_version' => CI_VERSION,
            'db_driver' => $this->db->platform(),
            'timezone' => date_default_timezone_get(),
            'server_time' => date('Y-m-d H:i:s'),
            'app_mode' => defined('APPLICATION_MODE') ? APPLICATION_MODE : 'live',
        );

        $data['main_content'] = $this->load->view('dashboard/enterprise_dashboard', $data, true);
        $this->load->view('userHome', $data);
    }
}
