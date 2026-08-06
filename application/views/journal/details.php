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
    $source_labels = array(
        'finance_income' => lang('source_finance_income'),
        'finance_expense' => lang('source_finance_expense'),
        'sales_invoice' => lang('source_sales_invoice'),
        'payment' => lang('source_payment'),
        'manual' => lang('source_manual'),
        'closing' => lang('source_closing'),
        'opening' => lang('source_opening'),
    );
    $total_debit = 0.0;
    $total_credit = 0.0;
    foreach ($lines as $line) {
        $total_debit += (float)$line->debit;
        $total_credit += (float)$line->credit;
    }
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('journal_details'); ?> </h3>
            </div>
            <div class="col-sm-12 col-md-4">
                <a href="<?php echo base_url(); ?>Journal/index" class="btn bg-blue-btn w-100">
                    <i data-feather="arrow-left"></i>
                    <?php echo lang('back_to_journals'); ?>
                </a>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <div class="row m-2">
                <div class="col-sm-12 col-md-3 mb-2">
                    <label class="text-muted small"><?php echo lang('journal_no'); ?></label>
                    <div><b><?php echo escape_output($item->journal_no); ?></b></div>
                </div>
                <div class="col-sm-12 col-md-3 mb-2">
                    <label class="text-muted small"><?php echo lang('journal_date'); ?></label>
                    <div><b><?php echo escape_output(date('d M Y', strtotime($item->journal_date))); ?></b></div>
                </div>
                <div class="col-sm-12 col-md-3 mb-2">
                    <label class="text-muted small"><?php echo lang('source'); ?></label>
                    <div><span class="badge sales-document-badge bg-info text-dark"><?php echo escape_output(isset($source_labels[$item->source_type]) ? $source_labels[$item->source_type] : $item->source_type); ?></span></div>
                </div>
                <div class="col-sm-12 col-md-3 mb-2">
                    <label class="text-muted small"><?php echo lang('created_by'); ?></label>
                    <div><b><?php echo escape_output($item->created_by_name); ?></b></div>
                </div>
                <div class="col-sm-12 col-md-12 mb-2">
                    <label class="text-muted small"><?php echo lang('note'); ?></label>
                    <div><?php echo escape_output($item->note); ?></div>
                </div>
            </div>

            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('account_code'); ?></th>
                        <th><?php echo lang('account_name'); ?></th>
                        <th class="text-end"><?php echo lang('debit'); ?></th>
                        <th class="text-end"><?php echo lang('credit'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $n = 1;
                    foreach ($lines as $line) {
                        ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($n++); ?></td>
                            <td><?php echo escape_output($line->account_code); ?></td>
                            <td><?php echo escape_output($line->account_name); ?></td>
                            <td class="text-end"><?php echo (float)$line->debit > 0 ? escape_output(formatAmountForCompany($line->debit, $company)) : '-'; ?></td>
                            <td class="text-end"><?php echo (float)$line->credit > 0 ? escape_output(formatAmountForCompany($line->credit, $company)) : '-'; ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                    </tbody>
                    <tfoot>
                    <tr>
                        <th colspan="3" class="text-end"><?php echo lang('total'); ?></th>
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
