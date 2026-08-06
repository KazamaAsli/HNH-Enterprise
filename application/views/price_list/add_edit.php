<!-- Main content -->
<section class="main-content-wrapper">
    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit_price_list') : lang('add_price_list'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Price_list/addEdit/' . $encrypted_id)); ?>
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('name'); ?> <span class="required_star">*</span></label>
                            <input tabindex="1" autocomplete="off" type="text" name="name" class="form-control" placeholder="<?php echo lang('price_list_name'); ?>" value="<?php echo escape_output(set_value('name', ($item ? $item->name : ''))); ?>">
                        </div>
                        <?php if (form_error('name')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('name'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('status'); ?> <span class="required_star">*</span></label>
                            <select tabindex="2" name="status" class="form-control select2">
                                <option value="Active" <?php echo set_select('status', 'Active', (!$item || $item->status == 'Active')); ?>><?php echo lang('active'); ?></option>
                                <option value="Inactive" <?php echo set_select('status', 'Inactive', ($item && $item->status == 'Inactive')); ?>><?php echo lang('inactive'); ?></option>
                            </select>
                        </div>
                        <?php if (form_error('status')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('status'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_default" name="is_default" value="1" <?php echo ($item && $item->is_default == 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_default"><?php echo lang('set_as_default_price_list'); ?></label>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-12">
                        <div class="form-group">
                            <label><?php echo lang('description'); ?></label>
                            <textarea tabindex="3" name="description" class="form-control" rows="2" placeholder="<?php echo lang('description'); ?>"><?php echo escape_output(set_value('description', ($item ? $item->description : ''))); ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Price list lines -->
                <div class="row mt-2 mb-2">
                    <div class="col-sm-12">
                        <h4 class="box-title mb-2"><i data-feather="list"></i> <?php echo lang('price_list_items'); ?></h4>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-responsive pl-items-table" id="pl-items-table">
                        <thead>
                        <tr>
                            <th style="min-width:260px;"><?php echo lang('product_service'); ?></th>
                            <th style="min-width:140px;"><?php echo lang('price'); ?></th>
                            <th style="min-width:140px;"><?php echo lang('discount_percent'); ?></th>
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
                            $sel_price = $li ? $li->price : '';
                            $sel_disc = $li ? $li->discount_percent : '';
                            ?>
                            <tr class="pl-item-row">
                                <td>
                                    <select name="product_service_id[]" class="form-control pl-product-select">
                                        <option value=""><?php echo lang('select_product'); ?></option>
                                        <?php foreach ($products as $p): ?>
                                            <option value="<?php echo escape_output($p->id); ?>" data-price="<?php echo escape_output($p->price); ?>" <?php echo ($sel_pid == $p->id) ? 'selected' : ''; ?>>
                                                <?php echo escape_output($p->name . ($p->sku ? ' (' . $p->sku . ')' : '') . ' [' . $p->type . ']'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <input type="number" min="0" step="0.01" name="price[]" class="form-control pl-price" value="<?php echo escape_output($sel_price); ?>" placeholder="0.00">
                                </td>
                                <td>
                                    <div class="input-group">
                                        <input type="number" min="0" max="100" step="0.01" name="discount_percent[]" class="form-control pl-discount" value="<?php echo escape_output($sel_disc); ?>" placeholder="0">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm pl-remove-row"><i class="fa fa-times"></i></button>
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
                        <button type="button" id="pl-add-row" class="btn bg-blue-btn">
                            <i data-feather="plus"></i> <?php echo lang('add_item'); ?>
                        </button>
                    </div>
                </div>
            </div>

            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="upload"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a class="btn bg-blue-btn" href="<?php echo base_url() ?>Price_list/index">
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
            function plNewRow() {
                var $tbody = $('#pl-items-table tbody');
                var $proto = $tbody.find('.pl-item-row').first();
                var $clone = $proto.clone(false);
                $clone.find('.pl-product-select').val('');
                $clone.find('.pl-price').val('');
                $clone.find('.pl-discount').val('');
                $tbody.append($clone);
            }
            $('#pl-add-row').on('click', function () {
                plNewRow();
            });
            $(document).on('click', '.pl-remove-row', function () {
                var $rows = $('.pl-item-row');
                if ($rows.length > 1) {
                    $(this).closest('tr').remove();
                } else {
                    plNewRow();
                    $(this).closest('tr').remove();
                }
            });
            // auto-fill price from the selected product's master price
            $(document).on('change', '.pl-product-select', function () {
                var $row = $(this).closest('tr');
                var $name = $(this).find('option:selected');
                if ($name.length && $name.data('price') !== undefined && $name.data('price') !== '') {
                    $row.find('.pl-price').val($name.data('price'));
                }
            });
        });
    })(jQuery);
</script>

<?php $this->view('common/footer_js'); ?>
