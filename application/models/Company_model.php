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
  # This is Company_model Model
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Company_model extends CI_Model {

    /**
     * get Company Profile
     * @access public
     * @return object
     * @param int
     */
    public function getCompanyProfile($company_id) {
        $this->db->select('*');
        $this->db->from('tbl_company_profiles');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $result = $this->db->get()->row();

        if ($result) {
            return $result;
        }

        // Fallback to the legacy company table so the form is always prefilled
        $this->db->select('*');
        $this->db->from('tbl_companies');
        $this->db->where('id', $company_id);
        return $this->db->get()->row();
    }

    /**
     * save Company Profile (insert or update for the company)
     * @access public
     * @return void
     * @param array
     * @param int
     */
    public function saveCompanyProfile($data, $company_id) {
        $this->db->select('id');
        $this->db->from('tbl_company_profiles');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $q = $this->db->get();

        if ($q->num_rows() > 0) {
            $row = $q->row();
            $this->db->where('id', $row->id);
            $this->db->update('tbl_company_profiles', $data);
        } else {
            $data['company_id'] = $company_id;
            $data['del_status'] = 'Live';
            $this->db->insert('tbl_company_profiles', $data);
        }
    }

    /**
     * get Company Profile (without fallback) — used by dashboard
     * @access public
     * @return object
     * @param int
     */
    public function getCompanyProfileRow($company_id) {
        $this->db->select('*');
        $this->db->from('tbl_company_profiles');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        return $this->db->get()->row();
    }
}
