-- ============================================================
-- HNH ENTERPRISE - PHASE 4.9 ACCOUNTING FOUNDATION MIGRATION
-- ------------------------------------------------------------
-- Run this on existing installations to add the accounting
-- foundation (double-entry bookkeeping). Idempotent and
-- non-destructive (MySQL 8.0).
--
-- Scope:
--   1. tbl_chart_of_accounts      - Chart of Accounts master (NEW)
--   2. tbl_journals               - journal headers (NEW)
--   3. tbl_journal_lines          - journal detail lines (NEW)
--   4. tbl_accounting_closings    - period close tracking (NEW)
--   5. tbl_accounting_sequences   - journal number reservation (NEW)
--   6. tbl_finance_categories     - add account_id mapping
--   7. tbl_access (527-550)       - accounting permission matrix
--   8. tbl_main_modules (21)      - accounting main module
-- ============================================================

-- ------------------------------------------------------------
-- 1. Chart of Accounts
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_chart_of_accounts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `account_code` varchar(20) NOT NULL,
  `account_name` varchar(200) NOT NULL,
  `account_type` varchar(20) NOT NULL COMMENT 'Asset | Liability | Equity | Revenue | Expense',
  `is_system` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = required by journal engine',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_account_code` (`company_id`, `account_code`),
  KEY `company_id` (`company_id`),
  KEY `account_type` (`account_type`),
  CONSTRAINT `fk_coa_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. Journals (headers)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_journals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `journal_no` varchar(30) NOT NULL,
  `journal_date` varchar(20) DEFAULT NULL,
  `source_type` varchar(30) NOT NULL COMMENT 'finance_income | finance_expense | sales_invoice | payment | manual | closing | opening',
  `source_id` int(11) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_journal_no` (`company_id`, `journal_no`),
  UNIQUE KEY `uq_company_source` (`company_id`, `source_type`, `source_id`),
  KEY `company_id` (`company_id`),
  KEY `journal_date` (`journal_date`),
  KEY `source_type` (`source_type`),
  KEY `source_id` (`source_id`),
  CONSTRAINT `fk_journals_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. Journal lines (double-entry detail)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_journal_lines` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `journal_id` int(11) NOT NULL,
  `account_id` int(11) NOT NULL,
  `debit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `credit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `company_id` int(11) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `journal_id` (`journal_id`),
  KEY `account_id` (`account_id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `fk_journal_lines_journal` FOREIGN KEY (`journal_id`) REFERENCES `tbl_journals` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_journal_lines_account` FOREIGN KEY (`account_id`) REFERENCES `tbl_chart_of_accounts` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_journal_lines_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Ensure the source-uniqueness key exists (added after the first draft of
-- this migration; harmless on fresh installs).
SET @has := (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_journals' AND INDEX_NAME = 'uq_company_source');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_journals` ADD UNIQUE KEY `uq_company_source` (`company_id`, `source_type`, `source_id`)',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- ------------------------------------------------------------
-- 4. Accounting closings (period tracking)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_accounting_closings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `period` char(7) NOT NULL COMMENT 'YYYY-MM',
  `status` varchar(15) NOT NULL DEFAULT 'Open' COMMENT 'Open | Closed',
  `closed_by` int(11) DEFAULT NULL,
  `closed_date` varchar(30) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_period` (`company_id`, `period`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `fk_closings_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4b. Journal number sequences (JRN-YYYYMM-000001)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tbl_accounting_sequences` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `period` char(7) NOT NULL COMMENT 'YYYY-MM',
  `last_number` int(11) NOT NULL DEFAULT '0',
  `updated_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_seq_period` (`company_id`, `period`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `fk_accounting_sequences_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 5. Finance categories: account mapping
-- ------------------------------------------------------------
SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_finance_categories' AND COLUMN_NAME = 'account_id');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_finance_categories` ADD COLUMN `account_id` int(11) DEFAULT NULL AFTER `type`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- ------------------------------------------------------------
-- 6. Main module 21 (accounting)
-- ------------------------------------------------------------
INSERT INTO `tbl_main_modules` (`id`, `name`) VALUES (21, 'accounting')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- ------------------------------------------------------------
-- 7. Access matrix 527-547
-- ------------------------------------------------------------
INSERT INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
(527, 'accounting', '', 'accounting', 0, 21, 'Live'),
(528, '', 'view', 'view', 527, NULL, 'Live'),
(529, '', 'add', 'add', 527, NULL, 'Live'),
(530, '', 'update', 'update', 527, NULL, 'Live'),
(531, '', 'delete', 'delete', 527, NULL, 'Live'),
(532, 'chart_of_accounts', '', 'chart_of_accounts', 0, 21, 'Live'),
(533, '', 'view', 'view', 532, NULL, 'Live'),
(534, '', 'add', 'add', 532, NULL, 'Live'),
(535, '', 'update', 'update', 532, NULL, 'Live'),
(536, '', 'delete', 'delete', 532, NULL, 'Live'),
(537, 'journal', '', 'journal', 0, 21, 'Live'),
(538, '', 'view', 'view', 537, NULL, 'Live'),
(539, '', 'add', 'add', 537, NULL, 'Live'),
(540, '', 'update', 'update', 537, NULL, 'Live'),
(541, '', 'delete', 'delete', 537, NULL, 'Live'),
(542, 'general_ledger', '', 'general_ledger', 0, 21, 'Live'),
(543, '', 'view', 'view', 542, NULL, 'Live'),
(544, 'trial_balance', '', 'trial_balance', 0, 21, 'Live'),
(545, '', 'view', 'view', 544, NULL, 'Live'),
(546, 'closing', '', 'closing', 0, 21, 'Live'),
(547, '', 'update', 'update', 546, NULL, 'Live'),
(548, 'profit_loss', '', 'profit_loss', 0, 21, 'Live'),
(549, '', 'view', 'view', 548, NULL, 'Live'),
(550, 'balance_sheet', '', 'balance_sheet', 0, 21, 'Live'),
(551, '', 'view', 'view', 550, NULL, 'Live'),
(552, 'cash_flow', '', 'cash_flow', 0, 21, 'Live'),
(553, '', 'view', 'view', 552, NULL, 'Live')
ON DUPLICATE KEY UPDATE `module_name` = VALUES(`module_name`);

-- ------------------------------------------------------------
-- 8. Default Chart of Accounts per company (idempotent)
-- ------------------------------------------------------------
INSERT INTO `tbl_chart_of_accounts`
  (`account_code`, `account_name`, `account_type`, `is_system`, `is_active`, `company_id`, `created_date`, `del_status`)
SELECT v.code, v.name, v.type, v.is_system, 1, c.id, NOW(), 'Live'
FROM `tbl_companies` c
JOIN (
  SELECT '1000' AS code, 'Kas' AS name, 'Asset' AS type, 1 AS is_system
  UNION ALL SELECT '1100', 'Piutang Usaha', 'Asset', 1
  UNION ALL SELECT '1200', 'Persediaan', 'Asset', 0
  UNION ALL SELECT '1300', 'Aset Tetap', 'Asset', 0
  UNION ALL SELECT '2000', 'Hutang Usaha', 'Liability', 1
  UNION ALL SELECT '2100', 'Hutang Pajak', 'Liability', 0
  UNION ALL SELECT '3000', 'Modal', 'Equity', 1
  UNION ALL SELECT '3100', 'Laba Ditahan', 'Equity', 1
  UNION ALL SELECT '4000', 'Pendapatan Penjualan', 'Revenue', 1
  UNION ALL SELECT '4100', 'Pendapatan Lain-lain', 'Revenue', 1
  UNION ALL SELECT '5000', 'Beban Operasional', 'Expense', 1
  UNION ALL SELECT '5100', 'Beban Gaji', 'Expense', 0
  UNION ALL SELECT '5200', 'Beban Sewa', 'Expense', 0
  UNION ALL SELECT '5300', 'Beban Transport', 'Expense', 0
  UNION ALL SELECT '5400', 'Beban Internet & Listrik', 'Expense', 0
  UNION ALL SELECT '5500', 'Beban Pemasaran', 'Expense', 0
) v
WHERE NOT EXISTS (
  SELECT 1 FROM `tbl_chart_of_accounts` coa
  WHERE coa.company_id = c.id AND coa.account_code = v.code AND coa.del_status = 'Live'
);
