-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               9.7.1 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table database.integration_config
CREATE TABLE IF NOT EXISTS `integration_config` (
  `id` int NOT NULL AUTO_INCREMENT,
  `integration_type` varchar(50) NOT NULL,
  `is_active` tinyint(1) DEFAULT '0',
  `config_data` text,
  `last_sync` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `integration_type` (`integration_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table database.integration_config: ~0 rows (approximately)

-- Dumping structure for table database.integration_logs
CREATE TABLE IF NOT EXISTS `integration_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `integration_type` varchar(50) NOT NULL,
  `action` varchar(100) NOT NULL,
  `status` enum('success','error','pending') NOT NULL,
  `message` text,
  `request_data` text,
  `response_data` text,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `integration_type` (`integration_type`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table database.integration_logs: ~0 rows (approximately)

-- Dumping structure for table database.jurnal_entity_mappings
CREATE TABLE IF NOT EXISTS `jurnal_entity_mappings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `entity_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `local_id` bigint unsigned NOT NULL,
  `jurnal_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jurnal_entity_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_synced_at` timestamp NULL DEFAULT NULL,
  `local_snapshot` json DEFAULT NULL,
  `jurnal_snapshot` json DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `has_conflict` tinyint(1) NOT NULL DEFAULT '0',
  `conflict_reason` text COLLATE utf8mb4_unicode_ci,
  `conflict_detected_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_local_entity` (`entity_type`,`local_id`),
  KEY `idx_entity_type` (`entity_type`),
  KEY `idx_local_id` (`local_id`),
  KEY `idx_jurnal_id` (`jurnal_id`),
  KEY `idx_is_active` (`is_active`),
  KEY `idx_has_conflict` (`has_conflict`),
  KEY `idx_jurnal_entity` (`jurnal_id`,`jurnal_entity_type`),
  KEY `idx_entity_active` (`entity_type`,`is_active`),
  KEY `idx_last_synced` (`last_synced_at`),
  KEY `idx_conflict_created` (`has_conflict`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.jurnal_entity_mappings: ~0 rows (approximately)

-- Dumping structure for table database.jurnal_oauth_tokens
CREATE TABLE IF NOT EXISTS `jurnal_oauth_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `access_token` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `refresh_token` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Bearer',
  `expires_at` timestamp NOT NULL,
  `expires_in` int DEFAULT NULL,
  `scope` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_used_at` timestamp NULL DEFAULT NULL,
  `usage_count` int NOT NULL DEFAULT '0',
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_is_active` (`is_active`),
  KEY `idx_expires_at` (`expires_at`),
  KEY `idx_active_expired` (`is_active`,`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.jurnal_oauth_tokens: ~0 rows (approximately)

-- Dumping structure for table database.jurnal_sync_logs
CREATE TABLE IF NOT EXISTS `jurnal_sync_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sync_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `local_id` bigint unsigned NOT NULL,
  `jurnal_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direction` enum('to_jurnal','from_jurnal') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','processing','success','failed') COLLATE utf8mb4_unicode_ci NOT NULL,
  `request_payload` json DEFAULT NULL,
  `response_payload` json DEFAULT NULL,
  `http_method` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `endpoint` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `http_status_code` int DEFAULT NULL,
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `error_code` text COLLATE utf8mb4_unicode_ci,
  `error_details` json DEFAULT NULL,
  `retry_count` int NOT NULL DEFAULT '0',
  `next_retry_at` timestamp NULL DEFAULT NULL,
  `last_retry_at` timestamp NULL DEFAULT NULL,
  `synced_at` timestamp NULL DEFAULT NULL,
  `duration_ms` int DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `batch_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_sync_id` (`sync_id`),
  KEY `idx_entity_type` (`entity_type`),
  KEY `idx_local_id` (`local_id`),
  KEY `idx_jurnal_id` (`jurnal_id`),
  KEY `idx_direction` (`direction`),
  KEY `idx_status` (`status`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_batch_id` (`batch_id`),
  KEY `idx_entity_local` (`entity_type`,`local_id`),
  KEY `idx_entity_status` (`entity_type`,`status`),
  KEY `idx_status_created` (`status`,`created_at`),
  KEY `idx_status_retry` (`status`,`next_retry_at`),
  KEY `idx_synced_at` (`synced_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.jurnal_sync_logs: ~0 rows (approximately)

-- Dumping structure for table database.midtrans_payment_logs
CREATE TABLE IF NOT EXISTS `midtrans_payment_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `midtrans_transaction_id` bigint unsigned DEFAULT NULL,
  `order_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `request_payload` json DEFAULT NULL,
  `response_payload` json DEFAULT NULL,
  `http_method` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `endpoint` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `http_status_code` int DEFAULT NULL,
  `response_time_ms` int DEFAULT NULL,
  `is_error` tinyint(1) NOT NULL DEFAULT '0',
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `error_trace` text COLLATE utf8mb4_unicode_ci,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_midtrans_transaction` (`midtrans_transaction_id`),
  KEY `idx_order_id` (`order_id`),
  KEY `idx_transaction_id` (`transaction_id`),
  KEY `idx_event_type` (`event_type`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_is_error` (`is_error`),
  KEY `idx_event_created` (`event_type`,`created_at`),
  KEY `idx_error_created` (`is_error`,`created_at`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `fk_paymentlog_transaction` FOREIGN KEY (`midtrans_transaction_id`) REFERENCES `midtrans_transactions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.midtrans_payment_logs: ~0 rows (approximately)

-- Dumping structure for table database.midtrans_transactions
CREATE TABLE IF NOT EXISTS `midtrans_transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sale_id` bigint unsigned DEFAULT NULL,
  `transaction_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fraud_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gross_amount` decimal(15,2) NOT NULL,
  `currency` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'IDR',
  `customer_email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `va_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bill_key` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `biller_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_time` timestamp NULL DEFAULT NULL,
  `settlement_time` timestamp NULL DEFAULT NULL,
  `expiry_time` timestamp NULL DEFAULT NULL,
  `snap_token` text COLLATE utf8mb4_unicode_ci,
  `snap_redirect_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `charge_response` json DEFAULT NULL,
  `notification_payload` json DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `status_message` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `retry_count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_midtrans_order_id` (`order_id`),
  UNIQUE KEY `uk_midtrans_transaction_id` (`transaction_id`),
  KEY `idx_sale_id` (`sale_id`),
  KEY `idx_transaction_status` (`transaction_status`),
  KEY `idx_fraud_status` (`fraud_status`),
  KEY `idx_customer_email` (`customer_email`),
  KEY `idx_settlement_time` (`settlement_time`),
  KEY `idx_status_created` (`transaction_status`,`created_at`),
  KEY `idx_email_created` (`customer_email`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.midtrans_transactions: ~0 rows (approximately)

-- Dumping structure for table database.midtrans_webhooks
CREATE TABLE IF NOT EXISTS `midtrans_webhooks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` json NOT NULL,
  `raw_payload` text COLLATE utf8mb4_unicode_ci,
  `signature_key` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `processing_status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `processed_at` timestamp NULL DEFAULT NULL,
  `processing_attempts` int NOT NULL DEFAULT '0',
  `processing_error` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `headers` text COLLATE utf8mb4_unicode_ci,
  `response_code` int DEFAULT NULL,
  `response_message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order_id` (`order_id`),
  KEY `idx_transaction_id` (`transaction_id`),
  KEY `idx_transaction_status` (`transaction_status`),
  KEY `idx_verified` (`is_verified`),
  KEY `idx_processing_status` (`processing_status`),
  KEY `idx_processing_created` (`processing_status`,`created_at`),
  KEY `idx_verified_processing` (`is_verified`,`processing_status`),
  KEY `idx_processed_at` (`processed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.midtrans_webhooks: ~0 rows (approximately)

-- Dumping structure for table database.oauth_access_tokens
CREATE TABLE IF NOT EXISTS `oauth_access_tokens` (
  `access_token` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_id` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expires` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `scope` varchar(4000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`access_token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.oauth_access_tokens: ~0 rows (approximately)

-- Dumping structure for table database.oauth_authorization_codes
CREATE TABLE IF NOT EXISTS `oauth_authorization_codes` (
  `authorization_code` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_id` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirect_uri` varchar(2000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expires` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `scope` varchar(4000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_token` varchar(1000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`authorization_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.oauth_authorization_codes: ~0 rows (approximately)

-- Dumping structure for table database.oauth_clients
CREATE TABLE IF NOT EXISTS `oauth_clients` (
  `client_id` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_secret` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirect_uri` varchar(2000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grant_types` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scope` varchar(4000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.oauth_clients: ~1 rows (approximately)
INSERT INTO `oauth_clients` (`client_id`, `client_secret`, `redirect_uri`, `grant_types`, `scope`, `user_id`) VALUES
	('testclient', 'testsecret', NULL, 'client_credentials', 'app', NULL);

-- Dumping structure for table database.oauth_jwt
CREATE TABLE IF NOT EXISTS `oauth_jwt` (
  `client_id` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `public_key` varchar(2000) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.oauth_jwt: ~0 rows (approximately)

-- Dumping structure for table database.oauth_refresh_tokens
CREATE TABLE IF NOT EXISTS `oauth_refresh_tokens` (
  `refresh_token` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_id` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expires` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `scope` varchar(4000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`refresh_token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.oauth_refresh_tokens: ~0 rows (approximately)

-- Dumping structure for table database.oauth_scopes
CREATE TABLE IF NOT EXISTS `oauth_scopes` (
  `scope` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_default` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`scope`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.oauth_scopes: ~0 rows (approximately)

-- Dumping structure for table database.oauth_users
CREATE TABLE IF NOT EXISTS `oauth_users` (
  `username` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `first_name` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified` tinyint(1) DEFAULT NULL,
  `scope` varchar(4000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.oauth_users: ~1 rows (approximately)
INSERT INTO `oauth_users` (`username`, `password`, `first_name`, `last_name`, `email`, `email_verified`, `scope`) VALUES
	('zakir200', '1234', 'Zakir', 'Islam', 'zakir@gmail.com', 1, 'app');

-- Dumping structure for table database.tbl_access
CREATE TABLE IF NOT EXISTS `tbl_access` (
  `id` int NOT NULL AUTO_INCREMENT,
  `module_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `function_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` int NOT NULL DEFAULT '0',
  `main_module_id` int DEFAULT NULL,
  `del_status` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=372 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_access: ~353 rows (approximately)
INSERT INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
	(1, 'dashboard', '', 'dashboard', 0, 1, 'Live'),
	(2, '', 'view', 'view', 1, NULL, 'Live'),
	(3, 'SaaS', '', 'Saas', 0, 2, 'Live'),
	(4, '', 'view', 'view', 3, NULL, 'Live'),
	(5, '', 'update', 'update', 3, NULL, 'Live'),
	(6, 'Site Setting', '', 'site_setting', 0, 2, 'Live'),
	(7, '', 'view', 'view', 6, NULL, 'Deleted'),
	(8, '', 'update', 'update', 6, NULL, 'Live'),
	(9, 'Email Setting', '', 'email_setting', 0, 2, 'Live'),
	(10, '', 'view', 'view', 9, NULL, 'Live'),
	(11, '', 'update', 'update', 9, NULL, 'Live'),
	(12, 'Payment Setting', '', 'Payment_Setting', 0, 2, 'Live'),
	(13, '', 'view', 'view', 12, NULL, 'Live'),
	(14, '', 'update', 'update', 12, NULL, 'Live'),
	(15, 'Companies', '', 'companies', 0, 2, 'Live'),
	(16, '', 'add', 'add', 15, NULL, 'Live'),
	(17, '', 'update', 'update', 15, NULL, 'Live'),
	(18, '', 'view', 'view', 15, NULL, 'Live'),
	(19, '', 'delete', 'delete', 15, NULL, 'Live'),
	(20, '', 'show_outlets', 'show_outlets', 15, NULL, 'Live'),
	(21, '', 'block_all_user', 'block_all_user', 15, NULL, 'Live'),
	(22, 'Payment History', '', 'payment_history', 0, 2, 'Live'),
	(23, '', 'add', 'add', 22, NULL, 'Live'),
	(24, '', 'view', 'view', 22, NULL, 'Live'),
	(25, '', 'delete', 'delete', 22, NULL, 'Live'),
	(26, 'Pricing Plans', '', 'Pricing_Plans', 0, 2, 'Live'),
	(27, '', 'add', 'add', 26, NULL, 'Live'),
	(28, '', 'update', 'update', 26, NULL, 'Live'),
	(29, '', 'view', 'view', 26, NULL, 'Live'),
	(30, '', 'delete', 'delete', 26, NULL, 'Live'),
	(31, 'Setting', '', 'setting', 0, 3, 'Live'),
	(32, '', 'view', 'view', 31, NULL, 'Live'),
	(33, '', 'update', 'update', 31, NULL, 'Live'),
	(34, 'Printer Settings', '', 'Printer_Settings', 0, 3, 'Deleted'),
	(35, 'Printers', '', 'Printers', 0, 3, 'Live'),
	(36, '', 'add', 'add', 35, NULL, 'Live'),
	(37, '', 'update', 'update', 35, NULL, 'Live'),
	(38, '', 'view', 'view', 35, NULL, 'Live'),
	(39, '', 'delete', 'delete', 35, NULL, 'Live'),
	(49, 'White Label', '', 'whitelabel', 0, 3, 'Live'),
	(50, '', 'view', 'view', 49, NULL, 'Deleted'),
	(51, '', 'update', 'update', 49, NULL, 'Live'),
	(52, 'Tax Setting', '', 'Tax_Setting', 0, 3, 'Live'),
	(53, '', 'view', 'view', 52, NULL, 'Deleted'),
	(54, '', 'update_tax', 'update', 52, NULL, 'Live'),
	(55, 'Manage Multiple Currencies', '', 'MultipleCurrencies_btn', 0, 3, 'Live'),
	(56, '', 'add', 'add', 55, NULL, 'Live'),
	(57, '', 'update', 'update', 55, NULL, 'Live'),
	(58, '', 'view', 'view', 55, NULL, 'Live'),
	(59, '', 'delete', 'delete', 55, NULL, 'Live'),
	(60, 'Software Update', '', 'software_update', 0, 3, 'Live'),
	(61, '', 'update', 'update', 60, NULL, 'Live'),
	(62, 'License Uninstall', '', 'Uninstall_License', 0, 3, 'Live'),
	(63, '', 'uninstall', 'uninstall', 62, NULL, 'Live'),
	(64, 'Self Order Setting', '', 'sos_Self_Order_Setting', 0, 3, 'Live'),
	(65, '', 'view', 'view', 64, NULL, 'Deleted'),
	(66, '', 'update', 'update', 64, NULL, 'Live'),
	(67, 'Outlets', '', 'outlets', 0, 1, 'Live'),
	(68, '', 'add', 'add', 67, NULL, 'Live'),
	(69, '', 'update', 'update', 67, NULL, 'Live'),
	(70, '', 'view', 'view', 67, NULL, 'Live'),
	(71, '', 'delete', 'delete', 67, NULL, 'Live'),
	(72, '', 'enter', 'enter', 67, NULL, 'Live'),
	(73, 'pos', '', 'pos', 0, 4, 'Live'),
	(74, '', 'pos_1', 'place_order', 73, NULL, 'Live'),
	(75, '', 'pos_2', 'cancel_order', 73, NULL, 'Live'),
	(76, '', 'pos_3', 'modify_order_', 73, NULL, 'Live'),
	(77, '', 'pos_4', 'Provide_Discount', 73, NULL, 'Live'),
	(78, '', 'pos_5', 'Modify_Service_Delivery_Charge', 73, NULL, 'Live'),
	(79, '', 'pos_6', 'Enter_Tips', 73, NULL, 'Live'),
	(80, '', 'pos_7', 'Delete_Item_From_Cart_When_Modifying_Order', 73, NULL, 'Live'),
	(81, '', 'pos_8', 'add_customer', 73, NULL, 'Live'),
	(82, '', 'pos_9', 'edit_customer', 73, NULL, 'Live'),
	(83, '', 'pos_10', 'kot_tooltip', 73, NULL, 'Live'),
	(84, '', 'pos_11', 'create_invoice', 73, NULL, 'Live'),
	(85, '', 'pos_12', 'Print_Bill', 73, NULL, 'Live'),
	(86, '', 'pos_13', 'print_last_invoice', 73, NULL, 'Live'),
	(87, '', 'pos_14', 'Delete_Recent_Sales', 73, NULL, 'Live'),
	(88, '', 'pos_15', 'Modify_Future_Sale', 73, NULL, 'Live'),
	(89, '', 'pos_16', 'Set_as_Running_Order_in_Future_Sale', 73, NULL, 'Live'),
	(90, '', 'pos_17', 'Accept_SelfOrder', 73, NULL, 'Live'),
	(91, '', 'pos_18', 'DeclineSelfOrder', 73, NULL, 'Live'),
	(92, '', 'pos_19', 'ModifySelfOrder', 73, NULL, 'Live'),
	(93, '', 'pos_20', 'RemoveKitchenNotification', 73, NULL, 'Live'),
	(94, '', 'pos_21', 'close_register', 73, NULL, 'Live'),
	(95, '', 'pos_22', 'GotoDashboard', 73, NULL, 'Live'),
	(96, '', 'pos_23', 'main_menu', 73, NULL, 'Live'),
	(97, '', 'pos_24', 'direct_invoice', 73, NULL, 'Delted'),
	(98, 'kitchens', '', 'kitchens', 0, 4, 'Live'),
	(99, '', 'add', 'add', 98, NULL, 'Live'),
	(100, '', 'update', 'update', 98, NULL, 'Live'),
	(101, '', 'view', 'view', 98, NULL, 'Live'),
	(102, '', 'delete', 'delete', 98, NULL, 'Live'),
	(103, '', 'enter', 'enter', 98, NULL, 'Live'),
	(104, 'waiter', '', 'waiter', 0, 4, 'Live'),
	(105, '', 'view', 'view', 104, NULL, 'Live'),
	(106, 'purchase', '', 'purchase', 0, 5, 'Live'),
	(107, '', 'add', 'add', 106, NULL, 'Live'),
	(108, '', 'update', 'update', 106, NULL, 'Live'),
	(109, '', 'view', 'view', 106, NULL, 'Live'),
	(110, '', 'delete', 'delete', 106, NULL, 'Live'),
	(111, '', 'view_details', 'view_details', 106, NULL, 'Live'),
	(112, 'transfer', '', 'transfer', 0, 1, 'Live'),
	(113, '', 'add', 'add', 112, NULL, 'Live'),
	(114, '', 'update', 'update', 112, NULL, 'Live'),
	(115, '', 'view', 'view', 112, NULL, 'Live'),
	(116, '', 'delete', 'delete', 112, NULL, 'Live'),
	(117, '', 'view_details', 'view_details', 112, NULL, 'Live'),
	(118, 'promotion', '', 'promotion', 0, 1, 'Live'),
	(119, '', 'add', 'add', 118, NULL, 'Live'),
	(120, '', 'update', 'update', 118, NULL, 'Live'),
	(121, '', 'view', 'view', 118, NULL, 'Live'),
	(122, '', 'delete', 'delete', 118, NULL, 'Live'),
	(123, 'sale', '', 'sale', 0, 6, 'Live'),
	(124, '', 'view', 'view', 123, NULL, 'Live'),
	(125, '', 'refund', 'refund', 123, NULL, 'Live'),
	(126, '', 'view_invoice', 'view_invoice', 123, NULL, 'Live'),
	(127, '', 'change_date', 'change_date', 123, NULL, 'Deleted'),
	(128, '', 'delete', 'delete', 123, NULL, 'Live'),
	(129, 'inventory', '', 'inventory', 0, 1, 'Live'),
	(130, '', 'view', 'view', 129, NULL, 'Live'),
	(131, 'inventory_Adjustments', '', 'inventory_Adjustments', 0, 1, 'Live'),
	(132, '', 'add', 'add', 131, NULL, 'Live'),
	(133, '', 'update', 'update', 131, NULL, 'Live'),
	(134, '', 'view', 'view', 131, NULL, 'Live'),
	(135, '', 'delete', 'delete', 131, NULL, 'Live'),
	(136, '', 'view_details', 'view_details', 131, NULL, 'Live'),
	(137, 'waste', '', 'waste', 0, 1, 'Live'),
	(138, '', 'add', 'add', 137, NULL, 'Live'),
	(139, '', 'view', 'view', 137, NULL, 'Live'),
	(140, '', 'delete', 'delete', 137, NULL, 'Live'),
	(141, '', 'view_details', 'view_details', 137, NULL, 'Live'),
	(142, 'expense', '', 'expense', 0, 7, 'Live'),
	(143, '', 'add', 'add', 142, NULL, 'Live'),
	(144, '', 'update', 'update', 142, NULL, 'Live'),
	(145, '', 'view', 'view', 142, NULL, 'Live'),
	(146, '', 'delete', 'delete', 142, NULL, 'Live'),
	(147, 'supplier_due_payment', '', 'supplier_due_payment', 0, 1, 'Live'),
	(148, '', 'add', 'add', 147, NULL, 'Live'),
	(149, '', 'view', 'view', 147, NULL, 'Live'),
	(150, '', 'delete', 'delete', 147, NULL, 'Live'),
	(151, 'customer_due_receive', '', 'customer_due_receive', 0, 1, 'Live'),
	(152, '', 'add', 'add', 151, NULL, 'Live'),
	(153, '', 'view', 'view', 151, NULL, 'Live'),
	(154, '', 'delete', 'delete', 151, NULL, 'Live'),
	(155, 'attendance', '', 'attendance', 0, 1, 'Live'),
	(156, '', 'add', 'add', 155, NULL, 'Live'),
	(157, '', 'view', 'view', 155, NULL, 'Live'),
	(158, '', 'delete', 'delete', 155, NULL, 'Live'),
	(159, 'register_report', '', 'register_report', 0, 8, 'Live'),
	(160, '', 'view', 'view', 159, NULL, 'Live'),
	(161, 'daily_summary_report', '', 'daily_summary_report', 0, 8, 'Live'),
	(162, '', 'view', 'view', 161, NULL, 'Live'),
	(163, 'food_sales_report', '', 'food_sales_report', 0, 8, 'Live'),
	(164, '', 'view', 'view', 163, NULL, 'Live'),
	(165, 'daily_sale_report', '', 'daily_sale_report', 0, 8, 'Live'),
	(166, '', 'view', 'view', 165, NULL, 'Live'),
	(167, 'detailed_sale_report', '', 'detailed_sale_report', 0, 8, 'Live'),
	(168, '', 'view', 'view', 167, NULL, 'Live'),
	(169, 'consumption_report', '', 'consumption_report', 0, 8, 'Live'),
	(170, '', 'view', 'view', 169, NULL, 'Live'),
	(171, 'inventory_report', '', 'inventory_report', 0, 8, 'Live'),
	(172, '', 'view', 'view', 171, NULL, 'Live'),
	(173, 'Alert_Inventory', '', 'Alert_Inventory', 0, 8, 'Live'),
	(174, '', 'view', 'view', 173, NULL, 'Live'),
	(175, 'profit_loss_report', '', 'profit_loss_report', 0, 8, 'Live'),
	(176, '', 'view', 'view', 175, NULL, 'Live'),
	(177, 'daily_sale_report', '', 'daily_sale_report', 0, 8, 'Deleted'),
	(178, '', 'view', 'view', 177, NULL, 'Deleted'),
	(179, 'attendance_report', '', 'attendance_report', 0, 8, 'Live'),
	(180, '', 'view', 'view', 179, NULL, 'Live'),
	(181, 'supplier_ledger_report', '', 'supplier_ledger_report', 0, 8, 'Live'),
	(182, '', 'view', 'view', 181, NULL, 'Live'),
	(183, 'supplier_due_report', '', 'supplier_due_report', 0, 8, 'Live'),
	(184, '', 'view', 'view', 183, NULL, 'Live'),
	(185, 'customer_due_report', '', 'customer_due_report', 0, 8, 'Live'),
	(186, '', 'view', 'view', 185, NULL, 'Live'),
	(187, 'customer_ledger', '', 'customer_ledger', 0, 8, 'Live'),
	(188, '', 'view', 'view', 187, NULL, 'Live'),
	(189, 'purchase_report', '', 'purchase_report', 0, 8, 'Live'),
	(190, '', 'view', 'view', 189, NULL, 'Live'),
	(191, 'expense_report', '', 'expense_report', 0, 8, 'Live'),
	(192, '', 'view', 'view', 191, NULL, 'Live'),
	(193, 'waste_report', '', 'waste_report', 0, 8, 'Live'),
	(194, '', 'view', 'view', 193, NULL, 'Live'),
	(195, 'vat_report', '', 'vat_report', 0, 8, 'Live'),
	(196, '', 'view', 'view', 195, NULL, 'Live'),
	(197, 'foodMenuSaleByCategories', '', 'foodMenuSaleByCategories', 0, 8, 'Live'),
	(198, '', 'view', 'view', 197, NULL, 'Live'),
	(199, 'tips_report', '', 'tips_report', 0, 8, 'Live'),
	(200, '', 'view', 'view', 199, NULL, 'Live'),
	(201, 'auditLogReport', '', 'auditLogReport', 0, 8, 'Live'),
	(202, '', 'view', 'view', 201, NULL, 'Live'),
	(203, 'usage_loyalty_point_report', '', 'usage_loyalty_point_report', 0, 8, 'Live'),
	(204, '', 'view', 'view', 203, NULL, 'Live'),
	(205, 'loyalty_point_report', '', 'loyalty_point_report', 0, 8, 'Live'),
	(206, '', 'view', 'view', 205, NULL, 'Live'),
	(207, 'ingredient_category', '', 'ingredient_category', 0, 9, 'Live'),
	(208, '', 'add', 'add', 207, NULL, 'Live'),
	(209, '', 'update', 'update', 207, NULL, 'Live'),
	(210, '', 'view', 'view', 207, NULL, 'Live'),
	(211, '', 'delete', 'delete', 207, NULL, 'Live'),
	(212, 'unit', '', 'unit', 0, 22, 'Live'),
	(213, '', 'add', 'add', 212, NULL, 'Live'),
	(214, '', 'update', 'update', 212, NULL, 'Live'),
	(215, '', 'view', 'view', 212, NULL, 'Live'),
	(216, '', 'delete', 'delete', 212, NULL, 'Live'),
	(217, 'ingredients', '', 'ingredients', 0, 9, 'Live'),
	(218, '', 'add', 'add', 217, NULL, 'Live'),
	(219, '', 'update', 'update', 217, NULL, 'Live'),
	(220, '', 'view', 'view', 217, NULL, 'Live'),
	(221, '', 'delete', 'delete', 217, NULL, 'Live'),
	(222, '', 'upload_ingredient', 'upload_ingredient', 217, NULL, 'Live'),
	(223, 'modifiers', '', 'modifiers', 0, 9, 'Live'),
	(224, '', 'add', 'add', 223, NULL, 'Live'),
	(225, '', 'update', 'update', 223, NULL, 'Live'),
	(226, '', 'view', 'view', 223, NULL, 'Live'),
	(227, '', 'delete', 'delete', 223, NULL, 'Live'),
	(228, '', 'view_details', 'view_details', 223, NULL, 'Live'),
	(229, 'food_menu_category', '', 'food_menu_category', 0, 9, 'Live'),
	(230, '', 'add', 'add', 229, NULL, 'Live'),
	(231, '', 'update', 'update', 229, NULL, 'Live'),
	(232, '', 'view', 'view', 229, NULL, 'Live'),
	(233, '', 'delete', 'delete', 229, NULL, 'Live'),
	(234, 'food_menus', '', 'food_menus', 0, 9, 'Live'),
	(235, '', 'add', 'add', 234, NULL, 'Live'),
	(236, '', 'update', 'update', 234, NULL, 'Live'),
	(237, '', 'view', 'view', 234, NULL, 'Live'),
	(238, '', 'delete', 'delete', 234, NULL, 'Live'),
	(239, '', 'view_details', 'view_details', 234, NULL, 'Live'),
	(240, '', 'assign_modifier', 'assign_modifier', 234, NULL, 'Live'),
	(241, '', 'upload_food_menu', 'upload_food_menu', 234, NULL, 'Live'),
	(242, '', 'upload_food_menu_ingredients', 'upload_food_menu_ingredients', 234, NULL, 'Live'),
	(243, '', 'item_barcode', 'item_barcode', 234, NULL, 'Live'),
	(244, 'suppliers', '', 'suppliers', 0, 5, 'Live'),
	(245, '', 'add', 'add', 244, NULL, 'Live'),
	(246, '', 'update', 'update', 244, NULL, 'Live'),
	(247, '', 'view', 'view', 244, NULL, 'Live'),
	(248, '', 'delete', 'delete', 244, NULL, 'Live'),
	(249, 'customers', '', 'customers', 0, 6, 'Live'),
	(250, '', 'add', 'add', 249, NULL, 'Live'),
	(251, '', 'update', 'update', 249, NULL, 'Live'),
	(252, '', 'view', 'view', 249, NULL, 'Live'),
	(253, '', 'delete', 'delete', 249, NULL, 'Live'),
	(254, '', 'upload_customer', 'upload_customer', 249, NULL, 'Live'),
	(255, 'expense_items', '', 'expense_items', 0, 7, 'Live'),
	(256, '', 'add', 'add', 255, NULL, 'Live'),
	(257, '', 'update', 'update', 255, NULL, 'Live'),
	(258, '', 'view', 'view', 255, NULL, 'Live'),
	(259, '', 'delete', 'delete', 255, NULL, 'Live'),
	(260, 'payment_methods', '', 'payment_methods', 0, 3, 'Live'),
	(261, '', 'add', 'add', 260, NULL, 'Live'),
	(262, '', 'update', 'update', 260, NULL, 'Live'),
	(263, '', 'view', 'view', 260, NULL, 'Live'),
	(264, '', 'delete', 'delete', 260, NULL, 'Live'),
	(265, 'denominations', '', 'denominations', 0, 3, 'Live'),
	(266, '', 'add', 'add', 265, NULL, 'Live'),
	(267, '', 'update', 'update', 265, NULL, 'Live'),
	(268, '', 'view', 'view', 265, NULL, 'Live'),
	(269, '', 'delete', 'delete', 265, NULL, 'Live'),
	(270, 'deliveryPartners', '', 'deliveryPartners', 0, 3, 'Live'),
	(271, '', 'add', 'add', 270, NULL, 'Live'),
	(272, '', 'update', 'update', 270, NULL, 'Live'),
	(273, '', 'view', 'view', 270, NULL, 'Live'),
	(274, '', 'delete', 'delete', 270, NULL, 'Live'),
	(275, 'areas', '', 'areas', 0, 3, 'Live'),
	(276, '', 'add', 'add', 275, NULL, 'Live'),
	(277, '', 'update', 'update', 275, NULL, 'Live'),
	(278, '', 'view', 'view', 275, NULL, 'Live'),
	(279, '', 'delete', 'delete', 275, NULL, 'Live'),
	(280, 'tables', '', 'tables', 0, 3, 'Live'),
	(281, '', 'add', 'add', 280, NULL, 'Live'),
	(282, '', 'update', 'update', 280, NULL, 'Live'),
	(283, '', 'view', 'view', 280, NULL, 'Live'),
	(284, '', 'delete', 'delete', 280, NULL, 'Live'),
	(285, 'roles', '', 'roles', 0, 10, 'Live'),
	(286, '', 'add', 'add', 285, NULL, 'Live'),
	(287, '', 'update', 'update', 285, NULL, 'Live'),
	(288, '', 'view', 'view', 285, NULL, 'Live'),
	(289, '', 'delete', 'delete', 285, NULL, 'Live'),
	(290, '', 'copy', 'copy', 285, NULL, 'Live'),
	(291, 'users', '', 'users', 0, 10, 'Live'),
	(292, '', 'add', 'add', 291, NULL, 'Live'),
	(293, '', 'update', 'update', 291, NULL, 'Live'),
	(294, '', 'view', 'view', 291, NULL, 'Live'),
	(295, '', 'delete', 'delete', 291, NULL, 'Live'),
	(296, '', 'activate', 'activate', 291, NULL, 'Live'),
	(297, '', 'deactivate', 'deactivate', 291, NULL, 'Live'),
	(298, 'change_profile', '', 'change_profile', 0, 10, 'Live'),
	(299, '', 'update', 'update', 298, NULL, 'Live'),
	(300, 'change_password', '', 'change_password', 0, 10, 'Live'),
	(301, '', 'update', 'update', 300, NULL, 'Live'),
	(302, 'SetSecurityQuestion', '', 'SetSecurityQuestion', 0, 10, 'Live'),
	(303, '', 'update', 'update', 302, NULL, 'Live'),
	(304, '', 'change_delivery_address', 'change_delivery_address', 123, NULL, 'Live'),
	(305, '', 'exportDailySales', 'exportDailySales', 123, NULL, 'Live'),
	(306, '', 'resetDailySales', 'resetDailySales', 123, NULL, 'Live'),
	(307, 'transferReport', '', 'transferReport', 0, 8, 'Live'),
	(308, '', 'view', 'view', 307, NULL, 'Live'),
	(309, '', 'sorting', 'sorting', 260, NULL, 'Live'),
	(310, 'check_in_check_out', '', 'check_in_check_out', 0, 1, 'Live'),
	(311, '', 'check_in', 'check_in', 310, NULL, 'Live'),
	(312, '', 'check_out', 'check_out', 310, NULL, 'Live'),
	(313, '', 'view', 'view', 310, NULL, 'Live'),
	(314, 'z_report', '', 'z_report', 0, 8, 'Live'),
	(315, '', 'view', 'view', 314, NULL, 'Live'),
	(316, 'plugins', '', 'plugins', 0, 1, 'Live'),
	(317, '', 'view', 'view', 316, NULL, 'Live'),
	(318, '', 'delete', 'delete', 316, NULL, 'Live'),
	(319, '', 'activate', 'activate', 316, NULL, 'Live'),
	(320, '', 'deactivate', 'deactivate', 316, NULL, 'Live'),
	(321, 'send_sms', '', 'send_sms', 0, 1, 'Live'),
	(322, '', 'view', 'view', 321, NULL, 'Live'),
	(325, 'premade_food', '', 'premade_food', 0, 9, 'Live'),
	(326, '', 'add', 'add', 325, NULL, 'Live'),
	(327, '', 'update', 'update', 325, NULL, 'Live'),
	(328, '', 'view', 'view', 325, NULL, 'Live'),
	(329, '', 'delete', 'delete', 325, NULL, 'Live'),
	(330, 'change_pin', '', 'change_pin', 0, 10, 'Live'),
	(331, '', 'update', 'update', 330, NULL, 'Live'),
	(332, 'productAnalysisReport', '', 'productAnalysisReport', 0, 8, 'Live'),
	(333, '', 'view', 'view', 332, NULL, 'Live'),
	(337, 'productionReport', '', 'productionReport', 0, 8, 'Live'),
	(338, '', 'view', 'view', 337, NULL, 'Live'),
	(339, '', 'sortingForPOS', 'ordering_for_pos', 229, NULL, 'Live'),
	(340, 'production', '', 'production', 0, 5, 'Live'),
	(341, '', 'add', 'add', 340, NULL, 'Live'),
	(342, '', 'update', 'update', 340, NULL, 'Live'),
	(343, '', 'view', 'view', 340, NULL, 'Live'),
	(344, '', 'delete', 'delete', 340, NULL, 'Live'),
	(345, '', 'view_details', 'view_details', 340, NULL, 'Live'),
	(346, 'inventory_food_menu', '', 'inventory_food_menu', 0, 8, 'Live'),
	(347, '', 'view', 'view', 346, NULL, 'Live'),
	(350, 'reset_transactional_data', '', 'reset_transactional_data', 0, 3, 'Live'),
	(351, '', 'reset', 'Reset', 350, NULL, 'Live'),
	(352, '', 'pos_25', 'direct_invoice', 73, NULL, 'Live'),
	(353, 'Counters', '', 'Counters', 0, 3, 'Live'),
	(354, '', 'add', 'add', 353, NULL, 'Live'),
	(355, '', 'update', 'update', 353, NULL, 'Live'),
	(356, '', 'view', 'view', 353, NULL, 'Live'),
	(357, '', 'delete', 'delete', 353, NULL, 'Live'),
	(358, 'allsettingpermission', '', 'allsettingpermission', 0, 3, 'Live'),
	(361, '', 'all_setting', 'all_setting', 358, NULL, 'Live'),
	(362, 'kitchenPerformanceReport', '', 'kitchenPerformanceReport', 0, 8, 'Live'),
	(363, '', 'view', 'view', 362, NULL, 'Live'),
	(364, 'sos_Self_Order_Setting', '', 'sos_Self_Order_Setting', 0, 3, 'Live'),
	(365, '', 'all_setting_sel_order', 'all_setting_sel_order', 364, NULL, 'Live'),
	(366, 'online_order_setting', '', 'online_order_setting', 0, 3, 'Live'),
	(367, '', 'all_setting_online_order', 'all_setting_online_order', 366, NULL, 'Live'),
	(368, 'reservationSetting', '', 'reservationSetting', 0, 3, 'Live'),
	(369, '', 'all_setting_reservation_order', 'all_setting_reservation_order', 368, NULL, 'Live'),
	(370, 'serviceDeliveryChargeReport', '', 'serviceDeliveryChargeReport', 0, 8, 'Live'),
	(371, '', 'view', 'view', 370, NULL, 'Live'),
(372, 'company', '', 'company', 0, 11, 'Live'),
(373, '', 'view', 'view', 372, NULL, 'Live'),
(374, '', 'update', 'update', 372, NULL, 'Live'),
(375, 'products_services', '', 'products_services', 0, 11, 'Live'),
(376, '', 'view', 'view', 375, NULL, 'Live'),
(377, '', 'add', 'add', 375, NULL, 'Live'),
(378, '', 'update', 'update', 375, NULL, 'Live'),
(379, '', 'delete', 'delete', 375, NULL, 'Live'),
(380, 'crm', '', 'crm', 0, 12, 'Live'),
(381, '', 'view', 'view', 380, NULL, 'Live'),
(382, 'crm_leads', '', 'crm_leads', 0, 12, 'Live'),
(383, '', 'view', 'view', 382, NULL, 'Live'),
(384, '', 'add', 'add', 382, NULL, 'Live'),
(385, '', 'update', 'update', 382, NULL, 'Live'),
(386, '', 'delete', 'delete', 382, NULL, 'Live'),
(387, 'crm_companies', '', 'crm_companies', 0, 12, 'Live'),
(388, '', 'view', 'view', 387, NULL, 'Live'),
(389, '', 'add', 'add', 387, NULL, 'Live'),
(390, '', 'update', 'update', 387, NULL, 'Live'),
(391, '', 'delete', 'delete', 387, NULL, 'Live'),
(392, 'crm_contacts', '', 'crm_contacts', 0, 12, 'Live'),
(393, '', 'view', 'view', 392, NULL, 'Live'),
(394, '', 'add', 'add', 392, NULL, 'Live'),
(395, '', 'update', 'update', 392, NULL, 'Live'),
(396, '', 'delete', 'delete', 392, NULL, 'Live'),
(397, 'crm_activities', '', 'crm_activities', 0, 12, 'Live'),
(398, '', 'view', 'view', 397, NULL, 'Live'),
(399, '', 'add', 'add', 397, NULL, 'Live'),
(400, '', 'update', 'update', 397, NULL, 'Live'),
(401, '', 'delete', 'delete', 397, NULL, 'Live'),
(402, 'crm_follow_ups', '', 'crm_follow_ups', 0, 12, 'Live'),
(403, '', 'view', 'view', 402, NULL, 'Live'),
(404, '', 'add', 'add', 402, NULL, 'Live'),
(405, '', 'update', 'update', 402, NULL, 'Live'),
(406, '', 'delete', 'delete', 402, NULL, 'Live'),
(407, 'crm_timeline', '', 'crm_timeline', 0, 12, 'Live'),
(408, '', 'view', 'view', 407, NULL, 'Live');

-- Dumping structure for table database.tbl_areas
CREATE TABLE IF NOT EXISTS `tbl_areas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `outlet_id` int NOT NULL DEFAULT '0',
  `area_name` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `tbl_border_color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tbl_bg_color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tbl_text_color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ordered_border_color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ordered_bg_color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ordered_text_color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `box_border_color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `box_bg_color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `box_text_color` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `table_design_content` text COLLATE utf8mb4_unicode_ci,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_areas: ~1 rows (approximately)
INSERT INTO `tbl_areas` (`id`, `outlet_id`, `area_name`, `description`, `company_id`, `tbl_border_color`, `tbl_bg_color`, `tbl_text_color`, `ordered_border_color`, `ordered_bg_color`, `ordered_text_color`, `box_border_color`, `box_bg_color`, `box_text_color`, `table_design_content`, `del_status`) VALUES
	(1, 1, 'LANTAI 1', '', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '\n                                                <div id="canvas" class="format-letter">\n\n                                                <div style="left: 55px; top: 15px; z-index: 99999;" class="drag element parent-container  text-element table_box default_box_style_default ui-draggable">\n                                    <div class="div_rectangular img_bg_2">\n                                        <div class="trigger_to_select_other get_table_details table_data_1" data-name="1A" data-id="1" data-hidden_table_capacity="2">1A</div>\n                                    </div>\n                                </div>\n                    </div>\n                                             ', 'Live');

-- Dumping structure for table database.tbl_attendance
CREATE TABLE IF NOT EXISTS `tbl_attendance` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reference_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employee_id` int DEFAULT NULL,
  `date` date DEFAULT NULL,
  `in_time` time DEFAULT NULL,
  `out_time` time DEFAULT NULL,
  `note` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `is_closed` int NOT NULL DEFAULT '2',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_attendance: ~13 rows (approximately)
INSERT INTO `tbl_attendance` (`id`, `reference_no`, `employee_id`, `date`, `in_time`, `out_time`, `note`, `user_id`, `company_id`, `del_status`, `is_closed`) VALUES
	(1, '000001', 1, '2026-06-20', '12:12:06', '21:07:53', NULL, 1, 1, 'Live', 2),
	(2, '000002', 3, '2026-06-20', '14:48:13', '14:48:43', NULL, 3, 1, 'Live', 2),
	(3, '000003', 4, '2026-06-20', '14:48:46', '16:33:26', NULL, 4, 1, 'Live', 2),
	(4, '000004', 1, '2026-06-20', '14:55:32', '00:00:00', '--', 1, 1, 'Live', 1),
	(5, '000005', 4, '2026-06-20', '15:24:33', '00:00:00', '--', 4, 1, 'Live', 1),
	(6, '000006', 1, '2026-06-22', '06:45:06', '00:00:00', NULL, 1, 1, 'Live', 2),
	(7, '000007', 1, '2026-06-23', '06:12:21', '00:00:00', NULL, 1, 1, 'Live', 2),
	(8, '000008', 1, '2026-07-05', '12:55:46', '00:00:00', NULL, 1, 1, 'Live', 2),
	(9, '000009', 1, '2026-07-06', '19:37:01', '00:00:00', NULL, 1, 1, 'Live', 2),
	(10, '000010', 1, '2026-07-26', '13:54:40', '00:00:00', NULL, 1, 1, 'Live', 2),
	(11, '000011', 1, '2026-07-27', '12:50:56', '17:23:56', NULL, 1, 1, 'Live', 2),
	(12, '000012', 1, '2026-07-28', '04:04:22', '23:59:12', NULL, 1, 1, 'Live', 2),
	(13, '000013', 1, '2026-07-29', '00:33:30', '00:00:00', NULL, 1, 1, 'Live', 2);

-- Dumping structure for table database.tbl_audit_logs
CREATE TABLE IF NOT EXISTS `tbl_audit_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `event_title` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_time` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `date` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `outlet_id` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_audit_logs: ~0 rows (approximately)

-- Dumping structure for table database.tbl_carts
CREATE TABLE IF NOT EXISTS `tbl_carts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `outlet_id` int NOT NULL,
  `company_id` int NOT NULL DEFAULT '0',
  `json_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_type` int NOT NULL DEFAULT '7',
  `customer_id` int DEFAULT NULL,
  `waiter_id` int DEFAULT NULL,
  `order_table_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_type` int DEFAULT '1',
  `row_id` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_carts: ~0 rows (approximately)

-- Dumping structure for table database.tbl_combo_food_menus
CREATE TABLE IF NOT EXISTS `tbl_combo_food_menus` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `name` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` float DEFAULT NULL,
  `food_menu_id` int DEFAULT NULL,
  `added_food_menu_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `food_menu_del` (`food_menu_id`,`del_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_combo_food_menus: ~0 rows (approximately)

-- Dumping structure for table database.tbl_companies
CREATE TABLE IF NOT EXISTS `tbl_companies` (
  `id` int NOT NULL AUTO_INCREMENT,
  `business_name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_name` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'HH',
  `website` text COLLATE utf8mb4_unicode_ci,
  `date_format` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zone_name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency_position` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `precision` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `default_customer` int DEFAULT '1',
  `default_waiter` int DEFAULT NULL,
  `default_payment` int DEFAULT NULL,
  `payment_settings` text COLLATE utf8mb4_unicode_ci,
  `address` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `invoice_footer` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `print_format_invoice` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT '80mm',
  `sms_setting_check` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `invoice_logo` text COLLATE utf8mb4_unicode_ci,
  `company_id` int DEFAULT NULL,
  `collect_tax` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tax_title` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tax_registration_no` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tax_is_gst` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tax_setting` text COLLATE utf8mb4_unicode_ci,
  `tax_string` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `outlet_qty` int DEFAULT NULL,
  `sms_enable_status` int DEFAULT NULL,
  `sms_details` text COLLATE utf8mb4_unicode_ci,
  `custom_label` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `custom_url` text COLLATE utf8mb4_unicode_ci,
  `smtp_enable_status` int DEFAULT NULL,
  `smtp_details` text COLLATE utf8mb4_unicode_ci,
  `whatsapp_share_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_service_provider` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT '1' COMMENT '1=Twilio, 2=RCSoft',
  `whatsapp_app_key` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'RCSoft WhatsApp App Key',
  `whatsapp_authkey` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'RCSoft WhatsApp Auth Key',
  `whatsapp_invoice_enable_status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'Disable' COMMENT 'Enable/Disable WhatsApp Invoice',
  `language_manifesto` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `white_label` text COLLATE utf8mb4_unicode_ci,
  `website_white_label` text COLLATE utf8mb4_unicode_ci,
  `company_id_xml` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tax_registration_number` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attendance_type` int NOT NULL DEFAULT '2',
  `tax_accounting_basis` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `plan_id` int DEFAULT NULL,
  `monthly_cost` float DEFAULT NULL,
  `number_of_maximum_users` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `number_of_maximum_outlets` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `number_of_maximum_invoices` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `access_day` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_clear` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'No',
  `is_block_all_user` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'No',
  `customer_reviewers` text COLLATE utf8mb4_unicode_ci,
  `counter_details` text COLLATE utf8mb4_unicode_ci,
  `social_link_details` text COLLATE utf8mb4_unicode_ci,
  `email_settings` text COLLATE utf8mb4_unicode_ci,
  `export_daily_sale` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `printing_invoice` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT 'web_browser',
  `receipt_printer_invoice` int DEFAULT NULL,
  `printing_bill` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'web_browser',
  `receipt_printer_bill` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `print_format_bill` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT '80mm',
  `printing_kot` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'web_browser',
  `receipt_printer_kot` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `print_format_kot` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT '80mm',
  `print_server_url_invoice` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `print_server_url_bill` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `languge_manifesto` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `print_server_url_kot` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_type` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'delivery',
  `service_amount` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `take_away_service_charge` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_type` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_amount` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `languagefcrt_manifesto` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` int NOT NULL DEFAULT '1',
  `tax_type` int NOT NULL DEFAULT '1',
  `decimals_separator` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT '.',
  `thousands_separator` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `print_kot_when_placing_order` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No',
  `open_cash_drawer_when_printing_invoice` varchar(5) COLLATE utf8mb4_unicode_ci DEFAULT 'No',
  `when_clicking_on_item_in_pos` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT '2',
  `default_order_type` int DEFAULT NULL,
  `default_order_type_delivery_p` int DEFAULT NULL,
  `is_rounding_enable` int DEFAULT NULL,
  `is_loyalty_enable` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Yes',
  `minimum_point_to_redeem` int NOT NULL DEFAULT '0',
  `loyalty_rate` float DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `sos_enable_self_order` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No',
  `sos_enable_online_order` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No',
  `sos_enable_online_order_frontend_website` int NOT NULL DEFAULT '1',
  `split_bill` int NOT NULL DEFAULT '1',
  `place_order_tooltip` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'show',
  `pre_or_post_payment` int NOT NULL DEFAULT '1',
  `food_menu_tooltip` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'show',
  `reservation_times` text COLLATE utf8mb4_unicode_ci,
  `reservation_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'enable',
  `price_interval` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sms_service_provider` int NOT NULL DEFAULT '0',
  `sms_send_auto` int NOT NULL DEFAULT '1',
  `saas_landing_page` int NOT NULL DEFAULT '1',
  `table_bg_color` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT '#3f50e0',
  `active_login_button` int NOT NULL DEFAULT '1',
  `login_type` int NOT NULL DEFAULT '1',
  `main_banner_section` text COLLATE utf8mb4_unicode_ci,
  `service_section` text COLLATE utf8mb4_unicode_ci,
  `explore_menu_section` text COLLATE utf8mb4_unicode_ci,
  `social_media` text COLLATE utf8mb4_unicode_ci,
  `google_map` text COLLATE utf8mb4_unicode_ci,
  `contact_us_des` text COLLATE utf8mb4_unicode_ci,
  `about_us` text COLLATE utf8mb4_unicode_ci,
  `common_menu_page` text COLLATE utf8mb4_unicode_ci,
  `facebook_app_id` text COLLATE utf8mb4_unicode_ci,
  `facebook_app_secret` text COLLATE utf8mb4_unicode_ci,
  `google_client_id` text COLLATE utf8mb4_unicode_ci,
  `google_client_secret_key` text COLLATE utf8mb4_unicode_ci,
  `administrator_email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `terms_and_condition` varchar(11) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `apply_on_delivery_charge` int NOT NULL DEFAULT '2',
  `sos_enable_reservation` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'Yes',
  `kot_print_online_self_order` int NOT NULL DEFAULT '2',
  `show_order_full_short` int NOT NULL DEFAULT '1',
  `whatsapp_settings` text COLLATE utf8mb4_unicode_ci,
  `email_send_auto` int NOT NULL DEFAULT '0',
  `whatsapp_send_auto` int NOT NULL DEFAULT '0',
  `zatca_otp` varchar(8) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_companies: ~2 rows (approximately)
INSERT INTO `tbl_companies` (`id`, `business_name`, `short_name`, `website`, `date_format`, `zone_name`, `currency`, `currency_position`, `precision`, `default_customer`, `default_waiter`, `default_payment`, `payment_settings`, `address`, `phone`, `invoice_footer`, `print_format_invoice`, `sms_setting_check`, `invoice_logo`, `company_id`, `collect_tax`, `tax_title`, `tax_registration_no`, `tax_is_gst`, `state_code`, `tax_setting`, `tax_string`, `outlet_qty`, `sms_enable_status`, `sms_details`, `custom_label`, `custom_url`, `smtp_enable_status`, `smtp_details`, `whatsapp_share_number`, `whatsapp_service_provider`, `whatsapp_app_key`, `whatsapp_authkey`, `whatsapp_invoice_enable_status`, `language_manifesto`, `white_label`, `website_white_label`, `company_id_xml`, `tax_registration_number`, `attendance_type`, `tax_accounting_basis`, `created_date`, `plan_id`, `monthly_cost`, `number_of_maximum_users`, `number_of_maximum_outlets`, `number_of_maximum_invoices`, `access_day`, `payment_clear`, `is_block_all_user`, `customer_reviewers`, `counter_details`, `social_link_details`, `email_settings`, `export_daily_sale`, `printing_invoice`, `receipt_printer_invoice`, `printing_bill`, `receipt_printer_bill`, `print_format_bill`, `printing_kot`, `receipt_printer_kot`, `print_format_kot`, `print_server_url_invoice`, `print_server_url_bill`, `languge_manifesto`, `print_server_url_kot`, `service_type`, `service_amount`, `take_away_service_charge`, `delivery_type`, `delivery_amount`, `languagefcrt_manifesto`, `active_code`, `is_active`, `tax_type`, `decimals_separator`, `thousands_separator`, `print_kot_when_placing_order`, `open_cash_drawer_when_printing_invoice`, `when_clicking_on_item_in_pos`, `default_order_type`, `default_order_type_delivery_p`, `is_rounding_enable`, `is_loyalty_enable`, `minimum_point_to_redeem`, `loyalty_rate`, `del_status`, `sos_enable_self_order`, `sos_enable_online_order`, `sos_enable_online_order_frontend_website`, `split_bill`, `place_order_tooltip`, `pre_or_post_payment`, `food_menu_tooltip`, `reservation_times`, `reservation_status`, `price_interval`, `sms_service_provider`, `sms_send_auto`, `saas_landing_page`, `table_bg_color`, `active_login_button`, `login_type`, `main_banner_section`, `service_section`, `explore_menu_section`, `social_media`, `google_map`, `contact_us_des`, `about_us`, `common_menu_page`, `facebook_app_id`, `facebook_app_secret`, `google_client_id`, `google_client_secret_key`, `administrator_email`, `terms_and_condition`, `apply_on_delivery_charge`, `sos_enable_reservation`, `kot_print_online_self_order`, `show_order_full_short`, `whatsapp_settings`, `email_send_auto`, `whatsapp_send_auto`, `zatca_otp`) VALUES
	(1, 'HNH Enterprise', 'HH', 'hnh-enterprise.com', 'd/m/Y', 'Asia/Makassar', 'Rp', 'Before Amount', '', 1, 3, 1, '{"field_2":"","field_3":"","field_5":"","field_2_v":"sandbox","field_3_v":"demo","field_4_v":"demo","field_2_key_1":"hnh","field_2_key_2":"hnh","field_3_key_1":"hnh","field_3_key_2":"hnh","field_4_key_1":"hnh","field_4_key_2":"hnh","paypal_business_email":"hnh","url_paypal":"https:\\/\\/www.sandbox.paypal.com\\/cgi-bin\\/webscr"}', '384, KALIBARY ROAD, PIROJPUR-8500', '01812391633', 'Thank you for visiting us!', '80mm', 'Yes', 'fa1c6c3dad9062c8551c96c26cee8e1b.png', 1, 'Yes', 'Local Taxes', '32132587', 'No', '0931232', '[{"id":"1","tax":"CGST","tax_rate":"9"},{"id":"1","tax":"SGST","tax_rate":"9"},{"id":"1","tax":"IGST","tax_rate":"6"}]', 'CGST:SGST:IGST:', 2, 5, '{"field_1_0":"AC912936630bb5e4a34cf6247ff9d28f07","field_1_1":"7183bbecf7b47009dd592f1e80f2cb1a","field_1_2":"+15108923589","field_2_0":"wwww","field_2_1":"wwww","field_2_2":"wwww","field_2_3":"+880"}', 'Watch Video', 'https://www.facebook.com/', 1, '{"email_address":"test@gmail.com","password":"43241"}', '01812391633', '1', NULL, NULL, 'Disable', 'revhgbrev', '{"site_name":"HNH Enterprise","system_logo":"87a7c284de297cc87818de0f9dd338e0.png","favicon":"da20edfa6d3fadf31e3bf88369699a51.png","footer":"HNH Enterprise","theme_color":"#0150B7","pos_font_size":14}', '{"site_name":"Online Order of HNH POS - Restaurant POS, Stock,  Inventory Management Software","system_logo":"9fdec790152a0ed4dc8066b09b7f9416.png","favicon":"7717c1ca602848a2160658a4848b99de.png","footer":"Online Order of HNH POS - Restaurant POS, Stock,  Inventory Management Software","website_theme_color":"#030165"}', NULL, NULL, 2, NULL, '2021-03-17 13:42:03', NULL, NULL, NULL, '1', NULL, NULL, 'No', 'No', '["{\\"name\\":\\"Colin Smalls\\",\\"designation\\":\\"Basketball Player\\",\\"description\\":\\"This cozy restaurant has left the best impressions! Hospitable hosts, delicious dishes, beautiful presentation, wide wine list and wonderful dessert. I recommend to everyone! I would like to come back here again and again.\\"}","{\\"name\\":\\"Sylvester Stallone\\",\\"designation\\":\\"Actor\\",\\"description\\":\\"It\\\\u2019s a great experience. The ambiance is very welcoming and charming. Amazing wines, food and service. Staff are extremely knowledgeable and make great recommendations.\\"}","{\\"name\\":\\"Billie Eilish\\",\\"designation\\":\\"Musician\\",\\"description\\":\\"Excellent food. Menu is extensive and seasonal to a particularly high standard. Definitely fine dining. It can be expensive but worth it and they do different deals on different nights so it\\\\u2019s worth checking them out before you book. Highly recommended.\\"}"]', '{"restaurants":"47","users":"214","reference":"96","daily_transactions":"8128"}', '{"facebook":"https:\\/\\/www.facebook.com\\/","twitter":"https:\\/\\/twitter.com\\/","instagram":"https:\\/\\/www.instagram.com\\/","youtube":"https:\\/\\/www.youtube.com\\/"}', '{"enable_status":"1","host_name":"smtp.gmail.com","email_send_to":"helpdesk@hnh-enterprise.com","port_address":"465","user_name":"hnh-enterprise@gmail.com","password":"test"}', 'enable', 'live_server_print', 0, 'live_server_print', '23', '80mm', 'direct_print', '2', '80mm', '192.168.1.12', '192.168.1.13', 'stwtyqxst', '192.168.1.14', 'service', '6%', '10%', NULL, '10%', 'sGmsJaFJVEFCrt1', '3332444', 1, 1, '', ',', 'Yes', 'No', '2', 1, 0, 0, 'enable', 40, 10000, 'Live', 'Yes', 'Yes', 1, 1, 'show', 1, 'show', '[{"counter":1,"status":"1","counter_name":"Sunday","start_time":"01:00 am","end_time":"12:00 am","start_time_int":"1:00","end_time_int":24},{"counter":2,"status":"1","counter_name":"Monday","start_time":"01:00 am","end_time":"11:00 pm","start_time_int":"1:00","end_time_int":"23:00"},{"counter":3,"status":"","counter_name":"Tuesday","start_time":"01:00 pm","end_time":"11:00 pm","start_time_int":"13:00","end_time_int":"23:00"},{"counter":4,"status":"1","counter_name":"Wednesday","start_time":"05:00 pm","end_time":"10:00 pm","start_time_int":"17:00","end_time_int":"22:00"},{"counter":5,"status":"1","counter_name":"Thursday","start_time":"01:00 pm","end_time":"12:00 am","start_time_int":"13:00","end_time_int":24},{"counter":6,"status":"1","counter_name":"Friday","start_time":"08:00 am","end_time":"09:00 pm","start_time_int":"8:00","end_time_int":"21:00"},{"counter":7,"status":"1","counter_name":"Saturday","start_time":"11:00 am","end_time":"04:30 pm","start_time_int":"11:00","end_time_int":"16:30"}]', '', NULL, 1, 1, 1, 'table_bg_1', 1, 1, '{"main_header":"Dine with Delight at HNH Resto","short_des":"Satisfy your cravings with delicious meals at Macdonald. Whether you&#039;re here for a quick bite or a special celebration","main_banner":"08228d971ba94c79229271c56a738ca5.jpg"}', '{"service_title":"Fresh Ingredients, Great Taste","service_heading":"Every Dish Made with Care","service_description":"At HNH Resto, we know great food starts with fresh ingredients. Our chefs put their heart into every dish, making sure each one is packed with flavor and quality. From tasty appetizers to delicious desserts, we have something for every taste. Each meal is made with care, so you can enjoy a wonderful dining experience from start to finish.","service_image":"e9e4f71c0287a5cbec1918aa02c1c3d6.jpg"}', '{"explore_menu_title":"Explore Our Delicious Menu","explore_menu_heading":"Tasty Dishes for Every Taste"}', '{"facebook_link":"x","pinterest_link":"x","google_link":"x","twitter_link":"x"}', 'https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d669.499658313643!2d116.3310427467511!3d-8.586054559715!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sid!2sid!4v1781948274022!5m2!1sid!2sid', 'At Macdonald, we value every customer and believe in creating a connection beyond just great food. If you have questions, feedback, or need assistance, weâ€™re here to help! Reach out to us via phone for quick responses, send us an email for detailed inquiries, or visit us in person to experience our warm hospitality firsthand. Whether itâ€™s about reservations, menu options, catering services, or anything else, weâ€™re always happy to assist. Your thoughts and suggestions mean the world to us, so donâ€™t hesitate to get in touch. We look forward to hearing from you and making your HNH Enterprise experience even better!', '{"about_us_title":"Welcome to HNH Resto","abous_us_heading":"Good Food, Great Memories","about_us_des":"At HNH Resto, we are passionate about food and hospitality. We strive to offer a menu full of delicious dishes made with the finest ingredients, all served in a cozy, friendly environment. We believe that every meal should be memorable, and every guest should feel like family.","about_us_image":"54f6dcc80b42c9235fefee43c2292e95.png"}', '{"common_menu_page_banner":"142b5e8c5f982e031f01abb694937b68.jpg"}', 'd', 'd', 'd', 'd', 'admin@hnh-enterprise.com', NULL, 2, 'Yes', 1, 1, NULL, 1, 1, ''),
	(4, 'KFC R', 'HH', '', 'd/m/Y', 'Asia/Dhaka', '$', 'Before Amount', '2', 1, NULL, NULL, '{"field_2":"1","field_3":"1","field_5":"1","field_2_v":"sandbox","field_3_v":"demo","field_4_v":"demo","field_2_key_1":"AU4W5_vh3LbxnLpd6w6-Ctk5juhxfHPOSii3R_sFvTnC0HPgf-9T7-TZ2UTjH_2xaP5rBcOHUaKVtPiK","field_2_key_2":"EIH1A6UUFtnIKn1OyIejWckUpRDnCQJC7cHNmiDMOOSNr7zPNGvkWq53ULT1Pg3g3eKA89OaQxrd3gi0","field_3_key_1":"sk_test_51GqddZFGCHDmFd2QAXjmjrbYpEiVTjx4VrLifrt2BqPgMEDOvaPpE78MJUQjpRitJYiHgsAVUh3MEPbT3S97WsVq00ErmzU133","field_3_key_2":"pk_test_51GqddZFGCHDmFd2QQCHEDkicU2Y6AiRvUQySrQVzaarBO9c4VJvq7F8geZWCV3JOQK4ETUJHhDXPDVVN0PXyqfIT00uWJ56gPB","field_4_key_1":"rzp_test_pm0zv2KQ07bwi5","field_4_key_2":"2LD1rNucYo9aXxfb1cve1oms","paypal_business_email":"sb-xtr47c5533995@business.example.com","url_paypal":"https:\\/\\/www.sandbox.paypal.com\\/cgi-bin\\/webscr"}', '', '123546789', '', '80mm', 'Yes', '', NULL, 'Yes', 'Local Taxes', '32132587', 'Yes', '0931232', '[{"id":"1","tax":"CGST","tax_rate":"9"},{"id":"1","tax":"SGST","tax_rate":"9"},{"id":"1","tax":"IGST","tax_rate":"6"},{"id":"1","tax":"VAT","tax_rate":"5"}]', 'CGST:SGST:IGST:VAT:', NULL, 5, '{"field_1_0":"AC912936630bb5e4a34cf6247ff9d28f07","field_1_1":"7183bbecf7b47009dd592f1e80f2cb1a","field_1_2":"+15108923589","field_2_0":"wwww","field_2_1":"wwww","field_2_2":"wwww","field_2_3":"+880"}', NULL, NULL, 1, '{"email_address":"test@gmail.com","password":"43241"}', '01812391633', '1', NULL, NULL, 'Disable', 'revhgbrev', '{"site_name":"HNH Enterprise","system_logo":"320612551b106b790e6f2a113039de3e.png","favicon":"b121388844c8a5041ca68911b1256815.ico","footer":"HNH Enterprise"}', NULL, NULL, NULL, 2, NULL, '2025-04-24 03:19:53', 2, 20.99, '33', '33', '33', '15', 'Yes', 'No', NULL, NULL, NULL, NULL, NULL, 'web_browser', NULL, 'web_browser', NULL, '80mm', 'web_browser', NULL, '80mm', NULL, NULL, NULL, NULL, 'delivery', NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, '.', '', 'No', 'No', '2', NULL, NULL, NULL, 'Yes', 0, NULL, 'Live', 'No', 'No', 1, 1, 'show', 1, 'show', NULL, 'enable', NULL, 0, 1, 1, '#3f50e0', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 2, 'Yes', 2, 1, NULL, 0, 0, NULL);

-- Dumping structure for table database.tbl_contacts
CREATE TABLE IF NOT EXISTS `tbl_contacts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(55) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(55) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_contacts: ~0 rows (approximately)

-- Dumping structure for table database.tbl_counters
CREATE TABLE IF NOT EXISTS `tbl_counters` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(55) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `outlet_id` varchar(11) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `invoice_printer_id` int DEFAULT NULL,
  `bill_printer_id` int NOT NULL DEFAULT '0',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `added_date` varchar(55) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `company_id` int DEFAULT '0',
  `del_status` varchar(11) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_counters: ~3 rows (approximately)
INSERT INTO `tbl_counters` (`id`, `name`, `outlet_id`, `invoice_printer_id`, `bill_printer_id`, `description`, `added_date`, `user_id`, `company_id`, `del_status`) VALUES
	(1, 'Kasir', '1', 0, 0, '', '2026-06-20 14:45:09', 1, 1, 'Live'),
	(2, 'Bar', '1', 0, 1, '', '2026-06-20 14:45:28', 1, 1, 'Live'),
	(3, 'Kitchen', '1', 0, 0, '', '2026-06-20 14:45:40', 1, 1, 'Live');

-- Dumping structure for table database.tbl_customers
CREATE TABLE IF NOT EXISTS `tbl_customers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gst_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pre_or_post_payment` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'Post Payment',
  `area_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `date_of_birth` date DEFAULT NULL,
  `date_of_anniversary` date DEFAULT NULL,
  `default_discount` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT '0',
  `added_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `password_online_user` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `same_or_diff_state` int NOT NULL DEFAULT '0',
  `active_code` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=98 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_customers: ~1 rows (approximately)
INSERT INTO `tbl_customers` (`id`, `name`, `phone`, `email`, `address`, `password`, `gst_number`, `pre_or_post_payment`, `area_id`, `user_id`, `company_id`, `del_status`, `date_of_birth`, `date_of_anniversary`, `default_discount`, `added_date`, `password_online_user`, `same_or_diff_state`, `active_code`) VALUES
	(1, 'Walk-in Customer', '', '', '', NULL, NULL, 'Post Payment', 0, 1, 1, 'Live', NULL, NULL, '', '2022-02-28 18:30:49', NULL, 0, NULL);

-- Dumping structure for table database.tbl_customer_address
CREATE TABLE IF NOT EXISTS `tbl_customer_address` (
  `id` int NOT NULL AUTO_INCREMENT,
  `customer_id` int DEFAULT NULL,
  `address` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` int DEFAULT '0',
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_customer_address: ~0 rows (approximately)

-- Dumping structure for table database.tbl_customer_due_receives
CREATE TABLE IF NOT EXISTS `tbl_customer_due_receives` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reference_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_id` int DEFAULT NULL,
  `only_date` date DEFAULT NULL,
  `date` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_id` int DEFAULT NULL,
  `amount` float DEFAULT NULL,
  `note` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `counter_id` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_customer_due_receives: ~0 rows (approximately)

-- Dumping structure for table database.tbl_delivery_partners
CREATE TABLE IF NOT EXISTS `tbl_delivery_partners` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aggregator_tran_code` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `company_id` int unsigned DEFAULT NULL,
  `logo` text COLLATE utf8mb4_unicode_ci,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_delivery_partners: ~0 rows (approximately)

-- Dumping structure for table database.tbl_denominations
CREATE TABLE IF NOT EXISTS `tbl_denominations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `amount` int DEFAULT NULL,
  `description` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_denominations: ~7 rows (approximately)
INSERT INTO `tbl_denominations` (`id`, `amount`, `description`, `company_id`, `del_status`) VALUES
	(1, 1000, '', 1, 'Live'),
	(2, 2000, '', 1, 'Live'),
	(3, 5000, '', 1, 'Live'),
	(4, 10000, '', 1, 'Live'),
	(5, 20000, '', 1, 'Live'),
	(6, 50000, '', 1, 'Live'),
	(8, 100000, '', 1, 'Live');

-- Dumping structure for table database.tbl_expenses
CREATE TABLE IF NOT EXISTS `tbl_expenses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `amount` float DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  `employee_id` int DEFAULT NULL,
  `note` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `payment_id` int DEFAULT '0',
  `added_date_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `counter_id` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_expenses: ~0 rows (approximately)

-- Dumping structure for table database.tbl_expense_items
CREATE TABLE IF NOT EXISTS `tbl_expense_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_expense_items: ~0 rows (approximately)

-- Dumping structure for table database.tbl_explores
CREATE TABLE IF NOT EXISTS `tbl_explores` (
  `id` int NOT NULL AUTO_INCREMENT,
  `explore_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `explore_price` float DEFAULT NULL,
  `explore_des` text COLLATE utf8mb4_unicode_ci,
  `user_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(11) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_explores: ~0 rows (approximately)

-- Dumping structure for table database.tbl_food_menus
CREATE TABLE IF NOT EXISTS `tbl_food_menus` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alternative_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  `description` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sale_price` float DEFAULT NULL,
  `tax_information` text COLLATE utf8mb4_unicode_ci,
  `tax_string` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `photo` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `calories` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `veg_item` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Veg No',
  `beverage_item` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Beverage No',
  `bar_item` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Bar No',
  `parent_id` int NOT NULL DEFAULT '0',
  `vr_ingr` text COLLATE utf8mb4_unicode_ci,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `vr_del_details` text COLLATE utf8mb4_unicode_ci,
  `sale_price_take_away` float DEFAULT NULL,
  `sale_price_delivery` float DEFAULT NULL,
  `delivery_price` text COLLATE utf8mb4_unicode_ci,
  `total_cost` float DEFAULT NULL,
  `loyalty_point` float DEFAULT '0',
  `product_type` int NOT NULL DEFAULT '1',
  `purchase_price` float DEFAULT NULL,
  `alert_quantity` float DEFAULT NULL,
  `ing_category_id` int DEFAULT NULL,
  `combo_ids` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_variation` int NOT NULL DEFAULT '0',
  `show_online` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `company_del` (`company_id`,`del_status`),
  KEY `id_del` (`id`,`del_status`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_food_menus: ~1 rows (approximately)
INSERT INTO `tbl_food_menus` (`id`, `code`, `name`, `alternative_name`, `category_id`, `description`, `sale_price`, `tax_information`, `tax_string`, `user_id`, `company_id`, `photo`, `calories`, `veg_item`, `beverage_item`, `bar_item`, `parent_id`, `vr_ingr`, `del_status`, `vr_del_details`, `sale_price_take_away`, `sale_price_delivery`, `delivery_price`, `total_cost`, `loyalty_point`, `product_type`, `purchase_price`, `alert_quantity`, `ing_category_id`, `combo_ids`, `is_variation`, `show_online`) VALUES
	(1, '001', 'NASI GORENG', '', 1, '', 15000, '[]', '', 1, 1, '05347bbe6c6fd4e4a8404a952024cfee.png', '', 'Veg No', 'Bev No', 'Bar No', 0, NULL, 'Live', NULL, 20000, 25000, '[]', 0, 0, 1, 0, 0, 0, '', 0, NULL);

-- Dumping structure for table database.tbl_food_menus_ingredients
CREATE TABLE IF NOT EXISTS `tbl_food_menus_ingredients` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `ingredient_id` int DEFAULT NULL,
  `consumption` float(10,2) DEFAULT NULL,
  `food_menu_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `cost` float DEFAULT NULL,
  `total` float DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_food_menus_ingredients: ~0 rows (approximately)

-- Dumping structure for table database.tbl_food_menus_modifiers
CREATE TABLE IF NOT EXISTS `tbl_food_menus_modifiers` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `modifier_id` int DEFAULT NULL,
  `food_menu_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_food_menus_modifiers: ~0 rows (approximately)

-- Dumping structure for table database.tbl_food_menu_categories
CREATE TABLE IF NOT EXISTS `tbl_food_menu_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `company_id` int unsigned DEFAULT NULL,
  `order_by` int DEFAULT '0',
  `category_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_food_menu_categories: ~1 rows (approximately)
INSERT INTO `tbl_food_menu_categories` (`id`, `category_name`, `description`, `user_id`, `company_id`, `order_by`, `category_image`, `del_status`) VALUES
	(1, 'Indonesia', '', 1, 1, 0, '', 'Live');

-- Dumping structure for table database.tbl_food_menu_ratings
CREATE TABLE IF NOT EXISTS `tbl_food_menu_ratings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `food_menu_id` int NOT NULL,
  `rating` int NOT NULL,
  `user_id` int NOT NULL,
  `company_id` int NOT NULL,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_food_menu_ratings: ~1 rows (approximately)
INSERT INTO `tbl_food_menu_ratings` (`id`, `food_menu_id`, `rating`, `user_id`, `company_id`, `del_status`) VALUES
	(1, 1, 5, 0, 1, 'Live');

-- Dumping structure for table database.tbl_galleries
CREATE TABLE IF NOT EXISTS `tbl_galleries` (
  `id` int NOT NULL AUTO_INCREMENT,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_galleries: ~0 rows (approximately)

-- Dumping structure for table database.tbl_holds
CREATE TABLE IF NOT EXISTS `tbl_holds` (
  `id` int NOT NULL AUTO_INCREMENT,
  `customer_id` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sale_no` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '000000',
  `total_items` int DEFAULT NULL,
  `sub_total` float DEFAULT NULL,
  `paid_amount` double DEFAULT NULL,
  `due_amount` float DEFAULT NULL,
  `disc` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disc_actual` float DEFAULT NULL,
  `vat` float DEFAULT NULL,
  `total_payable` float DEFAULT NULL,
  `payment_method_id` int DEFAULT NULL,
  `close_time` time NOT NULL,
  `table_id` int DEFAULT NULL,
  `total_item_discount_amount` float NOT NULL,
  `sub_total_with_discount` float NOT NULL,
  `sub_total_discount_amount` float NOT NULL,
  `total_discount_amount` float NOT NULL,
  `charge_type` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_charge` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tips_amount` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tips_amount_actual_charge` float DEFAULT NULL,
  `delivery_charge_actual_charge` float DEFAULT NULL,
  `sub_total_discount_value` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sub_total_discount_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sale_date` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `order_time` time NOT NULL,
  `cooking_start_time` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `cooking_done_time` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `modified` enum('Yes','No') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No',
  `user_id` int DEFAULT NULL,
  `waiter_id` int NOT NULL DEFAULT '0',
  `outlet_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `order_status` tinyint(1) NOT NULL COMMENT '1=new order, 2=invoiced order, 3=closed order',
  `order_type` tinyint(1) NOT NULL COMMENT '1=dine in, 2 = take away, 3 = delivery',
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `is_merge` int NOT NULL DEFAULT '0',
  `counter_id` int NOT NULL DEFAULT '0',
  `is_accept` int NOT NULL DEFAULT '1',
  `given_amount` float DEFAULT NULL,
  `change_amount` float DEFAULT NULL,
  `sale_vat_objects` text COLLATE utf8mb4_unicode_ci,
  `future_sale_status` int NOT NULL DEFAULT '1',
  `random_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_kitchen_bell` int DEFAULT '1',
  `del_address` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_partner_id` int DEFAULT NULL,
  `rounding_amount_hidden` float DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `previous_due_tmp` float DEFAULT NULL,
  `used_loyalty_point` int DEFAULT NULL,
  `split_sale_id` int DEFAULT NULL,
  `orders_table_text` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `self_order_content` text COLLATE utf8mb4_unicode_ci,
  `is_self_order` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No',
  `is_online_order` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'No',
  `self_order_ran_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `self_order_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `token_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_pickup_sale` int NOT NULL DEFAULT '0',
  `order_receiving_id` int NOT NULL DEFAULT '0',
  `pull_update` int NOT NULL DEFAULT '1',
  `is_delete_sender` int NOT NULL DEFAULT '0',
  `is_delete_receiver` int NOT NULL DEFAULT '0',
  `is_update_sender` int NOT NULL DEFAULT '0',
  `is_update_receiver` int NOT NULL DEFAULT '0',
  `online_self_order_receiving_id` int NOT NULL DEFAULT '0',
  `is_update_receiver_admin` int NOT NULL DEFAULT '0',
  `is_delete_receiver_admin` int NOT NULL DEFAULT '0',
  `order_receiving_id_admin` int NOT NULL DEFAULT '0',
  `pull_update_admin` int NOT NULL DEFAULT '1',
  `pull_update_cashier` int NOT NULL DEFAULT '1',
  `combo_items` text COLLATE utf8mb4_unicode_ci,
  `online_payment_details` text COLLATE utf8mb4_unicode_ci,
  `online_order_receiving_id` int NOT NULL DEFAULT '0',
  `is_invoice` int NOT NULL DEFAULT '0',
  `is_kitchen` int NOT NULL DEFAULT '1',
  `zatca_value` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `os_del_out` (`order_status`,`del_status`,`outlet_id`),
  KEY `id_del_outlet` (`id`,`del_status`,`outlet_id`),
  KEY `outlet_order_status` (`outlet_id`,`order_status`),
  KEY `id_del` (`id`,`del_status`),
  KEY `user_date_time_del_order` (`user_id`,`date_time`,`del_status`,`order_status`),
  KEY `table_id_status` (`table_id`,`order_status`),
  KEY `outlet_id_waiter_id_order_status` (`outlet_id`,`waiter_id`,`order_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_holds: ~0 rows (approximately)

-- Dumping structure for table database.tbl_holds_details
CREATE TABLE IF NOT EXISTS `tbl_holds_details` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `food_menu_id` int DEFAULT NULL,
  `menu_name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qty` int DEFAULT NULL,
  `tmp_qty` int DEFAULT NULL,
  `menu_price_without_discount` float NOT NULL,
  `menu_price_with_discount` float NOT NULL,
  `menu_unit_price` float NOT NULL,
  `menu_vat_percentage` float NOT NULL,
  `menu_taxes` text COLLATE utf8mb4_unicode_ci,
  `menu_discount_value` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `menu_note` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `menu_combo_items` text COLLATE utf8mb4_unicode_ci,
  `discount_amount` double DEFAULT NULL,
  `item_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cooking_status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cooking_start_time` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `cooking_done_time` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `previous_id` bigint NOT NULL,
  `loyalty_point_earn` float DEFAULT '0',
  `sales_id` int DEFAULT NULL,
  `order_status` tinyint(1) NOT NULL COMMENT '1=new order,2=invoiced order, 3=closed order',
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `is_free_item` int NOT NULL DEFAULT '0',
  `is_print` int NOT NULL DEFAULT '1',
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `is_merge` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `food_menu_and_sale_id` (`food_menu_id`,`sales_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_holds_details: ~0 rows (approximately)

-- Dumping structure for table database.tbl_holds_details_modifiers
CREATE TABLE IF NOT EXISTS `tbl_holds_details_modifiers` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `modifier_id` int NOT NULL,
  `modifier_price` float NOT NULL,
  `food_menu_id` int NOT NULL,
  `sales_id` int NOT NULL,
  `order_status` tinyint(1) NOT NULL COMMENT '1=new order,2=invoiced order, 3=closed order',
  `sales_details_id` int NOT NULL,
  `menu_vat_percentage` float DEFAULT NULL,
  `menu_taxes` text COLLATE utf8mb4_unicode_ci,
  `user_id` int NOT NULL,
  `outlet_id` int NOT NULL,
  `customer_id` int NOT NULL,
  `is_print` int NOT NULL DEFAULT '1',
  `is_merge` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `sales_id_details_id` (`sales_id`,`sales_details_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_holds_details_modifiers: ~0 rows (approximately)

-- Dumping structure for table database.tbl_holds_table
CREATE TABLE IF NOT EXISTS `tbl_holds_table` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `persons` int NOT NULL,
  `booking_time` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hold_id` int NOT NULL,
  `hold_no` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `outlet_id` int NOT NULL,
  `table_id` int NOT NULL,
  `del_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_holds_table: ~0 rows (approximately)

-- Dumping structure for table database.tbl_ingredients
CREATE TABLE IF NOT EXISTS `tbl_ingredients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  `purchase_price` float DEFAULT NULL,
  `alert_quantity` float DEFAULT NULL,
  `unit_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `purchase_unit_id` float DEFAULT NULL,
  `conversion_rate` float DEFAULT NULL,
  `consumption_unit_cost` float DEFAULT NULL,
  `average_consumption_per_unit` float NOT NULL DEFAULT '0',
  `is_direct_food` int NOT NULL DEFAULT '1',
  `food_id` int DEFAULT NULL,
  `ing_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Plain Ingredient',
  `unit_type` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `del` (`del_status`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_ingredients: ~1 rows (approximately)
INSERT INTO `tbl_ingredients` (`id`, `code`, `name`, `category_id`, `purchase_price`, `alert_quantity`, `unit_id`, `user_id`, `company_id`, `del_status`, `purchase_unit_id`, `conversion_rate`, `consumption_unit_cost`, `average_consumption_per_unit`, `is_direct_food`, `food_id`, `ing_type`, `unit_type`) VALUES
	(1, '001', 'Ayam', 2, 38000, 1, 1, 1, 1, 'Live', 1, 1, 38000, 38000, 1, NULL, 'Plain Ingredient', 1);

-- Dumping structure for table database.tbl_ingredient_categories
CREATE TABLE IF NOT EXISTS `tbl_ingredient_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_ingredient_categories: ~2 rows (approximately)
INSERT INTO `tbl_ingredient_categories` (`id`, `category_name`, `description`, `user_id`, `company_id`, `del_status`) VALUES
	(1, 'Buah', '', 1, 1, 'Live'),
	(2, 'Daging', '', 1, 1, 'Live');

-- Dumping structure for table database.tbl_integration_logs
CREATE TABLE IF NOT EXISTS `tbl_integration_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `provider` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_id` bigint unsigned NOT NULL,
  `reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `external_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `external_secondary_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `attempts` int unsigned NOT NULL DEFAULT '0',
  `last_error` text COLLATE utf8mb4_unicode_ci,
  `request_payload` longtext COLLATE utf8mb4_unicode_ci,
  `response_payload` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_integration_entity` (`provider`,`entity_type`,`entity_id`),
  KEY `idx_integration_status` (`provider`,`status`),
  KEY `idx_integration_reference` (`reference`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_integration_logs: ~0 rows (approximately)

-- Dumping structure for table database.tbl_inventory_adjustment
CREATE TABLE IF NOT EXISTS `tbl_inventory_adjustment` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reference_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` date NOT NULL,
  `note` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employee_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_inventory_adjustment: ~0 rows (approximately)

-- Dumping structure for table database.tbl_inventory_adjustment_ingredients
CREATE TABLE IF NOT EXISTS `tbl_inventory_adjustment_ingredients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ingredient_id` int DEFAULT NULL,
  `consumption_amount` float DEFAULT NULL,
  `inventory_adjustment_id` int DEFAULT NULL,
  `consumption_status` enum('Plus','Minus','') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_inventory_adjustment_ingredients: ~0 rows (approximately)

-- Dumping structure for table database.tbl_kitchens
CREATE TABLE IF NOT EXISTS `tbl_kitchens` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `printer_id` int DEFAULT NULL,
  `print_server_url` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  `outlet_id` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_kitchens: ~2 rows (approximately)
INSERT INTO `tbl_kitchens` (`id`, `name`, `printer_id`, `print_server_url`, `company_id`, `del_status`, `outlet_id`) VALUES
	(1, 'BAR', 0, NULL, 1, 'Live', 1),
	(2, 'KITCHEN', 1, NULL, 1, 'Live', 1);

-- Dumping structure for table database.tbl_kitchen_categories
CREATE TABLE IF NOT EXISTS `tbl_kitchen_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kitchen_id` int DEFAULT NULL,
  `cat_id` int DEFAULT NULL,
  `via_printer` int DEFAULT NULL,
  `del_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  `outlet_id` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_kitchen_categories: ~1 rows (approximately)
INSERT INTO `tbl_kitchen_categories` (`id`, `kitchen_id`, `cat_id`, `via_printer`, `del_status`, `outlet_id`) VALUES
	(1, 2, 1, NULL, 'Live', 1);

-- Dumping structure for table database.tbl_kitchen_sales
CREATE TABLE IF NOT EXISTS `tbl_kitchen_sales` (
  `id` int NOT NULL AUTO_INCREMENT,
  `customer_id` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sale_no` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '000000',
  `total_items` int DEFAULT NULL,
  `sub_total` float DEFAULT NULL,
  `paid_amount` double DEFAULT NULL,
  `due_amount` float DEFAULT NULL,
  `disc` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disc_actual` float DEFAULT NULL,
  `vat` float DEFAULT NULL,
  `total_payable` float DEFAULT NULL,
  `payment_method_id` int DEFAULT NULL,
  `close_time` time NOT NULL,
  `table_id` int DEFAULT NULL,
  `total_item_discount_amount` float NOT NULL,
  `sub_total_with_discount` float NOT NULL,
  `sub_total_discount_amount` float NOT NULL,
  `total_discount_amount` float NOT NULL,
  `charge_type` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_charge` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tips_amount` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tips_amount_actual_charge` float DEFAULT NULL,
  `delivery_charge_actual_charge` float DEFAULT NULL,
  `sub_total_discount_value` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sub_total_discount_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sale_date` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `order_time` time NOT NULL,
  `cooking_start_time` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `cooking_done_time` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `modified` enum('Yes','No') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No',
  `user_id` int DEFAULT NULL,
  `waiter_id` int NOT NULL DEFAULT '0',
  `outlet_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `order_status` tinyint(1) NOT NULL COMMENT '1=new order, 2=invoiced order, 3=closed order',
  `order_type` tinyint(1) NOT NULL COMMENT '1=dine in, 2 = take away, 3 = delivery',
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `is_merge` int NOT NULL DEFAULT '0',
  `counter_id` int NOT NULL DEFAULT '0',
  `is_accept` int NOT NULL DEFAULT '1',
  `given_amount` float DEFAULT NULL,
  `change_amount` float DEFAULT NULL,
  `sale_vat_objects` text COLLATE utf8mb4_unicode_ci,
  `future_sale_status` int NOT NULL DEFAULT '1',
  `random_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_kitchen_bell` int DEFAULT '1',
  `del_address` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_partner_id` int DEFAULT NULL,
  `rounding_amount_hidden` float DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `previous_due_tmp` float DEFAULT NULL,
  `used_loyalty_point` int DEFAULT NULL,
  `split_sale_id` int DEFAULT NULL,
  `orders_table_text` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `self_order_content` text COLLATE utf8mb4_unicode_ci,
  `is_self_order` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No',
  `is_online_order` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'No',
  `self_order_ran_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `self_order_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `token_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_pickup_sale` int NOT NULL DEFAULT '0',
  `order_receiving_id` int NOT NULL DEFAULT '0',
  `pull_update` int NOT NULL DEFAULT '1',
  `is_delete_sender` int NOT NULL DEFAULT '0',
  `is_delete_receiver` int NOT NULL DEFAULT '0',
  `is_update_sender` int NOT NULL DEFAULT '0',
  `is_update_receiver` int NOT NULL DEFAULT '0',
  `online_self_order_receiving_id` int NOT NULL DEFAULT '0',
  `is_update_receiver_admin` int NOT NULL DEFAULT '0',
  `is_delete_receiver_admin` int NOT NULL DEFAULT '0',
  `order_receiving_id_admin` int NOT NULL DEFAULT '0',
  `pull_update_admin` int NOT NULL DEFAULT '1',
  `pull_update_cashier` int NOT NULL DEFAULT '1',
  `combo_items` text COLLATE utf8mb4_unicode_ci,
  `online_payment_details` text COLLATE utf8mb4_unicode_ci,
  `online_order_receiving_id` int NOT NULL DEFAULT '0',
  `is_invoice` int NOT NULL DEFAULT '0',
  `is_kitchen` int NOT NULL DEFAULT '1',
  `zatca_value` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `os_del_out` (`order_status`,`del_status`,`outlet_id`),
  KEY `id_del_outlet` (`id`,`del_status`,`outlet_id`),
  KEY `outlet_order_status` (`outlet_id`,`order_status`),
  KEY `id_del` (`id`,`del_status`),
  KEY `user_date_time_del_order` (`user_id`,`date_time`,`del_status`,`order_status`),
  KEY `table_id_status` (`table_id`,`order_status`),
  KEY `outlet_id_waiter_id_order_status` (`outlet_id`,`waiter_id`,`order_status`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_kitchen_sales: ~5 rows (approximately)
INSERT INTO `tbl_kitchen_sales` (`id`, `customer_id`, `sale_no`, `total_items`, `sub_total`, `paid_amount`, `due_amount`, `disc`, `disc_actual`, `vat`, `total_payable`, `payment_method_id`, `close_time`, `table_id`, `total_item_discount_amount`, `sub_total_with_discount`, `sub_total_discount_amount`, `total_discount_amount`, `charge_type`, `delivery_charge`, `tips_amount`, `tips_amount_actual_charge`, `delivery_charge_actual_charge`, `sub_total_discount_value`, `sub_total_discount_type`, `sale_date`, `date_time`, `order_time`, `cooking_start_time`, `cooking_done_time`, `modified`, `user_id`, `waiter_id`, `outlet_id`, `company_id`, `order_status`, `order_type`, `del_status`, `is_merge`, `counter_id`, `is_accept`, `given_amount`, `change_amount`, `sale_vat_objects`, `future_sale_status`, `random_code`, `is_kitchen_bell`, `del_address`, `delivery_partner_id`, `rounding_amount_hidden`, `status`, `previous_due_tmp`, `used_loyalty_point`, `split_sale_id`, `orders_table_text`, `self_order_content`, `is_self_order`, `is_online_order`, `self_order_ran_code`, `self_order_status`, `token_number`, `is_pickup_sale`, `order_receiving_id`, `pull_update`, `is_delete_sender`, `is_delete_receiver`, `is_update_sender`, `is_update_receiver`, `online_self_order_receiving_id`, `is_update_receiver_admin`, `is_delete_receiver_admin`, `order_receiving_id_admin`, `pull_update_admin`, `pull_update_cashier`, `combo_items`, `online_payment_details`, `online_order_receiving_id`, `is_invoice`, `is_kitchen`, `zatca_value`) VALUES
	(2, '1', 'hLD260620-002', 1, 15000, NULL, NULL, NULL, NULL, 750, 15750, NULL, '00:00:00', 0, 0, 15000, 0, 0, 'service', '', '', 0, 0, '', 'fixed', '2026-06-20', '2026-06-20 16:13:07', '16:13:07', '2026-07-29 00:22:47', '', 'No', 1, 3, 1, 1, 1, 1, 'Live', 0, 1, 1, NULL, NULL, '[{"tax_field_id":"1","tax_field_type":"VAT","tax_field_amount":"750.00"}]', 1, 'CXhNqYk7ki7hu6Q', 2, '', 0, 0, 'Pending', 0, NULL, NULL, '', '{"sale_no":"hLD260620-002","is_merge":"","is_online_order":"","edit_sale_id":"0","waiter_app_status":"No","hidden_given_amount":"0","hidden_change_amount":"0","counter_id":"1","counter_name":"Kasir","random_code":"CXhNqYk7ki7hu6Q","token_number":"","customer_id":"1","customer_address":"","customer_gst_number":"","status":"Pending","user_name":"HNH POS","user_id":"1","zatca_invoice_value":"AQ5ITkggUmVzdGF1cmFudAIIMzIxMzI1ODcDEzIwMjYtMDYtMjBUMTY6MTI6NTIECDE1NzUwLjAwBQY3NTAuMDA=","customer_name":"Walk-in Customer ","delivery_partner_id":"","self_order_table_id":"0","self_order_table_person":"undefined","rounding_amount_hidden":"0.00","previous_due_tmp":"0","waiter_id":"3","waiter_name":"Arya","open_invoice_date_hidden":"2026-06-20","total_items_in_cart":"1","total_items_in_cart_qty":"1","sub_total":"15000.00","sale_date":"2026-06-20","date_time":"2026-06-20 16:13:07","order_time":"16:13:07","charge_type":"service","total_vat":"750.00","total_payable":"15750.00","total_item_discount_amount":"0.00","sub_total_with_discount":"15000.00","sub_total_discount_amount":"0.00","total_discount_amount":"0.00","delivery_charge":"","tips_amount":"","delivery_charge_actual_charge":"","tips_amount_actual_charge":"0.00","sub_total_discount_value":"","sub_total_discount_type":"fixed","order_type":"1","order_status":"1","sale_vat_objects":[{"tax_field_id":"1","tax_field_type":"VAT","tax_field_amount":"750.00"}],"orders_table":[{"table_id":"", "persons":"undefined"}],"table_id":"","orders_table_text":"","items":[{"food_menu_id":"1", "is_print":"1", "is_kot_print":"1", "menu_name":"NASI GORENG", "kitchen_id":"", "kitchen_name":"", "is_free":"0", "rounding_amount_hidden":"0", "item_vat":[{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"CGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"SGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"IGST","tax_field_percentage":"6","item_vat_amount_for_unit_item":"900.00","item_vat_amount_for_all_quantity":"900.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"VAT","tax_field_percentage":"5","item_vat_amount_for_unit_item":"750.00","item_vat_amount_for_all_quantity":"750.00"}],"menu_discount_value":"","discount_type":"fixed","menu_price_without_discount":"15000.00","menu_unit_price":"15000.00","qty":"1","tmp_qty":"undefined","p_qty":"undefined","item_previous_id":"","item_cooking_done_time":"","item_cooking_start_time":"","item_cooking_status":"","item_type":"","menu_price_with_discount":"15000.00","item_discount_amount":"0.00","modifiers_id":"", "modifiers_name":"", "modifiers_price":"", "modifier_vat":"","item_note":"", "discount_reason":"","menu_combo_items":""}]}', 'No', 'No', NULL, 'Pending', NULL, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, 0, 0, 1, 'AQ5ITkggUmVzdGF1cmFudAIIMzIxMzI1ODcDEzIwMjYtMDYtMjBUMTY6MTI6NTIECDE1NzUwLjAwBQY3NTAuMDA='),
	(3, '1', 'nZP260620-003', 1, 15000, NULL, NULL, NULL, NULL, 750, 16866, NULL, '00:00:00', 0, 0, 15000, 0, 0, 'service', '6%', '', 0, 900, '', 'fixed', '2026-06-20', '2026-06-20 16:24:41', '16:24:41', '', '', 'No', 4, 3, 1, 1, 1, 1, 'Live', 0, 1, 1, NULL, NULL, '[{"tax_field_id":"1","tax_field_type":"VAT","tax_field_amount":"750.00"}]', 1, '14HkUgF0ywBd3hx', 2, '', 0, 0, 'Pending', 0, NULL, NULL, '', '{"sale_no":"nZP260620-003","is_merge":"","is_online_order":"","edit_sale_id":"0","waiter_app_status":"No","hidden_given_amount":"0","hidden_change_amount":"0","counter_id":"1","counter_name":"Kasir","random_code":"14HkUgF0ywBd3hx","token_number":"","customer_id":"1","customer_address":"","customer_gst_number":"","status":"Pending","user_name":"Nana","user_id":"4","zatca_invoice_value":"AQ5ITkggUmVzdGF1cmFudAIIMzIxMzI1ODcDEzIwMjYtMDYtMjBUMTY6MjQ6MjYECDE2ODY2LjAwBQY5NjYuMDA=","customer_name":"Walk-in Customer ","delivery_partner_id":"","self_order_table_id":"0","self_order_table_person":"undefined","rounding_amount_hidden":"0.00","previous_due_tmp":"0","waiter_id":"3","waiter_name":"Arya","open_invoice_date_hidden":"2026-06-20","total_items_in_cart":"1","total_items_in_cart_qty":"1","sub_total":"15000.00","sale_date":"2026-06-20","date_time":"2026-06-20 16:24:41","order_time":"16:24:41","charge_type":"service","total_vat":"966.00","total_payable":"16866.00","total_item_discount_amount":"0.00","sub_total_with_discount":"15000.00","sub_total_discount_amount":"0.00","total_discount_amount":"0.00","delivery_charge":"6%","tips_amount":"","delivery_charge_actual_charge":"900.00","tips_amount_actual_charge":"0.00","sub_total_discount_value":"","sub_total_discount_type":"fixed","order_type":"1","order_status":"1","sale_vat_objects":[{"tax_field_id":"1","tax_field_type":"VAT","tax_field_amount":"750.00"}],"orders_table":[{"table_id":"", "persons":"undefined"}],"table_id":"","orders_table_text":"","items":[{"food_menu_id":"1", "is_print":"1", "is_kot_print":"1", "menu_name":"NASI GORENG", "kitchen_id":"", "kitchen_name":"", "is_free":"0", "rounding_amount_hidden":"0", "item_vat":[{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"CGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"SGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"IGST","tax_field_percentage":"6","item_vat_amount_for_unit_item":"900.00","item_vat_amount_for_all_quantity":"900.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"VAT","tax_field_percentage":"5","item_vat_amount_for_unit_item":"750.00","item_vat_amount_for_all_quantity":"750.00"}],"menu_discount_value":"","discount_type":"fixed","menu_price_without_discount":"15000.00","menu_unit_price":"15000.00","qty":"1","tmp_qty":"undefined","p_qty":"undefined","item_previous_id":"","item_cooking_done_time":"","item_cooking_start_time":"","item_cooking_status":"","item_type":"","menu_price_with_discount":"15000.00","item_discount_amount":"0.00","modifiers_id":"", "modifiers_name":"", "modifiers_price":"", "modifier_vat":"","item_note":"", "discount_reason":"","menu_combo_items":""}]}', 'No', 'No', NULL, 'Pending', NULL, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 1, 2, 1, NULL, NULL, 0, 0, 1, 'AQ5ITkggUmVzdGF1cmFudAIIMzIxMzI1ODcDEzIwMjYtMDYtMjBUMTY6MjQ6MjYECDE2ODY2LjAwBQY5NjYuMDA='),
	(4, '1', 'hHR260620-004', 1, 15000, NULL, NULL, NULL, NULL, 750, 15750, NULL, '00:00:00', 0, 0, 15000, 0, 0, 'service', '', '', 0, 0, '', 'fixed', '2026-06-20', '2026-06-20 16:38:06', '16:38:06', '', '', 'No', 1, 3, 1, 1, 1, 1, 'Live', 0, 1, 1, NULL, NULL, '[{"tax_field_id":"1","tax_field_type":"VAT","tax_field_amount":"750.00"}]', 1, 'QyVMESL7U41bMYW', 2, '', 0, 0, 'Pending', 0, NULL, NULL, '', '{"sale_no":"hHR260620-004","is_merge":"","is_online_order":"","edit_sale_id":"0","waiter_app_status":"No","hidden_given_amount":"0","hidden_change_amount":"0","counter_id":"1","counter_name":"Kasir","random_code":"QyVMESL7U41bMYW","token_number":"","customer_id":"1","customer_address":"","customer_gst_number":"","status":"Pending","user_name":"HNH POS","user_id":"1","zatca_invoice_value":"AQ5ITkggUmVzdGF1cmFudAIIMzIxMzI1ODcDEzIwMjYtMDYtMjBUMTY6Mzc6NTIECDE1NzUwLjAwBQY3NTAuMDA=","customer_name":"Walk-in Customer ","delivery_partner_id":"","self_order_table_id":"0","self_order_table_person":"undefined","rounding_amount_hidden":"0.00","previous_due_tmp":"0","waiter_id":"3","waiter_name":"Arya","open_invoice_date_hidden":"2026-06-20","total_items_in_cart":"1","total_items_in_cart_qty":"1","sub_total":"15000.00","sale_date":"2026-06-20","date_time":"2026-06-20 16:38:06","order_time":"16:38:06","charge_type":"service","total_vat":"750.00","total_payable":"15750.00","total_item_discount_amount":"0.00","sub_total_with_discount":"15000.00","sub_total_discount_amount":"0.00","total_discount_amount":"0.00","delivery_charge":"","tips_amount":"","delivery_charge_actual_charge":"","tips_amount_actual_charge":"0.00","sub_total_discount_value":"","sub_total_discount_type":"fixed","order_type":"1","order_status":"1","sale_vat_objects":[{"tax_field_id":"1","tax_field_type":"VAT","tax_field_amount":"750.00"}],"orders_table":[{"table_id":"", "persons":"undefined"}],"table_id":"","orders_table_text":"","items":[{"food_menu_id":"1", "is_print":"1", "is_kot_print":"1", "menu_name":"NASI GORENG", "kitchen_id":"", "kitchen_name":"", "is_free":"0", "rounding_amount_hidden":"0", "item_vat":[{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"CGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"SGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"IGST","tax_field_percentage":"6","item_vat_amount_for_unit_item":"900.00","item_vat_amount_for_all_quantity":"900.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"VAT","tax_field_percentage":"5","item_vat_amount_for_unit_item":"750.00","item_vat_amount_for_all_quantity":"750.00"}],"menu_discount_value":"","discount_type":"fixed","menu_price_without_discount":"15000.00","menu_unit_price":"15000.00","qty":"1","tmp_qty":"undefined","p_qty":"undefined","item_previous_id":"","item_cooking_done_time":"","item_cooking_start_time":"","item_cooking_status":"","item_type":"","menu_price_with_discount":"15000.00","item_discount_amount":"0.00","modifiers_id":"", "modifiers_name":"", "modifiers_price":"", "modifier_vat":"","item_note":"", "discount_reason":"","menu_combo_items":""}]}', 'No', 'No', NULL, 'Pending', NULL, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, 0, 0, 1, 'AQ5ITkggUmVzdGF1cmFudAIIMzIxMzI1ODcDEzIwMjYtMDYtMjBUMTY6Mzc6NTIECDE1NzUwLjAwBQY3NTAuMDA='),
	(6, '1', 'hVL260705-001', 1, 15000, NULL, NULL, NULL, NULL, 750, 16866, NULL, '00:00:00', 0, 0, 15000, 0, 0, 'service', '6%', '', 0, 900, '', 'fixed', '2026-07-05', '2026-07-05 13:00:37', '13:00:37', '', '', 'No', 1, 3, 1, 1, 1, 1, 'Live', 0, 1, 1, NULL, NULL, '[{"tax_field_id":"1","tax_field_type":"VAT","tax_field_amount":"750.00"}]', 1, 'SznfSKEgiTE7QDy', 2, '', 0, 0, 'Pending', 0, NULL, NULL, '', '{"sale_no":"hVL260705-001","is_merge":"","is_online_order":"","edit_sale_id":"0","waiter_app_status":"No","hidden_given_amount":"0","hidden_change_amount":"0","counter_id":"1","counter_name":"Kasir","random_code":"SznfSKEgiTE7QDy","token_number":"","customer_id":"1","customer_address":"","customer_gst_number":"","status":"Pending","user_name":"HNH POS","user_id":"1","zatca_invoice_value":"AQ5ITkggUmVzdGF1cmFudAIIMzIxMzI1ODcDEzIwMjYtMDctMDVUMTM6MDA6MDcECDE2ODY2LjAwBQY5NjYuMDA=","customer_name":"Walk-in Customer ","delivery_partner_id":"","self_order_table_id":"0","self_order_table_person":"undefined","rounding_amount_hidden":"0.00","previous_due_tmp":"0","waiter_id":"3","waiter_name":"Arya","open_invoice_date_hidden":"2026-07-05","total_items_in_cart":"1","total_items_in_cart_qty":"1","sub_total":"15000.00","sale_date":"2026-07-05","date_time":"2026-07-05 13:00:37","order_time":"13:00:37","charge_type":"service","total_vat":"966.00","total_payable":"16866.00","total_item_discount_amount":"0.00","sub_total_with_discount":"15000.00","sub_total_discount_amount":"0.00","total_discount_amount":"0.00","delivery_charge":"6%","tips_amount":"","delivery_charge_actual_charge":"900.00","tips_amount_actual_charge":"0.00","sub_total_discount_value":"","sub_total_discount_type":"fixed","order_type":"1","order_status":"1","sale_vat_objects":[{"tax_field_id":"1","tax_field_type":"VAT","tax_field_amount":"750.00"}],"orders_table":[{"table_id":"", "persons":"undefined"}],"table_id":"","orders_table_text":"","items":[{"food_menu_id":"1", "is_print":"1", "is_kot_print":"1", "menu_name":"NASI GORENG", "kitchen_id":"2", "kitchen_name":"KITCHEN", "is_free":"0", "rounding_amount_hidden":"0", "item_vat":[{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"CGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"SGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"IGST","tax_field_percentage":"6","item_vat_amount_for_unit_item":"900.00","item_vat_amount_for_all_quantity":"900.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"VAT","tax_field_percentage":"5","item_vat_amount_for_unit_item":"750.00","item_vat_amount_for_all_quantity":"750.00"}],"menu_discount_value":"","discount_type":"fixed","menu_price_without_discount":"15000.00","menu_unit_price":"15000.00","qty":"1","tmp_qty":"undefined","p_qty":"undefined","item_previous_id":"","item_cooking_done_time":"","item_cooking_start_time":"","item_cooking_status":"","item_type":"","menu_price_with_discount":"15000.00","item_discount_amount":"0.00","modifiers_id":"", "modifiers_name":"", "modifiers_price":"", "modifier_vat":"","item_note":"", "discount_reason":"","menu_combo_items":""}]}', 'No', 'No', NULL, 'Pending', NULL, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, 0, 0, 1, 'AQ5ITkggUmVzdGF1cmFudAIIMzIxMzI1ODcDEzIwMjYtMDctMDVUMTM6MDA6MDcECDE2ODY2LjAwBQY5NjYuMDA='),
	(7, '1', 'hAZ260727-001', 1, 15000, NULL, NULL, NULL, NULL, 750, 16866, NULL, '00:00:00', 0, 0, 15000, 0, 0, 'service', '6%', '', 0, 900, '', 'fixed', '2026-07-27', '2026-07-27 12:13:14', '19:13:14', '', '', 'No', 1, 3, 1, 1, 1, 1, 'Live', 0, 1, 1, NULL, NULL, '[{"tax_field_id":"1","tax_field_type":"VAT","tax_field_amount":"750.00"}]', 1, 'gJ9vNetJ9mrcs9R', 2, '', 0, 0, 'Pending', 0, NULL, NULL, '', '{"sale_no":"hAZ260727-001","is_merge":"","is_online_order":"","edit_sale_id":"0","waiter_app_status":"No","hidden_given_amount":"0","hidden_change_amount":"0","counter_id":"1","counter_name":"Kasir","random_code":"gJ9vNetJ9mrcs9R","token_number":"","customer_id":"1","customer_address":"","customer_gst_number":"","status":"Pending","user_name":"HNH POS","user_id":"1","zatca_invoice_value":"AQ5ITkggUmVzdGF1cmFudAIIMzIxMzI1ODcDEzIwMjYtMDctMjdUMjA6MTM6MDkECDE2ODY2LjAwBQY5NjYuMDA=","customer_name":"Walk-in Customer ","delivery_partner_id":"","self_order_table_id":"0","self_order_table_person":"undefined","rounding_amount_hidden":"0.00","previous_due_tmp":"0","waiter_id":"3","waiter_name":"Arya","open_invoice_date_hidden":"2026-07-27","total_items_in_cart":"1","total_items_in_cart_qty":"1","sub_total":"15000.00","sale_date":"2026-07-27","date_time":"2026-07-27 19:13:14","order_time":"19:13:14","charge_type":"service","total_vat":"966.00","total_payable":"16866.00","total_item_discount_amount":"0.00","sub_total_with_discount":"15000.00","sub_total_discount_amount":"0.00","total_discount_amount":"0.00","delivery_charge":"6%","tips_amount":"","delivery_charge_actual_charge":"900.00","tips_amount_actual_charge":"0.00","sub_total_discount_value":"","sub_total_discount_type":"fixed","order_type":"1","order_status":"1","sale_vat_objects":[{"tax_field_id":"1","tax_field_type":"VAT","tax_field_amount":"750.00"}],"orders_table":[{"table_id":"", "persons":"undefined"}],"table_id":"","orders_table_text":"","items":[{"food_menu_id":"1", "is_print":"1", "is_kot_print":"1", "menu_name":"NASI GORENG", "kitchen_id":"2", "kitchen_name":"KITCHEN", "is_free":"0", "rounding_amount_hidden":"0", "item_vat":[{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"CGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"SGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"IGST","tax_field_percentage":"6","item_vat_amount_for_unit_item":"900.00","item_vat_amount_for_all_quantity":"900.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"VAT","tax_field_percentage":"5","item_vat_amount_for_unit_item":"750.00","item_vat_amount_for_all_quantity":"750.00"}],"menu_discount_value":"","discount_type":"fixed","menu_price_without_discount":"15000.00","menu_unit_price":"15000.00","qty":"1","tmp_qty":"undefined","p_qty":"undefined","item_previous_id":"","item_cooking_done_time":"","item_cooking_start_time":"","item_cooking_status":"","item_type":"","menu_price_with_discount":"15000.00","item_discount_amount":"0.00","modifiers_id":"", "modifiers_name":"", "modifiers_price":"", "modifier_vat":"","item_note":"", "discount_reason":"","menu_combo_items":""}]}', 'No', 'No', NULL, 'Pending', NULL, 1, 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, NULL, NULL, 0, 0, 1, 'AQ5ITkggUmVzdGF1cmFudAIIMzIxMzI1ODcDEzIwMjYtMDctMjdUMjA6MTM6MDkECDE2ODY2LjAwBQY5NjYuMDA=');

-- Dumping structure for table database.tbl_kitchen_sales_details
CREATE TABLE IF NOT EXISTS `tbl_kitchen_sales_details` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `food_menu_id` int DEFAULT NULL,
  `menu_name` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qty` int DEFAULT NULL,
  `tmp_qty` int DEFAULT NULL,
  `menu_price_without_discount` float NOT NULL,
  `menu_price_with_discount` float NOT NULL,
  `menu_unit_price` float NOT NULL,
  `menu_vat_percentage` float NOT NULL,
  `menu_taxes` text COLLATE utf8mb4_unicode_ci,
  `menu_discount_value` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `menu_note` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `menu_combo_items` text COLLATE utf8mb4_unicode_ci,
  `discount_amount` double DEFAULT NULL,
  `item_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cooking_status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cooking_start_time` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `cooking_done_time` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `previous_id` bigint NOT NULL,
  `loyalty_point_earn` float DEFAULT '0',
  `sales_id` int DEFAULT NULL,
  `order_status` tinyint(1) NOT NULL COMMENT '1=new order,2=invoiced order, 3=closed order',
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `is_free_item` int NOT NULL DEFAULT '0',
  `is_print` int NOT NULL DEFAULT '1',
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `discount_reason` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_merge` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `food_menu_and_sale_id` (`food_menu_id`,`sales_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_kitchen_sales_details: ~5 rows (approximately)
INSERT INTO `tbl_kitchen_sales_details` (`id`, `food_menu_id`, `menu_name`, `qty`, `tmp_qty`, `menu_price_without_discount`, `menu_price_with_discount`, `menu_unit_price`, `menu_vat_percentage`, `menu_taxes`, `menu_discount_value`, `discount_type`, `menu_note`, `menu_combo_items`, `discount_amount`, `item_type`, `cooking_status`, `cooking_start_time`, `cooking_done_time`, `previous_id`, `loyalty_point_earn`, `sales_id`, `order_status`, `user_id`, `outlet_id`, `is_free_item`, `is_print`, `del_status`, `discount_reason`, `is_merge`) VALUES
	(2, 1, 'NASI GORENG', 1, 1, 15000, 15000, 15000, 0, '[{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"CGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"SGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"IGST","tax_field_percentage":"6","item_vat_amount_for_unit_item":"900.00","item_vat_amount_for_all_quantity":"900.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"VAT","tax_field_percentage":"5","item_vat_amount_for_unit_item":"750.00","item_vat_amount_for_all_quantity":"750.00"}]', '', 'fixed', '', '', 0, 'Kitchen Item', 'Started Cooking', '2026-07-29 00:22:47', '0000-00-00 00:00:00', 2, 0, 2, 0, 1, 1, 0, 1, 'Live', '', 0),
	(3, 1, 'NASI GORENG', 1, 1, 15000, 15000, 15000, 0, '[{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"CGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"SGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"IGST","tax_field_percentage":"6","item_vat_amount_for_unit_item":"900.00","item_vat_amount_for_all_quantity":"900.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"VAT","tax_field_percentage":"5","item_vat_amount_for_unit_item":"750.00","item_vat_amount_for_all_quantity":"750.00"}]', '', 'fixed', '', '', 0, 'Kitchen Item', 'New', '0000-00-00 00:00:00', '0000-00-00 00:00:00', 3, 0, 3, 0, 4, 1, 0, 1, 'Live', '', 0),
	(4, 1, 'NASI GORENG', 1, 1, 15000, 15000, 15000, 0, '[{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"CGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"SGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"IGST","tax_field_percentage":"6","item_vat_amount_for_unit_item":"900.00","item_vat_amount_for_all_quantity":"900.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"VAT","tax_field_percentage":"5","item_vat_amount_for_unit_item":"750.00","item_vat_amount_for_all_quantity":"750.00"}]', '', 'fixed', '', '', 0, 'Kitchen Item', 'New', '0000-00-00 00:00:00', '0000-00-00 00:00:00', 4, 0, 4, 0, 1, 1, 0, 1, 'Live', '', 0),
	(6, 1, 'NASI GORENG', 1, 1, 15000, 15000, 15000, 0, '[{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"CGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"SGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"IGST","tax_field_percentage":"6","item_vat_amount_for_unit_item":"900.00","item_vat_amount_for_all_quantity":"900.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"VAT","tax_field_percentage":"5","item_vat_amount_for_unit_item":"750.00","item_vat_amount_for_all_quantity":"750.00"}]', '', 'fixed', '', '', 0, 'Kitchen Item', 'New', '0000-00-00 00:00:00', '0000-00-00 00:00:00', 6, 0, 6, 0, 1, 1, 0, 1, 'Live', '', 0),
	(7, 1, 'NASI GORENG', 1, 1, 15000, 15000, 15000, 0, '[{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"CGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"SGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"IGST","tax_field_percentage":"6","item_vat_amount_for_unit_item":"900.00","item_vat_amount_for_all_quantity":"900.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"VAT","tax_field_percentage":"5","item_vat_amount_for_unit_item":"750.00","item_vat_amount_for_all_quantity":"750.00"}]', '', 'fixed', '', '', 0, 'Kitchen Item', 'New', '0000-00-00 00:00:00', '0000-00-00 00:00:00', 7, 0, 7, 0, 1, 1, 0, 1, 'Live', '', 0);

-- Dumping structure for table database.tbl_kitchen_sales_details_modifiers
CREATE TABLE IF NOT EXISTS `tbl_kitchen_sales_details_modifiers` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `modifier_id` int NOT NULL,
  `modifier_price` float NOT NULL,
  `food_menu_id` int NOT NULL,
  `sales_id` int NOT NULL,
  `order_status` tinyint(1) NOT NULL COMMENT '1=new order,2=invoiced order, 3=closed order',
  `sales_details_id` int NOT NULL,
  `menu_vat_percentage` float DEFAULT NULL,
  `menu_taxes` text COLLATE utf8mb4_unicode_ci,
  `user_id` int NOT NULL,
  `outlet_id` int NOT NULL,
  `customer_id` int NOT NULL,
  `is_print` int NOT NULL DEFAULT '1',
  `is_merge` int NOT NULL DEFAULT '0',
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `sales_id_details_id` (`sales_id`,`sales_details_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_kitchen_sales_details_modifiers: ~0 rows (approximately)

-- Dumping structure for table database.tbl_main_modules
CREATE TABLE IF NOT EXISTS `tbl_main_modules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `del_status` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_main_modules: ~14 rows (approximately)
INSERT INTO `tbl_main_modules` (`id`, `name`, `del_status`) VALUES
	(1, 'common_menu', 'Live'),
	(2, 'Saas', 'Live'),
	(3, 'Settings', 'Live'),
	(4, 'Panel', 'Live'),
	(5, 'purchase', 'Live'),
	(6, 'sale', 'Live'),
	(7, 'expense', 'Live'),
	(8, 'report', 'Live'),
	(9, 'master', 'Live'),
	(10, 'account_user', 'Live'),
	(11, 'allsettingpermission', 'Live'),
	(12, 'online_order_st', 'Live'),
	(13, 'sos_Self_Order', 'Live'),
	(14, 'reservationSetting', 'Live');

-- Dumping structure for table database.tbl_modifiers
CREATE TABLE IF NOT EXISTS `tbl_modifiers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` float DEFAULT NULL,
  `description` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `tax_information` text COLLATE utf8mb4_unicode_ci,
  `tax_string` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_cost` float DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_modifiers: ~1 rows (approximately)
INSERT INTO `tbl_modifiers` (`id`, `name`, `price`, `description`, `user_id`, `company_id`, `tax_information`, `tax_string`, `total_cost`, `del_status`) VALUES
	(1, 'Gula', 1000, '', 1, 1, '[{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"CGST","tax_field_percentage":"9"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"SGST","tax_field_percentage":"9"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"IGST","tax_field_percentage":"6"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"VAT","tax_field_percentage":"5"}]', 'CGST:SGST:IGST:VAT:', 0, 'Live');

-- Dumping structure for table database.tbl_modifier_ingredients
CREATE TABLE IF NOT EXISTS `tbl_modifier_ingredients` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `ingredient_id` int DEFAULT NULL,
  `consumption` float DEFAULT NULL,
  `modifier_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `cost` float DEFAULT NULL,
  `total` float DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_modifier_ingredients: ~0 rows (approximately)

-- Dumping structure for table database.tbl_multiple_currencies
CREATE TABLE IF NOT EXISTS `tbl_multiple_currencies` (
  `id` int NOT NULL AUTO_INCREMENT,
  `currency` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `conversion_rate` float DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_multiple_currencies: ~0 rows (approximately)

-- Dumping structure for table database.tbl_notifications
CREATE TABLE IF NOT EXISTS `tbl_notifications` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `notification` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sale_id` int NOT NULL,
  `waiter_id` int DEFAULT NULL,
  `push_status` int NOT NULL DEFAULT '1',
  `outlet_id` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_notifications: ~0 rows (approximately)

-- Dumping structure for table database.tbl_notification_bar_kitchen_panel
CREATE TABLE IF NOT EXISTS `tbl_notification_bar_kitchen_panel` (
  `id` int NOT NULL AUTO_INCREMENT,
  `notification` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sale_id` int NOT NULL,
  `kitchen_id` int DEFAULT NULL,
  `outlet_id` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_notification_bar_kitchen_panel: ~0 rows (approximately)

-- Dumping structure for table database.tbl_orders_table
CREATE TABLE IF NOT EXISTS `tbl_orders_table` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `persons` int NOT NULL,
  `booking_time` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sale_id` int NOT NULL,
  `sale_no` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `outlet_id` int NOT NULL,
  `table_id` int NOT NULL,
  `del_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_orders_table: ~9 rows (approximately)
INSERT INTO `tbl_orders_table` (`id`, `persons`, `booking_time`, `sale_id`, `sale_no`, `outlet_id`, `table_id`, `del_status`) VALUES
	(1, 0, '2026-06-20 14:56:54', 1, 'hJD260620-001', 1, 0, 'Live'),
	(2, 0, '2026-06-20 14:57:55', 1, 'hJD260620-001', 1, 0, 'Live'),
	(3, 0, '2026-06-20 16:13:04', 2, 'hLD260620-002', 1, 0, 'Live'),
	(4, 0, '2026-06-20 16:24:37', 3, 'nZP260620-003', 1, 0, 'Live'),
	(5, 0, '2026-06-20 16:38:03', 4, 'hHR260620-004', 1, 0, 'Live'),
	(6, 0, '2026-06-23 06:16:17', 5, 'hYF260623-001', 1, 0, 'Live'),
	(7, 0, '2026-06-23 06:18:11', 2, 'hYF260623-001', 1, 0, 'Live'),
	(8, 0, '2026-07-05 13:00:35', 6, 'hVL260705-001', 1, 0, 'Live'),
	(9, 0, '2026-07-27 20:13:16', 7, 'hAZ260727-001', 1, 0, 'Live');

-- Dumping structure for table database.tbl_outlets
CREATE TABLE IF NOT EXISTS `tbl_outlets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `outlet_name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `outlet_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `default_waiter` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `food_menus` text COLLATE utf8mb4_unicode_ci,
  `food_menu_prices` text COLLATE utf8mb4_unicode_ci,
  `delivery_price` text COLLATE utf8mb4_unicode_ci,
  `has_kitchen` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No',
  `active_status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `online_self_order_receiving_id` int NOT NULL DEFAULT '0',
  `created_date` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `online_order_module` int NOT NULL DEFAULT '1',
  `available_online_foods` text COLLATE utf8mb4_unicode_ci,
  `thumb_imgs` text COLLATE utf8mb4_unicode_ci,
  `large_imgs` text COLLATE utf8mb4_unicode_ci,
  `explore_section_items` text COLLATE utf8mb4_unicode_ci,
  `online_order_receiving_id` int NOT NULL DEFAULT '0',
  `reservation_order_receiving_id` int NOT NULL DEFAULT '0',
  `is_zatca_enable` tinyint(1) NOT NULL DEFAULT '0',
  `zatca_outlet` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `zatca_token` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  PRIMARY KEY (`id`),
  CONSTRAINT `tbl_outlets_chk_1` CHECK (json_valid(`zatca_outlet`)),
  CONSTRAINT `tbl_outlets_chk_2` CHECK (json_valid(`zatca_token`))
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_outlets: ~4 rows (approximately)
INSERT INTO `tbl_outlets` (`id`, `outlet_name`, `outlet_code`, `address`, `phone`, `email`, `default_waiter`, `company_id`, `food_menus`, `food_menu_prices`, `delivery_price`, `has_kitchen`, `active_status`, `del_status`, `online_self_order_receiving_id`, `created_date`, `online_order_module`, `available_online_foods`, `thumb_imgs`, `large_imgs`, `explore_section_items`, `online_order_receiving_id`, `reservation_order_receiving_id`, `is_zatca_enable`, `zatca_outlet`, `zatca_token`) VALUES
	(1, 'HNH Restaurant', '000001', 'Jl. Pariwisata Benang Stokel, Dusun Pediti, Desa Teratak, Kec. Batukliang Utara, Kab. Lombok Tengah,', '+628777729987', 'hnh-enterprise@gmail.com', 0, 1, '39,45,116,123,25,19,118,125,20,112,126,111,115,31,18,23,114,21,113,22,29,110,109,119,121,26,124,107,41,122,117,37,108,120,35,104,30,38,,1', '{"tmp39":"49||49||","tmp45":"35||35||","tmp116":"39||39||","tmp123":"149||149||","tmp25":"29||29||","tmp19":"50||50||","tmp118":"99||99||","tmp125":"9||9||","tmp20":"59||59||","tmp112":"299||299||","tmp126":"196||196||","tmp111":"310||310||","tmp115":"199||199||","tmp31":"2||2||","tmp18":"7||7||","tmp23":"49||49||","tmp114":"199||199||","tmp21":"49||49||","tmp113":"249||249||","tmp22":"39||39||","tmp29":"68||68||","tmp110":"89||89||","tmp109":"99||99||","tmp119":"49||49||","tmp121":"49||49||","tmp26":"5||5||","tmp124":"49||49||","tmp107":"150||150||","tmp41":"9||9||","tmp122":"99||99||","tmp117":"99||99||","tmp37":"79||79||","tmp108":"99||99||","tmp120":"49||49||","tmp35":"69||69||","tmp104":"40||40||","tmp30":"6||6||","tmp38":"49||49||","tmp1":"15000||20000||25000"}', '{"index_39":"{\\"index_5\\":\\"49\\",\\"index_4\\":\\"49\\",\\"index_3\\":\\"49\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"49\\"}","index_45":"{\\"index_5\\":\\"35\\",\\"index_4\\":\\"35\\",\\"index_3\\":\\"35\\",\\"index_2\\":\\"35\\",\\"index_1\\":\\"35\\"}","index_116":"{\\"index_5\\":\\"39\\",\\"index_4\\":\\"39\\",\\"index_3\\":\\"39\\",\\"index_2\\":\\"39\\",\\"index_1\\":\\"39\\"}","index_123":"{\\"index_5\\":\\"149\\",\\"index_4\\":\\"194\\",\\"index_3\\":\\"149\\",\\"index_2\\":\\"149\\",\\"index_1\\":\\"149\\"}","index_25":"{\\"index_5\\":\\"29\\",\\"index_4\\":\\"29\\",\\"index_3\\":\\"29\\",\\"index_2\\":\\"29\\",\\"index_1\\":\\"29\\"}","index_19":"{\\"index_5\\":\\"50\\",\\"index_4\\":\\"50\\",\\"index_3\\":\\"50\\",\\"index_2\\":\\"50\\",\\"index_1\\":\\"50\\"}","index_118":"{\\"index_5\\":\\"99\\",\\"index_4\\":\\"99\\",\\"index_3\\":\\"99\\",\\"index_2\\":\\"99\\",\\"index_1\\":\\"99\\"}","index_125":"{\\"index_5\\":\\"9\\",\\"index_4\\":\\"9\\",\\"index_3\\":\\"9\\",\\"index_2\\":\\"9\\",\\"index_1\\":\\"9\\"}","index_20":"{\\"index_5\\":\\"59\\",\\"index_4\\":\\"59\\",\\"index_3\\":\\"59\\",\\"index_2\\":\\"59\\",\\"index_1\\":\\"59\\"}","index_112":"{\\"index_5\\":\\"299\\",\\"index_4\\":\\"299\\",\\"index_3\\":\\"299\\",\\"index_2\\":\\"299\\",\\"index_1\\":\\"299\\"}","index_126":"{\\"index_5\\":\\"196\\",\\"index_4\\":\\"196\\",\\"index_3\\":\\"196\\",\\"index_2\\":\\"196\\",\\"index_1\\":\\"196\\"}","index_111":"{\\"index_5\\":\\"315\\",\\"index_4\\":\\"315\\",\\"index_3\\":\\"315\\",\\"index_2\\":\\"315\\",\\"index_1\\":\\"315\\"}","index_115":"{\\"index_5\\":\\"199\\",\\"index_4\\":\\"199\\",\\"index_3\\":\\"199\\",\\"index_2\\":\\"199\\",\\"index_1\\":\\"199\\"}","index_31":"{\\"index_5\\":\\"2\\",\\"index_4\\":\\"2\\",\\"index_3\\":\\"2\\",\\"index_2\\":\\"2\\",\\"index_1\\":\\"2\\"}","index_18":"{\\"index_5\\":\\"7\\",\\"index_4\\":\\"7\\",\\"index_3\\":\\"7\\",\\"index_2\\":\\"7\\",\\"index_1\\":\\"7\\"}","index_23":"{\\"index_5\\":\\"49\\",\\"index_4\\":\\"49\\",\\"index_3\\":\\"49\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"49\\"}","index_114":"{\\"index_5\\":\\"205\\",\\"index_4\\":\\"205\\",\\"index_3\\":\\"205\\",\\"index_2\\":\\"205\\",\\"index_1\\":\\"205\\"}","index_21":"{\\"index_5\\":\\"49\\",\\"index_4\\":\\"49\\",\\"index_3\\":\\"49\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"49\\"}","index_113":"{\\"index_5\\":\\"259\\",\\"index_4\\":\\"259\\",\\"index_3\\":\\"259\\",\\"index_2\\":\\"259\\",\\"index_1\\":\\"259\\"}","index_22":"{\\"index_5\\":\\"39\\",\\"index_4\\":\\"39\\",\\"index_3\\":\\"39\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"39\\"}","index_29":"{\\"index_5\\":\\"68\\",\\"index_4\\":\\"68\\",\\"index_3\\":\\"68\\",\\"index_2\\":\\"68\\",\\"index_1\\":\\"68\\"}","index_110":"{\\"index_5\\":\\"95\\",\\"index_4\\":\\"95\\",\\"index_3\\":\\"95\\",\\"index_2\\":\\"95\\",\\"index_1\\":\\"95\\"}","index_109":"{\\"index_5\\":\\"105\\",\\"index_4\\":\\"105\\",\\"index_3\\":\\"105\\",\\"index_2\\":\\"105\\",\\"index_1\\":\\"105\\"}","index_119":"{\\"index_5\\":\\"49\\",\\"index_4\\":\\"49\\",\\"index_3\\":\\"49\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"49\\"}","index_121":"{\\"index_5\\":\\"49\\",\\"index_4\\":\\"49\\",\\"index_3\\":\\"49\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"49\\"}","index_26":"{\\"index_5\\":\\"5\\",\\"index_4\\":\\"5\\",\\"index_3\\":\\"5\\",\\"index_2\\":\\"5\\",\\"index_1\\":\\"5\\"}","index_124":"{\\"index_5\\":\\"49\\",\\"index_4\\":\\"49\\",\\"index_3\\":\\"49\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"49\\"}","index_107":"{\\"index_5\\":\\"160\\",\\"index_4\\":\\"160\\",\\"index_3\\":\\"160\\",\\"index_2\\":\\"160\\",\\"index_1\\":\\"160\\"}","index_41":"{\\"index_5\\":\\"9\\",\\"index_4\\":\\"9\\",\\"index_3\\":\\"9\\",\\"index_2\\":\\"9\\",\\"index_1\\":\\"9\\"}","index_122":"{\\"index_5\\":\\"99\\",\\"index_4\\":\\"99\\",\\"index_3\\":\\"99\\",\\"index_2\\":\\"99\\",\\"index_1\\":\\"99\\"}","index_117":"{\\"index_5\\":\\"99\\",\\"index_4\\":\\"99\\",\\"index_3\\":\\"99\\",\\"index_2\\":\\"99\\",\\"index_1\\":\\"99\\"}","index_37":"{\\"index_5\\":\\"79\\",\\"index_4\\":\\"79\\",\\"index_3\\":\\"79\\",\\"index_2\\":\\"79\\",\\"index_1\\":\\"79\\"}","index_108":"{\\"index_5\\":\\"105\\",\\"index_4\\":\\"105\\",\\"index_3\\":\\"105\\",\\"index_2\\":\\"105\\",\\"index_1\\":\\"105\\"}","index_120":"{\\"index_5\\":\\"49\\",\\"index_4\\":\\"49\\",\\"index_3\\":\\"49\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"49\\"}","index_35":"{\\"index_5\\":\\"69\\",\\"index_4\\":\\"69\\",\\"index_3\\":\\"69\\",\\"index_2\\":\\"69\\",\\"index_1\\":\\"69\\"}","index_104":"{\\"index_5\\":\\"55\\",\\"index_4\\":\\"56\\",\\"index_3\\":\\"1\\",\\"index_2\\":\\"1\\",\\"index_1\\":\\"1\\"}","index_30":"{\\"index_5\\":\\"6\\",\\"index_4\\":\\"6\\",\\"index_3\\":\\"6\\",\\"index_2\\":\\"6\\",\\"index_1\\":\\"6\\"}","index_38":"{\\"index_5\\":\\"49\\",\\"index_4\\":\\"49\\",\\"index_3\\":\\"49\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"49\\"}","index_1":"[]"}', 'Yes', 'active', 'Live', 4, NULL, 2, '1_18,1_19,1_20,1_21,1_22,1_23,1_25,1_26,1_29,1_30,1_35,1_37,1_38,1_39,1_41,1_31,1_45,1_104,1_107,1_108,1_109,1_110,1_111,1_112,1_113,1_114,1_115,1_116,1_117,1_118,1_119,1_120,1_121,1_122,1_123,1_124,2_125,1_126,1_129,1_1', '{"thumb_18":"1738500118.png","thumb_19":"1738500077.png","thumb_20":"1738740427.png","thumb_21":"1738740826.png","thumb_22":"1738741673.png","thumb_23":"1738741718.png","thumb_25":"1738741842.png","thumb_26":"1738742663.png","thumb_29":"1738742778.png","thumb_30":"1738742811.png","thumb_35":"1738742940.png","thumb_37":"1738742993.png","thumb_38":"1738743033.png","thumb_39":"1738743066.png","thumb_41":"1738743160.png","thumb_31":"1738742904.png","thumb_45":"1738743183.png","thumb_104":"1738743620.png","thumb_107":"1738743657.png","thumb_108":"1738743680.png","thumb_109":"1738743708.png","thumb_110":"1738743738.png","thumb_111":"1738743766.png","thumb_112":"1738743860.png","thumb_113":"1738744026.png","thumb_114":"1738744053.png","thumb_115":"1738744076.png","thumb_116":"1738744104.png","thumb_117":"1738744133.png","thumb_118":"1738744163.png","thumb_119":"1738744195.png","thumb_120":"1738744222.png","thumb_121":"1738744619.png","thumb_122":"1738744650.png","thumb_123":"1738744694.png","thumb_124":"1738744719.png","thumb_125":"1738744873.png","thumb_126":"1738744910.png","thumb_129":"","thumb_1":""}', '{"large_18":"1738500103.png","large_19":"1738500089.png","large_20":"1738699189.png","large_21":"1738699291.png","large_22":"1738699514.png","large_23":"1738699573.png","large_25":"1738699709.png","large_26":"1738699727.png","large_29":"1738699791.png","large_30":"1738699842.png","large_35":"1738699868.png","large_37":"1738699925.png","large_38":"1738699957.png","large_39":"1738700025.png","large_41":"1738700146.png","large_31":"1738738806.png","large_45":"1738739028.png","large_104":"1738739097.png","large_107":"1738739135.png","large_108":"1738739166.png","large_109":"1738739229.png","large_110":"1738739301.png","large_111":"1738739367.png","large_112":"1738739498.png","large_113":"1738739562.png","large_114":"1738739601.png","large_115":"1738739627.png","large_116":"1738739657.png","large_117":"1738739684.png","large_118":"1738739711.png","large_119":"1738739752.png","large_120":"1738739799.png","large_121":"1738739885.png","large_122":"1738739908.png","large_123":"1738739941.png","large_124":"1738739966.png","large_125":"1738739989.png","large_126":"1738740133.png","large_129":"","large_1":""}', '[{"food_id":"18","name":"Fish Tacos(02)","sale_price":"7","description":"Fish tacos are a delicious dish featuring crispy or grilled fish wrapped in soft corn or flour tortillas. They are typically topped with fresh slaw, creamy sauce, and a squeeze of lime for a perfect balance of flavors and textures."},{"food_id":"19","name":"Black Pepper Beef(03)","sale_price":"50","description":"Black Pepper Beef is a flavorful stir-fry dish featuring tender beef cooked with bell peppers, onions, and a rich black pepper sauce. Served with rice or noodles, it offers a perfect balance of savory, spicy, and aromatic flavors."},{"food_id":"20","name":"Ceviche(04)","sale_price":"59","description":"Ceviche is a refreshing seafood dish made with fresh raw fish cured in citrus juice, mixed with onions, cilantro, and peppers. Served chilled, it offers a perfect balance of tangy, spicy, and savory flavors."},{"food_id":"41","name":"Shrimp Toast(025)","sale_price":"9","description":"Shrimp Toast is a crispy appetizer made with seasoned shrimp paste spread on bread, then fried to golden perfection. Served with dipping sauce, it offers a delicious balance of savory, crunchy, and umami flavors."}]', 38, 5, 0, '{"legal_name_en":"","legal_name_ar":"","vat_number":"","cr_number":"","postal_code":"","address":""}', NULL),
	(2, 'KFC Zone', '000002', '328 Bobcat Drive, Washington, United States', '7895478', '', 0, 1, '39,45,116,25,19,118,125,20,112,126,111,115,31,18,23,114,21,113,22,29,110,109,119,121,26,124,107,41,122,117,37,108,120,35,104,30,38,123,', '{"tmp39":"49||49||","tmp45":"35||35||","tmp116":"39||39||","tmp25":"29||29||","tmp19":"50||50||","tmp118":"99||99||","tmp125":"9||9||","tmp20":"59||59||","tmp112":"299||299||","tmp126":"196||196||","tmp111":"310||310||","tmp115":"199||199||","tmp31":"2||2||","tmp18":"7||7||","tmp23":"49||49||","tmp114":"199||199||","tmp21":"49||49||","tmp113":"249||249||","tmp22":"39||39||","tmp29":"68||68||","tmp110":"89||89||","tmp109":"99||99||","tmp119":"49||49||","tmp121":"49||49||","tmp26":"5||5||","tmp124":"49||49||","tmp107":"150||150||","tmp41":"9||9||","tmp122":"99||99||","tmp117":"99||99||","tmp37":"79||79||","tmp108":"99||99||","tmp120":"49||49||","tmp35":"69||69||","tmp104":"40||40||","tmp30":"6||6||","tmp38":"49||49||","tmp123":"149||149||"}', '{"index_39":"{\\"index_5\\":\\"49\\",\\"index_4\\":\\"49\\",\\"index_3\\":\\"49\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"49\\"}","index_45":"{\\"index_5\\":\\"35\\",\\"index_4\\":\\"35\\",\\"index_3\\":\\"35\\",\\"index_2\\":\\"35\\",\\"index_1\\":\\"35\\"}","index_116":"{\\"index_5\\":\\"39\\",\\"index_4\\":\\"39\\",\\"index_3\\":\\"39\\",\\"index_2\\":\\"39\\",\\"index_1\\":\\"39\\"}","index_25":"{\\"index_5\\":\\"29\\",\\"index_4\\":\\"29\\",\\"index_3\\":\\"29\\",\\"index_2\\":\\"29\\",\\"index_1\\":\\"29\\"}","index_19":"{\\"index_5\\":\\"50\\",\\"index_4\\":\\"50\\",\\"index_3\\":\\"50\\",\\"index_2\\":\\"50\\",\\"index_1\\":\\"50\\"}","index_118":"{\\"index_5\\":\\"99\\",\\"index_4\\":\\"99\\",\\"index_3\\":\\"99\\",\\"index_2\\":\\"99\\",\\"index_1\\":\\"99\\"}","index_125":"{\\"index_5\\":\\"9\\",\\"index_4\\":\\"9\\",\\"index_3\\":\\"9\\",\\"index_2\\":\\"9\\",\\"index_1\\":\\"9\\"}","index_20":"{\\"index_5\\":\\"59\\",\\"index_4\\":\\"59\\",\\"index_3\\":\\"59\\",\\"index_2\\":\\"59\\",\\"index_1\\":\\"59\\"}","index_112":"{\\"index_5\\":\\"299\\",\\"index_4\\":\\"299\\",\\"index_3\\":\\"299\\",\\"index_2\\":\\"299\\",\\"index_1\\":\\"299\\"}","index_126":"{\\"index_5\\":\\"196\\",\\"index_4\\":\\"196\\",\\"index_3\\":\\"196\\",\\"index_2\\":\\"196\\",\\"index_1\\":\\"196\\"}","index_111":"{\\"index_5\\":\\"315\\",\\"index_4\\":\\"315\\",\\"index_3\\":\\"315\\",\\"index_2\\":\\"315\\",\\"index_1\\":\\"315\\"}","index_115":"{\\"index_5\\":\\"199\\",\\"index_4\\":\\"199\\",\\"index_3\\":\\"199\\",\\"index_2\\":\\"199\\",\\"index_1\\":\\"199\\"}","index_31":"{\\"index_5\\":\\"2\\",\\"index_4\\":\\"2\\",\\"index_3\\":\\"2\\",\\"index_2\\":\\"2\\",\\"index_1\\":\\"2\\"}","index_18":"{\\"index_5\\":\\"7\\",\\"index_4\\":\\"7\\",\\"index_3\\":\\"7\\",\\"index_2\\":\\"7\\",\\"index_1\\":\\"7\\"}","index_23":"{\\"index_5\\":\\"49\\",\\"index_4\\":\\"49\\",\\"index_3\\":\\"49\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"49\\"}","index_114":"{\\"index_5\\":\\"205\\",\\"index_4\\":\\"205\\",\\"index_3\\":\\"205\\",\\"index_2\\":\\"205\\",\\"index_1\\":\\"205\\"}","index_21":"{\\"index_5\\":\\"49\\",\\"index_4\\":\\"49\\",\\"index_3\\":\\"49\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"49\\"}","index_113":"{\\"index_5\\":\\"259\\",\\"index_4\\":\\"259\\",\\"index_3\\":\\"259\\",\\"index_2\\":\\"259\\",\\"index_1\\":\\"259\\"}","index_22":"{\\"index_5\\":\\"39\\",\\"index_4\\":\\"39\\",\\"index_3\\":\\"39\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"39\\"}","index_29":"{\\"index_5\\":\\"68\\",\\"index_4\\":\\"68\\",\\"index_3\\":\\"68\\",\\"index_2\\":\\"68\\",\\"index_1\\":\\"68\\"}","index_110":"{\\"index_5\\":\\"95\\",\\"index_4\\":\\"95\\",\\"index_3\\":\\"95\\",\\"index_2\\":\\"95\\",\\"index_1\\":\\"95\\"}","index_109":"{\\"index_5\\":\\"105\\",\\"index_4\\":\\"105\\",\\"index_3\\":\\"105\\",\\"index_2\\":\\"105\\",\\"index_1\\":\\"105\\"}","index_119":"{\\"index_5\\":\\"49\\",\\"index_4\\":\\"49\\",\\"index_3\\":\\"49\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"49\\"}","index_121":"{\\"index_5\\":\\"49\\",\\"index_4\\":\\"49\\",\\"index_3\\":\\"49\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"49\\"}","index_26":"{\\"index_5\\":\\"5\\",\\"index_4\\":\\"5\\",\\"index_3\\":\\"5\\",\\"index_2\\":\\"5\\",\\"index_1\\":\\"5\\"}","index_124":"{\\"index_5\\":\\"49\\",\\"index_4\\":\\"49\\",\\"index_3\\":\\"49\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"49\\"}","index_107":"{\\"index_5\\":\\"160\\",\\"index_4\\":\\"160\\",\\"index_3\\":\\"160\\",\\"index_2\\":\\"160\\",\\"index_1\\":\\"160\\"}","index_41":"{\\"index_5\\":\\"9\\",\\"index_4\\":\\"9\\",\\"index_3\\":\\"9\\",\\"index_2\\":\\"9\\",\\"index_1\\":\\"9\\"}","index_122":"{\\"index_5\\":\\"99\\",\\"index_4\\":\\"99\\",\\"index_3\\":\\"99\\",\\"index_2\\":\\"99\\",\\"index_1\\":\\"99\\"}","index_117":"{\\"index_5\\":\\"99\\",\\"index_4\\":\\"99\\",\\"index_3\\":\\"99\\",\\"index_2\\":\\"99\\",\\"index_1\\":\\"99\\"}","index_37":"{\\"index_5\\":\\"79\\",\\"index_4\\":\\"79\\",\\"index_3\\":\\"79\\",\\"index_2\\":\\"79\\",\\"index_1\\":\\"79\\"}","index_108":"{\\"index_5\\":\\"105\\",\\"index_4\\":\\"105\\",\\"index_3\\":\\"105\\",\\"index_2\\":\\"105\\",\\"index_1\\":\\"105\\"}","index_120":"{\\"index_5\\":\\"49\\",\\"index_4\\":\\"49\\",\\"index_3\\":\\"49\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"49\\"}","index_35":"{\\"index_5\\":\\"69\\",\\"index_4\\":\\"69\\",\\"index_3\\":\\"69\\",\\"index_2\\":\\"69\\",\\"index_1\\":\\"69\\"}","index_104":"{\\"index_5\\":\\"55\\",\\"index_4\\":\\"56\\",\\"index_3\\":\\"1\\",\\"index_2\\":\\"1\\",\\"index_1\\":\\"1\\"}","index_30":"{\\"index_5\\":\\"6\\",\\"index_4\\":\\"6\\",\\"index_3\\":\\"6\\",\\"index_2\\":\\"6\\",\\"index_1\\":\\"6\\"}","index_38":"{\\"index_5\\":\\"49\\",\\"index_4\\":\\"49\\",\\"index_3\\":\\"49\\",\\"index_2\\":\\"49\\",\\"index_1\\":\\"49\\"}","index_123":"{\\"index_5\\":\\"149\\",\\"index_4\\":\\"194\\",\\"index_3\\":\\"149\\",\\"index_2\\":\\"149\\",\\"index_1\\":\\"149\\"}"}', 'No', 'active', 'Deleted', 4, NULL, 2, NULL, NULL, NULL, NULL, 5, 3, 0, NULL, NULL),
	(4, 'KFC Modern Zone', '000001', 'kp, uk', '54897', '', 0, 4, NULL, NULL, NULL, 'No', 'active', 'Live', 0, '2025-04-24', 1, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL),
	(5, 'MAMA FOOD', '000003', 'Jl. Kuta Mandalika, Lombok Tengah NTB', '087276627', '', 0, 1, ',1', '{"tmp1":"15000||20000||25000"}', '{"index_1":"[]"}', 'No', 'active', 'Live', 0, '2026-06-20', 1, NULL, NULL, NULL, NULL, 0, 0, 0, NULL, NULL);

-- Dumping structure for table database.tbl_payment_histories
CREATE TABLE IF NOT EXISTS `tbl_payment_histories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `payment_type` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `payment_date` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` float DEFAULT NULL,
  `trans_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `json_details` text COLLATE utf8mb4_unicode_ci,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_payment_histories: ~0 rows (approximately)

-- Dumping structure for table database.tbl_payment_methods
CREATE TABLE IF NOT EXISTS `tbl_payment_methods` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int NOT NULL,
  `company_id` int NOT NULL,
  `order_by` int DEFAULT NULL,
  `personalinformation` text COLLATE utf8mb4_unicode_ci,
  `del_status` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_payment_methods: ~5 rows (approximately)
INSERT INTO `tbl_payment_methods` (`id`, `name`, `description`, `user_id`, `company_id`, `order_by`, `personalinformation`, `del_status`) VALUES
	(1, 'Cash', '', 1, 1, 1, '', 'Live'),
	(2, 'Credit Card', 'Card', 1, 1, 1, NULL, 'Live'),
	(3, 'Check', '', 1, 1, 2, NULL, 'Live'),
	(4, 'Bank Transfer', '', 1, 1, 3, NULL, 'Live'),
	(5, 'Loyalty Point', '', 1, 1, 4, NULL, 'Live');

-- Dumping structure for table database.tbl_plugins
CREATE TABLE IF NOT EXISTS `tbl_plugins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_id` int NOT NULL,
  `details` varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bestoro` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active_status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Active',
  `installation_date` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `version` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_plugins: ~1 rows (approximately)
INSERT INTO `tbl_plugins` (`id`, `name`, `product_id`, `details`, `bestoro`, `active_status`, `installation_date`, `version`, `company_id`, `del_status`) VALUES
	(1, 'Saas', 23033741, 'HNH Enterprise Saas Module', 'fTzfWnSWR', 'Active', '2021-03-22', '1.1', 1, 'Live');

-- Dumping structure for table database.tbl_premade_ingredients
CREATE TABLE IF NOT EXISTS `tbl_premade_ingredients` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `ingredient_id` int DEFAULT NULL,
  `consumption` float DEFAULT NULL,
  `pre_made_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `cost` float DEFAULT NULL,
  `total` float DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `food_menu_del` (`pre_made_id`,`del_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_premade_ingredients: ~0 rows (approximately)

-- Dumping structure for table database.tbl_pricing_plans
CREATE TABLE IF NOT EXISTS `tbl_pricing_plans` (
  `id` int NOT NULL AUTO_INCREMENT,
  `plan_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_type` text COLLATE utf8mb4_unicode_ci,
  `link_for_paypal` text COLLATE utf8mb4_unicode_ci,
  `link_for_stripe` text COLLATE utf8mb4_unicode_ci,
  `monthly_cost` float DEFAULT NULL,
  `price_for_month2` float DEFAULT NULL,
  `number_of_maximum_users` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `number_of_maximum_outlets` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `number_of_maximum_invoices` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trail_days` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `free_trial_status` varchar(11) COLLATE utf8mb4_unicode_ci DEFAULT 'No',
  `is_recommended` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'No',
  `description` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price_interval` varchar(11) COLLATE utf8mb4_unicode_ci DEFAULT 'monthly',
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_pricing_plans: ~3 rows (approximately)
INSERT INTO `tbl_pricing_plans` (`id`, `plan_name`, `payment_type`, `link_for_paypal`, `link_for_stripe`, `monthly_cost`, `price_for_month2`, `number_of_maximum_users`, `number_of_maximum_outlets`, `number_of_maximum_invoices`, `trail_days`, `free_trial_status`, `is_recommended`, `description`, `price_interval`, `del_status`) VALUES
	(1, 'Silver', '2', '', '', 10.99, 9.99, '2', '2', '500', '365', 'No', 'No', '', 'yearly', 'Live'),
	(2, 'Gold', '2', '', '', 20.99, 18.99, '5', '5', '2000', '15', 'No', 'No', '', 'monthly', 'Live'),
	(3, 'Platinum', '1', '', '', 29.99, 25.99, '9', '4', '4000', '15', 'No', 'Yes', '', 'monthly', 'Live');

-- Dumping structure for table database.tbl_printers
CREATE TABLE IF NOT EXISTS `tbl_printers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `path` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `characters_per_line` int DEFAULT NULL,
  `printer_ip_address` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `printer_port` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `outlet_id` int NOT NULL DEFAULT '0',
  `printing_choice` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ipvfour_address` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `print_format` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `inv_qr_code_enable_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `open_cash_drawer_when_printing_invoice` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No',
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_printers: ~1 rows (approximately)
INSERT INTO `tbl_printers` (`id`, `path`, `title`, `type`, `profile_`, `characters_per_line`, `printer_ip_address`, `printer_port`, `company_id`, `outlet_id`, `printing_choice`, `ipvfour_address`, `print_format`, `inv_qr_code_enable_status`, `open_cash_drawer_when_printing_invoice`, `del_status`) VALUES
	(1, '', 'Bar 1', '', '', 0, '', '', 1, 1, 'web_browser_popup', '', '80mm', 'Disable', 'No', 'Live');

-- Dumping structure for table database.tbl_production
CREATE TABLE IF NOT EXISTS `tbl_production` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reference_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_production: ~0 rows (approximately)

-- Dumping structure for table database.tbl_production_ingredients
CREATE TABLE IF NOT EXISTS `tbl_production_ingredients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ingredient_id` int DEFAULT NULL,
  `quantity_amount` float DEFAULT NULL,
  `production_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `status` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_production_ingredients: ~0 rows (approximately)

-- Dumping structure for table database.tbl_promotions
CREATE TABLE IF NOT EXISTS `tbl_promotions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `type` int DEFAULT NULL,
  `food_menu_id` varchar(11) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qty` float DEFAULT NULL,
  `get_food_menu_id` varchar(11) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `get_qty` float DEFAULT NULL,
  `discount` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int DEFAULT '1',
  `outlet_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `promotion_code` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `del_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_promotions: ~0 rows (approximately)

-- Dumping structure for table database.tbl_purchase
CREATE TABLE IF NOT EXISTS `tbl_purchase` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reference_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `supplier_id` int DEFAULT NULL,
  `date` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtotal` float DEFAULT NULL,
  `other` float DEFAULT NULL,
  `grand_total` float DEFAULT NULL,
  `paid` float DEFAULT NULL,
  `due` float DEFAULT NULL,
  `note` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `added_date_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `payment_id` int NOT NULL DEFAULT '0',
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `counter_id` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_purchase: ~0 rows (approximately)

-- Dumping structure for table database.tbl_purchase_ingredients
CREATE TABLE IF NOT EXISTS `tbl_purchase_ingredients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ingredient_id` int DEFAULT NULL,
  `unit_price` float DEFAULT NULL,
  `quantity_amount` float DEFAULT NULL,
  `total` float DEFAULT NULL,
  `purchase_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `cost_per_unit` float NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_purchase_ingredients: ~0 rows (approximately)

-- Dumping structure for table database.tbl_register
CREATE TABLE IF NOT EXISTS `tbl_register` (
  `id` int NOT NULL AUTO_INCREMENT,
  `opening_balance` float DEFAULT NULL,
  `opening_details` text COLLATE utf8mb4_unicode_ci,
  `closing_balance` float DEFAULT NULL,
  `opening_balance_date_time` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `closing_balance_date_time` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sale_paid_amount` float DEFAULT NULL,
  `refund_amount` float DEFAULT NULL,
  `customer_due_receive` float DEFAULT NULL,
  `payment_methods_sale` text COLLATE utf8mb4_unicode_ci,
  `register_status` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1=open,2=closed',
  `others_currency` text COLLATE utf8mb4_unicode_ci,
  `total_purchase` float DEFAULT NULL,
  `total_due_payment` float DEFAULT NULL,
  `total_expense` float DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `counter_id` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_register: ~1 rows (approximately)
INSERT INTO `tbl_register` (`id`, `opening_balance`, `opening_details`, `closing_balance`, `opening_balance_date_time`, `closing_balance_date_time`, `sale_paid_amount`, `refund_amount`, `customer_due_receive`, `payment_methods_sale`, `register_status`, `others_currency`, `total_purchase`, `total_due_payment`, `total_expense`, `user_id`, `outlet_id`, `company_id`, `counter_id`) VALUES
	(1, 0, '["1||Cash||0","2||Credit Card||0","3||Check||0","4||Bank Transfer||0","5||Loyalty Point||0"]', 0, '2026-06-20 14:46:19', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, 1, 1, 1, 1);

-- Dumping structure for table database.tbl_reservations
CREATE TABLE IF NOT EXISTS `tbl_reservations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `company_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `name` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `number_of_guest` int DEFAULT NULL,
  `reservation_date` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reservation_time` varchar(55) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reservation_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `special_request` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `del_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  `reservation_order_receiving_id` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_reservations: ~0 rows (approximately)

-- Dumping structure for table database.tbl_roles
CREATE TABLE IF NOT EXISTS `tbl_roles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  `company_id` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_roles: ~1 rows (approximately)
INSERT INTO `tbl_roles` (`id`, `role_name`, `del_status`, `company_id`) VALUES
(1, 'Cashier', 'Live', 1),
(2, 'Super Administrator', 'Live', 1),
(3, 'Administrator', 'Live', 1);

-- Dumping structure for table database.tbl_role_access
CREATE TABLE IF NOT EXISTS `tbl_role_access` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role_id` int DEFAULT NULL,
  `access_parent_id` int DEFAULT NULL,
  `access_child_id` int DEFAULT NULL,
  `del_status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_role_access: ~44 rows (approximately)
INSERT INTO `tbl_role_access` (`id`, `role_id`, `access_parent_id`, `access_child_id`, `del_status`) VALUES
	(4, 1, 330, 331, 'Live'),
	(5, 1, 314, 315, 'Live'),
	(6, 1, 142, 143, 'Live'),
	(7, 1, 142, 146, 'Live'),
	(8, 1, 142, 144, 'Live'),
	(9, 1, 142, 145, 'Live'),
	(10, 1, 255, 256, 'Live'),
	(11, 1, 255, 259, 'Live'),
	(12, 1, 255, 257, 'Live'),
	(13, 1, 255, 258, 'Live'),
	(14, 1, 249, 250, 'Live'),
	(15, 1, 249, 253, 'Live'),
	(16, 1, 249, 251, 'Live'),
	(17, 1, 249, 254, 'Live'),
	(18, 1, 249, 252, 'Live'),
	(19, 1, 73, 90, 'Live'),
	(20, 1, 73, 81, 'Live'),
	(21, 1, 73, 75, 'Live'),
	(22, 1, 73, 94, 'Live'),
	(23, 1, 73, 84, 'Live'),
	(24, 1, 73, 91, 'Live'),
	(25, 1, 73, 80, 'Live'),
	(26, 1, 73, 87, 'Live'),
	(27, 1, 73, 352, 'Live'),
	(28, 1, 73, 82, 'Live'),
	(29, 1, 73, 79, 'Live'),
	(30, 1, 73, 95, 'Live'),
	(31, 1, 73, 83, 'Live'),
	(32, 1, 73, 96, 'Live'),
	(33, 1, 73, 88, 'Live'),
	(34, 1, 73, 76, 'Live'),
	(35, 1, 73, 78, 'Live'),
	(36, 1, 73, 92, 'Live'),
	(37, 1, 73, 74, 'Live'),
	(38, 1, 73, 85, 'Live'),
	(39, 1, 73, 86, 'Live'),
	(40, 1, 73, 77, 'Live'),
	(41, 1, 73, 93, 'Live'),
	(42, 1, 73, 89, 'Live'),
	(43, 1, 1, 2, 'Live'),
	(44, 1, 310, 311, 'Live'),
	(45, 1, 310, 312, 'Live'),
	(46, 1, 310, 313, 'Live'),
	(47, 1, 129, 130, 'Live');

-- Dumping structure for table database.tbl_running_orders
CREATE TABLE IF NOT EXISTS `tbl_running_orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int NOT NULL DEFAULT '0',
  `del_status` varchar(12) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `sale_no` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_running_orders: ~0 rows (approximately)

-- Dumping structure for table database.tbl_running_order_tables
CREATE TABLE IF NOT EXISTS `tbl_running_order_tables` (
  `id` int NOT NULL AUTO_INCREMENT,
  `table_content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `del_status` varchar(12) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `sale_no` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `table_id` int NOT NULL DEFAULT '0',
  `outlet_id` int NOT NULL DEFAULT '0',
  `persons` int DEFAULT '0',
  `company_id` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_running_order_tables: ~0 rows (approximately)

-- Dumping structure for table database.tbl_sales
CREATE TABLE IF NOT EXISTS `tbl_sales` (
  `id` int NOT NULL AUTO_INCREMENT,
  `customer_id` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sale_no` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '000000',
  `total_items` int DEFAULT NULL,
  `sub_total` float DEFAULT NULL,
  `paid_amount` double DEFAULT NULL,
  `due_amount` float DEFAULT NULL,
  `disc` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disc_actual` float DEFAULT NULL,
  `vat` float DEFAULT NULL,
  `total_payable` float DEFAULT NULL,
  `payment_method_id` int DEFAULT NULL,
  `close_time` time NOT NULL,
  `table_id` int DEFAULT NULL,
  `total_item_discount_amount` float NOT NULL,
  `sub_total_with_discount` float NOT NULL,
  `sub_total_discount_amount` float NOT NULL,
  `total_discount_amount` float NOT NULL,
  `charge_type` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_charge` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tips_amount` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tips_amount_actual_charge` float DEFAULT NULL,
  `delivery_charge_actual_charge` float DEFAULT NULL,
  `sub_total_discount_value` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sub_total_discount_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sale_date` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `order_time` time NOT NULL,
  `cooking_start_time` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cooking_done_time` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `modified` enum('Yes','No') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'No',
  `user_id` int DEFAULT NULL,
  `waiter_id` int NOT NULL DEFAULT '0',
  `outlet_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `order_status` tinyint(1) NOT NULL COMMENT '1=new order, 2=invoiced order, 3=closed order',
  `order_type` tinyint(1) NOT NULL COMMENT '1=dine in, 2 = take away, 3 = delivery',
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `zatca_value` text COLLATE utf8mb4_unicode_ci,
  `counter_id` int NOT NULL DEFAULT '0',
  `given_amount` float DEFAULT NULL,
  `change_amount` float DEFAULT NULL,
  `sale_vat_objects` text COLLATE utf8mb4_unicode_ci,
  `future_sale_status` int NOT NULL DEFAULT '1',
  `random_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_kitchen_bell` int DEFAULT '1',
  `is_self_order` int NOT NULL DEFAULT '0',
  `self_order_ran_code` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `self_order_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `del_address` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_partner_id` int DEFAULT NULL,
  `rounding_amount_hidden` float DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `previous_due_tmp` float DEFAULT NULL,
  `used_loyalty_point` int DEFAULT NULL,
  `split_sale_id` int DEFAULT NULL,
  `orders_table_text` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `refund_date_time` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `refund_payment_id` int NOT NULL DEFAULT '0',
  `total_refund` float DEFAULT NULL,
  `refund_content` text COLLATE utf8mb4_unicode_ci,
  `token_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `self_order_content` text COLLATE utf8mb4_unicode_ci,
  `paid_date_time` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_invoice` int NOT NULL DEFAULT '1',
  `zatca_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zatca_response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  PRIMARY KEY (`id`),
  KEY `os_del_out` (`order_status`,`del_status`,`outlet_id`),
  KEY `id_del_outlet` (`id`,`del_status`,`outlet_id`),
  KEY `outlet_order_status` (`outlet_id`,`order_status`),
  KEY `id_del` (`id`,`del_status`),
  KEY `user_date_time_del_order` (`user_id`,`date_time`,`del_status`,`order_status`),
  KEY `table_id_status` (`table_id`,`order_status`),
  KEY `outlet_id_waiter_id_order_status` (`outlet_id`,`waiter_id`,`order_status`),
  KEY `get_orders_for_delete_runnig_orders` (`sale_no`,`del_status`),
  CONSTRAINT `tbl_sales_chk_1` CHECK (json_valid(`zatca_response`))
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_sales: ~2 rows (approximately)
INSERT INTO `tbl_sales` (`id`, `customer_id`, `sale_no`, `total_items`, `sub_total`, `paid_amount`, `due_amount`, `disc`, `disc_actual`, `vat`, `total_payable`, `payment_method_id`, `close_time`, `table_id`, `total_item_discount_amount`, `sub_total_with_discount`, `sub_total_discount_amount`, `total_discount_amount`, `charge_type`, `delivery_charge`, `tips_amount`, `tips_amount_actual_charge`, `delivery_charge_actual_charge`, `sub_total_discount_value`, `sub_total_discount_type`, `sale_date`, `date_time`, `order_time`, `cooking_start_time`, `cooking_done_time`, `modified`, `user_id`, `waiter_id`, `outlet_id`, `company_id`, `order_status`, `order_type`, `del_status`, `zatca_value`, `counter_id`, `given_amount`, `change_amount`, `sale_vat_objects`, `future_sale_status`, `random_code`, `is_kitchen_bell`, `is_self_order`, `self_order_ran_code`, `self_order_status`, `del_address`, `delivery_partner_id`, `rounding_amount_hidden`, `status`, `previous_due_tmp`, `used_loyalty_point`, `split_sale_id`, `orders_table_text`, `refund_date_time`, `refund_payment_id`, `total_refund`, `refund_content`, `token_number`, `self_order_content`, `paid_date_time`, `is_invoice`, `zatca_status`, `zatca_response`) VALUES
	(1, '1', 'hJD260620-001', 1, 15000, 19350, 0, NULL, NULL, 4350, 19350, 1, '00:00:00', NULL, 0, 15000, 0, 0, 'service', '', '', 0, 0, '', 'percentage', '2026-06-20', '2026-06-20 14:56:58', '14:56:58', NULL, NULL, 'No', 1, 3, 1, 1, 3, 1, 'Live', 'AQ5ITkggUmVzdGF1cmFudAIIMzIxMzI1ODcDEzIwMjYtMDYtMjBUMTQ6NTY6MjIECDE5MzUwLjAwBQc0MzUwLjAw', 1, 20000, 650, '[{"tax_field_id":"1","tax_field_type":"CGST","tax_field_amount":"1350.00"},{"tax_field_id":"1","tax_field_type":"SGST","tax_field_amount":"1350.00"},{"tax_field_id":"1","tax_field_type":"IGST","tax_field_amount":"900.00"},{"tax_field_id":"1","tax_field_type":"VAT","tax_field_amount":"750.00"}]', 1, '1MUML9CLgBfBdOz', 1, 0, NULL, 'Pending', NULL, 0, NULL, 'Pending', 0, NULL, NULL, '', NULL, 0, NULL, NULL, '', '{"sale_no":"hJD260620-001","is_merge":"","is_online_order":"","edit_sale_id":"0","waiter_app_status":"No","hidden_given_amount":"20000.00","hidden_change_amount":"650.00","counter_id":"1","counter_name":"Kasir","random_code":"1MUML9CLgBfBdOz","token_number":"","customer_id":"1","customer_address":"","customer_gst_number":"","status":"Pending","user_name":"HNH POS","user_id":"1","zatca_invoice_value":"AQ5ITkggUmVzdGF1cmFudAIIMzIxMzI1ODcDEzIwMjYtMDYtMjBUMTQ6NTY6MjIECDE5MzUwLjAwBQc0MzUwLjAw","customer_name":"Walk-in Customer ","delivery_partner_id":"","self_order_table_id":"0","self_order_table_person":"undefined","rounding_amount_hidden":"0.00","previous_due_tmp":"0","waiter_id":"3","waiter_name":"Arya","open_invoice_date_hidden":"2026-06-20","total_items_in_cart":"1","total_items_in_cart_qty":"1","sub_total":"15000.00","sale_date":"2026-06-20","date_time":"2026-06-20 14:56:58","order_time":"14:56:58","charge_type":"service","total_vat":"4350.00","total_payable":"19350.00","total_item_discount_amount":"0.00","sub_total_with_discount":"15000.00","sub_total_discount_amount":"0.00","total_discount_amount":"0.00","delivery_charge":"","tips_amount":"","delivery_charge_actual_charge":"","tips_amount_actual_charge":"0.00","sub_total_discount_value":"","sub_total_discount_type":"percentage","order_type":"1","order_status":3,"sale_vat_objects":[{"tax_field_id":"1","tax_field_type":"CGST","tax_field_amount":"1350.00"},{"tax_field_id":"1","tax_field_type":"SGST","tax_field_amount":"1350.00"},{"tax_field_id":"1","tax_field_type":"IGST","tax_field_amount":"900.00"},{"tax_field_id":"1","tax_field_type":"VAT","tax_field_amount":"750.00"}],"orders_table":[{"table_id":"","persons":"undefined"}],"table_id":"","orders_table_text":"","items":[{"food_menu_id":"1","is_print":"1","is_kot_print":"1","menu_name":"NASI GORENG","kitchen_id":"","kitchen_name":"","is_free":"0","rounding_amount_hidden":"0","item_vat":[{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"CGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"SGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"IGST","tax_field_percentage":"6","item_vat_amount_for_unit_item":"900.00","item_vat_amount_for_all_quantity":"900.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"VAT","tax_field_percentage":"5","item_vat_amount_for_unit_item":"750.00","item_vat_amount_for_all_quantity":"750.00"}],"menu_discount_value":"","discount_type":"fixed","menu_price_without_discount":"15000.00","menu_unit_price":"15000.00","qty":"1","tmp_qty":"undefined","p_qty":"undefined","item_previous_id":"","item_cooking_done_time":"","item_cooking_start_time":"","item_cooking_status":"","item_type":"","menu_price_with_discount":"15000.00","item_discount_amount":"0.00","modifiers_id":"","modifiers_name":"","modifiers_price":"","modifier_vat":"","item_note":"","discount_reason":"","menu_combo_items":""}],"payment_method_type":"1","paid_amount":"19350.00","due_amount":"0.00","is_multi_currency":"","multi_currency":"","multi_currency_rate":"0","multi_currency_amount":"","payment_object":"\\"[{\\\\\\"payment_id\\\\\\":\\\\\\"1\\\\\\",\\\\\\"payment_name\\\\\\":\\\\\\"Cash\\\\\\",\\\\\\"usage_point\\\\\\":\\\\\\"19350\\\\\\",\\\\\\"amount\\\\\\":\\\\\\"19350.00\\\\\\"}]\\"","paid_date_time":"2026-06-20 14:57:54","send_sms_status":"","send_email_status":"","send_whatsapp_status":""}', '2026-06-20 14:57:55', 1, NULL, NULL),
	(2, '1', 'hYF260623-001', 1, 15000, 16866, 0, NULL, NULL, 750, 16866, 1, '00:00:00', NULL, 0, 15000, 0, 0, 'service', '6%', '', 0, 900, '', 'percentage', '2026-06-23', '2026-06-23 06:16:17', '06:16:17', NULL, NULL, 'No', 1, 3, 1, 1, 3, 1, 'Live', 'AQ5ITkggUmVzdGF1cmFudAIIMzIxMzI1ODcDEzIwMjYtMDYtMjNUMDY6MTY6MTEECDE2ODY2LjAwBQY5NjYuMDA=', 1, 16866, 0, '[{"tax_field_id":"1","tax_field_type":"VAT","tax_field_amount":"750.00"}]', 1, 'VScSzGWpu3le4eN', 1, 0, NULL, 'Pending', NULL, 0, NULL, 'Pending', 0, NULL, NULL, '', NULL, 0, NULL, NULL, '', '{"sale_no":"hYF260623-001","is_merge":"","is_online_order":"","edit_sale_id":"0","waiter_app_status":"No","hidden_given_amount":"16866.00","hidden_change_amount":"0.00","counter_id":"1","counter_name":"Kasir","random_code":"VScSzGWpu3le4eN","token_number":"","customer_id":"1","customer_address":"","customer_gst_number":"","status":"Pending","user_name":"HNH POS","user_id":"1","zatca_invoice_value":"AQ5ITkggUmVzdGF1cmFudAIIMzIxMzI1ODcDEzIwMjYtMDYtMjNUMDY6MTY6MTEECDE2ODY2LjAwBQY5NjYuMDA=","customer_name":"Walk-in Customer ","delivery_partner_id":"","self_order_table_id":"0","self_order_table_person":"undefined","rounding_amount_hidden":"0.00","previous_due_tmp":"0","waiter_id":"3","waiter_name":"Arya","open_invoice_date_hidden":"2026-06-23","total_items_in_cart":"1","total_items_in_cart_qty":"1","sub_total":"15000.00","sale_date":"2026-06-23","date_time":"2026-06-23 06:16:17","order_time":"06:16:17","charge_type":"service","total_vat":"966.00","total_payable":"16866.00","total_item_discount_amount":"0.00","sub_total_with_discount":"15000.00","sub_total_discount_amount":"0.00","total_discount_amount":"0.00","delivery_charge":"6%","tips_amount":"","delivery_charge_actual_charge":"900.00","tips_amount_actual_charge":"0.00","sub_total_discount_value":"","sub_total_discount_type":"percentage","order_type":"1","order_status":3,"sale_vat_objects":[{"tax_field_id":"1","tax_field_type":"VAT","tax_field_amount":"750.00"}],"orders_table":[{"table_id":"","persons":"undefined"}],"table_id":"","orders_table_text":"","items":[{"food_menu_id":"1","is_print":"1","is_kot_print":"1","menu_name":"NASI GORENG","kitchen_id":"2","kitchen_name":"KITCHEN","is_free":"0","rounding_amount_hidden":"0","item_vat":[{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"CGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"SGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"IGST","tax_field_percentage":"6","item_vat_amount_for_unit_item":"900.00","item_vat_amount_for_all_quantity":"900.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"VAT","tax_field_percentage":"5","item_vat_amount_for_unit_item":"750.00","item_vat_amount_for_all_quantity":"750.00"}],"menu_discount_value":"","discount_type":"fixed","menu_price_without_discount":"15000.00","menu_unit_price":"15000.00","qty":"1","tmp_qty":"undefined","p_qty":"undefined","item_previous_id":"","item_cooking_done_time":"","item_cooking_start_time":"","item_cooking_status":"","item_type":"","menu_price_with_discount":"15000.00","item_discount_amount":"0.00","modifiers_id":"","modifiers_name":"","modifiers_price":"","modifier_vat":"","item_note":"","discount_reason":"","menu_combo_items":""}],"payment_method_type":"1","paid_amount":"16866.00","due_amount":"0.00","is_multi_currency":"","multi_currency":"","multi_currency_rate":"","multi_currency_amount":"","payment_object":"\\"[{\\\\\\"payment_id\\\\\\":\\\\\\"1\\\\\\",\\\\\\"payment_name\\\\\\":\\\\\\"Cash\\\\\\",\\\\\\"usage_point\\\\\\":\\\\\\"16866\\\\\\",\\\\\\"amount\\\\\\":\\\\\\"16866.00\\\\\\"}]\\"","paid_date_time":"2026-06-23 06:18:11","send_sms_status":"","send_email_status":"","send_whatsapp_status":""}', '2026-06-23 06:18:11', 1, NULL, NULL);

-- Dumping structure for table database.tbl_sales_details
CREATE TABLE IF NOT EXISTS `tbl_sales_details` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `food_menu_id` int DEFAULT NULL,
  `menu_name` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qty` int DEFAULT NULL,
  `tmp_qty` int DEFAULT NULL,
  `menu_price_without_discount` float NOT NULL,
  `menu_price_with_discount` float NOT NULL,
  `menu_unit_price` float NOT NULL,
  `menu_vat_percentage` float NOT NULL,
  `menu_taxes` text COLLATE utf8mb4_unicode_ci,
  `menu_discount_value` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `menu_note` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `menu_combo_items` text COLLATE utf8mb4_unicode_ci,
  `discount_amount` double DEFAULT NULL,
  `item_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cooking_status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cooking_start_time` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `cooking_done_time` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `previous_id` bigint NOT NULL,
  `loyalty_point_earn` float DEFAULT '0',
  `sales_id` int DEFAULT NULL,
  `order_status` tinyint(1) NOT NULL COMMENT '1=new order,2=invoiced order, 3=closed order',
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `is_free_item` int NOT NULL DEFAULT '0',
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `discount_reason` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_sales_details: ~2 rows (approximately)
INSERT INTO `tbl_sales_details` (`id`, `food_menu_id`, `menu_name`, `qty`, `tmp_qty`, `menu_price_without_discount`, `menu_price_with_discount`, `menu_unit_price`, `menu_vat_percentage`, `menu_taxes`, `menu_discount_value`, `discount_type`, `menu_note`, `menu_combo_items`, `discount_amount`, `item_type`, `cooking_status`, `cooking_start_time`, `cooking_done_time`, `previous_id`, `loyalty_point_earn`, `sales_id`, `order_status`, `user_id`, `outlet_id`, `is_free_item`, `del_status`, `discount_reason`) VALUES
	(1, 1, ' NASI GORENG', 1, 1, 15000, 15000, 15000, 0, '[{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"CGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"SGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"IGST","tax_field_percentage":"6","item_vat_amount_for_unit_item":"900.00","item_vat_amount_for_all_quantity":"900.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"VAT","tax_field_percentage":"5","item_vat_amount_for_unit_item":"750.00","item_vat_amount_for_all_quantity":"750.00"}]', '', 'fixed', '', '', 0, 'Kitchen Item', NULL, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 1, 0, 1, 0, 1, 1, 0, 'Live', ''),
	(2, 1, ' NASI GORENG', 1, 1, 15000, 15000, 15000, 0, '[{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"CGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"SGST","tax_field_percentage":"9","item_vat_amount_for_unit_item":"1350.00","item_vat_amount_for_all_quantity":"1350.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"IGST","tax_field_percentage":"6","item_vat_amount_for_unit_item":"900.00","item_vat_amount_for_all_quantity":"900.00"},{"tax_field_id":"1","tax_field_company_id":"1","tax_field_name":"VAT","tax_field_percentage":"5","item_vat_amount_for_unit_item":"750.00","item_vat_amount_for_all_quantity":"750.00"}]', '', 'fixed', '', '', 0, 'Kitchen Item', NULL, '0000-00-00 00:00:00', '0000-00-00 00:00:00', 2, 0, 2, 0, 1, 1, 0, 'Live', '');

-- Dumping structure for table database.tbl_sales_details_modifiers
CREATE TABLE IF NOT EXISTS `tbl_sales_details_modifiers` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `modifier_id` int NOT NULL,
  `modifier_price` float NOT NULL,
  `food_menu_id` int NOT NULL,
  `sales_id` int NOT NULL,
  `order_status` tinyint(1) NOT NULL COMMENT '1=new order,2=invoiced order, 3=closed order',
  `sales_details_id` int NOT NULL,
  `menu_vat_percentage` float DEFAULT NULL,
  `menu_taxes` text COLLATE utf8mb4_unicode_ci,
  `user_id` int NOT NULL,
  `outlet_id` int NOT NULL,
  `customer_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_id_details_id` (`sales_id`,`sales_details_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_sales_details_modifiers: ~0 rows (approximately)

-- Dumping structure for table database.tbl_sale_consumptions
CREATE TABLE IF NOT EXISTS `tbl_sale_consumptions` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `sale_id` int DEFAULT NULL,
  `order_status` tinyint(1) NOT NULL COMMENT '1=new order,2=invoiced order, 3=closed order',
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_sale_consumptions: ~2 rows (approximately)
INSERT INTO `tbl_sale_consumptions` (`id`, `sale_id`, `order_status`, `user_id`, `outlet_id`, `del_status`) VALUES
	(1, 1, 0, 1, 1, 'Live'),
	(2, 2, 0, 1, 1, 'Live');

-- Dumping structure for table database.tbl_sale_consumptions_of_menus
CREATE TABLE IF NOT EXISTS `tbl_sale_consumptions_of_menus` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `ingredient_id` int DEFAULT NULL,
  `consumption` float DEFAULT NULL,
  `sale_consumption_id` int DEFAULT NULL,
  `sales_id` int NOT NULL,
  `order_status` tinyint(1) NOT NULL COMMENT '1=new order,2=invoiced order, 3=closed order',
  `food_menu_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `cost` float DEFAULT NULL,
  `status` int NOT NULL DEFAULT '1',
  `production_id` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_sale_consumptions_of_menus: ~0 rows (approximately)

-- Dumping structure for table database.tbl_sale_consumptions_of_modifiers_of_menus
CREATE TABLE IF NOT EXISTS `tbl_sale_consumptions_of_modifiers_of_menus` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `ingredient_id` int DEFAULT NULL,
  `consumption` float DEFAULT NULL,
  `sale_consumption_id` int DEFAULT NULL,
  `sales_id` int NOT NULL,
  `order_status` tinyint(1) NOT NULL COMMENT '1=new order,2=invoiced order, 3=closed order',
  `food_menu_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `cost` float DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_sale_consumptions_of_modifiers_of_menus: ~0 rows (approximately)

-- Dumping structure for table database.tbl_sale_payments
CREATE TABLE IF NOT EXISTS `tbl_sale_payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `payment_id` int DEFAULT NULL,
  `currency_type` int DEFAULT NULL,
  `loyalty_rate` float DEFAULT NULL,
  `multi_currency` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `multi_currency_rate` float DEFAULT NULL,
  `amount` float DEFAULT NULL,
  `usage_point` float DEFAULT NULL,
  `sale_id` int DEFAULT NULL,
  `date_time` timestamp NULL DEFAULT NULL,
  `del_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  `counter_id` int NOT NULL DEFAULT '0',
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `payment_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_sale_payments: ~2 rows (approximately)
INSERT INTO `tbl_sale_payments` (`id`, `payment_id`, `currency_type`, `loyalty_rate`, `multi_currency`, `multi_currency_rate`, `amount`, `usage_point`, `sale_id`, `date_time`, `del_status`, `counter_id`, `user_id`, `outlet_id`, `payment_name`) VALUES
	(1, 1, NULL, NULL, NULL, NULL, 19350, NULL, 1, '2026-06-20 14:56:58', 'Live', 1, 1, 1, 'Cash'),
	(2, 1, NULL, NULL, NULL, NULL, 16866, NULL, 2, '2026-06-23 06:16:17', 'Live', 1, 1, 1, 'Cash');

-- Dumping structure for table database.tbl_sessions
CREATE TABLE IF NOT EXISTS `tbl_sessions` (
  `id` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `timestamp` int unsigned NOT NULL DEFAULT '0',
  `data` blob NOT NULL,
  KEY `ci_sessions_timestamp` (`timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_sessions: ~65 rows (approximately)
INSERT INTO `tbl_sessions` (`id`, `ip_address`, `timestamp`, `data`) VALUES
	('deace6ac5b4c7858f2e282db1b5611ec01aef63b', '::1', 1785333351, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333333335313b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a32343b),
	('8bd95cb45882ecff34ef919bbfc925c6a8d5a8c6', '::1', 1785333728, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333333732383b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a32343b),
	('e558ff36781481b8632b8111847b84077d7ff8f9', '::1', 1785333580, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333333538303b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b),
	('3eebfd2ea7637fd91e85f3cdbeea7247488ff6e8', '127.0.0.1', 1785333580, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333333538303b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b),
	('38b75663ca3b8283e76f580dead5627c906c67e4', '::1', 1785334032, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333343033323b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a32343b),
	('f2274c579679afc81e54501024bdd006fe407fc9', '::1', 1785333948, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333333934383b),
	('e72543a8e0c44e5f387d6fff332025f7b768f806', '::1', 1785333998, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333333939383b),
	('be38ac37987dca225fd1c1655bb625785d71fcd5', '::1', 1785334007, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333343030373b),
	('606b36d7e36a18105849c22cbed68c9e8af54f64', '::1', 1785334685, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333343638353b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a32343b657863657074696f6e7c733a34323a22496e666f726d6174696f6e20686173206265656e2075706461746564207375636365737366756c6c7921223b),
	('04e34fbf1ee79c7ce668b3d00c0ace659fdfcf50', '::1', 1785334164, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333343136343b),
	('ec08379574eca2772920a93736c1161496274d81', '::1', 1785334173, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333343137333b),
	('58b8df2a2b8fc9dba7ec9abea048e4ff9dc385c1', '::1', 1785334180, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333343138303b),
	('a5c5d4e869d2a92d7e699ddc6b43b25bd86d0fe3', '::1', 1785334214, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333343231343b),
	('0a14cdf06b265b044fa04a2c7a1b7ead122c1195', '::1', 1785334217, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333343231373b),
	('4b3a895d2fe9075c1e8a4fe6d02bacd493df89dc', '::1', 1785334226, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333343232363b),
	('6844dc19a3ed0ee499cac4cdd7cb18b59e0a94cb', '::1', 1785334372, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333343337313b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a32343b),
	('28999a6d7b53e7841a2d8ae93af6f06eed011585', '::1', 1785334426, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333343432363b),
	('65d85b0a838bfacde414e2c27a9006de1d782db1', '::1', 1785334438, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333343433383b),
	('f60df0024884d0e6801ef88cd1b3aab7c9591528', '::1', 1785334446, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333343434363b),
	('d82d6c877fd17ff5327944b1e373e4e50b725257', '::1', 1785334458, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333343435383b),
	('2671cc9f8a4326f1495cd23528c7de5c6cf28d5a', '::1', 1785335596, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333353539363b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a31343b),
	('e1ad2d6557cc75da865aff7beffe98da9898b546', '::1', 1785335255, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333353235353b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a32343b657863657074696f6e7c733a34323a22496e666f726d6174696f6e20686173206265656e2075706461746564207375636365737366756c6c7921223b),
	('4b28648e3abcc5c32bcde018b5a4255853f03d65', '::1', 1785335360, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333353336303b),
	('5e2859dc55101f33c4d66e173632b089b6d30fd1', '::1', 1785335368, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333353336383b),
	('95144403a33453b404b16564e584151408ecaaa1', '::1', 1785335375, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333353337353b),
	('82927ba5e4f53a18b55765d3624edec886b58d3c', '::1', 1785336310, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333363330393b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a31343b),
	('6a457a2d8d069236a929f5a56f0aedc9028f50a4', '::1', 1785335936, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333353933363b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a31343b),
	('46440b47e8e9fcd96bb1e6da229c3e3bdee43a44', '::1', 1785336738, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333363733383b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a31343b),
	('010a548526be88646cd2579896a3f6016f156fc5', '::1', 1785337075, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333373037353b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a31343b),
	('3cd3318222cbfe4ad7ce8cfe044476f3e63097ba', '::1', 1785337393, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333373339333b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a31343b),
	('4f9cae87a86c3f8079b4a4e65ea891136c8f7096', '::1', 1785337115, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333373131353b),
	('bce32a79ea8fb51e1a03088fd8114e69dcc2cbdd', '::1', 1785337133, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333373133333b),
	('09e0ccfb123439b2d83bfa5deca6c2df883a95c4', '::1', 1785337138, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333373133383b),
	('3d7a2efb444d8fc61436b1e1c7cdeba0765d1711', '::1', 1785337150, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333373135303b),
	('582503c4f113e34d27432810138dd8fcf67e6866', '127.0.0.1', 1785337226, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333373232353b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b),
	('1d1d74d52796f0f706a2d8b3c0150c579c33bdb9', '::1', 1785337865, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333373836353b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a31343b),
	('5b451fd56572029a6d30b054546ab9b222839d14', '::1', 1785337393, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333373339333b),
	('35d263e2320e67a4b7473edf067f62a182aa58cb', '::1', 1785337399, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333373339393b),
	('313284b5d38ff1737b72d3d7dc837b9b9012a20b', '::1', 1785337409, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333373430393b),
	('90da6f10e77b5d1555fde15b64d07ca383a8471c', '::1', 1785338198, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383139383b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a31343b),
	('f1ba34fafa50cfa868fc2a4849b8462ca23104dc', '::1', 1785338507, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383530373b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a31343b),
	('665ab2199a66c284d98c5ac145f706f33e7c27e5', '::1', 1785339012, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333393031323b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a31343b),
	('159779a69b6ea9496f9b2d0104a2645e6681ce8f', '::1', 1785338568, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383536383b),
	('2c9abc1a0db2b2b61dfd693f9f17413097399539', '::1', 1785338579, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383537393b),
	('97bd7094bcec42b11015ae38207235f1b95e356e', '::1', 1785338584, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383538343b),
	('573e83dcffe4564fb1080f0ea5831c9dafbef8d5', '::1', 1785338588, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383538383b),
	('a5ab0763c07177ece2248036aa8b941c0d91c786', '::1', 1785338600, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383630303b),
	('e06f153d7baf7be2fd3f7a30b2f1a94d08e2b9e0', '::1', 1785338611, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383631313b),
	('0a90e63e9980b6f92a653c523cb5509bd480994a', '::1', 1785338647, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383634373b),
	('3bc4c05bc8271a98343fd6c63060a55e0561eb42', '::1', 1785338652, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383635323b),
	('7abdbcf03f154c12a8f3a046a720c7dee61a9aad', '::1', 1785338664, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383636343b),
	('54edcf47ba809ffe31ab3a13d734cbb07309a8be', '::1', 1785338700, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383730303b),
	('55bc70d482c325f2ddab2d72bef89a48cf394454', '::1', 1785338705, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383730353b),
	('cb5f69781bb9c42208775c642ea9a2ddda57d0a8', '::1', 1785338709, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383730393b),
	('162b97b0014e7592be8378eaaef18d0207f036a8', '::1', 1785338713, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383731333b),
	('058bac4fcea78c6c049383d493bd3607bdf2088c', '::1', 1785338717, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383731373b),
	('7c596c4e76a91fee159dcc6ea72be4084966fceb', '::1', 1785338731, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383733313b),
	('be0f08e3d612977257421306a8a51a29169a0fb6', '::1', 1785338744, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333383734343b),
	('9d940643a16831b1e0b889f01d3cc02a7cad9096', '::1', 1785340373, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353334303337323b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a31343b),
	('2f97f3da353a479dd6e091c0c2612d91eeb40f47', '::1', 1785339012, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353333393031323b),
	('9c43876ed07bd46548ce91c99ea15de84231981f', '::1', 1785340536, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353334303337323b73797374656d5f76657273696f6e5f6e756d6265727c733a333a22372e38223b776c627c693a313b6f6e6c696e655f73656c65637465645f6f75746c65745f757064617465647c733a313a2231223b66756e6374696f6e5f6163636573737c613a3334343a7b693a303b733a383a22766965772d333730223b693a313b733a323a222d30223b693a323b733a33333a22616c6c5f73657474696e675f7265736572766174696f6e5f6f726465722d333638223b693a333b733a323a222d30223b693a343b733a32383a22616c6c5f73657474696e675f6f6e6c696e655f6f726465722d333636223b693a353b733a323a222d30223b693a363b733a32353a22616c6c5f73657474696e675f73656c5f6f726465722d333634223b693a373b733a323a222d30223b693a383b733a383a22766965772d333632223b693a393b733a323a222d30223b693a31303b733a31353a22616c6c5f73657474696e672d333538223b693a31313b733a323a222d30223b693a31323b733a31303a2264656c6574652d333533223b693a31333b733a383a22766965772d333533223b693a31343b733a31303a227570646174652d333533223b693a31353b733a373a226164642d333533223b693a31363b733a323a222d30223b693a31373b733a393a22706f735f32352d3733223b693a31383b733a393a2272657365742d333530223b693a31393b733a323a222d30223b693a32303b733a383a22766965772d333436223b693a32313b733a323a222d30223b693a32323b733a31363a22766965775f64657461696c732d333430223b693a32333b733a31303a2264656c6574652d333430223b693a32343b733a383a22766965772d333430223b693a32353b733a31303a227570646174652d333430223b693a32363b733a373a226164642d333430223b693a32373b733a323a222d30223b693a32383b733a31373a22736f7274696e67466f72504f532d323239223b693a32393b733a383a22766965772d333337223b693a33303b733a323a222d30223b693a33313b733a383a22766965772d333332223b693a33323b733a323a222d30223b693a33333b733a31303a227570646174652d333330223b693a33343b733a323a222d30223b693a33353b733a31303a2264656c6574652d333235223b693a33363b733a383a22766965772d333235223b693a33373b733a31303a227570646174652d333235223b693a33383b733a373a226164642d333235223b693a33393b733a323a222d30223b693a34303b733a383a22766965772d333231223b693a34313b733a323a222d30223b693a34323b733a31343a22646561637469766174652d333136223b693a34333b733a31323a2261637469766174652d333136223b693a34343b733a31303a2264656c6574652d333136223b693a34353b733a383a22766965772d333136223b693a34363b733a323a222d30223b693a34373b733a383a22766965772d333134223b693a34383b733a323a222d30223b693a34393b733a383a22766965772d333130223b693a35303b733a31333a22636865636b5f6f75742d333130223b693a35313b733a31323a22636865636b5f696e2d333130223b693a35323b733a323a222d30223b693a35333b733a31313a22736f7274696e672d323630223b693a35343b733a383a22766965772d333037223b693a35353b733a323a222d30223b693a35363b733a31393a2272657365744461696c7953616c65732d313233223b693a35373b733a32303a226578706f72744461696c7953616c65732d313233223b693a35383b733a32373a226368616e67655f64656c69766572795f616464726573732d313233223b693a35393b733a31303a227570646174652d333032223b693a36303b733a323a222d30223b693a36313b733a31303a227570646174652d333030223b693a36323b733a323a222d30223b693a36333b733a31303a227570646174652d323938223b693a36343b733a323a222d30223b693a36353b733a31343a22646561637469766174652d323931223b693a36363b733a31323a2261637469766174652d323931223b693a36373b733a31303a2264656c6574652d323931223b693a36383b733a383a22766965772d323931223b693a36393b733a31303a227570646174652d323931223b693a37303b733a373a226164642d323931223b693a37313b733a323a222d30223b693a37323b733a383a22636f70792d323835223b693a37333b733a31303a2264656c6574652d323835223b693a37343b733a383a22766965772d323835223b693a37353b733a31303a227570646174652d323835223b693a37363b733a373a226164642d323835223b693a37373b733a323a222d30223b693a37383b733a31303a2264656c6574652d323830223b693a37393b733a383a22766965772d323830223b693a38303b733a31303a227570646174652d323830223b693a38313b733a373a226164642d323830223b693a38323b733a323a222d30223b693a38333b733a31303a2264656c6574652d323735223b693a38343b733a383a22766965772d323735223b693a38353b733a31303a227570646174652d323735223b693a38363b733a373a226164642d323735223b693a38373b733a323a222d30223b693a38383b733a31303a2264656c6574652d323730223b693a38393b733a383a22766965772d323730223b693a39303b733a31303a227570646174652d323730223b693a39313b733a373a226164642d323730223b693a39323b733a323a222d30223b693a39333b733a31303a2264656c6574652d323635223b693a39343b733a383a22766965772d323635223b693a39353b733a31303a227570646174652d323635223b693a39363b733a373a226164642d323635223b693a39373b733a323a222d30223b693a39383b733a31303a2264656c6574652d323630223b693a39393b733a383a22766965772d323630223b693a3130303b733a31303a227570646174652d323630223b693a3130313b733a373a226164642d323630223b693a3130323b733a323a222d30223b693a3130333b733a31303a2264656c6574652d323535223b693a3130343b733a383a22766965772d323535223b693a3130353b733a31303a227570646174652d323535223b693a3130363b733a373a226164642d323535223b693a3130373b733a323a222d30223b693a3130383b733a31393a2275706c6f61645f637573746f6d65722d323439223b693a3130393b733a31303a2264656c6574652d323439223b693a3131303b733a383a22766965772d323439223b693a3131313b733a31303a227570646174652d323439223b693a3131323b733a373a226164642d323439223b693a3131333b733a323a222d30223b693a3131343b733a31303a2264656c6574652d323434223b693a3131353b733a383a22766965772d323434223b693a3131363b733a31303a227570646174652d323434223b693a3131373b733a373a226164642d323434223b693a3131383b733a323a222d30223b693a3131393b733a31363a226974656d5f626172636f64652d323334223b693a3132303b733a33323a2275706c6f61645f666f6f645f6d656e755f696e6772656469656e74732d323334223b693a3132313b733a32303a2275706c6f61645f666f6f645f6d656e752d323334223b693a3132323b733a31393a2261737369676e5f6d6f6469666965722d323334223b693a3132333b733a31363a22766965775f64657461696c732d323334223b693a3132343b733a31303a2264656c6574652d323334223b693a3132353b733a383a22766965772d323334223b693a3132363b733a31303a227570646174652d323334223b693a3132373b733a373a226164642d323334223b693a3132383b733a323a222d30223b693a3132393b733a31303a2264656c6574652d323239223b693a3133303b733a383a22766965772d323239223b693a3133313b733a31303a227570646174652d323239223b693a3133323b733a373a226164642d323239223b693a3133333b733a323a222d30223b693a3133343b733a31363a22766965775f64657461696c732d323233223b693a3133353b733a31303a2264656c6574652d323233223b693a3133363b733a383a22766965772d323233223b693a3133373b733a31303a227570646174652d323233223b693a3133383b733a373a226164642d323233223b693a3133393b733a323a222d30223b693a3134303b733a32313a2275706c6f61645f696e6772656469656e742d323137223b693a3134313b733a31303a2264656c6574652d323137223b693a3134323b733a383a22766965772d323137223b693a3134333b733a31303a227570646174652d323137223b693a3134343b733a373a226164642d323137223b693a3134353b733a323a222d30223b693a3134363b733a31303a2264656c6574652d323132223b693a3134373b733a383a22766965772d323132223b693a3134383b733a31303a227570646174652d323132223b693a3134393b733a373a226164642d323132223b693a3135303b733a323a222d30223b693a3135313b733a31303a2264656c6574652d323037223b693a3135323b733a383a22766965772d323037223b693a3135333b733a31303a227570646174652d323037223b693a3135343b733a373a226164642d323037223b693a3135353b733a323a222d30223b693a3135363b733a383a22766965772d323035223b693a3135373b733a323a222d30223b693a3135383b733a383a22766965772d323033223b693a3135393b733a323a222d30223b693a3136303b733a383a22766965772d323031223b693a3136313b733a323a222d30223b693a3136323b733a383a22766965772d313939223b693a3136333b733a323a222d30223b693a3136343b733a383a22766965772d313937223b693a3136353b733a323a222d30223b693a3136363b733a383a22766965772d313935223b693a3136373b733a323a222d30223b693a3136383b733a383a22766965772d313933223b693a3136393b733a323a222d30223b693a3137303b733a383a22766965772d313931223b693a3137313b733a323a222d30223b693a3137323b733a383a22766965772d313839223b693a3137333b733a323a222d30223b693a3137343b733a383a22766965772d313837223b693a3137353b733a323a222d30223b693a3137363b733a383a22766965772d313835223b693a3137373b733a323a222d30223b693a3137383b733a383a22766965772d313833223b693a3137393b733a323a222d30223b693a3138303b733a383a22766965772d313831223b693a3138313b733a323a222d30223b693a3138323b733a383a22766965772d313739223b693a3138333b733a323a222d30223b693a3138343b733a383a22766965772d313735223b693a3138353b733a323a222d30223b693a3138363b733a383a22766965772d313733223b693a3138373b733a323a222d30223b693a3138383b733a383a22766965772d313731223b693a3138393b733a323a222d30223b693a3139303b733a383a22766965772d313639223b693a3139313b733a323a222d30223b693a3139323b733a383a22766965772d313637223b693a3139333b733a323a222d30223b693a3139343b733a383a22766965772d313635223b693a3139353b733a323a222d30223b693a3139363b733a383a22766965772d313633223b693a3139373b733a323a222d30223b693a3139383b733a383a22766965772d313631223b693a3139393b733a323a222d30223b693a3230303b733a383a22766965772d313539223b693a3230313b733a323a222d30223b693a3230323b733a31303a2264656c6574652d313535223b693a3230333b733a383a22766965772d313535223b693a3230343b733a373a226164642d313535223b693a3230353b733a323a222d30223b693a3230363b733a31303a2264656c6574652d313531223b693a3230373b733a383a22766965772d313531223b693a3230383b733a373a226164642d313531223b693a3230393b733a323a222d30223b693a3231303b733a31303a2264656c6574652d313437223b693a3231313b733a383a22766965772d313437223b693a3231323b733a373a226164642d313437223b693a3231333b733a323a222d30223b693a3231343b733a31303a2264656c6574652d313432223b693a3231353b733a383a22766965772d313432223b693a3231363b733a31303a227570646174652d313432223b693a3231373b733a373a226164642d313432223b693a3231383b733a323a222d30223b693a3231393b733a31363a22766965775f64657461696c732d313337223b693a3232303b733a31303a2264656c6574652d313337223b693a3232313b733a383a22766965772d313337223b693a3232323b733a373a226164642d313337223b693a3232333b733a323a222d30223b693a3232343b733a31363a22766965775f64657461696c732d313331223b693a3232353b733a31303a2264656c6574652d313331223b693a3232363b733a383a22766965772d313331223b693a3232373b733a31303a227570646174652d313331223b693a3232383b733a373a226164642d313331223b693a3232393b733a323a222d30223b693a3233303b733a383a22766965772d313239223b693a3233313b733a323a222d30223b693a3233323b733a31303a2264656c6574652d313233223b693a3233333b733a31363a22766965775f696e766f6963652d313233223b693a3233343b733a31303a22726566756e642d313233223b693a3233353b733a383a22766965772d313233223b693a3233363b733a323a222d30223b693a3233373b733a31303a2264656c6574652d313138223b693a3233383b733a383a22766965772d313138223b693a3233393b733a31303a227570646174652d313138223b693a3234303b733a373a226164642d313138223b693a3234313b733a323a222d30223b693a3234323b733a31363a22766965775f64657461696c732d313132223b693a3234333b733a31303a2264656c6574652d313132223b693a3234343b733a383a22766965772d313132223b693a3234353b733a31303a227570646174652d313132223b693a3234363b733a373a226164642d313132223b693a3234373b733a323a222d30223b693a3234383b733a31363a22766965775f64657461696c732d313036223b693a3234393b733a31303a2264656c6574652d313036223b693a3235303b733a383a22766965772d313036223b693a3235313b733a31303a227570646174652d313036223b693a3235323b733a373a226164642d313036223b693a3235333b733a323a222d30223b693a3235343b733a383a22766965772d313034223b693a3235353b733a323a222d30223b693a3235363b733a383a22656e7465722d3938223b693a3235373b733a393a2264656c6574652d3938223b693a3235383b733a373a22766965772d3938223b693a3235393b733a393a227570646174652d3938223b693a3236303b733a363a226164642d3938223b693a3236313b733a323a222d30223b693a3236323b733a393a22706f735f32332d3733223b693a3236333b733a393a22706f735f32322d3733223b693a3236343b733a393a22706f735f32312d3733223b693a3236353b733a393a22706f735f32302d3733223b693a3236363b733a393a22706f735f31392d3733223b693a3236373b733a393a22706f735f31382d3733223b693a3236383b733a393a22706f735f31372d3733223b693a3236393b733a393a22706f735f31362d3733223b693a3237303b733a393a22706f735f31352d3733223b693a3237313b733a393a22706f735f31342d3733223b693a3237323b733a393a22706f735f31332d3733223b693a3237333b733a393a22706f735f31322d3733223b693a3237343b733a393a22706f735f31312d3733223b693a3237353b733a393a22706f735f31302d3733223b693a3237363b733a383a22706f735f392d3733223b693a3237373b733a383a22706f735f382d3733223b693a3237383b733a383a22706f735f372d3733223b693a3237393b733a383a22706f735f362d3733223b693a3238303b733a383a22706f735f352d3733223b693a3238313b733a383a22706f735f342d3733223b693a3238323b733a383a22706f735f332d3733223b693a3238333b733a383a22706f735f322d3733223b693a3238343b733a383a22706f735f312d3733223b693a3238353b733a323a222d30223b693a3238363b733a383a22656e7465722d3637223b693a3238373b733a393a2264656c6574652d3637223b693a3238383b733a373a22766965772d3637223b693a3238393b733a393a227570646174652d3637223b693a3239303b733a363a226164642d3637223b693a3239313b733a323a222d30223b693a3239323b733a393a227570646174652d3634223b693a3239333b733a323a222d30223b693a3239343b733a31323a22756e696e7374616c6c2d3632223b693a3239353b733a323a222d30223b693a3239363b733a393a227570646174652d3630223b693a3239373b733a323a222d30223b693a3239383b733a393a2264656c6574652d3535223b693a3239393b733a373a22766965772d3535223b693a3330303b733a393a227570646174652d3535223b693a3330313b733a363a226164642d3535223b693a3330323b733a323a222d30223b693a3330333b733a31333a227570646174655f7461782d3532223b693a3330343b733a323a222d30223b693a3330353b733a393a227570646174652d3439223b693a3330363b733a323a222d30223b693a3330373b733a393a2264656c6574652d3335223b693a3330383b733a373a22766965772d3335223b693a3330393b733a393a227570646174652d3335223b693a3331303b733a363a226164642d3335223b693a3331313b733a323a222d30223b693a3331323b733a393a227570646174652d3331223b693a3331333b733a373a22766965772d3331223b693a3331343b733a323a222d30223b693a3331353b733a393a2264656c6574652d3236223b693a3331363b733a373a22766965772d3236223b693a3331373b733a393a227570646174652d3236223b693a3331383b733a363a226164642d3236223b693a3331393b733a323a222d30223b693a3332303b733a393a2264656c6574652d3232223b693a3332313b733a373a22766965772d3232223b693a3332323b733a363a226164642d3232223b693a3332333b733a323a222d30223b693a3332343b733a31373a22626c6f636b5f616c6c5f757365722d3135223b693a3332353b733a31353a2273686f775f6f75746c6574732d3135223b693a3332363b733a393a2264656c6574652d3135223b693a3332373b733a373a22766965772d3135223b693a3332383b733a393a227570646174652d3135223b693a3332393b733a363a226164642d3135223b693a3333303b733a323a222d30223b693a3333313b733a393a227570646174652d3132223b693a3333323b733a373a22766965772d3132223b693a3333333b733a323a222d30223b693a3333343b733a383a227570646174652d39223b693a3333353b733a363a22766965772d39223b693a3333363b733a323a222d30223b693a3333373b733a383a227570646174652d36223b693a3333383b733a323a222d30223b693a3333393b733a383a227570646174652d33223b693a3334303b733a363a22766965772d33223b693a3334313b733a323a222d30223b693a3334323b733a363a22766965772d31223b693a3334333b733a323a222d30223b7d757365725f69647c733a313a2231223b6c616e67756167657c733a373a22656e676c697368223b64657369676e6174696f6e7c733a31313a2253757065722041646d696e223b66756c6c5f6e616d657c733a363a22534545504f53223b73686f72745f6e616d657c733a323a224848223b70686f6e657c733a31333a222b363238373737373239393837223b656d61696c5f616464726573737c733a32313a2261646d696e40686e686c6f6d626f6b2e6d792e6964223b726f6c657c733a353a2241646d696e223b636f6d70616e795f69647c733a313a2231223b73657373696f6e5f6f75746c6574737c733a333a22322c35223b6163746976655f6d656e755f746d707c733a303a22223b63757272656e63797c733a323a225270223b7a6f6e655f6e616d657c733a31333a22417369612f4d616b6173736172223b646174655f666f726d61747c733a353a22642f6d2f59223b627573696e6573735f6e616d657c733a363a22534545504f53223b776562736974657c733a31353a22686e686c6f6d626f6b2e6d792e6964223b63757272656e63795f706f736974696f6e7c733a31333a224265666f726520416d6f756e74223b707265636973696f6e7c733a303a22223b64656661756c745f637573746f6d65727c733a313a2231223b6578706f72745f6461696c795f73616c657c733a363a22656e61626c65223b736572766963655f616d6f756e747c733a323a223625223b74616b655f617761795f736572766963655f6368617267657c733a333a22313025223b64656c69766572795f616d6f756e747c733a333a22313025223b7461785f747970657c733a313a2231223b646563696d616c735f736570617261746f727c733a303a22223b74686f7573616e64735f736570617261746f727c733a313a222c223b6f70656e5f636173685f6472617765725f7768656e5f7072696e74696e675f696e766f6963657c733a323a224e6f223b7768656e5f636c69636b696e675f6f6e5f6974656d5f696e5f706f737c733a313a2232223b69735f726f756e64696e675f656e61626c657c733a303a22223b617474656e64616e63655f747970657c733a313a2232223b64656661756c745f6f726465725f747970657c733a313a2231223b69735f6c6f79616c74795f656e61626c657c733a363a22656e61626c65223b7072655f6f725f706f73745f7061796d656e747c733a313a2231223b6d696e696d756d5f706f696e745f746f5f72656465656d7c733a323a223430223b6c6f79616c74795f726174657c733a353a223130303030223b73706c69745f62696c6c7c733a313a2231223b706c6163655f6f726465725f746f6f6c7469707c733a343a2273686f77223b666f6f645f6d656e755f746f6f6c7469707c733a343a2273686f77223b7461626c655f62675f636f6c6f727c733a31303a227461626c655f62675f31223b6b6f745f7072696e745f6f6e6c696e655f73656c665f6f726465727c733a313a2231223b64656661756c745f7061796d656e747c733a313a2231223b696e766f6963655f666f6f7465727c733a32363a225468616e6b20796f7520666f72207669736974696e6720757321223b696e766f6963655f6c6f676f7c733a33363a2266613163366333646164393036326338353531633936633236636565386531622e706e67223b6c616e67756167655f6d616e69666573746f7c733a393a22726576686762726576223b636f6c6c6563745f7461787c733a333a22596573223b7461785f7469746c657c733a31313a224c6f63616c205461786573223b7461785f726567697374726174696f6e5f6e6f7c733a383a223332313332353837223b7461785f69735f6773747c733a323a224e6f223b6170706c795f6f6e5f64656c69766572795f6368617267657c733a313a2232223b73746174655f636f64657c733a373a2230393331323332223b6c6f67696e5f747970657c733a313a2231223b736d735f73656e645f6175746f7c733a313a2231223b656d61696c5f73656e645f6175746f7c733a313a2231223b77686174736170705f73656e645f6175746f7c733a313a2231223b5f5f63695f766172737c613a333a7b733a31313a22657863657074696f6e5f32223b733a333a226f6c64223b733a393a22657863657074696f6e223b733a333a226f6c64223b733a31313a22657863657074696f6e5f33223b733a333a226f6c64223b7d6f75746c65745f69647c733a313a2231223b6f75746c65745f6e616d657c733a31343a22484e482052657374617572616e74223b616464726573737c733a3130303a224a6c2e20506172697769736174612042656e616e672053746f6b656c2c20447573756e205065646974692c2044657361205465726174616b2c204b65632e20426174756b6c69616e672055746172612c204b61622e204c6f6d626f6b2054656e6761682c223b656d61696c7c733a31393a22686e686c6f6d626f6b40676d61696c2e636f6d223b6f6e6c696e655f6f726465725f6d6f64756c657c733a313a2232223b64656661756c745f7761697465727c733a313a2230223b69735f636f6c6c617073657c733a323a224e6f223b69735f7761697465727c733a323a224e6f223b636f756e7465725f69647c733a313a2231223b636f756e7465725f6e616d657c733a353a224b61736972223b7072696e7465725f69647c733a313a2230223b62696c6c5f7072696e7465725f69647c733a313a2230223b6163746976655f6c6f67696e5f627574746f6e7c733a313a2232223b64656661756c745f6f726465725f747970655f64656c69766572795f707c733a303a22223b73686f775f6f726465725f66756c6c5f73686f72747c733a313a2231223b7a617463615f6f74707c733a303a22223b736974655f6e616d657c733a363a22534545504f53223b73797374656d5f6c6f676f7c733a33363a2238376137633238346465323937636338373831386465306639646433333865302e706e67223b66617669636f6e7c733a33363a2264613230656466613664336661646633316533626638383336393639396135312e706e67223b666f6f7465727c733a363a22534545504f53223b7468656d655f636f6c6f727c733a373a2223303135304237223b706f735f666f6e745f73697a657c693a31343b),
	('370b2f3202f9162485c220f3a5f9101f86fdeb97', '::1', 1785340505, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353334303530353b),
	('df83e6f41ac067e1594102db51e99561f1aae0fc', '::1', 1785340515, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353334303531353b),
	('be45cbdf08260c35d0e2767525a1f224584840a7', '::1', 1785340519, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353334303531393b),
	('e61276003bfc6ce2427290e3dbde10e2ae774c6c', '::1', 1785340535, _binary 0x5f5f63695f6c6173745f726567656e65726174657c693a313738353334303533353b);

-- Dumping structure for table database.tbl_settings
CREATE TABLE IF NOT EXISTS `tbl_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `site_name` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `system_logo` text COLLATE utf8mb4_unicode_ci,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_settings: ~1 rows (approximately)
INSERT INTO `tbl_settings` (`id`, `site_name`, `footer`, `system_logo`, `company_id`, `del_status`) VALUES
	(4, 'HNH Enterprise', 'HNH Enterprise', '93ddd1cfd25f29986c3815608532212f.png', 1, 'Live');

-- Dumping structure for table database.tbl_suppliers
CREATE TABLE IF NOT EXISTS `tbl_suppliers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_person` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `added_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_suppliers: ~0 rows (approximately)

-- Dumping structure for table database.tbl_supplier_payments
CREATE TABLE IF NOT EXISTS `tbl_supplier_payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `date` date DEFAULT NULL,
  `supplier_id` int DEFAULT NULL,
  `amount` float DEFAULT NULL,
  `note` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `counter_id` int NOT NULL DEFAULT '0',
  `payment_id` int NOT NULL DEFAULT '0',
  `added_date_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_supplier_payments: ~0 rows (approximately)

-- Dumping structure for table database.tbl_tables
CREATE TABLE IF NOT EXISTS `tbl_tables` (
  `id` int NOT NULL AUTO_INCREMENT,
  `area` int DEFAULT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sit_capacity` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `is_setting` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_tables: ~1 rows (approximately)
INSERT INTO `tbl_tables` (`id`, `area`, `name`, `sit_capacity`, `position`, `description`, `user_id`, `outlet_id`, `company_id`, `del_status`, `is_setting`) VALUES
	(1, 1, '1A', '2', '', '', 1, 1, 1, 'Live', 1);

-- Dumping structure for table database.tbl_time_zone
CREATE TABLE IF NOT EXISTS `tbl_time_zone` (
  `id` int NOT NULL AUTO_INCREMENT,
  `country_code` varchar(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zone_name` varchar(35) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=425 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_time_zone: ~424 rows (approximately)
INSERT INTO `tbl_time_zone` (`id`, `country_code`, `zone_name`, `del_status`) VALUES
	(1, 'AD', 'Europe/Andorra', 'Live'),
	(2, 'AE', 'Asia/Dubai', 'Live'),
	(3, 'AF', 'Asia/Kabul', 'Live'),
	(4, 'AG', 'America/Antigua', 'Live'),
	(5, 'AI', 'America/Anguilla', 'Live'),
	(6, 'AL', 'Europe/Tirane', 'Live'),
	(7, 'AM', 'Asia/Yerevan', 'Live'),
	(8, 'AO', 'Africa/Luanda', 'Live'),
	(9, 'AQ', 'Antarctica/McMurdo', 'Live'),
	(10, 'AQ', 'Antarctica/Casey', 'Live'),
	(11, 'AQ', 'Antarctica/Davis', 'Live'),
	(12, 'AQ', 'Antarctica/DumontDUrville', 'Live'),
	(13, 'AQ', 'Antarctica/Mawson', 'Live'),
	(14, 'AQ', 'Antarctica/Palmer', 'Live'),
	(15, 'AQ', 'Antarctica/Rothera', 'Live'),
	(16, 'AQ', 'Antarctica/Syowa', 'Live'),
	(17, 'AQ', 'Antarctica/Troll', 'Live'),
	(18, 'AQ', 'Antarctica/Vostok', 'Live'),
	(19, 'AR', 'America/Argentina/Buenos_Aires', 'Live'),
	(20, 'AR', 'America/Argentina/Cordoba', 'Live'),
	(21, 'AR', 'America/Argentina/Salta', 'Live'),
	(22, 'AR', 'America/Argentina/Jujuy', 'Live'),
	(23, 'AR', 'America/Argentina/Tucuman', 'Live'),
	(24, 'AR', 'America/Argentina/Catamarca', 'Live'),
	(25, 'AR', 'America/Argentina/La_Rioja', 'Live'),
	(26, 'AR', 'America/Argentina/San_Juan', 'Live'),
	(27, 'AR', 'America/Argentina/Mendoza', 'Live'),
	(28, 'AR', 'America/Argentina/San_Luis', 'Live'),
	(29, 'AR', 'America/Argentina/Rio_Gallegos', 'Live'),
	(30, 'AR', 'America/Argentina/Ushuaia', 'Live'),
	(31, 'AS', 'Pacific/Pago_Pago', 'Live'),
	(32, 'AT', 'Europe/Vienna', 'Live'),
	(33, 'AU', 'Australia/Lord_Howe', 'Live'),
	(34, 'AU', 'Antarctica/Macquarie', 'Live'),
	(35, 'AU', 'Australia/Hobart', 'Live'),
	(36, 'AU', 'Australia/Currie', 'Live'),
	(37, 'AU', 'Australia/Melbourne', 'Live'),
	(38, 'AU', 'Australia/Sydney', 'Live'),
	(39, 'AU', 'Australia/Broken_Hill', 'Live'),
	(40, 'AU', 'Australia/Brisbane', 'Live'),
	(41, 'AU', 'Australia/Lindeman', 'Live'),
	(42, 'AU', 'Australia/Adelaide', 'Live'),
	(43, 'AU', 'Australia/Darwin', 'Live'),
	(44, 'AU', 'Australia/Perth', 'Live'),
	(45, 'AU', 'Australia/Eucla', 'Live'),
	(46, 'AW', 'America/Aruba', 'Live'),
	(47, 'AX', 'Europe/Mariehamn', 'Live'),
	(48, 'AZ', 'Asia/Baku', 'Live'),
	(49, 'BA', 'Europe/Sarajevo', 'Live'),
	(50, 'BB', 'America/Barbados', 'Live'),
	(51, 'BD', 'Asia/Dhaka', 'Live'),
	(52, 'BE', 'Europe/Brussels', 'Live'),
	(53, 'BF', 'Africa/Ouagadougou', 'Live'),
	(54, 'BG', 'Europe/Sofia', 'Live'),
	(55, 'BH', 'Asia/Bahrain', 'Live'),
	(56, 'BI', 'Africa/Bujumbura', 'Live'),
	(57, 'BJ', 'Africa/Porto-Novo', 'Live'),
	(58, 'BL', 'America/St_Barthelemy', 'Live'),
	(59, 'BM', 'Atlantic/Bermuda', 'Live'),
	(60, 'BN', 'Asia/Brunei', 'Live'),
	(61, 'BO', 'America/La_Paz', 'Live'),
	(62, 'BQ', 'America/Kralendijk', 'Live'),
	(63, 'BR', 'America/Noronha', 'Live'),
	(64, 'BR', 'America/Belem', 'Live'),
	(65, 'BR', 'America/Fortaleza', 'Live'),
	(66, 'BR', 'America/Recife', 'Live'),
	(67, 'BR', 'America/Araguaina', 'Live'),
	(68, 'BR', 'America/Maceio', 'Live'),
	(69, 'BR', 'America/Bahia', 'Live'),
	(70, 'BR', 'America/Sao_Paulo', 'Live'),
	(71, 'BR', 'America/Campo_Grande', 'Live'),
	(72, 'BR', 'America/Cuiaba', 'Live'),
	(73, 'BR', 'America/Santarem', 'Live'),
	(74, 'BR', 'America/Porto_Velho', 'Live'),
	(75, 'BR', 'America/Boa_Vista', 'Live'),
	(76, 'BR', 'America/Manaus', 'Live'),
	(77, 'BR', 'America/Eirunepe', 'Live'),
	(78, 'BR', 'America/Rio_Branco', 'Live'),
	(79, 'BS', 'America/Nassau', 'Live'),
	(80, 'BT', 'Asia/Thimphu', 'Live'),
	(81, 'BW', 'Africa/Gaborone', 'Live'),
	(82, 'BY', 'Europe/Minsk', 'Live'),
	(83, 'BZ', 'America/Belize', 'Live'),
	(84, 'CA', 'America/St_Johns', 'Live'),
	(85, 'CA', 'America/Halifax', 'Live'),
	(86, 'CA', 'America/Glace_Bay', 'Live'),
	(87, 'CA', 'America/Moncton', 'Live'),
	(88, 'CA', 'America/Goose_Bay', 'Live'),
	(89, 'CA', 'America/Blanc-Sablon', 'Live'),
	(90, 'CA', 'America/Toronto', 'Live'),
	(91, 'CA', 'America/Nipigon', 'Live'),
	(92, 'CA', 'America/Thunder_Bay', 'Live'),
	(93, 'CA', 'America/Iqaluit', 'Live'),
	(94, 'CA', 'America/Pangnirtung', 'Live'),
	(95, 'CA', 'America/Atikokan', 'Live'),
	(96, 'CA', 'America/Winnipeg', 'Live'),
	(97, 'CA', 'America/Rainy_River', 'Live'),
	(98, 'CA', 'America/Resolute', 'Live'),
	(99, 'CA', 'America/Rankin_Inlet', 'Live'),
	(100, 'CA', 'America/Regina', 'Live'),
	(101, 'CA', 'America/Swift_Current', 'Live'),
	(102, 'CA', 'America/Edmonton', 'Live'),
	(103, 'CA', 'America/Cambridge_Bay', 'Live'),
	(104, 'CA', 'America/Yellowknife', 'Live'),
	(105, 'CA', 'America/Inuvik', 'Live'),
	(106, 'CA', 'America/Creston', 'Live'),
	(107, 'CA', 'America/Dawson_Creek', 'Live'),
	(108, 'CA', 'America/Fort_Nelson', 'Live'),
	(109, 'CA', 'America/Vancouver', 'Live'),
	(110, 'CA', 'America/Whitehorse', 'Live'),
	(111, 'CA', 'America/Dawson', 'Live'),
	(112, 'CC', 'Indian/Cocos', 'Live'),
	(113, 'CD', 'Africa/Kinshasa', 'Live'),
	(114, 'CD', 'Africa/Lubumbashi', 'Live'),
	(115, 'CF', 'Africa/Bangui', 'Live'),
	(116, 'CG', 'Africa/Brazzaville', 'Live'),
	(117, 'CH', 'Europe/Zurich', 'Live'),
	(118, 'CI', 'Africa/Abidjan', 'Live'),
	(119, 'CK', 'Pacific/Rarotonga', 'Live'),
	(120, 'CL', 'America/Santiago', 'Live'),
	(121, 'CL', 'America/Punta_Arenas', 'Live'),
	(122, 'CL', 'Pacific/Easter', 'Live'),
	(123, 'CM', 'Africa/Douala', 'Live'),
	(124, 'CN', 'Asia/Shanghai', 'Live'),
	(125, 'CN', 'Asia/Urumqi', 'Live'),
	(126, 'CO', 'America/Bogota', 'Live'),
	(127, 'CR', 'America/Costa_Rica', 'Live'),
	(128, 'CU', 'America/Havana', 'Live'),
	(129, 'CV', 'Atlantic/Cape_Verde', 'Live'),
	(130, 'CW', 'America/Curacao', 'Live'),
	(131, 'CX', 'Indian/Christmas', 'Live'),
	(132, 'CY', 'Asia/Nicosia', 'Live'),
	(133, 'CY', 'Asia/Famagusta', 'Live'),
	(134, 'CZ', 'Europe/Prague', 'Live'),
	(135, 'DE', 'Europe/Berlin', 'Live'),
	(136, 'DE', 'Europe/Busingen', 'Live'),
	(137, 'DJ', 'Africa/Djibouti', 'Live'),
	(138, 'DK', 'Europe/Copenhagen', 'Live'),
	(139, 'DM', 'America/Dominica', 'Live'),
	(140, 'DO', 'America/Santo_Domingo', 'Live'),
	(141, 'DZ', 'Africa/Algiers', 'Live'),
	(142, 'EC', 'America/Guayaquil', 'Live'),
	(143, 'EC', 'Pacific/Galapagos', 'Live'),
	(144, 'EE', 'Europe/Tallinn', 'Live'),
	(145, 'EG', 'Africa/Cairo', 'Live'),
	(146, 'EH', 'Africa/El_Aaiun', 'Live'),
	(147, 'ER', 'Africa/Asmara', 'Live'),
	(148, 'ES', 'Europe/Madrid', 'Live'),
	(149, 'ES', 'Africa/Ceuta', 'Live'),
	(150, 'ES', 'Atlantic/Canary', 'Live'),
	(151, 'ET', 'Africa/Addis_Ababa', 'Live'),
	(152, 'FI', 'Europe/Helsinki', 'Live'),
	(153, 'FJ', 'Pacific/Fiji', 'Live'),
	(154, 'FK', 'Atlantic/Stanley', 'Live'),
	(155, 'FM', 'Pacific/Chuuk', 'Live'),
	(156, 'FM', 'Pacific/Pohnpei', 'Live'),
	(157, 'FM', 'Pacific/Kosrae', 'Live'),
	(158, 'FO', 'Atlantic/Faroe', 'Live'),
	(159, 'FR', 'Europe/Paris', 'Live'),
	(160, 'GA', 'Africa/Libreville', 'Live'),
	(161, 'GB', 'Europe/London', 'Live'),
	(162, 'GD', 'America/Grenada', 'Live'),
	(163, 'GE', 'Asia/Tbilisi', 'Live'),
	(164, 'GF', 'America/Cayenne', 'Live'),
	(165, 'GG', 'Europe/Guernsey', 'Live'),
	(166, 'GH', 'Africa/Accra', 'Live'),
	(167, 'GI', 'Europe/Gibraltar', 'Live'),
	(168, 'GL', 'America/Godthab', 'Live'),
	(169, 'GL', 'America/Danmarkshavn', 'Live'),
	(170, 'GL', 'America/Scoresbysund', 'Live'),
	(171, 'GL', 'America/Thule', 'Live'),
	(172, 'GM', 'Africa/Banjul', 'Live'),
	(173, 'GN', 'Africa/Conakry', 'Live'),
	(174, 'GP', 'America/Guadeloupe', 'Live'),
	(175, 'GQ', 'Africa/Malabo', 'Live'),
	(176, 'GR', 'Europe/Athens', 'Live'),
	(177, 'GS', 'Atlantic/South_Georgia', 'Live'),
	(178, 'GT', 'America/Guatemala', 'Live'),
	(179, 'GU', 'Pacific/Guam', 'Live'),
	(180, 'GW', 'Africa/Bissau', 'Live'),
	(181, 'GY', 'America/Guyana', 'Live'),
	(182, 'HK', 'Asia/Hong_Kong', 'Live'),
	(183, 'HN', 'America/Tegucigalpa', 'Live'),
	(184, 'HR', 'Europe/Zagreb', 'Live'),
	(185, 'HT', 'America/Port-au-Prince', 'Live'),
	(186, 'HU', 'Europe/Budapest', 'Live'),
	(187, 'ID', 'Asia/Jakarta', 'Live'),
	(188, 'ID', 'Asia/Pontianak', 'Live'),
	(189, 'ID', 'Asia/Makassar', 'Live'),
	(190, 'ID', 'Asia/Jayapura', 'Live'),
	(191, 'IE', 'Europe/Dublin', 'Live'),
	(192, 'IL', 'Asia/Jerusalem', 'Live'),
	(193, 'IM', 'Europe/Isle_of_Man', 'Live'),
	(194, 'IN', 'Asia/Kolkata', 'Live'),
	(195, 'IO', 'Indian/Chagos', 'Live'),
	(196, 'IQ', 'Asia/Baghdad', 'Live'),
	(197, 'IR', 'Asia/Tehran', 'Live'),
	(198, 'IS', 'Atlantic/Reykjavik', 'Live'),
	(199, 'IT', 'Europe/Rome', 'Live'),
	(200, 'JE', 'Europe/Jersey', 'Live'),
	(201, 'JM', 'America/Jamaica', 'Live'),
	(202, 'JO', 'Asia/Amman', 'Live'),
	(203, 'JP', 'Asia/Tokyo', 'Live'),
	(204, 'KE', 'Africa/Nairobi', 'Live'),
	(205, 'KG', 'Asia/Bishkek', 'Live'),
	(206, 'KH', 'Asia/Phnom_Penh', 'Live'),
	(207, 'KI', 'Pacific/Tarawa', 'Live'),
	(208, 'KI', 'Pacific/Enderbury', 'Live'),
	(209, 'KI', 'Pacific/Kiritimati', 'Live'),
	(210, 'KM', 'Indian/Comoro', 'Live'),
	(211, 'KN', 'America/St_Kitts', 'Live'),
	(212, 'KP', 'Asia/Pyongyang', 'Live'),
	(213, 'KR', 'Asia/Seoul', 'Live'),
	(214, 'KW', 'Asia/Kuwait', 'Live'),
	(215, 'KY', 'America/Cayman', 'Live'),
	(216, 'KZ', 'Asia/Almaty', 'Live'),
	(217, 'KZ', 'Asia/Qyzylorda', 'Live'),
	(218, 'KZ', 'Asia/Aqtobe', 'Live'),
	(219, 'KZ', 'Asia/Aqtau', 'Live'),
	(220, 'KZ', 'Asia/Atyrau', 'Live'),
	(221, 'KZ', 'Asia/Oral', 'Live'),
	(222, 'LA', 'Asia/Vientiane', 'Live'),
	(223, 'LB', 'Asia/Beirut', 'Live'),
	(224, 'LC', 'America/St_Lucia', 'Live'),
	(225, 'LI', 'Europe/Vaduz', 'Live'),
	(226, 'LK', 'Asia/Colombo', 'Live'),
	(227, 'LR', 'Africa/Monrovia', 'Live'),
	(228, 'LS', 'Africa/Maseru', 'Live'),
	(229, 'LT', 'Europe/Vilnius', 'Live'),
	(230, 'LU', 'Europe/Luxembourg', 'Live'),
	(231, 'LV', 'Europe/Riga', 'Live'),
	(232, 'LY', 'Africa/Tripoli', 'Live'),
	(233, 'MA', 'Africa/Casablanca', 'Live'),
	(234, 'MC', 'Europe/Monaco', 'Live'),
	(235, 'MD', 'Europe/Chisinau', 'Live'),
	(236, 'ME', 'Europe/Podgorica', 'Live'),
	(237, 'MF', 'America/Marigot', 'Live'),
	(238, 'MG', 'Indian/Antananarivo', 'Live'),
	(239, 'MH', 'Pacific/Majuro', 'Live'),
	(240, 'MH', 'Pacific/Kwajalein', 'Live'),
	(241, 'MK', 'Europe/Skopje', 'Live'),
	(242, 'ML', 'Africa/Bamako', 'Live'),
	(243, 'MM', 'Asia/Yangon', 'Live'),
	(244, 'MN', 'Asia/Ulaanbaatar', 'Live'),
	(245, 'MN', 'Asia/Hovd', 'Live'),
	(246, 'MN', 'Asia/Choibalsan', 'Live'),
	(247, 'MO', 'Asia/Macau', 'Live'),
	(248, 'MP', 'Pacific/Saipan', 'Live'),
	(249, 'MQ', 'America/Martinique', 'Live'),
	(250, 'MR', 'Africa/Nouakchott', 'Live'),
	(251, 'MS', 'America/Montserrat', 'Live'),
	(252, 'MT', 'Europe/Malta', 'Live'),
	(253, 'MU', 'Indian/Mauritius', 'Live'),
	(254, 'MV', 'Indian/Maldives', 'Live'),
	(255, 'MW', 'Africa/Blantyre', 'Live'),
	(256, 'MX', 'America/Mexico_City', 'Live'),
	(257, 'MX', 'America/Cancun', 'Live'),
	(258, 'MX', 'America/Merida', 'Live'),
	(259, 'MX', 'America/Monterrey', 'Live'),
	(260, 'MX', 'America/Matamoros', 'Live'),
	(261, 'MX', 'America/Mazatlan', 'Live'),
	(262, 'MX', 'America/Chihuahua', 'Live'),
	(263, 'MX', 'America/Ojinaga', 'Live'),
	(264, 'MX', 'America/Hermosillo', 'Live'),
	(265, 'MX', 'America/Tijuana', 'Live'),
	(266, 'MX', 'America/Bahia_Banderas', 'Live'),
	(267, 'MY', 'Asia/Kuala_Lumpur', 'Live'),
	(268, 'MY', 'Asia/Kuching', 'Live'),
	(269, 'MZ', 'Africa/Maputo', 'Live'),
	(270, 'NA', 'Africa/Windhoek', 'Live'),
	(271, 'NC', 'Pacific/Noumea', 'Live'),
	(272, 'NE', 'Africa/Niamey', 'Live'),
	(273, 'NF', 'Pacific/Norfolk', 'Live'),
	(274, 'NG', 'Africa/Lagos', 'Live'),
	(275, 'NI', 'America/Managua', 'Live'),
	(276, 'NL', 'Europe/Amsterdam', 'Live'),
	(277, 'NO', 'Europe/Oslo', 'Live'),
	(278, 'NP', 'Asia/Kathmandu', 'Live'),
	(279, 'NR', 'Pacific/Nauru', 'Live'),
	(280, 'NU', 'Pacific/Niue', 'Live'),
	(281, 'NZ', 'Pacific/Auckland', 'Live'),
	(282, 'NZ', 'Pacific/Chatham', 'Live'),
	(283, 'OM', 'Asia/Muscat', 'Live'),
	(284, 'PA', 'America/Panama', 'Live'),
	(285, 'PE', 'America/Lima', 'Live'),
	(286, 'PF', 'Pacific/Tahiti', 'Live'),
	(287, 'PF', 'Pacific/Marquesas', 'Live'),
	(288, 'PF', 'Pacific/Gambier', 'Live'),
	(289, 'PG', 'Pacific/Port_Moresby', 'Live'),
	(290, 'PG', 'Pacific/Bougainville', 'Live'),
	(291, 'PH', 'Asia/Manila', 'Live'),
	(292, 'PK', 'Asia/Karachi', 'Live'),
	(293, 'PL', 'Europe/Warsaw', 'Live'),
	(294, 'PM', 'America/Miquelon', 'Live'),
	(295, 'PN', 'Pacific/Pitcairn', 'Live'),
	(296, 'PR', 'America/Puerto_Rico', 'Live'),
	(297, 'PS', 'Asia/Gaza', 'Live'),
	(298, 'PS', 'Asia/Hebron', 'Live'),
	(299, 'PT', 'Europe/Lisbon', 'Live'),
	(300, 'PT', 'Atlantic/Madeira', 'Live'),
	(301, 'PT', 'Atlantic/Azores', 'Live'),
	(302, 'PW', 'Pacific/Palau', 'Live'),
	(303, 'PY', 'America/Asuncion', 'Live'),
	(304, 'QA', 'Asia/Qatar', 'Live'),
	(305, 'RE', 'Indian/Reunion', 'Live'),
	(306, 'RO', 'Europe/Bucharest', 'Live'),
	(307, 'RS', 'Europe/Belgrade', 'Live'),
	(308, 'RU', 'Europe/Kaliningrad', 'Live'),
	(309, 'RU', 'Europe/Moscow', 'Live'),
	(310, 'RU', 'Europe/Simferopol', 'Live'),
	(311, 'RU', 'Europe/Volgograd', 'Live'),
	(312, 'RU', 'Europe/Kirov', 'Live'),
	(313, 'RU', 'Europe/Astrakhan', 'Live'),
	(314, 'RU', 'Europe/Saratov', 'Live'),
	(315, 'RU', 'Europe/Ulyanovsk', 'Live'),
	(316, 'RU', 'Europe/Samara', 'Live'),
	(317, 'RU', 'Asia/Yekaterinburg', 'Live'),
	(318, 'RU', 'Asia/Omsk', 'Live'),
	(319, 'RU', 'Asia/Novosibirsk', 'Live'),
	(320, 'RU', 'Asia/Barnaul', 'Live'),
	(321, 'RU', 'Asia/Tomsk', 'Live'),
	(322, 'RU', 'Asia/Novokuznetsk', 'Live'),
	(323, 'RU', 'Asia/Krasnoyarsk', 'Live'),
	(324, 'RU', 'Asia/Irkutsk', 'Live'),
	(325, 'RU', 'Asia/Chita', 'Live'),
	(326, 'RU', 'Asia/Yakutsk', 'Live'),
	(327, 'RU', 'Asia/Khandyga', 'Live'),
	(328, 'RU', 'Asia/Vladivostok', 'Live'),
	(329, 'RU', 'Asia/Ust-Nera', 'Live'),
	(330, 'RU', 'Asia/Magadan', 'Live'),
	(331, 'RU', 'Asia/Sakhalin', 'Live'),
	(332, 'RU', 'Asia/Srednekolymsk', 'Live'),
	(333, 'RU', 'Asia/Kamchatka', 'Live'),
	(334, 'RU', 'Asia/Anadyr', 'Live'),
	(335, 'RW', 'Africa/Kigali', 'Live'),
	(336, 'SA', 'Asia/Riyadh', 'Live'),
	(337, 'SB', 'Pacific/Guadalcanal', 'Live'),
	(338, 'SC', 'Indian/Mahe', 'Live'),
	(339, 'SD', 'Africa/Khartoum', 'Live'),
	(340, 'SE', 'Europe/Stockholm', 'Live'),
	(341, 'SG', 'Asia/Singapore', 'Live'),
	(342, 'SH', 'Atlantic/St_Helena', 'Live'),
	(343, 'SI', 'Europe/Ljubljana', 'Live'),
	(344, 'SJ', 'Arctic/Longyearbyen', 'Live'),
	(345, 'SK', 'Europe/Bratislava', 'Live'),
	(346, 'SL', 'Africa/Freetown', 'Live'),
	(347, 'SM', 'Europe/San_Marino', 'Live'),
	(348, 'SN', 'Africa/Dakar', 'Live'),
	(349, 'SO', 'Africa/Mogadishu', 'Live'),
	(350, 'SR', 'America/Paramaribo', 'Live'),
	(351, 'SS', 'Africa/Juba', 'Live'),
	(352, 'ST', 'Africa/Sao_Tome', 'Live'),
	(353, 'SV', 'America/El_Salvador', 'Live'),
	(354, 'SX', 'America/Lower_Princes', 'Live'),
	(355, 'SY', 'Asia/Damascus', 'Live'),
	(356, 'SZ', 'Africa/Mbabane', 'Live'),
	(357, 'TC', 'America/Grand_Turk', 'Live'),
	(358, 'TD', 'Africa/Ndjamena', 'Live'),
	(359, 'TF', 'Indian/Kerguelen', 'Live'),
	(360, 'TG', 'Africa/Lome', 'Live'),
	(361, 'TH', 'Asia/Bangkok', 'Live'),
	(362, 'TJ', 'Asia/Dushanbe', 'Live'),
	(363, 'TK', 'Pacific/Fakaofo', 'Live'),
	(364, 'TL', 'Asia/Dili', 'Live'),
	(365, 'TM', 'Asia/Ashgabat', 'Live'),
	(366, 'TN', 'Africa/Tunis', 'Live'),
	(367, 'TO', 'Pacific/Tongatapu', 'Live'),
	(368, 'TR', 'Europe/Istanbul', 'Live'),
	(369, 'TT', 'America/Port_of_Spain', 'Live'),
	(370, 'TV', 'Pacific/Funafuti', 'Live'),
	(371, 'TW', 'Asia/Taipei', 'Live'),
	(372, 'TZ', 'Africa/Dar_es_Salaam', 'Live'),
	(373, 'UA', 'Europe/Kiev', 'Live'),
	(374, 'UA', 'Europe/Uzhgorod', 'Live'),
	(375, 'UA', 'Europe/Zaporozhye', 'Live'),
	(376, 'UG', 'Africa/Kampala', 'Live'),
	(377, 'UM', 'Pacific/Midway', 'Live'),
	(378, 'UM', 'Pacific/Wake', 'Live'),
	(379, 'US', 'America/New_York', 'Live'),
	(380, 'US', 'America/Detroit', 'Live'),
	(381, 'US', 'America/Kentucky/Louisville', 'Live'),
	(382, 'US', 'America/Kentucky/Monticello', 'Live'),
	(383, 'US', 'America/Indiana/Indianapolis', 'Live'),
	(384, 'US', 'America/Indiana/Vincennes', 'Live'),
	(385, 'US', 'America/Indiana/Winamac', 'Live'),
	(386, 'US', 'America/Indiana/Marengo', 'Live'),
	(387, 'US', 'America/Indiana/Petersburg', 'Live'),
	(388, 'US', 'America/Indiana/Vevay', 'Live'),
	(389, 'US', 'America/Chicago', 'Live'),
	(390, 'US', 'America/Indiana/Tell_City', 'Live'),
	(391, 'US', 'America/Indiana/Knox', 'Live'),
	(392, 'US', 'America/Menominee', 'Live'),
	(393, 'US', 'America/North_Dakota/Center', 'Live'),
	(394, 'US', 'America/North_Dakota/New_Salem', 'Live'),
	(395, 'US', 'America/North_Dakota/Beulah', 'Live'),
	(396, 'US', 'America/Denver', 'Live'),
	(397, 'US', 'America/Boise', 'Live'),
	(398, 'US', 'America/Phoenix', 'Live'),
	(399, 'US', 'America/Los_Angeles', 'Live'),
	(400, 'US', 'America/Anchorage', 'Live'),
	(401, 'US', 'America/Juneau', 'Live'),
	(402, 'US', 'America/Sitka', 'Live'),
	(403, 'US', 'America/Metlakatla', 'Live'),
	(404, 'US', 'America/Yakutat', 'Live'),
	(405, 'US', 'America/Nome', 'Live'),
	(406, 'US', 'America/Adak', 'Live'),
	(407, 'US', 'Pacific/Honolulu', 'Live'),
	(408, 'UY', 'America/Montevideo', 'Live'),
	(409, 'UZ', 'Asia/Samarkand', 'Live'),
	(410, 'UZ', 'Asia/Tashkent', 'Live'),
	(411, 'VA', 'Europe/Vatican', 'Live'),
	(412, 'VC', 'America/St_Vincent', 'Live'),
	(413, 'VE', 'America/Caracas', 'Live'),
	(414, 'VG', 'America/Tortola', 'Live'),
	(415, 'VI', 'America/St_Thomas', 'Live'),
	(416, 'VN', 'Asia/Ho_Chi_Minh', 'Live'),
	(417, 'VU', 'Pacific/Efate', 'Live'),
	(418, 'WF', 'Pacific/Wallis', 'Live'),
	(419, 'WS', 'Pacific/Apia', 'Live'),
	(420, 'YE', 'Asia/Aden', 'Live'),
	(421, 'YT', 'Indian/Mayotte', 'Live'),
	(422, 'ZA', 'Africa/Johannesburg', 'Live'),
	(423, 'ZM', 'Africa/Lusaka', 'Live'),
	(424, 'ZW', 'Africa/Harare', 'Live');

-- Dumping structure for table database.tbl_transfer
CREATE TABLE IF NOT EXISTS `tbl_transfer` (
  `id` int NOT NULL AUTO_INCREMENT,
  `transfer_type` int NOT NULL DEFAULT '1',
  `reference_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `received_date` date DEFAULT NULL,
  `note_for_sender` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note_for_receiver` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `from_outlet_id` int DEFAULT NULL,
  `to_outlet_id` int DEFAULT NULL,
  `status` int DEFAULT NULL,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_transfer: ~0 rows (approximately)

-- Dumping structure for table database.tbl_transfer_ingredients
CREATE TABLE IF NOT EXISTS `tbl_transfer_ingredients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `transfer_type` int NOT NULL DEFAULT '1',
  `status` int DEFAULT NULL,
  `ingredient_id` int DEFAULT NULL,
  `quantity_amount` float DEFAULT NULL,
  `unit_price` float DEFAULT NULL,
  `transfer_id` int DEFAULT NULL,
  `from_outlet_id` int DEFAULT NULL,
  `to_outlet_id` int DEFAULT NULL,
  `total_cost` float DEFAULT NULL,
  `single_cost_total` float DEFAULT NULL,
  `single_total_tax` float DEFAULT NULL,
  `single_total_sale_amount` float DEFAULT NULL,
  `total_tax` float DEFAULT NULL,
  `total_sale_amount` float DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_transfer_ingredients: ~0 rows (approximately)

-- Dumping structure for table database.tbl_transfer_received_ingredients
CREATE TABLE IF NOT EXISTS `tbl_transfer_received_ingredients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `transfer_type` int NOT NULL DEFAULT '1',
  `status` int DEFAULT NULL,
  `ingredient_id` int DEFAULT NULL,
  `quantity_amount` float DEFAULT NULL,
  `unit_price` float DEFAULT NULL,
  `transfer_id` int DEFAULT NULL,
  `from_outlet_id` int DEFAULT NULL,
  `to_outlet_id` int DEFAULT NULL,
  `total_cost` float DEFAULT NULL,
  `single_cost_total` float DEFAULT NULL,
  `single_total_tax` float DEFAULT NULL,
  `single_total_sale_amount` float DEFAULT NULL,
  `total_tax` float DEFAULT NULL,
  `total_sale_amount` float DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_transfer_received_ingredients: ~0 rows (approximately)

-- Dumping structure for table database.tbl_units
CREATE TABLE IF NOT EXISTS `tbl_units` (
  `id` int NOT NULL AUTO_INCREMENT,
  `unit_name` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Active',
  `created_date` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `updated_date` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_units: ~2 rows (approximately)
INSERT INTO `tbl_units` (`id`, `unit_name`, `description`, `company_id`, `del_status`) VALUES
	(1, 'PCS', '', 1, 'Live'),
	(2, 'BOTOL', '', 1, 'Live');

-- Dumping structure for table database.tbl_users
CREATE TABLE IF NOT EXISTS `tbl_users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_address` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `will_login` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'No',
  `role` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `outlets` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kitchens` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_id` int DEFAULT NULL,
  `account_creation_date` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `language` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'english',
  `last_login` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_id` int DEFAULT NULL,
  `active_status` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT 'Active',
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `created_date` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `question` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `answer` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `login_pin` varchar(4) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_receiving_id` int NOT NULL DEFAULT '0',
  `role_id` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_users: ~9 rows (approximately)
INSERT INTO `tbl_users` (`id`, `full_name`, `phone`, `email_address`, `password`, `designation`, `will_login`, `role`, `outlet_id`, `outlets`, `kitchens`, `company_id`, `account_creation_date`, `language`, `last_login`, `created_id`, `active_status`, `del_status`, `created_date`, `question`, `answer`, `login_pin`, `order_receiving_id`, `role_id`) VALUES
(1, 'HNH Enterprise Administrator', '087777299087', 'admin@hnhenterprise.local', '61ab731dd37e29f3c782b55e35b86d4d', 'Super Administrator', 'Yes', 'Admin', 1, '1', NULL, 1, '2026-08-01 00:00:00', 'english', '', NULL, 'Active', 'Live', '2026-08-01', NULL, NULL, NULL, 0, 2);

-- Dumping structure for table database.tbl_user_menu_access
CREATE TABLE IF NOT EXISTS `tbl_user_menu_access` (
  `id` int NOT NULL AUTO_INCREMENT,
  `menu_id` int DEFAULT '0',
  `user_id` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_user_menu_access: ~0 rows (approximately)

-- Dumping structure for table database.tbl_wastes
CREATE TABLE IF NOT EXISTS `tbl_wastes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reference_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` date NOT NULL,
  `total_loss` float(10,2) DEFAULT NULL,
  `note` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employee_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `del_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  `food_menu_id` int DEFAULT NULL,
  `food_menu_waste_qty` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_wastes: ~0 rows (approximately)

-- Dumping structure for table database.tbl_waste_ingredients
CREATE TABLE IF NOT EXISTS `tbl_waste_ingredients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ingredient_id` int DEFAULT NULL,
  `waste_amount` float(10,2) DEFAULT NULL,
  `last_purchase_price` float(10,2) DEFAULT NULL,
  `loss_amount` float(10,2) DEFAULT NULL,
  `waste_id` int DEFAULT NULL,
  `outlet_id` int DEFAULT NULL,
  `del_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table database.tbl_waste_ingredients: ~0 rows (approximately)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;

-- --------------------------------------------------------
-- Table structure for table `tbl_company_profiles`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tbl_company_profiles`;
CREATE TABLE `tbl_company_profiles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `company_name` varchar(200) DEFAULT NULL,
  `logo` text DEFAULT NULL,
  `favicon` text DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `website` varchar(200) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `tax_number` varchar(100) DEFAULT NULL,
  `added_date` timestamp NULL DEFAULT current_timestamp(),
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Dumping data for table `tbl_company_profiles`
-- --------------------------------------------------------
INSERT INTO `tbl_company_profiles` (`id`, `company_id`, `company_name`, `logo`, `favicon`, `email`, `phone`, `website`, `address`, `description`, `tax_number`, `added_date`, `del_status`) VALUES
(1, 1, 'HNH Enterprise', NULL, NULL, 'info@hnh-enterprise.com', NULL, 'hnh-enterprise.com', NULL, 'The Operating System of HNH Enterprise', NULL, '2026-08-01 00:00:00', 'Live');

-- --------------------------------------------------------
-- Table structure for table `tbl_products_services`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tbl_products_services`;
CREATE TABLE `tbl_products_services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `name` varchar(200) DEFAULT NULL,
  `type` varchar(20) DEFAULT 'PRODUCT',
  `category_id` int(11) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `unit_id` int(11) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `barcode` varchar(100) DEFAULT NULL,
  `price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `cost_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `margin_percent` decimal(5,2) NOT NULL DEFAULT '0.00',
  `tax_percent` decimal(5,2) NOT NULL DEFAULT '0.00',
  `discount_percent` decimal(5,2) NOT NULL DEFAULT '0.00',
  `benefits` text DEFAULT NULL,
  `deliverables` text DEFAULT NULL,
  `warranty_period` varchar(50) DEFAULT NULL,
  `sla_response_hours` int(11) DEFAULT NULL,
  `sla_resolution_hours` int(11) DEFAULT NULL,
  `is_bundle` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = bundle/package with components',
  `description` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Active',
  `added_date` timestamp NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  KEY `brand_id` (`brand_id`),
  KEY `unit_id` (`unit_id`),
  UNIQUE KEY `uq_company_sku` (`company_id`, `sku`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Dumping data for table `tbl_products_services`
-- --------------------------------------------------------
INSERT INTO `tbl_products_services` (`id`, `company_id`, `name`, `type`, `description`, `status`, `added_date`, `del_status`) VALUES
(1, 1, 'SeePOS', 'PRODUCT', 'Produk utama HNH Enterprise', 'Active', '2026-08-01 00:00:00', 'Live'),
(2, 1, 'Maintenance', 'SERVICE', 'Layanan perawatan sistem', 'Active', '2026-08-01 00:00:00', 'Live'),
(3, 1, 'Pemeliharaan Jaringan', 'SERVICE', 'Pemeliharaan infrastruktur jaringan', 'Active', '2026-08-01 00:00:00', 'Live');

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
  `owner` varchar(120) DEFAULT NULL COMMENT 'Free-text business owner (not a system user)',
  `pic` varchar(120) DEFAULT NULL,
  `lead_date` varchar(20) DEFAULT NULL COMMENT 'Business lead date, user-selectable',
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
  `owner` varchar(120) DEFAULT NULL COMMENT 'Free-text business owner (not a system user)',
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
  `pic_name` varchar(120) DEFAULT NULL COMMENT 'Free-text business PIC (not a system user)',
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
  `pic_name` varchar(120) DEFAULT NULL COMMENT 'Free-text business PIC (not a system user)',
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

-- --------------------------------------------------------
-- HNH Phase 4.1 - Finance Foundation (Kas HNH Enterprise)
-- --------------------------------------------------------

-- Table structure for table `tbl_finance_categories`
DROP TABLE IF EXISTS `tbl_finance_categories`;
CREATE TABLE `tbl_finance_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'income' COMMENT 'income | expense',
  `account_id` int(11) DEFAULT NULL,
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

-- Table structure for table `tbl_finance_transactions`
DROP TABLE IF EXISTS `tbl_finance_transactions`;
-- ------------------------------------------------------------
-- Phase 4.7 - Project Management (tables must exist before the
-- finance FK fk_finance_tx_project is created below)
-- ------------------------------------------------------------
CREATE TABLE `tbl_project_sequences` (
  `company_id` int(11) NOT NULL,
  `period` char(6) NOT NULL COMMENT 'YYYYMM',
  `last_number` int(11) NOT NULL DEFAULT '0',
  `updated_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`company_id`, `period`),
  CONSTRAINT `fk_project_sequences_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_projects` (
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

CREATE TABLE `tbl_project_milestones` (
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

CREATE TABLE `tbl_project_tasks` (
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

CREATE TABLE `tbl_project_activity_logs` (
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

CREATE TABLE `tbl_project_attachments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `milestone_id` int(11) DEFAULT NULL,
  `task_id` int(11) DEFAULT NULL,
  `original_name` varchar(255) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_type` varchar(100) DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL COMMENT 'bytes',
  `version` int(11) NOT NULL DEFAULT '1',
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
-- Phase 4.8 - Training & Maintenance
-- ------------------------------------------------------------
CREATE TABLE `tbl_training_sequences` (
  `company_id` int(11) NOT NULL,
  `period` char(6) NOT NULL COMMENT 'YYYYMM',
  `last_number` int(11) NOT NULL DEFAULT '0',
  `updated_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`company_id`, `period`),
  CONSTRAINT `fk_training_sequences_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_trainings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `training_no` varchar(40) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `project_id` int(11) DEFAULT NULL,
  `sales_order_id` int(11) DEFAULT NULL,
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
  KEY `customer_id` (`customer_id`),
  KEY `project_id` (`project_id`),
  KEY `sales_order_id` (`sales_order_id`),
  KEY `status` (`status`),
  CONSTRAINT `fk_trainings_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_trainings_customer` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customers_master` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_trainings_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_projects` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_trainings_sales_order` FOREIGN KEY (`sales_order_id`) REFERENCES `tbl_sales_orders` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_trainings_trainer` FOREIGN KEY (`trainer_id`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_training_participants` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `training_id` int(11) NOT NULL,
  `participant_id` int(11) DEFAULT NULL,
  `attendance_status` varchar(20) NOT NULL DEFAULT 'Pending' COMMENT 'Pending | Attended | Absent',
  `completion_status` varchar(20) NOT NULL DEFAULT 'Pending' COMMENT 'Pending | Completed | Failed',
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

CREATE TABLE `tbl_training_checklist_items` (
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

CREATE TABLE `tbl_training_materials` (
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

CREATE TABLE `tbl_ticket_sequences` (
  `company_id` int(11) NOT NULL,
  `period` char(6) NOT NULL COMMENT 'YYYYMM',
  `last_number` int(11) NOT NULL DEFAULT '0',
  `updated_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`company_id`, `period`),
  CONSTRAINT `fk_ticket_sequences_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_sla_terms` (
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

CREATE TABLE `tbl_warranty_sequences` (
  `company_id` int(11) NOT NULL,
  `period` char(6) NOT NULL COMMENT 'YYYYMM',
  `last_number` int(11) NOT NULL DEFAULT '0',
  `updated_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`company_id`, `period`),
  CONSTRAINT `fk_warranty_sequences_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_warranties` (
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

CREATE TABLE `tbl_support_tickets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ticket_no` varchar(40) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `resolution` text DEFAULT NULL,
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

CREATE TABLE `tbl_ticket_logs` (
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

CREATE TABLE IF NOT EXISTS `tbl_maintenance_sequences` (
  `company_id` int(11) NOT NULL,
  `period` char(6) NOT NULL COMMENT 'YYYYMM',
  `last_number` int(11) NOT NULL DEFAULT '0',
  `updated_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`company_id`, `period`),
  CONSTRAINT `fk_maintenance_sequences_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `tbl_finance_transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `transaction_no` varchar(30) NOT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'income' COMMENT 'income | expense',
  `category_id` int(11) DEFAULT NULL,
  `project_id` int(11) DEFAULT NULL COMMENT 'Phase 4.7: link expense to a project (Budget/Spent)',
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
  KEY `project_id` (`project_id`),
  KEY `type` (`type`),
  KEY `transaction_date` (`transaction_date`),
  CONSTRAINT `fk_finance_tx_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_finance_tx_category` FOREIGN KEY (`category_id`) REFERENCES `tbl_finance_categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_finance_tx_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_projects` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed categories per existing company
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

-- Finance main module
INSERT INTO `tbl_main_modules` (`id`, `name`, `del_status`)
VALUES (15, 'finance', 'Live')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Finance access rows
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

-- --------------------------------------------------------
-- HNH Phase 4.2 - Customer Management Foundation (Master Customer)
-- --------------------------------------------------------

-- Table structure for table `tbl_customers_master`
DROP TABLE IF EXISTS `tbl_customers_master`;
CREATE TABLE `tbl_customers_master` (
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

-- Access rows (Customers menu under CRM, main_module_id = 12)
INSERT INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
(446, 'customer', '', 'customer', 0, 12, 'Live'),
(447, '', 'view', 'view', 446, NULL, 'Live'),
(448, '', 'add', 'add', 446, NULL, 'Live'),
(449, '', 'update', 'update', 446, NULL, 'Live'),
(450, '', 'delete', 'delete', 446, NULL, 'Live');

-- --------------------------------------------------------
-- HNH Phase 4.3 - Quotation Management
-- --------------------------------------------------------

-- Table structure for table `tbl_quotations`
DROP TABLE IF EXISTS `tbl_sales_invoice_payment_allocations`;
DROP TABLE IF EXISTS `tbl_sales_invoice_status_history`;
DROP TABLE IF EXISTS `tbl_sales_invoice_items`;
DROP TABLE IF EXISTS `tbl_sales_invoices`;
DROP TABLE IF EXISTS `tbl_sales_invoice_sequences`;
DROP TABLE IF EXISTS `tbl_sales_order_status_history`;
DROP TABLE IF EXISTS `tbl_sales_order_items`;
DROP TABLE IF EXISTS `tbl_sales_orders`;
DROP TABLE IF EXISTS `tbl_sales_order_sequences`;
DROP TABLE IF EXISTS `tbl_quotations`;
CREATE TABLE `tbl_quotations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quotation_no` varchar(40) NOT NULL,
  `quotation_date` varchar(30) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `pic` varchar(150) DEFAULT NULL,
  `valid_until` varchar(30) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Draft' COMMENT 'Draft | Sent | Approved | Rejected | Expired | Converted',
  `notes` text DEFAULT NULL,
  `notes_customer` text DEFAULT NULL,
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

-- Table structure for table `tbl_quotation_items`
DROP TABLE IF EXISTS `tbl_quotation_items`;
CREATE TABLE `tbl_quotation_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quotation_id` int(11) NOT NULL,
  `product_service_id` int(11) DEFAULT NULL,
  `item_name` varchar(200) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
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

-- Main module rows (Sales / Payment / Project parents)
INSERT IGNORE INTO `tbl_main_modules` (`id`, `name`) VALUES (16, 'sales');
INSERT IGNORE INTO `tbl_main_modules` (`id`, `name`) VALUES (17, 'payment');
INSERT IGNORE INTO `tbl_main_modules` (`id`, `name`) VALUES (18, 'project');
INSERT IGNORE INTO `tbl_main_modules` (`id`, `name`) VALUES (19, 'training');
INSERT IGNORE INTO `tbl_main_modules` (`id`, `name`) VALUES (20, 'maintenance');

-- Access rows (Quotation menu under Sales)
INSERT IGNORE INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
(451, 'quotation', '', 'quotation', 0, 16, 'Live'),
(452, '', 'view', 'view', 451, NULL, 'Live'),
(453, '', 'add', 'add', 451, NULL, 'Live'),
(454, '', 'update', 'update', 451, NULL, 'Live'),
(455, '', 'delete', 'delete', 451, NULL, 'Live');

-- --------------------------------------------------------
-- HNH Phase 4.4 - Sales Order Management
-- --------------------------------------------------------
CREATE TABLE `tbl_sales_order_sequences` (
  `company_id` int(11) NOT NULL,
  `period` char(6) NOT NULL,
  `last_number` int(11) NOT NULL DEFAULT '0',
  `updated_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`company_id`, `period`),
  CONSTRAINT `fk_so_sequences_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_sales_orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sales_order_no` varchar(40) NOT NULL,
  `sales_order_date` varchar(30) DEFAULT NULL,
  `quotation_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `customer_pic` varchar(150) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Draft' COMMENT 'Draft | Confirmed | In Progress | Completed | Cancelled',
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `ppn_percent` decimal(5,2) NOT NULL DEFAULT '0.00',
  `tax_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `grand_total` decimal(15,2) NOT NULL DEFAULT '0.00',
  `start_date` varchar(30) DEFAULT NULL,
  `target_completion_date` varchar(30) DEFAULT NULL,
  `internal_pic_id` int(11) DEFAULT NULL,
  `internal_notes` text DEFAULT NULL,
  `notes_customer` text DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_sales_order_no` (`company_id`, `sales_order_no`),
  UNIQUE KEY `uq_sales_order_quotation` (`quotation_id`),
  KEY `company_id` (`company_id`), KEY `customer_id` (`customer_id`), KEY `status` (`status`), KEY `sales_order_date` (`sales_order_date`), KEY `internal_pic_id` (`internal_pic_id`),
  CONSTRAINT `fk_sales_orders_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_orders_quotation` FOREIGN KEY (`quotation_id`) REFERENCES `tbl_quotations` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_orders_customer` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customers_master` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_orders_internal_pic` FOREIGN KEY (`internal_pic_id`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_sales_order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sales_order_id` int(11) NOT NULL,
  `source_quotation_item_id` int(11) DEFAULT NULL,
  `product_service_id` int(11) DEFAULT NULL,
  `item_name` varchar(200) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `qty` decimal(12,2) NOT NULL DEFAULT '1.00',
  `price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `sales_order_id` (`sales_order_id`), KEY `source_quotation_item_id` (`source_quotation_item_id`), KEY `product_service_id` (`product_service_id`),
  CONSTRAINT `fk_sales_order_items_order` FOREIGN KEY (`sales_order_id`) REFERENCES `tbl_sales_orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_order_items_quote_item` FOREIGN KEY (`source_quotation_item_id`) REFERENCES `tbl_quotation_items` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_order_items_product` FOREIGN KEY (`product_service_id`) REFERENCES `tbl_products_services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_sales_order_status_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sales_order_id` int(11) NOT NULL,
  `old_status` varchar(20) DEFAULT NULL,
  `new_status` varchar(20) NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `changed_by` int(11) DEFAULT NULL,
  `changed_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_order_id` (`sales_order_id`), KEY `changed_by` (`changed_by`),
  CONSTRAINT `fk_so_history_order` FOREIGN KEY (`sales_order_id`) REFERENCES `tbl_sales_orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_so_history_user` FOREIGN KEY (`changed_by`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
(456, 'sales_order', '', 'sales_order', 0, 16, 'Live'),
(457, '', 'view', 'view', 456, NULL, 'Live'),
(458, '', 'add', 'add', 456, NULL, 'Live'),
(459, '', 'update', 'update', 456, NULL, 'Live'),
(460, '', 'delete', 'delete', 456, NULL, 'Live');

-- --------------------------------------------------------
-- HNH Phase 4.5 - Sales Invoice
-- --------------------------------------------------------
CREATE TABLE `tbl_sales_invoice_sequences` (
  `company_id` int(11) NOT NULL, `period` char(6) NOT NULL,
  `last_number` int(11) NOT NULL DEFAULT '0', `updated_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`company_id`, `period`),
  CONSTRAINT `fk_si_sequences_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_sales_invoices` (
  `id` int(11) NOT NULL AUTO_INCREMENT, `invoice_no` varchar(40) NOT NULL,
  `invoice_date` varchar(20) NOT NULL, `due_date` varchar(20) DEFAULT NULL,
  `sales_order_id` int(11) NOT NULL, `customer_id` int(11) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Draft' COMMENT 'Draft | Unpaid | Partially Paid | Paid | Cancelled',
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00', `total_discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `ppn_percent` decimal(5,2) NOT NULL DEFAULT '0.00', `tax_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `shipping_cost` decimal(15,2) NOT NULL DEFAULT '0.00', `grand_total` decimal(15,2) NOT NULL DEFAULT '0.00',
  `paid_amount` decimal(15,2) NOT NULL DEFAULT '0.00', `balance_due` decimal(15,2) NOT NULL DEFAULT '0.00',
  `billing_name` varchar(200) DEFAULT NULL, `billing_contact` varchar(150) DEFAULT NULL,
  `billing_phone` varchar(50) DEFAULT NULL, `billing_email` varchar(120) DEFAULT NULL,
  `billing_address` text DEFAULT NULL, `notes` text DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL, `created_by` int(11) DEFAULT NULL, `updated_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL, `updated_date` varchar(30) DEFAULT NULL,
  `issued_date` varchar(30) DEFAULT NULL, `cancelled_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live', PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_sales_invoice_no` (`company_id`, `invoice_no`), UNIQUE KEY `uq_sales_invoice_order` (`sales_order_id`),
  KEY `company_id` (`company_id`), KEY `customer_id` (`customer_id`), KEY `status` (`status`), KEY `invoice_date` (`invoice_date`), KEY `due_date` (`due_date`),
  CONSTRAINT `fk_sales_invoices_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_invoices_order` FOREIGN KEY (`sales_order_id`) REFERENCES `tbl_sales_orders` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_invoices_customer` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customers_master` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_invoices_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_invoices_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_sales_invoice_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT, `sales_invoice_id` int(11) NOT NULL,
  `source_sales_order_item_id` int(11) DEFAULT NULL, `product_service_id` int(11) DEFAULT NULL,
  `item_name` varchar(200) DEFAULT NULL, `description` varchar(255) DEFAULT NULL,
  `qty` decimal(12,2) NOT NULL DEFAULT '1.00', `price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(15,2) NOT NULL DEFAULT '0.00', `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `del_status` varchar(15) DEFAULT 'Live', PRIMARY KEY (`id`),
  UNIQUE KEY `uq_invoice_source_order_item` (`sales_invoice_id`, `source_sales_order_item_id`),
  KEY `sales_invoice_id` (`sales_invoice_id`), KEY `source_sales_order_item_id` (`source_sales_order_item_id`), KEY `product_service_id` (`product_service_id`),
  CONSTRAINT `fk_sales_invoice_items_invoice` FOREIGN KEY (`sales_invoice_id`) REFERENCES `tbl_sales_invoices` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_invoice_items_order_item` FOREIGN KEY (`source_sales_order_item_id`) REFERENCES `tbl_sales_order_items` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_invoice_items_product` FOREIGN KEY (`product_service_id`) REFERENCES `tbl_products_services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_sales_invoice_status_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT, `sales_invoice_id` int(11) NOT NULL,
  `old_status` varchar(30) DEFAULT NULL, `new_status` varchar(30) NOT NULL,
  `notes` varchar(255) DEFAULT NULL, `changed_by` int(11) DEFAULT NULL, `changed_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`), KEY `sales_invoice_id` (`sales_invoice_id`), KEY `changed_by` (`changed_by`),
  CONSTRAINT `fk_sales_invoice_history_invoice` FOREIGN KEY (`sales_invoice_id`) REFERENCES `tbl_sales_invoices` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_invoice_history_user` FOREIGN KEY (`changed_by`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_sales_invoice_payment_allocations` (
  `id` int(11) NOT NULL AUTO_INCREMENT, `sales_invoice_id` int(11) NOT NULL,
  `payment_reference` varchar(60) NOT NULL, `payment_date` varchar(20) NOT NULL,
  `amount` decimal(15,2) NOT NULL DEFAULT '0.00', `payment_method` varchar(50) DEFAULT NULL,
  `finance_transaction_id` int(11) DEFAULT NULL, `notes` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Posted' COMMENT 'Posted | Voided',
  `company_id` int(11) DEFAULT NULL, `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL, `del_status` varchar(15) DEFAULT 'Live', PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_payment_reference` (`company_id`, `payment_reference`), UNIQUE KEY `uq_invoice_finance_transaction` (`finance_transaction_id`),
  KEY `sales_invoice_id` (`sales_invoice_id`), KEY `company_id` (`company_id`),
  CONSTRAINT `fk_invoice_payments_invoice` FOREIGN KEY (`sales_invoice_id`) REFERENCES `tbl_sales_invoices` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_invoice_payments_finance` FOREIGN KEY (`finance_transaction_id`) REFERENCES `tbl_finance_transactions` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_invoice_payments_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_invoice_payments_user` FOREIGN KEY (`created_by`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
(461, 'sales_invoice', '', 'sales_invoice', 0, 16, 'Live'),
(462, '', 'view', 'view', 461, NULL, 'Live'),
(463, '', 'add', 'add', 461, NULL, 'Live'),
(464, '', 'update', 'update', 461, NULL, 'Live'),
(465, '', 'cancel', 'cancel', 461, NULL, 'Live'),
(466, 'payment', '', 'payment', 0, 17, 'Live'),
(467, '', 'view', 'view', 466, NULL, 'Live'),
(468, 'receivable', '', 'receivable', 0, 17, 'Live'),
(469, '', 'view', 'view', 468, NULL, 'Live'),
(470, 'aging', '', 'aging', 0, 17, 'Live'),
(471, '', 'view', 'view', 470, NULL, 'Live'),
(472, 'reminder', '', 'reminder', 0, 17, 'Live'),
(473, '', 'view', 'view', 472, NULL, 'Live'),
(474, '', 'update', 'update', 472, NULL, 'Live'),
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
-- ------------------------------------------------------------
-- Phase 4.8 - Training & Maintenance permission matrix (492-521)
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
(521, '', 'send', 'send', 519, NULL, 'Live'),

(522, 'maintenance_schedule', '', 'maintenance_schedule', 0, 20, 'Live'),
(523, '', 'view', 'view', 522, NULL, 'Live'),
(524, '', 'add', 'add', 522, NULL, 'Live'),
(525, '', 'update', 'update', 522, NULL, 'Live'),
(526, '', 'delete', 'delete', 522, NULL, 'Live');


-- Remove restaurant POS-only permissions from the final ERP schema.
DELETE FROM `tbl_access` WHERE `id` IN (64,65,66,73,74,75,76,77,78,79,80,81,82,83,84,85,86,87,88,89,90,91,92,93,94,95,96,97,98,99,100,101,102,103,104,105,123,124,125,126,127,128,159,160,161,162,163,164,165,166,167,168,177,178,197,198,199,200,203,204,205,206,207,208,209,210,211,212,213,214,215,216,217,218,219,220,221,222,223,224,225,226,227,228,229,230,231,232,233,234,235,236,237,238,239,240,241,242,243,265,266,267,268,269,270,271,272,273,274,275,276,277,278,279,280,281,282,283,284,304,305,306,314,315,325,326,327,328,329,332,333,339,346,347,352,353,354,355,356,357,362,363,364,365,366,367,368,369,370,371);

-- ------------------------------------------------------------
-- Phase 4.9 - Accounting Foundation (Chart of Accounts, Journal,
-- General Ledger, Trial Balance, P&L, Balance Sheet, Cash Flow,
-- Closing). Tables must exist before any accounting page is used.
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

-- Finance categories: account mapping (idempotent for upgrades)
SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_finance_categories' AND COLUMN_NAME = 'account_id');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_finance_categories` ADD COLUMN `account_id` int(11) DEFAULT NULL AFTER `type`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Accounting main module
INSERT IGNORE INTO `tbl_main_modules` (`id`, `name`) VALUES (21, 'accounting');

-- Accounting access rows (527-553)
INSERT IGNORE INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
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
(553, '', 'view', 'view', 552, NULL, 'Live');

-- Default Chart of Accounts per company (idempotent)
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

-- ============================================================
-- HNH PHASE 5.0 - PRODUCTS & SERVICES ENHANCEMENT
-- ============================================================
CREATE TABLE IF NOT EXISTS `tbl_product_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Active' COMMENT 'Active | Inactive',
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  KEY `status` (`status`),
  CONSTRAINT `fk_product_categories_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_product_brands` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Active' COMMENT 'Active | Inactive',
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  KEY `status` (`status`),
  CONSTRAINT `fk_product_brands_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_product_variants` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_service_id` int(11) NOT NULL,
  `variant_name` varchar(200) NOT NULL COMMENT 'e.g. Small, Medium, Large, Red, 1GB',
  `sku` varchar(50) DEFAULT NULL,
  `barcode` varchar(100) DEFAULT NULL,
  `price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `cost_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` varchar(20) NOT NULL DEFAULT 'Active' COMMENT 'Active | Inactive',
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `product_service_id` (`product_service_id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `fk_product_variants_product` FOREIGN KEY (`product_service_id`) REFERENCES `tbl_products_services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_product_variants_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_bundle_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bundle_id` int(11) NOT NULL COMMENT 'the bundle/package product id',
  `item_id` int(11) NOT NULL COMMENT 'component product id',
  `qty` decimal(15,2) NOT NULL DEFAULT '1.00',
  `company_id` int(11) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `bundle_id` (`bundle_id`),
  KEY `item_id` (`item_id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `fk_bundle_items_bundle` FOREIGN KEY (`bundle_id`) REFERENCES `tbl_products_services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_bundle_items_item` FOREIGN KEY (`item_id`) REFERENCES `tbl_products_services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_price_lists` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = default price list for this company',
  `status` varchar(20) NOT NULL DEFAULT 'Active' COMMENT 'Active | Inactive',
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  KEY `status` (`status`),
  CONSTRAINT `fk_price_lists_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_price_list_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `price_list_id` int(11) NOT NULL,
  `product_service_id` int(11) NOT NULL,
  `price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount_percent` decimal(5,2) NOT NULL DEFAULT '0.00',
  `company_id` int(11) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_price_list_product` (`price_list_id`, `product_service_id`),
  KEY `product_service_id` (`product_service_id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `fk_price_list_items_list` FOREIGN KEY (`price_list_id`) REFERENCES `tbl_price_lists` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_price_list_items_product` FOREIGN KEY (`product_service_id`) REFERENCES `tbl_products_services` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Main module 22 (product) + access matrix 554-568
INSERT INTO `tbl_main_modules` (`id`, `name`) VALUES (22, 'product')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT IGNORE INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
(554, 'product_category', '', 'product_category', 0, 22, 'Live'),
(555, '', 'view', 'view', 554, NULL, 'Live'),
(556, '', 'add', 'add', 554, NULL, 'Live'),
(557, '', 'update', 'update', 554, NULL, 'Live'),
(558, '', 'delete', 'delete', 554, NULL, 'Live'),
(559, 'product_brand', '', 'product_brand', 0, 22, 'Live'),
(560, '', 'view', 'view', 559, NULL, 'Live'),
(561, '', 'add', 'add', 559, NULL, 'Live'),
(562, '', 'update', 'update', 559, NULL, 'Live'),
(563, '', 'delete', 'delete', 559, NULL, 'Live'),
(564, 'price_list', '', 'price_list', 0, 22, 'Live'),
(565, '', 'view', 'view', 564, NULL, 'Live'),
(566, '', 'add', 'add', 564, NULL, 'Live'),
(567, '', 'update', 'update', 564, NULL, 'Live'),
(568, '', 'delete', 'delete', 564, NULL, 'Live');
