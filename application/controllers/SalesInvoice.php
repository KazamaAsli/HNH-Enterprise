<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.5: SALES INVOICE
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class SalesInvoice extends Cl_Controller {

    private $access_controller = '461';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Sales_invoice_model');
        $this->load->model('Sales_order_model');
        $this->load->model('Customer_model');
        $this->load->model('Accounting_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        $method = $this->uri->segment(2);
        $permissions = array(
            '' => 'view', 'index' => 'view', 'details' => 'view', 'printInvoice' => 'view',
            'add' => 'add', 'issue' => 'update', 'cancel' => 'cancel',
            'addPayment' => 'update', 'voidPayment' => 'update', 'refund' => 'update', 'printReceipt' => 'view',
        );
        if (!isset($permissions[$method])) {
            $this->denyAccess();
            return;
        }
        if (!checkAccess($this->access_controller, $permissions[$method])) {
            $this->denyAccess();
        }
    }

    public function index() {
        $company_id = $this->session->userdata('company_id');
        $filters = $this->readFilters();
        $data = array();
        $data['invoices'] = $this->Sales_invoice_model->getInvoicesByCompanyId($company_id, $filters);
        $data['customers'] = $this->Customer_model->getCustomersByCompanyId($company_id);
        $data['filters'] = $filters;
        $data['main_content'] = $this->load->view('sales_invoice/list', $data, true);
        $this->load->view('userHome', $data);
    }

    /**
     * Select an eligible Sales Order and create its single invoice snapshot.
     */
    public function add($encrypted_sales_order_id = '') {
        $company_id = $this->session->userdata('company_id');
        $source_token = $encrypted_sales_order_id !== ''
            ? $encrypted_sales_order_id
            : htmlspecialcharscustom($this->input->get('source'));
        $sales_order_id = $source_token !== ''
            ? $this->custom->encrypt_decrypt($source_token, 'decrypt')
            : '';

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $sales_order_id = htmlspecialcharscustom($this->input->post('sales_order_id'));
            $this->form_validation->set_rules('sales_order_id', lang('sales_order'), 'required|integer|greater_than[0]');
            $this->form_validation->set_rules('invoice_date', lang('invoice_date'), 'required|max_length[20]');
            $this->form_validation->set_rules('due_date', lang('due_date'), 'max_length[20]');
            $this->form_validation->set_rules('shipping_cost', lang('shipping_cost'), 'required|numeric|greater_than_equal_to[0]');
            $this->form_validation->set_rules('notes', lang('notes'), 'max_length[2000]');

            $date_error = $this->validateDates();
            if ($this->form_validation->run() === true && $date_error === '') {
                $result = $this->Sales_invoice_model->createFromSalesOrder(
                    $sales_order_id,
                    $company_id,
                    $this->session->userdata('user_id'),
                    array(
                        'invoice_date' => htmlspecialcharscustom($this->input->post('invoice_date')),
                        'due_date' => htmlspecialcharscustom($this->input->post('due_date')),
                        'shipping_cost' => htmlspecialcharscustom($this->input->post('shipping_cost')),
                        'notes' => htmlspecialcharscustom($this->input->post('notes')),
                    )
                );
                if ($result['success']) {
                    $message = !empty($result['created']) ? lang('invoice_creation_success') : lang('invoice_already_exists');
                    $this->session->set_flashdata('exception', $message);
                    redirect('SalesInvoice/details/' . $this->custom->encrypt_decrypt($result['id'], 'encrypt'));
                }
                $date_error = $this->creationErrorMessage($result['error']);
            }
            $this->renderAdd($sales_order_id, $date_error);
            return;
        }

        if ($sales_order_id) {
            $existing = $this->Sales_invoice_model->getSalesInvoiceBySalesOrderId($sales_order_id, $company_id);
            if ($existing) {
                $this->session->set_flashdata('exception', lang('invoice_already_exists'));
                redirect('SalesInvoice/details/' . $this->custom->encrypt_decrypt($existing->id, 'encrypt'));
            }
        }
        $this->renderAdd($sales_order_id);
    }

    public function details($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $invoice = $this->Sales_invoice_model->getSalesInvoiceById($id, $this->session->userdata('company_id'));
        if (!$invoice) {
            $this->denyToList();
        }
        $data = $this->invoiceViewData($invoice);
        $data['main_content'] = $this->load->view('sales_invoice/details', $data, true);
        $this->load->view('userHome', $data);
    }

    public function printInvoice($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $invoice = $this->Sales_invoice_model->getSalesInvoiceById($id, $this->session->userdata('company_id'));
        if (!$invoice) {
            $this->denyToList();
        }
        $this->load->view('sales_invoice/print', $this->invoiceViewData($invoice));
    }

    public function issue($encrypted_id) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('invoice_action_post_only'));
            redirect('SalesInvoice/index');
        }
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $result = $this->Sales_invoice_model->issueInvoice(
            $id,
            $company_id,
            $this->session->userdata('user_id')
        );
        if ($result['success'] && $this->Accounting_model->isAccountingReady($company_id)) {
            $this->Accounting_model->syncInvoiceJournalById($id, $company_id, $this->session->userdata('user_id'));
        }
        $this->setActionFlash($result, lang('invoice_issued_success'));
        redirect('SalesInvoice/details/' . $encrypted_id);
    }

    public function cancel($encrypted_id) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('invoice_action_post_only'));
            redirect('SalesInvoice/index');
        }
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $result = $this->Sales_invoice_model->cancelInvoice(
            $id,
            $company_id,
            $this->session->userdata('user_id')
        );
        if ($result['success'] && $this->Accounting_model->isAccountingReady($company_id)) {
            $this->Accounting_model->removeJournalBySource($company_id, 'sales_invoice', $id);
        }
        $this->setActionFlash($result, lang('invoice_cancelled_success'));
        redirect('SalesInvoice/details/' . $encrypted_id);
    }

    private function renderAdd($sales_order_id = '', $additional_error = '') {
        $company_id = $this->session->userdata('company_id');
        $source = $sales_order_id ? $this->Sales_invoice_model->getSalesOrderForInvoice($sales_order_id, $company_id) : null;
        if ($source && !in_array($source->status, array('Confirmed', 'In Progress', 'Completed'), true)) {
            $source = null;
            $additional_error = lang('sales_order_not_eligible_for_invoice');
        }
        $data = array();
        $data['eligible_sales_orders'] = $this->Sales_invoice_model->getEligibleSalesOrders($company_id);
        $data['source'] = $source;
        $data['source_items'] = $source ? $this->Sales_order_model->getSalesOrderItems($source->id) : array();
        $data['additional_error'] = $additional_error;
        $data['main_content'] = $this->load->view('sales_invoice/add', $data, true);
        $this->load->view('userHome', $data);
    }

    private function invoiceViewData($invoice) {
        return array(
            'item' => $invoice,
            'items' => $this->Sales_invoice_model->getInvoiceItems($invoice->id),
            'timeline' => $this->Sales_invoice_model->getStatusHistory($invoice->id),
            'payments' => $this->Sales_invoice_model->getPaymentAllocations($invoice->id),
            'eligible_income' => $this->Sales_invoice_model->getEligibleIncomeTransactions($this->session->userdata('company_id')),
        );
    }

    /**
     * Phase 4.6 - Record one payment allocation against the invoice.
     * POST only; the linked Finance income transaction is optional but must be
     * a live income transaction of the same company when provided.
     */
    public function addPayment($encrypted_id) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('invoice_action_post_only'));
            redirect('SalesInvoice/index');
        }
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $user_id = $this->session->userdata('user_id');

        $this->form_validation->set_rules('payment_reference', lang('payment_reference'), 'required|max_length[60]');
        $this->form_validation->set_rules('payment_date', lang('payment_date'), 'required|max_length[20]');
        $this->form_validation->set_rules('amount', lang('payment_amount'), 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('payment_method', lang('payment_method'), 'max_length[50]');
        $this->form_validation->set_rules('finance_transaction_id', lang('finance_reference'), 'integer');
        $this->form_validation->set_rules('notes', lang('notes'), 'max_length[255]');

        $payment_date = htmlspecialcharscustom($this->input->post('payment_date'));
        $date_error = ($payment_date !== '' && !isValidIsoDate($payment_date)) ? lang('invalid_payment_date') : '';
        if ($this->form_validation->run() === true && $date_error === '') {
            $payment_reference = htmlspecialcharscustom($this->input->post('payment_reference'));
            if ($this->Sales_invoice_model->paymentReferenceExists($company_id, $payment_reference)) {
                $this->session->set_flashdata('exception_er', lang('payment_reference_exists'));
            } else {
                $result = $this->Sales_invoice_model->registerPayment(
                    $id,
                    $company_id,
                    array(
                        'payment_reference' => $payment_reference,
                        'payment_date' => $payment_date,
                        'amount' => htmlspecialcharscustom($this->input->post('amount')),
                        'payment_method' => htmlspecialcharscustom($this->input->post('payment_method')),
                        'finance_transaction_id' => htmlspecialcharscustom($this->input->post('finance_transaction_id')),
                        'notes' => htmlspecialcharscustom($this->input->post('notes')),
                    ),
                    $user_id
                );
                if ($result['success']) {
                    if ($this->Accounting_model->isAccountingReady($company_id)) {
                        $this->Accounting_model->syncPaymentJournalById($result['payment_allocation_id'], $company_id, $user_id);
                    }
                    $this->session->set_flashdata('exception', lang('payment_success'));
                } else {
                    $this->session->set_flashdata('exception_er', $this->paymentErrorMessage($result['error']));
                }
            }
        } else {
            $this->session->set_flashdata('exception_er', $date_error !== '' ? $date_error : strip_tags(validation_errors()));
        }
        redirect('SalesInvoice/details/' . $encrypted_id);
    }

    public function voidPayment($encrypted_payment_id) {
        $this->paymentVoidAction($encrypted_payment_id, false);
    }

    public function refund($encrypted_payment_id) {
        $this->paymentVoidAction($encrypted_payment_id, true);
    }

    private function paymentVoidAction($encrypted_payment_id, $is_refund) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('invoice_action_post_only'));
            redirect('SalesInvoice/index');
        }
        $payment_id = $this->custom->encrypt_decrypt($encrypted_payment_id, 'decrypt');
        $encrypted_invoice_id = htmlspecialcharscustom($this->input->post('invoice_id'));
        $result = $this->Sales_invoice_model->voidPayment(
            $payment_id,
            $this->session->userdata('company_id'),
            $this->session->userdata('user_id'),
            htmlspecialcharscustom($this->input->post('notes')),
            $is_refund
        );
        if ($result['success'] && $this->Accounting_model->isAccountingReady($this->session->userdata('company_id'))) {
            $this->Accounting_model->removeJournalBySource($this->session->userdata('company_id'), 'payment', $payment_id);
        }
        if ($result['success']) {
            $this->session->set_flashdata('exception', $is_refund ? lang('payment_refunded_success') : lang('payment_voided_success'));
        } else {
            $this->session->set_flashdata('exception_er', $this->paymentErrorMessage($result['error']));
        }
        if ($encrypted_invoice_id) {
            redirect('SalesInvoice/details/' . $encrypted_invoice_id);
        }
        redirect('SalesInvoice/index');
    }

    /**
     * Printable payment receipt (kwitansi) for one posted allocation.
     */
    public function printReceipt($encrypted_payment_id) {
        $payment_id = $this->custom->encrypt_decrypt($encrypted_payment_id, 'decrypt');
        $payment = $this->Sales_invoice_model->getPaymentAllocationById($payment_id, $this->session->userdata('company_id'));
        if (!$payment) {
            $this->denyToList();
        }
        $data = array();
        $data['payment'] = $payment;
        $data['company'] = getCompanyInfo();
        $this->load->view('sales_invoice/receipt', $data);
    }

    private function validateDates() {
        $invoice_date = htmlspecialcharscustom($this->input->post('invoice_date'));
        $due_date = htmlspecialcharscustom($this->input->post('due_date'));
        if ($invoice_date !== '' && !isValidIsoDate($invoice_date)) {
            return lang('invalid_invoice_date');
        }
        if ($due_date !== '' && !isValidIsoDate($due_date)) {
            return lang('invalid_due_date');
        }
        if ($invoice_date && $due_date && strtotime($due_date) < strtotime($invoice_date)) {
            return lang('due_date_must_follow_invoice_date');
        }
        return '';
    }

    private function readFilters() {
        return array(
            'search' => htmlspecialcharscustom($this->input->get('search')),
            'status' => htmlspecialcharscustom($this->input->get('status')),
            'customer_id' => htmlspecialcharscustom($this->input->get('customer_id')),
            'date_from' => htmlspecialcharscustom($this->input->get('date_from')),
            'date_to' => htmlspecialcharscustom($this->input->get('date_to')),
        );
    }

    private function creationErrorMessage($error) {
        $messages = array(
            'sales_order_not_found' => lang('sales_order_not_found'),
            'sales_order_not_eligible' => lang('sales_order_not_eligible_for_invoice'),
            'sales_order_has_no_items' => lang('sales_order_has_no_items'),
            'invalid_sales_order_totals' => lang('invalid_sales_order_totals'),
            'number_generation_failed' => lang('invoice_number_failed'),
            'insert_failed' => lang('invoice_creation_failed'),
            'transaction_failed' => lang('invoice_creation_failed'),
        );
        return isset($messages[$error]) ? $messages[$error] : lang('invoice_creation_failed');
    }

    private function actionErrorMessage($error) {
        $messages = array(
            'invoice_not_found' => lang('invoice_not_found'),
            'invalid_status_transition' => lang('invalid_invoice_status_transition'),
            'invoice_cannot_be_cancelled' => lang('invoice_cannot_be_cancelled'),
            'transaction_failed' => lang('invoice_update_failed'),
        );
        return isset($messages[$error]) ? $messages[$error] : lang('invoice_update_failed');
    }

    private function setActionFlash($result, $success_message) {
        if ($result['success']) {
            $this->session->set_flashdata('exception', $success_message);
        } else {
            $this->session->set_flashdata('exception_er', $this->actionErrorMessage($result['error']));
        }
    }

    private function paymentErrorMessage($error) {
        $messages = array(
            'invoice_not_found' => lang('invoice_not_found'),
            'invoice_not_payable' => lang('invoice_not_payable'),
            'invalid_payment_amount' => lang('invalid_payment_amount'),
            'finance_transaction_not_found' => lang('finance_transaction_not_found'),
            'payment_not_found' => lang('payment_not_found'),
            'payment_not_voidable' => lang('payment_not_voidable'),
            'transaction_failed' => lang('payment_failed'),
        );
        return isset($messages[$error]) ? $messages[$error] : lang('payment_failed');
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }

    private function denyToList() {
        $this->session->set_flashdata('exception_er', lang('invoice_not_found'));
        redirect('SalesInvoice/index');
        exit;
    }
}
