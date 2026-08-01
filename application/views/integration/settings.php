<?php
$is_override = function ($key) use ($environment_overrides) {
    return !empty($environment_overrides[$key]);
};
$disabled = function ($key) use ($is_override) {
    return $is_override($key) ? ' disabled' : '';
};
$override_badge = function ($key) use ($is_override) {
    return $is_override($key)
        ? ' <span class="badge bg-warning text-dark">Dikelola server</span>'
        : '';
};
$midtrans_ready = !empty($midtrans['enabled'])
    && !empty($midtrans['company_id'])
    && !empty($midtrans['server_key'])
    && !empty($midtrans['client_key']);
$jurnal_ready = !empty($jurnal['enabled'])
    && !empty($jurnal['company_id'])
    && !empty($jurnal['client_id'])
    && !empty($jurnal['client_secret']);
$jurnal_environment = strpos((string) $jurnal['base_url'], 'sandbox') !== false
    ? 'sandbox'
    : 'production';
$jurnal_entity_labels = array(
    'sale' => 'Penjualan',
    'purchase' => 'Pembelian',
    'expense' => 'Expense',
    'supplier_payment' => 'Pembayaran supplier',
    'customer_due_receive' => 'Penerimaan piutang',
    'waste' => 'Waste',
    'inventory_adjustment' => 'Adjustment stok',
    'production' => 'Produksi',
    'sale_refund' => 'Refund penjualan',
    'purchase_void' => 'Reversal pembelian',
    'expense_void' => 'Reversal expense',
    'supplier_payment_void' => 'Reversal pembayaran supplier',
    'customer_due_receive_void' => 'Reversal penerimaan piutang',
    'waste_void' => 'Reversal waste',
    'inventory_adjustment_void' => 'Reversal adjustment stok',
    'production_void' => 'Reversal produksi',
);
$jurnal_queue_totals = array(
    'pending' => 0,
    'processing' => 0,
    'error' => 0,
    'synced' => 0,
    'manual_review' => 0,
    'skipped' => 0,
);
foreach ((array) $jurnal_queue_summary as $queue_statuses) {
    foreach ($jurnal_queue_totals as $queue_status => $queue_total) {
        $jurnal_queue_totals[$queue_status] += (int) (
            isset($queue_statuses[$queue_status]) ? $queue_statuses[$queue_status] : 0
        );
    }
}
?>

