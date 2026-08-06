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
                <h3 class="top-left-header"><?php echo lang('balance_sheet'); ?> </h3>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>Balance_sheet/index">
                <div class="row m-2 crm-filter-bar">
                    <div class="col-sm-12 col-md-4 mb-2">
                        <input type="date" name="as_of" class="form-control" value="<?php echo escape_output($bs['as_of']); ?>">
                    </div>
                    <div class="col-sm-12 col-md-4 mb-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn bg-blue-btn me-1"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>Balance_sheet/index" class="btn bg-blue-btn"><i data-feather="rotate-ccw"></i></a>
                    </div>
                </div>
            </form>

            <div class="row m-2">
                <div class="col-sm-12 col-md-6 mb-2">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                            <tr><th colspan="2" class="bg-primary text-white"><?php echo lang('assets'); ?></th></tr>
                            <tr><th><?php echo lang('account_name'); ?></th><th class="text-end"><?php echo lang('balance'); ?></th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($bs['assets'] as $item): ?>
                                <tr>
                                    <td><?php echo escape_output($item->account_code . ' - ' . $item->account_name); ?></td>
                                    <td class="text-end"><?php echo escape_output(formatAmountForCompany($item->balance, $company)); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                            <tr>
                                <th class="text-end"><?php echo lang('total_assets'); ?></th>
                                <th class="text-end"><?php echo escape_output(formatAmountForCompany($bs['total_assets'], $company)); ?></th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 mb-2">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                            <tr><th colspan="2" class="bg-warning text-dark"><?php echo lang('liabilities'); ?></th></tr>
                            <tr><th><?php echo lang('account_name'); ?></th><th class="text-end"><?php echo lang('balance'); ?></th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($bs['liabilities'] as $item): ?>
                                <tr>
                                    <td><?php echo escape_output($item->account_code . ' - ' . $item->account_name); ?></td>
                                    <td class="text-end"><?php echo escape_output(formatAmountForCompany($item->balance, $company)); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                            <tr>
                                <th class="text-end"><?php echo lang('total_liabilities'); ?></th>
                                <th class="text-end"><?php echo escape_output(formatAmountForCompany($bs['total_liabilities'], $company)); ?></th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                            <tr><th colspan="2" class="bg-success text-white"><?php echo lang('equity'); ?></th></tr>
                            <tr><th><?php echo lang('account_name'); ?></th><th class="text-end"><?php echo lang('balance'); ?></th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($bs['equity'] as $item): ?>
                                <tr>
                                    <td><?php echo escape_output($item->account_code . ' - ' . $item->account_name); ?></td>
                                    <td class="text-end"><?php echo escape_output(formatAmountForCompany($item->balance, $company)); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr>
                                <td><?php echo lang('net_income'); ?></td>
                                <td class="text-end"><?php echo escape_output(formatAmountForCompany($bs['net_income'], $company)); ?></td>
                            </tr>
                            </tbody>
                            <tfoot>
                            <tr>
                                <th class="text-end"><?php echo lang('total_equity'); ?></th>
                                <th class="text-end"><?php echo escape_output(formatAmountForCompany($bs['retained_earnings'], $company)); ?></th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
