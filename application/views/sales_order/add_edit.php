<section class="main-content-wrapper">
    <?php
    if ($this->session->flashdata('exception_er')) {
        echo '<section class="alert-wrapper"><div class="alert alert-danger alert-dismissible fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button><div class="alert-body"><p class="m-0"><i class="icon fa fa-exclamation-triangle"></i> ';
        echo escape_output($this->session->flashdata('exception_er'));
        unset($_SESSION['exception_er']);
        echo '</p></div></div></section>';
    }
    if (!empty($item_error)) {
        echo '<section class="alert-wrapper"><div class="alert alert-danger alert-dismissible fade show"><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button><div class="alert-body"><p class="m-0"><i class="icon fa fa-exclamation-triangle"></i> ';
        echo escape_output($item_error);
        echo '</p></div></div></section>';
    }
    ?>

    <section class="content-header">
        <h3 class="top-left-header"><?php echo lang('edit_sales_order'); ?></h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('SalesOrder/addEdit/' . $encrypted_id)); ?>
            <div class="box-body">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <h4 class="box-title"><i data-feather="file-text"></i> <?php echo lang('sales_order_information'); ?></h4>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('sales_order_number'); ?></label>
                            <input type="text" class="form-control" value="<?php echo escape_output($item->sales_order_no); ?>" readonly>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('sales_order_date'); ?> <span class="required_star">*</span></label>
                            <input type="text" name="sales_order_date" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output(set_value('sales_order_date', $item->sales_order_date)); ?>">
                        </div>
                        <?php if (form_error('sales_order_date')): ?><div class="callout callout-danger my-2"><?php echo form_error('sales_order_date'); ?></div><?php endif; ?>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('customer'); ?></label>
                            <input type="text" class="form-control" value="<?php echo escape_output($item->customer_code . ' - ' . $item->customer_name); ?>" readonly>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('customer_pic'); ?></label>
                            <input type="text" name="customer_pic" class="form-control" value="<?php echo escape_output(set_value('customer_pic', $item->customer_pic)); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('quotation_reference'); ?></label>
                            <div>
                                <a class="btn btn-default w-100 text-start" href="<?php echo base_url(); ?>Quotation/details/<?php echo escape_output($this->custom->encrypt_decrypt($item->quotation_id, 'encrypt')); ?>">
                                    <i data-feather="external-link"></i> <?php echo escape_output($item->quotation_no); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('status'); ?> <span class="required_star">*</span></label>
                            <select name="status" class="form-control select2">
                                <?php foreach ($status_options as $status): ?>
                                    <option value="<?php echo escape_output($status); ?>" <?php echo set_select('status', $status, $item->status === $status); ?>><?php echo lang(strtolower(str_replace(' ', '_', $status))); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if (form_error('status')): ?><div class="callout callout-danger my-2"><?php echo form_error('status'); ?></div><?php endif; ?>
                    </div>
                    <div class="col-sm-12 col-md-6 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('notes_customer'); ?></label>
                            <textarea name="notes_customer" class="form-control" rows="2"><?php echo escape_output(set_value('notes_customer', $item->notes_customer)); ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="row mt-3 mb-2">
                    <div class="col-sm-12">
                        <h4 class="box-title"><i data-feather="list"></i> <?php echo lang('detail_items'); ?></h4>
                        <p class="text-muted mb-2"><?php echo lang('sales_order_items_from_quotation_hint'); ?></p>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-responsive" id="sales-order-items-table">
                        <thead>
                        <tr>
                            <th><?php echo lang('product_service'); ?></th>
                            <th><?php echo lang('item_name'); ?></th>
                            <th><?php echo lang('description'); ?></th>
                            <th><?php echo lang('qty'); ?></th>
                            <th><?php echo lang('price'); ?></th>
                            <th><?php echo lang('discount'); ?></th>
                            <th><?php echo lang('subtotal'); ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($items as $line): ?>
                            <tr class="sales-order-item-row">
                                <td>
                                    <input type="hidden" name="source_quotation_item_id[]" value="<?php echo escape_output($line->source_quotation_item_id); ?>">
                                    <input type="text" class="form-control" value="<?php echo escape_output($line->product_name ?: $line->item_name); ?>" readonly>
                                </td>
                                <td><input type="text" name="item_name[]" class="form-control" value="<?php echo escape_output($line->item_name); ?>"></td>
                                <td><input type="text" name="item_description[]" class="form-control" value="<?php echo escape_output($line->description); ?>"></td>
                                <td><input type="number" min="0.01" step="0.01" name="qty[]" class="form-control sales-order-qty" value="<?php echo escape_output($line->qty); ?>"></td>
                                <td><input type="number" min="0" step="0.01" name="price[]" class="form-control sales-order-price" value="<?php echo escape_output($line->price); ?>"></td>
                                <td><input type="number" min="0" step="0.01" name="discount[]" class="form-control sales-order-discount" value="<?php echo escape_output($line->discount); ?>"></td>
                                <td><span class="form-control-plaintext fw-bold sales-order-line-subtotal"><?php echo escape_output(number_format((float)$line->subtotal, 2)); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-lg-5 offset-lg-7">
                        <table class="table">
                            <tbody>
                            <tr><td class="text-muted"><?php echo lang('subtotal'); ?></td><td class="text-end sales-order-total-subtotal">0.00</td></tr>
                            <tr><td class="text-muted"><?php echo lang('discount'); ?></td><td class="text-end sales-order-total-discount">0.00</td></tr>
                            <tr>
                                <td class="text-muted"><?php echo lang('ppn'); ?> <span class="small">(placeholder)</span></td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <input type="number" min="0" max="100" step="0.01" name="ppn_percent" id="sales-order-ppn-percent" class="form-control text-end" value="<?php echo escape_output(set_value('ppn_percent', $item->ppn_percent)); ?>">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </td>
                            </tr>
                            <tr><td class="text-muted"><?php echo lang('tax_amount'); ?></td><td class="text-end sales-order-total-tax">0.00</td></tr>
                            <tr class="fw-bold"><td><?php echo lang('grand_total'); ?></td><td class="text-end sales-order-total-grand">0.00</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row mt-3 mb-2">
                    <div class="col-sm-12">
                        <h4 class="box-title"><i data-feather="calendar"></i> <?php echo lang('execution'); ?></h4>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('start_date'); ?></label>
                            <input type="text" name="start_date" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output(set_value('start_date', $item->start_date)); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('target_completion_date'); ?></label>
                            <input type="text" name="target_completion_date" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output(set_value('target_completion_date', $item->target_completion_date)); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('internal_pic'); ?> <span class="text-muted small">(<?php echo lang('optional'); ?>)</span></label>
                            <select name="internal_pic_id" class="form-control select2">
                                <option value=""><?php echo lang('not_assigned'); ?></option>
                                <?php foreach ($users as $user): ?>
                                    <option value="<?php echo escape_output($user->id); ?>" <?php echo set_select('internal_pic_id', $user->id, (string)$item->internal_pic_id === (string)$user->id); ?>><?php echo escape_output($user->full_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('internal_notes'); ?></label>
                            <textarea name="internal_notes" class="form-control" rows="3"><?php echo escape_output(set_value('internal_notes', $item->internal_notes)); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2"><i data-feather="upload"></i> <?php echo lang('submit'); ?></button>
                <a href="<?php echo base_url(); ?>SalesOrder/details/<?php echo escape_output($encrypted_id); ?>" class="btn btn-default"><i data-feather="x"></i> <?php echo lang('cancel'); ?></a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>

<script>
    (function ($) {
        'use strict';
        function numberValue(value) {
            var parsed = parseFloat(value);
            return isNaN(parsed) ? 0 : parsed;
        }
        function calculateSalesOrderTotals() {
            var subtotal = 0;
            var discount = 0;
            $('.sales-order-item-row').each(function () {
                var quantity = numberValue($(this).find('.sales-order-qty').val());
                var price = numberValue($(this).find('.sales-order-price').val());
                var lineDiscount = numberValue($(this).find('.sales-order-discount').val());
                var gross = quantity * price;
                subtotal += gross;
                discount += lineDiscount;
                $(this).find('.sales-order-line-subtotal').text((gross - lineDiscount).toFixed(2));
            });
            var ppn = Math.min(100, Math.max(0, numberValue($('#sales-order-ppn-percent').val())));
            var tax = (subtotal - discount) * ppn / 100;
            $('.sales-order-total-subtotal').text(subtotal.toFixed(2));
            $('.sales-order-total-discount').text(discount.toFixed(2));
            $('.sales-order-total-tax').text(tax.toFixed(2));
            $('.sales-order-total-grand').text((subtotal - discount + tax).toFixed(2));
        }
        $(document).on('input', '.sales-order-qty, .sales-order-price, .sales-order-discount, #sales-order-ppn-percent', calculateSalesOrderTotals);
        $(document).ready(calculateSalesOrderTotals);
    })(jQuery);
</script>

