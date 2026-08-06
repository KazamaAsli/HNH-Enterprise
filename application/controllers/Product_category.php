<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 5.0: PRODUCT CATEGORY MASTER
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_category extends Cl_Controller {

    private $access_controller = '554';

    public function __construct() {
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Product_category_model');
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
        $data['categories'] = $this->Product_category_model->getCategoriesByCompanyId($company_id);
        $data['main_content'] = $this->load->view('product_category/list', $data, true);
        $this->load->view('userHome', $data);
    }

    public function addEdit($encrypted_id = '') {
        $id = $this->custom->encrypt_decrypt($encrypted_id, 'decrypt');
        $company_id = $this->session->userdata('company_id');

        $item = ($id !== '' && $id) ? $this->Product_category_model->getDataById($id, $company_id) : '';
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
                $data['status'] = htmlspecialcharscustom($this->input->post('status'));
                $data['updated_date'] = date('Y-m-d H:i:s');

                if ($id == '') {
                    $data['company_id'] = $company_id;
                    $data['created_by'] = $this->session->userdata('user_id');
                    $data['created_date'] = date('Y-m-d H:i:s');
                    $data['del_status'] = 'Live';
                    $this->Product_category_model->insertCategory($data);
                    $this->session->set_flashdata('exception', lang('insertion_success'));
                } else {
                    $this->Product_category_model->updateCategory($data, $id, $company_id);
                    $this->session->set_flashdata('exception', lang('update_success'));
                }
                redirect('Product_category/index');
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
        $this->Product_category_model->delete($id, $company_id);
        $this->session->set_flashdata('exception', lang('delete_success'));
        redirect('Product_category/index');
    }

    private function renderForm($encrypted_id, $item) {
        $data = array();
        $data['encrypted_id'] = $encrypted_id;
        $data['item'] = $item;
        $data['main_content'] = $this->load->view('product_category/add_edit', $data, true);
        $this->load->view('userHome', $data);
    }

    private function denyAccess() {
        $this->session->set_flashdata('exception_er', lang('menu_not_permit_access'));
        redirect('Authentication/userProfile');
        exit;
    }

    private function denyToList() {
        $this->session->set_flashdata('exception_er', lang('category_not_found'));
        redirect('Product_category/index');
        exit;
    }
}
