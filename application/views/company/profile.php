<!-- ============================================================
  HNH ENTERPRISE COMPANY PROFILE (Phase 2.0)
============================================================ -->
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
            <?php echo lang('company_profile'); ?>
        </h3>
    </section>

    <div class="box-wrapper">
        <div class="table-box">
            <?php echo form_open_multipart(base_url('Company/index')); ?>
            <div class="box-body">
                <div class="row">
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('company_name'); ?> <span class="required_star">*</span></label>
                            <input tabindex="1" autocomplete="off" type="text" name="company_name" class="form-control" placeholder="<?php echo lang('company_name'); ?>" value="<?php echo escape_output($company_profile->company_name ?? $company_profile->business_name ?? ''); ?>">
                        </div>
                        <?php if (form_error('company_name')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('company_name'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('email'); ?></label>
                            <input tabindex="2" autocomplete="off" type="email" name="email" class="form-control" placeholder="<?php echo lang('email'); ?>" value="<?php echo escape_output($company_profile->email ?? ''); ?>">
                        </div>
                        <?php if (form_error('email')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('email'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('phone'); ?></label>
                            <input tabindex="3" autocomplete="off" type="text" name="phone" class="form-control" placeholder="<?php echo lang('phone'); ?>" value="<?php echo escape_output($company_profile->phone ?? ''); ?>">
                        </div>
                        <?php if (form_error('phone')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('phone'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('website'); ?></label>
                            <input tabindex="4" autocomplete="off" type="text" name="website" class="form-control" placeholder="<?php echo lang('website'); ?>" value="<?php echo escape_output($company_profile->website ?? ''); ?>">
                        </div>
                        <?php if (form_error('website')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('website'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('tax_number'); ?></label>
                            <input tabindex="5" autocomplete="off" type="text" name="tax_number" class="form-control" placeholder="<?php echo lang('tax_number'); ?>" value="<?php echo escape_output($company_profile->tax_number ?? ''); ?>">
                        </div>
                        <?php if (form_error('tax_number')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('tax_number'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('logo'); ?></label>
                            <input type="hidden" name="logo_p" value="<?php echo escape_output($company_profile->logo ?? ''); ?>">
                            <input tabindex="6" type="file" id="logo" accept="image/*" name="logo" class="form-control">
                            <?php if (!empty($company_profile->logo) && file_exists(FCPATH . 'images/' . $company_profile->logo)): ?>
                                <div class="company-logo-preview mt-2">
                                    <img src="<?php echo base_url() ?>images/<?php echo escape_output($company_profile->logo); ?>" alt="<?php echo lang('logo'); ?>">
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if (form_error('logo')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('logo'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('favicon'); ?></label>
                            <input type="hidden" name="favicon_p" value="<?php echo escape_output($company_profile->favicon ?? ''); ?>">
                            <input tabindex="7" type="file" id="favicon" accept="image/*" name="favicon" class="form-control">
                            <?php if (!empty($company_profile->favicon) && file_exists(FCPATH . 'images/' . $company_profile->favicon)): ?>
                                <div class="company-logo-preview mt-2">
                                    <img src="<?php echo base_url() ?>images/<?php echo escape_output($company_profile->favicon); ?>" alt="<?php echo lang('favicon'); ?>">
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if (form_error('favicon')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('favicon'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('address'); ?></label>
                            <textarea tabindex="8" name="address" class="form-control" rows="3" placeholder="<?php echo lang('address'); ?>"><?php echo escape_output($company_profile->address ?? ''); ?></textarea>
                        </div>
                        <?php if (form_error('address')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('address'); ?></div>
                        <?php } ?>
                    </div>
                    <div class="col-sm-12 mb-2 col-md-6">
                        <div class="form-group">
                            <label><?php echo lang('description'); ?></label>
                            <textarea tabindex="9" name="description" class="form-control" rows="3" placeholder="<?php echo lang('description'); ?>"><?php echo escape_output($company_profile->description ?? ''); ?></textarea>
                        </div>
                        <?php if (form_error('description')) { ?>
                            <div class="callout callout-danger my-2"><?php echo form_error('description'); ?></div>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <div class="box-footer">
                <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                    <i data-feather="upload"></i>
                    <?php echo lang('submit'); ?>
                </button>
                <a class="btn bg-blue-btn" href="<?php echo base_url() ?>Dashboard/dashboard">
                    <i data-feather="corner-up-left"></i>
                    <?php echo lang('back'); ?>
                </a>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</section>

<style>
    .company-logo-preview img {
        max-height: 60px;
        border: 1px solid rgba(209,196,196,.4);
        border-radius: 8px;
        padding: 6px;
        background: #fff;
    }
</style>
<?php $this->view('common/footer_js'); ?>
