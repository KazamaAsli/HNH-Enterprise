<section class="main-content-wrapper">
    <?php
    $this->load->view('sales_document/alerts');
    $company = getCompanyInfo();
    ?>

    <section class="content-header">
        <div class="row align-items-center">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('payment_reminders'); ?></h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('payment_reminders'); ?>" data-id_name="datatable">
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
                        <th><?php echo lang('outstanding'); ?></th>
                        <th><?php echo lang('email'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr></thead>
                    <tbody>
                    <?php $number = count($invoices); foreach ($invoices as $invoice): $invoice_encrypted_id = $this->custom->encrypt_decrypt($invoice->id, 'encrypt'); ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($number--); ?></td>
                            <td><b><?php echo escape_output($invoice->customer_name ?: $invoice->billing_name ?: '-'); ?></b></td>
                            <td><?php echo escape_output($invoice->invoice_no); ?></td>
                            <td><?php echo escape_output(date('d M Y', strtotime($invoice->invoice_date))); ?></td>
                            <td><?php echo escape_output(date('d M Y', strtotime($invoice->due_date))); ?></td>
                            <td><b class="text-danger"><?php echo escape_output(formatAmountForCompany($invoice->balance_due, $company)); ?></b></td>
                            <td><?php echo escape_output($invoice->billing_email ?: '-'); ?></td>
                            <td><div class="btn_group_wrap sales-document-actions">
                                <?php if ($invoice->billing_email): ?>
                                    <?php echo form_open(base_url('Receivable/sendReminder/' . $invoice_encrypted_id), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>" onclick="return confirm('<?php echo lang('send_reminder'); ?>?')"><i class="fa fa-envelope"></i> <?php echo lang('send_reminder'); ?></button><?php echo form_close(); ?>
                                <?php else: ?>
                                    <span class="text-muted small"><?php echo lang('customer_email_missing'); ?></span>
                                <?php endif; ?>
                            </div></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($invoices)): ?>
                        <?php $this->load->view('sales_document/empty_table', array('colspan' => 8, 'title' => lang('no_overdue_title'), 'message' => lang('no_overdue_message'))); ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
