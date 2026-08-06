-- ============================================================
-- HNH ENTERPRISE - PHASE 6.3 FINAL UI POLISH
-- MASTER PRODUCTS & SERVICES SEED (SEE POS PACKAGES)
-- ------------------------------------------------------------
-- Menyediakan Master Products & Services resmi SeePOS:
--
--   BULANAN:
--     SeePOS Basic Bulanan       (SEEPOS-BASIC-M)
--     SeePOS Premium Bulanan     (SEEPOS-PREMIUM-M)
--     SeePOS Enterprise Bulanan  (SEEPOS-ENT-M)
--   LIFETIME:
--     SeePOS Basic Lifetime      (SEEPOS-BASIC-L)
--     SeePOS Premium Lifetime    (SEEPOS-PREMIUM-L)
--     SeePOS Enterprise Lifetime (SEEPOS-ENT-L)
--
-- Dilengkapi seluruh atribut:
--   nama (name), tipe (type), kategori (category_id), harga (price),
--   deskripsi (description), benefit (benefits), status (status).
--
-- BONUS "Aplikasi Absensi AI" HANYA ada pada:
--   - SeePOS Premium Lifetime
--   - SeePOS Enterprise Lifetime
--
-- Aturan:
--   * TIDAK mengubah struktur/schema database (tidak ada ALTER/CREATE).
--   * Hanya memakai struktur tabel yang sudah ada.
--   * Idempotent: memakai UNIQUE (company_id, sku) dengan
--     ON DUPLICATE KEY UPDATE sehingga aman dijalankan berulang.
--   * ON DUPLICATE KEY UPDATE hanya menyegarkan updated_date (tidak
--     menimpa edit manual pada paket yang sudah ada).
--   * Menandai placeholder SeePOS lama (tanpa SKU) sebagai Deleted agar
--     master tetap bersih: "SeePOS Lifetime" & "SeePOS bulanan".
--   * company_id = 1 (perusahaan utama HNH Enterprise).
-- ============================================================

SET @company_id := 1;
SET @user_id   := 1;
SET @now       := DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i:%s');

-- ------------------------------------------------------------
-- 0. Kategori paket SeePOS (dibuat bila belum ada)
-- ------------------------------------------------------------
INSERT INTO `tbl_product_categories`
(`name`, `description`, `status`, `company_id`, `created_by`, `created_date`, `updated_date`, `del_status`)
SELECT
 'Paket SeePOS',
 'Paket langganan resmi SeePOS (Bulanan & Lifetime).',
 'Active',
 @company_id, @user_id, @now, @now, 'Live'
WHERE NOT EXISTS (
    SELECT 1 FROM `tbl_product_categories`
    WHERE `company_id` = @company_id AND `name` = 'Paket SeePOS' AND `del_status` = 'Live'
);

SET @category_id := (
    SELECT `id` FROM `tbl_product_categories`
    WHERE `company_id` = @company_id AND `name` = 'Paket SeePOS' AND `del_status` = 'Live'
    ORDER BY `id` LIMIT 1
);

-- ------------------------------------------------------------
-- 0b. Placeholder SeePOS lama (tanpa SKU/harga) diganti master baru
-- ------------------------------------------------------------
UPDATE `tbl_products_services`
SET `del_status` = 'Deleted', `updated_date` = @now
WHERE `company_id` = @company_id
  AND `name` IN ('SeePOS Lifetime', 'SeePOS bulanan')
  AND `sku` IS NULL;

-- ------------------------------------------------------------
-- 1. SeePOS Basic Bulanan
-- ------------------------------------------------------------
INSERT INTO `tbl_products_services`
(`company_id`, `name`, `type`, `category_id`, `sku`, `barcode`, `price`, `cost_price`,
 `margin_percent`, `tax_percent`, `discount_percent`, `benefits`, `deliverables`,
 `warranty_period`, `sla_response_hours`, `sla_resolution_hours`, `is_bundle`,
 `description`, `status`, `created_by`, `added_date`, `updated_date`, `del_status`)
VALUES
(@company_id, 'SeePOS Basic Bulanan', 'SERVICE', @category_id, 'SEEPOS-BASIC-M', NULL, 500000.00, 0.00,
 0.00, 0.00, 0.00,
 CONCAT_WS(CHAR(10),
  '• Akses SeePOS: manajemen penjualan, produk & stok dasar',
  '• Hingga 5 pengguna aktif',
  '• Laporan penjualan harian & bulanan',
  '• Data tersimpan aman & terenkripsi'),
 CONCAT_WS(CHAR(10),
  '✔ Support via WhatsApp & Email (1x24 jam)',
  '✔ Training dasar 1 sesi (online)',
  '✔ Maintenance bulanan',
  '✔ Backup data otomatis harian',
  '✔ Update sistem selama berlangganan'),
 'Masa langganan', 24, 72, 0,
 'Paket dasar SeePOS — berlangganan bulanan.',
 'Active', @user_id, @now, @now, 'Live')
