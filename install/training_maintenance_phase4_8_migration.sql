-- ============================================================
-- HNH ENTERPRISE - TRAINING & MAINTENANCE PHASE 4.8 MIGRATION
-- ------------------------------------------------------------
-- Run this on existing installations before enabling Phase 4.8.
-- The migration is idempotent and non-destructive.
--
-- Scope (Phase 4.8 - Training & Maintenance):
--   1. tbl_training_sequences        - monthly, company-scoped training numbers
--   2. tbl_trainings                 - training header (trainer, schedule,
--                                       location, status)
--   3. tbl_training_participants     - participants + attendance status
--   4. tbl_training_checklist_items  - trainer checklist per training
--   5. tbl_training_materials        - material file attachments
--   6. tbl_ticket_sequences          - monthly, company-scoped ticket numbers
--   7. tbl_sla_terms                 - SLA definition library
--   8. tbl_warranty_sequences        - monthly, company-scoped warranty numbers
--   9. tbl_warranties                - warranty records per product/service
--  10. tbl_support_tickets           - support ticket header (priority, status,
--                                       assignee, SLA due dates)
--  11. tbl_ticket_logs               - ticket history / activity log
--  12. tbl_main_modules (19, 20)     - training, maintenance
--  13. tbl_access (492-521)          - training & maintenance permission matrix
-- ============================================================

