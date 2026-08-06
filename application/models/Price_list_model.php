<?php
/*
  ###########################################################
  # PRODUCT NAME: 	HNH Enterprise
  # PHASE 5.0: PRICE LIST MASTER
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Price_list_model extends CI_Model {

    /**
     * all price lists by company
     * @access public
     * @return object
     * @param int
     */
    public function getPriceListsByCompanyId($company_id) {
        $this->db->select("pl.*, (SELECT COUNT(*) FROM tbl_price_list_items pi WHERE pi.price_list_id = pl.id AND pi.del_status = 'Live') as item_count");
        $this->db->from('tbl_price_lists pl');
        $this->db->where('pl.company_id', $company_id);
        $this->db->where('pl.del_status', 'Live');
        $this->db->order_by('pl.is_default', 'DESC');
        $this->db->order_by('pl.name', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * get price list by id (company-scoped)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getDataById($id, $company_id = null) {
        $this->db->select('*');
        $this->db->from('tbl_price_lists');
        $this->db->where('id', $id);
        if ($company_id) {
            $this->db->where('company_id', $company_id);
        }
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    /**
     * insert price list
     * @access public
     * @return int
     * @param array
     */
    public function insertPriceList($data) {
        $this->db->insert('tbl_price_lists', $data);
        return $this->db->insert_id();
    }

    /**
     * update price list
     * @access public
     * @return void
     * @param array
     * @param int
     * @param int
     */
    public function updatePriceList($data, $id, $company_id = null) {
        $this->db->where('id', $id);
        if ($company_id) {
            $this->db->where('company_id', $company_id);
        }
        $this->db->update('tbl_price_lists', $data);
    }

    /**
     * soft delete price list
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
        $this->db->update('tbl_price_lists', array('del_status' => 'Deleted', 'updated_date' => date('Y-m-d H:i:s')));
    }

    /**
     * lines of a price list (enriched with product info)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getPriceListItems($price_list_id, $company_id = null) {
        $this->db->select('pi.*, ps.name as product_name, ps.sku as product_sku, ps.type as product_type, ps.unit_id, u.unit_name');
        $this->db->from('tbl_price_list_items pi');
        $this->db->join('tbl_products_services ps', 'ps.id = pi.product_service_id', 'left');
        $this->db->join('tbl_units u', 'u.id = ps.unit_id', 'left');
        $this->db->where('pi.price_list_id', $price_list_id);
        if ($company_id) {
            $this->db->where('pi.company_id', $company_id);
        }
        $this->db->where('pi.del_status', 'Live');
        $this->db->order_by('ps.name', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * replace lines of a price list
     * @access public
     * @return void
     * @param int
     * @param array
     * @param int
     */
    public function syncPriceListItems($price_list_id, $items, $company_id) {
        $this->db->where('price_list_id', $price_list_id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_price_list_items', array('del_status' => 'Deleted'));

        if (!empty($items)) {
            foreach ($items as $item) {
                if (empty($item['product_service_id'])) {
                    continue;
                }
                $this->db->insert('tbl_price_list_items', array(
                    'price_list_id' => $price_list_id,
                    'product_service_id' => (int)$item['product_service_id'],
                    'price' => isset($item['price']) ? (float)$item['price'] : 0,
                    'discount_percent' => isset($item['discount_percent']) ? (float)$item['discount_percent'] : 0,
                    'company_id' => $company_id,
                    'del_status' => 'Live',
                ));
            }
        }
    }
}
