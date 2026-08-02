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
  # This is Quotation Controller (Phase 4.3 - Quotation Management)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Quotation extends Cl_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Authentication_model');
        $this->load->model('Common_model');
        $this->load->model('Quotation_model');
        $this->load->model('Customer_model');
        $this->load->model('Products_services_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        //start check access function
        $segment_2 = $this->uri->segment(2);
        $segment_3 = $this->uri->segment(3);
        $controller = "451";
        $function = "";

        if ($segment_2 == "index" || $segment_2 == "") {
            $function = "view";
        } elseif ($segment_2 == "addEdit") {
            $function = ($segment_3) ? "update" : "add";
        } elseif ($segment_2 == "delete") {
            $function = "delete";
        } elseif ($segment_2 == "details") {
            $function = "view";
        } elseif ($segment_2 == "export") {
            $function = "view";
        } elseif ($segment_2 == "duplicate") {
            $function = "add";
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
     * list quotations with search / status filter
     * @access public
     * @return void
     */
    public function index() {
        $company_id = $this->session->userdata('company_id');

        $filters = array();
        $filters['search'] = htmlspecialcharscustom($this->input->get('search'));
        $filters['status'] = htmlspecialcharscustom($this->input->get('status'));
        $filters['customer_id'] = htmlspecialcharscustom($this->input->get('customer_id'));
        $filters['date_from'] = htmlspecialcharscustom($this->input->get('date_from'));
        $filters['date_to'] = htmlspecialcharscustom($this->input->get('date_to'));

        $data = array();
        $data['quotations'] = $this->Quotation_model->getQuotationsByCompanyId($company_id, $filters);
        $data['customers'] = $this->Customer_model->getCustomersByCompanyId($company_id);
        $data['filters'] = $filters;
        $data['main_content'] = $this->load->view('quotation/list', $data, TRUE);
        $this->load->view('userHome', $data);
    }

    /**
     * add / edit quotation (with line items)
     * @access public
     * @return void
     * @param string
     */
    public function addEdit($encrypted_id = "") {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $item = ($id != "") ? $this->Quotation_model->getQuotationById($id, $company_id) : '';
        if ($id != "" && !$item) {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Quotation/index');
        }
        $items = ($id != "") ? $this->Quotation_model->getQuotationItemsByQuotationId($id) : array();

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('customer_id', lang('customer'), 'required');
            $this->form_validation->set_rules('quotation_date', lang('quotation_date'), 'required|max_length[20]');
            $this->form_validation->set_rules('status', lang('status'), 'required|in_list[Draft,Sent,Approved,Rejected,Expired,Converted]');
            $this->form_validation->set_rules('pic', lang('pic'), 'max_length[150]');
            $this->form_validation->set_rules('valid_until', lang('valid_until'), 'max_length[20]');
            $this->form_validation->set_rules('notes', lang('notes'), 'max_length[1000]');
            $this->form_validation->set_rules('notes_customer', lang('notes_customer'), 'max_length[1000]');
            $this->form_validation->set_rules('ppn_percent', lang('ppn'), 'numeric|greater_than_equal_to[0]|less_than_equal_to[100]');

            $product_ids = $this->input->post('product_service_id');
            $qtys = $this->input->post('qty');
            $prices = $this->input->post('price');
            $discounts = $this->input->post('discount');
            $names = $this->input->post('item_name');
            $descriptions = $this->input->post('item_description');

            // NOTE: line-item presence is NOT validated via form_validation because
            // CI3's 'required' on an array field passes for [''] (count > 0). The real
            // guard is the empty($line_items) check below.

            if ($this->form_validation->run() == TRUE) {
                // --- compute totals server-side (never trust client JS) ---
                $subtotal = 0.00;
                $total_discount = 0.00;
                $line_items = array();
                if ($product_ids && is_array($product_ids)) {
                    foreach ($product_ids as $idx => $pid) {
                        $pid = htmlspecialcharscustom($pid);
                        $q = (float)htmlspecialcharscustom(isset($qtys[$idx]) ? $qtys[$idx] : 0);
                        $p = (float)htmlspecialcharscustom(isset($prices[$idx]) ? $prices[$idx] : 0);
                        $d = (float)htmlspecialcharscustom(isset($discounts[$idx]) ? $discounts[$idx] : 0);
                        if ($pid == '' || $q <= 0) {
                            continue;
                        }
                        $line_subtotal = round(($q * $p) - $d, 2);
                        $subtotal += ($q * $p);
                        $total_discount += $d;
                        $line_items[] = array(
                            'product_service_id' => ($pid != '') ? $pid : null,
                            'item_name' => htmlspecialcharscustom(isset($names[$idx]) ? $names[$idx] : ''),
                            'description' => htmlspecialcharscustom(isset($descriptions[$idx]) ? $descriptions[$idx] : ''),
                            'qty' => $q,
                            'price' => $p,
                            'discount' => $d,
                            'subtotal' => $line_subtotal,
                        );
                    }
                }
                if (empty($line_items)) {
                    // block saving a quotation with no valid line items
                    // (CI3 'required' on product_service_id[] passes for an array of
                    // empty strings, so this explicit guard is the real validation)
                    $data = array();
                    $data['item_error'] = lang('at_least_one_item');
                    $data['encrypted_id'] = $encrypted_id;
                    $data['item'] = $item;
                    $data['items'] = $items;
                    $data['customers'] = $this->Customer_model->getCustomersByCompanyId($company_id);
                    $data['products'] = $this->Products_services_model->getProductsServicesByCompanyId($company_id);
                    $data['main_content'] = $this->load->view('quotation/add_edit', $data, TRUE);
                    $this->load->view('userHome', $data);
                    return;
                }

                $ppn_percent = (float)htmlspecialcharscustom($this->input->post($this->security->xss_clean('ppn_percent')));
                if ($ppn_percent < 0 || $ppn_percent > 100) {
                    $ppn_percent = 0;
                }
                $tax_amount = round(($subtotal - $total_discount) * $ppn_percent / 100, 2);
                $grand_total = round($subtotal - $total_discount + $tax_amount, 2);

                $data = array();
                $data['customer_id'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('customer_id')));
                $data['pic'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('pic')));
                $data['valid_until'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('valid_until')));
                $data['status'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('status')));
                $data['notes'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('notes')));
                $data['notes_customer'] = htmlspecialcharscustom($this->input->post($this->security->xss_clean('notes_customer')));
                $data['ppn_percent'] = $ppn_percent;
                $data['subtotal'] = $subtotal;
                $data['total_discount'] = $total_discount;
                $data['tax_amount'] = $tax_amount;
                $data['grand_total'] = $grand_total;
                $q_date = htmlspecialcharscustom($this->input->post($this->security->xss_clean('quotation_date')));
                $data['quotation_date'] = ($q_date != '') ? $q_date : date('Y-m-d');

                if ($id == "") {
                    $data['quotation_no'] = $this->Quotation_model->getNextQuotationNumber($company_id);
                    $data['company_id'] = $company_id;
                    $data['created_by'] = $this->session->userdata('user_id');
                    $data['created_date'] = date('Y-m-d H:i:s');
                    $data['updated_date'] = date('Y-m-d H:i:s');
                    $data['del_status'] = 'Live';
                    $quotation_id = $this->Quotation_model->insertQuotation($data);
                    foreach ($line_items as $li) {
                        $li['quotation_id'] = $quotation_id;
                        $li['del_status'] = 'Live';
                        $this->Quotation_model->insertQuotationItem($li);
                    }
                    $this->session->set_flashdata('exception', lang('insertion_success'));
                } else {
                    $data['updated_date'] = date('Y-m-d H:i:s');
                    $this->Quotation_model->updateQuotation($data, $id, $company_id);
                    $this->Quotation_model->softDeleteItems($id);
                    foreach ($line_items as $li) {
                        $li['quotation_id'] = $id;
                        $li['del_status'] = 'Live';
                        $this->Quotation_model->insertQuotationItem($li);
                    }
                    $this->session->set_flashdata('exception', lang('update_success'));
                }
                redirect('Quotation/index');
            } else {
                $data = array();
                $data['encrypted_id'] = $encrypted_id;
                $data['item'] = $item;
                $data['items'] = $items;
                $data['customers'] = $this->Customer_model->getCustomersByCompanyId($company_id);
                $data['products'] = $this->Products_services_model->getProductsServicesByCompanyId($company_id);
                $data['main_content'] = $this->load->view('quotation/add_edit', $data, TRUE);
                $this->load->view('userHome', $data);
            }
        } else {
            $data = array();
            $data['encrypted_id'] = $encrypted_id;
            $data['item'] = $item;
            $data['items'] = $items;
            $data['customers'] = $this->Customer_model->getCustomersByCompanyId($company_id);
            $data['products'] = $this->Products_services_model->getProductsServicesByCompanyId($company_id);
            $data['main_content'] = $this->load->view('quotation/add_edit', $data, TRUE);
            $this->load->view('userHome', $data);
        }
    }

    /**
     * quotation detail page (customer info, items, totals, timeline)
     * @access public
     * @return void
     * @param string
     */
    public function details($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $item = $this->Quotation_model->getQuotationById($id, $company_id);
        if (!$item) {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Quotation/index');
        }

        $data = array();
        $data['item'] = $item;
        $data['items'] = $this->Quotation_model->getQuotationItemsByQuotationId($id);
        $data['main_content'] = $this->load->view('quotation/details', $data, TRUE);
        $this->load->view('userHome', $data);
    }

    /**
     * delete quotation (soft delete)
     * @access public
     * @return void
     * @param string
     */
    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $this->Quotation_model->deleteQuotation($id, $company_id);
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Quotation/index');
    }

    /**
     * duplicate quotation (copies header + items under a new number as Draft)
     * @access public
     * @return void
     * @param string
     */
    public function duplicate($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $user_id = $this->session->userdata('user_id');

        $new_id = $this->Quotation_model->duplicateQuotation($id, $company_id, $user_id);
        if (!$new_id) {
            $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
            redirect('Quotation/index');
        }
        $this->session->set_flashdata('exception', lang('duplicate_success'));
        redirect('Quotation/index');
    }

    /**
     * export quotations to Excel (respects active filters)
     * @access public
     * @return void
     */
    public function export() {
        $company_id = $this->session->userdata('company_id');

        $filters = array();
        $filters['search'] = htmlspecialcharscustom($this->input->get('search'));
        $filters['status'] = htmlspecialcharscustom($this->input->get('status'));
        $filters['customer_id'] = htmlspecialcharscustom($this->input->get('customer_id'));
        $filters['date_from'] = htmlspecialcharscustom($this->input->get('date_from'));
        $filters['date_to'] = htmlspecialcharscustom($this->input->get('date_to'));

        $quotations = $this->Quotation_model->getQuotationsByCompanyId($company_id, $filters);

        $fileName = 'Quotations-' . $company_id . '-' . date('Y-m-d') . '.xlsx';

        // load excel library
        $this->load->library('excel');
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        // set Header
        $objPHPExcel->getActiveSheet()->SetCellValue('A1', lang('quotation_number'));
        $objPHPExcel->getActiveSheet()->SetCellValue('B1', lang('quotation_date'));
        $objPHPExcel->getActiveSheet()->SetCellValue('C1', lang('customer'));
        $objPHPExcel->getActiveSheet()->SetCellValue('D1', lang('pic'));
        $objPHPExcel->getActiveSheet()->SetCellValue('E1', lang('valid_until'));
        $objPHPExcel->getActiveSheet()->SetCellValue('F1', lang('status'));
        $objPHPExcel->getActiveSheet()->SetCellValue('G1', lang('grand_total'));
        // set Row
        $rowCount = 2;
        foreach ($quotations as $value) {
            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $value->quotation_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $value->quotation_date);
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $value->customer_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $value->pic);
            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $value->valid_until);
            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $value->status);
            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $value->grand_total);
            $rowCount++;
        }
        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
        $objWriter->save("asset/excel/" . $fileName);
        // download file
        header("Content-Type: application/vnd.ms-excel");
        redirect(base_url() . "asset/excel/" . $fileName);
    }
}
