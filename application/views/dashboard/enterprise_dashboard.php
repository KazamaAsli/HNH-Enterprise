<!-- ============================================================
  HNH ENTERPRISE — PREMIUM DASHBOARD (Phase 6.0)
  Business widgets: cash, monthly income/expense chart, receivable,
  overdue, active projects, recent transactions.
  All text uses translation keys; all money uses formatAmountForCompany.
  Dark mode is handled by enterpriseTheme.css (html[data-theme]).
============================================================ -->
<section class="main-content-wrapper dashboard_content hnh-dashboard" data-hnh-dashboard>

    <!-- HNH Phase 3.9: Greeting lives inside the topbar header (see userHome.php). -->

    <!-- Blue Gradient Hero Banner (visual only) -->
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

    <?php
    $dash_company = getCompanyInfo();
    $max_series = 0;
    foreach ($monthly_series as $_s) {
        $max_series = max($max_series, (float)$_s['income'], (float)$_s['expense']);
    }
    $max_series = $max_series > 0 ? $max_series : 1;
    ?>

    <!-- ============================================================
         KPI ROW — premium business cards
         ============================================================ -->
    <div class="hnh-kpi-grid mt-3">
        <div class="hnh-kpi-card hnh-kpi-cash" role="group" aria-label="<?php echo lang('cash_balance'); ?>">
            <div class="hnh-kpi-icon"><i data-feather="dollar-sign" aria-hidden="true"></i></div>
            <div class="hnh-kpi-body">
                <span class="hnh-kpi-label"><?php echo lang('cash_balance'); ?></span>
                <span class="hnh-kpi-value"><?php echo escape_output(formatAmountForCompany($cash_balance, $dash_company)); ?></span>
                <span class="hnh-kpi-hint"><?php echo lang('current_cash_position'); ?></span>
            </div>
        </div>

        <div class="hnh-kpi-card hnh-kpi-income" role="group" aria-label="<?php echo lang('total_income_month'); ?>">
            <div class="hnh-kpi-icon"><i data-feather="trending-up" aria-hidden="true"></i></div>
            <div class="hnh-kpi-body">
                <span class="hnh-kpi-label"><?php echo lang('total_income_month'); ?></span>
                <span class="hnh-kpi-value"><?php echo escape_output(formatAmountForCompany($month_income, $dash_company)); ?></span>
                <span class="hnh-kpi-hint"><?php echo lang('this_month'); ?></span>
            </div>
        </div>

        <div class="hnh-kpi-card hnh-kpi-expense" role="group" aria-label="<?php echo lang('total_expense_month'); ?>">
            <div class="hnh-kpi-icon"><i data-feather="trending-down" aria-hidden="true"></i></div>
            <div class="hnh-kpi-body">
                <span class="hnh-kpi-label"><?php echo lang('total_expense_month'); ?></span>
                <span class="hnh-kpi-value"><?php echo escape_output(formatAmountForCompany($month_expense, $dash_company)); ?></span>
                <span class="hnh-kpi-hint"><?php echo lang('this_month'); ?></span>
            </div>
        </div>

        <div class="hnh-kpi-card hnh-kpi-receivable" role="group" aria-label="<?php echo lang('outstanding'); ?>">
            <a class="hnh-kpi-link" href="<?php echo base_url(); ?>Receivable/index">
                <div class="hnh-kpi-icon"><i data-feather="file-text" aria-hidden="true"></i></div>
                <div class="hnh-kpi-body">
                    <span class="hnh-kpi-label"><?php echo lang('outstanding'); ?></span>
                    <span class="hnh-kpi-value"><?php echo escape_output(formatAmountForCompany($receivable_total, $dash_company)); ?></span>
                    <span class="hnh-kpi-hint"><?php echo escape_output($receivable_customers); ?> <?php echo lang('customers'); ?></span>
                </div>
            </a>
        </div>

        <div class="hnh-kpi-card hnh-kpi-overdue" role="group" aria-label="<?php echo lang('overdue_invoices'); ?>">
            <a class="hnh-kpi-link" href="<?php echo base_url(); ?>Receivable/aging">
                <div class="hnh-kpi-icon"><i data-feather="alert-triangle" aria-hidden="true"></i></div>
                <div class="hnh-kpi-body">
                    <span class="hnh-kpi-label"><?php echo lang('overdue_invoices'); ?></span>
                    <span class="hnh-kpi-value"><?php echo escape_output($overdue_count); ?></span>
                    <span class="hnh-kpi-hint"><?php echo escape_output(formatAmountForCompany($overdue_total, $dash_company)); ?></span>
                </div>
            </a>
        </div>

        <div class="hnh-kpi-card hnh-kpi-projects" role="group" aria-label="<?php echo lang('active_projects'); ?>">
            <a class="hnh-kpi-link" href="<?php echo base_url(); ?>Project/index">
                <div class="hnh-kpi-icon"><i data-feather="briefcase" aria-hidden="true"></i></div>
                <div class="hnh-kpi-body">
                    <span class="hnh-kpi-label"><?php echo lang('active_projects'); ?></span>
                    <span class="hnh-kpi-value"><?php echo escape_output($project_active); ?></span>
                    <span class="hnh-kpi-hint"><?php echo lang('of_total') . ' ' . escape_output($project_count); ?></span>
                </div>
            </a>
        </div>
    </div>

    <!-- ============================================================
         CHART ROW — monthly income vs expense + recent transactions
         ============================================================ -->
    <div class="row mt-3">
        <div class="col-lg-7">
            <div class="box box-info h-100 hnh-widget">
                <div class="box-header">
                    <i data-feather="bar-chart-2" aria-hidden="true"></i>
                    <h3 class="box-title"><?php echo lang('income_vs_expense'); ?></h3>
                    <span class="hnh-widget-badge"><?php echo lang('last_6_months'); ?></span>
                </div>
                <div class="box-body">
                    <?php if ($has_transactions && $max_series > 0): ?>
                        <div class="hnh-chart" role="img" aria-label="<?php echo lang('income_vs_expense'); ?>">
                            <?php foreach ($monthly_series as $_s): ?>
                                <?php
                                $income_h = (float)$_s['income'] > 0 ? max(3, round(((float)$_s['income'] / $max_series) * 100)) : 0;
                                $expense_h = (float)$_s['expense'] > 0 ? max(3, round(((float)$_s['expense'] / $max_series) * 100)) : 0;
                                $month_label = date('M', strtotime($_s['label'] . '-01'));
                                ?>
                                <div class="hnh-chart-col">
                                    <div class="hnh-chart-bars">
                                        <div class="hnh-chart-bar hnh-chart-bar-income" style="height: <?php echo escape_output($income_h); ?>%;" title="<?php echo lang('income') . ': ' . escape_output(formatAmountForCompany($_s['income'], $dash_company)); ?>" aria-hidden="true"></div>
                                        <div class="hnh-chart-bar hnh-chart-bar-expense" style="height: <?php echo escape_output($expense_h); ?>%;" title="<?php echo lang('expense') . ': ' . escape_output(formatAmountForCompany($_s['expense'], $dash_company)); ?>" aria-hidden="true"></div>
                                    </div>
                                    <span class="hnh-chart-label"><?php echo escape_output($month_label); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="hnh-chart-legend">
                            <span><i class="hnh-legend-dot hnh-legend-income"></i><?php echo lang('income'); ?></span>
                            <span><i class="hnh-legend-dot hnh-legend-expense"></i><?php echo lang('expense'); ?></span>
                        </div>
                    <?php else: ?>
                        <div class="hnh-empty-state">
                            <i data-feather="bar-chart-2" aria-hidden="true"></i>
                            <p><?php echo lang('no_transaction_yet'); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="box box-info h-100 hnh-widget">
                <div class="box-header">
                    <i data-feather="clock" aria-hidden="true"></i>
                    <h3 class="box-title"><?php echo lang('recent_transactions'); ?></h3>
                    <a class="hnh-widget-more" href="<?php echo base_url(); ?>Finance/kas"><?php echo lang('view_all'); ?> <i data-feather="chevron-right" aria-hidden="true"></i></a>
                </div>
                <div class="box-body hnh-widget-list hnh-timeline">
                    <?php if ($recent_transactions && !empty($recent_transactions)): ?>
                        <?php foreach ($recent_transactions as $tx): ?>
                            <div class="hnh-list-row">
                                <span class="hnh-list-dot hnh-list-dot-<?php echo escape_output($tx->type); ?>" aria-hidden="true"></span>
                                <div class="hnh-list-main">
                                    <span class="hnh-list-title"><?php echo escape_output($tx->transaction_no); ?></span>
                                    <span class="hnh-list-sub"><?php echo escape_output($tx->category_name ? $tx->category_name : ($tx->type == 'income' ? lang('income') : lang('expense'))); ?> · <?php echo escape_output(date('d M Y', strtotime($tx->transaction_date))); ?></span>
                                </div>
                                <span class="hnh-list-amount hnh-amount-<?php echo escape_output($tx->type); ?>">
                                    <?php echo ($tx->type == 'income' ? '+' : '-'); ?><?php echo escape_output(formatAmountForCompany($tx->amount, $dash_company)); ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="hnh-empty-state">
                            <i data-feather="clock" aria-hidden="true"></i>
                            <p><?php echo lang('no_transaction_yet'); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================
         PROJECT PROGRESS + RECEIVABLE TOP CUSTOMERS
         ============================================================ -->
    <div class="row mt-3">
        <div class="col-lg-7">
            <div class="box box-info h-100 hnh-widget">
                <div class="box-header">
                    <i data-feather="briefcase" aria-hidden="true"></i>
                    <h3 class="box-title"><?php echo lang('recent_projects'); ?></h3>
                    <a class="hnh-widget-more" href="<?php echo base_url(); ?>Project/index"><?php echo lang('view_all'); ?> <i data-feather="chevron-right" aria-hidden="true"></i></a>
                </div>
                <div class="box-body hnh-widget-list">
                    <?php if (!empty($recent_projects)): ?>
                        <?php foreach ($recent_projects as $prj): ?>
                            <?php
                            $pct = (float)$prj->progress_percent;
                            $pct = max(0, min(100, $pct));
                            $budget = (float)$prj->budget;
                            $spent = (float)$prj->spent_amount;
                            $budget_pct = $budget > 0 ? min(100, round(($spent / $budget) * 100)) : 0;
                            ?>
                            <div class="hnh-list-row hnh-project-row">
                                <div class="hnh-list-main">
                                    <span class="hnh-list-title">
                                        <a href="<?php echo base_url(); ?>Project/details/<?php echo escape_output($this->custom->encrypt_decrypt($prj->id, 'encrypt')); ?>"><?php echo escape_output($prj->project_no . ' — ' . $prj->project_name); ?></a>
                                    </span>
                                    <span class="hnh-list-sub"><?php echo lang('budget') . ': ' . escape_output(formatAmountForCompany($budget, $dash_company)); ?> · <?php echo lang('spent') . ': ' . escape_output(formatAmountForCompany($spent, $dash_company)); ?></span>
                                    <div class="hnh-progress" role="progressbar" aria-valuenow="<?php echo escape_output($pct); ?>" aria-valuemin="0" aria-valuemax="100" aria-label="<?php echo lang('progress') . ' ' . escape_output($pct); ?>%">
                                        <span class="hnh-progress-fill" style="width: <?php echo escape_output($pct); ?>%;"></span>
                                    </div>
                                </div>
                                <div class="hnh-project-side">
                                    <span class="hnh-project-pct"><?php echo escape_output(round($pct)); ?>%</span>
                                    <span class="hnh-project-status hnh-status-<?php echo escape_output(strtolower(str_replace(' ', '-', $prj->status))); ?>"><?php echo escape_output($prj->status); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="hnh-empty-state">
                            <i data-feather="briefcase" aria-hidden="true"></i>
                            <p><?php echo lang('no_projects_yet'); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="box box-info h-100 hnh-widget">
                <div class="box-header">
                    <i data-feather="users" aria-hidden="true"></i>
                    <h3 class="box-title"><?php echo lang('top_receivables'); ?></h3>
                    <a class="hnh-widget-more" href="<?php echo base_url(); ?>Receivable/aging"><?php echo lang('view_all'); ?> <i data-feather="chevron-right" aria-hidden="true"></i></a>
                </div>
                <div class="box-body hnh-widget-list">
                    <?php if ($receivable_total > 0): ?>
                        <?php
                        $top = array_slice($receivables, 0, 5);
                        $max_customer = $receivable_total > 0 ? $receivable_total : 1;
                        foreach ($top as $rcv):
                            $r_width = max(4, round(((float)$rcv->balance_due / $max_customer) * 100));
                        ?>
                            <div class="hnh-list-row">
                                <span class="hnh-list-dot hnh-list-dot-receivable" aria-hidden="true"></span>
                                <div class="hnh-list-main">
                                    <span class="hnh-list-title"><?php echo escape_output($rcv->company_name); ?></span>
                                    <span class="hnh-list-sub"><?php echo escape_output($rcv->invoice_count); ?> <?php echo lang('invoices'); ?></span>
                                    <div class="hnh-progress hnh-progress-receivable" role="presentation">
                                        <span class="hnh-progress-fill" style="width: <?php echo escape_output($r_width); ?>%;"></span>
                                    </div>
                                </div>
                                <span class="hnh-list-amount hnh-amount-receivable"><?php echo escape_output(formatAmountForCompany($rcv->balance_due, $dash_company)); ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="hnh-empty-state">
                            <i data-feather="users" aria-hidden="true"></i>
                            <p><?php echo lang('no_receivable_yet'); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================
         COMPANY PROFILE & SYSTEM STATUS
         ============================================================ -->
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
                    <div class="hnh-quick-grid">
                        <a class="hnh-quick-tile" href="<?php echo base_url(); ?>User/users">
                            <i data-feather="users" aria-hidden="true"></i>
                            <span class="hnh-quick-label"><?php echo lang('user_management'); ?></span>
                        </a>
                        <a class="hnh-quick-tile" href="<?php echo base_url(); ?>Role/roles">
                            <i data-feather="shield" aria-hidden="true"></i>
                            <span class="hnh-quick-label"><?php echo lang('role_permission'); ?></span>
                        </a>
                        <a class="hnh-quick-tile" href="<?php echo base_url(); ?>Setting/index">
                            <i data-feather="settings" aria-hidden="true"></i>
                            <span class="hnh-quick-label"><?php echo lang('setting'); ?></span>
                        </a>
                        <a class="hnh-quick-tile" href="<?php echo base_url(); ?>Report/auditLogReport">
                            <i data-feather="file-text" aria-hidden="true"></i>
                            <span class="hnh-quick-label"><?php echo lang('audit_log'); ?></span>
                        </a>
                        <a class="hnh-quick-tile" href="<?php echo base_url(); ?>Company/index">
                            <i data-feather="briefcase" aria-hidden="true"></i>
                            <span class="hnh-quick-label"><?php echo lang('company_profile'); ?></span>
                        </a>
                        <a class="hnh-quick-tile" href="<?php echo base_url(); ?>Products_services/index">
                            <i data-feather="package" aria-hidden="true"></i>
                            <span class="hnh-quick-label"><?php echo lang('products_services'); ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
