<!-- Main content -->
<section class="main-content-wrapper">
    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit_maintenance') : lang('add_maintenance'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Maintenance_schedule/addEdit/' . $encrypted_id)); ?>
            <div class="box-body">
                <?php if ($item): ?>
                <div class="row mb-3">
                    <div class="col-sm-12 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('maintenance_number'); ?></label>
                            <input type="text" class="form-control" value="<?php echo escape_output($item->schedule_no); ?>" disabled>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('status'); ?></label>
                            <input type="text" class="form-control" value="<?php echo lang('maintenance_status_' . strtolower(str_replace(' ', '_', $item->status))); ?>" disabled>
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
                            <label><?php echo lang('maintenance_title'); ?> <span class="required_star">*</span></label>
                            <input tabindex="1" autocomplete="off" type="text" name="title" class="form-control" placeholder="<?php echo lang('maintenance_title'); ?>" value="<?php echo escape_output(set_value('title', ($item ? $item->title : ''))); ?>">
                        </div>
                        <?php if (form_error('title')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('title'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('maintenance_type'); ?> <span class="required_star">*</span></label>
                            <select name="maintenance_type" class="form-control select2">
                                <option value="Preventive" <?php echo set_select('maintenance_type', 'Preventive', (!$item || $item->maintenance_type === 'Preventive')); ?>><?php echo lang('maintenance_type_preventive'); ?></option>
                                <option value="Corrective" <?php echo set_select('maintenance_type', 'Corrective', ($item && $item->maintenance_type === 'Corrective')); ?>><?php echo lang('maintenance_type_corrective'); ?></option>
                            </select>
                        </div>
                    </div>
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
                            <label><?php echo lang('assignee'); ?></label>
                            <select name="assignee_id" class="form-control select2">
                                <option value=""><?php echo lang('select_user'); ?></option>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?php echo escape_output($u->id); ?>" <?php echo set_select('assignee_id', $u->id, ($item && $item->assignee_id == $u->id)); ?>><?php echo escape_output($u->full_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('schedule_date'); ?></label>
                            <input tabindex="7" autocomplete="off" type="text" name="schedule_date" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output(set_value('schedule_date', ($item ? $item->schedule_date : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('start_date'); ?></label>
                            <input tabindex="8" autocomplete="off" type="text" name="start_date" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output(set_value('start_date', ($item ? $item->start_date : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('end_date'); ?></label>
                            <input tabindex="9" autocomplete="off" type="text" name="end_date" class="form-control customDatepicker" placeholder="yyyy-mm-dd" value="<?php echo escape_output(set_value('end_date', ($item ? $item->end_date : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('description'); ?></label>
                            <textarea tabindex="10" class="form-control" rows="3" name="description" placeholder="<?php echo lang('description'); ?>"><?php echo escape_output(set_value('description', ($item ? $item->description : ''))); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="save"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a href="<?php echo base_url(); ?>Maintenance_schedule/index" class="btn btn-default">
                    <i data-feather="x"></i>
                    <?php echo lang('cancel'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>
