<!-- Main content -->
<section class="main-content-wrapper">
    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit_product_service') : lang('add_product_service'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Products_services/addEdit/' . $encrypted_id), 'id="product-form"'); ?>
            <div class="box-body">

                <!-- ============ General Information ============ -->
                <h4 class="box-title mb-2"><i data-feather="info"></i> <?php echo lang('general_information'); ?></h4>
                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('name'); ?> <span class="required_star">*</span></label>
                            <input tabindex="1" autocomplete="off" type="text" name="name" class="form-control" placeholder="<?php echo lang('name'); ?>" value="<?php echo escape_output(set_value('name', ($item ? $item->name : ''))); ?>">
                        </div>
                        <?php if (form_error('name')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('name'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('type'); ?> <span class="required_star">*</span></label>
                            <select tabindex="2" name="type" class="form-control select2">
                                <option value="PRODUCT" <?php echo set_select('type', 'PRODUCT', (!$item || $item->type == 'PRODUCT')); ?>><?php echo lang('product'); ?></option>
                                <option value="SERVICE" <?php echo set_select('type', 'SERVICE', ($item && $item->type == 'SERVICE')); ?>><?php echo lang('service'); ?></option>
                            </select>
                        </div>
                        <?php if (form_error('type')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('type'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('status'); ?> <span class="required_star">*</span></label>
                            <select tabindex="3" name="status" class="form-control select2">
                                <option value="Active" <?php echo set_select('status', 'Active', (!$item || $item->status == 'Active')); ?>><?php echo lang('active'); ?></option>
                                <option value="Inactive" <?php echo set_select('status', 'Inactive', ($item && $item->status == 'Inactive')); ?>><?php echo lang('inactive'); ?></option>
                            </select>
                        </div>
                        <?php if (form_error('status')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('status'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('category'); ?></label>
                            <select tabindex="4" name="category_id" class="form-control select2">
                                <option value=""><?php echo lang('select_category'); ?></option>
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?php echo escape_output($c->id); ?>" <?php echo set_select('category_id', $c->id, ($item && $item->category_id == $c->id)); ?>><?php echo escape_output($c->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('brand'); ?></label>
                            <select tabindex="5" name="brand_id" class="form-control select2">
                                <option value=""><?php echo lang('select_brand'); ?></option>
                                <?php foreach ($brands as $b): ?>
                                    <option value="<?php echo escape_output($b->id); ?>" <?php echo set_select('brand_id', $b->id, ($item && $item->brand_id == $b->id)); ?>><?php echo escape_output($b->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('unit'); ?></label>
                            <select tabindex="6" name="unit_id" class="form-control select2">
                                <option value=""><?php echo lang('select_unit'); ?></option>
                                <?php foreach ($units as $u): ?>
                                    <option value="<?php echo escape_output($u->id); ?>" <?php echo set_select('unit_id', $u->id, ($item && $item->unit_id == $u->id)); ?>><?php echo escape_output($u->unit_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-12">
                        <div class="form-group">
                            <label><?php echo lang('description'); ?></label>
                            <textarea tabindex="7" name="description" class="form-control" rows="2" placeholder="<?php echo lang('description'); ?>"><?php echo escape_output(set_value('description', ($item ? $item->description : ''))); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- ============ Catalog & Pricing ============ -->
                <h4 class="box-title mt-3 mb-2"><i data-feather="tag"></i> <?php echo lang('catalog_pricing'); ?></h4>
                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('sku'); ?></label>
                            <input tabindex="8" autocomplete="off" type="text" name="sku" class="form-control" placeholder="<?php echo lang('sku_placeholder'); ?>" value="<?php echo escape_output(set_value('sku', ($item ? $item->sku : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('barcode'); ?></label>
                            <input tabindex="9" autocomplete="off" type="text" name="barcode" class="form-control" placeholder="<?php echo lang('barcode'); ?>" value="<?php echo escape_output(set_value('barcode', ($item ? $item->barcode : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('unit'); ?></label>
                            <input type="text" class="form-control" disabled value="<?php echo escape_output(($item && $item->unit_name) ? $item->unit_name : ''); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-3">
                        <div class="form-group">
                            <label><?php echo lang('selling_price'); ?> <span class="required_star">*</span></label>
                            <input tabindex="10" type="number" min="0" step="0.01" name="price" id="ps-price" class="form-control" value="<?php echo escape_output(set_value('price', ($item ? $item->price : '0.00'))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-3">
                        <div class="form-group">
                            <label><?php echo lang('cost_price'); ?></label>
                            <input tabindex="11" type="number" min="0" step="0.01" name="cost_price" id="ps-cost" class="form-control" value="<?php echo escape_output(set_value('cost_price', ($item ? $item->cost_price : '0.00'))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-3">
                        <div class="form-group">
                            <label><?php echo lang('margin'); ?> (%)</label>
                            <input type="text" class="form-control" id="ps-margin" disabled value="<?php echo escape_output(number_format((float)($item ? $item->margin_percent : 0), 2)); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-3">
                        <div class="form-group">
                            <label><?php echo lang('tax_percent'); ?> (%)</label>
                            <input tabindex="12" type="number" min="0" max="100" step="0.01" name="tax_percent" class="form-control" value="<?php echo escape_output(set_value('tax_percent', ($item ? $item->tax_percent : '0.00'))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-3">
                        <div class="form-group">
                            <label><?php echo lang('discount_percent'); ?> (%)</label>
                            <input tabindex="13" type="number" min="0" max="100" step="0.01" name="discount_percent" class="form-control" value="<?php echo escape_output(set_value('discount_percent', ($item ? $item->discount_percent : '0.00'))); ?>">
                        </div>
                    </div>
                </div>

                <!-- ============ Service Terms (Benefit / Deliverable / Warranty / SLA) ============ -->
                <h4 class="box-title mt-3 mb-2"><i data-feather="shield"></i> <?php echo lang('service_terms'); ?></h4>
                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('benefits'); ?></label>
                            <textarea tabindex="14" name="benefits" class="form-control" rows="3" placeholder="<?php echo lang('benefits_placeholder'); ?>"><?php echo escape_output(set_value('benefits', ($item ? $item->benefits : ''))); ?></textarea>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('deliverables'); ?></label>
                            <textarea tabindex="15" name="deliverables" class="form-control" rows="3" placeholder="<?php echo lang('deliverables_placeholder'); ?>"><?php echo escape_output(set_value('deliverables', ($item ? $item->deliverables : ''))); ?></textarea>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('warranty_period'); ?></label>
                            <input tabindex="16" autocomplete="off" type="text" name="warranty_period" class="form-control" placeholder="<?php echo lang('warranty_period_placeholder'); ?>" value="<?php echo escape_output(set_value('warranty_period', ($item ? $item->warranty_period : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('sla_response_hours'); ?></label>
                            <input tabindex="17" type="number" min="0" step="1" name="sla_response_hours" class="form-control" placeholder="<?php echo lang('hours'); ?>" value="<?php echo escape_output(set_value('sla_response_hours', ($item && $item->sla_response_hours !== null) ? $item->sla_response_hours : '')); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('sla_resolution_hours'); ?></label>
                            <input tabindex="18" type="number" min="0" step="1" name="sla_resolution_hours" class="form-control" placeholder="<?php echo lang('hours'); ?>" value="<?php echo escape_output(set_value('sla_resolution_hours', ($item && $item->sla_resolution_hours !== null) ? $item->sla_resolution_hours : '')); ?>">
                        </div>
                    </div>
                </div>

                <!-- ============ Bundle / Package ============ -->
                <div class="row mt-2 mb-2">
                    <div class="col-sm-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_bundle" name="is_bundle" value="1" <?php echo ($item && $item->is_bundle == 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_bundle"><?php echo lang('is_bundle_label'); ?></label>
                        </div>
                    </div>
                </div>
                <div class="table-responsive" id="bundle-section" style="<?php echo ($item && $item->is_bundle == 1) ? '' : 'display:none;'; ?>">
                    <table class="table table-responsive bundle-items-table" id="bundle-items-table">
                        <thead>
                        <tr>
                            <th style="min-width:260px;"><?php echo lang('component'); ?></th>
                            <th style="min-width:120px;"><?php echo lang('qty'); ?></th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $bundle_rows = (isset($bundle_items) && !empty($bundle_items)) ? $bundle_items : array(null);
                        foreach ($bundle_rows as $bi) {
                            ?>
                            <tr class="bundle-item-row">
                                <td>
                                    <select name="bundle_item_id[]" class="form-control bundle-item-select">
                                        <option value=""><?php echo lang('select_component'); ?></option>
                                        <?php foreach ($bundle_candidates as $p): ?>
                                            <?php if ($p->is_bundle == 1 || ($item && $item->id == $p->id)) { continue; } ?>
                                            <option value="<?php echo escape_output($p->id); ?>" <?php echo ($bi && $bi->item_id == $p->id) ? 'selected' : ''; ?>>
                                                <?php echo escape_output($p->name . ($p->sku ? ' (' . $p->sku . ')' : '') . ' [' . $p->type . ']'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <input type="number" min="0.01" step="0.01" name="bundle_item_qty[]" class="form-control" value="<?php echo escape_output($bi ? $bi->qty : '1'); ?>">
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm bundle-remove-row"><i class="fa fa-times"></i></button>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                        </tbody>
                    </table>
                    <button type="button" id="bundle-add-row" class="btn bg-blue-btn mb-2">
                        <i data-feather="plus"></i> <?php echo lang('add_component'); ?>
                    </button>
                </div>

                <!-- ============ Variants ============ -->
                <div class="row mt-2 mb-2" id="variant-title" style="<?php echo ($item && $item->is_bundle == 1) ? 'display:none;' : ''; ?>">
                    <div class="col-sm-12">
                        <h4 class="box-title mb-2"><i data-feather="layers"></i> <?php echo lang('product_variants'); ?></h4>
                    </div>
                </div>
                <div class="table-responsive" id="variant-section" style="<?php echo ($item && $item->is_bundle == 1) ? 'display:none;' : ''; ?>">
                    <table class="table table-responsive variant-items-table" id="variant-items-table">
                        <thead>
                        <tr>
                            <th style="min-width:180px;"><?php echo lang('variant_name'); ?></th>
                            <th style="min-width:130px;"><?php echo lang('sku'); ?></th>
                            <th style="min-width:130px;"><?php echo lang('barcode'); ?></th>
                            <th style="min-width:120px;"><?php echo lang('price'); ?></th>
                            <th style="min-width:120px;"><?php echo lang('cost_price'); ?></th>
                            <th style="min-width:120px;"><?php echo lang('status'); ?></th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $variant_rows = (isset($variants) && !empty($variants)) ? $variants : array(null);
                        foreach ($variant_rows as $v) {
                            ?>
                            <tr class="variant-item-row">
                                <td>
                                    <input type="text" name="variant_name[]" class="form-control" value="<?php echo escape_output($v ? $v->variant_name : ''); ?>" placeholder="<?php echo lang('variant_name_placeholder'); ?>">
                                </td>
                                <td>
                                    <input type="text" name="variant_sku[]" class="form-control" value="<?php echo escape_output($v ? $v->sku : ''); ?>" placeholder="<?php echo lang('sku'); ?>">
                                </td>
                                <td>
                                    <input type="text" name="variant_barcode[]" class="form-control" value="<?php echo escape_output($v ? $v->barcode : ''); ?>" placeholder="<?php echo lang('barcode'); ?>">
                                </td>
                                <td>
                                    <input type="number" min="0" step="0.01" name="variant_price[]" class="form-control" value="<?php echo escape_output($v ? $v->price : '0.00'); ?>">
                                </td>
                                <td>
                                    <input type="number" min="0" step="0.01" name="variant_cost_price[]" class="form-control" value="<?php echo escape_output($v ? $v->cost_price : '0.00'); ?>">
                                </td>
                                <td>
                                    <select name="variant_status[]" class="form-control">
                                        <option value="Active" <?php echo (!$v || $v->status == 'Active') ? 'selected' : ''; ?>><?php echo lang('active'); ?></option>
                                        <option value="Inactive" <?php echo ($v && $v->status == 'Inactive') ? 'selected' : ''; ?>><?php echo lang('inactive'); ?></option>
                                    </select>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm variant-remove-row"><i class="fa fa-times"></i></button>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                        </tbody>
                    </table>
                    <button type="button" id="variant-add-row" class="btn bg-blue-btn mb-2">
                        <i data-feather="plus"></i> <?php echo lang('add_variant'); ?>
                    </button>
                </div>
            </div>

            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="upload"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a class="btn bg-blue-btn" href="<?php echo base_url() ?>Products_services/index">
                    <i data-feather="corner-up-left"></i>
                    <?php echo lang('back'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>

<script>
    (function ($) {
        $(document).ready(function () {
            // ---- margin calculator ----
            function hnhCalcMargin() {
                var price = parseFloat($('#ps-price').val()) || 0;
                var cost = parseFloat($('#ps-cost').val()) || 0;
                var margin = (price > 0) ? ((price - cost) / price) * 100 : 0;
                $('#ps-margin').val(margin.toFixed(2));
            }
            $('#ps-price, #ps-cost').on('input', hnhCalcMargin);

            // ---- bundle / variant toggle ----
            function hnhToggleSections() {
                var isBundle = $('#is_bundle').is(':checked');
                $('#bundle-section').toggle(isBundle);
                $('#variant-title, #variant-section').toggle(!isBundle);
            }
            $('#is_bundle').on('change', hnhToggleSections);

            // ---- bundle rows ----
            $('#bundle-add-row').on('click', function () {
                var $tbody = $('#bundle-items-table tbody');
                var $proto = $tbody.find('.bundle-item-row').first();
                var $clone = $proto.clone(false);
                $clone.find('.bundle-item-select').val('');
                $clone.find('input[name="bundle_item_qty[]"]').val('1');
                $tbody.append($clone);
            });
            $(document).on('click', '.bundle-remove-row', function () {
                var $rows = $('.bundle-item-row');
                if ($rows.length > 1) {
                    $(this).closest('tr').remove();
                } else {
                    var $tbody = $('#bundle-items-table tbody');
                    var $proto = $tbody.find('.bundle-item-row').first();
                    $proto.find('.bundle-item-select').val('');
                    $proto.find('input[name="bundle_item_qty[]"]').val('1');
                }
            });

            // ---- variant rows ----
            $('#variant-add-row').on('click', function () {
                var $tbody = $('#variant-items-table tbody');
                var $proto = $tbody.find('.variant-item-row').first();
                var $clone = $proto.clone(false);
                $clone.find('input[type="text"]').val('');
                $clone.find('input[type="number"]').val('0.00');
                $clone.find('select').val('Active');
                $tbody.append($clone);
            });
            $(document).on('click', '.variant-remove-row', function () {
                var $rows = $('.variant-item-row');
                if ($rows.length > 1) {
                    $(this).closest('tr').remove();
                } else {
                    var $proto = $('#variant-items-table tbody .variant-item-row').first();
                    $proto.find('input[type="text"]').val('');
                    $proto.find('input[type="number"]').val('0.00');
                    $proto.find('select').val('Active');
                }
            });

            hnhCalcMargin();
        });
    })(jQuery);
</script>

<?php $this->view('common/footer_js'); ?>
