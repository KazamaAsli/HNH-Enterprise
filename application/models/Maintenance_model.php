<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.8: TRAINING & MAINTENANCE - MAINTENANCE
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Maintenance_model extends CI_Model {

    const TICKET_STATUS_OPEN = 'Open';
    const TICKET_STATUS_IN_PROGRESS = 'In Progress';
    const TICKET_STATUS_RESOLVED = 'Resolved';
    const TICKET_STATUS_CLOSED = 'Closed';

    const WARRANTY_STATUS_ACTIVE = 'Active';
    const WARRANTY_STATUS_EXPIRED = 'Expired';
    const WARRANTY_STATUS_CLAIMED = 'Claimed';

    /* ============================================================
       SUPPORT TICKETS
    ============================================================ */

    public function getTicketsByCompanyId($company_id, $filters = array()) {
        $this->db->select('t.*, req.full_name as requester_name, asg.full_name as assignee_name, c.company_name as customer_name');
        $this->db->from('tbl_support_tickets t');
        $this->db->join('tbl_users req', 'req.id = t.requester_id', 'left');
        $this->db->join('tbl_users asg', 'asg.id = t.assignee_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = t.customer_id', 'left');
        $this->db->where('t.company_id', $company_id);
        $this->db->where('t.del_status', 'Live');

        if (!empty($filters['status'])) {
            $this->db->where('t.status', $filters['status']);
        }
        if (!empty($filters['priority'])) {
            $this->db->where('t.priority', $filters['priority']);
        }
        if (!empty($filters['search'])) {
            $term = $filters['search'];
            $this->db->group_start();
            $this->db->like('t.ticket_no', $term);
            $this->db->or_like('t.subject', $term);
            $this->db->or_like('c.company_name', $term);
            $this->db->or_like('asg.full_name', $term);
            $this->db->group_end();
        }
        $this->db->order_by('t.id', 'DESC');
        return $this->db->get()->result();
    }

    public function getTicketById($id, $company_id) {
        $this->db->select('t.*, req.full_name as requester_name, asg.full_name as assignee_name, c.company_name as customer_name, c.email as customer_email, s.sla_name, s.response_hours, s.resolution_hours');
        $this->db->from('tbl_support_tickets t');
        $this->db->join('tbl_users req', 'req.id = t.requester_id', 'left');
        $this->db->join('tbl_users asg', 'asg.id = t.assignee_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = t.customer_id', 'left');
        $this->db->join('tbl_sla_terms s', 's.id = t.sla_term_id', 'left');
        $this->db->where('t.id', $id);
        $this->db->where('t.company_id', $company_id);
        $this->db->where('t.del_status', 'Live');
        return $this->db->get()->row();
    }

    /** Reserve TCK-YYYYMM-000001 atomically inside the caller transaction. */
    private function reserveNextTicketNumber($company_id) {
        $period = date('Ym');
        $now = date('Y-m-d H:i:s');
        $this->db->query(
            'INSERT IGNORE INTO tbl_ticket_sequences (company_id, period, last_number, updated_date) VALUES (?, ?, 0, ?)',
            array($company_id, $period, $now)
        );
        $sequence = $this->db->query(
            'SELECT last_number FROM tbl_ticket_sequences WHERE company_id = ? AND period = ? FOR UPDATE',
            array($company_id, $period)
        )->row();
        if (!$sequence) {
            return false;
        }
        $next = ((int)$sequence->last_number) + 1;
        $this->db->where('company_id', $company_id);
        $this->db->where('period', $period);
        $this->db->update('tbl_ticket_sequences', array(
            'last_number' => $next,
            'updated_date' => $now,
        ));
        return 'TCK-' . $period . '-' . str_pad($next, 6, '0', STR_PAD_LEFT);
    }

    /** @return array {success, id, error} */
    public function createTicket($data, $company_id, $user_id) {
        $this->db->trans_begin();
        $ticket_no = $this->reserveNextTicketNumber($company_id);
        if (!$ticket_no) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'number_generation_failed');
        }
        $now = date('Y-m-d H:i:s');
        $this->db->insert('tbl_support_tickets', array(
            'ticket_no' => $ticket_no,
            'subject' => $data['subject'],
            'description' => $data['description'],
            'resolution' => isset($data['resolution']) ? $data['resolution'] : null,
            'priority' => $data['priority'],
            'status' => self::TICKET_STATUS_OPEN,
            'requester_id' => $data['requester_id'],
            'assignee_id' => $data['assignee_id'],
            'customer_id' => $data['customer_id'],
            'project_id' => $data['project_id'],
            'warranty_id' => $data['warranty_id'],
            'sla_term_id' => $data['sla_term_id'],
            'sla_response_due' => $data['sla_response_due'],
            'sla_resolution_due' => $data['sla_resolution_due'],
            'resolved_date' => null,
            'closed_date' => null,
            'company_id' => $company_id,
            'created_by' => $user_id,
            'updated_by' => $user_id,
            'created_date' => $now,
            'updated_date' => $now,
            'del_status' => 'Live',
        ));
        $id = $this->db->insert_id();
        if (!$id) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'insert_failed');
        }
        $this->insertTicketLog($id, 'Ticket created', $data['subject'], $user_id, $company_id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true, 'id' => $id, 'ticket_no' => $ticket_no);
    }

    public function updateTicket($data, $id, $company_id, $user_id) {
        $this->db->trans_begin();
        $ticket = $this->getTicketById($id, $company_id);
        if (!$ticket) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'ticket_not_found');
        }
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_support_tickets', array(
            'subject' => $data['subject'],
            'description' => $data['description'],
            'resolution' => isset($data['resolution']) ? $data['resolution'] : null,
            'priority' => $data['priority'],
            'requester_id' => $data['requester_id'],
            'assignee_id' => $data['assignee_id'],
            'customer_id' => $data['customer_id'],
            'project_id' => $data['project_id'],
            'warranty_id' => $data['warranty_id'],
            'sla_term_id' => $data['sla_term_id'],
            'sla_response_due' => $data['sla_response_due'],
            'sla_resolution_due' => $data['sla_resolution_due'],
            'updated_by' => $user_id,
            'updated_date' => $now,
        ));
        $this->insertTicketLog($id, 'Ticket updated', $data['subject'], $user_id, $company_id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true);
    }

    public function changeTicketStatus($id, $company_id, $status, $user_id) {
        $this->db->trans_begin();
        $ticket = $this->getTicketById($id, $company_id);
        if (!$ticket) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'ticket_not_found');
        }
        $now = date('Y-m-d H:i:s');
        $update = array('status' => $status, 'updated_by' => $user_id, 'updated_date' => $now);
        if ($status === self::TICKET_STATUS_RESOLVED) {
            $update['resolved_date'] = date('Y-m-d H:i:s');
        }
        if ($status === self::TICKET_STATUS_CLOSED) {
            $update['closed_date'] = date('Y-m-d H:i:s');
        }
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_support_tickets', $update);
        $this->insertTicketLog($id, 'Status changed', $ticket->status . ' -> ' . $status, $user_id, $company_id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true);
    }

    public function deleteTicket($id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_support_tickets', array(
            'del_status' => 'Deleted',
            'updated_by' => $user_id,
            'updated_date' => $now,
        ));
        return array('success' => true);
    }

    /* ============================================================
       TICKET LOGS (HISTORY)
    ============================================================ */

    public function insertTicketLog($ticket_id, $action, $notes, $changed_by, $company_id) {
        $this->db->insert('tbl_ticket_logs', array(
            'ticket_id' => $ticket_id,
            'action' => $action,
            'notes' => $notes,
            'changed_by' => $changed_by,
            'changed_date' => date('Y-m-d H:i:s'),
            'company_id' => $company_id,
        ));
    }

    public function getTicketLogs($ticket_id) {
        $this->db->select('l.*, u.full_name as changed_by_name');
        $this->db->from('tbl_ticket_logs l');
        $this->db->join('tbl_users u', 'u.id = l.changed_by', 'left');
        $this->db->where('l.ticket_id', $ticket_id);
        $this->db->order_by('l.id', 'DESC');
        return $this->db->get()->result();
    }

    /* ============================================================
       SLA TERMS
    ============================================================ */

    public function getSlaTerms($company_id) {
        $this->db->from('tbl_sla_terms');
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result();
    }

    public function getSlaTermById($id, $company_id) {
        $this->db->from('tbl_sla_terms');
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    public function insertSlaTerm($data, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->insert('tbl_sla_terms', array(
            'sla_name' => $data['sla_name'],
            'response_hours' => $data['response_hours'],
            'resolution_hours' => $data['resolution_hours'],
            'company_id' => $company_id,
            'del_status' => 'Live',
        ));
        return array('success' => $this->db->affected_rows() > 0);
    }

    public function updateSlaTerm($data, $id, $company_id) {
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_sla_terms', array(
            'sla_name' => $data['sla_name'],
            'response_hours' => $data['response_hours'],
            'resolution_hours' => $data['resolution_hours'],
        ));
        return array('success' => true);
    }

    public function deleteSlaTerm($id, $company_id) {
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_sla_terms', array('del_status' => 'Deleted'));
        return array('success' => true);
    }

    /* ============================================================
       WARRANTIES
    ============================================================ */

    public function getWarrantiesByCompanyId($company_id, $filters = array()) {
        $this->db->select('w.*, p.name as product_service_name, c.company_name as customer_name');
        $this->db->from('tbl_warranties w');
        $this->db->join('tbl_products_services p', 'p.id = w.product_service_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = w.customer_id', 'left');
        $this->db->where('w.company_id', $company_id);
        $this->db->where('w.del_status', 'Live');

        if (!empty($filters['status'])) {
            $this->db->where('w.status', $filters['status']);
        }
        if (!empty($filters['search'])) {
            $term = $filters['search'];
            $this->db->group_start();
            $this->db->like('w.warranty_no', $term);
            $this->db->or_like('p.name', $term);
            $this->db->or_like('c.company_name', $term);
            $this->db->group_end();
        }
        $this->db->order_by('w.id', 'DESC');
        return $this->db->get()->result();
    }

    public function getWarrantyById($id, $company_id) {
        $this->db->select('w.*, p.name as product_service_name, c.company_name as customer_name');
        $this->db->from('tbl_warranties w');
        $this->db->join('tbl_products_services p', 'p.id = w.product_service_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = w.customer_id', 'left');
        $this->db->where('w.id', $id);
        $this->db->where('w.company_id', $company_id);
        $this->db->where('w.del_status', 'Live');
        return $this->db->get()->row();
    }

    /** Reserve WAR-YYYYMM-000001 atomically inside the caller transaction. */
    private function reserveNextWarrantyNumber($company_id) {
        $period = date('Ym');
        $now = date('Y-m-d H:i:s');
        $this->db->query(
            'INSERT IGNORE INTO tbl_warranty_sequences (company_id, period, last_number, updated_date) VALUES (?, ?, 0, ?)',
            array($company_id, $period, $now)
        );
        $sequence = $this->db->query(
            'SELECT last_number FROM tbl_warranty_sequences WHERE company_id = ? AND period = ? FOR UPDATE',
            array($company_id, $period)
        )->row();
        if (!$sequence) {
            return false;
        }
        $next = ((int)$sequence->last_number) + 1;
        $this->db->where('company_id', $company_id);
        $this->db->where('period', $period);
        $this->db->update('tbl_warranty_sequences', array(
            'last_number' => $next,
            'updated_date' => $now,
        ));
        return 'WAR-' . $period . '-' . str_pad($next, 6, '0', STR_PAD_LEFT);
    }

    /** @return array {success, id, error} */
    public function createWarranty($data, $company_id, $user_id) {
        $this->db->trans_begin();
        $warranty_no = $this->reserveNextWarrantyNumber($company_id);
        if (!$warranty_no) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'number_generation_failed');
        }
        $now = date('Y-m-d H:i:s');
        $this->db->insert('tbl_warranties', array(
            'warranty_no' => $warranty_no,
            'product_service_id' => $data['product_service_id'],
            'customer_id' => $data['customer_id'],
            'sales_invoice_id' => isset($data['sales_invoice_id']) ? $data['sales_invoice_id'] : null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'status' => isset($data['status']) ? $data['status'] : self::WARRANTY_STATUS_ACTIVE,
            'description' => $data['description'],
            'company_id' => $company_id,
            'created_by' => $user_id,
            'updated_by' => $user_id,
            'created_date' => $now,
            'updated_date' => $now,
            'del_status' => 'Live',
        ));
        $id = $this->db->insert_id();
        if (!$id) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'insert_failed');
        }
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true, 'id' => $id, 'warranty_no' => $warranty_no);
    }

    public function updateWarranty($data, $id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_warranties', array(
            'product_service_id' => $data['product_service_id'],
            'customer_id' => $data['customer_id'],
            'sales_invoice_id' => isset($data['sales_invoice_id']) ? $data['sales_invoice_id'] : null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'description' => $data['description'],
            'updated_by' => $user_id,
            'updated_date' => $now,
        ));
        return array('success' => true);
    }

    public function changeWarrantyStatus($id, $company_id, $status, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_warranties', array(
            'status' => $status,
            'updated_by' => $user_id,
            'updated_date' => $now,
        ));
        return array('success' => true);
    }

    public function deleteWarranty($id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_warranties', array(
            'del_status' => 'Deleted',
            'updated_by' => $user_id,
            'updated_date' => $now,
        ));
        return array('success' => true);
    }

    /* ============================================================
       EMAIL LOOKUPS (REMINDERS)
    ============================================================ */

    public function getUserEmail($user_id, $company_id) {
        if (!$user_id) {
            return '';
        }
        $this->db->from('tbl_users');
        $this->db->where('id', $user_id);
        $this->db->where('company_id', $company_id);
        $user = $this->db->get()->row();
        return $user && !empty($user->email_address) ? $user->email_address : '';
    }

    public function getCustomerEmail($customer_id, $company_id) {
        if (!$customer_id) {
            return '';
        }
        $this->db->from('tbl_customers_master');
        $this->db->where('id', $customer_id);
        $this->db->where('company_id', $company_id);
        $customer = $this->db->get()->row();
        return $customer && !empty($customer->email) ? $customer->email : '';
    }

    /* ============================================================
       REMINDERS
    ============================================================ */

    /* ============================================================
       MAINTENANCE SCHEDULES (Preventive / Corrective)
    ============================================================ */

    /** Reserve MNT-YYYYMM-000001 atomically inside the caller transaction. */
    private function reserveNextMaintenanceNumber($company_id) {
        $period = date('Ym');
        $now = date('Y-m-d H:i:s');
        $this->db->query(
            'INSERT IGNORE INTO tbl_maintenance_sequences (company_id, period, last_number, updated_date) VALUES (?, ?, 0, ?)',
            array($company_id, $period, $now)
        );
        $sequence = $this->db->query(
            'SELECT last_number FROM tbl_maintenance_sequences WHERE company_id = ? AND period = ? FOR UPDATE',
            array($company_id, $period)
        )->row();
        if (!$sequence) {
            return false;
        }
        $next = ((int)$sequence->last_number) + 1;
        $this->db->where('company_id', $company_id);
        $this->db->where('period', $period);
        $this->db->update('tbl_maintenance_sequences', array(
            'last_number' => $next,
            'updated_date' => $now,
        ));
        return 'MNT-' . $period . '-' . str_pad($next, 6, '0', STR_PAD_LEFT);
    }

    public function getMaintenanceSchedulesByCompanyId($company_id, $filters = array()) {
        $this->db->select('s.*, p.name as product_service_name, c.company_name as customer_name, u.full_name as assignee_name');
        $this->db->from('tbl_maintenance_schedules s');
        $this->db->join('tbl_products_services p', 'p.id = s.product_service_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = s.customer_id', 'left');
        $this->db->join('tbl_users u', 'u.id = s.assignee_id', 'left');
        $this->db->where('s.company_id', $company_id);
        $this->db->where('s.del_status', 'Live');

        if (!empty($filters['status'])) {
            $this->db->where('s.status', $filters['status']);
        }
        if (!empty($filters['maintenance_type'])) {
            $this->db->where('s.maintenance_type', $filters['maintenance_type']);
        }
        if (!empty($filters['search'])) {
            $term = $filters['search'];
            $this->db->group_start();
            $this->db->like('s.schedule_no', $term);
            $this->db->or_like('s.title', $term);
            $this->db->or_like('p.name', $term);
            $this->db->or_like('c.company_name', $term);
            $this->db->group_end();
        }
        $this->db->order_by('s.id', 'DESC');
        return $this->db->get()->result();
    }

    public function getMaintenanceScheduleById($id, $company_id) {
        $this->db->select('s.*, p.name as product_service_name, c.company_name as customer_name, c.email as customer_email, u.full_name as assignee_name');
        $this->db->from('tbl_maintenance_schedules s');
        $this->db->join('tbl_products_services p', 'p.id = s.product_service_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = s.customer_id', 'left');
        $this->db->join('tbl_users u', 'u.id = s.assignee_id', 'left');
        $this->db->where('s.id', $id);
        $this->db->where('s.company_id', $company_id);
        $this->db->where('s.del_status', 'Live');
        return $this->db->get()->row();
    }

    /** @return array {success, id, error} */
    public function createMaintenanceSchedule($data, $company_id, $user_id) {
        $this->db->trans_begin();
        $schedule_no = $this->reserveNextMaintenanceNumber($company_id);
        if (!$schedule_no) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'number_generation_failed');
        }
        $now = date('Y-m-d H:i:s');
        $this->db->insert('tbl_maintenance_schedules', array(
            'schedule_no' => $schedule_no,
            'maintenance_type' => $data['maintenance_type'],
            'title' => $data['title'],
            'product_service_id' => $data['product_service_id'],
            'customer_id' => $data['customer_id'],
            'project_id' => $data['project_id'],
            'assignee_id' => $data['assignee_id'],
            'schedule_date' => $data['schedule_date'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'status' => isset($data['status']) ? $data['status'] : 'Scheduled',
            'description' => $data['description'],
            'company_id' => $company_id,
            'created_by' => $user_id,
            'updated_by' => $user_id,
            'created_date' => $now,
            'updated_date' => $now,
            'del_status' => 'Live',
        ));
        $id = $this->db->insert_id();
        if (!$id) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'insert_failed');
        }
        $this->insertMaintenanceLog($id, 'Schedule created', $data['title'], $user_id, $company_id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true, 'id' => $id, 'schedule_no' => $schedule_no);
    }

    public function updateMaintenanceSchedule($data, $id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_maintenance_schedules', array(
            'maintenance_type' => $data['maintenance_type'],
            'title' => $data['title'],
            'product_service_id' => $data['product_service_id'],
            'customer_id' => $data['customer_id'],
            'project_id' => $data['project_id'],
            'assignee_id' => $data['assignee_id'],
            'schedule_date' => $data['schedule_date'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'description' => $data['description'],
            'updated_by' => $user_id,
            'updated_date' => $now,
        ));
        $this->insertMaintenanceLog($id, 'Schedule updated', $data['title'], $user_id, $company_id);
        return array('success' => true);
    }

    public function changeMaintenanceStatus($id, $company_id, $status, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_maintenance_schedules', array(
            'status' => $status,
            'updated_by' => $user_id,
            'updated_date' => $now,
        ));
        $this->insertMaintenanceLog($id, 'Status changed', $status, $user_id, $company_id);
        return array('success' => true);
    }

    public function deleteMaintenanceSchedule($id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_maintenance_schedules', array(
            'del_status' => 'Deleted',
            'updated_by' => $user_id,
            'updated_date' => $now,
        ));
        return array('success' => true);
    }

    public function insertMaintenanceLog($schedule_id, $action, $notes, $changed_by, $company_id) {
        $this->db->insert('tbl_maintenance_schedule_logs', array(
            'schedule_id' => $schedule_id,
            'action' => $action,
            'notes' => $notes,
            'changed_by' => $changed_by,
            'changed_date' => date('Y-m-d H:i:s'),
            'company_id' => $company_id,
        ));
    }

    public function getMaintenanceLogs($schedule_id) {
        $this->db->select('l.*, u.full_name as changed_by_name');
        $this->db->from('tbl_maintenance_schedule_logs l');
        $this->db->join('tbl_users u', 'u.id = l.changed_by', 'left');
        $this->db->where('l.schedule_id', $schedule_id);
        $this->db->order_by('l.id', 'DESC');
        return $this->db->get()->result();
    }

    /** Maintenance schedules due within the next N days (for reminders). */
    public function getMaintenanceScheduleReminders($company_id, $days = 14) {
        $from = date('Y-m-d');
        $to = date('Y-m-d', strtotime('+' . (int)$days . ' days'));
        $this->db->select('s.*, p.name as product_service_name, u.full_name as assignee_name');
        $this->db->from('tbl_maintenance_schedules s');
        $this->db->join('tbl_products_services p', 'p.id = s.product_service_id', 'left');
        $this->db->join('tbl_users u', 'u.id = s.assignee_id', 'left');
        $this->db->where('s.company_id', $company_id);
        $this->db->where('s.del_status', 'Live');
        $this->db->where_in('s.status', array('Scheduled', 'In Progress'));
        $this->db->where('s.schedule_date >=', $from);
        $this->db->where('s.schedule_date <=', $to);
        $this->db->order_by('s.schedule_date', 'ASC');
        return $this->db->get()->result();
    }

    /** Overdue / due-soon SLA tickets (response or resolution due <= 7 days). */
    public function getTicketReminders($company_id) {
        $today = date('Y-m-d');
        $horizon = date('Y-m-d', strtotime('+7 days'));
        $this->db->select('t.*, asg.full_name as assignee_name, s.sla_name');
        $this->db->from('tbl_support_tickets t');
        $this->db->join('tbl_users asg', 'asg.id = t.assignee_id', 'left');
        $this->db->join('tbl_sla_terms s', 's.id = t.sla_term_id', 'left');
        $this->db->where('t.company_id', $company_id);
        $this->db->where('t.del_status', 'Live');
        $this->db->where_in('t.status', array('Open', 'In Progress'));
        $this->db->group_start();
        $this->db->where('t.sla_response_due <=', $horizon);
        $this->db->or_where('t.sla_resolution_due <=', $horizon);
        $this->db->group_end();
        $this->db->order_by('t.sla_resolution_due', 'ASC');
        return $this->db->get()->result();
    }

    /** Trainings scheduled to start within the next N days. */
    public function getUpcomingTrainings($company_id, $days = 7) {
        $from = date('Y-m-d');
        $to = date('Y-m-d', strtotime('+' . (int)$days . ' days'));
        $this->db->select('t.*, u.full_name as trainer_name, c.company_name as customer_name');
        $this->db->from('tbl_trainings t');
        $this->db->join('tbl_users u', 'u.id = t.trainer_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = t.customer_id', 'left');
        $this->db->where('t.company_id', $company_id);
        $this->db->where('t.del_status', 'Live');
        $this->db->where_in('t.status', array('Scheduled', 'In Progress'));
        $this->db->where('t.schedule_start >=', $from);
        $this->db->where('t.schedule_start <=', $to);
        $this->db->order_by('t.schedule_start', 'ASC');
        return $this->db->get()->result();
    }

    /** A single training header (for reminders). */
    public function getUpcomingTrainingById($id, $company_id) {
        $this->db->select('t.*, u.full_name as trainer_name, c.company_name as customer_name');
        $this->db->from('tbl_trainings t');
        $this->db->join('tbl_users u', 'u.id = t.trainer_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = t.customer_id', 'left');
        $this->db->where('t.id', $id);
        $this->db->where('t.company_id', $company_id);
        $this->db->where('t.del_status', 'Live');
        return $this->db->get()->row();
    }

    /** Warranties expiring within 30 days. */
    public function getWarrantyExpiryReminders($company_id) {
        $today = date('Y-m-d');
        $horizon = date('Y-m-d', strtotime('+30 days'));
        $this->db->select('w.*, p.name as product_service_name, c.company_name as customer_name, c.email as customer_email');
        $this->db->from('tbl_warranties w');
        $this->db->join('tbl_products_services p', 'p.id = w.product_service_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = w.customer_id', 'left');
        $this->db->where('w.company_id', $company_id);
        $this->db->where('w.del_status', 'Live');
        $this->db->where('w.status', 'Active');
        $this->db->where('w.end_date >=', $today);
        $this->db->where('w.end_date <=', $horizon);
        $this->db->order_by('w.end_date', 'ASC');
        return $this->db->get()->result();
    }
}
