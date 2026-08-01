<!-- Main content -->
<section class="main-content-wrapper">
    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit_lead') : lang('add_lead'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Crm_leads/addEdit/' . $encrypted_id)); ?>
            <div class="box-body">
                <?php if ($item): ?>
                <div class="row mb-3">
                    <div class="col-sm-12 col-md-3">
                        <div class="form-group">
                            <label><?php echo lang('lead_number'); ?></label>
                            <input type="text" class="form-control" value="<?php echo escape_output($item->lead_number); ?>" disabled>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('company_name'); ?> <span class="required_star">*</span></label>
                            <input tabindex="1" autocomplete="off" type="text" name="company_name" class="form-control" placeholder="<?php echo lang('company_name'); ?>" value="<?php echo escape_output(set_value('company_name', ($item ? $item->company_name : ''))); ?>">
                        </div>
                        <?php if (form_error('company_name')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('company_name'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('owner'); ?></label>
                            <input tabindex="2" autocomplete="off" type="text" name="owner" class="form-control" list="crm_owner_suggestions" placeholder="<?php echo lang('owner'); ?>" value="<?php echo escape_output(set_value('owner', ($item ? ($item->owner ? $item->owner : (isset($item->owner_user_name) ? $item->owner_user_name : '')) : ''))); ?>">
                            <datalist id="crm_owner_suggestions">
                                <?php foreach ($owner_suggestions as $os): ?>
                                    <option value="<?php echo escape_output($os); ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('pic'); ?></label>
                            <input tabindex="3" autocomplete="off" type="text" name="pic" class="form-control" list="crm_pic_suggestions" placeholder="<?php echo lang('pic'); ?>" value="<?php echo escape_output(set_value('pic', ($item ? $item->pic : ''))); ?>">
                            <datalist id="crm_pic_suggestions">
                                <?php foreach ($pic_suggestions as $ps): ?>
                                    <option value="<?php echo escape_output($ps); ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('lead_date'); ?></label>
                            <input tabindex="4" autocomplete="off" type="text" name="lead_date" class="form-control datepicker" placeholder="<?php echo lang('lead_date'); ?>" value="<?php echo escape_output(set_value('lead_date', ($item && $item->lead_date ? $item->lead_date : date('Y-m-d')))); ?>">
                            <small class="text-muted"><?php echo lang('lead_date_hint'); ?></small>
                        </div>
                        <?php if (form_error('lead_date')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('lead_date'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('phone'); ?></label>
                            <input tabindex="5" autocomplete="off" type="text" name="phone" class="form-control" placeholder="<?php echo lang('phone'); ?>" value="<?php echo escape_output(set_value('phone', ($item ? $item->phone : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('whatsapp'); ?></label>
                            <input tabindex="6" autocomplete="off" type="text" name="whatsapp" class="form-control" placeholder="<?php echo lang('whatsapp'); ?>" value="<?php echo escape_output(set_value('whatsapp', ($item ? $item->whatsapp : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('email'); ?></label>
                            <input tabindex="7" autocomplete="off" type="email" name="email" class="form-control" placeholder="<?php echo lang('email'); ?>" value="<?php echo escape_output(set_value('email', ($item ? $item->email : ''))); ?>">
                        </div>
                        <?php if (form_error('email')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('email'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('address'); ?></label>
                            <textarea tabindex="8" name="address" class="form-control" rows="2" placeholder="<?php echo lang('address'); ?>"><?php echo escape_output(set_value('address', ($item ? $item->address : ''))); ?></textarea>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('business_type'); ?></label>
                            <input tabindex="9" autocomplete="off" type="text" name="business_type" class="form-control" placeholder="<?php echo lang('business_type'); ?>" value="<?php echo escape_output(set_value('business_type', ($item ? $item->business_type : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('source'); ?></label>
                            <input tabindex="10" autocomplete="off" type="text" name="source" class="form-control" placeholder="<?php echo lang('source'); ?>" value="<?php echo escape_output(set_value('source', ($item ? $item->source : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('interest_product'); ?></label>
                            <select tabindex="11" name="interest_product_id" class="form-control select2">
                                <option value=""><?php echo lang('select_product'); ?></option>
                                <?php foreach ($products_services as $ps): ?>
                                    <?php if ($ps->type == 'PRODUCT'): ?>
                                        <option value="<?php echo escape_output($ps->id); ?>" <?php echo set_select('interest_product_id', $ps->id, ($item && $item->interest_product_id == $ps->id)); ?>><?php echo escape_output($ps->name); ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('interest_service'); ?></label>
                            <select tabindex="12" name="interest_service_id" class="form-control select2">
                                <option value=""><?php echo lang('select_service'); ?></option>
                                <?php foreach ($products_services as $ps): ?>
                                    <?php if ($ps->type == 'SERVICE'): ?>
                                        <option value="<?php echo escape_output($ps->id); ?>" <?php echo set_select('interest_service_id', $ps->id, ($item && $item->interest_service_id == $ps->id)); ?>><?php echo escape_output($ps->name); ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('sales_pic'); ?></label>
                            <select tabindex="13" name="sales_pic_id" class="form-control select2">
                                <option value=""><?php echo lang('select_sales'); ?></option>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?php echo escape_output($u->id); ?>" <?php echo set_select('sales_pic_id', $u->id, ($item && $item->sales_pic_id == $u->id)); ?>><?php echo escape_output($u->full_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('status'); ?> <span class="required_star">*</span></label>
                            <select tabindex="14" name="status" class="form-control select2">
                                <?php foreach (array('New','Contacted','Meeting','Survey','Demo','Negotiation','Quotation','Won','Lost') as $st): ?>
                                    <option value="<?php echo $st; ?>" <?php echo set_select('status', $st, (!$item || $item->status == $st)); ?>><?php echo $st; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if (form_error('status')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('status'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('priority'); ?> <span class="required_star">*</span></label>
                            <select tabindex="15" name="priority" class="form-control select2">
                                <option value="Low" <?php echo set_select('priority', 'Low', (!$item || $item->priority == 'Low')); ?>><?php echo lang('low'); ?></option>
                                <option value="Medium" <?php echo set_select('priority', 'Medium', (!$item || $item->priority == 'Medium')); ?>><?php echo lang('medium'); ?></option>
                                <option value="High" <?php echo set_select('priority', 'High', ($item && $item->priority == 'High')); ?>><?php echo lang('high'); ?></option>
                            </select>
                        </div>
                        <?php if (form_error('priority')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('priority'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-12">
                        <div class="form-group">
                            <label><?php echo lang('notes'); ?></label>
                            <textarea tabindex="16" name="notes" class="form-control" rows="3" placeholder="<?php echo lang('notes'); ?>"><?php echo escape_output(set_value('notes', ($item ? $item->notes : ''))); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="upload"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a class="btn bg-blue-btn" href="<?php echo base_url() ?>Crm_leads/index">
                    <i data-feather="corner-up-left"></i>
                    <?php echo lang('back'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>

<script>
    $(document).ready(function () {
        // Initialize datepickers (format: yyyy-mm-dd, any date selectable incl. past)
        if (typeof $.fn.datepicker !== 'undefined') {
            $('.datepicker').each(function () {
                if (!$(this).data('datepicker')) {
                    $(this).datepicker({
                        format: 'yyyy-mm-dd',
                        autoclose: true,
                        todayHighlight: true
                    });
                }
            });
        }
    });
</script>
