-- ============================================================
-- HNH ENTERPRISE - FINANCE PHASE 4.1 (KAS HNH ENTERPRISE) MIGRATION
-- ------------------------------------------------------------
-- Run this ONCE on EXISTING installations.
-- Fresh installs should include the same structures (see
-- install/database.sql) before shipping Phase 4.1.
--
-- This migration is FULLY IDEMPOTENT and NON-DESTRUCTIVE:
--   * CREATE TABLE IF NOT EXISTS  -> never wipes existing data
--   * seeds guarded by NOT EXISTS  -> never duplicates categories
--   * INSERT IGNORE access rows   -> re-runs are skipped, not failed
--   * ON DUPLICATE KEY UPDATE     -> main module upsert
-- Safe to re-run at any time.
--
-- Scope (Phase 4.1 - Finance Foundation / Kas only):
--   1. tbl_finance_categories   - income & expense categories (seeded)
--   2. tbl_finance_transactions - cash income / expense ledger (no balance
--      enforced; transactions come from real activity only)
--   3. tbl_access rows + tbl_main_modules for the Finance menu
--
-- NO accounting / GL / journal / balance sheet in this phase.
-- ============================================================

-- ------------------------------------------------------------
-- 1. Finance categories
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_finance_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'income' COMMENT 'income | expense',
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  KEY `type` (`type`),
  CONSTRAINT `fk_finance_categories_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. Finance transactions (cash ledger)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_finance_transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `transaction_no` varchar(30) NOT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'income' COMMENT 'income | expense',
  `category_id` int(11) DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL DEFAULT 0,
  `note` text DEFAULT NULL,
  `transaction_date` varchar(20) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_tx_no` (`company_id`, `transaction_no`),
  KEY `company_id` (`company_id`),
  KEY `category_id` (`category_id`),
  KEY `type` (`type`),
  KEY `transaction_date` (`transaction_date`),
  CONSTRAINT `fk_finance_tx_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_finance_tx_category` FOREIGN KEY (`category_id`) REFERENCES `tbl_finance_categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. Seed categories (per existing company, only if missing)
-- ------------------------------------------------------------
INSERT INTO `tbl_finance_categories` (`name`, `type`, `company_id`, `created_date`, `del_status`)
SELECT c.name, 'income', comp.id, NOW(), 'Live'
FROM (
  SELECT 'Penjualan SeePOS' AS name UNION ALL SELECT 'Training' UNION ALL
  SELECT 'Maintenance' UNION ALL SELECT 'Backup' UNION ALL
  SELECT 'Custom Report' UNION ALL SELECT 'Lainnya'
) c
CROSS JOIN `tbl_companies` comp
WHERE NOT EXISTS (
  SELECT 1 FROM `tbl_finance_categories` fc
  WHERE fc.company_id = comp.id AND fc.type = 'income' AND fc.name = c.name
);

INSERT INTO `tbl_finance_categories` (`name`, `type`, `company_id`, `created_date`, `del_status`)
SELECT c.name, 'expense', comp.id, NOW(), 'Live'
FROM (
  SELECT 'Operasional' AS name UNION ALL SELECT 'Internet' UNION ALL
  SELECT 'Listrik' UNION ALL SELECT 'Transport' UNION ALL
  SELECT 'Peralatan' UNION ALL SELECT 'Domain Hosting' UNION ALL
  SELECT 'Marketing' UNION ALL SELECT 'Lainnya'
) c
CROSS JOIN `tbl_companies` comp
WHERE NOT EXISTS (
  SELECT 1 FROM `tbl_finance_categories` fc
  WHERE fc.company_id = comp.id AND fc.type = 'expense' AND fc.name = c.name
);

-- ------------------------------------------------------------
-- 4. Main module + access rows (Finance menu)
--    ids 425+ are free (last used access id is 408; timezone rows use 409-424)
-- ------------------------------------------------------------
INSERT INTO `tbl_main_modules` (`id`, `name`, `del_status`)
VALUES (15, 'finance', 'Live')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- INSERT IGNORE: idempotent re-runs (the access rows 425-445 are already
-- present after the first successful run; duplicates must be skipped, not failed).
INSERT IGNORE INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
(425, 'finance', '', 'finance', 0, 15, 'Live'),
(426, '', 'view', 'view', 425, NULL, 'Live'),
(427, 'finance_kas', '', 'finance_kas', 0, 15, 'Live'),
(428, '', 'view', 'view', 427, NULL, 'Live'),
(429, 'finance_income', '', 'finance_income', 0, 15, 'Live'),
(430, '', 'view', 'view', 429, NULL, 'Live'),
(431, '', 'add', 'add', 429, NULL, 'Live'),
(432, '', 'update', 'update', 429, NULL, 'Live'),
(433, '', 'delete', 'delete', 429, NULL, 'Live'),
(434, 'finance_expense', '', 'finance_expense', 0, 15, 'Live'),
(435, '', 'view', 'view', 434, NULL, 'Live'),
(436, '', 'add', 'add', 434, NULL, 'Live'),
(437, '', 'update', 'update', 434, NULL, 'Live'),
(438, '', 'delete', 'delete', 434, NULL, 'Live'),
(439, 'finance_mutation', '', 'finance_mutation', 0, 15, 'Live'),
(440, '', 'view', 'view', 439, NULL, 'Live'),
(441, 'finance_category', '', 'finance_category', 0, 15, 'Live'),
(442, '', 'view', 'view', 441, NULL, 'Live'),
(443, '', 'add', 'add', 441, NULL, 'Live'),
(444, '', 'update', 'update', 441, NULL, 'Live'),
(445, '', 'delete', 'delete', 441, NULL, 'Live');
