<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.4: SALES ORDER MANAGEMENT
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class SalesOrder extends Cl_Controller {

    private $access_controller = '456';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Sales_order_model');
        $this->load->model('Customer_model');
        $this->load->model('User_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        $method = $this->uri->segment(2);
        $permissions = array(
            '' => 'view', 'index' => 'view', 'details' => 'view', 'export' => 'view',
            'convert' => 'add', 'addEdit' => 'update', 'delete' => 'delete',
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
        $data['sales_orders'] = $this->Sales_order_model->getSalesOrdersByCompanyId($company_id, $filters);
        $data['customers'] = $this->Customer_model->getCustomersByCompanyId($company_id);
        $data['filters'] = $filters;
        $data['main_content'] = $this->load->view('sales_order/list', $data, true);
        $this->load->view('userHome', $data);
    }

    /**
     * Convert one approved Quotation. Repeated clicks redirect to the same SO.
     */
    public function convert($encrypted_quotation_id) {
        if (strtolower($this->input->method()) !== 'post') {
            $this->session->set_flashdata('exception_er', lang('sales_order_conversion_post_only'));
            redirect('Quotation/details/' . $encrypted_quotation_id);
        }
        $quotation_id = $this->custom->encrypt_decrypt($encrypted_quotation_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $user_id = $this->session->userdata('user_id');

        if (!$quotation_id) {
            $this->session->set_flashdata('exception_er', lang('quotation_not_found'));
            redirect('Quotation/index');
        }

        $result = $this->Sales_order_model->convertFromQuotation($quotation_id, $company_id, $user_id);
        if (!$result['success']) {
            $this->session->set_flashdata('exception_er', $this->conversionErrorMessage($result['error']));
            redirect('Quotation/details/' . $encrypted_quotation_id);
        }

        if (!empty($result['created'])) {
            $this->session->set_flashdata('exception', lang('sales_order_conversion_success'));
        } else {
            $this->session->set_flashdata('exception', lang('sales_order_already_exists'));
        }
        redirect('SalesOrder/details/' . $this->custom->encrypt_decrypt($result['id'], 'encrypt'));
    }

    /**
     * Sales Orders cannot be created here; this form only edits a converted SO.
     */
    public function addEdit($encrypted_id = '') {
        if ($encrypted_id === '') {
            $this->session->set_flashdata('exception_er', lang('sales_order_must_come_from_quotation'));
            redirect('Quotation/index');
        }

        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $sales_order = $this->Sales_order_model->getSalesOrderById($id, $company_id);
        if (!$sales_order) {
            $this->denyToList();
        }
        $items = $this->Sales_order_model->getSalesOrderItems($id);
        $users = $this->User_model->getUsersByCompanyId($company_id);

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('sales_order_date', lang('sales_order_date'), 'required|max_length[20]');
            $this->form_validation->set_rules('customer_pic', lang('customer_pic'), 'max_length[150]');
            $this->form_validation->set_rules('status', lang('status'), 'required|in_list[Draft,Confirmed,In Progress,Completed,Cancelled]');
            $this->form_validation->set_rules('start_date', lang('start_date'), 'max_length[20]');
            $this->form_validation->set_rules('target_completion_date', lang('target_completion_date'), 'max_length[20]');
            $this->form_validation->set_rules('internal_pic_id', lang('internal_pic'), 'integer');
            $this->form_validation->set_rules('internal_notes', lang('internal_notes'), 'max_length[2000]');
            $this->form_validation->set_rules('notes_customer', lang('notes_customer'), 'max_length[2000]');
            $this->form_validation->set_rules('ppn_percent', lang('ppn'), 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]');

            $item_result = $this->buildLineItems($items);
            $additional_error = $this->validateExecutionFields($users);

            if ($this->form_validation->run() === true && $item_result['success'] && $additional_error === '') {
                $ppn_percent = (float)htmlspecialcharscustom($this->input->post('ppn_percent'));
                $tax_amount = round(($item_result['subtotal'] - $item_result['discount']) * $ppn_percent / 100, 2);
                $header = array(
                    'sales_order_date' => htmlspecialcharscustom($this->input->post('sales_order_date')),
                    'customer_pic' => htmlspecialcharscustom($this->input->post('customer_pic')),
                    'status' => htmlspecialcharscustom($this->input->post('status')),
                    'subtotal' => $item_result['subtotal'],
                    'total_discount' => $item_result['discount'],
                    'ppn_percent' => $ppn_percent,
                    'tax_amount' => $tax_amount,
                    'grand_total' => round($item_result['subtotal'] - $item_result['discount'] + $tax_amount, 2),
                    'start_date' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('start_date'))),
                    'target_completion_date' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('target_completion_date'))),
                    'internal_pic_id' => $this->emptyToNull(htmlspecialcharscustom($this->input->post('internal_pic_id'))),
                    'internal_notes' => htmlspecialcharscustom($this->input->post('internal_notes')),
                    'notes_customer' => htmlspecialcharscustom($this->input->post('notes_customer')),
                );

                $result = $this->Sales_order_model->updateSalesOrder(
                    $id,
                    $company_id,
                    $header,
                    $item_result['items'],
                    $this->session->userdata('user_id')
                );
                if ($result['success']) {
                    $this->session->set_flashdata('exception', lang('update_success'));
                    redirect('SalesOrder/details/' . $encrypted_id);
                }
                $additional_error = $this->updateErrorMessage($result['error']);
            }

            if (!$item_result['success']) {
                $additional_error = $item_result['error'];
            }
            $this->renderForm($encrypted_id, $sales_order, $items, $users, $additional_error);
            return;
        }

        $this->renderForm($encrypted_id, $sales_order, $items, $users);
    }

    public function details($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $sales_order = $this->Sales_order_model->getSalesOrderById($id, $company_id);
        if (!$sales_order) {
            $this->denyToList();
        }

        $data = array();
        $data['item'] = $sales_order;
        $data['items'] = $this->Sales_order_model->getSalesOrderItems($id);
        $data['timeline'] = $this->Sales_order_model->getStatusHistory($id);
        $data['main_content'] = $this->load->view('sales_order/details', $data, true);
        $this->load->view('userHome', $data);
    }

    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $result = $this->Sales_order_model->deleteSalesOrder(
            $id,
            $company_id,
            $this->session->userdata('user_id')
        );
        if ($result['success']) {
            $this->session->set_flashdata('exception', lang('delete_success'));
        } else {
            $this->session->set_flashdata('exception_er', $this->updateErrorMessage($result['error']));
        }
        redirect('SalesOrder/index');
    }

    public function export() {
        $company_id = $this->session->userdata('company_id');
        $sales_orders = $this->Sales_order_model->getSalesOrdersByCompanyId($company_id, $this->readFilters());

        $this->load->library('excel');
        $excel = new PHPExcel();
        $excel->setActiveSheetIndex(0);
        $sheet = $excel->getActiveSheet();
        $headers = array(
            lang('sales_order_number'), lang('sales_order_date'), lang('customer'),
            lang('customer_pic'), lang('quotation_reference'), lang('status'),
            lang('start_date'), lang('target_completion_date'), lang('internal_pic'),
            lang('grand_total')
        );
        foreach ($headers as $column => $label) {
            $sheet->setCellValueByColumnAndRow($column, 1, $label);
        }
        $row = 2;
        foreach ($sales_orders as $sales_order) {
            $values = array(
                $sales_order->sales_order_no,
                $sales_order->sales_order_date,
                $sales_order->customer_name,
                $sales_order->customer_pic,
                $sales_order->quotation_no,
                $sales_order->status,
                $sales_order->start_date,
                $sales_order->target_completion_date,
                $sales_order->internal_pic_name,
                $sales_order->grand_total,
            );
            foreach ($values as $column => $value) {
                $sheet->setCellValueByColumnAndRow($column, $row, $value);
            }
            $row++;
        }

        $file_name = 'Sales-Orders-' . $company_id . '-' . date('Y-m-d') . '.xlsx';
        // Some legacy bootstrap files emit whitespace; clear it so the XLSX ZIP
        // signature starts at byte zero and the download is never corrupted.
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $file_name . '"');
        header('Cache-Control: max-age=0');
        $writer = new PHPExcel_Writer_Excel2007($excel);
        $writer->save('php://output');
        exit;
    }

    private function renderForm($encrypted_id, $sales_order, $items, $users, $item_error = '') {
        $data = array();
        $data['encrypted_id'] = $encrypted_id;
        $data['item'] = $sales_order;
        $data['items'] = $items;
        $data['users'] = $users;
        $data['status_options'] = $this->getStatusOptions($sales_order->status);
        $data['item_error'] = $item_error;
        $data['main_content'] = $this->load->view('sales_order/add_edit', $data, true);
        $this->load->view('userHome', $data);
    }

    /**
     * Preserve the complete set and lineage of converted Quotation items.
     */
    private function buildLineItems($current_items) {
        $source_ids = $this->input->post('source_quotation_item_id');
        $names = $this->input->post('item_name');
        $descriptions = $this->input->post('item_description');
        $qtys = $this->input->post('qty');
        $prices = $this->input->post('price');
        $discounts = $this->input->post('discount');

        if (!is_array($source_ids) || count($source_ids) !== count($current_items)) {
            return array('success' => false, 'error' => lang('sales_order_items_must_match_quotation'));
        }

        $posted = array();
        foreach ($source_ids as $index => $source_id) {
            $posted[(string)htmlspecialcharscustom($source_id)] = $index;
        }

        $items = array();
        $subtotal = 0.00;
        $discount = 0.00;
        foreach ($current_items as $current_item) {
            $source_key = (string)$current_item->source_quotation_item_id;
            if (!array_key_exists($source_key, $posted)) {
                return array('success' => false, 'error' => lang('sales_order_items_must_match_quotation'));
            }
            $index = $posted[$source_key];
            $qty = (float)htmlspecialcharscustom(isset($qtys[$index]) ? $qtys[$index] : 0);
            $price = (float)htmlspecialcharscustom(isset($prices[$index]) ? $prices[$index] : 0);
            $line_discount = (float)htmlspecialcharscustom(isset($discounts[$index]) ? $discounts[$index] : 0);
            $gross = round($qty * $price, 2);
            if ($qty <= 0 || $price < 0 || $line_discount < 0 || $line_discount > $gross) {
                return array('success' => false, 'error' => lang('invalid_sales_order_item_value'));
            }
            $subtotal += $gross;
            $discount += $line_discount;
            $items[] = array(
                'source_quotation_item_id' => $current_item->source_quotation_item_id,
                'product_service_id' => $current_item->product_service_id,
                'item_name' => htmlspecialcharscustom(isset($names[$index]) ? $names[$index] : $current_item->item_name),
                'description' => htmlspecialcharscustom(isset($descriptions[$index]) ? $descriptions[$index] : $current_item->description),
                'qty' => $qty,
                'price' => $price,
                'discount' => $line_discount,
                'subtotal' => round($gross - $line_discount, 2),
            );
        }

        return array(
            'success' => true,
            'items' => $items,
            'subtotal' => round($subtotal, 2),
            'discount' => round($discount, 2),
        );
    }

    private function validateExecutionFields($users) {
        $sales_order_date = htmlspecialcharscustom($this->input->post('sales_order_date'));
        $start_date = htmlspecialcharscustom($this->input->post('start_date'));
        $target_date = htmlspecialcharscustom($this->input->post('target_completion_date'));
        if ($sales_order_date !== '' && !isValidIsoDate($sales_order_date)) {
            return lang('invalid_sales_order_date');
        }
        if ($start_date !== '' && !isValidIsoDate($start_date)) {
            return lang('invalid_start_date');
        }
        if ($target_date !== '' && !isValidIsoDate($target_date)) {
            return lang('invalid_target_completion_date');
        }
        if ($start_date && $target_date && strtotime($target_date) < strtotime($start_date)) {
            return lang('target_date_must_follow_start_date');
        }

        $internal_pic_id = htmlspecialcharscustom($this->input->post('internal_pic_id'));
        if ($internal_pic_id !== '') {
            $valid_user = false;
            foreach ($users as $user) {
                if ((string)$user->id === (string)$internal_pic_id) {
                    $valid_user = true;
                    break;
                }
            }
            if (!$valid_user) {
                return lang('invalid_internal_pic');
            }
        }
        return '';
    }

    private function getStatusOptions($current_status) {
        $options = array($current_status);
        if ($current_status === Sales_order_model::STATUS_DRAFT) {
            $options[] = Sales_order_model::STATUS_CONFIRMED;
            $options[] = Sales_order_model::STATUS_CANCELLED;
        } elseif ($current_status === Sales_order_model::STATUS_CONFIRMED) {
            $options[] = Sales_order_model::STATUS_IN_PROGRESS;
            $options[] = Sales_order_model::STATUS_CANCELLED;
        } elseif ($current_status === Sales_order_model::STATUS_IN_PROGRESS) {
            $options[] = Sales_order_model::STATUS_COMPLETED;
            $options[] = Sales_order_model::STATUS_CANCELLED;
        }
        return array_values(array_unique($options));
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

    private function conversionErrorMessage($error) {
        $messages = array(
            'quotation_not_found' => lang('quotation_not_found'),
            'quotation_must_be_approved' => lang('quotation_must_be_approved'),
            'quotation_has_no_items' => lang('quotation_has_no_items'),
            'sales_order_deleted' => lang('deleted_sales_order_cannot_be_recreated'),
            'number_generation_failed' => lang('sales_order_number_failed'),
            'insert_failed' => lang('sales_order_conversion_failed'),
            'transaction_failed' => lang('sales_order_conversion_failed'),
        );
        return isset($messages[$error]) ? $messages[$error] : lang('sales_order_conversion_failed');
    }

    private function updateErrorMessage($error) {
        $messages = array(
            'sales_order_not_found' => lang('sales_order_not_found'),
            'invalid_status_transition' => lang('invalid_sales_order_status_transition'),
            'completed_order_cannot_be_deleted' => lang('completed_order_cannot_be_deleted'),
            'transaction_failed' => lang('sales_order_update_failed'),
        );
        return isset($messages[$error]) ? $messages[$error] : lang('sales_order_update_failed');
    }

    private function emptyToNull($value) {
        return $value === '' ? null : $value;
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }

    private function denyToList() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('SalesOrder/index');
        exit;
    }
}
