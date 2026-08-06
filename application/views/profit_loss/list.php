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
                <h3 class="top-left-header"><?php echo lang('profit_loss'); ?> </h3>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>Profit_loss/index">
                <div class="row m-2 crm-filter-bar">
                    <div class="col-sm-12 col-md-3 mb-2">
                        <input type="date" name="date_from" class="form-control" value="<?php echo escape_output($date_from); ?>">
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <input type="date" name="date_to" class="form-control" value="<?php echo escape_output($date_to); ?>">
                    </div>
                    <div class="col-sm-12 col-md-6 mb-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn bg-blue-btn me-1"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>Profit_loss/index" class="btn bg-blue-btn"><i data-feather="rotate-ccw"></i></a>
                    </div>
                </div>
            </form>

            <div class="row m-2">
                <div class="col-sm-12 col-md-4 mb-2">
                    <div class="p-3 border rounded">
                        <label class="text-muted small"><?php echo lang('total_revenue'); ?></label>
                        <div class="text-success fs-5"><b><?php echo escape_output(formatAmountForCompany($pl['total_revenue'], $company)); ?></b></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 mb-2">
                    <div class="p-3 border rounded">
                        <label class="text-muted small"><?php echo lang('total_expense'); ?></label>
                        <div class="text-danger fs-5"><b><?php echo escape_output(formatAmountForCompany($pl['total_expense'], $company)); ?></b></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 mb-2">
                    <div class="p-3 border rounded">
                        <label class="text-muted small"><?php echo lang('net_income'); ?></label>
                        <div class="<?php echo $pl['net'] >= 0 ? 'text-success' : 'text-danger'; ?> fs-5"><b><?php echo escape_output(formatAmountForCompany($pl['net'], $company)); ?></b></div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('account_code'); ?></th>
                        <th><?php echo lang('account_name'); ?></th>
                        <th><?php echo lang('account_type'); ?></th>
                        <th class="text-end"><?php echo lang('amount'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($pl['rows'] && !empty($pl['rows'])) {
                        $i = count($pl['rows']);
                    }
                    foreach ($pl['rows'] as $item) {
                        ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($i--); ?></td>
                            <td><?php echo escape_output($item->account_code); ?></td>
                            <td><?php echo escape_output($item->account_name); ?></td>
                            <td><span class="badge sales-document-badge <?php echo $item->account_type == 'Revenue' ? 'bg-success' : 'bg-danger'; ?> text-white"><?php echo escape_output($item->account_type == 'Revenue' ? lang('account_type_revenue') : lang('account_type_expense')); ?></span></td>
                            <td class="text-end"><b><?php echo escape_output(formatAmountForCompany($item->amount, $company)); ?></b></td>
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

<?php $this->view('common/footer_js'); ?>
