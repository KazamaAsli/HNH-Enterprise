<section class="main-content-wrapper">
    <?php
    $this->load->view('sales_document/alerts');
    $company = getCompanyInfo();
    $today = new DateTime('today');
    $buckets = array('current', 'age_1_30', 'age_31_60', 'age_61_90', 'age_90_plus');
    ?>

    <section class="content-header">
        <div class="row align-items-center">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('aging_report'); ?></h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('aging_report'); ?>" data-id_name="datatable">
            </div>
            <div class="col-sm-12 col-md-4 text-md-end">
                <a href="<?php echo base_url(); ?>Receivable/index" class="btn btn-default"><i data-feather="arrow-left"></i> <?php echo lang('customer_balance'); ?></a>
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
                        <th><?php echo lang('invoice_number'); ?></th>
                        <th><?php echo lang('invoice_date'); ?></th>
                        <th><?php echo lang('due_date'); ?></th>
                        <th><?php echo lang('days_overdue'); ?></th>
                        <th><?php echo lang('current'); ?></th>
                        <th><?php echo lang('age_1_30'); ?></th>
                        <th><?php echo lang('age_31_60'); ?></th>
                        <th><?php echo lang('age_61_90'); ?></th>
                        <th><?php echo lang('age_90_plus'); ?></th>
                        <th><?php echo lang('outstanding'); ?></th>
                    </tr></thead>
                    <tbody>
                    <?php $number = count($invoices); foreach ($invoices as $invoice):
                        $due = $invoice->due_date ? new DateTime($invoice->due_date) : ($invoice->invoice_date ? new DateTime($invoice->invoice_date) : $today);
                        $days = (int)$today->diff($due)->format('%r%a');
                        $bucket = $days <= 0 ? 'current' : ($days <= 30 ? 'age_1_30' : ($days <= 60 ? 'age_31_60' : ($days <= 90 ? 'age_61_90' : 'age_90_plus')));
                    ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($number--); ?></td>
                            <td><b><?php echo escape_output($invoice->customer_name ?: '-'); ?></b></td>
                            <td><?php echo escape_output($invoice->invoice_no); ?></td>
                            <td><?php echo escape_output(date('d M Y', strtotime($invoice->invoice_date))); ?></td>
                            <td><?php echo $invoice->due_date ? escape_output(date('d M Y', strtotime($invoice->due_date))) : '-'; ?></td>
                            <td><?php echo escape_output($days > 0 ? $days : '-'); ?></td>
                            <?php foreach ($buckets as $key): ?>
                                <td><?php echo $key === $bucket ? escape_output(formatAmountForCompany($invoice->balance_due, $company)) : '0.00'; ?></td>
                            <?php endforeach; ?>
                            <td><b class="text-danger"><?php echo escape_output(formatAmountForCompany($invoice->balance_due, $company)); ?></b></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($invoices)): ?>
                        <?php $this->load->view('sales_document/empty_table', array('colspan' => 12, 'title' => lang('no_aging_title'), 'message' => lang('no_aging_message'))); ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