ON DUPLICATE KEY UPDATE `updated_date` = VALUES(`updated_date`);

-- ------------------------------------------------------------
-- 2. SeePOS Premium Bulanan
-- ------------------------------------------------------------
INSERT INTO `tbl_products_services`
(`company_id`, `name`, `type`, `category_id`, `sku`, `barcode`, `price`, `cost_price`,
 `margin_percent`, `tax_percent`, `discount_percent`, `benefits`, `deliverables`,
 `warranty_period`, `sla_response_hours`, `sla_resolution_hours`, `is_bundle`,
 `description`, `status`, `created_by`, `added_date`, `updated_date`, `del_status`)
VALUES
(@company_id, 'SeePOS Premium Bulanan', 'SERVICE', @category_id, 'SEEPOS-PREMIUM-M', NULL, 950000.00, 0.00,
 0.00, 0.00, 0.00,
 CONCAT_WS(CHAR(10),
  '• Semua fitur SeePOS Basic Bulanan',
  '• Hingga 20 pengguna aktif & multi-outlet',
  '• Laporan keuangan & analitik lengkap',
  '• Integrasi pembayaran & faktur',
  '• Prioritas penanganan data'),
 CONCAT_WS(CHAR(10),
  '✔ Support prioritas via WhatsApp, Email & Telepon',
  '✔ Training 3 sesi (online/offline)',
  '✔ Maintenance berkala',
  '✔ Backup data otomatis harian',
  '✔ Update sistem selama berlangganan'),
 'Masa langganan', 8, 24, 0,
 'Paket premium SeePOS — berlangganan bulanan.',
 'Active', @user_id, @now, @now, 'Live')
ON DUPLICATE KEY UPDATE `updated_date` = VALUES(`updated_date`);

-- ------------------------------------------------------------
-- 3. SeePOS Enterprise Bulanan
-- ------------------------------------------------------------
INSERT INTO `tbl_products_services`
(`company_id`, `name`, `type`, `category_id`, `sku`, `barcode`, `price`, `cost_price`,
 `margin_percent`, `tax_percent`, `discount_percent`, `benefits`, `deliverables`,
 `warranty_period`, `sla_response_hours`, `sla_resolution_hours`, `is_bundle`,
 `description`, `status`, `created_by`, `added_date`, `updated_date`, `del_status`)
VALUES
(@company_id, 'SeePOS Enterprise Bulanan', 'SERVICE', @category_id, 'SEEPOS-ENT-M', NULL, 1950000.00, 0.00,
 0.00, 0.00, 0.00,
 CONCAT_WS(CHAR(10),
  '• Semua fitur SeePOS Premium Bulanan',
  '• Pengguna aktif tanpa batas',
  '• Multi-perusahaan / multi-cabang',
  '• Kustomisasi modul & laporan',
  '• Manajer akun khusus (Account Manager)'),
 CONCAT_WS(CHAR(10),
  '✔ Support 24/7 prioritas tertinggi',
  '✔ Training unlimited (online/offline)',
  '✔ Maintenance preventif terjadwal',
  '✔ Backup data otomatis harian + DR',
  '✔ Update sistem & fitur baru selama berlangganan'),
 'Masa langganan', 4, 12, 0,
 'Paket enterprise SeePOS — berlangganan bulanan.',
 'Active', @user_id, @now, @now, 'Live')
ON DUPLICATE KEY UPDATE `updated_date` = VALUES(`updated_date`);

-- ------------------------------------------------------------
-- 4. SeePOS Basic Lifetime
-- ------------------------------------------------------------
INSERT INTO `tbl_products_services`
(`company_id`, `name`, `type`, `category_id`, `sku`, `barcode`, `price`, `cost_price`,
 `margin_percent`, `tax_percent`, `discount_percent`, `benefits`, `deliverables`,
 `warranty_period`, `sla_response_hours`, `sla_resolution_hours`, `is_bundle`,
 `description`, `status`, `created_by`, `added_date`, `updated_date`, `del_status`)
VALUES
(@company_id, 'SeePOS Basic Lifetime', 'SERVICE', @category_id, 'SEEPOS-BASIC-L', NULL, 5000000.00, 0.00,
 0.00, 0.00, 0.00,
 CONCAT_WS(CHAR(10),
  '• Semua fitur SeePOS Basic Bulanan',
  '• Lisensi seumur hidup (tanpa biaya bulanan)',
  '• Hingga 5 pengguna aktif',
  '• Hak pakai tanpa batas waktu'),
 CONCAT_WS(CHAR(10),
  '✔ Support via WhatsApp & Email (1x24 jam) — 1 tahun pertama',
  '✔ Training dasar 1 sesi (online)',
  '✔ Maintenance tahun pertama',
  '✔ Backup data otomatis harian',
  '✔ Update sistem seumur hidup'),
 'Seumur hidup', 24, 72, 0,
 'Paket dasar SeePOS — lisensi seumur hidup.',
 'Active', @user_id, @now, @now, 'Live')
