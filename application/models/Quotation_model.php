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
  # This is Quotation_model Model (Phase 4.3 - Quotation Management)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Quotation_model extends CI_Model {

    /**
     * generate next quotation number (QTN-YYYYMM-000001)
     * counts ALL quotations (including soft-deleted) so numbers are never reused
     * @access public
     * @return string
     * @param int
     */
    public function getNextQuotationNumber($company_id) {
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_quotations');
        $this->db->where('company_id', $company_id);
        $row = $this->db->get()->row();
        $next = ($row && $row->total) ? ($row->total + 1) : 1;
        return 'QTN-' . date('Ym') . '-' . str_pad($next, 6, '0', STR_PAD_LEFT);
    }

    /**
     * get quotations by company scope (optional filters)
     * joins customer name for display
     * @access public
     * @return object
     * @param int
     * @param array
     */
    public function getQuotationsByCompanyId($company_id, $filters = array()) {
        $this->db->select('tbl_quotations.*, tbl_customers_master.company_name as customer_name, tbl_customers_master.customer_code');
        $this->db->from('tbl_quotations');
        $this->db->join('tbl_customers_master', 'tbl_customers_master.id = tbl_quotations.customer_id', 'left');
        $this->db->where('tbl_quotations.company_id', $company_id);
        $this->db->where('tbl_quotations.del_status', 'Live');

        if (isset($filters['status']) && $filters['status'] != '') {
            $this->db->where('tbl_quotations.status', $filters['status']);
        }
        if (isset($filters['customer_id']) && $filters['customer_id'] != '') {
            $this->db->where('tbl_quotations.customer_id', $filters['customer_id']);
        }
        if (isset($filters['date_from']) && $filters['date_from'] != '') {
            $this->db->where('tbl_quotations.quotation_date >=', $filters['date_from']);
        }
        if (isset($filters['date_to']) && $filters['date_to'] != '') {
            $this->db->where('tbl_quotations.quotation_date <=', $filters['date_to']);
        }
        if (isset($filters['search']) && $filters['search'] != '') {
            $term = $filters['search'];
            $this->db->group_start();
            $this->db->like('tbl_quotations.quotation_no', $term);
            $this->db->or_like('tbl_customers_master.company_name', $term);
            $this->db->or_like('tbl_customers_master.customer_code', $term);
            $this->db->or_like('tbl_quotations.pic', $term);
            $this->db->group_end();
        }

        $this->db->order_by('tbl_quotations.id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * get quotation header by id (company scoped)
     * joins customer info
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getQuotationById($id, $company_id = null) {
        $this->db->select('tbl_quotations.*, tbl_customers_master.company_name as customer_name, tbl_customers_master.customer_code, tbl_customers_master.address, tbl_customers_master.phone, tbl_customers_master.whatsapp, tbl_customers_master.email, tbl_customers_master.contact_person as customer_pic, tbl_customers_master.city');
        $this->db->from('tbl_quotations');
        $this->db->join('tbl_customers_master', 'tbl_customers_master.id = tbl_quotations.customer_id', 'left');
        $this->db->where('tbl_quotations.id', $id);
        if ($company_id) {
            $this->db->where('tbl_quotations.company_id', $company_id);
        }
        $this->db->where('tbl_quotations.del_status', 'Live');
        return $this->db->get()->row();
    }

    /**
     * get quotation line items by quotation id
     * joins product/service name for reference
     * @access public
     * @return object
     * @param int
     */
    public function getQuotationItemsByQuotationId($quotation_id) {
        $this->db->select('tbl_quotation_items.*, tbl_products_services.name as product_name');
        $this->db->from('tbl_quotation_items');
        $this->db->join('tbl_products_services', 'tbl_products_services.id = tbl_quotation_items.product_service_id', 'left');
        $this->db->where('tbl_quotation_items.quotation_id', $quotation_id);
        $this->db->where('tbl_quotation_items.del_status', 'Live');
        $this->db->order_by('tbl_quotation_items.id', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * insert quotation header
     * @access public
     * @return int (insert id)
     * @param array
     */
    public function insertQuotation($data) {
        $this->db->insert('tbl_quotations', $data);
        return $this->db->insert_id();
    }

    /**
     * insert quotation line item
     * @access public
     * @return void
     * @param array
     */
    public function insertQuotationItem($data) {
        $this->db->insert('tbl_quotation_items', $data);
    }

    /**
     * update quotation header (company scoped)
     * @access public
     * @return void
     * @param array
     * @param int
     * @param int
     */
    public function updateQuotation($data, $id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_quotations', $data);
    }

    /**
     * soft-delete existing items of a quotation before re-inserting
     * (avoids hard-deleting rows so audit trail stays intact)
     * @access public
     * @return void
     * @param int
     */
    public function softDeleteItems($quotation_id) {
        $this->db->where('quotation_id', $quotation_id);
        $this->db->update('tbl_quotation_items', array('del_status' => 'Deleted'));
    }

    /**
     * delete quotation (soft delete header + items)
     * @access public
     * @return void
     * @param int
     * @param int
     */
    public function deleteQuotation($id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_quotations', array('del_status' => 'Deleted'));

        $this->db->where('quotation_id', $id);
        $this->db->update('tbl_quotation_items', array('del_status' => 'Deleted'));
    }

    /**
     * duplicate a quotation (header + live items) under a brand-new number.
     * The copy is always a fresh Draft with today's dates; only the
     * customer, PIC, validity, notes and line items are carried over.
     * @access public
     * @return int (new quotation id)
     * @param int
     * @param int
     * @param int
     */
    public function duplicateQuotation($id, $company_id, $created_by) {
        $source = $this->getQuotationById($id, $company_id);
        if (!$source) {
            return false;
        }

        $new_no = $this->getNextQuotationNumber($company_id);
        $data = array();
        $data['quotation_no'] = $new_no;
        $data['quotation_date'] = date('Y-m-d');
        $data['customer_id'] = $source->customer_id;
        $data['pic'] = $source->pic;
        $data['valid_until'] = $source->valid_until;
        $data['status'] = 'Draft';
        $data['notes'] = $source->notes;
        $data['notes_customer'] = $source->notes_customer;
        $data['subtotal'] = $source->subtotal;
        $data['total_discount'] = $source->total_discount;
        $data['ppn_percent'] = $source->ppn_percent;
        $data['tax_amount'] = $source->tax_amount;
        $data['grand_total'] = $source->grand_total;
        $data['company_id'] = $company_id;
        $data['created_by'] = $created_by;
        $data['created_date'] = date('Y-m-d H:i:s');
        $data['updated_date'] = date('Y-m-d H:i:s');
        $data['del_status'] = 'Live';

        $new_id = $this->insertQuotation($data);

        $items = $this->getQuotationItemsByQuotationId($id);
        foreach ($items as $li) {
            $this->insertQuotationItem(array(
                'quotation_id' => $new_id,
                'product_service_id' => $li->product_service_id,
                'item_name' => $li->item_name,
                'description' => $li->description,
                'qty' => $li->qty,
                'price' => $li->price,
                'discount' => $li->discount,
                'subtotal' => $li->subtotal,
                'del_status' => 'Live',
            ));
        }
        return $new_id;
    }
}
