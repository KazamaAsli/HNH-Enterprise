<!-- ============================================================
  HNH ENTERPRISE CORE DASHBOARD (Phase 1)
  Welcome / Company Profile / Total Users / Total Roles / System Status
  No POS or restaurant data is shown.
============================================================ -->
<section class="main-content-wrapper dashboard_content">
    <div class="row">
        <div class="col-12">
            <section class="content-header mb-3">
                <h3 class="mb-0 d-flex align-items-center top-left-header">
                    <i data-feather="layout" class="me-2"></i>
                    <span><?php echo lang('dashboard'); ?></span>
                </h3>
            </section>
        </div>
    </div>

    <!-- Welcome Banner -->
    <div class="row">
        <div class="col-12">
            <div class="box box-info enterprise-welcome-box">
                <div class="box-body enterprise-welcome-body">
                    <div class="enterprise-welcome-icon">
                        <i data-feather="award"></i>
                    </div>
                    <div class="enterprise-welcome-text">
                        <h2><?php echo lang('welcome_to_hnh_enterprise'); ?></h2>
                        <p><?php echo lang('welcome_dashboard_subtitle'); ?></p>
                    </div>
                    <div class="enterprise-welcome-user">
                        <i data-feather="user-check"></i>
                        <span><?php echo escape_output($this->session->userdata('full_name')); ?></span>
                    </div>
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
                            <?php if (!empty($company_profile->logo)): ?>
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
        .enterprise-welcome-box { border: none; overflow: hidden; }
        .enterprise-welcome-body {
            display: flex; align-items: center; gap: 20px;
            padding: 28px 30px; flex-wrap: wrap;
        }
        .enterprise-welcome-icon {
            width: 60px; height: 60px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            background: rgba(209, 196, 196, 0.2);
        }
        .enterprise-welcome-icon svg { width: 30px; height: 30px; }
        .enterprise-welcome-text { flex: 1; min-width: 220px; }
        .enterprise-welcome-text h2 { margin: 0 0 4px; font-size: 22px; font-weight: 700; }
        .enterprise-welcome-text p { margin: 0; opacity: .75; font-size: 13px; }
        .enterprise-welcome-user {
            display: flex; align-items: center; gap: 8px;
            background: rgba(209, 196, 196, 0.15);
            padding: 8px 16px; border-radius: 30px; font-weight: 600; font-size: 13px;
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
