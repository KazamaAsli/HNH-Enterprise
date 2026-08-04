-- HNH Enterprise ERP
-- Phase 4.6 - Payment & Receivable
-- Safe to run repeatedly on installations that already include Phase 4.5.
--
-- The payment allocation table (tbl_sales_invoice_payment_allocations) was
-- already created by the Phase 4.5 migration as the "payment contract for
-- Phase 4.6". This migration only adds the Payment main module and its
-- permission matrix. Payment recording on an invoice reuses the Sales
-- Invoice update permission (scope 461) and links to an income transaction
-- already recorded in the Finance module (cash creation stays owned by Finance).
--
-- Idempotent and non-destructive: main module uses an upsert and access rows
-- are INSERT IGNORE, so re-runs are skipped, not failed.

-- Payment main module (roadmap MODULES list includes Payment).
INSERT INTO `tbl_main_modules` (`id`, `name`, `del_status`)
VALUES (17, 'payment', 'Live')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Payment permission matrix: Payment History, Receivable, Aging, Reminder.
-- ids 466-473 are free (last used access id is 465 from Phase 4.5).
INSERT IGNORE INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
(466, 'payment', '', 'payment', 0, 17, 'Live'),
(467, '', 'view', 'view', 466, NULL, 'Live'),
(468, 'receivable', '', 'receivable', 0, 17, 'Live'),
(469, '', 'view', 'view', 468, NULL, 'Live'),
(470, 'aging', '', 'aging', 0, 17, 'Live'),
(471, '', 'view', 'view', 470, NULL, 'Live'),
(472, 'reminder', '', 'reminder', 0, 17, 'Live'),
(473, '', 'view', 'view', 472, NULL, 'Live'),
(474, '', 'update', 'update', 472, NULL, 'Live');
