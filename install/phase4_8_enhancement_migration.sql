-- ============================================================
-- HNH ENTERPRISE - PHASE 4.8 ENHANCEMENT MIGRATION (AUDIT GAPS)
-- ------------------------------------------------------------
-- Run this on existing installations to close the Phase 4.8
-- audit gaps. Idempotent and non-destructive (MySQL 8.0).
--
-- Scope:
--   1. tbl_trainings          - add customer_id, project_id, sales_order_id
--   2. tbl_training_participants - add completion_status
--   3. tbl_training_materials - add version
--   4. tbl_support_tickets    - add resolution (text)
--   5. tbl_training_logs      - training history / timeline (NEW)
--   6. tbl_maintenance_schedules - maintenance management (NEW)
--   7. tbl_maintenance_schedule_logs - maintenance history (NEW)
--   8. tbl_maintenance_sequences - MNT- number sequence (NEW)
--   9. tbl_access (522-526)   - maintenance_schedule permission matrix
-- ============================================================

-- ------------------------------------------------------------
-- 1. Trainings: CRM (customer) + Project + Sales Order links
-- ------------------------------------------------------------
SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_trainings' AND COLUMN_NAME = 'customer_id');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_trainings` ADD COLUMN `customer_id` int(11) DEFAULT NULL AFTER `description`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_trainings' AND COLUMN_NAME = 'project_id');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_trainings` ADD COLUMN `project_id` int(11) DEFAULT NULL AFTER `customer_id`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_trainings' AND COLUMN_NAME = 'sales_order_id');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_trainings` ADD COLUMN `sales_order_id` int(11) DEFAULT NULL AFTER `project_id`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- FKs (only add when missing)
SET @has := (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_trainings' AND CONSTRAINT_NAME = 'fk_trainings_customer');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_trainings` ADD CONSTRAINT `fk_trainings_customer` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customers_master` (`id`) ON DELETE SET NULL ON UPDATE CASCADE, ADD KEY `customer_id` (`customer_id`)',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_trainings' AND CONSTRAINT_NAME = 'fk_trainings_project');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_trainings` ADD CONSTRAINT `fk_trainings_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_projects` (`id`) ON DELETE SET NULL ON UPDATE CASCADE, ADD KEY `project_id` (`project_id`)',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_trainings' AND CONSTRAINT_NAME = 'fk_trainings_sales_order');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_trainings` ADD CONSTRAINT `fk_trainings_sales_order` FOREIGN KEY (`sales_order_id`) REFERENCES `tbl_sales_orders` (`id`) ON DELETE SET NULL ON UPDATE CASCADE, ADD KEY `sales_order_id` (`sales_order_id`)',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- ------------------------------------------------------------
-- 2. Training participants: completion status
-- ------------------------------------------------------------
SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_training_participants' AND COLUMN_NAME = 'completion_status');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_training_participants` ADD COLUMN `completion_status` varchar(20) NOT NULL DEFAULT ''Pending'' COMMENT ''Pending | Completed | Failed'' AFTER `attendance_status`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- ------------------------------------------------------------
-- 3. Training materials: version history
-- ------------------------------------------------------------
SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_training_materials' AND COLUMN_NAME = 'version');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_training_materials` ADD COLUMN `version` int(11) NOT NULL DEFAULT ''1'' AFTER `file_size`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- ------------------------------------------------------------
-- 4. Support tickets: resolution text
-- ------------------------------------------------------------
SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_support_tickets' AND COLUMN_NAME = 'resolution');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_support_tickets` ADD COLUMN `resolution` text DEFAULT NULL AFTER `description`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- ------------------------------------------------------------
-- 5. Training logs (history / timeline)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_training_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `training_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `notes` text DEFAULT NULL,
  `changed_by` int(11) DEFAULT NULL,
  `changed_date` varchar(30) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `training_id` (`training_id`),
  KEY `changed_by` (`changed_by`),
  CONSTRAINT `fk_training_logs_training` FOREIGN KEY (`training_id`) REFERENCES `tbl_trainings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_training_logs_user` FOREIGN KEY (`changed_by`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 6. Maintenance schedules (preventive / corrective)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_maintenance_schedules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `schedule_no` varchar(40) NOT NULL,
  `maintenance_type` varchar(20) NOT NULL DEFAULT 'Preventive' COMMENT 'Preventive | Corrective',
  `title` varchar(200) NOT NULL,
  `product_service_id` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `project_id` int(11) DEFAULT NULL,
  `assignee_id` int(11) DEFAULT NULL,
  `schedule_date` varchar(20) DEFAULT NULL,
  `start_date` varchar(20) DEFAULT NULL,
  `end_date` varchar(20) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Scheduled' COMMENT 'Scheduled | In Progress | Completed | Cancelled',
  `description` text DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_schedule_no` (`company_id`, `schedule_no`),
  KEY `company_id` (`company_id`),
  KEY `product_service_id` (`product_service_id`),
  KEY `customer_id` (`customer_id`),
  KEY `project_id` (`project_id`),
  KEY `assignee_id` (`assignee_id`),
  KEY `status` (`status`),
  CONSTRAINT `fk_maintenance_schedules_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_maintenance_schedules_product` FOREIGN KEY (`product_service_id`) REFERENCES `tbl_products_services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_maintenance_schedules_customer` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customers_master` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_maintenance_schedules_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_projects` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_maintenance_schedules_assignee` FOREIGN KEY (`assignee_id`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 7. Maintenance schedule logs (history / timeline)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_maintenance_schedule_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `schedule_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `notes` text DEFAULT NULL,
  `changed_by` int(11) DEFAULT NULL,
  `changed_date` varchar(30) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `schedule_id` (`schedule_id`),
  KEY `changed_by` (`changed_by`),
  CONSTRAINT `fk_ms_logs_schedule` FOREIGN KEY (`schedule_id`) REFERENCES `tbl_maintenance_schedules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_ms_logs_user` FOREIGN KEY (`changed_by`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 8. Maintenance schedule number sequence (per company, per month)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_maintenance_sequences` (
  `company_id` int(11) NOT NULL,
  `period` char(6) NOT NULL COMMENT 'YYYYMM',
  `last_number` int(11) NOT NULL DEFAULT '0',
  `updated_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`company_id`, `period`),
  CONSTRAINT `fk_maintenance_sequences_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 9. Maintenance schedule permission matrix (522-526)
-- ------------------------------------------------------------
INSERT IGNORE INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
(522, 'maintenance_schedule', '', 'maintenance_schedule', 0, 20, 'Live'),
(523, '', 'view', 'view', 522, NULL, 'Live'),
(524, '', 'add', 'add', 522, NULL, 'Live'),
(525, '', 'update', 'update', 522, NULL, 'Live'),
(526, '', 'delete', 'delete', 522, NULL, 'Live');
