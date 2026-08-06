<section class="main-content-wrapper">
    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo (isset($Units) && $Units) ? lang('edit') : lang('add'); ?> <?php echo lang('unit'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Unit/addEditUnit/' . ((isset($Units) && $Units) ? $this->custom->encrypt_decrypt($Units->id, 'encrypt') : ''))); ?>
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-12 my-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('unit_name'); ?> <span class="required_star">*</span></label>
                            <input tabindex="1" type="text" name="unit_name" class="form-control" placeholder="<?php echo lang('unit_name'); ?>" value="<?php echo escape_output((isset($Units) && $Units) ? $Units->unit_name : set_value('unit_name')); ?>">
                        </div>
                        <?php if (form_error('unit_name')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('unit_name'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 my-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('status'); ?> <span class="required_star">*</span></label>
                            <select tabindex="2" name="status" class="form-control select2">
                                <option value="Active" <?php echo set_select('status', 'Active', (!isset($Units) || !$Units || $Units->status == 'Active' || !$Units->status)); ?>><?php echo lang('active'); ?></option>
                                <option value="Inactive" <?php echo set_select('status', 'Inactive', (isset($Units) && $Units && $Units->status == 'Inactive')); ?>><?php echo lang('inactive'); ?></option>
                            </select>
                        </div>
                        <?php if (form_error('status')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('status'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 my-2 col-md-12">
                        <div class="form-group">
                            <label><?php echo lang('description'); ?></label>
                            <input tabindex="3" name="description" class="form-control" value="<?php echo escape_output((isset($Units) && $Units) ? $Units->description : set_value('description')); ?>" placeholder="<?php echo lang('description'); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="upload"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a class="btn bg-blue-btn" href="<?php echo base_url() ?>Unit/Units">
                    <i data-feather="corner-up-left"></i>
                    <?php echo lang('back'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
