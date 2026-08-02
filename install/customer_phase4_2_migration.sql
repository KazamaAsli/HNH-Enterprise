-- ============================================================
-- HNH ENTERPRISE - CUSTOMER PHASE 4.2 (MASTER CUSTOMER) MIGRATION
-- ------------------------------------------------------------
-- Run this ONCE on EXISTING installations.
-- Fresh installs should include the same structures (see
-- install/database.sql) before shipping Phase 4.2.
--
-- This migration is FULLY IDEMPOTENT and NON-DESTRUCTIVE:
--   * CREATE TABLE IF NOT EXISTS  -> never wipes existing data
--   * INSERT IGNORE access rows   -> re-runs are skipped, not failed
-- Safe to re-run at any time.
--
-- Scope (Phase 4.2 - Customer Management Foundation only):
--   1. tbl_customers_master - Master Customer (single source of truth
--      for CRM, Quotation, Sales Order, Invoice, Payment, Project,
--      Maintenance in future phases). NOTE: the legacy POS
--      tbl_customers (walk-in table) is intentionally NOT touched.
--   2. tbl_access rows 446-450 for the Customers menu (under CRM,
--      main_module_id = 12).
--
-- NO Quotation / Sales Order / Invoice / Payment / Project yet.
-- ============================================================

-- ------------------------------------------------------------
-- 1. Master customers
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_customers_master` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_code` varchar(30) NOT NULL,
  `company_name` varchar(200) NOT NULL,
  `contact_person` varchar(150) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `whatsapp` varchar(50) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `npwp` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Active' COMMENT 'Active | Inactive',
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_customer_code` (`company_id`, `customer_code`),
  KEY `company_id` (`company_id`),
  KEY `status` (`status`),
  CONSTRAINT `fk_customers_master_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. Access rows (Customers menu under CRM)
--    ids 446+ are free (last used access id is 445)
-- ------------------------------------------------------------
-- INSERT IGNORE: idempotent re-runs (the access rows 446-450 are
-- already present after the first successful run).
INSERT IGNORE INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
(446, 'customer', '', 'customer', 0, 12, 'Live'),
(447, '', 'view', 'view', 446, NULL, 'Live'),
(448, '', 'add', 'add', 446, NULL, 'Live'),
(449, '', 'update', 'update', 446, NULL, 'Live'),
(450, '', 'delete', 'delete', 446, NULL, 'Live');
