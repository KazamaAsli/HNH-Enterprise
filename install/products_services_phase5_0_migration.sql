-- ============================================================
-- HNH ENTERPRISE - PHASE 5.0 PRODUCTS & SERVICES ENHANCEMENT
-- ------------------------------------------------------------
-- Run this on existing installations to enrich the Products &
-- Services module (the core of the ERP). Idempotent and
-- non-destructive (MySQL 8.0).
--
-- Scope:
--   1. tbl_product_categories  - product/service category master (NEW)
--   2. tbl_product_brands      - product/service brand master (NEW)
--   3. tbl_products_services   - enrich: category, brand, unit, SKU,
--                                barcode, pricing, tax, discount,
--                                margin, benefits, deliverables,
--                                warranty, SLA, bundle flag
--   4. tbl_product_variants    - SKU/barcode/price variants (NEW)
--   5. tbl_bundle_items        - bundle/package components (NEW)
--   6. tbl_price_lists         - price list master (NEW)
--   7. tbl_price_list_items    - price list lines (NEW)
--   8. tbl_units               - add status + timestamps (compat)
--   9. tbl_access (554-568)    - product permission matrix
--  10. tbl_main_modules (22)   - product main module
-- ============================================================

-- ------------------------------------------------------------
-- 1. Product Categories
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- 2. Product Brands
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- 3. Enrich tbl_products_services
-- ------------------------------------------------------------
SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'category_id');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `category_id` int(11) DEFAULT NULL AFTER `type`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'brand_id');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `brand_id` int(11) DEFAULT NULL AFTER `category_id`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'unit_id');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `unit_id` int(11) DEFAULT NULL AFTER `brand_id`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'sku');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `sku` varchar(50) DEFAULT NULL AFTER `unit_id`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'barcode');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `barcode` varchar(100) DEFAULT NULL AFTER `sku`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'price');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `price` decimal(15,2) NOT NULL DEFAULT ''0.00'' AFTER `barcode`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'cost_price');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `cost_price` decimal(15,2) NOT NULL DEFAULT ''0.00'' AFTER `price`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'margin_percent');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `margin_percent` decimal(5,2) NOT NULL DEFAULT ''0.00'' AFTER `cost_price`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'tax_percent');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `tax_percent` decimal(5,2) NOT NULL DEFAULT ''0.00'' AFTER `margin_percent`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'discount_percent');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `discount_percent` decimal(5,2) NOT NULL DEFAULT ''0.00'' AFTER `tax_percent`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'benefits');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `benefits` text DEFAULT NULL AFTER `discount_percent`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'deliverables');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `deliverables` text DEFAULT NULL AFTER `benefits`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'warranty_period');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `warranty_period` varchar(50) DEFAULT NULL AFTER `deliverables`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'sla_response_hours');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `sla_response_hours` int(11) DEFAULT NULL AFTER `warranty_period`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'sla_resolution_hours');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `sla_resolution_hours` int(11) DEFAULT NULL AFTER `sla_response_hours`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'is_bundle');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `is_bundle` tinyint(1) NOT NULL DEFAULT ''0'' COMMENT ''1 = bundle/package with components'' AFTER `sla_resolution_hours`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'created_by');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `created_by` int(11) DEFAULT NULL AFTER `del_status`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND COLUMN_NAME = 'updated_date');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_products_services` ADD COLUMN `updated_date` varchar(30) DEFAULT NULL AFTER `created_by`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Indexes for the new columns (idempotent)
SET @has := (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND INDEX_NAME = 'category_id');
SET @sql := IF(@has = 0, 'ALTER TABLE `tbl_products_services` ADD KEY `category_id` (`category_id`)', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND INDEX_NAME = 'brand_id');
SET @sql := IF(@has = 0, 'ALTER TABLE `tbl_products_services` ADD KEY `brand_id` (`brand_id`)', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND INDEX_NAME = 'unit_id');
SET @sql := IF(@has = 0, 'ALTER TABLE `tbl_products_services` ADD KEY `unit_id` (`unit_id`)', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Unique SKU per company (NULL/empty allowed for multiple rows)
SET @has := (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_products_services' AND INDEX_NAME = 'uq_company_sku');
SET @sql := IF(@has = 0, 'ALTER TABLE `tbl_products_services` ADD UNIQUE KEY `uq_company_sku` (`company_id`, `sku`)', 'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- ------------------------------------------------------------
-- 4. Product Variants
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- 5. Bundle / Package components
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- 6. Price Lists
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- 7. Price List lines
-- ------------------------------------------------------------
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

-- ------------------------------------------------------------
-- 8. Units: status + timestamps (compat with legacy tbl_units)
-- ------------------------------------------------------------
SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_units' AND COLUMN_NAME = 'status');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_units` ADD COLUMN `status` varchar(20) NOT NULL DEFAULT ''Active'' AFTER `description`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_units' AND COLUMN_NAME = 'created_date');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_units` ADD COLUMN `created_date` varchar(30) DEFAULT NULL AFTER `status`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_units' AND COLUMN_NAME = 'updated_date');
SET @sql := IF(@has = 0,
  'ALTER TABLE `tbl_units` ADD COLUMN `updated_date` varchar(30) DEFAULT NULL AFTER `created_date`',
  'SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Widen unit_name to 20 chars (idempotent; matches form validation)
SET @sql := 'ALTER TABLE `tbl_units` MODIFY `unit_name` varchar(20) DEFAULT NULL';
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- ------------------------------------------------------------
-- 9. Main module 22 (product)
-- ------------------------------------------------------------
INSERT INTO `tbl_main_modules` (`id`, `name`) VALUES (22, 'product')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- ------------------------------------------------------------
-- 10. Access matrix 554-568
-- ------------------------------------------------------------
-- Unit access matrix (legacy ids 212-216; some installs are missing them).
-- On legacy installs these rows may exist as 'ingredient_units' (main module 9,
-- a POS leftover): the UPSERT below intentionally reparents them to module 22.
-- Safe on fresh installs because tbl_access has no FK on main_module_id.
INSERT INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
(212, 'unit', '', 'unit', 0, 22, 'Live'),
(213, '', 'add', 'add', 212, NULL, 'Live'),
(214, '', 'update', 'update', 212, NULL, 'Live'),
(215, '', 'view', 'view', 212, NULL, 'Live'),
(216, '', 'delete', 'delete', 212, NULL, 'Live')
ON DUPLICATE KEY UPDATE `module_name` = VALUES(`module_name`), `main_module_id` = VALUES(`main_module_id`);

INSERT INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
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
(568, '', 'delete', 'delete', 564, NULL, 'Live')
ON DUPLICATE KEY UPDATE `module_name` = VALUES(`module_name`);
