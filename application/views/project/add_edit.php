<!-- Main content -->
<section class="main-content-wrapper">
    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit_project') : lang('add_project'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Project/addEdit/' . $encrypted_id)); ?>
            <div class="box-body">
                <?php if ($item): ?>
                <div class="row mb-3">
                    <div class="col-sm-12 col-md-3">
                        <div class="form-group">
                            <label><?php echo lang('project_number'); ?></label>
                            <input type="text" class="form-control" value="<?php echo escape_output($item->project_no); ?>" disabled>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-3">
                        <div class="form-group">
                            <label><?php echo lang('sales_order_reference'); ?></label>
                            <input type="text" class="form-control" value="<?php echo escape_output($item->sales_order_no ?: '-'); ?>" disabled>
                        </div>
                    </div>
                    <?php if (!empty($item->sales_order_id)): ?>
                    <div class="col-sm-12 col-md-3">
                        <div class="form-group">
                            <label><?php echo lang('spent'); ?></label>
                            <input type="text" class="form-control" value="<?php echo escape_output(formatAmountForCompany($item->spent_amount, getCompanyInfo())); ?>" disabled>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <?php if ($item_error): ?>
                    <div class="callout callout-danger my-2"><?php echo $item_error; ?></div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('project_name'); ?> <span class="required_star">*</span></label>
                            <input tabindex="1" autocomplete="off" type="text" name="project_name" class="form-control" placeholder="<?php echo lang('project_name'); ?>" value="<?php echo escape_output(set_value('project_name', ($item ? $item->project_name : ''))); ?>">
                        </div>
                        <?php if (form_error('project_name')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('project_name'); ?></div>
                        <?php } ?>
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
                            <label><?php echo lang('internal_pic'); ?></label>
                            <select name="pic_id" class="form-control select2">
                                <option value=""><?php echo lang('select_pic'); ?></option>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?php echo escape_output($u->id); ?>" <?php echo set_select('pic_id', $u->id, ($item && $item->pic_id == $u->id)); ?>><?php echo escape_output($u->full_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('budget'); ?></label>
                            <input tabindex="4" autocomplete="off" type="text" name="budget" class="form-control" placeholder="<?php echo lang('budget'); ?>" value="<?php echo escape_output(set_value('budget', ($item ? $item->budget : '0'))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('start_date'); ?></label>
                            <input tabindex="5" autocomplete="off" type="text" name="start_date" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output(set_value('start_date', ($item ? $item->start_date : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('target_completion_date'); ?></label>
                            <input tabindex="6" autocomplete="off" type="text" name="target_completion_date" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output(set_value('target_completion_date', ($item ? $item->target_completion_date : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('description'); ?></label>
                            <textarea tabindex="7" class="form-control" rows="3" name="description" placeholder="<?php echo lang('description'); ?>"><?php echo escape_output(set_value('description', ($item ? $item->description : ''))); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="save"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a href="<?php echo base_url(); ?>Project/index" class="btn btn-default">
                    <i data-feather="x"></i>
                    <?php echo lang('cancel'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>
