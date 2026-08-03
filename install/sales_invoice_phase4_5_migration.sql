-- HNH Enterprise ERP
-- Phase 4.5 - Sales Invoice
-- Safe to run repeatedly on installations that already include Phase 4.4.

CREATE TABLE IF NOT EXISTS `tbl_sales_invoice_sequences` (
  `company_id` int(11) NOT NULL,
  `period` char(6) NOT NULL,
  `last_number` int(11) NOT NULL DEFAULT '0',
  `updated_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`company_id`, `period`),
  CONSTRAINT `fk_si_sequences_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_sales_invoices` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `invoice_no` varchar(40) NOT NULL,
  `invoice_date` varchar(20) NOT NULL,
  `due_date` varchar(20) DEFAULT NULL,
  `sales_order_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Draft' COMMENT 'Draft | Unpaid | Partially Paid | Paid | Cancelled',
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `ppn_percent` decimal(5,2) NOT NULL DEFAULT '0.00',
  `tax_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `shipping_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `grand_total` decimal(15,2) NOT NULL DEFAULT '0.00',
  `paid_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `balance_due` decimal(15,2) NOT NULL DEFAULT '0.00',
  `billing_name` varchar(200) DEFAULT NULL,
  `billing_contact` varchar(150) DEFAULT NULL,
  `billing_phone` varchar(50) DEFAULT NULL,
  `billing_email` varchar(120) DEFAULT NULL,
  `billing_address` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `issued_date` varchar(30) DEFAULT NULL,
  `cancelled_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_sales_invoice_no` (`company_id`, `invoice_no`),
  UNIQUE KEY `uq_sales_invoice_order` (`sales_order_id`),
  KEY `company_id` (`company_id`),
  KEY `customer_id` (`customer_id`),
  KEY `status` (`status`),
  KEY `invoice_date` (`invoice_date`),
  KEY `due_date` (`due_date`),
  CONSTRAINT `fk_sales_invoices_company` FOREIGN KEY (`company_id`) REFERENCES `tbl_companies` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_invoices_order` FOREIGN KEY (`sales_order_id`) REFERENCES `tbl_sales_orders` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_invoices_customer` FOREIGN KEY (`customer_id`) REFERENCES `tbl_customers_master` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_invoices_created_by` FOREIGN KEY (`created_by`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_invoices_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_sales_invoice_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sales_invoice_id` int(11) NOT NULL,
  `source_sales_order_item_id` int(11) DEFAULT NULL,
  `product_service_id` int(11) DEFAULT NULL,
  `item_name` varchar(200) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `qty` decimal(12,2) NOT NULL DEFAULT '1.00',
  `price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_invoice_source_order_item` (`sales_invoice_id`, `source_sales_order_item_id`),
  KEY `sales_invoice_id` (`sales_invoice_id`),
  KEY `source_sales_order_item_id` (`source_sales_order_item_id`),
  KEY `product_service_id` (`product_service_id`),
  CONSTRAINT `fk_sales_invoice_items_invoice` FOREIGN KEY (`sales_invoice_id`) REFERENCES `tbl_sales_invoices` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_invoice_items_order_item` FOREIGN KEY (`source_sales_order_item_id`) REFERENCES `tbl_sales_order_items` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_invoice_items_product` FOREIGN KEY (`product_service_id`) REFERENCES `tbl_products_services` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tbl_sales_invoice_status_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sales_invoice_id` int(11) NOT NULL,
  `old_status` varchar(30) DEFAULT NULL,
  `new_status` varchar(30) NOT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `changed_by` int(11) DEFAULT NULL,
  `changed_date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_invoice_id` (`sales_invoice_id`),
  KEY `changed_by` (`changed_by`),
  CONSTRAINT `fk_sales_invoice_history_invoice` FOREIGN KEY (`sales_invoice_id`) REFERENCES `tbl_sales_invoices` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sales_invoice_history_user` FOREIGN KEY (`changed_by`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Payment contract for Phase 4.6. A posted allocation can point to the cash
-- ledger row created in tbl_finance_transactions without treating invoice
-- issuance itself as cash income.
CREATE TABLE IF NOT EXISTS `tbl_sales_invoice_payment_allocations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sales_invoice_id` int(11) NOT NULL,
  `payment_reference` varchar(60) NOT NULL,
  `payment_date` varchar(20) NOT NULL,
  `amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `payment_method` varchar(50) DEFAULT NULL,
  `finance_transaction_id` int(11) DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Posted' COMMENT 'Posted | Voided',
  `company_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_date` varchar(30) DEFAULT NULL,
  `del_status` varchar(15) DEFAULT 'Live',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_company_payment_reference` (`company_id`, `payment_reference`),
  UNIQUE KEY `uq_invoice_finance_transaction` (`finance_transaction_id`),
  KEY `sales_invoice_id` (`sales_invoice_id`),
  KEY `company_id` (`company_id`),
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
(465, '', 'cancel', 'cancel', 461, NULL, 'Live');
