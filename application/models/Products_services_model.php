<?php
/*
  ###########################################################
  # PRODUCT NAME: 	HNH Enterprise
  # PHASE 5.0: PRODUCTS & SERVICES ENHANCEMENT
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Products_services_model extends CI_Model {

    /**
     * get all products & services by company (enriched: category/brand/unit)
     * @access public
     * @return object
     * @param int
     * @param array
     */
    public function getProductsServicesByCompanyId($company_id, $filters = array()) {
        $this->db->select('ps.*, pc.name as category_name, pb.name as brand_name, u.unit_name');
        $this->db->from('tbl_products_services ps');
        $this->db->join('tbl_product_categories pc', 'pc.id = ps.category_id', 'left');
        $this->db->join('tbl_product_brands pb', 'pb.id = ps.brand_id', 'left');
        $this->db->join('tbl_units u', 'u.id = ps.unit_id', 'left');
        $this->db->where('ps.company_id', $company_id);
        $this->db->where('ps.del_status', 'Live');

        if (!empty($filters['type'])) {
            $this->db->where('ps.type', $filters['type']);
        }
        if (!empty($filters['category_id']) && ctype_digit((string)$filters['category_id'])) {
            $this->db->where('ps.category_id', (int)$filters['category_id']);
        }
        if (!empty($filters['brand_id']) && ctype_digit((string)$filters['brand_id'])) {
            $this->db->where('ps.brand_id', (int)$filters['brand_id']);
        }
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('ps.name', $filters['search']);
            $this->db->or_like('ps.sku', $filters['search']);
            $this->db->or_like('ps.barcode', $filters['search']);
            $this->db->group_end();
        }

        $this->db->order_by('ps.type', 'ASC');
        $this->db->order_by('ps.name', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * get by id (enriched: category/brand/unit)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getDataById($id, $company_id = null) {
        $this->db->select('ps.*, pc.name as category_name, pb.name as brand_name, u.unit_name');
        $this->db->from('tbl_products_services ps');
        $this->db->join('tbl_product_categories pc', 'pc.id = ps.category_id', 'left');
        $this->db->join('tbl_product_brands pb', 'pb.id = ps.brand_id', 'left');
        $this->db->join('tbl_units u', 'u.id = ps.unit_id', 'left');
        $this->db->where('ps.id', $id);
        if ($company_id) {
            $this->db->where('ps.company_id', $company_id);
        }
        $this->db->where('ps.del_status', 'Live');
        return $this->db->get()->row();
    }

    /**
     * find a product by SKU (uniqueness check)
     * @access public
     * @return object
     * @param int
     * @param string
     * @param int
     */
    public function getBySku($company_id, $sku, $exclude_id = 0) {
        $this->db->select('id');
        $this->db->from('tbl_products_services');
        $this->db->where('company_id', $company_id);
        $this->db->where('sku', $sku);
        $this->db->where('del_status', 'Live');
        if ($exclude_id) {
            $this->db->where('id !=', $exclude_id);
        }
        return $this->db->get()->row();
    }

    /**
     * keep only ids that belong to the company (used to validate
     * posted product references for bundles / price lists)
     * @access public
     * @return array
     * @param int
     * @param array
     */
    public function filterIdsByCompany($company_id, array $ids) {
        $ids = array_filter(array_map('intval', $ids));
        if (empty($ids)) {
            return array();
        }
        $this->db->select('id');
        $this->db->from('tbl_products_services');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $this->db->where_in('id', $ids);
        $rows = $this->db->get()->result();
        $valid = array();
        foreach ($rows as $row) {
            $valid[] = (int)$row->id;
        }
        return $valid;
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
     * insert product header
     * @access public
     * @return int new id
     * @param array
     */
    public function insertProduct($data) {
        $this->db->insert('tbl_products_services', $data);
        return $this->db->insert_id();
    }

    /**
     * update product header
     * @access public
     * @return void
     * @param array
     * @param int
     * @param int
     */
    public function updateProduct($data, $id, $company_id = null) {
        $this->db->where('id', $id);
        if ($company_id) {
            $this->db->where('company_id', $company_id);
        }
        $this->db->update('tbl_products_services', $data);
    }

    /**
     * soft delete product + variants + bundle lines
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
        $this->db->update('tbl_products_services', array(
            'del_status' => 'Deleted',
            'updated_date' => date('Y-m-d H:i:s'),
        ));

        $this->db->where('product_service_id', $id);
        if ($company_id) {
            $this->db->where('company_id', $company_id);
        }
        $this->db->update('tbl_product_variants', array('del_status' => 'Deleted'));

        $this->db->where('bundle_id', $id);
        $this->db->update('tbl_bundle_items', array('del_status' => 'Deleted'));

        $this->db->where('product_service_id', $id);
        if ($company_id) {
            $this->db->where('company_id', $company_id);
        }
        $this->db->update('tbl_price_list_items', array('del_status' => 'Deleted'));
    }

    /**
     * replace variants of a product
     * @access public
     * @return void
     * @param int
     * @param array
     * @param int
     */
    public function syncVariants($product_id, $variants, $company_id, $user_id) {
        $this->db->where('product_service_id', $product_id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_product_variants', array('del_status' => 'Deleted', 'updated_date' => date('Y-m-d H:i:s')));

        if (!empty($variants)) {
            foreach ($variants as $v) {
                if (empty($v['variant_name']) && empty($v['sku'])) {
                    continue;
                }
                $this->db->insert('tbl_product_variants', array(
                    'product_service_id' => $product_id,
                    'variant_name' => isset($v['variant_name']) ? $v['variant_name'] : '',
                    'sku' => !empty($v['sku']) ? $v['sku'] : null,
                    'barcode' => !empty($v['barcode']) ? $v['barcode'] : null,
                    'price' => isset($v['price']) ? (float)$v['price'] : 0,
                    'cost_price' => isset($v['cost_price']) ? (float)$v['cost_price'] : 0,
                    'status' => isset($v['status']) ? $v['status'] : 'Active',
                    'company_id' => $company_id,
                    'created_by' => $user_id,
                    'created_date' => date('Y-m-d H:i:s'),
                    'updated_date' => date('Y-m-d H:i:s'),
                    'del_status' => 'Live',
                ));
            }
        }
    }

    /**
     * replace bundle components of a product
     * @access public
     * @return void
     * @param int
     * @param array
     * @param int
     */
    public function syncBundleItems($bundle_id, $items, $company_id) {
        $this->db->where('bundle_id', $bundle_id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_bundle_items', array('del_status' => 'Deleted'));

        if (!empty($items)) {
            foreach ($items as $item) {
                if (empty($item['item_id'])) {
                    continue;
                }
                $this->db->insert('tbl_bundle_items', array(
                    'bundle_id' => $bundle_id,
                    'item_id' => (int)$item['item_id'],
                    'qty' => isset($item['qty']) ? (float)$item['qty'] : 1,
                    'company_id' => $company_id,
                    'del_status' => 'Live',
                ));
            }
        }
    }

    /**
     * get variants of a product
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getVariantsByProductId($product_id, $company_id = null) {
        $this->db->select('*');
        $this->db->from('tbl_product_variants');
        $this->db->where('product_service_id', $product_id);
        if ($company_id) {
            $this->db->where('company_id', $company_id);
        }
        $this->db->where('del_status', 'Live');
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * get bundle components of a product (with component names)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getBundleItems($bundle_id, $company_id = null) {
        $this->db->select('bi.*, ps.name as item_name, ps.sku as item_sku, ps.type as item_type');
        $this->db->from('tbl_bundle_items bi');
        $this->db->join('tbl_products_services ps', 'ps.id = bi.item_id', 'left');
        $this->db->where('bi.bundle_id', $bundle_id);
        if ($company_id) {
            $this->db->where('bi.company_id', $company_id);
        }
        $this->db->where('bi.del_status', 'Live');
        $this->db->order_by('bi.id', 'ASC');
        return $this->db->get()->result();
    }
}
