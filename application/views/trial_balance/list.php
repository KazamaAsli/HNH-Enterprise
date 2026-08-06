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
    $total_debit = 0.0;
    $total_credit = 0.0;
    foreach ($rows as $row) {
        $total_debit += (float)$row->total_debit;
        $total_credit += (float)$row->total_credit;
    }
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('trial_balance'); ?> </h3>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>Trial_balance/index">
                <div class="row m-2 crm-filter-bar">
                    <div class="col-sm-12 col-md-3 mb-2">
                        <input type="date" name="date_from" class="form-control" value="<?php echo escape_output($date_from); ?>">
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <input type="date" name="date_to" class="form-control" value="<?php echo escape_output($date_to); ?>">
                    </div>
                    <div class="col-sm-12 col-md-6 mb-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn bg-blue-btn me-1"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>Trial_balance/index" class="btn bg-blue-btn"><i data-feather="rotate-ccw"></i></a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('account_code'); ?></th>
                        <th><?php echo lang('account_name'); ?></th>
                        <th><?php echo lang('account_type'); ?></th>
                        <th class="text-end"><?php echo lang('debit'); ?></th>
                        <th class="text-end"><?php echo lang('credit'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($rows && !empty($rows)) {
                        $i = count($rows);
                    }
                    foreach ($rows as $item) {
                        ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($i--); ?></td>
                            <td><?php echo escape_output($item->account_code); ?></td>
                            <td><?php echo escape_output($item->account_name); ?></td>
                            <td><span class="badge sales-document-badge bg-info text-dark"><?php echo escape_output($item->account_type); ?></span></td>
                            <td class="text-end"><?php echo (float)$item->total_debit > 0 ? escape_output(formatAmountForCompany($item->total_debit, $company)) : '-'; ?></td>
                            <td class="text-end"><?php echo (float)$item->total_credit > 0 ? escape_output(formatAmountForCompany($item->total_credit, $company)) : '-'; ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                    </tbody>
                    <tfoot>
                    <tr>
                        <th colspan="4" class="text-end"><?php echo lang('total'); ?></th>
                        <th class="text-end"><?php echo escape_output(formatAmountForCompany($total_debit, $company)); ?></th>
                        <th class="text-end"><?php echo escape_output(formatAmountForCompany($total_credit, $company)); ?></th>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
