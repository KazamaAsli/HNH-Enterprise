<!-- ============================================================
  HNH ENTERPRISE CORE DASHBOARD (Phase 1)
  Welcome / Company Profile / Total Users / Total Roles / System Status
  ERP shell: company profile, master data counters, users, and system status.
============================================================ -->
<section class="main-content-wrapper dashboard_content">

    <!-- HNH Phase 3.9: Greeting (logo + title + subtitle) now lives inside the
         topbar header (see userHome.php). The standalone Greeting Card was removed. -->

    <!-- Blue Gradient Hero Banner (visual only, HNH Phase 3.7) -->
    <div class="row">
        <div class="col-12">
            <div class="hnh-blue-hero" role="presentation" aria-hidden="true">
                <div class="hnh-blue-hero-shape hnh-blue-hero-shape-1" aria-hidden="true"></div>
                <div class="hnh-blue-hero-shape hnh-blue-hero-shape-2" aria-hidden="true"></div>
                <div class="hnh-blue-hero-shape hnh-blue-hero-shape-3" aria-hidden="true"></div>
                <div class="hnh-blue-hero-shape hnh-blue-hero-shape-4" aria-hidden="true"></div>
                <div class="hnh-blue-hero-bars" aria-hidden="true">
                    <i></i><i></i><i></i><i></i><i></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Cards: Products, Services, Users, Roles, System Status -->
    <div class="grid_view mt-3">
        <a href="<?php echo base_url()?>Products_services/index" class="btn btn-dblue1 enterprise-stat-card" role="button">
            <p><?php echo lang('total_products'); ?></p>
            <h5 class="enterprise-stat-number"><?php echo escape_output($product_count); ?></h5>
            <div class="card-icon primary_icon">
                <i data-feather="package"></i>
            </div>
        </a>
        <a href="<?php echo base_url()?>Products_services/index" class="btn btn-dblue1 enterprise-stat-card" role="button">
            <p><?php echo lang('total_services'); ?></p>
            <h5 class="enterprise-stat-number"><?php echo escape_output($service_count); ?></h5>
            <div class="card-icon success_icon">
                <i data-feather="tool"></i>
            </div>
        </a>
        <a href="<?php echo base_url()?>User/users" class="btn btn-dblue1 enterprise-stat-card" role="button">
            <p><?php echo lang('total_users'); ?></p>
            <h5 class="enterprise-stat-number"><?php echo escape_output($total_users); ?></h5>
            <div class="card-icon warning_icon">
                <i data-feather="users"></i>
            </div>
        </a>
        <a href="<?php echo base_url()?>Role/roles" class="btn btn-dblue1 enterprise-stat-card" role="button">
            <p><?php echo lang('total_roles'); ?></p>
            <h5 class="enterprise-stat-number"><?php echo escape_output($total_roles); ?></h5>
            <div class="card-icon info_icon">
                <i data-feather="shield"></i>
            </div>
        </a>
        <a href="<?php echo base_url()?>Setting/index" class="btn btn-dblue1 enterprise-stat-card" role="button">
            <p><?php echo lang('system_status'); ?></p>
            <h5 class="enterprise-stat-number enterprise-status-dot"><i data-feather="check-circle"></i></h5>
            <div class="card-icon red_icon">
                <i data-feather="server"></i>
            </div>
        </a>
    </div>

    <!-- Company Profile & System Status -->
    <div class="row mt-3">
        <div class="col-lg-7">
            <div class="box box-info h-100">
                <div class="box-header">
                    <i data-feather="briefcase"></i>
                    <h3 class="box-title"><?php echo lang('company_profile'); ?></h3>
                </div>
                <div class="box-body">
                    <?php if (!empty($company_profile) && !empty($company_profile->company_name)): ?>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <?php // HNH Phase 3.14: only render the logo when the file exists
                                  // (a stale DB filename caused a 404 console error on every dashboard load) ?>
                            <?php if (!empty($company_profile->logo) && file_exists(FCPATH . 'images/' . $company_profile->logo)): ?>
                                <img src="<?php echo base_url() ?>images/<?php echo escape_output($company_profile->logo); ?>" alt="<?php echo lang('company_logo'); ?>" class="enterprise-company-logo">
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <table class="table enterprise-info-table">
                        <tbody>
                            <tr>
                                <td class="enterprise-info-label"><?php echo lang('company_name'); ?></td>
                                <td><?php echo escape_output($company_profile->company_name ?? $company_info->business_name); ?></td>
                            </tr>
                            <tr>
                                <td class="enterprise-info-label"><?php echo lang('email'); ?></td>
                                <td><?php echo escape_output($company_profile->email ?? ''); ?></td>
                            </tr>
                            <tr>
                                <td class="enterprise-info-label"><?php echo lang('phone'); ?></td>
                                <td><?php echo escape_output($company_profile->phone ?? $company_info->phone); ?></td>
                            </tr>
                            <tr>
                                <td class="enterprise-info-label"><?php echo lang('website'); ?></td>
                                <td>
                                    <?php $dash_website = $company_profile->website ?? $company_info->website; ?>
                                    <?php if (!empty($dash_website)): ?>
                                        <a href="<?php echo escape_output($dash_website); ?>" target="_blank" rel="noopener"><?php echo escape_output($dash_website); ?></a>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="enterprise-info-label"><?php echo lang('address'); ?></td>
                                <td><?php echo escape_output($company_profile->address ?? $company_info->address); ?></td>
                            </tr>
                            <tr>
                                <td class="enterprise-info-label"><?php echo lang('description'); ?></td>
                                <td><?php echo escape_output($company_profile->description ?? ''); ?></td>
                            </tr>
                            <tr>
                                <td class="enterprise-info-label"><?php echo lang('tax_number'); ?></td>
                                <td><?php echo escape_output($company_profile->tax_number ?? $company_info->tax_registration_number); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="box box-info h-100">
                <div class="box-header">
                    <i data-feather="activity"></i>
                    <h3 class="box-title"><?php echo lang('system_status'); ?></h3>
                </div>
                <div class="box-body">
                    <table class="table enterprise-info-table">
                        <tbody>
                            <tr>
                                <td class="enterprise-info-label"><?php echo lang('application_version'); ?></td>
                                <td><span class="badge bg-blue-btn enterprise-badge"><?php echo escape_output($system_status['app_version']); ?></span></td>
                            </tr>
                            <tr>
                                <td class="enterprise-info-label">PHP Version</td>
                                <td><?php echo escape_output($system_status['php_version']); ?></td>
                            </tr>
                            <tr>
                                <td class="enterprise-info-label">CodeIgniter</td>
                                <td><?php echo escape_output($system_status['ci_version']); ?></td>
                            </tr>
                            <tr>
                                <td class="enterprise-info-label"><?php echo lang('database'); ?></td>
                                <td><?php echo escape_output($system_status['db_driver']); ?></td>
                            </tr>
                            <tr>
                                <td class="enterprise-info-label"><?php echo lang('timezone'); ?></td>
                                <td><?php echo escape_output($system_status['timezone']); ?></td>
                            </tr>
                            <tr>
                                <td class="enterprise-info-label"><?php echo lang('server_time'); ?></td>
                                <td><?php echo escape_output($system_status['server_time']); ?></td>
                            </tr>
                            <tr>
                                <td class="enterprise-info-label"><?php echo lang('application_mode'); ?></td>
                                <td><span class="badge enterprise-badge enterprise-badge-live"><?php echo escape_output(ucfirstcustom($system_status['app_mode'])); ?></span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Modules -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="box box-info">
                <div class="box-header">
                    <i data-feather="navigation"></i>
                    <h3 class="box-title"><?php echo lang('quick_modules'); ?></h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-6 col-md-3 mb-3">
                            <a class="w-100 new-btn mb-2 justify-content-start" href="<?php echo base_url(); ?>User/users">
                                <i data-feather="users"></i>
                                <?php echo lang('user_management'); ?>
                            </a>
                        </div>
                        <div class="col-sm-6 col-md-3 mb-3">
                            <a class="w-100 new-btn mb-2 justify-content-start" href="<?php echo base_url(); ?>Role/roles">
                                <i data-feather="shield"></i>
                                <?php echo lang('role_permission'); ?>
                            </a>
                        </div>
                        <div class="col-sm-6 col-md-3 mb-3">
                            <a class="w-100 new-btn mb-2 justify-content-start" href="<?php echo base_url(); ?>Setting/index">
                                <i data-feather="settings"></i>
                                <?php echo lang('setting'); ?>
                            </a>
                        </div>
                        <div class="col-sm-6 col-md-3 mb-3">
                            <a class="w-100 new-btn mb-2 justify-content-start" href="<?php echo base_url(); ?>Report/auditLogReport">
                                <i data-feather="file-text"></i>
                                <?php echo lang('audit_log'); ?>
                            </a>
                        </div>
                        <div class="col-sm-6 col-md-3 mb-3">
                            <a class="w-100 new-btn mb-2 justify-content-start" href="<?php echo base_url(); ?>Company/index">
                                <i data-feather="briefcase"></i>
                                <?php echo lang('company_profile'); ?>
                            </a>
                        </div>
                        <div class="col-sm-6 col-md-3 mb-3">
                            <a class="w-100 new-btn mb-2 justify-content-start" href="<?php echo base_url(); ?>Products_services/index">
                                <i data-feather="package"></i>
                                <?php echo lang('products_services'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* ---- HNH Phase 3.9: Dashboard greeting moved into the topbar header ---- */
        .dashboard_content {
            background: #F8FAFC;
        }

        /* ---- HNH Phase 3.7: Blue Gradient Hero Banner (visual only) ---- */
        .hnh-blue-hero {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            min-height: 140px;
            padding: 26px 34px;
            background: linear-gradient(135deg, #5B5CEB 0%, #4F46E5 45%, #6366F1 100%);
            box-shadow: 0 16px 38px -16px rgba(79, 70, 229, 0.45);
        }
        .hnh-blue-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(560px 200px at 88% 8%, rgba(255,255,255,.14), transparent 62%),
                radial-gradient(440px 180px at 6% 112%, rgba(129,140,248,.45), transparent 62%);
            pointer-events: none;
        }
        .hnh-blue-hero-shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(2px);
            opacity: .5;
            pointer-events: none;
        }
        .hnh-blue-hero-shape-1 {
            width: 180px; height: 180px;
            top: -70px; left: 8%;
            background: rgba(165,180,252,.38);
        }
        .hnh-blue-hero-shape-2 {
            width: 120px; height: 120px;
            bottom: -50px; left: 26%;
            background: rgba(99,102,241,.42);
            border-radius: 26px;
            transform: rotate(24deg);
        }
        .hnh-blue-hero-shape-3 {
            width: 90px; height: 90px;
            top: 18px; left: 42%;
            background: rgba(255,255,255,.12);
        }
        .hnh-blue-hero-shape-4 {
            width: 70px; height: 70px;
            bottom: 16px; right: 18%;
            background: rgba(199,210,254,.35);
            border-radius: 14px;
            transform: rotate(-18deg);
        }
        .hnh-blue-hero-bars {
            position: absolute;
            right: 40px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            align-items: flex-end;
            gap: 10px;
            z-index: 1;
            pointer-events: none;
        }
        .hnh-blue-hero-bars i {
            display: block;
            width: 16px;
            border-radius: 6px;
            background: rgba(255,255,255,.28);
        }
        .hnh-blue-hero-bars i:nth-child(1) { height: 34px; }
        .hnh-blue-hero-bars i:nth-child(2) { height: 56px; }
        .hnh-blue-hero-bars i:nth-child(3) { height: 44px; }
        .hnh-blue-hero-bars i:nth-child(4) { height: 66px; }
        .hnh-blue-hero-bars i:nth-child(5) { height: 38px; }

        /* ---- HNH Phase 3.7: Stat Cards polish ---- */
        .dashboard_content .grid_view {
            grid-template-columns: repeat(5, 1fr);
            grid-gap: 18px;
        }
        .dashboard_content .grid_view .btn-dblue1 {
            border: 1px solid #e2e8f0 !important;
            border-radius: 18px !important;
            background: #FFFFFF !important;
            box-shadow: 0 8px 24px -14px rgba(15,23,42,.12);
            padding: 24px 22px;
            transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
        }
        .dashboard_content .grid_view .btn-dblue1:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 38px -16px rgba(79,70,229,.32);
            border-color: #c7d2fe !important;
        }
        .dashboard_content .grid_view .card-icon {
            border-radius: 12px;
        }
        .dashboard_content .grid_view p {
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
        }
        .dashboard_content .grid_view h5 {
            font-size: 26px;
            font-weight: 800;
            color: #0f172a;
        }

        /* Tablet */
        @media (max-width: 1199.98px) {
            .dashboard_content .grid_view { grid-template-columns: repeat(3, 1fr); }
            .hnh-blue-hero { padding: 24px 28px; min-height: 130px; }
        }
        @media (max-width: 991.98px) {
            .hnh-blue-hero { min-height: 120px; }
        }
        /* Mobile: vertical */
        @media (max-width: 767.98px) {
            .hnh-blue-hero { padding: 22px; min-height: 110px; }
            .hnh-blue-hero-bars { right: 22px; gap: 7px; }
            .hnh-blue-hero-bars i { width: 12px; }
            .dashboard_content .grid_view { grid-template-columns: repeat(2, 1fr); grid-gap: 14px; }
        }
        .enterprise-company-logo { max-height: 64px; border-radius: 10px; border: 1px solid rgba(209,196,196,.4); padding: 6px; background: #fff; }
        .enterprise-stat-card { text-align: left; }
        .enterprise-stat-number { font-size: 30px; margin-top: 4px; }
        .enterprise-status-dot svg { width: 30px; height: 30px; }
        .enterprise-info-table td { border-top: 1px solid rgba(209,196,196,.25); vertical-align: middle; padding: 10px 12px; }
        .enterprise-info-label { width: 42%; color: rgba(0,0,0,.55); font-weight: 600; }
        .enterprise-badge { font-size: 12px; padding: 4px 12px; }
        .enterprise-badge-live { background: #16a34a; color: #fff; }
        .box.h-100 { height: 100%; }
    </style>
</section>
