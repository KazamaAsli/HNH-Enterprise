<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** ERP communication settings retained from the former public frontend controller. */
class Frontend extends Cl_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');
        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }
    }

    public function emailSetting($id = '') {
        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $enabled = htmlspecialcharscustom($this->input->post('enable_status'));
            if ($enabled == 1) {
                $this->form_validation->set_rules('host_name', lang('SMTPHost'), 'required');
                $this->form_validation->set_rules('port_address', lang('PortAddress'), 'required');
                $this->form_validation->set_rules('user_name', lang('Username'), 'required');
                $this->form_validation->set_rules('password', lang('Password'), 'required');
            }
            if ($this->form_validation->run() === true || $enabled != 1) {
                $settings = array(
                    'enable_status' => $enabled,
                    'host_name' => htmlspecialcharscustom($this->input->post('host_name')),
                    'email_send_to' => htmlspecialcharscustom($this->input->post('email_send_to')),
                    'port_address' => htmlspecialcharscustom($this->input->post('port_address')),
                    'user_name' => htmlspecialcharscustom($this->input->post('user_name')),
                    'password' => htmlspecialcharscustom($this->input->post('password')),
                );
                $this->Common_model->updateInformation(array('email_settings' => json_encode($settings)), $id, 'tbl_companies');
                $this->session->set_flashdata('exception', lang('update_success'));
                redirect('Frontend/emailSetting');
                return;
            }
        }
        $data = array();
        $data['main_content'] = $this->load->view('frontend_dynamic/email_setting', $data, true);
        $this->load->view('userHome', $data);
    }

    public function whatsappSetting($id = '') {
        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('whatsapp_service_provider', 'WhatsApp Service Provider', 'required');
            if ($this->form_validation->run() === true) {
                $provider = htmlspecialcharscustom($this->input->post('whatsapp_service_provider'));
                $data = array('whatsapp_service_provider' => $provider);
                if ($provider === '1') {
                    $data['whatsapp_settings'] = json_encode(array(
                        'account_sid' => htmlspecialcharscustom($this->input->post('account_sid')),
                        'auth_token' => htmlspecialcharscustom($this->input->post('auth_token')),
                        'whatsapp_number' => htmlspecialcharscustom($this->input->post('whatsapp_number')),
                        'enable_status' => htmlspecialcharscustom($this->input->post('enable_status')),
                    ));
                } elseif ($provider === '2') {
                    $data['whatsapp_app_key'] = htmlspecialcharscustom($this->input->post('whatsapp_app_key'));
                    $data['whatsapp_authkey'] = htmlspecialcharscustom($this->input->post('whatsapp_authkey'));
                }
                $this->Common_model->updateInformation($data, $id, 'tbl_companies');
                $this->session->set_flashdata('exception', lang('update_success'));
                redirect('Frontend/whatsappSetting');
                return;
            }
        }
        $data = array('company' => getCompanyInfo());
        $data['main_content'] = $this->load->view('authentication/whatsappSetting', $data, true);
        $this->load->view('userHome', $data);
    }
}
