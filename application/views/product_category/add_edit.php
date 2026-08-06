<!-- Main content -->
<section class="main-content-wrapper">
    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit') . ' ' . lang('category') : lang('add') . ' ' . lang('category'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Product_category/addEdit/' . $encrypted_id)); ?>
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('category_name'); ?> <span class="required_star">*</span></label>
                            <input tabindex="1" autocomplete="off" type="text" name="name" class="form-control" placeholder="<?php echo lang('category_name'); ?>" value="<?php echo escape_output(set_value('name', ($item ? $item->name : ''))); ?>">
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
                        <div class="form-group">
                            <label><?php echo lang('description'); ?></label>
                            <textarea tabindex="3" name="description" class="form-control" rows="3" placeholder="<?php echo lang('description'); ?>"><?php echo escape_output(set_value('description', ($item ? $item->description : ''))); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="upload"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a class="btn bg-blue-btn" href="<?php echo base_url() ?>Product_category/index">
                    <i data-feather="corner-up-left"></i>
                    <?php echo lang('back'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
