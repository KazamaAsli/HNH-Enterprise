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
        $this->db->select('t.*, u.full_name as trainer_name');
        $this->db->from('tbl_trainings t');
        $this->db->join('tbl_users u', 'u.id = t.trainer_id', 'left');
        $this->db->where('t.company_id', $company_id);
        $this->db->where('t.del_status', 'Live');

        if (!empty($filters['status'])) {
            $this->db->where('t.status', $filters['status']);
        }
        if (!empty($filters['search'])) {
            $term = $filters['search'];
            $this->db->group_start();
            $this->db->like('t.training_no', $term);
            $this->db->or_like('t.title', $term);
            $this->db->or_like('u.full_name', $term);
            $this->db->group_end();
        }
        $this->db->order_by('t.id', 'DESC');
        return $this->db->get()->result();
    }

    public function getTrainingById($id, $company_id) {
        $this->db->select('t.*, u.full_name as trainer_name');
        $this->db->from('tbl_trainings t');
        $this->db->join('tbl_users u', 'u.id = t.trainer_id', 'left');
        $this->db->where('t.id', $id);
        $this->db->where('t.company_id', $company_id);
        $this->db->where('t.del_status', 'Live');
        return $this->db->get()->row();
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
            'trainer_id' => $data['trainer_id'],
            'location' => $data['location'],
            'schedule_start' => $data['schedule_start'],
            'schedule_end' => $data['schedule_end'],
            'updated_by' => $user_id,
            'updated_date' => $now,
        ));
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
        $this->db->insert('tbl_training_materials', array(
            'training_id' => $training_id,
            'original_name' => $data['original_name'],
            'file_name' => $data['file_name'],
            'file_path' => $data['file_path'],
            'file_type' => $data['file_type'],
            'file_size' => $data['file_size'],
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
}
