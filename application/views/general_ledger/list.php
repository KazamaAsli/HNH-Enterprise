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
                <h3 class="top-left-header"><?php echo lang('general_ledger'); ?> </h3>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>General_ledger/index">
                <div class="row m-2 crm-filter-bar">
                    <div class="col-sm-12 col-md-4 mb-2">
                        <select name="account_id" class="form-control select2">
                            <option value=""><?php echo lang('all_accounts'); ?></option>
                            <?php foreach ($accounts as $acc): ?>
                                <option value="<?php echo escape_output($acc->id); ?>" <?php echo (isset($filters['account_id']) && $filters['account_id'] == $acc->id) ? 'selected' : ''; ?>>
                                    <?php echo escape_output($acc->account_code . ' - ' . $acc->account_name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <input type="date" name="date_from" class="form-control" value="<?php echo escape_output($date_from); ?>">
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <input type="date" name="date_to" class="form-control" value="<?php echo escape_output($date_to); ?>">
                    </div>
                    <div class="col-sm-12 col-md-4 mb-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn bg-blue-btn me-1"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>General_ledger/index" class="btn bg-blue-btn"><i data-feather="rotate-ccw"></i></a>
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
                        <th><?php echo lang('journal_no'); ?></th>
                        <th><?php echo lang('journal_date'); ?></th>
                        <th><?php echo lang('source'); ?></th>
                        <th><?php echo lang('note'); ?></th>
                        <th class="text-end"><?php echo lang('debit'); ?></th>
                        <th class="text-end"><?php echo lang('credit'); ?></th>
                        <th class="text-end"><?php echo lang('balance'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($rows && !empty($rows)) {
                        $i = count($rows);
                    }
                    $source_labels = array(
                        'finance_income' => lang('source_finance_income'),
                        'finance_expense' => lang('source_finance_expense'),
                        'sales_invoice' => lang('source_sales_invoice'),
                        'payment' => lang('source_payment'),
                        'manual' => lang('source_manual'),
                        'closing' => lang('source_closing'),
                        'opening' => lang('source_opening'),
                    );
                    foreach ($rows as $item) {
                        $label = isset($source_labels[$item->source_type]) ? $source_labels[$item->source_type] : $item->source_type;
                        ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($i--); ?></td>
                            <td><?php echo escape_output($item->account_code); ?></td>
                            <td><?php echo escape_output($item->account_name); ?></td>
                            <td><?php echo escape_output($item->journal_no); ?></td>
                            <td><?php echo escape_output(date('d M Y', strtotime($item->journal_date))); ?></td>
                            <td><span class="badge sales-document-badge bg-info text-dark"><?php echo escape_output($label); ?></span></td>
                            <td><?php echo escape_output($item->note); ?></td>
                            <td class="text-end"><?php echo (float)$item->debit > 0 ? escape_output(formatAmountForCompany($item->debit, $company)) : '-'; ?></td>
                            <td class="text-end"><?php echo (float)$item->credit > 0 ? escape_output(formatAmountForCompany($item->credit, $company)) : '-'; ?></td>
                            <td class="text-end"><b><?php echo escape_output(formatAmountForCompany($item->balance, $company)); ?></b></td>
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
