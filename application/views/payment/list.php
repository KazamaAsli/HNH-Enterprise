<section class="main-content-wrapper">
    <?php
    $this->load->view('sales_document/alerts');
    $company = getCompanyInfo();
    $payment_statuses = array('Posted', 'Voided');
    ?>

    <section class="content-header">
        <div class="row align-items-center">
            <div class="col-sm-12 col-md-8">
                <h3 class="top-left-header"><?php echo lang('payment_history'); ?></h3>
                <input type="hidden" class="datatable_name" data-title="<?php echo lang('payment_history'); ?>" data-id_name="datatable">
            </div>
            <div class="col-sm-12 col-md-4 text-md-end">
                <a href="<?php echo base_url(); ?>SalesInvoice/index" class="btn bg-blue-btn"><i data-feather="file-text"></i> <?php echo lang('sales_invoices'); ?></a>
            </div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>Payment/index" data-sales-document-form>
                <div class="row m-2 align-items-end">
                    <div class="col-sm-12 col-md-4 mb-2">
                        <label><?php echo lang('search'); ?></label>
                        <input type="text" name="search" class="form-control" placeholder="<?php echo lang('search_payments'); ?>" value="<?php echo escape_output($filters['search']); ?>">
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <label><?php echo lang('payment_status'); ?></label>
                        <select name="status" class="form-control select2">
                            <option value=""><?php echo lang('all_payments'); ?></option>
                            <?php foreach ($payment_statuses as $status): ?>
                                <option value="<?php echo escape_output($status); ?>" <?php echo $filters['status'] === $status ? 'selected' : ''; ?>><?php echo escape_output($status === 'Posted' ? lang('payment_status_posted') : lang('payment_status_voided')); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <label><?php echo lang('start_date'); ?></label>
                        <input type="text" name="date_from" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output($filters['date_from']); ?>">
                    </div>
                    <div class="col-sm-12 col-md-2 mb-2">
                        <label><?php echo lang('end_date'); ?></label>
                        <input type="text" name="date_to" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output($filters['date_to']); ?>">
                    </div>
                    <div class="col-sm-12 mb-2 d-flex gap-2">
                        <button type="submit" class="btn bg-blue-btn" data-loading-text="<?php echo lang('processing'); ?>"><i data-feather="filter"></i> <?php echo lang('filter'); ?></button>
                        <a href="<?php echo base_url(); ?>Payment/index" class="btn btn-default"><i data-feather="rotate-ccw"></i> <?php echo lang('reset'); ?></a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table id="datatable" class="table table-responsive">
                    <thead><tr>
                        <th class="ir_w_1"><?php echo lang('sn'); ?></th>
                        <th><?php echo lang('payment_reference'); ?></th>
                        <th><?php echo lang('payment_date'); ?></th>
                        <th><?php echo lang('invoice_number'); ?></th>
                        <th><?php echo lang('customer'); ?></th>
                        <th><?php echo lang('payment_method'); ?></th>
                        <th><?php echo lang('amount'); ?></th>
                        <th><?php echo lang('finance_reference'); ?></th>
                        <th><?php echo lang('payment_status'); ?></th>
                        <th class="ir_w5_txt_center not-export-col"><?php echo lang('actions'); ?></th>
                    </tr></thead>
                    <tbody>
                    <?php $number = count($payments); foreach ($payments as $payment): $payment_encrypted_id = $this->custom->encrypt_decrypt($payment->id, 'encrypt'); $invoice_encrypted_id = $this->custom->encrypt_decrypt($payment->sales_invoice_id, 'encrypt'); ?>
                        <tr>
                            <td class="c_center"><?php echo escape_output($number--); ?></td>
                            <td><b><?php echo escape_output($payment->payment_reference); ?></b></td>
                            <td><?php echo escape_output(date('d M Y', strtotime($payment->payment_date))); ?></td>
                            <td><?php echo escape_output($payment->invoice_no ?: '-'); ?></td>
                            <td><?php echo escape_output($payment->customer_name ?: $payment->billing_name ?: '-'); ?></td>
                            <td><?php echo escape_output($payment->payment_method ?: '-'); ?></td>
                            <td><?php echo escape_output(formatAmountForCompany($payment->amount, $company)); ?></td>
                            <td><?php echo escape_output($payment->finance_transaction_no ?: '-'); ?></td>
                            <td><span class="badge sales-document-badge <?php echo $payment->status === 'Posted' ? 'bg-success' : 'bg-secondary'; ?>"><?php echo escape_output($payment->status === 'Posted' ? lang('payment_status_posted') : lang('payment_status_voided')); ?></span></td>
                            <td><div class="btn_group_wrap sales-document-actions">
                                <a class="btn btn-info" href="<?php echo base_url(); ?>SalesInvoice/details/<?php echo escape_output($invoice_encrypted_id); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('view_details'); ?>"><i class="fa fa-eye"></i></a>
                                <a class="btn btn-secondary" target="_blank" href="<?php echo base_url(); ?>SalesInvoice/printReceipt/<?php echo escape_output($payment_encrypted_id); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('print_receipt'); ?>"><i class="fa fa-receipt"></i></a>
                            </div></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($payments)): ?>
                        <?php $this->load->view('sales_document/empty_table', array('colspan' => 10, 'title' => lang('no_payments_found_title'), 'message' => lang('no_payments_found_message'))); ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
