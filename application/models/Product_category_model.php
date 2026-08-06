<?php
/*
  ###########################################################
  # PRODUCT NAME: 	HNH Enterprise
  # PHASE 5.0: PRODUCT CATEGORY MASTER
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_category_model extends CI_Model {

    /**
     * all categories by company
     * @access public
     * @return object
     * @param int
     */
    public function getCategoriesByCompanyId($company_id) {
        $this->db->select('*');
        $this->db->from('tbl_product_categories');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $this->db->order_by('name', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * get by id (company-scoped)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getDataById($id, $company_id = null) {
        $this->db->select('*');
        $this->db->from('tbl_product_categories');
        $this->db->where('id', $id);
        if ($company_id) {
            $this->db->where('company_id', $company_id);
        }
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    /**
     * insert
     * @access public
     * @return int
     * @param array
     */
    public function insertCategory($data) {
        $this->db->insert('tbl_product_categories', $data);
        return $this->db->insert_id();
    }

    /**
     * update
     * @access public
     * @return void
     * @param array
     * @param int
     * @param int
     */
    public function updateCategory($data, $id, $company_id = null) {
        $this->db->where('id', $id);
        if ($company_id) {
            $this->db->where('company_id', $company_id);
        }
        $this->db->update('tbl_product_categories', $data);
    }

    /**
     * soft delete
     * @access public
     * @return void
     * @param int
     * @param int
     */
    public function delete($id, $company_id = null) {
        $this->db->where('id', $id);
        if ($company_id) {
            $this->db->where('company_id', $company_id);
        }
        $this->db->update('tbl_product_categories', array('del_status' => 'Deleted', 'updated_date' => date('Y-m-d H:i:s')));
    }
}
