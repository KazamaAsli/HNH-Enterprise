<!-- Main content -->
<section class="main-content-wrapper">
    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit_crm_company') : lang('add_crm_company'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Crm_companies/addEdit/' . $encrypted_id)); ?>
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
                            <label><?php echo lang('business_type'); ?></label>
                            <input tabindex="2" autocomplete="off" type="text" name="business_type" class="form-control" placeholder="<?php echo lang('business_type'); ?>" value="<?php echo escape_output(set_value('business_type', ($item ? $item->business_type : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('owner'); ?></label>
                            <input tabindex="3" autocomplete="off" type="text" name="owner" class="form-control" list="crm_owner_suggestions" placeholder="<?php echo lang('owner'); ?>" value="<?php echo escape_output(set_value('owner', ($item ? ($item->owner ? $item->owner : (isset($item->owner_user_name) ? $item->owner_user_name : '')) : ''))); ?>">
                            <datalist id="crm_owner_suggestions">
                                <?php foreach ($owner_suggestions as $os): ?>
                                    <option value="<?php echo escape_output($os); ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('phone'); ?></label>
                            <input tabindex="4" autocomplete="off" type="text" name="phone" class="form-control" placeholder="<?php echo lang('phone'); ?>" value="<?php echo escape_output(set_value('phone', ($item ? $item->phone : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('whatsapp'); ?></label>
                            <input tabindex="5" autocomplete="off" type="text" name="whatsapp" class="form-control" placeholder="<?php echo lang('whatsapp'); ?>" value="<?php echo escape_output(set_value('whatsapp', ($item ? $item->whatsapp : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('email'); ?></label>
                            <input tabindex="6" autocomplete="off" type="email" name="email" class="form-control" placeholder="<?php echo lang('email'); ?>" value="<?php echo escape_output(set_value('email', ($item ? $item->email : ''))); ?>">
                        </div>
                        <?php if (form_error('email')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('email'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('website'); ?></label>
                            <input tabindex="7" autocomplete="off" type="text" name="website" class="form-control" placeholder="<?php echo lang('website'); ?>" value="<?php echo escape_output(set_value('website', ($item ? $item->website : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-8">
                        <div class="form-group">
                            <label><?php echo lang('address'); ?></label>
                            <textarea tabindex="8" name="address" class="form-control" rows="2" placeholder="<?php echo lang('address'); ?>"><?php echo escape_output(set_value('address', ($item ? $item->address : ''))); ?></textarea>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-12">
                        <div class="form-group">
                            <label><?php echo lang('notes'); ?></label>
                            <textarea tabindex="9" name="notes" class="form-control" rows="3" placeholder="<?php echo lang('notes'); ?>"><?php echo escape_output(set_value('notes', ($item ? $item->notes : ''))); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="upload"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a class="btn bg-blue-btn" href="<?php echo base_url() ?>Crm_companies/index">
                    <i data-feather="corner-up-left"></i>
                    <?php echo lang('back'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>

<?php $this->view('common/footer_js'); ?>
