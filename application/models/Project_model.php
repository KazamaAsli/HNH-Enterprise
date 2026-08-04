<?php
/*
  ###########################################################
  # PRODUCT NAME: HNH Enterprise
  # PHASE 4.7: PROJECT MANAGEMENT
  ###########################################################
 */
defined('BASEPATH') OR exit('No direct script access allowed');

class Project_model extends CI_Model {

    const STATUS_NOT_STARTED = 'Not Started';
    const STATUS_IN_PROGRESS = 'In Progress';
    const STATUS_ON_HOLD = 'On Hold';
    const STATUS_COMPLETED = 'Completed';
    const STATUS_CANCELLED = 'Cancelled';

    /* ============================================================
       PROJECTS
    ============================================================ */

    public function getProjectsByCompanyId($company_id, $filters = array()) {
        $this->db->select('p.*, c.company_name as customer_name, u.full_name as pic_name, so.sales_order_no');
        $this->db->from('tbl_projects p');
        $this->db->join('tbl_customers_master c', 'c.id = p.customer_id', 'left');
        $this->db->join('tbl_users u', 'u.id = p.pic_id', 'left');
        $this->db->join('tbl_sales_orders so', 'so.id = p.sales_order_id', 'left');
        $this->db->where('p.company_id', $company_id);
        $this->db->where('p.del_status', 'Live');

        if (!empty($filters['status'])) {
            $this->db->where('p.status', $filters['status']);
        }
        if (!empty($filters['search'])) {
            $term = $filters['search'];
            $this->db->group_start();
            $this->db->like('p.project_no', $term);
            $this->db->or_like('p.project_name', $term);
            $this->db->or_like('c.company_name', $term);
            $this->db->or_like('u.full_name', $term);
            $this->db->group_end();
        }
        $this->db->order_by('p.id', 'DESC');
        return $this->db->get()->result();
    }

    public function getProjectById($id, $company_id) {
        $this->db->select('p.*, c.company_name as customer_name, c.customer_code, u.full_name as pic_name, so.sales_order_no');
        $this->db->from('tbl_projects p');
        $this->db->join('tbl_customers_master c', 'c.id = p.customer_id', 'left');
        $this->db->join('tbl_users u', 'u.id = p.pic_id', 'left');
        $this->db->join('tbl_sales_orders so', 'so.id = p.sales_order_id', 'left');
        $this->db->where('p.id', $id);
        $this->db->where('p.company_id', $company_id);
        $this->db->where('p.del_status', 'Live');
        return $this->db->get()->row();
    }

