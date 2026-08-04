<section class="main-content-wrapper">
    <?php
    $this->load->view('sales_document/alerts');
    $company = getCompanyInfo();
    $encrypted_id = $this->custom->encrypt_decrypt($item->id, 'encrypt');
    $status_meta = salesDocumentStatusMeta('sales_invoice', $item->status);
    ?>
    <section class="content-header">
        <div class="row align-items-center">
            <div class="col-sm-12 col-md-6"><h3 class="top-left-header"><?php echo lang('sales_invoice_details'); ?></h3></div>
            <div class="col-sm-12 col-md-6 sales-document-header-actions">
                <?php if ($item->status === 'Draft' && checkAccess('461', 'update')): ?>
                    <?php echo form_open(base_url('SalesInvoice/issue/' . $encrypted_id), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><button type="submit" class="btn btn-success" data-loading-text="<?php echo lang('processing'); ?>" onclick="return confirm('<?php echo lang('issue_invoice_confirm'); ?>')"><i data-feather="send"></i> <?php echo lang('issue_invoice'); ?></button><?php echo form_close(); ?>
                <?php endif; ?>
                <?php if (in_array($item->status, array('Draft', 'Unpaid'), true) && (float)$item->paid_amount == 0 && checkAccess('461', 'cancel')): ?>
                    <?php echo form_open(base_url('SalesInvoice/cancel/' . $encrypted_id), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><button type="submit" class="btn btn-danger" data-loading-text="<?php echo lang('processing'); ?>" onclick="return confirm('<?php echo lang('cancel_invoice_confirm'); ?>')"><i data-feather="x-circle"></i> <?php echo lang('cancel_invoice'); ?></button><?php echo form_close(); ?>
                <?php endif; ?>
                <a target="_blank" href="<?php echo base_url(); ?>SalesInvoice/printInvoice/<?php echo escape_output($encrypted_id); ?>" class="btn btn-secondary"><i data-feather="printer"></i> <?php echo lang('print_invoice'); ?></a>
                <a href="<?php echo base_url(); ?>SalesInvoice/index" class="btn btn-default"><i data-feather="arrow-left"></i> <?php echo lang('back'); ?></a>
            </div>
        </div>
    </section>

    <div class="box-wrapper"><div class="table-box">
        <div class="row m-2 align-items-center"><div class="col-sm-12 col-md-8"><h4 class="box-title mb-0"><i data-feather="file-text"></i> <?php echo lang('invoice_number'); ?>: <b><?php echo escape_output($item->invoice_no); ?></b></h4></div><div class="col-sm-12 col-md-4 text-md-end"><span class="badge sales-document-badge <?php echo escape_output($status_meta['class']); ?>"><?php echo escape_output($status_meta['label']); ?></span></div></div>
        <div class="row m-2">
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('invoice_date'); ?></label><div><b><?php echo escape_output(date('d M Y', strtotime($item->invoice_date))); ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('due_date'); ?></label><div><b><?php echo $item->due_date ? escape_output(date('d M Y', strtotime($item->due_date))) : '-'; ?></b></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('sales_order'); ?></label><div><a href="<?php echo base_url(); ?>SalesOrder/details/<?php echo escape_output($this->custom->encrypt_decrypt($item->sales_order_id, 'encrypt')); ?>"><b><?php echo escape_output($item->sales_order_no); ?></b></a></div></div>
            <div class="col-sm-12 col-md-3 mb-2"><label class="text-muted small"><?php echo lang('quotation_reference'); ?></label><div><a href="<?php echo base_url(); ?>Quotation/details/<?php echo escape_output($this->custom->encrypt_decrypt($item->quotation_id, 'encrypt')); ?>"><b><?php echo escape_output($item->quotation_no ?: '-'); ?></b></a></div></div>
        </div>
    </div></div>

    <div class="box-wrapper mt-3"><div class="table-box">
        <div class="row m-2"><div class="col-sm-12"><h4 class="box-title"><i data-feather="user"></i> <?php echo lang('billing_information'); ?></h4></div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('company_name'); ?></label><div><b><?php echo escape_output($item->billing_name ?: '-'); ?></b></div></div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('contact_person'); ?></label><div><?php echo escape_output($item->billing_contact ?: '-'); ?></div></div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('phone'); ?></label><div><?php echo escape_output($item->billing_phone ?: '-'); ?></div></div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('email'); ?></label><div><?php echo escape_output($item->billing_email ?: '-'); ?></div></div>
            <div class="col-sm-12 col-md-8 mb-2"><label class="text-muted small"><?php echo lang('address'); ?></label><div><?php echo escape_output($item->billing_address ?: '-'); ?></div></div>
            <?php if ($item->notes): ?><div class="col-sm-12"><label class="text-muted small"><?php echo lang('notes'); ?></label><div><?php echo escape_output($item->notes); ?></div></div><?php endif; ?>
        </div>
    </div></div>

    <div class="box-wrapper mt-3"><div class="table-box">
        <div class="row m-2"><div class="col-sm-12"><h4 class="box-title"><i data-feather="list"></i> <?php echo lang('detail_items'); ?></h4></div></div>
        <div class="table-responsive"><table class="table table-responsive"><thead><tr><th><?php echo lang('sn'); ?></th><th><?php echo lang('product_service'); ?></th><th><?php echo lang('item_name'); ?></th><th><?php echo lang('description'); ?></th><th><?php echo lang('qty'); ?></th><th><?php echo lang('price'); ?></th><th><?php echo lang('discount'); ?></th><th><?php echo lang('subtotal'); ?></th></tr></thead><tbody>
        <?php $number = 1; foreach ($items as $line): ?><tr><td><?php echo escape_output($number++); ?></td><td><?php echo escape_output($line->product_name ?: '-'); ?></td><td><?php echo escape_output($line->item_name ?: '-'); ?></td><td><?php echo escape_output($line->description ?: '-'); ?></td><td><?php echo escape_output(number_format((float)$line->qty, 2)); ?></td><td><?php echo escape_output(formatAmountForCompany($line->price, $company)); ?></td><td><?php echo escape_output(formatAmountForCompany($line->discount, $company)); ?></td><td><b><?php echo escape_output(formatAmountForCompany($line->subtotal, $company)); ?></b></td></tr><?php endforeach; ?>
        <?php if (empty($items)): ?><?php $this->load->view('sales_document/empty_table', array('colspan' => 8, 'title' => lang('no_items_title'), 'message' => lang('no_items_message'))); ?><?php endif; ?>
        </tbody></table></div>
        <div class="row m-2"><div class="col-sm-12 col-lg-5 offset-lg-7"><table class="table sales-document-summary"><tbody>
            <tr><td><?php echo lang('subtotal'); ?></td><td class="text-end"><?php echo escape_output(formatAmountForCompany($item->subtotal, $company)); ?></td></tr>
            <tr><td><?php echo lang('discount'); ?></td><td class="text-end"><?php echo escape_output(formatAmountForCompany($item->total_discount, $company)); ?></td></tr>
            <tr><td><?php echo lang('ppn'); ?> (<?php echo escape_output(number_format((float)$item->ppn_percent, 2)); ?>%)</td><td class="text-end"><?php echo escape_output(formatAmountForCompany($item->tax_amount, $company)); ?></td></tr>
            <tr><td><?php echo lang('shipping_cost'); ?></td><td class="text-end"><?php echo escape_output(formatAmountForCompany($item->shipping_cost, $company)); ?></td></tr>
            <tr class="fw-bold sales-document-grand-total"><td><?php echo lang('grand_total'); ?></td><td class="text-end text-primary"><?php echo escape_output(formatAmountForCompany($item->grand_total, $company)); ?></td></tr>
        </tbody></table></div></div>
    </div></div>

    <div class="box-wrapper mt-3"><div class="table-box">
        <div class="row m-2"><div class="col-sm-12 col-md-8"><h4 class="box-title"><i data-feather="credit-card"></i> <?php echo lang('payment_summary'); ?></h4></div>
            <div class="col-sm-12 col-md-4 text-md-end">
                <?php if (in_array($item->status, array('Unpaid', 'Partially Paid'), true) && checkAccess('461', 'update')): ?>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#recordPaymentModal"><i data-feather="plus"></i> <?php echo lang('record_payment'); ?></button>
                <?php endif; ?>
            </div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('grand_total'); ?></label><div><b><?php echo escape_output(formatAmountForCompany($item->grand_total, $company)); ?></b></div></div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('paid_amount'); ?></label><div class="text-success"><b><?php echo escape_output(formatAmountForCompany($item->paid_amount, $company)); ?></b></div></div>
            <div class="col-sm-12 col-md-4 mb-2"><label class="text-muted small"><?php echo lang('balance_due'); ?></label><div class="text-danger"><b><?php echo escape_output(formatAmountForCompany($item->balance_due, $company)); ?></b></div></div>
        </div>
        <?php if (!empty($payments)): ?><div class="table-responsive"><table class="table"><thead><tr><th><?php echo lang('payment_reference'); ?></th><th><?php echo lang('date'); ?></th><th><?php echo lang('payment_method'); ?></th><th><?php echo lang('amount'); ?></th><th><?php echo lang('finance_reference'); ?></th><th><?php echo lang('payment_status'); ?></th><th class="not-export-col"><?php echo lang('actions'); ?></th></tr></thead><tbody><?php foreach ($payments as $payment): $payment_encrypted_id = $this->custom->encrypt_decrypt($payment->id, 'encrypt'); $is_posted = $payment->status === 'Posted'; ?><tr>
            <td><b><?php echo escape_output($payment->payment_reference); ?></b></td>
            <td><?php echo escape_output(date('d M Y', strtotime($payment->payment_date))); ?></td>
            <td><?php echo escape_output($payment->payment_method ?: '-'); ?></td>
            <td><?php echo escape_output(formatAmountForCompany($payment->amount, $company)); ?></td>
            <td><?php echo escape_output($payment->finance_transaction_no ?: '-'); ?></td>
            <td><span class="badge sales-document-badge <?php echo $is_posted ? 'bg-success' : 'bg-secondary'; ?>"><?php echo escape_output($is_posted ? lang('payment_status_posted') : lang('payment_status_voided')); ?></span></td>
            <td><div class="btn_group_wrap sales-document-actions">
                <?php if ($is_posted): ?>
                    <a class="btn btn-secondary" target="_blank" href="<?php echo base_url(); ?>SalesInvoice/printReceipt/<?php echo escape_output($payment_encrypted_id); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('print_receipt'); ?>"><i class="fa fa-receipt"></i></a>
                    <?php if (checkAccess('461', 'update')): ?>
                    <?php echo form_open(base_url('SalesInvoice/voidPayment/' . $payment_encrypted_id), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><input type="hidden" name="invoice_id" value="<?php echo escape_output($encrypted_id); ?>"><button type="submit" class="btn btn-warning" data-loading-text="<?php echo lang('processing'); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('void_payment'); ?>" onclick="return confirm('<?php echo lang('void_payment_confirm'); ?>')"><i class="fa fa-ban"></i></button><?php echo form_close(); ?>
                    <?php echo form_open(base_url('SalesInvoice/refund/' . $payment_encrypted_id), array('class' => 'd-inline', 'data-sales-document-form' => '')); ?><input type="hidden" name="invoice_id" value="<?php echo escape_output($encrypted_id); ?>"><button type="submit" class="btn btn-danger" data-loading-text="<?php echo lang('processing'); ?>" data-bs-toggle="tooltip" data-bs-original-title="<?php echo lang('refund_payment'); ?>" onclick="return confirm('<?php echo lang('refund_payment_confirm'); ?>')"><i class="fa fa-undo"></i></button><?php echo form_close(); ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div></td>
        </tr><?php endforeach; ?></tbody></table></div><?php else: ?><div class="sales-document-empty text-center m-2" role="status"><i data-feather="credit-card" aria-hidden="true"></i><strong><?php echo lang('no_payments_title'); ?></strong><span><?php echo lang('no_payments_message'); ?></span></div><?php endif; ?>
    </div></div>

    <?php if (in_array($item->status, array('Unpaid', 'Partially Paid'), true) && checkAccess('461', 'update')): ?>
    <div class="modal fade" id="recordPaymentModal" tabindex="-1" role="dialog" aria-labelledby="recordPaymentModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document"><div class="modal-content">
            <?php echo form_open(base_url('SalesInvoice/addPayment/' . $encrypted_id), array('data-sales-document-form' => '')); ?>
            <div class="modal-header"><h5 class="modal-title" id="recordPaymentModalLabel"><i data-feather="credit-card"></i> <?php echo lang('record_payment'); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-12 col-md-6 mb-2"><label><?php echo lang('payment_reference'); ?> <span class="text-danger">*</span></label><input type="text" name="payment_reference" class="form-control" required maxlength="60" placeholder="PAY-000001"></div>
                    <div class="col-sm-12 col-md-6 mb-2"><label><?php echo lang('payment_date'); ?> <span class="text-danger">*</span></label><input type="text" name="payment_date" class="form-control customDatepicker" required placeholder="yyyy-mm-dd" value="<?php echo date('Y-m-d'); ?>"></div>
                    <div class="col-sm-12 col-md-6 mb-2"><label><?php echo lang('payment_amount'); ?> <span class="text-danger">*</span></label><input type="number" name="amount" class="form-control" required min="0.01" step="0.01" max="<?php echo escape_output($item->balance_due); ?>"></div>
                    <div class="col-sm-12 col-md-6 mb-2"><label><?php echo lang('payment_method'); ?></label><input type="text" name="payment_method" class="form-control" maxlength="50" placeholder="<?php echo lang('payment_method'); ?>"></div>
                    <div class="col-sm-12 mb-2"><label><?php echo lang('finance_reference'); ?></label>
                        <select name="finance_transaction_id" class="form-control select2">
                            <option value=""><?php echo lang('select_income_transaction'); ?></option>
                            <?php foreach ($eligible_income as $income): ?>
                                <option value="<?php echo escape_output($income->id); ?>"><?php echo escape_output($income->transaction_no . ' - ' . date('d M Y', strtotime($income->transaction_date)) . ' - ' . formatAmountForCompany($income->amount, $company) . ($income->category_name ? ' (' . $income->category_name . ')' : '')); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted"><?php echo lang('select_income_transaction_hint'); ?></small>
                        <?php if (empty($eligible_income)): ?><div class="text-warning mt-1"><small><?php echo lang('no_eligible_income_transactions'); ?></small></div><?php endif; ?>
                    </div>
                    <div class="col-sm-12 mb-2"><label><?php echo lang('notes'); ?></label><textarea name="notes" class="form-control" rows="2" maxlength="255"></textarea></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-default" data-bs-dismiss="modal"><?php echo lang('close'); ?></button><button type="submit" class="btn btn-primary" data-loading-text="<?php echo lang('processing'); ?>"><?php echo lang('record_payment'); ?></button></div>
            <?php echo form_close(); ?>
        </div></div>
    </div>
    <?php endif; ?>

    <div class="box-wrapper mt-3"><div class="table-box"><div class="row m-2"><div class="col-sm-12"><h4 class="box-title"><i data-feather="clock"></i> <?php echo lang('timeline'); ?></h4></div></div><div class="table-responsive"><table class="table"><thead><tr><th><?php echo lang('date'); ?></th><th><?php echo lang('status'); ?></th><th><?php echo lang('notes'); ?></th><th><?php echo lang('updated_by'); ?></th></tr></thead><tbody>
    <?php foreach ($timeline as $event): $event_meta = salesDocumentStatusMeta('sales_invoice', $event->new_status); ?><tr><td><?php echo escape_output(date('d M Y H:i', strtotime($event->changed_date))); ?></td><td><span class="badge sales-document-badge <?php echo escape_output($event_meta['class']); ?>"><?php echo escape_output($event_meta['label']); ?></span></td><td><?php echo escape_output($event->notes ?: '-'); ?></td><td><?php echo escape_output($event->changed_by_name ?: '-'); ?></td></tr><?php endforeach; ?>
    <?php if (empty($timeline)): ?><?php $this->load->view('sales_document/empty_table', array('colspan' => 4, 'title' => lang('no_timeline_title'), 'message' => lang('no_timeline_message'), 'icon' => 'clock')); ?><?php endif; ?>
    </tbody></table></div></div></div>
</section>
