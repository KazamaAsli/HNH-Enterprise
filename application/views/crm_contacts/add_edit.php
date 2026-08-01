<!-- Main content -->
<section class="main-content-wrapper">
    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit_contact') : lang('add_contact'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Crm_contacts/addEdit/' . $encrypted_id)); ?>
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('name'); ?> <span class="required_star">*</span></label>
                            <input tabindex="1" autocomplete="off" type="text" name="name" class="form-control" placeholder="<?php echo lang('name'); ?>" value="<?php echo escape_output(set_value('name', ($item ? $item->name : ''))); ?>">
                        </div>
                        <?php if (form_error('name')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('name'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('position'); ?></label>
                            <input tabindex="2" autocomplete="off" type="text" name="position" class="form-control" placeholder="<?php echo lang('position'); ?>" value="<?php echo escape_output(set_value('position', ($item ? $item->position : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('crm_company'); ?></label>
                            <select tabindex="3" name="crm_company_id" class="form-control select2">
                                <option value=""><?php echo lang('select_company'); ?></option>
                                <?php foreach ($companies as $c): ?>
                                    <option value="<?php echo escape_output($c->id); ?>" <?php echo set_select('crm_company_id', $c->id, ($item && $item->crm_company_id == $c->id)); ?>><?php echo escape_output($c->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('lead'); ?></label>
                            <select tabindex="4" name="lead_id" class="form-control select2">
                                <option value=""><?php echo lang('select_lead'); ?></option>
                                <?php foreach ($leads as $l): ?>
                                    <option value="<?php echo escape_output($l->id); ?>" <?php echo set_select('lead_id', $l->id, ($item && $item->lead_id == $l->id)); ?>><?php echo escape_output($l->lead_number); ?> - <?php echo escape_output($l->company_name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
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
                            <label><?php echo lang('is_primary'); ?></label>
                            <select tabindex="8" name="is_primary" class="form-control select2">
                                <option value="Yes" <?php echo set_select('is_primary', 'Yes', ($item && $item->is_primary == 'Yes')); ?>><?php echo lang('yes'); ?></option>
                                <option value="No" <?php echo set_select('is_primary', 'No', (!$item || $item->is_primary == 'No')); ?>><?php echo lang('no'); ?></option>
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
                <a class="btn bg-blue-btn" href="<?php echo base_url() ?>Crm_contacts/index">
                    <i data-feather="corner-up-left"></i>
                    <?php echo lang('back'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
