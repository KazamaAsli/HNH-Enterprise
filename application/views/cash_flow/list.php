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
    ?>

    <section class="content-header">
        <div class="row">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('cash_flow'); ?> </h3>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>Cash_flow/index">
                <div class="row m-2 crm-filter-bar">
                    <div class="col-sm-12 col-md-3 mb-2">
                        <input type="date" name="date_from" class="form-control" value="<?php echo escape_output($cf['from']); ?>">
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <input type="date" name="date_to" class="form-control" value="<?php echo escape_output($cf['to']); ?>">
                    </div>
                    <div class="col-sm-12 col-md-6 mb-2 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn bg-blue-btn me-1"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>Cash_flow/index" class="btn bg-blue-btn"><i data-feather="rotate-ccw"></i></a>
                    </div>
                </div>
            </form>

            <div class="row m-2">
                <div class="col-sm-12 col-md-4 mb-2">
                    <div class="p-3 border rounded">
                        <label class="text-muted small"><?php echo lang('opening_balance'); ?></label>
                        <div class="fs-5"><b><?php echo escape_output(formatAmountForCompany($cf['opening'], $company)); ?></b></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 mb-2">
                    <div class="p-3 border rounded">
                        <label class="text-muted small"><?php echo lang('net_cash_flow'); ?></label>
                        <div class="<?php echo $cf['net'] >= 0 ? 'text-success' : 'text-danger'; ?> fs-5"><b><?php echo escape_output(formatAmountForCompany($cf['net'], $company)); ?></b></div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4 mb-2">
                    <div class="p-3 border rounded">
                        <label class="text-muted small"><?php echo lang('closing_balance'); ?></label>
                        <div class="text-primary fs-5"><b><?php echo escape_output(formatAmountForCompany($cf['closing'], $company)); ?></b></div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead>
                    <tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('source'); ?></th>
                        <th class="text-end"><?php echo lang('inflow'); ?></th>
                        <th class="text-end"><?php echo lang('outflow'); ?></th>
                        <th class="text-end"><?php echo lang('net'); ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    if ($cf['rows'] && !empty($cf['rows'])) {
                        $i = count($cf['rows']);
                    }
                    foreach ($cf['rows'] as $item) {
                        $label = isset($source_labels[$item->source_type]) ? $source_labels[$item->source_type] : $item->source_type;
                        ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($i--); ?></td>
                            <td><span class="badge sales-document-badge bg-info text-dark"><?php echo escape_output($label); ?></span></td>
                            <td class="text-end text-success"><?php echo $item->inflow > 0 ? escape_output(formatAmountForCompany($item->inflow, $company)) : '-'; ?></td>
                            <td class="text-end text-danger"><?php echo $item->outflow > 0 ? escape_output(formatAmountForCompany($item->outflow, $company)) : '-'; ?></td>
                            <td class="text-end"><b><?php echo escape_output(formatAmountForCompany($item->net, $company)); ?></b></td>
                        </tr>
                        <?php
                    }
                    ?>
                    </tbody>
                    <tfoot>
                    <tr>
                        <th colspan="2" class="text-end"><?php echo lang('total'); ?></th>
                        <th class="text-end"><?php echo escape_output(formatAmountForCompany($cf['inflow'], $company)); ?></th>
                        <th class="text-end"><?php echo escape_output(formatAmountForCompany($cf['outflow'], $company)); ?></th>
                        <th class="text-end"><?php echo escape_output(formatAmountForCompany($cf['net'], $company)); ?></th>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
