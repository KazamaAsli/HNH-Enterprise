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
    $company = getCompanyInfo();
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('accounting_dashboard'); ?></h3>
            </div>
            <div class="col-sm-12 col-md-4 d-flex gap-2">
                <a href="<?php echo base_url(); ?>Chart_of_accounts/index" class="btn bg-blue-btn w-100">
                    <i data-feather="book"></i>
                    <?php echo lang('chart_of_accounts'); ?>
                </a>
                <a href="<?php echo base_url(); ?>Journal/addEdit" class="btn bg-blue-btn w-100">
                    <i data-feather="plus"></i>
                    <?php echo lang('add_journal'); ?>
                </a>
            </div>
        </div>
    </section>

    <div class="row">
        <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="enterprise-stat-card">
                <div class="enterprise-stat-body">
                    <span class="enterprise-stat-label"><?php echo lang('cash_balance'); ?></span>
                    <span class="enterprise-stat-value"><?php echo escape_output(formatAmountForCompany($cash_balance, $company)); ?></span>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="enterprise-stat-card">
                <div class="enterprise-stat-body">
                    <span class="enterprise-stat-label"><?php echo lang('total_accounts'); ?></span>
                    <span class="enterprise-stat-value"><?php echo escape_output(count($accounts)); ?></span>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="enterprise-stat-card">
                <div class="enterprise-stat-body">
                    <span class="enterprise-stat-label"><?php echo lang('total_journals'); ?></span>
                    <span class="enterprise-stat-value"><?php echo escape_output($journal_count); ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-sm-12 col-md-6">
            <div class="box-wrapper">
                <div class="table-box">
                    <div class="row m-2">
                        <div class="col-sm-12">
                            <h4 class="box-title mb-0"><?php echo lang('trial_balance'); ?>
                                <a class="btn btn-sm bg-blue-btn float-end" href="<?php echo base_url(); ?>Trial_balance/index"><?php echo lang('view'); ?></a>
                            </h4>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-responsive">
                            <thead>
                            <tr>
                                <th><?php echo lang('account_code'); ?></th>
                                <th><?php echo lang('account_name'); ?></th>
                                <th class="text-end"><?php echo lang('debit'); ?></th>
                                <th class="text-end"><?php echo lang('credit'); ?></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $tb_debit = 0.0;
                            $tb_credit = 0.0;
                            $shown = 0;
                            foreach ($trial_balance as $tb) {
                                $tb_debit += (float)$tb->total_debit;
                                $tb_credit += (float)$tb->total_credit;
                                if ($shown >= 8) {
                                    continue;
                                }
                                $shown++;
                                ?>
                                <tr>
                                    <td><?php echo escape_output($tb->account_code); ?></td>
                                    <td><?php echo escape_output($tb->account_name); ?></td>
                                    <td class="text-end"><?php echo (float)$tb->total_debit > 0 ? escape_output(formatAmountForCompany($tb->total_debit, $company)) : '-'; ?></td>
                                    <td class="text-end"><?php echo (float)$tb->total_credit > 0 ? escape_output(formatAmountForCompany($tb->total_credit, $company)) : '-'; ?></td>
                                </tr>
                                <?php
                            }
                            if ($shown === 0) {
                                ?>
                                <tr><td colspan="4" class="text-center"><?php echo lang('no_data_yet'); ?></td></tr>
                                <?php
                            }
                            ?>
                            </tbody>
                            <tfoot>
                            <tr>
                                <th colspan="2" class="text-end"><?php echo lang('total'); ?></th>
                                <th class="text-end"><?php echo escape_output(formatAmountForCompany($tb_debit, $company)); ?></th>
                                <th class="text-end"><?php echo escape_output(formatAmountForCompany($tb_credit, $company)); ?></th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6">
            <div class="box-wrapper">
                <div class="table-box">
                    <div class="row m-2">
                        <div class="col-sm-12">
                            <h4 class="box-title mb-0"><?php echo lang('profit_loss'); ?>
                                <a class="btn btn-sm bg-blue-btn float-end" href="<?php echo base_url(); ?>Profit_loss/index"><?php echo lang('view'); ?></a>
                            </h4>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-responsive">
                            <thead>
                            <tr>
                                <th><?php echo lang('account_name'); ?></th>
                                <th class="text-end"><?php echo lang('amount'); ?></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $pl_shown = 0;
                            foreach ($profit_loss['rows'] as $pl) {
                                if ($pl_shown >= 8) {
                                    continue;
                                }
                                $pl_shown++;
                                ?>
                                <tr>
                                    <td><?php echo escape_output($pl->account_name); ?></td>
                                    <td class="text-end <?php echo $pl->amount >= 0 ? 'text-success' : 'text-danger'; ?>">
                                        <?php echo escape_output(formatAmountForCompany($pl->amount, $company)); ?>
                                    </td>
                                </tr>
                                <?php
                            }
                            if ($pl_shown === 0) {
                                ?>
                                <tr><td colspan="2" class="text-center"><?php echo lang('no_data_yet'); ?></td></tr>
                                <?php
                            }
                            ?>
                            </tbody>
                            <tfoot>
                            <tr>
                                <th class="text-end"><?php echo lang('net_income'); ?></th>
                                <th class="text-end <?php echo $profit_loss['net'] >= 0 ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo escape_output(formatAmountForCompany($profit_loss['net'], $company)); ?>
                                </th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="box-wrapper mt-3">
        <div class="table-box">
            <div class="row m-2">
                <div class="col-sm-12">
                    <h4 class="box-title mb-0"><?php echo lang('quick_links'); ?></h4>
                </div>
            </div>
            <div class="row m-2 g-2">
                <div class="col-sm-12 col-md-3">
                    <a href="<?php echo base_url(); ?>General_ledger/index" class="btn bg-blue-btn w-100"><i data-feather="list"></i> <?php echo lang('general_ledger'); ?></a>
                </div>
                <div class="col-sm-12 col-md-3">
                    <a href="<?php echo base_url(); ?>Balance_sheet/index" class="btn bg-blue-btn w-100"><i data-feather="bar-chart-2"></i> <?php echo lang('balance_sheet'); ?></a>
                </div>
                <div class="col-sm-12 col-md-3">
                    <a href="<?php echo base_url(); ?>Cash_flow/index" class="btn bg-blue-btn w-100"><i data-feather="activity"></i> <?php echo lang('cash_flow'); ?></a>
                </div>
                <div class="col-sm-12 col-md-3">
                    <a href="<?php echo base_url(); ?>Closing/index" class="btn bg-blue-btn w-100"><i data-feather="lock"></i> <?php echo lang('closing'); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>
