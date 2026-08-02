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
  # This is Customer_model Model (Phase 4.2 - Customer Management Foundation)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_model extends CI_Model {

    /**
     * generate next customer code (CUST-000001)
     * counts ALL customers (including soft-deleted) so codes are never reused
     * @access public
     * @return string
     * @param int
     */
    public function getNextCustomerCode($company_id) {
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_customers_master');
        $this->db->where('company_id', $company_id);
        $row = $this->db->get()->row();
        $next = ($row && $row->total) ? ($row->total + 1) : 1;
        return 'CUST-' . str_pad($next, 6, '0', STR_PAD_LEFT);
    }

    /**
     * get customers by company scope (optional filters)
     * @access public
     * @return object
     * @param int
     * @param array
     */
    public function getCustomersByCompanyId($company_id, $filters = array()) {
        $this->db->select('*');
        $this->db->from('tbl_customers_master');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');

        if (isset($filters['status']) && $filters['status'] != '') {
            $this->db->where('status', $filters['status']);
        }
        if (isset($filters['search']) && $filters['search'] != '') {
            $term = $filters['search'];
            $this->db->group_start();
            $this->db->like('customer_code', $term);
            $this->db->or_like('company_name', $term);
            $this->db->or_like('contact_person', $term);
            $this->db->or_like('phone', $term);
            $this->db->or_like('whatsapp', $term);
            $this->db->or_like('email', $term);
            $this->db->or_like('city', $term);
            $this->db->group_end();
        }

        $this->db->order_by('id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * get customer by id (company scoped)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getCustomerById($id, $company_id = null) {
        $this->db->select('*');
        $this->db->from('tbl_customers_master');
        $this->db->where('id', $id);
        if ($company_id) {
            $this->db->where('company_id', $company_id);
        }
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    public function insertCustomer($data) {
        $this->db->insert('tbl_customers_master', $data);
        return $this->db->insert_id();
    }

    public function updateCustomer($data, $id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_customers_master', $data);
    }

    public function deleteCustomer($id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_customers_master', array('del_status' => 'Deleted'));
    }
}
