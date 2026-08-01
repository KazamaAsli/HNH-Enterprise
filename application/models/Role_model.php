<?php
/*
  ###########################################################
  # PRODUCT NAME: 	One Stop
  ###########################################################
  # AUTHER:		Door Soft
  ###########################################################
  # EMAIL:		info@hnh-enterprise.com
  ###########################################################
  # COPYRIGHTS:		RESERVED BY HNH ENTERPRISE
  ###########################################################
  # WEBSITE:		https://hnh-enterprise.com
  ###########################################################
  # This is Role_model Model
  ###########################################################
 */
class Role_model extends CI_Model {
    /**
     * return role data
     * @access public
     * @param int
     */
    public function getRolesByCompanyId($company_id) {
        $this->db->select("*");
        $this->db->from("tbl_roles");
        $this->db->where("company_id", $company_id);
        $this->db->where("del_status", 'Live');
        $this->db->order_by("id", 'desc');
        return $this->db->get()->result();
    }

}