ON DUPLICATE KEY UPDATE `updated_date` = VALUES(`updated_date`);

-- ------------------------------------------------------------
-- 5. SeePOS Premium Lifetime  (BONUS: Aplikasi Absensi AI)
-- ------------------------------------------------------------
INSERT INTO `tbl_products_services`
(`company_id`, `name`, `type`, `category_id`, `sku`, `barcode`, `price`, `cost_price`,
 `margin_percent`, `tax_percent`, `discount_percent`, `benefits`, `deliverables`,
 `warranty_period`, `sla_response_hours`, `sla_resolution_hours`, `is_bundle`,
 `description`, `status`, `created_by`, `added_date`, `updated_date`, `del_status`)
VALUES
(@company_id, 'SeePOS Premium Lifetime', 'SERVICE', @category_id, 'SEEPOS-PREMIUM-L', NULL, 9500000.00, 0.00,
 0.00, 0.00, 0.00,
 CONCAT_WS(CHAR(10),
  '• Semua fitur SeePOS Premium Bulanan',
  '• Lisensi seumur hidup (tanpa biaya bulanan)',
  '• Hingga 20 pengguna aktif',
  '• Hak pakai tanpa batas waktu',
  '• BONUS: ✔ Aplikasi Absensi AI'),
 CONCAT_WS(CHAR(10),
  '✔ Support prioritas — 1 tahun pertama (bisa diperpanjang)',
  '✔ Training 3 sesi (online/offline)',
  '✔ Maintenance tahun pertama',
  '✔ Backup data otomatis harian',
  '✔ Update sistem seumur hidup',
  '✔ Bonus Aplikasi Absensi AI (1 lisensi)'),
 'Seumur hidup', 8, 24, 0,
 'Paket premium SeePOS — lisensi seumur hidup, bonus Aplikasi Absensi AI.',
 'Active', @user_id, @now, @now, 'Live')
ON DUPLICATE KEY UPDATE `updated_date` = VALUES(`updated_date`);

-- ------------------------------------------------------------
-- 6. SeePOS Enterprise Lifetime  (BONUS: Aplikasi Absensi AI)
-- ------------------------------------------------------------
INSERT INTO `tbl_products_services`
(`company_id`, `name`, `type`, `category_id`, `sku`, `barcode`, `price`, `cost_price`,
 `margin_percent`, `tax_percent`, `discount_percent`, `benefits`, `deliverables`,
 `warranty_period`, `sla_response_hours`, `sla_resolution_hours`, `is_bundle`,
 `description`, `status`, `created_by`, `added_date`, `updated_date`, `del_status`)
VALUES
(@company_id, 'SeePOS Enterprise Lifetime', 'SERVICE', @category_id, 'SEEPOS-ENT-L', NULL, 19500000.00, 0.00,
 0.00, 0.00, 0.00,
 CONCAT_WS(CHAR(10),
  '• Semua fitur SeePOS Enterprise Bulanan',
  '• Lisensi seumur hidup (tanpa biaya bulanan)',
  '• Pengguna aktif tanpa batas',
  '• Multi-perusahaan / multi-cabang',
  '• Kustomisasi modul & laporan',
  '• BONUS: ✔ Aplikasi Absensi AI'),
 CONCAT_WS(CHAR(10),
  '✔ Support 24/7 prioritas tertinggi — 1 tahun pertama',
  '✔ Training unlimited (online/offline)',
  '✔ Maintenance preventif tahun pertama',
  '✔ Backup data otomatis harian + DR',
  '✔ Update sistem & fitur baru seumur hidup',
  '✔ Bonus Aplikasi Absensi AI (lisensi unlimited)'),
 'Seumur hidup', 4, 12, 0,
 'Paket enterprise SeePOS — lisensi seumur hidup, bonus Aplikasi Absensi AI.',
 'Active', @user_id, @now, @now, 'Live')
ON DUPLICATE KEY UPDATE `updated_date` = VALUES(`updated_date`);

-- ============================================================
-- VERIFIKASI (opsional): hasil seed
--   SELECT ps.id, ps.name, ps.type, pc.name AS kategori, ps.price,
--          ps.status, ps.benefits FROM tbl_products_services ps
--   LEFT JOIN tbl_product_categories pc ON pc.id = ps.category_id
--   WHERE ps.company_id = @company_id AND ps.sku LIKE 'SEEPOS-%' ORDER BY ps.id;
-- ============================================================