<section class="main-content-wrapper integration-settings-page">
    <header class="integration-hero">
        <div class="integration-hero-copy">
            <span class="integration-eyebrow">
                <i class="fa fa-link" aria-hidden="true"></i>
                Pusat Integrasi
            </span>
            <h1>Midtrans &amp; Mekari Jurnal</h1>
            <p>
                Kelola pembayaran online dan sinkronisasi akuntansi dari satu workspace.
                Kredensial rahasia tetap terlindungi dan tidak pernah ditampilkan kembali.
            </p>
        </div>
        <div class="integration-status-grid" aria-label="Status integrasi">
            <div class="integration-status-card">
                <span class="integration-status-icon" aria-hidden="true">
                    <i class="fa fa-credit-card"></i>
                </span>
                <span class="integration-status-copy">
                    <strong>Midtrans Snap</strong>
                    <span><?php echo !empty($midtrans['is_production']) ? 'Production' : 'Sandbox'; ?></span>
                </span>
                <span class="integration-status-pill <?php echo $midtrans_ready ? 'is-ready' : ''; ?>">
                    <?php echo $midtrans_ready ? 'Siap' : 'Perlu setup'; ?>
                </span>
            </div>
            <div class="integration-status-card">
                <span class="integration-status-icon" aria-hidden="true">
                    <i class="fa fa-book"></i>
                </span>
                <span class="integration-status-copy">
                    <strong>Mekari Jurnal</strong>
                    <span><?php echo ucfirst($jurnal_environment); ?></span>
                </span>
                <span class="integration-status-pill <?php echo $jurnal_ready ? 'is-ready' : ''; ?>">
                    <?php echo $jurnal_ready ? 'Siap' : 'Perlu setup'; ?>
                </span>
            </div>
        </div>
    </header>

    <nav class="integration-anchor-nav" aria-label="Navigasi pengaturan integrasi">
        <a href="#midtrans-settings"><i class="fa fa-credit-card" aria-hidden="true"></i> Midtrans</a>
        <a href="#jurnal-settings"><i class="fa fa-book" aria-hidden="true"></i> Jurnal</a>
        <a href="#jurnal-queue"><i class="fa fa-list-check" aria-hidden="true"></i> Antrean</a>
        <a href="#connection-test"><i class="fa fa-plug" aria-hidden="true"></i> Tes koneksi</a>
    </nav>

    <?php if ($message = $this->session->flashdata('integration_success')): ?>
        <section class="alert-wrapper">
            <div class="alert alert-success alert-dismissible fade show">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <div class="alert-body">
                    <p><i class="fa fa-check me-2"></i><?php echo escape_output($message); ?></p>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($message = $this->session->flashdata('integration_error')): ?>
        <section class="alert-wrapper">
            <div class="alert alert-danger alert-dismissible fade show">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <div class="alert-body">
                    <p><i class="fa fa-triangle-exclamation me-2"></i><?php echo escape_output($message); ?></p>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($test_result)): ?>
        <section class="alert-wrapper">
            <div class="alert <?php echo !empty($test_result['success']) ? 'alert-success' : 'alert-danger'; ?> alert-dismissible fade show">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <div class="alert-body">
                    <p>
                        <strong><?php echo escape_output($test_result['provider']); ?>:</strong>
                        <?php echo escape_output($test_result['message']); ?>
                        <?php if (!empty($test_result['http_code'])): ?>
                            <span class="badge bg-secondary ms-1">
                                HTTP <?php echo (int) $test_result['http_code']; ?>
                            </span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <div class="alert alert-info">
        <i class="fa fa-shield-halved me-2"></i>
        Halaman ini hanya tersedia untuk Admin. Secret tidak pernah ditampilkan kembali;
        kosongkan kolom secret untuk mempertahankan nilai yang sudah tersimpan.
    </div>

    <?php if (!empty($environment_overrides)): ?>
        <div class="alert alert-warning">
            Field dengan label <strong>Dikelola server</strong> berasal dari environment web server.
            Nilainya tidak dapat diubah dari halaman ini.
        </div>
    <?php endif; ?>

    <?php if (!$env_file_writable): ?>
        <div class="alert alert-danger">
            File konfigurasi tidak dapat ditulis oleh web server. Perbaiki permission
            <code>application/config/integrations.env</code> atau folder konfigurasinya.
        </div>
    <?php endif; ?>

    <?php echo form_open(base_url('integration/settings'), array('autocomplete' => 'off')); ?>
        <input type="hidden" name="integration_token" value="<?php echo escape_output($form_token); ?>">

        <div class="box-wrapper integration-card" id="midtrans-settings">
            <div class="table-box">
                <div class="box-header d-flex justify-content-between align-items-center">
                    <div class="integration-provider-heading">
                        <span class="integration-provider-icon" aria-hidden="true">
                            <i class="fa fa-credit-card"></i>
                        </span>
                        <div class="integration-provider-title">
                            <h2>Midtrans Snap</h2>
                            <p>Payment gateway untuk transaksi online pelanggan.</p>
                        </div>
                    </div>
                    <span class="badge <?php echo $midtrans_ready ? 'bg-success' : 'bg-secondary'; ?>">
                        <?php echo $midtrans_ready ? 'Siap' : 'Belum siap'; ?>
                    </span>
                </div>
                <div class="body-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="integration-section-heading">
                                <i class="fa fa-sliders" aria-hidden="true"></i>
                                <div>
                                    <h5>Status dan lingkungan</h5>
                                    <p>Aktifkan layanan, pilih mode transaksi, dan pastikan Company ID sesuai.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="form-group">
                                <label>
                                    Status
                                    <?php echo $override_badge('MIDTRANS_ENABLED'); ?>
                                </label>
                                <?php if (!$is_override('MIDTRANS_ENABLED')): ?>
                                    <input type="hidden" name="midtrans_enabled" value="0">
                                <?php endif; ?>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox"
                                           name="midtrans_enabled" value="1"
                                           id="midtrans_enabled"
                                           <?php echo !empty($midtrans['enabled']) ? 'checked' : ''; ?>
                                           <?php echo $disabled('MIDTRANS_ENABLED'); ?>>
                                    <label class="form-check-label" for="midtrans_enabled">Aktifkan Midtrans</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="form-group">
                                <label>Mode <?php echo $override_badge('MIDTRANS_IS_PRODUCTION'); ?></label>
                                <?php if (!$is_override('MIDTRANS_IS_PRODUCTION')): ?>
                                    <input type="hidden" name="midtrans_is_production" value="0">
                                <?php endif; ?>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox"
                                           name="midtrans_is_production" value="1"
                                           id="midtrans_is_production"
                                           <?php echo !empty($midtrans['is_production']) ? 'checked' : ''; ?>
                                           <?php echo $disabled('MIDTRANS_IS_PRODUCTION'); ?>>
                                    <label class="form-check-label" for="midtrans_is_production">
                                        Production
                                    </label>
                                </div>
                                <small class="text-muted">Matikan untuk memakai Midtrans Sandbox.</small>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="form-group">
                                <label>Company ID</label>
                                <input type="text" class="form-control"
                                       value="<?php echo (int) $company_id; ?>" readonly>
                                <?php if ((int) $midtrans['company_id'] !== (int) $company_id && !empty($midtrans['company_id'])): ?>
                                    <small class="text-danger">
                                        Mapping aktif saat ini: <?php echo (int) $midtrans['company_id']; ?>
                                    </small>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="integration-section-heading">
                                <i class="fa fa-key" aria-hidden="true"></i>
                                <div>
                                    <h5>Kredensial API</h5>
                                    <p>Gunakan key dari dashboard Midtrans. Secret yang tersimpan tidak ditampilkan ulang.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 mb-3">
                            <div class="form-group">
                                <label>
                                    Server Key
                                    <?php echo $override_badge('MIDTRANS_SERVER_KEY'); ?>
                                </label>
                                <input type="password" name="midtrans_server_key"
                                       class="form-control" autocomplete="new-password"
                                       placeholder="<?php echo !empty($midtrans['server_key'])
                                           ? 'Tersimpan — kosongkan untuk mempertahankan'
                                           : 'SB-Mid-server-...'; ?>"
                                       <?php echo $disabled('MIDTRANS_SERVER_KEY'); ?>>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 mb-3">
                            <div class="form-group">
                                <label>
                                    Client Key
                                    <?php echo $override_badge('MIDTRANS_CLIENT_KEY'); ?>
                                </label>
                                <input type="text" name="midtrans_client_key" class="form-control"
                                       autocomplete="off"
                                       value="<?php echo escape_output(isset($midtrans['client_key'])
                                           ? $midtrans['client_key']
                                           : ''); ?>"
                                       <?php echo $disabled('MIDTRANS_CLIENT_KEY'); ?>>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="integration-section-heading">
                                <i class="fa fa-gauge-high" aria-hidden="true"></i>
                                <div>
                                    <h5>Batas waktu koneksi</h5>
                                    <p>Atur timeout secara konservatif agar checkout tetap responsif saat jaringan lambat.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-3 mb-3">
                            <div class="form-group">
                                <label>
                                    Connect timeout
                                    <?php echo $override_badge('MIDTRANS_CONNECT_TIMEOUT'); ?>
                                </label>
                                <input type="number" min="1" max="30"
                                       name="midtrans_connect_timeout" class="form-control"
                                       value="<?php echo (int) $midtrans['connect_timeout']; ?>"
                                       <?php echo $disabled('MIDTRANS_CONNECT_TIMEOUT'); ?>>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-3 mb-3">
                            <div class="form-group">
                                <label>
                                    Request timeout
                                    <?php echo $override_badge('MIDTRANS_TIMEOUT'); ?>
                                </label>
                                <input type="number" min="1" max="60"
                                       name="midtrans_timeout" class="form-control"
                                       value="<?php echo (int) $midtrans['timeout']; ?>"
                                       <?php echo $disabled('MIDTRANS_TIMEOUT'); ?>>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="box-wrapper integration-card" id="jurnal-settings">
            <div class="table-box">
                <div class="box-header d-flex justify-content-between align-items-center">
                    <div class="integration-provider-heading">
                        <span class="integration-provider-icon" aria-hidden="true">
                            <i class="fa fa-book"></i>
                        </span>
                        <div class="integration-provider-title">
                            <h2>Mekari Jurnal</h2>
                            <p>Sinkronisasi transaksi, pembayaran, persediaan, dan akun operasional.</p>
                        </div>
                    </div>
                    <span class="badge <?php echo $jurnal_ready ? 'bg-success' : 'bg-secondary'; ?>">
                        <?php echo $jurnal_ready ? 'Siap' : 'Belum siap'; ?>
                    </span>
                </div>
                <div class="body-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="integration-section-heading">
                                <i class="fa fa-sliders" aria-hidden="true"></i>
                                <div>
                                    <h5>Status dan environment</h5>
                                    <p>Tentukan endpoint Jurnal dan pastikan mapping perusahaan sesuai dengan sesi aktif.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="form-group">
                                <label>Status <?php echo $override_badge('JURNAL_ENABLED'); ?></label>
                                <?php if (!$is_override('JURNAL_ENABLED')): ?>
                                    <input type="hidden" name="jurnal_enabled" value="0">
                                <?php endif; ?>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox"
                                           name="jurnal_enabled" value="1" id="jurnal_enabled"
                                           <?php echo !empty($jurnal['enabled']) ? 'checked' : ''; ?>
                                           <?php echo $disabled('JURNAL_ENABLED'); ?>>
                                    <label class="form-check-label" for="jurnal_enabled">Aktifkan Jurnal</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="form-group">
                                <label>Environment <?php echo $override_badge('JURNAL_BASE_URL'); ?></label>
                                <select name="jurnal_environment" class="form-control"
                                        <?php echo $disabled('JURNAL_BASE_URL'); ?>>
                                    <option value="sandbox" <?php echo $jurnal_environment === 'sandbox' ? 'selected' : ''; ?>>
                                        Sandbox
                                    </option>
                                    <option value="production" <?php echo $jurnal_environment === 'production' ? 'selected' : ''; ?>>
                                        Production
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="form-group">
                                <label>Company ID</label>
                                <input type="text" class="form-control"
                                       value="<?php echo (int) $company_id; ?>" readonly>
                                <?php if ((int) $jurnal['company_id'] !== (int) $company_id && !empty($jurnal['company_id'])): ?>
                                    <small class="text-danger">
                                        Mapping aktif saat ini: <?php echo (int) $jurnal['company_id']; ?>
                                    </small>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="integration-section-heading">
                                <i class="fa fa-shield-halved" aria-hidden="true"></i>
                                <div>
                                    <h5>Autentikasi Mekari API</h5>
                                    <p>Client ID dan Client Secret digunakan untuk mengakses API secara aman.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 mb-3">
                            <div class="form-group">
                                <label>Client ID <?php echo $override_badge('MEKARI_API_CLIENT_ID'); ?></label>
                                <input type="text" name="jurnal_client_id" class="form-control"
                                       autocomplete="off"
                                       value="<?php echo escape_output(isset($jurnal['client_id'])
                                           ? $jurnal['client_id']
                                           : ''); ?>"
                                       <?php echo $disabled('MEKARI_API_CLIENT_ID'); ?>>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 mb-3">
                            <div class="form-group">
                                <label>
                                    Client Secret
                                    <?php echo $override_badge('MEKARI_API_CLIENT_SECRET'); ?>
                                </label>
                                <input type="password" name="jurnal_client_secret"
                                       class="form-control" autocomplete="new-password"
                                       placeholder="<?php echo !empty($jurnal['client_secret'])
                                           ? 'Tersimpan — kosongkan untuk mempertahankan'
                                           : 'Client Secret Mekari'; ?>"
                                       <?php echo $disabled('MEKARI_API_CLIENT_SECRET'); ?>>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="integration-section-heading">
                                <i class="fa fa-tag" aria-hidden="true"></i>
                                <div>
                                    <h5>Identitas transaksi</h5>
                                    <p>Atur source, prefix, produk, customer, dan metode pembayaran default.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="form-group">
                                <label>Source <?php echo $override_badge('JURNAL_SOURCE'); ?></label>
                                <input type="text" name="jurnal_source" class="form-control"
                                       value="<?php echo escape_output($jurnal['source']); ?>"
                                       <?php echo $disabled('JURNAL_SOURCE'); ?>>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="form-group">
                                <label>
                                    Prefix transaksi
                                    <?php echo $override_badge('JURNAL_TRANSACTION_PREFIX'); ?>
                                </label>
                                <input type="text" name="jurnal_transaction_prefix" class="form-control"
                                       value="<?php echo escape_output($jurnal['transaction_prefix']); ?>"
                                       <?php echo $disabled('JURNAL_TRANSACTION_PREFIX'); ?>>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="form-group">
                                <label>Nama produk <?php echo $override_badge('JURNAL_PRODUCT_NAME'); ?></label>
                                <input type="text" name="jurnal_product_name" class="form-control"
                                       value="<?php echo escape_output($jurnal['product_name']); ?>"
                                       <?php echo $disabled('JURNAL_PRODUCT_NAME'); ?>>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="form-group">
                                <label>
                                    Customer default
                                    <?php echo $override_badge('JURNAL_DEFAULT_CUSTOMER_NAME'); ?>
                                </label>
                                <input type="text" name="jurnal_default_customer_name" class="form-control"
                                       value="<?php echo escape_output($jurnal['default_customer_name']); ?>"
                                       <?php echo $disabled('JURNAL_DEFAULT_CUSTOMER_NAME'); ?>>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="form-group">
                                <label>
                                    Metode pembayaran
                                    <?php echo $override_badge('JURNAL_PAYMENT_METHOD_NAME'); ?>
                                </label>
                                <input type="text" name="jurnal_payment_method_name" class="form-control"
                                       value="<?php echo escape_output($jurnal['payment_method_name']); ?>"
                                       <?php echo $disabled('JURNAL_PAYMENT_METHOD_NAME'); ?>>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="form-group">
                                <label>
                                    ID metode pembayaran
                                    <?php echo $override_badge('JURNAL_PAYMENT_METHOD_ID'); ?>
                                </label>
                                <input type="text" name="jurnal_payment_method_id" class="form-control"
                                       value="<?php echo escape_output($jurnal['payment_method_id']); ?>"
                                       <?php echo $disabled('JURNAL_PAYMENT_METHOD_ID'); ?>>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="form-group">
                                <label>
                                    Akun deposit
                                    <?php echo $override_badge('JURNAL_DEPOSIT_TO_NAME'); ?>
                                </label>
                                <input type="text" name="jurnal_deposit_to_name" class="form-control"
                                       value="<?php echo escape_output($jurnal['deposit_to_name']); ?>"
                                       <?php echo $disabled('JURNAL_DEPOSIT_TO_NAME'); ?>>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="integration-section-heading">
                                <i class="fa fa-code-branch" aria-hidden="true"></i>
                                <div>
                                    <h5>Pemetaan akun transaksi</h5>
                                    <p>
                                        Nama akun harus sama persis dengan Chart of Accounts di Mekari Jurnal.
                                        Mapping dipakai untuk pembelian, expense, supplier, piutang, waste,
                                        adjustment stok, produksi, dan refund.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <?php
                        $account_fields = array(
                            array(
                                'name' => 'jurnal_accounts_receivable_name',
                                'key' => 'accounts_receivable_name',
                                'env' => 'JURNAL_ACCOUNTS_RECEIVABLE_NAME',
                                'label' => 'Akun piutang',
                            ),
                            array(
                                'name' => 'jurnal_accounts_payable_name',
                                'key' => 'accounts_payable_name',
                                'env' => 'JURNAL_ACCOUNTS_PAYABLE_NAME',
                                'label' => 'Akun hutang',
                            ),
                            array(
                                'name' => 'jurnal_inventory_account_name',
                                'key' => 'inventory_account_name',
                                'env' => 'JURNAL_INVENTORY_ACCOUNT_NAME',
                                'label' => 'Akun persediaan',
                            ),
                            array(
                                'name' => 'jurnal_production_inventory_account_name',
                                'key' => 'production_inventory_account_name',
                                'env' => 'JURNAL_PRODUCTION_INVENTORY_ACCOUNT_NAME',
                                'label' => 'Akun persediaan hasil produksi',
                            ),
                            array(
                                'name' => 'jurnal_default_expense_account_name',
                                'key' => 'default_expense_account_name',
                                'env' => 'JURNAL_DEFAULT_EXPENSE_ACCOUNT_NAME',
                                'label' => 'Akun expense default',
                            ),
                            array(
                                'name' => 'jurnal_waste_account_name',
                                'key' => 'waste_account_name',
                                'env' => 'JURNAL_WASTE_ACCOUNT_NAME',
                                'label' => 'Akun waste',
                            ),
                            array(
                                'name' => 'jurnal_sales_return_account_name',
                                'key' => 'sales_return_account_name',
                                'env' => 'JURNAL_SALES_RETURN_ACCOUNT_NAME',
                                'label' => 'Akun retur penjualan',
                            ),
                            array(
                                'name' => 'jurnal_inventory_adjustment_loss_name',
                                'key' => 'inventory_adjustment_loss_name',
                                'env' => 'JURNAL_INVENTORY_ADJUSTMENT_LOSS_NAME',
                                'label' => 'Akun rugi adjustment',
                            ),
                            array(
                                'name' => 'jurnal_inventory_adjustment_gain_name',
                                'key' => 'inventory_adjustment_gain_name',
                                'env' => 'JURNAL_INVENTORY_ADJUSTMENT_GAIN_NAME',
                                'label' => 'Akun laba adjustment',
                            ),
                        );
                        foreach ($account_fields as $field):
                        ?>
                            <div class="col-sm-12 col-md-3 mb-3">
                                <div class="form-group">
                                    <label>
                                        <?php echo escape_output($field['label']); ?>
                                        <?php echo $override_badge($field['env']); ?>
                                    </label>
                                    <input type="text"
                                           name="<?php echo escape_output($field['name']); ?>"
                                           class="form-control"
                                           value="<?php echo escape_output(
                                               isset($jurnal[$field['key']])
                                                   ? $jurnal[$field['key']]
                                                   : ''
                                           ); ?>"
                                           <?php echo $disabled($field['env']); ?>>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="col-sm-12 col-md-6 mb-3">
                            <div class="form-group">
                                <label>
                                    Mapping metode pembayaran → akun
                                    <?php echo $override_badge('JURNAL_PAYMENT_ACCOUNT_MAP'); ?>
                                </label>
                                <textarea name="jurnal_payment_account_map"
                                          class="form-control"
                                          rows="4"
                                          <?php echo $disabled('JURNAL_PAYMENT_ACCOUNT_MAP'); ?>><?php
                                    echo escape_output(isset($jurnal['payment_account_map'])
                                        ? $jurnal['payment_account_map']
                                        : '{}');
                                ?></textarea>
                                <small class="text-muted">
                                    Objek JSON berdasarkan ID pembayaran lokal,
                                    contoh: {"1":"Kas","2":"Bank BCA","4":"Bank BCA"}.
                                </small>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 mb-3">
                            <div class="form-group">
                                <label>
                                    Mapping kategori expense → akun
                                    <?php echo $override_badge('JURNAL_EXPENSE_ACCOUNT_MAP'); ?>
                                </label>
                                <textarea name="jurnal_expense_account_map"
                                          class="form-control"
                                          rows="4"
                                          <?php echo $disabled('JURNAL_EXPENSE_ACCOUNT_MAP'); ?>><?php
                                    echo escape_output(isset($jurnal['expense_account_map'])
                                        ? $jurnal['expense_account_map']
                                        : '{}');
                                ?></textarea>
                                <small class="text-muted">
                                    Objek JSON berdasarkan ID kategori expense,
                                    contoh: {"1":"Beban Listrik","2":"Beban Transportasi"}.
                                </small>
                            </div>
                        </div>

                        <div class="col-sm-12 mb-3">
                            <div class="form-group">
                                <label>
                                    Mapping jenis transaksi ke akun kas/bank
                                    <?php echo $override_badge('JURNAL_TRANSACTION_ACCOUNT_MAP'); ?>
                                </label>
                                <textarea name="jurnal_transaction_account_map"
                                          class="form-control"
                                          rows="4"
                                          <?php echo $disabled('JURNAL_TRANSACTION_ACCOUNT_MAP'); ?>><?php
                                    echo escape_output(isset($jurnal['transaction_account_map'])
                                        ? $jurnal['transaction_account_map']
                                        : '{}');
                                ?></textarea>
                                <small class="text-muted">
                                    Dipakai bila ID metode pembayaran tidak dipetakan. Contoh:
                                    {"sale":"Kas","purchase":"Bank BCA","expense":"Kas Kecil",
                                    "supplier_payment":"Bank BCA","customer_due_receive":"Kas",
                                    "sale_refund":"Kas","default":"Kas"}.
                                </small>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="integration-section-heading">
                                <i class="fa fa-rotate" aria-hidden="true"></i>
                                <div>
                                    <h5>Perilaku sinkronisasi</h5>
                                    <p>Kontrol pembuatan receive payment otomatis dan batas waktu worker.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-4 mb-3">
                            <div class="form-group">
                                <label>
                                    Receive payment
                                    <?php echo $override_badge('JURNAL_CREATE_RECEIVE_PAYMENT'); ?>
                                </label>
                                <?php if (!$is_override('JURNAL_CREATE_RECEIVE_PAYMENT')): ?>
                                    <input type="hidden" name="jurnal_create_receive_payment" value="0">
                                <?php endif; ?>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox"
                                           name="jurnal_create_receive_payment" value="1"
                                           id="jurnal_create_receive_payment"
                                           <?php echo !empty($jurnal['create_receive_payment']) ? 'checked' : ''; ?>
                                           <?php echo $disabled('JURNAL_CREATE_RECEIVE_PAYMENT'); ?>>
                                    <label class="form-check-label" for="jurnal_create_receive_payment">
                                        Buat receive payment otomatis
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-2 mb-3">
                            <div class="form-group">
                                <label>
                                    Connect timeout
                                    <?php echo $override_badge('JURNAL_CONNECT_TIMEOUT'); ?>
                                </label>
                                <input type="number" min="1" max="30"
                                       name="jurnal_connect_timeout" class="form-control"
                                       value="<?php echo (int) $jurnal['connect_timeout']; ?>"
                                       <?php echo $disabled('JURNAL_CONNECT_TIMEOUT'); ?>>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-2 mb-3">
                            <div class="form-group">
                                <label>Timeout <?php echo $override_badge('JURNAL_TIMEOUT'); ?></label>
                                <input type="number" min="1" max="60"
                                       name="jurnal_timeout" class="form-control"
                                       value="<?php echo (int) $jurnal['timeout']; ?>"
                                       <?php echo $disabled('JURNAL_TIMEOUT'); ?>>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="integration-save-bar">
            <button type="submit" class="btn bg-blue-btn me-2" <?php echo !$env_file_writable ? 'disabled' : ''; ?>>
                <i data-feather="save"></i>
                Simpan Konfigurasi
            </button>
            <span class="integration-save-status">
                <i class="fa fa-shield-halved" aria-hidden="true"></i>
                <span>
                    <?php echo $env_file_exists
                        ? 'File konfigurasi terlindungi tersedia.'
                        : 'File konfigurasi terlindungi akan dibuat saat disimpan.'; ?>
                </span>
            </span>
        </div>
    <?php echo form_close(); ?>

    <div class="box-wrapper integration-card" id="jurnal-queue">
            <div class="table-box">
                <div class="box-header d-flex justify-content-between align-items-center">
                    <div class="integration-provider-heading">
                        <span class="integration-provider-icon" aria-hidden="true">
                            <i class="fa fa-list-check"></i>
                        </span>
                        <div class="integration-provider-title">
                            <h2>Antrean Sinkronisasi Jurnal</h2>
                            <p>
                                <?php echo (int) $jurnal_queue_totals['pending']; ?> pending,
                                <?php echo (int) $jurnal_queue_totals['error']; ?> error,
                                <?php echo (int) $jurnal_queue_totals['synced']; ?> tersinkron.
                            </p>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php echo form_open(
                            base_url('integration/backfill-jurnal'),
                            array('class' => 'd-inline')
                        ); ?>
                            <input type="hidden" name="integration_token"
                                   value="<?php echo escape_output($form_token); ?>">
                            <button type="submit" class="btn btn-outline-secondary">
                                <i class="fa fa-list-check me-1"></i> Antrekan Semua Transaksi
                            </button>
                        <?php echo form_close(); ?>

                        <?php echo form_open(
                            base_url('integration/process-jurnal'),
                            array('class' => 'd-inline')
                        ); ?>
                            <input type="hidden" name="integration_token"
                                   value="<?php echo escape_output($form_token); ?>">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fa fa-refresh me-1"></i> Proses 25 Antrean
                            </button>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            <div class="body-body">
                <p class="text-muted">
                    Transaksi disimpan lokal terlebih dahulu, kemudian worker mengirimnya ke Jurnal.
                    Untuk otomatisasi gunakan perintah CLI
                    <code>php index.php Integration processJurnal 50</code> melalui scheduler.
                </p>
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Jenis transaksi</th>
                                <th>Pending</th>
                                <th>Proses</th>
                                <th>Error</th>
                                <th>Synced</th>
                                <th>Review</th>
                                <th>Skipped</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($jurnal_queue_summary)): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        Belum ada transaksi dalam antrean.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($jurnal_queue_summary as $entity_type => $statuses): ?>
                                    <tr>
                                        <td><?php echo escape_output(
                                            isset($jurnal_entity_labels[$entity_type])
                                                ? $jurnal_entity_labels[$entity_type]
                                                : $entity_type
                                        ); ?></td>
                                        <td><?php echo (int) (isset($statuses['pending'])
                                            ? $statuses['pending'] : 0); ?></td>
                                        <td><?php echo (int) (isset($statuses['processing'])
                                            ? $statuses['processing'] : 0); ?></td>
                                        <td><?php echo (int) (isset($statuses['error'])
                                            ? $statuses['error'] : 0); ?></td>
                                        <td><?php echo (int) (isset($statuses['synced'])
                                            ? $statuses['synced'] : 0); ?></td>
                                        <td><?php echo (int) (isset($statuses['manual_review'])
                                            ? $statuses['manual_review'] : 0); ?></td>
                                        <td><?php echo (int) (isset($statuses['skipped'])
                                            ? $statuses['skipped'] : 0); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="box-wrapper integration-card" id="connection-test">
        <div class="table-box">
            <div class="box-header">
                <div class="integration-provider-heading">
                    <span class="integration-provider-icon" aria-hidden="true">
                        <i class="fa fa-plug"></i>
                    </span>
                    <div class="integration-provider-title">
                        <h2>Tes Koneksi Read-only</h2>
                        <p>Validasi autentikasi tanpa membuat transaksi baru.</p>
                    </div>
                </div>
            </div>
            <div class="body-body">
                <p class="text-muted">
                    Tes tidak membuat Snap transaction, sales invoice, atau receive payment.
                    Midtrans memeriksa autentikasi Status API; Jurnal menjalankan GET daftar sales invoice.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <?php echo form_open(base_url('integration/test-midtrans'), array('class' => 'd-inline')); ?>
                        <input type="hidden" name="integration_token" value="<?php echo escape_output($form_token); ?>">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fa fa-plug me-1"></i> Tes Midtrans
                        </button>
                    <?php echo form_close(); ?>

                    <?php echo form_open(base_url('integration/test-jurnal'), array('class' => 'd-inline')); ?>
                        <input type="hidden" name="integration_token" value="<?php echo escape_output($form_token); ?>">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fa fa-plug me-1"></i> Tes Mekari Jurnal
                        </button>
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</section>
