-- ============================================================
-- HNH ENTERPRISE - CRM PHASE 3.1 (UAT IMPROVEMENT) MIGRATION
-- ------------------------------------------------------------
-- Run this once on EXISTING installations only.
-- Fresh installs already include these columns in install/database.sql
-- and install/includes/database.sql.
--
-- Changes (per UAT Phase 3.1):
--   1. Leads:   free-text `owner` (business owner, not a system user)
--   2. Leads:   `lead_date` (user-selectable, default today)
--   3. Activities: free-text `pic_name` (business PIC)
--   4. Follow-ups: free-text `pic_name` (business PIC)
--   5. CRM Companies: free-text `owner` (business owner)
--
-- The old *_id columns (owner_id, pic_id) are kept for historical
-- reference; new records will only fill the free-text columns.
-- ============================================================

ALTER TABLE `tbl_crm_leads`
  ADD COLUMN `owner` varchar(120) DEFAULT NULL COMMENT 'Free-text business owner (not a system user)' AFTER `owner_id`,
  ADD COLUMN `lead_date` varchar(20) DEFAULT NULL COMMENT 'Business lead date, user-selectable' AFTER `pic`;

ALTER TABLE `tbl_crm_activities`
  ADD COLUMN `pic_name` varchar(120) DEFAULT NULL COMMENT 'Free-text business PIC (not a system user)' AFTER `pic_id`;

ALTER TABLE `tbl_crm_follow_ups`
  ADD COLUMN `pic_name` varchar(120) DEFAULT NULL COMMENT 'Free-text business PIC (not a system user)' AFTER `pic_id`;

ALTER TABLE `tbl_crm_companies`
  ADD COLUMN `owner` varchar(120) DEFAULT NULL COMMENT 'Free-text business owner (not a system user)' AFTER `owner_id`;

-- ---- Backfill legacy references so existing records keep readable names ----
UPDATE `tbl_crm_leads` l
  LEFT JOIN `tbl_users` u ON u.id = l.owner_id
  SET l.owner = u.full_name
  WHERE l.owner_id IS NOT NULL AND (l.owner IS NULL OR l.owner = '');

UPDATE `tbl_crm_companies` c
  LEFT JOIN `tbl_users` u ON u.id = c.owner_id
  SET c.owner = u.full_name
  WHERE c.owner_id IS NOT NULL AND (c.owner IS NULL OR c.owner = '');

UPDATE `tbl_crm_activities` a
  LEFT JOIN `tbl_users` u ON u.id = a.pic_id
  SET a.pic_name = u.full_name
  WHERE a.pic_id IS NOT NULL AND (a.pic_name IS NULL OR a.pic_name = '');

UPDATE `tbl_crm_follow_ups` f
  LEFT JOIN `tbl_users` u ON u.id = f.pic_id
  SET f.pic_name = u.full_name
  WHERE f.pic_id IS NOT NULL AND (f.pic_name IS NULL OR f.pic_name = '');

-- Lead date defaults to the lead creation date for historical records
UPDATE `tbl_crm_leads`
  SET lead_date = DATE(created_date)
  WHERE (lead_date IS NULL OR lead_date = '') AND created_date IS NOT NULL AND created_date != '';
