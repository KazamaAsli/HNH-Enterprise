<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 5.0: PRICE LIST MASTER
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Price_list extends Cl_Controller {

    private $access_controller = '564';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Price_list_model');
        $this->load->model('Products_services_model');
        $this->Common_model->setDefaultTimezone();
        $this->load->library('form_validation');

        if (!$this->session->has_userdata('user_id')) {
            redirect('Authentication/index');
        }

        $method = $this->uri->segment(2);
        $permissions = array(
            '' => 'view', 'index' => 'view',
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

    public function index() {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['price_lists'] = $this->Price_list_model->getPriceListsByCompanyId($company_id);
        $data['main_content'] = $this->load->view('price_list/list', $data, true);
        $this->load->view('userHome', $data);
    }

    public function addEdit($encrypted_id = '') {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $item = ($id !== '' && $id) ? $this->Price_list_model->getDataById($id, $company_id) : '';
        if ($id !== '' && $id && !$item) {
            $this->denyToList();
        }

        if (htmlspecialcharscustom($this->input->post('submit'))) {
            $this->form_validation->set_rules('name', lang('name'), 'required|max_length[200]');
            $this->form_validation->set_rules('status', lang('status'), 'required|in_list[Active,Inactive]');

            if ($this->form_validation->run() == TRUE) {
                $data = array();
                $data['name'] = htmlspecialcharscustom($this->input->post('name'));
                $data['description'] = htmlspecialcharscustom($this->input->post('description'));
                $data['is_default'] = (htmlspecialcharscustom($this->input->post('is_default')) == '1') ? 1 : 0;
                $data['status'] = htmlspecialcharscustom($this->input->post('status'));
                $data['updated_date'] = date('Y-m-d H:i:s');

                $posted = $this->input->post('product_service_id');
                $items = array();
                if (is_array($posted)) {
                    $prices = $this->input->post('price');
                    $discounts = $this->input->post('discount_percent');
                    // only accept products that belong to this company
                    $valid_ids = $this->Products_services_model->filterIdsByCompany($company_id, $posted);
                    foreach ($posted as $idx => $pid) {
                        if (!in_array((int)$pid, $valid_ids, true)) {
                            continue;
                        }
                        $items[] = array(
                            'product_service_id' => (int)$pid,
                            'price' => isset($prices[$idx]) ? $prices[$idx] : 0,
                            'discount_percent' => isset($discounts[$idx]) ? $discounts[$idx] : 0,
                        );
                    }
                }

                if ($id == '') {
                    $data['company_id'] = $company_id;
                    $data['created_by'] = $this->session->userdata('user_id');
                    $data['created_date'] = date('Y-m-d H:i:s');
                    $data['del_status'] = 'Live';
                    $new_id = $this->Price_list_model->insertPriceList($data);
                    $this->Price_list_model->syncPriceListItems($new_id, $items, $company_id);
                    $this->session->set_flashdata('exception', lang('insertion_success'));
                } else {
                    $this->Price_list_model->updatePriceList($data, $id, $company_id);
                    $this->Price_list_model->syncPriceListItems($id, $items, $company_id);
                    $this->session->set_flashdata('exception', lang('update_success'));
                }
                redirect('Price_list/index');
            } else {
                $this->renderForm($encrypted_id, $item);
            }
        } else {
            $this->renderForm($encrypted_id, $item);
        }
    }

    public function delete($encrypted_id) {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');
        $this->Price_list_model->delete($id, $company_id);
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Price_list/index');
    }

    private function renderForm($encrypted_id, $item) {
        $company_id = $this->session->userdata('company_id');
        $data = array();
        $data['encrypted_id'] = $encrypted_id;
        $data['item'] = $item;
        $data['products'] = $this->Products_services_model->getProductsServicesByCompanyId($company_id);
        $data['items'] = ($item) ? $this->Price_list_model->getPriceListItems($item->id, $company_id) : array();
        $data['main_content'] = $this->load->view('price_list/add_edit', $data, true);
        $this->load->view('userHome', $data);
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }

    private function denyToList() {
        $this->session->set_flashdata('exception_er', lang('price_list_not_found'));
        redirect('Price_list/index');
        exit;
    }
}
