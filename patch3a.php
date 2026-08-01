<?php
// Phase 3 - CRM Database patch for both SQL files
$files = array('install/database.sql', 'install/includes/database.sql');

// --- CRM tables DDL ---
$tables = <<<'SQL'

-- --------------------------------------------------------
-- HNH ENTERPRISE CRM (Phase 3)
-- --------------------------------------------------------

-- Table structure for table `tbl_crm_leads`
DROP TABLE IF EXISTS `tbl_crm_leads`;
CREATE TABLE `tbl_crm_leads` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `lead_number` varchar(30) NOT NULL,
  `company_name` varchar(200) DEFAULT NULL,
  `owner_id` int(11) DEFAULT NULL,
  `pic` varchar(120) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `whatsapp` varchar(50) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `business_type` varchar(120) DEFAULT NULL,
  `source` varchar(120) DEFAULT NULL,
  `interest_product_id` int(11) DEFAULT NULL,
  `interest_service_id` int(11) DEFAULT NULL,
  `status` varchar(30) DEFAULT 'New',
  `priority` varchar(20) DEFAULT 'Medium',
  `sales_pic_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  KEY `owner_id` (`owner_id`),
  KEY `sales_pic_id` (`sales_pic_id`),
  KEY `interest_product_id` (`interest_product_id`),
  KEY `interest_service_id` (`interest_service_id`),
  KEY `status` (`status`),
  CONSTRAINT `fk_crm_leads_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_crm_leads_owner` FOREIGN KEY (`owner_id`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_crm_leads_sales_pic` FOREIGN KEY (`sales_pic_id`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `tbl_crm_companies`
DROP TABLE IF EXISTS `tbl_crm_companies`;
CREATE TABLE `tbl_crm_companies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `business_type` varchar(120) DEFAULT NULL,
  `owner_id` int(11) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `whatsapp` varchar(50) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `website` varchar(200) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  KEY `owner_id` (`owner_id`),
  CONSTRAINT `fk_crm_companies_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `tbl_crm_contacts`
DROP TABLE IF EXISTS `tbl_crm_contacts`;
CREATE TABLE `tbl_crm_contacts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `crm_company_id` int(11) DEFAULT NULL,
  `lead_id` int(11) DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `position` varchar(120) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `whatsapp` varchar(50) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `is_primary` varchar(10) DEFAULT 'No',
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `crm_company_id` (`crm_company_id`),
  KEY `lead_id` (`lead_id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `fk_crm_contacts_company` FOREIGN KEY (`crm_company_id`) REFERENCES `tbl_crm_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_crm_contacts_lead` FOREIGN KEY (`lead_id`) REFERENCES `tbl_crm_leads` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `tbl_crm_activities`
DROP TABLE IF EXISTS `tbl_crm_activities`;
CREATE TABLE `tbl_crm_activities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `lead_id` int(11) DEFAULT NULL,
  `activity_type` varchar(50) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `activity_date` varchar(20) DEFAULT NULL,
  `activity_time` varchar(20) DEFAULT NULL,
  `pic_id` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `lead_id` (`lead_id`),
  KEY `pic_id` (`pic_id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `fk_crm_activities_lead` FOREIGN KEY (`lead_id`) REFERENCES `tbl_crm_leads` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `tbl_crm_follow_ups`
DROP TABLE IF EXISTS `tbl_crm_follow_ups`;
CREATE TABLE `tbl_crm_follow_ups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `lead_id` int(11) DEFAULT NULL,
  `follow_up_date` varchar(20) DEFAULT NULL,
  `follow_up_time` varchar(20) DEFAULT NULL,
  `pic_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `reminder` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `lead_id` (`lead_id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `fk_crm_follow_ups_lead` FOREIGN KEY (`lead_id`) REFERENCES `tbl_crm_leads` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table structure for table `tbl_crm_timeline`
DROP TABLE IF EXISTS `tbl_crm_timeline`;
CREATE TABLE `tbl_crm_timeline` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `lead_id` int(11) DEFAULT NULL,
  `event_type` varchar(50) DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `event_date` varchar(30) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `lead_id` (`lead_id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `fk_crm_timeline_lead` FOREIGN KEY (`lead_id`) REFERENCES `tbl_crm_leads` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

// --- Access rows 380-408 ---
$access = "(380, 'crm', '', 'crm', 0, 12, 'Live'),\n"
    . "(381, '', 'view', 'view', 380, NULL, 'Live'),\n"
    . "(382, 'crm_leads', '', 'crm_leads', 0, 12, 'Live'),\n"
    . "(383, '', 'view', 'view', 382, NULL, 'Live'),\n"
    . "(384, '', 'add', 'add', 382, NULL, 'Live'),\n"
    . "(385, '', 'update', 'update', 382, NULL, 'Live'),\n"
    . "(386, '', 'delete', 'delete', 382, NULL, 'Live'),\n"
    . "(387, 'crm_companies', '', 'crm_companies', 0, 12, 'Live'),\n"
    . "(388, '', 'view', 'view', 387, NULL, 'Live'),\n"
    . "(389, '', 'add', 'add', 387, NULL, 'Live'),\n"
    . "(390, '', 'update', 'update', 387, NULL, 'Live'),\n"
    . "(391, '', 'delete', 'delete', 387, NULL, 'Live'),\n"
    . "(392, 'crm_contacts', '', 'crm_contacts', 0, 12, 'Live'),\n"
    . "(393, '', 'view', 'view', 392, NULL, 'Live'),\n"
    . "(394, '', 'add', 'add', 392, NULL, 'Live'),\n"
    . "(395, '', 'update', 'update', 392, NULL, 'Live'),\n"
    . "(396, '', 'delete', 'delete', 392, NULL, 'Live'),\n"
    . "(397, 'crm_activities', '', 'crm_activities', 0, 12, 'Live'),\n"
    . "(398, '', 'view', 'view', 397, NULL, 'Live'),\n"
    . "(399, '', 'add', 'add', 397, NULL, 'Live'),\n"
    . "(400, '', 'update', 'update', 397, NULL, 'Live'),\n"
    . "(401, '', 'delete', 'delete', 397, NULL, 'Live'),\n"
    . "(402, 'crm_follow_ups', '', 'crm_follow_ups', 0, 12, 'Live'),\n"
    . "(403, '', 'view', 'view', 402, NULL, 'Live'),\n"
    . "(404, '', 'add', 'add', 402, NULL, 'Live'),\n"
    . "(405, '', 'update', 'update', 402, NULL, 'Live'),\n"
    . "(406, '', 'delete', 'delete', 402, NULL, 'Live'),\n"
    . "(407, 'crm_timeline', '', 'crm_timeline', 0, 12, 'Live'),\n"
    . "(408, '', 'view', 'view', 407, NULL, 'Live');";

foreach ($files as $file) {
    $sql = file_get_contents($file);
    if ($sql === false) { echo "FAIL read $file\n"; continue; }

    // 1. Append CRM tables before the final SET statements (after last ; of data)
    // Find the end-of-file marker region; simply append before trailing dump-footer
    if (preg_match('/(\/\*!40101 SET SQL_MODE=@OLD_SQL_MODE \*\/;)/', $sql, $m)) {
        $sql = str_replace($m[1], $tables . "\n" . $m[1], $sql);
        echo "$file: tables appended before dump footer\n";
    } else {
        // fallback: append at end
        $sql = rtrim($sql) . "\n" . $tables . "\n";
        echo "$file: tables appended at end (no footer found)\n";
    }

    // 2. Extend tbl_access insert: replace the final access row terminator
    if (preg_match('/\(379, \x27\x27, \x27delete\x27, \x27delete\x27, 375, NULL, \x27Live\x27\);/', $sql)) {
        $sql = preg_replace('/\(379, \x27\x27, \x27delete\x27, \x27delete\x27, 375, NULL, \x27Live\x27\);/', "(379, '', 'delete', 'delete', 375, NULL, 'Live'),\n" . $access, $sql, 1);
        echo "$file: access rows 380-408 added\n";
    } else {
        // tab-indented variant (includes file)
        if (preg_match("/\(379, '', 'delete', 'delete', 375, NULL, 'Live'\);/", $sql)) {
            $sql = preg_replace("/\(379, '', 'delete', 'delete', 375, NULL, 'Live'\);/", "(379, '', 'delete', 'delete', 375, NULL, 'Live'),\n" . $access, $sql, 1);
            echo "$file: access rows 380-408 added (tab variant)\n";
        } else {
            echo "$file: WARNING - access terminator not found!\n";
        }
    }

    file_put_contents($file, $sql);
}
echo "DONE\n";
