<section class="main-content-wrapper">
    <?php
    if ($this->session->flashdata('exception')) {
        echo '<section class="alert-wrapper">
            <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <div class="alert-body">
            <p class="m-0"><i class="icon fa fa-check"></i>';
        echo escape_output($this->session->flashdata('exception'));
        unset($_SESSION['exception']);
        echo '</p></div></div></section>';
    }
    if ($this->session->flashdata('exception_er')) {
        echo '<section class="alert-wrapper">
            <div class="alert alert-danger alert-dismissible fade show">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <div class="alert-body">
            <p class="m-0"><i class="icon fa fa-exclamation-triangle"></i>';
        echo escape_output($this->session->flashdata('exception_er'));
        unset($_SESSION['exception_er']);
        echo '</p></div></div></section>';
    }
    $fin_company = getCompanyInfo();
    // Phase 4.1 spec: when the ledger has no transactions, show "Rp 0" style empty values
    // (respects the company currency_position config, like formatAmountForCompany)
    if (!function_exists('finEmptyAmount')) {
        function finEmptyAmount($amount, $company, $has_tx) {
            if ($has_tx || (float)$amount != 0) {
                return formatAmountForCompany($amount, $company);
            }
            $zero = '0';
            $currency = isset($company->currency) ? (string) $company->currency : '';
            $position = isset($company->currency_position)
                ? (string) $company->currency_position
                : 'Before Amount';
            return $position === 'After Amount' ? $zero . ' ' . $currency : $currency . ' ' . $zero;
        }
    }
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('finance_dashboard'); ?></h3>
            </div>
            <div class="col-sm-12 col-md-4 d-flex gap-2">
                <a href="<?php echo base_url(); ?>Finance_income/addEdit" class="btn bg-blue-btn w-100">
                    <i data-feather="plus"></i>
                    <?php echo lang('add_income'); ?>
                </a>
                <a href="<?php echo base_url(); ?>Finance_expense/addEdit" class="btn bg-blue-btn w-100">
                    <i data-feather="minus"></i>
                    <?php echo lang('add_expense'); ?>
                </a>
            </div>
        </div>
    </section>

    <div class="row">
        <div class="col-sm-12 col-md-6 col-lg-3">
            <div class="enterprise-stat-card">
                <div class="enterprise-stat-icon fin-balance">
                    <i data-feather="dollar-sign"></i>
                </div>
                <div class="enterprise-stat-body">
                    <span class="enterprise-stat-label"><?php echo lang('cash_balance'); ?></span>
                    <span class="enterprise-stat-value"><?php echo escape_output(finEmptyAmount($cash_balance, $fin_company, $has_transactions)); ?></span>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-3">
            <div class="enterprise-stat-card">
                <div class="enterprise-stat-icon fin-income">
                    <i data-feather="trending-up"></i>
                </div>
                <div class="enterprise-stat-body">
                    <span class="enterprise-stat-label"><?php echo lang('total_income_month'); ?></span>
                    <span class="enterprise-stat-value"><?php echo escape_output(finEmptyAmount($month_income, $fin_company, $has_transactions)); ?></span>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-3">
            <div class="enterprise-stat-card">
                <div class="enterprise-stat-icon fin-expense">
                    <i data-feather="trending-down"></i>
                </div>
                <div class="enterprise-stat-body">
                    <span class="enterprise-stat-label"><?php echo lang('total_expense_month'); ?></span>
                    <span class="enterprise-stat-value"><?php echo escape_output(finEmptyAmount($month_expense, $fin_company, $has_transactions)); ?></span>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-3">
            <div class="enterprise-stat-card">
                <div class="enterprise-stat-icon fin-today">
                    <i data-feather="calendar"></i>
                </div>
                <div class="enterprise-stat-body">
                    <span class="enterprise-stat-label"><?php echo lang('transactions_today'); ?></span>
                    <span class="enterprise-stat-value"><?php echo escape_output($today_transactions); ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="box-wrapper mt-3">
        <div class="table-box">
            <div class="row m-2">
                <div class="col-sm-12">
                    <h4 class="box-title mb-0"><?php echo lang('recent_transactions'); ?></h4>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('transaction_no'); ?></th>
                        <th><?php echo lang('transaction_type'); ?></th>
                        <th><?php echo lang('category'); ?></th>
                        <th><?php echo lang('amount'); ?></th>
                        <th><?php echo lang('transaction_date'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($recent_transactions && !empty($recent_transactions)) {
                        $i = 1;
                        foreach ($recent_transactions as $tx) {
                            ?>
                            <tr>
                                <td class="c_center"><?php echo escape_output($i++); ?></td>
                                <td><?php echo escape_output($tx->transaction_no); ?></td>
                                <td>
                                    <span class="badge fin-type fin-type-<?php echo escape_output($tx->type); ?>">
                                        <?php echo ($tx->type == 'income') ? lang('income') : lang('expense'); ?>
                                    </span>
                                </td>
                                <td><?php echo escape_output($tx->category_name); ?></td>
                                <td class="<?php echo ($tx->type == 'income') ? 'fin-amount-in' : 'fin-amount-out'; ?>">
                                    <?php echo ($tx->type == 'income' ? '+' : '-'); ?>
                                    <?php echo escape_output(formatAmountForCompany($tx->amount, $fin_company)); ?>
                                </td>
                                <td><?php echo escape_output(date('d M Y', strtotime($tx->transaction_date))); ?></td>
                            </tr>
                            <?php
                        }
                    } else {
                        ?>
                        <tr>
                            <td colspan="6" class="text-center"><?php echo lang('no_transaction_yet'); ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<style>
    .fin-balance { background: #4F46E5; }
    .fin-income { background: #16a34a; }
    .fin-expense { background: #dc2626; }
    .fin-today { background: #0891b2; }
    .fin-type { font-size: 11px; padding: 4px 9px; color: #fff; }
    .fin-type-income { background: #16a34a; }
    .fin-type-expense { background: #dc2626; }
    .fin-amount-in { color: #16a34a; font-weight: 600; }
    .fin-amount-out { color: #dc2626; font-weight: 600; }
</style>
