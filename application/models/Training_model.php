<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.8: TRAINING & MAINTENANCE - TRAINING
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Training_model extends CI_Model {

    const STATUS_SCHEDULED = 'Scheduled';
    const STATUS_IN_PROGRESS = 'In Progress';
    const STATUS_COMPLETED = 'Completed';
    const STATUS_CANCELLED = 'Cancelled';

    /* ============================================================
       TRAININGS
    ============================================================ */

    public function getTrainingsByCompanyId($company_id, $filters = array()) {
        $this->db->select('t.*, u.full_name as trainer_name, c.company_name as customer_name, p.project_no as project_name, so.sales_order_no');
        $this->db->from('tbl_trainings t');
        $this->db->join('tbl_users u', 'u.id = t.trainer_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = t.customer_id', 'left');
        $this->db->join('tbl_projects p', 'p.id = t.project_id', 'left');
        $this->db->join('tbl_sales_orders so', 'so.id = t.sales_order_id', 'left');
        $this->db->where('t.company_id', $company_id);
        $this->db->where('t.del_status', 'Live');

        if (!empty($filters['status'])) {
            $this->db->where('t.status', $filters['status']);
        }
        if (!empty($filters['customer_id'])) {
            $this->db->where('t.customer_id', $filters['customer_id']);
        }
        if (!empty($filters['project_id'])) {
            $this->db->where('t.project_id', $filters['project_id']);
        }
        if (!empty($filters['search'])) {
            $term = $filters['search'];
            $this->db->group_start();
            $this->db->like('t.training_no', $term);
            $this->db->or_like('t.title', $term);
            $this->db->or_like('u.full_name', $term);
            $this->db->or_like('c.company_name', $term);
            $this->db->group_end();
        }
        $this->db->order_by('t.id', 'DESC');
        return $this->db->get()->result();
    }

    public function getTrainingById($id, $company_id) {
        $this->db->select('t.*, u.full_name as trainer_name, c.company_name as customer_name, p.project_no as project_name, so.sales_order_no');
        $this->db->from('tbl_trainings t');
        $this->db->join('tbl_users u', 'u.id = t.trainer_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = t.customer_id', 'left');
        $this->db->join('tbl_projects p', 'p.id = t.project_id', 'left');
        $this->db->join('tbl_sales_orders so', 'so.id = t.sales_order_id', 'left');
        $this->db->where('t.id', $id);
        $this->db->where('t.company_id', $company_id);
        $this->db->where('t.del_status', 'Live');
        return $this->db->get()->row();
    }

    /** All Live trainings with schedule dates (for the calendar view). */
    public function getTrainingsForCalendar($company_id) {
        $this->db->select('t.id, t.training_no, t.title, t.location, t.status, t.schedule_start, t.schedule_end, u.full_name as trainer_name, c.company_name as customer_name');
        $this->db->from('tbl_trainings t');
        $this->db->join('tbl_users u', 'u.id = t.trainer_id', 'left');
        $this->db->join('tbl_customers_master c', 'c.id = t.customer_id', 'left');
        $this->db->where('t.company_id', $company_id);
        $this->db->where('t.del_status', 'Live');
        $this->db->where('t.schedule_start IS NOT NULL');
        $this->db->order_by('t.schedule_start', 'ASC');
        return $this->db->get()->result();
    }

    /** Trainings whose schedule starts within the next N days (for reminders). */
    public function getUpcomingTrainings($company_id, $days = 7) {
        $from = date('Y-m-d');
        $to = date('Y-m-d', strtotime('+' . (int)$days . ' days'));
        $this->db->select('t.*, u.full_name as trainer_name');
        $this->db->from('tbl_trainings t');
        $this->db->join('tbl_users u', 'u.id = t.trainer_id', 'left');
        $this->db->where('t.company_id', $company_id);
        $this->db->where('t.del_status', 'Live');
        $this->db->where_in('t.status', array('Scheduled', 'In Progress'));
        $this->db->where('t.schedule_start >=', $from);
        $this->db->where('t.schedule_start <=', $to);
        $this->db->order_by('t.schedule_start', 'ASC');
        return $this->db->get()->result();
    }

    /** Reserve TRN-YYYYMM-000001 atomically inside the caller transaction. */
    private function reserveNextTrainingNumber($company_id) {
        $period = date('Ym');
        $now = date('Y-m-d H:i:s');
        $this->db->query(
            'INSERT IGNORE INTO tbl_training_sequences (company_id, period, last_number, updated_date) VALUES (?, ?, 0, ?)',
            array($company_id, $period, $now)
        );
        $sequence = $this->db->query(
            'SELECT last_number FROM tbl_training_sequences WHERE company_id = ? AND period = ? FOR UPDATE',
            array($company_id, $period)
        )->row();
        if (!$sequence) {
            return false;
        }
        $next = ((int)$sequence->last_number) + 1;
        $this->db->where('company_id', $company_id);
        $this->db->where('period', $period);
        $this->db->update('tbl_training_sequences', array(
            'last_number' => $next,
            'updated_date' => $now,
        ));
        return 'TRN-' . $period . '-' . str_pad($next, 6, '0', STR_PAD_LEFT);
    }

    /** @return array {success, id, error} */
    public function createTraining($data, $company_id, $user_id) {
        $this->db->trans_begin();
        $training_no = $this->reserveNextTrainingNumber($company_id);
        if (!$training_no) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'number_generation_failed');
        }
        $now = date('Y-m-d H:i:s');
        $this->db->insert('tbl_trainings', array(
            'training_no' => $training_no,
            'title' => $data['title'],
            'description' => $data['description'],
            'customer_id' => isset($data['customer_id']) ? $data['customer_id'] : null,
            'project_id' => isset($data['project_id']) ? $data['project_id'] : null,
            'sales_order_id' => isset($data['sales_order_id']) ? $data['sales_order_id'] : null,
            'trainer_id' => $data['trainer_id'],
            'location' => $data['location'],
            'schedule_start' => $data['schedule_start'],
            'schedule_end' => $data['schedule_end'],
            'status' => isset($data['status']) ? $data['status'] : self::STATUS_SCHEDULED,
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
        $this->insertTrainingLog($id, 'Training created', $data['title'], $user_id, $company_id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true, 'id' => $id, 'training_no' => $training_no);
    }

    public function updateTraining($data, $id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_trainings', array(
            'title' => $data['title'],
            'description' => $data['description'],
            'customer_id' => isset($data['customer_id']) ? $data['customer_id'] : null,
            'project_id' => isset($data['project_id']) ? $data['project_id'] : null,
            'sales_order_id' => isset($data['sales_order_id']) ? $data['sales_order_id'] : null,
            'trainer_id' => $data['trainer_id'],
            'location' => $data['location'],
            'schedule_start' => $data['schedule_start'],
            'schedule_end' => $data['schedule_end'],
            'updated_by' => $user_id,
            'updated_date' => $now,
        ));
        $this->insertTrainingLog($id, 'Training updated', $data['title'], $user_id, $company_id);
        return array('success' => true);
    }

    public function deleteTraining($id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_trainings', array(
            'del_status' => 'Deleted',
            'updated_by' => $user_id,
            'updated_date' => $now,
        ));
        // Soft-delete children so nothing dangles off a deleted training.
        $this->db->where('training_id', $id)->where('company_id', $company_id)->update('tbl_training_participants', array('del_status' => 'Deleted'));
        $this->db->where('training_id', $id)->where('company_id', $company_id)->update('tbl_training_checklist_items', array('del_status' => 'Deleted'));
        $this->db->where('training_id', $id)->where('company_id', $company_id)->update('tbl_training_materials', array('del_status' => 'Deleted'));
        return array('success' => true);
    }

    public function changeTrainingStatus($id, $company_id, $status, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_trainings', array(
            'status' => $status,
            'updated_by' => $user_id,
            'updated_date' => $now,
        ));
        $this->insertTrainingLog($id, 'Status changed', $status, $user_id, $company_id);
        return array('success' => true);
    }

    /* ============================================================
       PARTICIPANTS
    ============================================================ */

    public function getParticipants($training_id) {
        $this->db->select('p.*, u.full_name as participant_name');
        $this->db->from('tbl_training_participants p');
        $this->db->join('tbl_users u', 'u.id = p.participant_id', 'left');
        $this->db->where('p.training_id', $training_id);
        $this->db->where('p.del_status', 'Live');
        $this->db->order_by('p.id', 'ASC');
        return $this->db->get()->result();
    }

    public function getParticipantById($id, $company_id) {
        $this->db->from('tbl_training_participants');
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    public function insertParticipant($data, $training_id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->insert('tbl_training_participants', array(
            'training_id' => $training_id,
            'participant_id' => $data['participant_id'],
            'attendance_status' => 'Pending',
            'company_id' => $company_id,
            'created_by' => $user_id,
            'created_date' => $now,
            'updated_date' => $now,
            'del_status' => 'Live',
        ));
        return array('success' => $this->db->affected_rows() > 0);
    }

    public function updateParticipantAttendance($id, $company_id, $attendance_status, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_training_participants', array(
            'attendance_status' => $attendance_status,
            'updated_date' => $now,
        ));
        return array('success' => true);
    }

    public function updateParticipantCompletion($id, $company_id, $completion_status, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_training_participants', array(
            'completion_status' => $completion_status,
            'updated_date' => $now,
        ));
        return array('success' => true);
    }

    public function deleteParticipant($id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_training_participants', array(
            'del_status' => 'Deleted',
            'updated_date' => $now,
        ));
        return array('success' => true);
    }

    /* ============================================================
       CHECKLIST
    ============================================================ */

    public function getChecklistItems($training_id) {
        $this->db->from('tbl_training_checklist_items');
        $this->db->where('training_id', $training_id);
        $this->db->where('del_status', 'Live');
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result();
    }

    public function getChecklistItemById($id, $company_id) {
        $this->db->from('tbl_training_checklist_items');
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    public function insertChecklistItem($data, $training_id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->insert('tbl_training_checklist_items', array(
            'training_id' => $training_id,
            'item_name' => $data['item_name'],
            'is_checked' => 0,
            'company_id' => $company_id,
            'created_by' => $user_id,
            'created_date' => $now,
            'updated_date' => $now,
            'del_status' => 'Live',
        ));
        return array('success' => $this->db->affected_rows() > 0);
    }

    public function toggleChecklistItem($id, $company_id, $is_checked, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_training_checklist_items', array(
            'is_checked' => (int)(bool)$is_checked,
            'updated_date' => $now,
        ));
        return array('success' => true);
    }

    public function deleteChecklistItem($id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_training_checklist_items', array(
            'del_status' => 'Deleted',
            'updated_date' => $now,
        ));
        return array('success' => true);
    }

    /* ============================================================
       MATERIALS
    ============================================================ */

    public function getMaterials($training_id) {
        $this->db->select('m.*, u.full_name as uploaded_by_name');
        $this->db->from('tbl_training_materials m');
        $this->db->join('tbl_users u', 'u.id = m.uploaded_by', 'left');
        $this->db->where('m.training_id', $training_id);
        $this->db->where('m.del_status', 'Live');
        $this->db->order_by('m.id', 'DESC');
        return $this->db->get()->result();
    }

    public function getMaterialById($id, $company_id) {
        $this->db->from('tbl_training_materials');
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    public function insertMaterial($data, $training_id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        // Version history: every upload is a new version of the material.
        $this->db->where('training_id', $training_id)->where('company_id', $company_id)->where('del_status', 'Live');
        $count = (int)$this->db->count_all_results('tbl_training_materials');
        $this->db->insert('tbl_training_materials', array(
            'training_id' => $training_id,
            'original_name' => $data['original_name'],
            'file_name' => $data['file_name'],
            'file_path' => $data['file_path'],
            'file_type' => $data['file_type'],
            'file_size' => $data['file_size'],
            'version' => $count + 1,
            'uploaded_by' => $user_id,
            'uploaded_date' => $now,
            'company_id' => $company_id,
            'del_status' => 'Live',
        ));
        return array('success' => $this->db->affected_rows() > 0);
    }

    public function deleteMaterial($id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_training_materials', array(
            'del_status' => 'Deleted',
            'updated_date' => $now,
        ));
        return array('success' => true);
    }

    /* ============================================================
       TRAINING LOGS (HISTORY / TIMELINE)
    ============================================================ */

    public function insertTrainingLog($training_id, $action, $notes, $changed_by, $company_id) {
        $this->db->insert('tbl_training_logs', array(
            'training_id' => $training_id,
            'action' => $action,
            'notes' => $notes,
            'changed_by' => $changed_by,
            'changed_date' => date('Y-m-d H:i:s'),
            'company_id' => $company_id,
        ));
    }

    public function getTrainingLogs($training_id) {
        $this->db->select('l.*, u.full_name as changed_by_name');
        $this->db->from('tbl_training_logs l');
        $this->db->join('tbl_users u', 'u.id = l.changed_by', 'left');
        $this->db->where('l.training_id', $training_id);
        $this->db->order_by('l.id', 'DESC');
        return $this->db->get()->result();
    }

    /* ============================================================
       PROGRESS (CHECKLIST)
    ============================================================ */

    public function getChecklistProgress($training_id) {
        $this->db->select('COUNT(*) as total, SUM(CASE WHEN is_checked = 1 THEN 1 ELSE 0 END) as done');
        $this->db->from('tbl_training_checklist_items');
        $this->db->where('training_id', $training_id);
        $this->db->where('del_status', 'Live');
        $row = $this->db->get()->row();
        $total = (int)$row->total;
        $done = (int)$row->done;
        $percent = $total > 0 ? (int)round(($done / $total) * 100) : 0;
        return array('total' => $total, 'done' => $done, 'percent' => $percent);
    }
}
