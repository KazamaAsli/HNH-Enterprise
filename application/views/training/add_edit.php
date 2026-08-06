<!-- Main content -->
<section class="main-content-wrapper">
    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit_training') : lang('add_training'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Training/addEdit/' . $encrypted_id)); ?>
            <div class="box-body">
                <?php if ($item): ?>
                <div class="row mb-3">
                    <div class="col-sm-12 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('training_number'); ?></label>
                            <input type="text" class="form-control" value="<?php echo escape_output($item->training_no); ?>" disabled>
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
                            <label><?php echo lang('training_title'); ?> <span class="required_star">*</span></label>
                            <input tabindex="1" autocomplete="off" type="text" name="title" class="form-control" placeholder="<?php echo lang('training_title'); ?>" value="<?php echo escape_output(set_value('title', ($item ? $item->title : ''))); ?>">
                        </div>
                        <?php if (form_error('title')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('title'); ?></div>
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
                            <label><?php echo lang('project'); ?></label>
                            <select name="project_id" class="form-control select2">
                                <option value=""><?php echo lang('select_project'); ?></option>
                                <?php foreach ($projects as $p): ?>
                                    <option value="<?php echo escape_output($p->id); ?>" <?php echo set_select('project_id', $p->id, ($item && $item->project_id == $p->id)); ?>><?php echo escape_output($p->project_no . ' - ' . $p->project_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('sales_order'); ?></label>
                            <select name="sales_order_id" class="form-control select2">
                                <option value=""><?php echo lang('select_sales_order'); ?></option>
                                <?php foreach ($sales_orders as $so): ?>
                                    <option value="<?php echo escape_output($so->id); ?>" <?php echo set_select('sales_order_id', $so->id, ($item && $item->sales_order_id == $so->id)); ?>><?php echo escape_output($so->sales_order_no); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('trainer'); ?></label>
                            <select name="trainer_id" class="form-control select2">
                                <option value=""><?php echo lang('select_trainer'); ?></option>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?php echo escape_output($u->id); ?>" <?php echo set_select('trainer_id', $u->id, ($item && $item->trainer_id == $u->id)); ?>><?php echo escape_output($u->full_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('schedule_start'); ?></label>
                            <input tabindex="3" autocomplete="off" type="text" name="schedule_start" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output(set_value('schedule_start', ($item ? $item->schedule_start : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('schedule_end'); ?></label>
                            <input tabindex="4" autocomplete="off" type="text" name="schedule_end" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output(set_value('schedule_end', ($item ? $item->schedule_end : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('location'); ?></label>
                            <input tabindex="5" autocomplete="off" type="text" name="location" class="form-control" placeholder="<?php echo lang('location'); ?>" value="<?php echo escape_output(set_value('location', ($item ? $item->location : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('description'); ?></label>
                            <textarea tabindex="6" class="form-control" rows="3" name="description" placeholder="<?php echo lang('description'); ?>"><?php echo escape_output(set_value('description', ($item ? $item->description : ''))); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="save"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a href="<?php echo base_url(); ?>Training/index" class="btn btn-default">
                    <i data-feather="x"></i>
                    <?php echo lang('cancel'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>
