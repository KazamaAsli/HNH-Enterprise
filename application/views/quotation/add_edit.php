<!-- Main content -->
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
    $q_company = getCompanyInfo();
    $q_date_val = ($item && $item->quotation_date) ? $item->quotation_date : date('Y-m-d');
    $q_valid_val = ($item && $item->valid_until) ? $item->valid_until : date('Y-m-d', strtotime('+14 days'));
    if (isset($item_error) && $item_error) {
        echo '<section class="alert-wrapper">
            <div class="alert alert-danger alert-dismissible fade show">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <div class="alert-body">
            <p class="m-0"><i class="icon fa fa-exclamation-triangle"></i>';
        echo escape_output($item_error);
        echo '</p></div></div></section>';
    }
    ?>

    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit_quotation') : lang('add_quotation'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Quotation/addEdit/' . $encrypted_id)); ?>
            <div class="box-body">
                <?php if ($item): ?>
                <div class="row mb-3">
                    <div class="col-sm-12 col-md-3">
                        <div class="form-group">
                            <label><?php echo lang('quotation_number'); ?></label>
                            <input type="text" class="form-control" value="<?php echo escape_output($item->quotation_no); ?>" disabled>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Header fields -->
                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('customer'); ?> <span class="required_star">*</span></label>
                            <select name="customer_id" class="form-control select2">
                                <option value=""><?php echo lang('select_customer'); ?></option>
                                <?php foreach ($customers as $c): ?>
                                    <option value="<?php echo escape_output($c->id); ?>" <?php echo set_select('customer_id', $c->id, ($item && $item->customer_id == $c->id)); ?>>
                                        <?php echo escape_output($c->customer_code . ' - ' . $c->company_name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if (form_error('customer_id')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('customer_id'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('pic'); ?></label>
                            <input tabindex="1" autocomplete="off" type="text" name="pic" class="form-control" placeholder="<?php echo lang('pic'); ?>" value="<?php echo escape_output(set_value('pic', ($item ? $item->pic : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('quotation_date'); ?> <span class="required_star">*</span></label>
                            <input tabindex="2" autocomplete="off" type="text" name="quotation_date" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output(set_value('quotation_date', $q_date_val)); ?>">
                        </div>
                        <?php if (form_error('quotation_date')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('quotation_date'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('valid_until'); ?></label>
                            <input tabindex="3" autocomplete="off" type="text" name="valid_until" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output(set_value('valid_until', $q_valid_val)); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('status'); ?> <span class="required_star">*</span></label>
                            <select name="status" class="form-control select2">
                                <?php foreach (array('Draft', 'Sent', 'Approved', 'Rejected', 'Expired', 'Converted') as $st): ?>
                                    <option value="<?php echo $st; ?>" <?php echo set_select('status', $st, (!$item && $st == 'Draft') || ($item && $item->status == $st)); ?>><?php echo lang(strtolower($st)); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if (form_error('status')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('status'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('notes'); ?></label>
                            <textarea tabindex="4" class="form-control" rows="2" name="notes" placeholder="<?php echo lang('notes_internal_placeholder'); ?>"><?php echo escape_output(set_value('notes', ($item ? $item->notes : ''))); ?></textarea>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('notes_customer'); ?></label>
                            <textarea tabindex="5" class="form-control" rows="2" name="notes_customer" placeholder="<?php echo lang('notes_customer_placeholder'); ?>"><?php echo escape_output(set_value('notes_customer', ($item ? $item->notes_customer : ''))); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Line items -->
                <div class="row mt-2 mb-2">
                    <div class="col-sm-12">
                        <h4 class="box-title mb-2"><i data-feather="list"></i> <?php echo lang('detail_items'); ?></h4>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-responsive qtn-items-table" id="qtn-items-table">
                        <thead>
                        <tr>
                            <th style="min-width:200px;"><?php echo lang('product_service'); ?></th>
                            <th style="min-width:150px;"><?php echo lang('item_name'); ?></th>
                            <th style="min-width:180px;"><?php echo lang('description'); ?></th>
                            <th style="min-width:80px;"><?php echo lang('qty'); ?></th>
                            <th style="min-width:120px;"><?php echo lang('price'); ?></th>
                            <th style="min-width:120px;"><?php echo lang('discount'); ?></th>
                            <th style="min-width:130px;"><?php echo lang('subtotal'); ?></th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $existing_items = (isset($items) && !empty($items)) ? $items : array();
                        if (empty($existing_items)) {
                            $existing_items = array(null);
                        }
                        foreach ($existing_items as $li) {
                            $sel_pid = $li ? $li->product_service_id : '';
                            $sel_name = $li ? $li->item_name : '';
                            $sel_desc = $li ? $li->description : '';
                            $sel_qty = $li ? $li->qty : '1';
                            $sel_price = $li ? $li->price : '0';
                            $sel_disc = $li ? $li->discount : '0';
                            $sel_sub = $li ? $li->subtotal : '0';
                            ?>
                            <tr class="qtn-item-row">
                                <td>
                                    <select name="product_service_id[]" class="form-control qtn-product-select">
                                        <option value=""><?php echo lang('select_product'); ?></option>
                                        <?php foreach ($products as $p): ?>
                                            <option value="<?php echo escape_output($p->id); ?>" data-name="<?php echo escape_output($p->name); ?>" data-price="<?php echo escape_output(isset($p->price) ? $p->price : 0); ?>" <?php echo ($sel_pid == $p->id) ? 'selected' : ''; ?>>
                                                <?php echo escape_output($p->name . (!empty($p->sku) ? ' (' . $p->sku . ')' : '') . ' - ' . $p->type . ' - ' . number_format((float)(isset($p->price) ? $p->price : 0), 2)); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="item_name[]" class="form-control qtn-item-name" value="<?php echo escape_output($sel_name); ?>" placeholder="<?php echo lang('item_name'); ?>">
                                </td>
                                <td>
                                    <input type="text" name="item_description[]" class="form-control qtn-item-desc" value="<?php echo escape_output($sel_desc); ?>" placeholder="<?php echo lang('description'); ?>">
                                </td>
                                <td>
                                    <input type="number" min="0" step="0.01" name="qty[]" class="form-control qtn-qty" value="<?php echo escape_output($sel_qty); ?>">
                                </td>
                                <td>
                                    <input type="number" min="0" step="0.01" name="price[]" class="form-control qtn-price" value="<?php echo escape_output($sel_price); ?>">
                                </td>
                                <td>
                                    <input type="number" min="0" step="0.01" name="discount[]" class="form-control qtn-discount" value="<?php echo escape_output($sel_disc); ?>">
                                </td>
                                <td>
                                    <span class="qtn-subtotal form-control-plaintext font-weight-bold"><?php echo escape_output(number_format((float)$sel_sub, 2)); ?></span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm qtn-remove-row"><i class="fa fa-times"></i></button>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <button type="button" id="qtn-add-row" class="btn bg-blue-btn">
                            <i data-feather="plus"></i> <?php echo lang('add_item'); ?>
                        </button>
                    </div>
                </div>

                <!-- Totals -->
                <div class="row mt-2">
                    <div class="col-sm-12 col-md-6 col-lg-5 offset-lg-7">
                        <table class="table qtn-totals-table">
                            <tbody>
                            <tr>
                                <td class="text-muted"><?php echo lang('subtotal'); ?></td>
                                <td class="text-end qtn-total-subtotal">0.00</td>
                            </tr>
                            <tr>
                                <td class="text-muted"><?php echo lang('discount'); ?></td>
                                <td class="text-end qtn-total-discount">0.00</td>
                            </tr>
                            <tr>
                                <td class="text-muted">
                                    <?php echo lang('ppn'); ?>
                                    <span class="text-muted small">(placeholder)</span>
                                </td>
                                <td class="text-end">
                                    <div class="input-group input-group-sm">
                                        <input type="number" min="0" max="100" step="0.01" name="ppn_percent" id="qtn-ppn-percent" class="form-control text-end" value="<?php echo escape_output(set_value('ppn_percent', ($item ? $item->ppn_percent : '0'))); ?>">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted"><?php echo lang('tax_amount'); ?></td>
                                <td class="text-end qtn-total-tax">0.00</td>
                            </tr>
                            <tr class="qtn-grand-row">
                                <td class="fw-bold"><?php echo lang('grand_total'); ?></td>
                                <td class="text-end fw-bold qtn-total-grand">0.00</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="upload"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a href="<?php echo base_url(); ?>Quotation/index" class="btn btn-default">
                    <i data-feather="x"></i>
                    <?php echo lang('cancel'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>

<style>
    .qtn-items-table th { font-size: 12px; white-space: nowrap; }
    .qtn-subtotal { font-weight: 700; color: #0f172a; }
    .qtn-totals-table td { border-top: none; padding: 6px 8px; }
    .qtn-grand-row td { border-top: 2px solid #e2e8f0 !important; font-size: 15px; }
    .qtn-grand-row .qtn-total-grand { color: #2563eb; font-size: 18px; }
</style>

<script>
    (function ($) {
        $(document).ready(function () {
            var hnhQtnNumberFormat = function (n) {
                return Number(n || 0).toFixed(2);
            };

            function hnhQtnCalcRow($row) {
                var qty = parseFloat($row.find('.qtn-qty').val()) || 0;
                var price = parseFloat($row.find('.qtn-price').val()) || 0;
                var disc = parseFloat($row.find('.qtn-discount').val()) || 0;
                var sub = (qty * price) - disc;
                $row.find('.qtn-subtotal').text(hnhQtnNumberFormat(sub));
            }

            function hnhQtnCalcTotals() {
                var subtotal = 0, discount = 0, hasRow = false;
                $('.qtn-item-row').each(function () {
                    var qty = parseFloat($(this).find('.qtn-qty').val()) || 0;
                    var price = parseFloat($(this).find('.qtn-price').val()) || 0;
                    var disc = parseFloat($(this).find('.qtn-discount').val()) || 0;
                    if ($(this).find('.qtn-product-select').val() !== '' && qty > 0) {
                        hasRow = true;
                    }
                    subtotal += qty * price;
                    discount += disc;
                });
                var ppn = parseFloat($('#qtn-ppn-percent').val()) || 0;
                if (ppn < 0) { ppn = 0; }
                if (ppn > 100) { ppn = 100; }
                var tax = (subtotal - discount) * ppn / 100;
                var grand = subtotal - discount + tax;
                $('.qtn-total-subtotal').text(hnhQtnNumberFormat(subtotal));
                $('.qtn-total-discount').text(hnhQtnNumberFormat(discount));
                $('.qtn-total-tax').text(hnhQtnNumberFormat(tax));
                $('.qtn-total-grand').text(hnhQtnNumberFormat(grand));
                // also force recalc every row's own subtotal
                $('.qtn-item-row').each(function () { hnhQtnCalcRow($(this)); });
            }

            function hnhQtnNewRow() {
                var $tbody = $('#qtn-items-table tbody');
                var $proto = $tbody.find('.qtn-item-row').first();
                var $clone = $proto.clone(false);
                $clone.find('.qtn-product-select').val('');
                $clone.find('.qtn-item-name').val('');
                $clone.find('.qtn-item-desc').val('');
                $clone.find('.qtn-qty').val('1');
                $clone.find('.qtn-price').val('0');
                $clone.find('.qtn-discount').val('0');
                $clone.find('.qtn-subtotal').text('0.00');
                $tbody.append($clone);
                hnhQtnCalcTotals();
            }

            $(document).on('change', '.qtn-product-select', function () {
                var $row = $(this).closest('tr');
                var $name = $(this).find('option:selected');
                if ($name.length && $name.data('name')) {
                    $row.find('.qtn-item-name').val($name.data('name'));
                }
                if ($name.length && $name.data('price') !== undefined && $name.data('price') !== '') {
                    $row.find('.qtn-price').val($name.data('price'));
                }
                hnhQtnCalcTotals();
            });
            $(document).on('input', '.qtn-qty, .qtn-price, .qtn-discount', function () {
                hnhQtnCalcTotals();
            });
            $('#qtn-ppn-percent').on('input', function () {
                hnhQtnCalcTotals();
            });
            $('#qtn-add-row').on('click', function () {
                hnhQtnNewRow();
            });
            $(document).on('click', '.qtn-remove-row', function () {
                var $rows = $('.qtn-item-row');
                if ($rows.length > 1) {
                    $(this).closest('tr').remove();
                } else {
                    hnhQtnNewRow(); // keep at least one row; reset it
                    $(this).closest('tr').remove();
                }
                hnhQtnCalcTotals();
            });

            // initial calculation (edit mode: totals already computed server-side, but keep in sync)
            hnhQtnCalcTotals();
        });
    })(jQuery);
</script>
