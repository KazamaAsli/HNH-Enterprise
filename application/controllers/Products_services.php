<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 5.0: PRODUCTS & SERVICES ENHANCEMENT
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Products_services extends Cl_Controller {

    private $access_controller = '375';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Products_services_model');
        $this->load->model('Product_category_model');
        $this->load->model('Product_brand_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        $method = $this->uri->segment(2);
        $permissions = array(
            '' => 'view', 'index' => 'view',
            // addEdit without an id creates a product; with an id edits it.
            'addEdit' => ($this->uri->segment(3)) ? 'update' : 'add',
            'delete' => 'delete',
        );
        if (!isset($permissions[$method])) {
            $this->denyAccess();
            return;
        }
        if (!checkAccess($this->access_controller, $permissions[$method])) {
            $this->denyAccess();
        }
    }

    /**
     * list page with filters
     * @access public
     * @return void
     */
    public function index() {
        $company_id = $this->session->userdata('company_id');
        $filters = $this->getFilters();

        $data = array();
        $data['products_services'] = $this->Products_services_model->getProductsServicesByCompanyId($company_id, $filters);
        $data['filters'] = $filters;
        $data['categories'] = $this->Product_category_model->getCategoriesByCompanyId($company_id);
        $data['brands'] = $this->Product_brand_model->getBrandsByCompanyId($company_id);
        $data['main_content'] = $this->load->view('products_services/list', $data, true);
        $this->load->view('userHome', $data);
    }

    /**
     * add / edit with variants & bundle support
     * @access public
     * @return void
     * @param string
     */
    public function addEdit($encrypted_id = '') {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        // company-scoped ownership check
        $item = ($id !== '' && $id) ? $this->Products_services_model->getDataById($id, $company_id) : '';
        if ($id !== '' && $id && !$item) {
            $this->denyToList();
        }

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('name', lang('name'), 'required|max_length[200]');
            $this->form_validation->set_rules('type', lang('type'), 'required|in_list[PRODUCT,SERVICE]');
            $this->form_validation->set_rules('status', lang('status'), 'required|in_list[Active,Inactive]');

            if ($this->form_validation->run() == TRUE) {
                $data = $this->collectHeaderData();

                // SKU uniqueness (per company), empty allowed
                $sku = trim((string)$data['sku']);
                if ($sku !== '') {
                    $duplicate = $this->Products_services_model->getBySku($company_id, $sku, $id);
                    if ($duplicate) {
                        $this->session->set_flashdata('exception_er', lang('product_sku_exists'));
                        redirect('Products_services/index');
                    }
                }

                $variants = $this->collectVariants();
                $bundle_items = $this->collectBundleItems();
                $is_bundle = (int)$data['is_bundle'];

                $user_id = $this->session->userdata('user_id');
                if ($id == '') {
                    $data['company_id'] = $company_id;
                    $data['created_by'] = $user_id;
                    $data['del_status'] = 'Live';
                    $new_id = $this->Products_services_model->insertProduct($data);
                    $this->syncProductLines($new_id, $is_bundle, $variants, $bundle_items, $company_id, $user_id);
                    $this->session->set_flashdata('exception', lang('insertion_success'));
                } else {
                    $this->Products_services_model->updateProduct($data, $id, $company_id);
                    $this->syncProductLines($id, $is_bundle, $variants, $bundle_items, $company_id, $user_id);
                    $this->session->set_flashdata('exception', lang('update_success'));
                }
                redirect('Products_services/index');
            } else {
                $this->renderForm($encrypted_id, $item);
            }
        } else {
            $this->renderForm($encrypted_id, $item);
        }
    }

    /**
     * delete (soft delete + cascade)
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

    private function renderForm($encrypted_id, $item) {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['encrypted_id'] = $encrypted_id;
        $data['item'] = $item;
        $data['categories'] = $this->Product_category_model->getCategoriesByCompanyId($company_id);
        $data['brands'] = $this->Product_brand_model->getBrandsByCompanyId($company_id);
        $data['units'] = $this->Common_model->getAllByCompanyId($company_id, 'tbl_units');
        $data['variants'] = ($item) ? $this->Products_services_model->getVariantsByProductId($item->id, $company_id) : array();
        $data['bundle_items'] = ($item) ? $this->Products_services_model->getBundleItems($item->id, $company_id) : array();
        // component choices for bundles: non-bundle, live items
        $data['bundle_candidates'] = $this->Products_services_model->getProductsServicesByCompanyId($company_id, array());
        $data['main_content'] = $this->load->view('products_services/add_edit', $data, true);
        $this->load->view('userHome', $data);
    }

    /**
     * gather header fields from POST (Phase 5.0 enriched)
     * @access private
     * @return array
     */
    /**
     * sync product lines; always clears the inactive line type so
     * toggling bundle/variant never leaves orphan rows behind
     * @access private
     * @return void
     * @param int
     * @param int
     * @param array
     * @param array
     * @param int
     * @param int
     */
    private function syncProductLines($product_id, $is_bundle, $variants, $bundle_items, $company_id, $user_id) {
        if ($is_bundle) {
            $this->Products_services_model->syncBundleItems($product_id, $bundle_items, $company_id);
            $this->Products_services_model->syncVariants($product_id, array(), $company_id, $user_id);
        } else {
            $this->Products_services_model->syncVariants($product_id, $variants, $company_id, $user_id);
            $this->Products_services_model->syncBundleItems($product_id, array(), $company_id);
        }
    }

    private function collectHeaderData() {
        $price = (float)htmlspecialcharscustom($this->input->post('price'));
        $cost = (float)htmlspecialcharscustom($this->input->post('cost_price'));
        $margin = 0;
        if ($price > 0) {
            $margin = round((($price - $cost) / $price) * 100, 2);
        }
        $data = array();
        $data['name'] = htmlspecialcharscustom($this->input->post('name'));
        $data['type'] = htmlspecialcharscustom($this->input->post('type'));
        $data['category_id'] = $this->emptyToNull(htmlspecialcharscustom($this->input->post('category_id')));
        $data['brand_id'] = $this->emptyToNull(htmlspecialcharscustom($this->input->post('brand_id')));
        $data['unit_id'] = $this->emptyToNull(htmlspecialcharscustom($this->input->post('unit_id')));
        $sku = trim((string)htmlspecialcharscustom($this->input->post('sku')));
        $data['sku'] = ($sku !== '') ? $sku : null;
        $barcode = trim((string)htmlspecialcharscustom($this->input->post('barcode')));
        $data['barcode'] = ($barcode !== '') ? $barcode : null;
        $data['price'] = $price;
        $data['cost_price'] = $cost;
        $data['margin_percent'] = $margin;
        $data['tax_percent'] = min(100, max(0, (float)htmlspecialcharscustom($this->input->post('tax_percent'))));
        $data['discount_percent'] = min(100, max(0, (float)htmlspecialcharscustom($this->input->post('discount_percent'))));
        $data['benefits'] = htmlspecialcharscustom($this->input->post('benefits'));
        $data['deliverables'] = htmlspecialcharscustom($this->input->post('deliverables'));
        $data['warranty_period'] = $this->emptyToNull(htmlspecialcharscustom($this->input->post('warranty_period')));
        $data['sla_response_hours'] = $this->emptyToNull(htmlspecialcharscustom($this->input->post('sla_response_hours')));
        $data['sla_resolution_hours'] = $this->emptyToNull(htmlspecialcharscustom($this->input->post('sla_resolution_hours')));
        $data['is_bundle'] = (htmlspecialcharscustom($this->input->post('is_bundle')) == '1') ? 1 : 0;
        $data['description'] = htmlspecialcharscustom($this->input->post('description'));
        $data['status'] = htmlspecialcharscustom($this->input->post('status'));
        $data['updated_date'] = date('Y-m-d H:i:s');
        return $data;
    }

    /**
     * gather variant rows from POST
     * @access private
     * @return array
     */
    private function collectVariants() {
        $names = $this->input->post('variant_name');
        $variants = array();
        if (is_array($names)) {
            $skus = $this->input->post('variant_sku');
            $barcodes = $this->input->post('variant_barcode');
            $prices = $this->input->post('variant_price');
            $costs = $this->input->post('variant_cost_price');
            $statuses = $this->input->post('variant_status');
            foreach ($names as $idx => $name) {
                $name = trim((string)htmlspecialcharscustom($name));
                $sku = trim((string)(isset($skus[$idx]) ? htmlspecialcharscustom($skus[$idx]) : ''));
                if ($name === '' && $sku === '') {
                    continue;
                }
                $variants[] = array(
                    'variant_name' => $name,
                    'sku' => ($sku !== '') ? $sku : null,
                    'barcode' => !empty($barcodes[$idx]) ? htmlspecialcharscustom($barcodes[$idx]) : null,
                    'price' => isset($prices[$idx]) ? (float)$prices[$idx] : 0,
                    'cost_price' => isset($costs[$idx]) ? (float)$costs[$idx] : 0,
                    'status' => (isset($statuses[$idx]) && $statuses[$idx] == 'Inactive') ? 'Inactive' : 'Active',
                );
            }
        }
        return $variants;
    }

    /**
     * gather bundle component rows from POST
     * @access private
     * @return array
     */
    private function collectBundleItems() {
        $company_id = $this->session->userdata('company_id');
        $ids = $this->input->post('bundle_item_id');
        $items = array();
        if (is_array($ids)) {
            // only accept components that belong to this company
            $valid_ids = $this->Products_services_model->filterIdsByCompany($company_id, $ids);
            $qtys = $this->input->post('bundle_item_qty');
            foreach ($ids as $idx => $pid) {
                if (!in_array((int)$pid, $valid_ids, true)) {
                    continue;
                }
                $qty = isset($qtys[$idx]) ? (float)$qtys[$idx] : 1;
                if ($qty <= 0) {
                    continue;
                }
                $items[] = array(
                    'item_id' => (int)$pid,
                    'qty' => $qty,
                );
            }
        }
        return $items;
    }

    private function getFilters() {
        return array(
            'search' => htmlspecialcharscustom($this->input->get('search')),
            'type' => htmlspecialcharscustom($this->input->get('type')),
            'category_id' => htmlspecialcharscustom($this->input->get('category_id')),
            'brand_id' => htmlspecialcharscustom($this->input->get('brand_id')),
        );
    }

    private function emptyToNull($value) {
        return ($value === null || $value === '') ? null : $value;
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }

    private function denyToList() {
        $this->session->set_flashdata('exception_er', lang('product_not_found'));
        redirect('Products_services/index');
        exit;
    }
}
