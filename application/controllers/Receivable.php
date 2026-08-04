<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.6: PAYMENT & RECEIVABLE
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Receivable extends Cl_Controller {

    private $access_receivable = '468';
    private $access_aging = '470';
    private $access_reminder = '472';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Sales_invoice_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        $method = $this->uri->segment(2);
        $permissions = array(
            '' => 'view', 'index' => 'view', 'aging' => 'view', 'reminder' => 'view', 'sendReminder' => 'update',
        );
        if (!isset($permissions[$method])) {
            $this->denyAccess();
            return;
        }
        $scope = array(
            '' => $this->access_receivable, 'index' => $this->access_receivable,
            'aging' => $this->access_aging, 'reminder' => $this->access_reminder, 'sendReminder' => $this->access_reminder,
        );
        if (!checkAccess($scope[$method], $permissions[$method])) {
            $this->denyAccess();
        }
    }

    /**
     * Receivable: automatic customer balance summary.
     * @access public
     * @return void
     */
    public function index() {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['receivables'] = $this->Sales_invoice_model->getCustomerReceivables($company_id);
        $data['main_content'] = $this->load->view('receivable/index', $data, true);
        $this->load->view('userHome', $data);
    }

    /**
     * Receivable aging report grouped into buckets by days overdue.
     * @access public
     * @return void
     */
    public function aging() {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['invoices'] = $this->Sales_invoice_model->getAgingReport($company_id);
        $data['main_content'] = $this->load->view('receivable/aging', $data, true);
        $this->load->view('userHome', $data);
    }

    /**
     * Overdue invoice list with per-invoice reminder action.
     * @access public
     * @return void
     */
    public function reminder() {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['invoices'] = $this->Sales_invoice_model->getOverdueInvoices($company_id);
        $data['main_content'] = $this->load->view('receivable/reminder', $data, true);
        $this->load->view('userHome', $data);
    }

    /**
     * Send a payment reminder email for one overdue invoice (POST only).
     * @access public
     * @param string
     * @return void
     */
    public function sendReminder($encrypted_invoice_id) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('invoice_action_post_only'));
            redirect('Receivable/reminder');
        }
        $id = $this->custom->encrypt_decrypt($encrypted_invoice_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $invoice = $this->Sales_invoice_model->getSalesInvoiceById($id, $company_id);
        if (!$invoice || (float)$invoice->balance_due <= 0 || empty($invoice->billing_email)) {
            $this->session->set_flashdata('exception_er', lang('customer_email_missing'));
            redirect('Receivable/reminder');
        }
        $company = getCompanyInfo();
        $subject = lang('reminder_subject');
        $body = lang('reminder_email_greeting') . ' ' . escape_output($invoice->billing_name) . ',<br><br>'
            . lang('reminder_email_intro') . ' ' . escape_output($invoice->invoice_no) . ' '
            . lang('reminder_email_due') . ' ' . escape_output(date('d M Y', strtotime($invoice->due_date)))
            . '.<br>' . lang('balance_due') . ': ' . escape_output(formatAmountForCompany($invoice->balance_due, $company))
            . '<br><br>' . lang('reminder_email_closing');
        $sent = sendEmailOnly($body, $invoice->billing_email, '', $company->business_name, $subject);
        if ($sent) {
            $this->session->set_flashdata('exception', lang('reminder_sent_success'));
        } else {
            $this->session->set_flashdata('exception_er', lang('reminder_send_failed'));
        }
        redirect('Receivable/reminder');
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }
}
