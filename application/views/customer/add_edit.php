<!-- Main content -->
<section class="main-content-wrapper">
    <?php
    if ($this->session->flashdata('exception')) {
        echo '<section class="alert-wrapper">
            <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <div class="alert-body">
            <p class="m-0"><i class="icon fa fa-check"></i>';
        echo escape_output($this->session->flashdata('exception'));
        unset($_SESSION['exception']);
        echo '</p></div></div></section>';
    }
    if ($this->session->flashdata('exception_er')) {
        echo '<section class="alert-wrapper">
            <div class="alert alert-danger alert-dismissible fade show">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            <div class="alert-body">
            <p class="m-0"><i class="icon fa fa-exclamation-triangle"></i>';
        echo escape_output($this->session->flashdata('exception_er'));
        unset($_SESSION['exception_er']);
        echo '</p></div></div></section>';
    }
    ?>

    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo $item ? lang('edit_customer') : lang('add_customer'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open(base_url('Customer/addEdit/' . $encrypted_id)); ?>
            <div class="box-body">
                <?php if ($item): ?>
                <div class="row mb-3">
                    <div class="col-sm-12 col-md-3">
                        <div class="form-group">
                            <label><?php echo lang('customer_code'); ?></label>
                            <input type="text" class="form-control" value="<?php echo escape_output($item->customer_code); ?>" disabled>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('company_name'); ?> <span class="required_star">*</span></label>
                            <input tabindex="1" autocomplete="off" type="text" name="company_name" class="form-control" placeholder="<?php echo lang('company_name'); ?>" value="<?php echo escape_output(set_value('company_name', ($item ? $item->company_name : ''))); ?>">
                        </div>
                        <?php if (form_error('company_name')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('company_name'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('contact_person'); ?></label>
                            <input tabindex="2" autocomplete="off" type="text" name="contact_person" class="form-control" placeholder="<?php echo lang('contact_person'); ?>" value="<?php echo escape_output(set_value('contact_person', ($item ? $item->contact_person : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('phone'); ?></label>
                            <input tabindex="3" autocomplete="off" type="text" name="phone" class="form-control" placeholder="<?php echo lang('phone'); ?>" value="<?php echo escape_output(set_value('phone', ($item ? $item->phone : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('whatsapp'); ?></label>
                            <input tabindex="4" autocomplete="off" type="text" name="whatsapp" class="form-control" placeholder="<?php echo lang('whatsapp'); ?>" value="<?php echo escape_output(set_value('whatsapp', ($item ? $item->whatsapp : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('email'); ?></label>
                            <input tabindex="5" autocomplete="off" type="text" name="email" class="form-control" placeholder="<?php echo lang('email'); ?>" value="<?php echo escape_output(set_value('email', ($item ? $item->email : ''))); ?>">
                        </div>
                        <?php if (form_error('email')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('email'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2">
                        <div class="form-group">
                            <label><?php echo lang('address'); ?></label>
                            <textarea tabindex="6" class="form-control" rows="2" name="address" placeholder="<?php echo lang('address'); ?>"><?php echo escape_output(set_value('address', ($item ? $item->address : ''))); ?></textarea>
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('city'); ?></label>
                            <input tabindex="7" autocomplete="off" type="text" name="city" class="form-control" placeholder="<?php echo lang('city'); ?>" value="<?php echo escape_output(set_value('city', ($item ? $item->city : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('province'); ?></label>
                            <input tabindex="8" autocomplete="off" type="text" name="province" class="form-control" placeholder="<?php echo lang('province'); ?>" value="<?php echo escape_output(set_value('province', ($item ? $item->province : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('postal_code'); ?></label>
                            <input tabindex="9" autocomplete="off" type="text" name="postal_code" class="form-control" placeholder="<?php echo lang('postal_code'); ?>" value="<?php echo escape_output(set_value('postal_code', ($item ? $item->postal_code : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('npwp'); ?> <span class="text-muted">(<?php echo lang('optional'); ?>)</span></label>
                            <input tabindex="10" autocomplete="off" type="text" name="npwp" class="form-control" placeholder="<?php echo lang('npwp'); ?>" value="<?php echo escape_output(set_value('npwp', ($item ? $item->npwp : ''))); ?>">
                        </div>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('status'); ?> <span class="required_star">*</span></label>
                            <select name="status" class="form-control select2">
                                <option value="Active" <?php echo set_select('status', 'Active', (!$item || $item->status == 'Active')); ?>><?php echo lang('active'); ?></option>
                                <option value="Inactive" <?php echo set_select('status', 'Inactive', ($item && $item->status == 'Inactive')); ?>><?php echo lang('inactive'); ?></option>
                            </select>
                        </div>
                        <?php if (form_error('status')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('status'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-4">
                        <div class="form-group">
                            <label><?php echo lang('notes'); ?></label>
                            <textarea tabindex="11" class="form-control" rows="1" name="notes" placeholder="<?php echo lang('notes'); ?>"><?php echo escape_output(set_value('notes', ($item ? $item->notes : ''))); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="upload"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a href="<?php echo base_url(); ?>Customer/index" class="btn btn-default">
                    <i data-feather="x"></i>
                    <?php echo lang('cancel'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>
