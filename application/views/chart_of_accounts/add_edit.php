<!-- Main content -->
<section class="main-content-wrapper">
    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit_account') : lang('add_account'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Chart_of_accounts/addEdit/' . $encrypted_id)); ?>
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('account_code'); ?> <span class="required_star">*</span></label>
                            <input tabindex="1" autocomplete="off" type="text" name="account_code" class="form-control" placeholder="<?php echo lang('account_code'); ?>" value="<?php echo escape_output(set_value('account_code', ($item ? $item->account_code : ''))); ?>">
                        </div>
                        <?php if (form_error('account_code')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('account_code'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('account_name'); ?> <span class="required_star">*</span></label>
                            <input tabindex="2" autocomplete="off" type="text" name="account_name" class="form-control" placeholder="<?php echo lang('account_name'); ?>" value="<?php echo escape_output(set_value('account_name', ($item ? $item->account_name : ''))); ?>">
                        </div>
                        <?php if (form_error('account_name')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('account_name'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('account_type'); ?> <span class="required_star">*</span></label>
                            <select name="account_type" class="form-control">
                                <?php foreach ($account_types as $tkey => $tlabel): ?>
                                    <option value="<?php echo escape_output($tkey); ?>" <?php echo set_select('account_type', $tkey, ($item && $item->account_type == $tkey)); ?>><?php echo escape_output($tlabel); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if (form_error('account_type')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('account_type'); ?></div>
                        <?php } ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('status'); ?></label>
                            <select name="is_active" class="form-control">
                                <option value="1" <?php echo set_select('is_active', '1', (!$item || (int)$item->is_active === 1)); ?>><?php echo lang('active'); ?></option>
                                <option value="0" <?php echo set_select('is_active', '0', ($item && (int)$item->is_active === 0)); ?>><?php echo lang('inactive'); ?></option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="upload"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a href="<?php echo base_url(); ?>Chart_of_accounts/index" class="btn btn-default">
                    <i data-feather="x"></i>
                    <?php echo lang('cancel'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>
