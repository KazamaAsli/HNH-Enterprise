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
  # This is Products_services_model Model
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Products_services_model extends CI_Model {

    /**
     * get all products & services by company
     * @access public
     * @return object
     * @param int
     */
    public function getProductsServicesByCompanyId($company_id) {
        $this->db->select('*');
        $this->db->from('tbl_products_services');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $this->db->order_by('type', 'ASC');
        $this->db->order_by('name', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * get by id
     * @access public
     * @return object
     * @param int
     */
    public function getDataById($id, $company_id = null) {
        $this->db->select('*');
        $this->db->from('tbl_products_services');
        $this->db->where('id', $id);
        if ($company_id) {
            $this->db->where('company_id', $company_id);
        }
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    /**
     * count by type (PRODUCT / SERVICE)
     * @access public
     * @return int
     * @param int
     * @param string
     */
    public function countByType($company_id, $type) {
        $this->db->select('count(*) as data_count');
        $this->db->from('tbl_products_services');
        $this->db->where('company_id', $company_id);
        $this->db->where('type', $type);
        $this->db->where('del_status', 'Live');
        $result = $this->db->get()->row();
        return ($result && isset($result->data_count)) ? $result->data_count : 0;
    }

    /**
     * delete (soft delete)
     * @access public
     * @return void
     * @param int
     */
    public function delete($id, $company_id = null) {
        $this->db->where('id', $id);
        if ($company_id) {
            $this->db->where('company_id', $company_id);
        }
        $this->db->update('tbl_products_services', array('del_status' => 'Deleted'));
    }
}
