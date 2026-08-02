-- ============================================================
-- HNH ENTERPRISE - QUOTATION PHASE 4.3 MIGRATION
-- ------------------------------------------------------------
-- Run this ONCE on EXISTING installations.
-- Fresh installs should include the same structures (see
-- install/database.sql) before shipping Phase 4.3.
--
-- This migration is FULLY IDEMPOTENT and NON-DESTRUCTIVE:
--   * CREATE TABLE IF NOT EXISTS  -> never wipes existing data
--   * INSERT IGNORE access rows   -> re-runs are skipped, not failed
-- Safe to re-run at any time.
--
-- Scope (Phase 4.3 - Quotation Management only):
--   1. tbl_quotations       - quotation header
--   2. tbl_quotation_items  - quotation line items (from Products & Services)
--   3. tbl_access rows 451-455 for the Quotation menu (under new Sales
--      parent module "sales", main_module_id = 16). NOTE: main_module_id 6
--      ("sale") belongs to the legacy POS Sale module and is NOT reused.
--
-- NO Sales Order / Invoice / Payment / Accounting yet.
-- ============================================================

-- ------------------------------------------------------------
-- 1. Main module row (Sales parent)
-- ------------------------------------------------------------
INSERT IGNORE INTO `tbl_main_modules` (`id`, `name`) VALUES (16, 'sales');

-- ------------------------------------------------------------
-- 2. Quotation header
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_quotations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quotation_no` varchar(40) NOT NULL,
  `quotation_date` varchar(30) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `pic` varchar(150) DEFAULT NULL,
  `valid_until` varchar(30) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Draft' COMMENT 'Draft | Sent | Approved | Rejected | Expired',
  `notes` text DEFAULT NULL,
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `ppn_percent` decimal(5,2) NOT NULL DEFAULT '0.00' COMMENT 'PPN placeholder (percent)',
  `tax_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `grand_total` decimal(15,2) NOT NULL DEFAULT '0.00',
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_quotation_no` (`company_id`, `quotation_no`),
  KEY `company_id` (`company_id`),
  KEY `customer_id` (`customer_id`),
  KEY `status` (`status`),
  CONSTRAINT `fk_quotations_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_quotations_customer` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customers_master` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. Quotation line items
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_quotation_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quotation_id` int(11) NOT NULL,
  `product_service_id` int(11) DEFAULT NULL,
  `item_name` varchar(200) DEFAULT NULL,
  `qty` decimal(12,2) NOT NULL DEFAULT '1.00',
  `price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `quotation_id` (`quotation_id`),
  KEY `product_service_id` (`product_service_id`),
  CONSTRAINT `fk_quotation_items_quotation` FOREIGN KEY (`quotation_id`) REFERENCES `tbl_quotations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_quotation_items_product` FOREIGN KEY (`product_service_id`) REFERENCES `tbl_products_services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4. Access rows (Quotation menu under Sales)
--    ids 451+ are free (last used access id is 450)
-- ------------------------------------------------------------
INSERT IGNORE INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
(451, 'quotation', '', 'quotation', 0, 16, 'Live'),
(452, '', 'view', 'view', 451, NULL, 'Live'),
(453, '', 'add', 'add', 451, NULL, 'Live'),
(454, '', 'update', 'update', 451, NULL, 'Live'),
(455, '', 'delete', 'delete', 451, NULL, 'Live');

-- ------------------------------------------------------------
-- 5. Phase 4.3 enhancement columns (IDEMPOTENT on MySQL 8.x)
-- ------------------------------------------------------------
-- Add notes_customer (separate from the existing internal `notes`) so the
-- quotation can carry both an internal note and a customer-facing note.
-- MySQL 8.x has no ADD COLUMN IF NOT EXISTS, so guard via information_schema.
SET @qtn_col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_quotations' AND COLUMN_NAME = 'notes_customer');
SET @qtn_sql := IF(@qtn_col = 0, 'ALTER TABLE `tbl_quotations` ADD COLUMN `notes_customer` text DEFAULT NULL AFTER `notes`', 'SELECT 1');
PREPARE qtn_stmt FROM @qtn_sql;
EXECUTE qtn_stmt;
DEALLOCATE PREPARE qtn_stmt;

-- Add per-item description (free text besides the product/service name).
SET @qtn_itm_col := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_quotation_items' AND COLUMN_NAME = 'description');
SET @qtn_itm_sql := IF(@qtn_itm_col = 0, 'ALTER TABLE `tbl_quotation_items` ADD COLUMN `description` varchar(255) DEFAULT NULL AFTER `item_name`', 'SELECT 1');
PREPARE qtn_itm_stmt FROM @qtn_itm_sql;
EXECUTE qtn_itm_stmt;
DEALLOCATE PREPARE qtn_itm_stmt;

-- Refresh the status comment to include the Converted state used by the
-- Phase 4.3 status flow (Draft -> Sent -> Approved -> Converted | Rejected).
-- MODIFY is idempotent and non-destructive (data untouched).
ALTER TABLE `tbl_quotations`
  MODIFY `status` varchar(20) NOT NULL DEFAULT 'Draft' COMMENT 'Draft | Sent | Approved | Rejected | Expired | Converted';
