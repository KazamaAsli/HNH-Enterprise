<section class="main-content-wrapper">
    <?php
    $this->load->view('sales_document/alerts');
    $company = getCompanyInfo();
    ?>

    <section class="content-header">
        <div class="row align-items-center">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('customer_balance'); ?></h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('customer_balance'); ?>" data-id_name="datatable">
            </div>
            <div class="col-sm-12 col-md-4 text-md-end">
                <a href="<?php echo base_url(); ?>Receivable/aging" class="btn btn-default"><i data-feather="clock"></i> <?php echo lang('aging_report'); ?></a>
                <a href="<?php echo base_url(); ?>Receivable/reminder" class="btn btn-default"><i data-feather="bell"></i> <?php echo lang('payment_reminders'); ?></a>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead><tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('customer'); ?></th>
                        <th><?php echo lang('customer_code'); ?></th>
                        <th><?php echo lang('phone'); ?></th>
                        <th><?php echo lang('email'); ?></th>
                        <th><?php echo lang('invoice_count'); ?></th>
                        <th><?php echo lang('total_invoiced'); ?></th>
                        <th><?php echo lang('total_paid'); ?></th>
                        <th><?php echo lang('outstanding'); ?></th>
                    </tr></thead>
                    <tbody>
                    <?php $number = count($receivables); foreach ($receivables as $receivable): ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($number--); ?></td>
                            <td><b><?php echo escape_output($receivable->company_name ?: '-'); ?></b></td>
                            <td><?php echo escape_output($receivable->customer_code ?: '-'); ?></td>
                            <td><?php echo escape_output($receivable->phone ?: '-'); ?></td>
                            <td><?php echo escape_output($receivable->email ?: '-'); ?></td>
                            <td><?php echo escape_output((int)$receivable->invoice_count); ?></td>
                            <td><?php echo escape_output(formatAmountForCompany($receivable->total_invoiced, $company)); ?></td>
                            <td><?php echo escape_output(formatAmountForCompany($receivable->total_paid, $company)); ?></td>
                            <td><b class="text-danger"><?php echo escape_output(formatAmountForCompany($receivable->balance_due, $company)); ?></b></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($receivables)): ?>
                        <?php $this->load->view('sales_document/empty_table', array('colspan' => 9, 'title' => lang('no_receivables_title'), 'message' => lang('no_receivables_message'))); ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