-- ------------------------------------------------------------
-- 1. Training number sequence (per company, per month)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_training_sequences` (
  `company_id` int(11) NOT NULL,
  `period` char(6) NOT NULL COMMENT 'YYYYMM',
  `last_number` int(11) NOT NULL DEFAULT '0',
  `updated_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`company_id`, `period`),
  CONSTRAINT `fk_training_sequences_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. Trainings
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_trainings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `training_no` varchar(40) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `trainer_id` int(11) DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `schedule_start` varchar(20) DEFAULT NULL,
  `schedule_end` varchar(20) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Scheduled' COMMENT 'Scheduled | In Progress | Completed | Cancelled',
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_training_no` (`company_id`, `training_no`),
  KEY `company_id` (`company_id`),
  KEY `trainer_id` (`trainer_id`),
  KEY `status` (`status`),
  CONSTRAINT `fk_trainings_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_trainings_trainer` FOREIGN KEY (`trainer_id`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. Training participants
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_training_participants` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `training_id` int(11) NOT NULL,
  `participant_id` int(11) DEFAULT NULL,
  `attendance_status` varchar(20) NOT NULL DEFAULT 'Pending' COMMENT 'Pending | Attended | Absent',
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_training_participant` (`training_id`, `participant_id`),
  KEY `training_id` (`training_id`),
  KEY `participant_id` (`participant_id`),
  CONSTRAINT `fk_training_participants_training` FOREIGN KEY (`training_id`) REFERENCES `tbl_trainings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_training_participants_user` FOREIGN KEY (`participant_id`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4. Training checklist items
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_training_checklist_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `training_id` int(11) NOT NULL,
  `item_name` varchar(200) NOT NULL,
  `is_checked` int(11) NOT NULL DEFAULT '0',
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `training_id` (`training_id`),
  CONSTRAINT `fk_training_checklist_training` FOREIGN KEY (`training_id`) REFERENCES `tbl_trainings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 5. Training materials
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_training_materials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `training_id` int(11) NOT NULL,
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
  KEY `training_id` (`training_id`),
  KEY `uploaded_by` (`uploaded_by`),
  CONSTRAINT `fk_training_materials_training` FOREIGN KEY (`training_id`) REFERENCES `tbl_trainings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_training_materials_user` FOREIGN KEY (`uploaded_by`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 6. Ticket number sequence (per company, per month)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_ticket_sequences` (
  `company_id` int(11) NOT NULL,
  `period` char(6) NOT NULL COMMENT 'YYYYMM',
  `last_number` int(11) NOT NULL DEFAULT '0',
  `updated_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`company_id`, `period`),
  CONSTRAINT `fk_ticket_sequences_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 7. SLA terms (definition library)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_sla_terms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sla_name` varchar(100) NOT NULL,
  `response_hours` int(11) NOT NULL DEFAULT '24',
  `resolution_hours` int(11) NOT NULL DEFAULT '72',
  `company_id` int(11) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `fk_sla_terms_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 8. Warranty number sequence (per company, per month)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_warranty_sequences` (
  `company_id` int(11) NOT NULL,
  `period` char(6) NOT NULL COMMENT 'YYYYMM',
  `last_number` int(11) NOT NULL DEFAULT '0',
  `updated_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`company_id`, `period`),
  CONSTRAINT `fk_warranty_sequences_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 9. Warranties (defined before tickets: tickets reference them)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_warranties` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `warranty_no` varchar(40) NOT NULL,
  `product_service_id` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `sales_invoice_id` int(11) DEFAULT NULL,
  `start_date` varchar(20) DEFAULT NULL,
  `end_date` varchar(20) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Active' COMMENT 'Active | Expired | Claimed',
  `description` text DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_warranty_no` (`company_id`, `warranty_no`),
  KEY `company_id` (`company_id`),
  KEY `product_service_id` (`product_service_id`),
  KEY `customer_id` (`customer_id`),
  KEY `status` (`status`),
  CONSTRAINT `fk_warranties_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_warranties_product` FOREIGN KEY (`product_service_id`) REFERENCES `tbl_products_services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_warranties_customer` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customers_master` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 10. Support tickets
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_support_tickets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ticket_no` varchar(40) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `priority` varchar(20) NOT NULL DEFAULT 'Normal' COMMENT 'Low | Normal | High | Critical',
  `status` varchar(20) NOT NULL DEFAULT 'Open' COMMENT 'Open | In Progress | Resolved | Closed',
  `requester_id` int(11) DEFAULT NULL,
  `assignee_id` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `project_id` int(11) DEFAULT NULL,
  `warranty_id` int(11) DEFAULT NULL,
  `sla_term_id` int(11) DEFAULT NULL,
  `sla_response_due` varchar(20) DEFAULT NULL,
  `sla_resolution_due` varchar(20) DEFAULT NULL,
  `resolved_date` varchar(20) DEFAULT NULL,
  `closed_date` varchar(20) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_ticket_no` (`company_id`, `ticket_no`),
  KEY `company_id` (`company_id`),
  KEY `status` (`status`),
  KEY `assignee_id` (`assignee_id`),
  KEY `customer_id` (`customer_id`),
  KEY `project_id` (`project_id`),
  KEY `warranty_id` (`warranty_id`),
  CONSTRAINT `fk_support_tickets_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_support_tickets_requester` FOREIGN KEY (`requester_id`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_support_tickets_assignee` FOREIGN KEY (`assignee_id`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_support_tickets_customer` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customers_master` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_support_tickets_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_projects` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_support_tickets_warranty` FOREIGN KEY (`warranty_id`) REFERENCES `tbl_warranties` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_support_tickets_sla` FOREIGN KEY (`sla_term_id`) REFERENCES `tbl_sla_terms` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 11. Ticket logs (history)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_ticket_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ticket_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `notes` text DEFAULT NULL,
  `changed_by` int(11) DEFAULT NULL,
  `changed_date` varchar(30) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ticket_id` (`ticket_id`),
  KEY `changed_by` (`changed_by`),
  CONSTRAINT `fk_ticket_logs_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tbl_support_tickets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_ticket_logs_user` FOREIGN KEY (`changed_by`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 12. Main modules (19 training, 20 maintenance)
-- ------------------------------------------------------------
INSERT INTO `tbl_main_modules` (`id`, `name`, `del_status`)
VALUES (19, 'training', 'Live')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `tbl_main_modules` (`id`, `name`, `del_status`)
VALUES (20, 'maintenance', 'Live')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- ------------------------------------------------------------
-- 13. Training & Maintenance permission matrix (492-521 free)
-- ------------------------------------------------------------
INSERT IGNORE INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
(492, 'training', '', 'training', 0, 19, 'Live'),
(493, '', 'view', 'view', 492, NULL, 'Live'),
(494, '', 'add', 'add', 492, NULL, 'Live'),
(495, '', 'update', 'update', 492, NULL, 'Live'),
(496, '', 'delete', 'delete', 492, NULL, 'Live'),
(497, 'training_participant', '', 'training_participant', 0, 19, 'Live'),
(498, '', 'add', 'add', 497, NULL, 'Live'),
(499, '', 'update', 'update', 497, NULL, 'Live'),
(500, '', 'delete', 'delete', 497, NULL, 'Live'),
(501, 'training_checklist', '', 'training_checklist', 0, 19, 'Live'),
(502, '', 'add', 'add', 501, NULL, 'Live'),
(503, '', 'update', 'update', 501, NULL, 'Live'),
(504, '', 'delete', 'delete', 501, NULL, 'Live'),
(505, 'training_material', '', 'training_material', 0, 19, 'Live'),
(506, '', 'add', 'add', 505, NULL, 'Live'),
(507, '', 'view', 'view', 505, NULL, 'Live'),
(508, '', 'delete', 'delete', 505, NULL, 'Live'),
(509, 'support_ticket', '', 'support_ticket', 0, 20, 'Live'),
(510, '', 'view', 'view', 509, NULL, 'Live'),
(511, '', 'add', 'add', 509, NULL, 'Live'),
(512, '', 'update', 'update', 509, NULL, 'Live'),
(513, '', 'delete', 'delete', 509, NULL, 'Live'),
(514, 'warranty', '', 'warranty', 0, 20, 'Live'),
(515, '', 'view', 'view', 514, NULL, 'Live'),
(516, '', 'add', 'add', 514, NULL, 'Live'),
(517, '', 'update', 'update', 514, NULL, 'Live'),
(518, '', 'delete', 'delete', 514, NULL, 'Live'),
(519, 'maintenance_reminder', '', 'maintenance_reminder', 0, 20, 'Live'),
(520, '', 'view', 'view', 519, NULL, 'Live'),
(521, '', 'send', 'send', 519, NULL, 'Live');
