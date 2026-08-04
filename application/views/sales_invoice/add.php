<section class="main-content-wrapper">
    <?php
    $inline_error = isset($additional_error) ? $additional_error : '';
    $this->load->view('sales_document/alerts', compact('inline_error'));
    $company = getCompanyInfo();
    ?>
    <section class="content-header">
        <div class="row align-items-center">
            <div class="col-sm-12 col-md-8"><h3 class="top-left-header"><?php echo lang('add_sales_invoice'); ?></h3></div>
            <div class="col-sm-12 col-md-4 text-md-end"><a href="<?php echo base_url(); ?>SalesInvoice/index" class="btn btn-default"><i data-feather="arrow-left"></i> <?php echo lang('back'); ?></a></div>
        </div>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <form method="get" action="<?php echo base_url(); ?>SalesInvoice/add" data-sales-document-form>
                <div class="row m-2 align-items-end">
                    <div class="col-sm-12 col-md-9 mb-2">
                        <label><?php echo lang('select_eligible_sales_order'); ?></label>
                        <select name="source" class="form-control select2" required>
                            <option value=""><?php echo lang('Select'); ?></option>
                            <?php foreach ($eligible_sales_orders as $sales_order): $token = $this->custom->encrypt_decrypt($sales_order->id, 'encrypt'); ?>
                                <option value="<?php echo escape_output($token); ?>" <?php echo $source && (string)$source->id === (string)$sales_order->id ? 'selected' : ''; ?>><?php echo escape_output($sales_order->sales_order_no . ' - ' . $sales_order->customer_code . ' ' . $sales_order->customer_name . ' - ' . formatAmountForCompany($sales_order->grand_total, $company)); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2"><button type="submit" class="btn bg-blue-btn w-100" data-loading-text="<?php echo lang('processing'); ?>"><i data-feather="search"></i> <?php echo lang('choose_sales_order'); ?></button></div>
                </div>
            </form>
            <?php if (empty($eligible_sales_orders) && !$source): ?>
                <div class="sales-document-empty text-center m-2" role="status"><i data-feather="inbox" aria-hidden="true"></i><strong><?php echo lang('no_eligible_sales_orders'); ?></strong><span><?php echo lang('no_eligible_sales_orders_hint'); ?></span></div>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($source): ?>
    <div class="box-wrapper mt-3">
        <div class="table-box">
            <?php echo form_open(base_url('SalesInvoice/add'), array('data-sales-document-form' => '')); ?>
            <input type="hidden" name="sales_order_id" value="<?php echo escape_output($source->id); ?>">
            <div class="row m-2">
                <div class="col-sm-12"><h4 class="box-title"><i data-feather="file-text"></i> <?php echo lang('invoice_information'); ?></h4></div>
                <div class="col-sm-12 col-md-3 mb-2"><label><?php echo lang('sales_order_number'); ?></label><input class="form-control" value="<?php echo escape_output($source->sales_order_no); ?>" readonly></div>
                <div class="col-sm-12 col-md-3 mb-2"><label><?php echo lang('customer'); ?></label><input class="form-control" value="<?php echo escape_output($source->customer_code . ' - ' . $source->customer_name); ?>" readonly></div>
                <div class="col-sm-12 col-md-3 mb-2"><label><?php echo lang('invoice_date'); ?> <span class="required_star">*</span></label><input type="text" name="invoice_date" class="form-control customDatepicker" placeholder="yyyy-mm-dd" required value="<?php echo escape_output(set_value('invoice_date', date('Y-m-d'))); ?>"><?php if (form_error('invoice_date')): ?><div class="invalid-feedback d-block"><?php echo form_error('invoice_date'); ?></div><?php endif; ?></div>
                <div class="col-sm-12 col-md-3 mb-2"><label><?php echo lang('due_date'); ?></label><input type="text" name="due_date" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output(set_value('due_date')); ?>"><?php if (form_error('due_date')): ?><div class="invalid-feedback d-block"><?php echo form_error('due_date'); ?></div><?php endif; ?></div>
                <div class="col-sm-12 col-md-3 mb-2"><label><?php echo lang('invoice_number'); ?></label><input class="form-control" value="<?php echo lang('generated_automatically'); ?>" readonly></div>
                <div class="col-sm-12 col-md-3 mb-2"><label><?php echo lang('shipping_cost'); ?></label><input id="invoice-shipping-cost" type="number" min="0" step="0.01" name="shipping_cost" class="form-control" value="<?php echo escape_output(set_value('shipping_cost', '0')); ?>"><?php if (form_error('shipping_cost')): ?><div class="invalid-feedback d-block"><?php echo form_error('shipping_cost'); ?></div><?php endif; ?></div>
                <div class="col-sm-12 col-md-6 mb-2"><label><?php echo lang('notes'); ?></label><textarea name="notes" class="form-control" rows="2" maxlength="1000"><?php echo escape_output(set_value('notes')); ?></textarea><?php if (form_error('notes')): ?><div class="invalid-feedback d-block"><?php echo form_error('notes'); ?></div><?php endif; ?></div>
            </div>

            <div class="table-responsive">
                <table class="table table-responsive">
                    <thead><tr><th><?php echo lang('sn'); ?></th><th><?php echo lang('item_name'); ?></th><th><?php echo lang('description'); ?></th><th><?php echo lang('qty'); ?></th><th><?php echo lang('price'); ?></th><th><?php echo lang('discount'); ?></th><th><?php echo lang('subtotal'); ?></th></tr></thead>
                    <tbody><?php $number = 1; foreach ($source_items as $line): ?><tr>
                        <td><?php echo escape_output($number++); ?></td><td><?php echo escape_output($line->item_name ?: $line->product_name ?: '-'); ?></td><td><?php echo escape_output($line->description ?: '-'); ?></td><td><?php echo escape_output(number_format((float)$line->qty, 2)); ?></td><td><?php echo escape_output(formatAmountForCompany($line->price, $company)); ?></td><td><?php echo escape_output(formatAmountForCompany($line->discount, $company)); ?></td><td><b><?php echo escape_output(formatAmountForCompany($line->subtotal, $company)); ?></b></td>
                    </tr><?php endforeach; ?></tbody>
                </table>
            </div>
            <div class="row m-2"><div class="col-sm-12 col-lg-5 offset-lg-7"><table class="table sales-document-summary"><tbody>
                <tr><td><?php echo lang('subtotal'); ?></td><td class="text-end"><?php echo escape_output(formatAmountForCompany($source->subtotal, $company)); ?></td></tr>
                <tr><td><?php echo lang('discount'); ?></td><td class="text-end"><?php echo escape_output(formatAmountForCompany($source->total_discount, $company)); ?></td></tr>
                <tr><td><?php echo lang('ppn'); ?> (<?php echo escape_output(number_format((float)$source->ppn_percent, 2)); ?>%)</td><td class="text-end"><?php echo escape_output(formatAmountForCompany($source->tax_amount, $company)); ?></td></tr>
                <tr><td><?php echo lang('shipping_cost'); ?></td><td class="text-end" id="invoice-shipping-preview"><?php echo escape_output(formatAmountForCompany(0, $company)); ?></td></tr>
                <tr class="fw-bold sales-document-grand-total"><td><?php echo lang('grand_total'); ?></td><td class="text-end text-primary" id="invoice-grand-total" data-base-total="<?php echo escape_output((float)$source->subtotal - (float)$source->total_discount + (float)$source->tax_amount); ?>"><?php echo escape_output(formatAmountForCompany($source->grand_total, $company)); ?></td></tr>
            </tbody></table></div></div>
            <div class="row m-2"><div class="col-sm-12 sales-document-form-actions"><a href="<?php echo base_url(); ?>SalesInvoice/index" class="btn btn-default"><i data-feather="x"></i> <?php echo lang('cancel'); ?></a><button type="submit" name="submit" value="submit" class="btn bg-blue-btn" data-loading-text="<?php echo lang('processing'); ?>"><i data-feather="save"></i> <?php echo lang('save'); ?></button></div></div>
            <?php echo form_close(); ?>
        </div>
    </div>
    <?php endif; ?>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('invoice-shipping-cost');
    var total = document.getElementById('invoice-grand-total');
    var preview = document.getElementById('invoice-shipping-preview');
    if (!input || !total || !preview) return;
    function refreshTotal() {
        var shipping = Math.max(0, parseFloat(input.value) || 0);
        preview.textContent = formatAppAmount(shipping);
        total.textContent = formatAppAmount((parseFloat(total.getAttribute('data-base-total')) || 0) + shipping);
    }
    input.addEventListener('input', refreshTotal);
    refreshTotal();
});
</script>
