-- ============================================================
-- HNH ENTERPRISE - SALES ORDER PHASE 4.4 MIGRATION
-- ------------------------------------------------------------
-- Run this on existing installations before enabling Phase 4.4.
-- The migration is idempotent and non-destructive.
--
-- Sales Orders are continuation documents. A Sales Order can only
-- originate from one approved Quotation, and one Quotation can only
-- produce one Sales Order.
-- ============================================================

INSERT IGNORE INTO `tbl_main_modules` (`id`, `name`) VALUES (16, 'sales');

-- Monthly, company-scoped sequence. The application locks one row while
-- reserving a number, preventing duplicate SO numbers under concurrency.
CREATE TABLE IF NOT EXISTS `tbl_sales_order_sequences` (
  `company_id` int(11) NOT NULL,
  `period` char(6) NOT NULL COMMENT 'YYYYMM',
  `last_number` int(11) NOT NULL DEFAULT '0',
  `updated_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`company_id`, `period`),
  CONSTRAINT `fk_so_sequences_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_sales_orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sales_order_no` varchar(40) NOT NULL,
  `sales_order_date` varchar(30) DEFAULT NULL,
  `quotation_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `customer_pic` varchar(150) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Draft' COMMENT 'Draft | Confirmed | In Progress | Completed | Cancelled',
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `ppn_percent` decimal(5,2) NOT NULL DEFAULT '0.00' COMMENT 'PPN placeholder (percent)',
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
  KEY `company_id` (`company_id`),
  KEY `customer_id` (`customer_id`),
  KEY `status` (`status`),
  KEY `sales_order_date` (`sales_order_date`),
  KEY `internal_pic_id` (`internal_pic_id`),
  CONSTRAINT `fk_sales_orders_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_orders_quotation` FOREIGN KEY (`quotation_id`) REFERENCES `tbl_quotations` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_orders_customer` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customers_master` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_orders_internal_pic` FOREIGN KEY (`internal_pic_id`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_sales_order_items` (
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
  KEY `sales_order_id` (`sales_order_id`),
  KEY `source_quotation_item_id` (`source_quotation_item_id`),
  KEY `product_service_id` (`product_service_id`),
  CONSTRAINT `fk_sales_order_items_order` FOREIGN KEY (`sales_order_id`) REFERENCES `tbl_sales_orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_order_items_quote_item` FOREIGN KEY (`source_quotation_item_id`) REFERENCES `tbl_quotation_items` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_order_items_product` FOREIGN KEY (`product_service_id`) REFERENCES `tbl_products_services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_sales_order_status_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sales_order_id` int(11) NOT NULL,
  `old_status` varchar(20) DEFAULT NULL,
  `new_status` varchar(20) NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `changed_by` int(11) DEFAULT NULL,
  `changed_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_order_id` (`sales_order_id`),
  KEY `changed_by` (`changed_by`),
  CONSTRAINT `fk_so_history_order` FOREIGN KEY (`sales_order_id`) REFERENCES `tbl_sales_orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_so_history_user` FOREIGN KEY (`changed_by`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sales Order access under the existing Sales main module.
INSERT IGNORE INTO `tbl_access` (`id`, `module_name`, `function_name`, `label_name`, `parent_id`, `main_module_id`, `del_status`) VALUES
(456, 'sales_order', '', 'sales_order', 0, 16, 'Live'),
(457, '', 'view', 'view', 456, NULL, 'Live'),
(458, '', 'add', 'add', 456, NULL, 'Live'),
(459, '', 'update', 'update', 456, NULL, 'Live'),
(460, '', 'delete', 'delete', 456, NULL, 'Live');

