<!-- Main content -->
<section class="main-content-wrapper">
    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit_ticket') : lang('add_ticket'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Support_ticket/addEdit/' . $encrypted_id)); ?>
            <div class="box-body">
                <?php if ($item): ?>
                <div class="row mb-3">
                    <div class="col-sm-12 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('ticket_number'); ?></label>
                            <input type="text" class="form-control" value="<?php echo escape_output($item->ticket_no); ?>" disabled>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('status'); ?></label>
                            <input type="text" class="form-control" value="<?php echo lang('ticket_status_' . strtolower(str_replace(' ', '_', $item->status))); ?>" disabled>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('created_date'); ?></label>
                            <input type="text" class="form-control" value="<?php echo $item->created_date ? escape_output(date('d M Y H:i', strtotime($item->created_date))) : '-'; ?>" disabled>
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
                            <label><?php echo lang('ticket_subject'); ?> <span class="required_star">*</span></label>
                            <input tabindex="1" autocomplete="off" type="text" name="subject" class="form-control" placeholder="<?php echo lang('ticket_subject'); ?>" value="<?php echo escape_output(set_value('subject', ($item ? $item->subject : ''))); ?>">
                        </div>
                        <?php if (form_error('subject')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('subject'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('priority'); ?></label>
                            <select name="priority" class="form-control select2">
                                <?php foreach (array('Low', 'Normal', 'High', 'Critical') as $priority): ?>
                                    <option value="<?php echo escape_output($priority); ?>" <?php echo set_select('priority', $priority, ($item && $item->priority === $priority)); ?>><?php echo lang('priority_' . strtolower($priority)); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('requester'); ?></label>
                            <select name="requester_id" class="form-control select2">
                                <option value=""><?php echo lang('select_user'); ?></option>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?php echo escape_output($u->id); ?>" <?php echo set_select('requester_id', $u->id, ($item && $item->requester_id == $u->id)); ?>><?php echo escape_output($u->full_name); ?></option>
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
                            <label><?php echo lang('warranty'); ?></label>
                            <select name="warranty_id" class="form-control select2">
                                <option value=""><?php echo lang('select_warranty'); ?></option>
                                <?php foreach ($warranties as $w): ?>
                                    <option value="<?php echo escape_output($w->id); ?>" <?php echo set_select('warranty_id', $w->id, ($item && $item->warranty_id == $w->id)); ?>><?php echo escape_output($w->warranty_no); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('sla_term'); ?></label>
                            <select name="sla_term_id" class="form-control select2">
                                <option value=""><?php echo lang('select_sla_term'); ?></option>
                                <?php foreach ($sla_terms as $sla): ?>
                                    <option value="<?php echo escape_output($sla->id); ?>" <?php echo set_select('sla_term_id', $sla->id, ($item && $item->sla_term_id == $sla->id)); ?>><?php echo escape_output($sla->sla_name); ?> (<?php echo lang('response'); ?>: <?php echo escape_output($sla->response_hours); ?>h / <?php echo lang('resolution'); ?>: <?php echo escape_output($sla->resolution_hours); ?>h)</option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted"><?php echo lang('sla_term_hint'); ?></small>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('description'); ?></label>
                            <textarea tabindex="8" class="form-control" rows="3" name="description" placeholder="<?php echo lang('description'); ?>"><?php echo escape_output(set_value('description', ($item ? $item->description : ''))); ?></textarea>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('resolution'); ?></label>
                            <textarea tabindex="9" class="form-control" rows="3" name="resolution" placeholder="<?php echo lang('resolution'); ?>"><?php echo escape_output(set_value('resolution', ($item ? $item->resolution : ''))); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="save"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a href="<?php echo base_url(); ?>Support_ticket/index" class="btn btn-default">
                    <i data-feather="x"></i>
                    <?php echo lang('cancel'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>
