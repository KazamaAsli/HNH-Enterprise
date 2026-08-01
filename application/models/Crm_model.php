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
  # This is Crm_model Model (Phase 3 - CRM Foundation)
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Crm_model extends CI_Model {

    /* ============================================================
       LEADS
    ============================================================ */

    /**
     * get all leads by company (with filters/search)
     * @access public
     * @return object
     * @param int
     * @param array
     */
    public function getLeadsByCompanyId($company_id, $filters = array()) {
        // NOTE: keep the tbl_users join purely as a fallback name source.
        // `owner` (free text) is the primary business owner since Phase 3.1.
        $this->db->select('l.*, u.full_name as owner_user_name, sp.full_name as sales_pic_name, p.name as interest_product_name, s.name as interest_service_name');
        $this->db->from('tbl_crm_leads l');
        $this->db->join('tbl_users u', 'u.id = l.owner_id', 'left');
        $this->db->join('tbl_users sp', 'sp.id = l.sales_pic_id', 'left');
        $this->db->join('tbl_products_services p', 'p.id = l.interest_product_id', 'left');
        $this->db->join('tbl_products_services s', 's.id = l.interest_service_id', 'left');
        $this->db->where('l.company_id', $company_id);
        $this->db->where('l.del_status', 'Live');

        // filters
        if (isset($filters['status']) && $filters['status'] != '') {
            $this->db->where('l.status', $filters['status']);
        }
        if (isset($filters['sales_pic_id']) && $filters['sales_pic_id'] != '') {
            $this->db->where('l.sales_pic_id', $filters['sales_pic_id']);
        }
        if (isset($filters['interest_product_id']) && $filters['interest_product_id'] != '') {
            $this->db->where('l.interest_product_id', $filters['interest_product_id']);
        }
        if (isset($filters['period']) && $filters['period'] != '') {
            if ($filters['period'] == 'today') {
                $this->db->where('DATE(l.created_date)', date('Y-m-d'));
            } elseif ($filters['period'] == 'week') {
                $this->db->where('l.created_date >=', date('Y-m-d', strtotime('monday this week')));
                $this->db->where('l.created_date <=', date('Y-m-d', strtotime('sunday this week')) . ' 23:59:59');
            } elseif ($filters['period'] == 'month') {
                $this->db->where('l.created_date >=', date('Y-m-01'));
            }
        }
        if (isset($filters['search']) && $filters['search'] != '') {
            $term = $filters['search'];
            $this->db->group_start();
            $this->db->like('l.company_name', $term);
            $this->db->or_like('l.whatsapp', $term);
            $this->db->or_like('l.pic', $term);
            $this->db->or_like('l.owner', $term);
            $this->db->or_like('u.full_name', $term);
            $this->db->or_like('sp.full_name', $term);
            $this->db->or_like('p.name', $term);
            $this->db->or_like('s.name', $term);
            $this->db->group_end();
        }

        $this->db->order_by('l.id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * get distinct business owner names (free text) for datalist suggestions
     * @access public
     * @return array
     * @param int
     */
    public function getOwnerSuggestions($company_id) {
        $names = array();
        $this->db->distinct();
        $this->db->select('owner');
        $this->db->from('tbl_crm_leads');
        $this->db->where('company_id', $company_id);
        $this->db->where('owner IS NOT NULL', NULL, FALSE);
        $this->db->where('owner !=', '');
        $rows = $this->db->get()->result();
        foreach ($rows as $r) {
            if ($r->owner) {
                $names[] = $r->owner;
            }
        }
        $this->db->distinct();
        $this->db->select('owner');
        $this->db->from('tbl_crm_companies');
        $this->db->where('company_id', $company_id);
        $this->db->where('owner IS NOT NULL', NULL, FALSE);
        $this->db->where('owner !=', '');
        $rows = $this->db->get()->result();
        foreach ($rows as $r) {
            if ($r->owner) {
                $names[] = $r->owner;
            }
        }
        return array_values(array_unique($names));
    }

    /**
     * get distinct business PIC names (free text) for datalist suggestions
     * (lead PIC, contacts, activity PICs, follow-up PICs)
     * @access public
     * @return array
     * @param int
     */
    public function getPicSuggestions($company_id) {
        $names = array();
        $this->db->distinct();
        $this->db->select('pic');
        $this->db->from('tbl_crm_leads');
        $this->db->where('company_id', $company_id);
        $this->db->where('pic IS NOT NULL', NULL, FALSE);
        $this->db->where('pic !=', '');
        $rows = $this->db->get()->result();
        foreach ($rows as $r) {
            if ($r->pic) {
                $names[] = $r->pic;
            }
        }
        $this->db->distinct();
        $this->db->select('name');
        $this->db->from('tbl_crm_contacts');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $rows = $this->db->get()->result();
        foreach ($rows as $r) {
            if ($r->name) {
                $names[] = $r->name;
            }
        }
        $this->db->distinct();
        $this->db->select('pic_name');
        $this->db->from('tbl_crm_activities');
        $this->db->where('company_id', $company_id);
        $this->db->where('pic_name IS NOT NULL', NULL, FALSE);
        $this->db->where('pic_name !=', '');
        $rows = $this->db->get()->result();
        foreach ($rows as $r) {
            if ($r->pic_name) {
                $names[] = $r->pic_name;
            }
        }
        $this->db->distinct();
        $this->db->select('pic_name');
        $this->db->from('tbl_crm_follow_ups');
        $this->db->where('company_id', $company_id);
        $this->db->where('pic_name IS NOT NULL', NULL, FALSE);
        $this->db->where('pic_name !=', '');
        $rows = $this->db->get()->result();
        foreach ($rows as $r) {
            if ($r->pic_name) {
                $names[] = $r->pic_name;
            }
        }
        return array_values(array_unique($names));
    }

    /**
     * get lead by id (company scoped)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getLeadById($id, $company_id = null) {
        $this->db->select('l.*, u.full_name as owner_user_name, sp.full_name as sales_pic_name');
        $this->db->from('tbl_crm_leads l');
        $this->db->join('tbl_users u', 'u.id = l.owner_id', 'left');
        $this->db->join('tbl_users sp', 'sp.id = l.sales_pic_id', 'left');
        $this->db->where('l.id', $id);
        if ($company_id) {
            $this->db->where('l.company_id', $company_id);
        }
        $this->db->where('l.del_status', 'Live');
        return $this->db->get()->row();
    }

    /**
     * generate next lead number (LD-YYYY-XXXX)
     * @access public
     * @return string
     * @param int
     */
    public function getNextLeadNumber($company_id) {
        $year = date('Y');
        // count all leads (including soft-deleted) so numbers are never reused
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_crm_leads');
        $this->db->where('company_id', $company_id);
        $row = $this->db->get()->row();
        $next = ($row && $row->total) ? ($row->total + 1) : 1;
        return 'LD-' . $year . '-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    /**
     * change lead status + auto timeline
     * @access public
     * @return void
     * @param int
     * @param string
     * @param int
     */
    public function changeLeadStatus($id, $new_status, $company_id) {
        $lead = $this->getLeadById($id, $company_id);
        if (!$lead) {
            return;
        }
        $old_status = $lead->status;
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_crm_leads', array(
            'status' => $new_status,
            'updated_date' => date('Y-m-d H:i:s')
        ));

        // auto timeline entry on status change
        $description = ($old_status == $new_status)
            ? lang('lead_status_set_to') . ' ' . $new_status
            : $old_status . ' → ' . $new_status;
        $this->insertTimeline($id, 'Status Changed', lang('status_changed'), $description, $company_id);
    }

    /**
     * insert lead
     * @access public
     * @return int
     * @param array
     */
    public function insertLead($data) {
        $this->db->insert('tbl_crm_leads', $data);
        return $this->db->insert_id();
    }

    /**
     * update lead
     * @access public
     * @return void
     * @param array
     * @param int
     */
    public function updateLead($data, $id) {
        $this->db->where('id', $id);
        $this->db->update('tbl_crm_leads', $data);
    }

    /**
     * soft delete lead
     * @access public
     * @return void
     * @param int
     */
    public function deleteLead($id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_crm_leads', array('del_status' => 'Deleted'));
    }

    /* ============================================================
       COMPANIES (CRM)
    ============================================================ */

    /**
     * get all CRM companies by company scope
     * @access public
     * @return object
     * @param int
     */
    public function getCrmCompaniesByCompanyId($company_id) {
        $this->db->select('c.*, u.full_name as owner_user_name');
        $this->db->from('tbl_crm_companies c');
        $this->db->join('tbl_users u', 'u.id = c.owner_id', 'left');
        $this->db->where('c.company_id', $company_id);
        $this->db->where('c.del_status', 'Live');
        $this->db->order_by('c.name', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * get CRM company by id (company scoped)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getCrmCompanyById($id, $company_id = null) {
        $this->db->select('c.*, u.full_name as owner_user_name');
        $this->db->from('tbl_crm_companies c');
        $this->db->join('tbl_users u', 'u.id = c.owner_id', 'left');
        $this->db->where('c.id', $id);
        if ($company_id) {
            $this->db->where('c.company_id', $company_id);
        }
        $this->db->where('c.del_status', 'Live');
        return $this->db->get()->row();
    }

    public function insertCrmCompany($data) {
        $this->db->insert('tbl_crm_companies', $data);
        return $this->db->insert_id();
    }

    public function updateCrmCompany($data, $id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_crm_companies', $data);
    }

    public function deleteCrmCompany($id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_crm_companies', array('del_status' => 'Deleted'));
    }

    /* ============================================================
       CONTACTS
    ============================================================ */

    /**
     * get all contacts by company scope (optional lead/company filter)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getContactsByCompanyId($company_id, $lead_id = '') {
        $this->db->select('c.*, l.lead_number, l.company_name as lead_company, cc.name as crm_company_name');
        $this->db->from('tbl_crm_contacts c');
        $this->db->join('tbl_crm_leads l', 'l.id = c.lead_id', 'left');
        $this->db->join('tbl_crm_companies cc', 'cc.id = c.crm_company_id', 'left');
        $this->db->where('c.company_id', $company_id);
        $this->db->where('c.del_status', 'Live');
        if ($lead_id != '') {
            $this->db->where('c.lead_id', $lead_id);
        }
        $this->db->order_by('c.name', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * get contact by id (company scoped)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getContactById($id, $company_id = null) {
        $this->db->select('*');
        $this->db->from('tbl_crm_contacts');
        $this->db->where('id', $id);
        if ($company_id) {
            $this->db->where('company_id', $company_id);
        }
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    public function insertContact($data) {
        $this->db->insert('tbl_crm_contacts', $data);
        return $this->db->insert_id();
    }

    public function updateContact($data, $id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_crm_contacts', $data);
    }

    public function deleteContact($id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_crm_contacts', array('del_status' => 'Deleted'));
    }

    /* ============================================================
       ACTIVITIES
    ============================================================ */

    /**
     * get activities by company scope (optional lead filter)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getActivitiesByCompanyId($company_id, $lead_id = '') {
        // pic_name (free text) is the primary business PIC since Phase 3.1;
        // the tbl_users join is kept as a fallback name source for old data.
        $this->db->select('a.*, l.lead_number, l.company_name, u.full_name as pic_user_name');
        $this->db->from('tbl_crm_activities a');
        $this->db->join('tbl_crm_leads l', 'l.id = a.lead_id', 'left');
        $this->db->join('tbl_users u', 'u.id = a.pic_id', 'left');
        $this->db->where('a.company_id', $company_id);
        $this->db->where('a.del_status', 'Live');
        if ($lead_id != '') {
            $this->db->where('a.lead_id', $lead_id);
        }
        $this->db->order_by('a.id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * get activity by id (company scoped)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getActivityById($id, $company_id = null) {
        $this->db->select('a.*, u.full_name as pic_user_name');
        $this->db->from('tbl_crm_activities a');
        $this->db->join('tbl_users u', 'u.id = a.pic_id', 'left');
        $this->db->where('a.id', $id);
        if ($company_id) {
            $this->db->where('a.company_id', $company_id);
        }
        $this->db->where('a.del_status', 'Live');
        return $this->db->get()->row();
    }

    public function insertActivity($data, $company_id) {
        $this->db->insert('tbl_crm_activities', $data);
        $activity_id = $this->db->insert_id();
        // auto timeline
        $this->insertTimeline(
            $data['lead_id'],
            'Activity',
            lang('activity') . ': ' . $data['activity_type'],
            isset($data['subject']) ? $data['subject'] : '',
            $company_id
        );
        return $activity_id;
    }

    public function updateActivity($data, $id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_crm_activities', $data);
    }

    public function deleteActivity($id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_crm_activities', array('del_status' => 'Deleted'));
    }

    /* ============================================================
       FOLLOW UPS
    ============================================================ */

    /**
     * get follow ups by company scope (optional lead filter)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getFollowUpsByCompanyId($company_id, $lead_id = '') {
        $this->db->select('f.*, l.lead_number, l.company_name, u.full_name as pic_user_name');
        $this->db->from('tbl_crm_follow_ups f');
        $this->db->join('tbl_crm_leads l', 'l.id = f.lead_id', 'left');
        $this->db->join('tbl_users u', 'u.id = f.pic_id', 'left');
        $this->db->where('f.company_id', $company_id);
        $this->db->where('f.del_status', 'Live');
        if ($lead_id != '') {
            $this->db->where('f.lead_id', $lead_id);
        }
        $this->db->order_by('f.id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * get follow up by id (company scoped)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getFollowUpById($id, $company_id = null) {
        $this->db->select('f.*, u.full_name as pic_user_name');
        $this->db->from('tbl_crm_follow_ups f');
        $this->db->join('tbl_users u', 'u.id = f.pic_id', 'left');
        $this->db->where('f.id', $id);
        if ($company_id) {
            $this->db->where('f.company_id', $company_id);
        }
        $this->db->where('f.del_status', 'Live');
        return $this->db->get()->row();
    }

    public function insertFollowUp($data, $company_id) {
        $this->db->insert('tbl_crm_follow_ups', $data);
        $follow_up_id = $this->db->insert_id();
        // auto timeline
        $this->insertTimeline(
            $data['lead_id'],
            'Follow Up',
            lang('follow_up') . ' - ' . $data['follow_up_date'],
            isset($data['notes']) ? $data['notes'] : '',
            $company_id
        );
        return $follow_up_id;
    }

    public function updateFollowUp($data, $id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_crm_follow_ups', $data);
    }

    public function deleteFollowUp($id, $company_id) {
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->update('tbl_crm_follow_ups', array('del_status' => 'Deleted'));
    }

    /* ============================================================
       TIMELINE
    ============================================================ */

    /**
     * insert timeline entry
     * @access public
     * @return int
     * @param int
     * @param string
     * @param string
     * @param string
     * @param int
     */
    public function insertTimeline($lead_id, $event_type, $title, $description, $company_id) {
        $data = array(
            'lead_id' => $lead_id,
            'event_type' => $event_type,
            'title' => $title,
            'description' => $description,
            'event_date' => date('Y-m-d H:i:s'),
            'company_id' => $company_id,
            'created_by' => $this->session->userdata('user_id'),
            'del_status' => 'Live'
        );
        $this->db->insert('tbl_crm_timeline', $data);
        return $this->db->insert_id();
    }

    /**
     * get timeline for a lead (company scoped)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getTimelineByLeadId($lead_id, $company_id) {
        $this->db->select('t.*, u.full_name as created_by_name');
        $this->db->from('tbl_crm_timeline t');
        $this->db->join('tbl_users u', 'u.id = t.created_by', 'left');
        $this->db->where('t.lead_id', $lead_id);
        $this->db->where('t.company_id', $company_id);
        $this->db->where('t.del_status', 'Live');
        $this->db->order_by('t.id', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * get all timeline by company scope (optional lead filter)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getTimelineByCompanyId($company_id, $lead_id = '') {
        $this->db->select('t.*, l.lead_number, l.company_name, u.full_name as created_by_name');
        $this->db->from('tbl_crm_timeline t');
        $this->db->join('tbl_crm_leads l', 'l.id = t.lead_id', 'left');
        $this->db->join('tbl_users u', 'u.id = t.created_by', 'left');
        $this->db->where('t.company_id', $company_id);
        $this->db->where('t.del_status', 'Live');
        if ($lead_id != '') {
            $this->db->where('t.lead_id', $lead_id);
        }
        $this->db->order_by('t.id', 'DESC');
        return $this->db->get()->result();
    }

    /* ============================================================
       DASHBOARD STATS
    ============================================================ */

    /**
     * get CRM dashboard stats
     * @access public
     * @return array
     * @param int
     */
    public function getDashboardStats($company_id) {
        $stats = array();

        // total leads (Live)
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_crm_leads');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $row = $this->db->get()->row();
        $stats['total_leads'] = ($row && $row->total) ? $row->total : 0;

        // new leads (status New)
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_crm_leads');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $this->db->where('status', 'New');
        $row = $this->db->get()->row();
        $stats['new_leads'] = ($row && $row->total) ? $row->total : 0;

        // won
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_crm_leads');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $this->db->where('status', 'Won');
        $row = $this->db->get()->row();
        $stats['won'] = ($row && $row->total) ? $row->total : 0;

        // lost
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_crm_leads');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $this->db->where('status', 'Lost');
        $row = $this->db->get()->row();
        $stats['lost'] = ($row && $row->total) ? $row->total : 0;

        // conversion rate: Won / (Won + Lost) * 100
        $closed = $stats['won'] + $stats['lost'];
        $stats['conversion_rate'] = ($closed > 0) ? round(($stats['won'] / $closed) * 100, 1) : 0;

        // follow ups today
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_crm_follow_ups');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $this->db->where('follow_up_date', date('Y-m-d'));
        $row = $this->db->get()->row();
        $stats['follow_up_today'] = ($row && $row->total) ? $row->total : 0;

        // meetings today (activity type = Meeting)
        $this->db->select('COUNT(*) as total');
        $this->db->from('tbl_crm_activities');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $this->db->where('activity_type', 'Meeting');
        $this->db->where('activity_date', date('Y-m-d'));
        $row = $this->db->get()->row();
        $stats['meeting_today'] = ($row && $row->total) ? $row->total : 0;

        return $stats;
    }

    /**
     * get recent leads for dashboard (limit)
     * @access public
     * @return object
     * @param int
     * @param int
     */
    public function getRecentLeads($company_id, $limit = 5) {
        $this->db->select('l.*, u.full_name as sales_pic_name');
        $this->db->from('tbl_crm_leads l');
        $this->db->join('tbl_users u', 'u.id = l.sales_pic_id', 'left');
        $this->db->where('l.company_id', $company_id);
        $this->db->where('l.del_status', 'Live');
        $this->db->order_by('l.id', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }
}