    public function getProjectBySalesOrderId($sales_order_id, $company_id) {
        $this->db->from('tbl_projects');
        $this->db->where('sales_order_id', $sales_order_id);
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    public function getSalesOrderForProject($sales_order_id, $company_id) {
        $this->db->select('so.*, c.company_name as customer_name, c.customer_code, c.contact_person, c.phone, c.email, c.address');
        $this->db->from('tbl_sales_orders so');
        $this->db->join('tbl_customers_master c', 'c.id = so.customer_id', 'left');
        $this->db->where('so.id', $sales_order_id);
        $this->db->where('so.company_id', $company_id);
        $this->db->where('so.del_status', 'Live');
        return $this->db->get()->row();
    }

    /** Reserve PRJ-YYYYMM-000001 atomically inside the caller transaction. */
    private function reserveNextProjectNumber($company_id) {
        $period = date('Ym');
        $now = date('Y-m-d H:i:s');
        $this->db->query(
            'INSERT IGNORE INTO tbl_project_sequences (company_id, period, last_number, updated_date) VALUES (?, ?, 0, ?)',
            array($company_id, $period, $now)
        );
        $sequence = $this->db->query(
            'SELECT last_number FROM tbl_project_sequences WHERE company_id = ? AND period = ? FOR UPDATE',
            array($company_id, $period)
        )->row();
        if (!$sequence) {
            return false;
        }
        $next = ((int)$sequence->last_number) + 1;
        $this->db->where('company_id', $company_id);
        $this->db->where('period', $period);
        $this->db->update('tbl_project_sequences', array(
            'last_number' => $next,
            'updated_date' => $now,
        ));
        return 'PRJ-' . $period . '-' . str_pad($next, 6, '0', STR_PAD_LEFT);
    }

    /** @return array {success, id, error} */
    public function createProject($data, $company_id, $user_id) {
        $this->db->trans_begin();
        $project_no = $this->reserveNextProjectNumber($company_id);
        if (!$project_no) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'number_generation_failed');
        }
        $now = date('Y-m-d H:i:s');
        $this->db->insert('tbl_projects', array(
            'project_no' => $project_no,
            'project_name' => $data['project_name'],
            'description' => $data['description'],
            'customer_id' => $data['customer_id'],
            'sales_order_id' => isset($data['sales_order_id']) ? $data['sales_order_id'] : null,
            'pic_id' => $data['pic_id'],
            'status' => isset($data['status']) ? $data['status'] : self::STATUS_NOT_STARTED,
            'budget' => $data['budget'],
            'spent_amount' => 0,
            'progress_percent' => 0,
            'start_date' => $data['start_date'],
            'target_completion_date' => $data['target_completion_date'],
            'actual_completion_date' => null,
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
        $this->insertActivityLog($id, 'project', $id, 'Project created', 'Project ' . $project_no . ' created', $user_id, $company_id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true, 'id' => $id, 'project_no' => $project_no);
    }

    public function updateProject($data, $id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_projects', array(
            'project_name' => $data['project_name'],
            'description' => $data['description'],
            'customer_id' => $data['customer_id'],
            'pic_id' => $data['pic_id'],
            'budget' => $data['budget'],
            'start_date' => $data['start_date'],
            'target_completion_date' => $data['target_completion_date'],
            'updated_by' => $user_id,
            'updated_date' => $now,
        ));
        $this->insertActivityLog($id, 'project', $id, 'Project updated', 'Project details updated', $user_id, $company_id);
        return array('success' => true);
    }

    public function deleteProject($id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_projects', array(
            'del_status' => 'Deleted',
            'updated_by' => $user_id,
            'updated_date' => $now,
        ));
        // Soft-delete children so nothing dangles off a deleted project.
        $this->db->where('project_id', $id)->where('company_id', $company_id)->update('tbl_project_milestones', array('del_status' => 'Deleted'));
        $this->db->where('project_id', $id)->where('company_id', $company_id)->update('tbl_project_tasks', array('del_status' => 'Deleted'));
        $this->db->where('project_id', $id)->where('company_id', $company_id)->update('tbl_project_attachments', array('del_status' => 'Deleted'));
        return array('success' => true);
    }

    public function changeProjectStatus($id, $company_id, $status, $user_id) {
        $this->db->trans_begin();
        $project = $this->db->query(
            "SELECT * FROM tbl_projects WHERE id = ? AND company_id = ? AND del_status = 'Live' FOR UPDATE",
            array($id, $company_id)
        )->row();
        if (!$project) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'project_not_found');
        }
        $now = date('Y-m-d H:i:s');
        $update = array('status' => $status, 'updated_by' => $user_id, 'updated_date' => $now);
        if ($status === self::STATUS_COMPLETED) {
            $update['progress_percent'] = 100;
            $update['actual_completion_date'] = date('Y-m-d');
        } elseif ($status === self::STATUS_NOT_STARTED || $status === self::STATUS_IN_PROGRESS || $status === self::STATUS_ON_HOLD) {
            $update['progress_percent'] = $this->recalculateProjectProgress($id);
            $update['actual_completion_date'] = null;
        }
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_projects', $update);
        $this->insertActivityLog($id, 'project', $id, 'Status changed', $project->status . ' -> ' . $status, $user_id, $company_id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true);
    }

    /**
     * One SO -> one Project, atomically. Budget is pre-filled from the SO
     * grand total; customer, PIC, and dates are carried over.
     */
    public function createFromSalesOrder($sales_order_id, $company_id, $user_id) {
        $this->db->trans_begin();
        $sales_order = $this->getSalesOrderForProject($sales_order_id, $company_id);
        if (!$sales_order) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'sales_order_not_found');
        }
        if (!in_array($sales_order->status, array('Confirmed', 'In Progress', 'Completed'), true)) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'sales_order_not_eligible_for_project');
        }
        $existing = $this->getProjectBySalesOrderId($sales_order_id, $company_id);
        if ($existing) {
            $this->db->trans_commit();
            return array('success' => true, 'id' => $existing->id, 'created' => false);
        }
        $project_no = $this->reserveNextProjectNumber($company_id);
        if (!$project_no) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'number_generation_failed');
        }
        $now = date('Y-m-d H:i:s');
        $this->db->insert('tbl_projects', array(
            'project_no' => $project_no,
            'project_name' => 'Project - ' . ($sales_order->customer_name ? $sales_order->customer_name : $sales_order->sales_order_no),
            'description' => 'Converted from Sales Order ' . $sales_order->sales_order_no,
            'customer_id' => $sales_order->customer_id,
            'sales_order_id' => $sales_order->id,
            'pic_id' => $sales_order->internal_pic_id,
            'status' => self::STATUS_NOT_STARTED,
            'budget' => $sales_order->grand_total,
            'spent_amount' => 0,
            'progress_percent' => 0,
            'start_date' => $sales_order->start_date,
            'target_completion_date' => $sales_order->target_completion_date,
            'actual_completion_date' => null,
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
        $this->insertActivityLog($id, 'project', $id, 'Project created', 'Converted from Sales Order ' . $sales_order->sales_order_no, $user_id, $company_id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true, 'id' => $id, 'created' => true, 'project_no' => $project_no);
    }

    /** Average progress of live tasks; 100 when a project is completed. */
    public function recalculateProjectProgress($project_id) {
        // Raw parameterized query: never reuse the query-builder state that
        // may already carry WHERE clauses from a surrounding update() chain.
        $row = $this->db->query(
            'SELECT COALESCE(AVG(progress_percent), 0) AS avg_progress FROM tbl_project_tasks WHERE project_id = ? AND del_status = ?',
            array($project_id, 'Live')
        )->row();
        return (int)round((float)$row->avg_progress);
    }

    /** Sum of expense transactions linked to the project (Budget/Spent). */
    public function getProjectSpent($project_id) {
        $row = $this->db->query(
            'SELECT COALESCE(SUM(amount), 0) AS total FROM tbl_finance_transactions WHERE project_id = ? AND type = ? AND del_status = ?',
            array($project_id, 'expense', 'Live')
        )->row();
        return round((float)$row->total, 2);
    }

    public function refreshSpentAndProgress($project_id, $company_id) {
        // Compute the values BEFORE touching the query builder so that the
        // SELECTs above never inherit WHERE clauses from this update chain.
        $spent = $this->getProjectSpent($project_id);
        $progress = $this->recalculateProjectProgress($project_id);
        $this->db->where('id', $project_id)->where('company_id', $company_id)->update('tbl_projects', array(
            'spent_amount' => $spent,
            'progress_percent' => $progress,
        ));
    }

    /* ============================================================
       MILESTONES
    ============================================================ */

    public function getMilestones($project_id) {
        $this->db->from('tbl_project_milestones');
        $this->db->where('project_id', $project_id);
        $this->db->where('del_status', 'Live');
        $this->db->order_by('id', 'ASC');
        return $this->db->get()->result();
    }

    public function getMilestoneById($id, $company_id) {
        $this->db->from('tbl_project_milestones');
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    public function insertMilestone($data, $project_id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->insert('tbl_project_milestones', array(
            'project_id' => $project_id,
            'milestone_name' => $data['milestone_name'],
            'description' => $data['description'],
            'due_date' => $data['due_date'],
            'status' => 'Pending',
            'company_id' => $company_id,
            'created_by' => $user_id,
            'created_date' => $now,
            'updated_date' => $now,
            'del_status' => 'Live',
        ));
        $id = $this->db->insert_id();
        $this->insertActivityLog($project_id, 'milestone', $id, 'Milestone created', $data['milestone_name'], $user_id, $company_id);
        return array('success' => $id > 0, 'id' => $id);
    }

    public function updateMilestone($data, $id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_project_milestones', array(
            'milestone_name' => $data['milestone_name'],
            'description' => $data['description'],
            'due_date' => $data['due_date'],
            'updated_date' => $now,
        ));
        $milestone = $this->getMilestoneById($id, $company_id);
        $this->insertActivityLog($milestone->project_id, 'milestone', $id, 'Milestone updated', $data['milestone_name'], $user_id, $company_id);
        return array('success' => true);
    }

    public function changeMilestoneStatus($id, $company_id, $status, $user_id) {
        $milestone = $this->getMilestoneById($id, $company_id);
        if (!$milestone) {
            return array('success' => false, 'error' => 'milestone_not_found');
        }
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_project_milestones', array(
            'status' => $status,
            'updated_date' => $now,
        ));
        $this->insertActivityLog($milestone->project_id, 'milestone', $id, 'Status changed', $milestone->status . ' -> ' . $status, $user_id, $company_id);
        return array('success' => true);
    }

    public function deleteMilestone($id, $company_id, $user_id) {
        $milestone = $this->getMilestoneById($id, $company_id);
        if (!$milestone) {
            return array('success' => false, 'error' => 'milestone_not_found');
        }
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_project_milestones', array('del_status' => 'Deleted'));
        $this->db->where('milestone_id', $id)->update('tbl_project_tasks', array('milestone_id' => null));
        $this->insertActivityLog($milestone->project_id, 'milestone', $id, 'Milestone deleted', $milestone->milestone_name, $user_id, $company_id);
        return array('success' => true);
    }

    /* ============================================================
       TASKS
    ============================================================ */

    public function getTasks($project_id) {
        $this->db->select('t.*, m.milestone_name, u.full_name as pic_name');
        $this->db->from('tbl_project_tasks t');
        $this->db->join('tbl_project_milestones m', 'm.id = t.milestone_id', 'left');
        $this->db->join('tbl_users u', 'u.id = t.pic_id', 'left');
        $this->db->where('t.project_id', $project_id);
        $this->db->where('t.del_status', 'Live');
        $this->db->order_by('t.id', 'ASC');
        return $this->db->get()->result();
    }

    public function getTaskById($id, $company_id) {
        $this->db->from('tbl_project_tasks');
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    public function insertTask($data, $project_id, $company_id, $user_id) {
        $this->db->trans_begin();
        $now = date('Y-m-d H:i:s');
        $status = isset($data['status']) ? $data['status'] : 'To Do';
        $progress = isset($data['progress_percent']) ? max(0, min(100, (int)$data['progress_percent'])) : ($status === 'Done' ? 100 : 0);
        $this->db->insert('tbl_project_tasks', array(
            'project_id' => $project_id,
            'milestone_id' => $data['milestone_id'],
            'task_name' => $data['task_name'],
            'description' => $data['description'],
            'pic_id' => $data['pic_id'],
            'status' => $status,
            'progress_percent' => $progress,
            'start_date' => $data['start_date'],
            'due_date' => $data['due_date'],
            'completed_date' => $status === 'Done' ? date('Y-m-d') : null,
            'company_id' => $company_id,
            'created_by' => $user_id,
            'created_date' => $now,
            'updated_date' => $now,
            'del_status' => 'Live',
        ));
        $id = $this->db->insert_id();
        if (!$id) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'insert_failed');
        }
        $this->insertActivityLog($project_id, 'task', $id, 'Task created', $data['task_name'], $user_id, $company_id);
        $this->refreshSpentAndProgress($project_id, $company_id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true, 'id' => $id);
    }

    public function updateTask($data, $id, $company_id, $user_id) {
        $this->db->trans_begin();
        $task = $this->getTaskById($id, $company_id);
        if (!$task) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'task_not_found');
        }
        $now = date('Y-m-d H:i:s');
        $status = isset($data['status']) ? $data['status'] : $task->status;
        $progress = isset($data['progress_percent']) ? max(0, min(100, (int)$data['progress_percent'])) : (int)$task->progress_percent;
        $completed_date = ($status === 'Done' && $task->status !== 'Done') ? date('Y-m-d') : ($status === 'Done' ? $task->completed_date : null);
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_project_tasks', array(
            'milestone_id' => $data['milestone_id'],
            'task_name' => $data['task_name'],
            'description' => $data['description'],
            'pic_id' => $data['pic_id'],
            'status' => $status,
            'progress_percent' => $progress,
            'start_date' => $data['start_date'],
            'due_date' => $data['due_date'],
            'completed_date' => $completed_date,
            'updated_date' => $now,
        ));
        if ($task->status !== $status) {
            $this->insertActivityLog($task->project_id, 'task', $id, 'Task status changed', $task->status . ' -> ' . $status, $user_id, $company_id);
        } else {
            $this->insertActivityLog($task->project_id, 'task', $id, 'Task updated', $data['task_name'], $user_id, $company_id);
        }
        $this->refreshSpentAndProgress($task->project_id, $company_id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true);
    }

    public function changeTaskStatus($id, $company_id, $status, $user_id) {
        $this->db->trans_begin();
        $task = $this->getTaskById($id, $company_id);
        if (!$task) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'task_not_found');
        }
        $now = date('Y-m-d H:i:s');
        $progress = $status === 'Done' ? 100 : (int)$task->progress_percent;
        $completed_date = $status === 'Done' ? date('Y-m-d') : null;
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_project_tasks', array(
            'status' => $status,
            'progress_percent' => $progress,
            'completed_date' => $completed_date,
            'updated_date' => $now,
        ));
        $this->insertActivityLog($task->project_id, 'task', $id, 'Task status changed', $task->status . ' -> ' . $status, $user_id, $company_id);
        $this->refreshSpentAndProgress($task->project_id, $company_id);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return array('success' => false, 'error' => 'transaction_failed');
        }
        $this->db->trans_commit();
        return array('success' => true);
    }

    public function deleteTask($id, $company_id, $user_id) {
        $task = $this->getTaskById($id, $company_id);
        if (!$task) {
            return array('success' => false, 'error' => 'task_not_found');
        }
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_project_tasks', array('del_status' => 'Deleted'));
        $this->insertActivityLog($task->project_id, 'task', $id, 'Task deleted', $task->task_name, $user_id, $company_id);
        $this->refreshSpentAndProgress($task->project_id, $company_id);
        return array('success' => true);
    }

    /* ============================================================
       ATTACHMENTS
    ============================================================ */

    public function getAttachments($project_id) {
        $this->db->select('a.*, u.full_name as uploaded_by_name');
        $this->db->from('tbl_project_attachments a');
        $this->db->join('tbl_users u', 'u.id = a.uploaded_by', 'left');
        $this->db->where('a.project_id', $project_id);
        $this->db->where('a.del_status', 'Live');
        $this->db->order_by('a.id', 'DESC');
        return $this->db->get()->result();
    }

    public function getAttachmentById($id, $company_id) {
        $this->db->from('tbl_project_attachments');
        $this->db->where('id', $id);
        $this->db->where('company_id', $company_id);
        $this->db->where('del_status', 'Live');
        return $this->db->get()->row();
    }

    public function insertAttachment($data, $project_id, $company_id, $user_id) {
        $now = date('Y-m-d H:i:s');
        $this->db->insert('tbl_project_attachments', array(
            'project_id' => $project_id,
            'milestone_id' => isset($data['milestone_id']) ? $data['milestone_id'] : null,
            'task_id' => isset($data['task_id']) ? $data['task_id'] : null,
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
        $id = $this->db->insert_id();
        $this->insertActivityLog($project_id, 'attachment', $id, 'Attachment uploaded', $data['original_name'], $user_id, $company_id);
        return array('success' => $id > 0, 'id' => $id);
    }

    public function deleteAttachment($id, $company_id, $user_id) {
        $attachment = $this->getAttachmentById($id, $company_id);
        if (!$attachment) {
            return array('success' => false, 'error' => 'attachment_not_found');
        }
        $this->db->where('id', $id)->where('company_id', $company_id)->update('tbl_project_attachments', array('del_status' => 'Deleted'));
        $this->insertActivityLog($attachment->project_id, 'attachment', $id, 'Attachment deleted', $attachment->original_name, $user_id, $company_id);
        return array('success' => true);
    }

    /* ============================================================
       ACTIVITY LOG
    ============================================================ */

    public function insertActivityLog($project_id, $entity_type, $entity_id, $action, $notes, $changed_by, $company_id) {
        $this->db->insert('tbl_project_activity_logs', array(
            'project_id' => $project_id,
            'entity_type' => $entity_type,
            'entity_id' => $entity_id,
            'action' => $action,
            'notes' => $notes,
            'changed_by' => $changed_by,
            'changed_date' => date('Y-m-d H:i:s'),
            'company_id' => $company_id,
        ));
    }

    public function getActivityLog($project_id) {
        $this->db->select('l.*, u.full_name as changed_by_name');
        $this->db->from('tbl_project_activity_logs l');
        $this->db->join('tbl_users u', 'u.id = l.changed_by', 'left');
        $this->db->where('l.project_id', $project_id);
        $this->db->order_by('l.id', 'DESC');
        return $this->db->get()->result();
    }
}
