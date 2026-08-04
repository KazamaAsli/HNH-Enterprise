-- ============================================================
-- HNH ENTERPRISE - PROJECT MANAGEMENT PHASE 4.7 MIGRATION
-- ------------------------------------------------------------
-- Run this on existing installations before enabling Phase 4.7.
-- The migration is idempotent and non-destructive.
--
-- Scope (Phase 4.7 - Project Management):
--   1. tbl_project_sequences      - monthly, company-scoped project numbers
--   2. tbl_projects               - project header (customer, PIC, budget,
--                                    progress, timeline dates, status)
--   3. tbl_project_milestones     - milestones per project
--   4. tbl_project_tasks          - tasks per project (optional milestone)
--   5. tbl_project_activity_logs  - activity log / timeline
--   6. tbl_project_attachments    - file attachments
--   7. tbl_finance_transactions   - optional project_id column so expense
--      spending can be linked to a project (Budget/Spent integration)
--   8. tbl_main_modules (18)      - project
--   9. tbl_access (475-490)       - project permission matrix
-- ============================================================

-- ------------------------------------------------------------
-- 1. Project number sequence (per company, per month)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_project_sequences` (
  `company_id` int(11) NOT NULL,
  `period` char(6) NOT NULL COMMENT 'YYYYMM',
  `last_number` int(11) NOT NULL DEFAULT '0',
  `updated_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`company_id`, `period`),
  CONSTRAINT `fk_project_sequences_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. Projects
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_no` varchar(40) NOT NULL,
  `project_name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `sales_order_id` int(11) DEFAULT NULL,
  `pic_id` int(11) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Not Started' COMMENT 'Not Started | In Progress | On Hold | Completed | Cancelled',
  `budget` decimal(15,2) NOT NULL DEFAULT '0.00',
  `spent_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `progress_percent` int(11) NOT NULL DEFAULT '0',
  `start_date` varchar(20) DEFAULT NULL,
  `target_completion_date` varchar(20) DEFAULT NULL,
  `actual_completion_date` varchar(20) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_project_no` (`company_id`, `project_no`),
  UNIQUE KEY `uq_project_sales_order` (`sales_order_id`),
  KEY `company_id` (`company_id`),
  KEY `customer_id` (`customer_id`),
  KEY `pic_id` (`pic_id`),
  KEY `status` (`status`),
  CONSTRAINT `fk_projects_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_projects_customer` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customers_master` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_projects_sales_order` FOREIGN KEY (`sales_order_id`) REFERENCES `tbl_sales_orders` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_projects_pic` FOREIGN KEY (`pic_id`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. Milestones
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_project_milestones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `milestone_name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `due_date` varchar(20) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending' COMMENT 'Pending | Achieved | Skipped',
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `fk_project_milestones_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_project_milestones_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4. Tasks
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_project_tasks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `milestone_id` int(11) DEFAULT NULL,
  `task_name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `pic_id` int(11) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'To Do' COMMENT 'To Do | In Progress | Done | Blocked',
  `progress_percent` int(11) NOT NULL DEFAULT '0',
  `start_date` varchar(20) DEFAULT NULL,
  `due_date` varchar(20) DEFAULT NULL,
  `completed_date` varchar(20) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`),
  KEY `milestone_id` (`milestone_id`),
  KEY `pic_id` (`pic_id`),
  CONSTRAINT `fk_project_tasks_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_project_tasks_milestone` FOREIGN KEY (`milestone_id`) REFERENCES `tbl_project_milestones` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_project_tasks_pic` FOREIGN KEY (`pic_id`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 5. Activity log / timeline
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_project_activity_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `entity_type` varchar(20) NOT NULL DEFAULT 'project' COMMENT 'project | milestone | task | attachment',
  `entity_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `notes` text DEFAULT NULL,
  `changed_by` int(11) DEFAULT NULL,
  `changed_date` varchar(30) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`),
  KEY `entity_type` (`entity_type`),
  KEY `changed_by` (`changed_by`),
  CONSTRAINT `fk_project_activity_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_project_activity_user` FOREIGN KEY (`changed_by`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 6. Attachments
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_project_attachments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `milestone_id` int(11) DEFAULT NULL,
  `task_id` int(11) DEFAULT NULL,
  `original_name` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_type` varchar(100) DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL COMMENT 'bytes',
  `uploaded_by` int(11) DEFAULT NULL,
  `uploaded_date` varchar(30) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`),
  KEY `uploaded_by` (`uploaded_by`),
  CONSTRAINT `fk_project_attachments_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_project_attachments_user` FOREIGN KEY (`uploaded_by`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 7. Finance expense -> project linkage (Budget / Spent)
-- ------------------------------------------------------------
SET @col_exists := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_finance_transactions' AND COLUMN_NAME = 'project_id');
SET @ddl := IF(@col_exists = 0, 'ALTER TABLE `tbl_finance_transactions` ADD COLUMN `project_id` int(11) DEFAULT NULL AFTER `category_id`', 'SELECT 1');
PREPARE stmt FROM @ddl; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @fk_exists := (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_finance_transactions' AND CONSTRAINT_NAME = 'fk_finance_tx_project');
SET @ddl2 := IF(@fk_exists = 0, 'ALTER TABLE `tbl_finance_transactions` ADD CONSTRAINT `fk_finance_tx_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_projects` (`id`) ON DELETE SET NULL ON UPDATE CASCADE', 'SELECT 1');
PREPARE stmt2 FROM @ddl2; EXECUTE stmt2; DEALLOCATE PREPARE stmt2;

-- ------------------------------------------------------------
-- 8. Project main module
-- ------------------------------------------------------------
INSERT INTO `tbl_main_modules` (`id`, `name`, `del_status`)
VALUES (18, 'project', 'Live')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- ------------------------------------------------------------
-- 9. Project permission matrix (ids 475-490 are free)
-- ------------------------------------------------------------
INSERT IGNORE INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
(475, 'project', '', 'project', 0, 18, 'Live'),
(476, '', 'view', 'view', 475, NULL, 'Live'),
(477, '', 'add', 'add', 475, NULL, 'Live'),
(478, '', 'update', 'update', 475, NULL, 'Live'),
(479, '', 'delete', 'delete', 475, NULL, 'Live'),
(480, 'project_milestone', '', 'project_milestone', 0, 18, 'Live'),
(481, '', 'add', 'add', 480, NULL, 'Live'),
(482, '', 'update', 'update', 480, NULL, 'Live'),
(483, '', 'delete', 'delete', 480, NULL, 'Live'),
(484, 'project_task', '', 'project_task', 0, 18, 'Live'),
(485, '', 'add', 'add', 484, NULL, 'Live'),
(486, '', 'update', 'update', 484, NULL, 'Live'),
(487, '', 'delete', 'delete', 484, NULL, 'Live'),
(488, 'project_attachment', '', 'project_attachment', 0, 18, 'Live'),
(489, '', 'add', 'add', 488, NULL, 'Live'),
(490, '', 'delete', 'delete', 488, NULL, 'Live'),
(491, '', 'view', 'view', 488, NULL, 'Live');
