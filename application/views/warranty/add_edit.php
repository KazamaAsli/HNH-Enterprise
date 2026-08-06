<!-- Main content -->
<section class="main-content-wrapper">
    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit_warranty') : lang('add_warranty'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Warranty/addEdit/' . $encrypted_id)); ?>
            <div class="box-body">
                <?php if ($item): ?>
                <div class="row mb-3">
                    <div class="col-sm-12 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('warranty_number'); ?></label>
                            <input type="text" class="form-control" value="<?php echo escape_output($item->warranty_no); ?>" disabled>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('status'); ?></label>
                            <input type="text" class="form-control" value="<?php echo lang('warranty_status_' . strtolower($item->status)); ?>" disabled>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($item_error): ?>
                    <div class="callout callout-danger my-2"><?php echo $item_error; ?></div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('product_service'); ?></label>
                            <select name="product_service_id" class="form-control select2">
                                <option value=""><?php echo lang('select_product_service'); ?></option>
                                <?php foreach ($products_services as $ps): ?>
                                    <option value="<?php echo escape_output($ps->id); ?>" <?php echo set_select('product_service_id', $ps->id, ($item && $item->product_service_id == $ps->id)); ?>><?php echo escape_output($ps->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('customer'); ?></label>
                            <select name="customer_id" class="form-control select2">
                                <option value=""><?php echo lang('select_customer'); ?></option>
                                <?php foreach ($customers as $c): ?>
                                    <option value="<?php echo escape_output($c->id); ?>" <?php echo set_select('customer_id', $c->id, ($item && $item->customer_id == $c->id)); ?>><?php echo escape_output($c->customer_code . ' - ' . $c->company_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('sales_invoice'); ?></label>
                            <select name="sales_invoice_id" class="form-control select2">
                                <option value=""><?php echo lang('select_sales_invoice'); ?></option>
                                <?php foreach ($sales_invoices as $inv): ?>
                                    <option value="<?php echo escape_output($inv->id); ?>" <?php echo set_select('sales_invoice_id', $inv->id, ($item && $item->sales_invoice_id == $inv->id)); ?>><?php echo escape_output($inv->invoice_no); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('start_date'); ?></label>
                            <input tabindex="3" autocomplete="off" type="text" name="start_date" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output(set_value('start_date', ($item ? $item->start_date : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('end_date'); ?></label>
                            <input tabindex="4" autocomplete="off" type="text" name="end_date" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output(set_value('end_date', ($item ? $item->end_date : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('description'); ?></label>
                            <textarea tabindex="5" class="form-control" rows="3" name="description" placeholder="<?php echo lang('description'); ?>"><?php echo escape_output(set_value('description', ($item ? $item->description : ''))); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="save"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a href="<?php echo base_url(); ?>Warranty/index" class="btn btn-default">
                    <i data-feather="x"></i>
                    <?php echo lang('cancel'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>
