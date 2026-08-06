<?php
$wl = getWhiteLabel();
$site_name = '';
$footer = '';
$system_logo = base_url().'assets/branding/logo-main.png';
if($wl){
    if($wl->site_name){
        $site_name = $wl->site_name;
    }
    if($wl->footer){
        $footer = $wl->footer;
    }
    if($wl->system_logo){
        $system_logo = base_url()."images/".$wl->system_logo;
    }
// HNH Phase 6.2: brand title default (HNH Enterprise ERP)
if(!$site_name || $site_name === 'HNH Enterprise'){ $site_name = 'HNH Enterprise ERP'; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo escape_output($site_name); ?> - Reset Password</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/css/auth_modern.css?v=theme-1">
    <?php $this->load->view('partials/white_label_theme', array('white_label' => $wl)); ?>
    <link rel="icon" href="<?php echo base_url(); ?>assets/branding/favicon.ico" type="image/x-icon">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url(); ?>assets/branding/favicon-16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo base_url(); ?>assets/branding/favicon-32.png">

    <script src="<?php echo base_url(); ?>assets/bower_components/jquery/dist/jquery.min.js"></script>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo">
                    <img src="<?php echo escape_output($system_logo); ?>" alt="<?php echo escape_output($site_name); ?>">
                </div>
                <h1><?php echo lang('step_final'); ?></h1>
                <p>Set your new password</p>
            </div>

            <div class="auth-body">
                <?php if ($this->session->flashdata('exception_1')) { ?>
                    <div class="alert alert-danger">
                        <i class="fa fa-times"></i>
                        <span><?php echo escape_output($this->session->flashdata('exception_1')); unset($_SESSION['exception_1']); ?></span>
                    </div>
                <?php } ?>

                <?php if ($this->session->flashdata('exception')) { ?>
                    <div class="alert alert-success">
                        <i class="fa fa-check"></i>
                        <span><?php echo escape_output($this->session->flashdata('exception')); unset($_SESSION['exception']); ?></span>
                    </div>
                <?php } ?>

                <?php echo form_open(base_url('forgot-password-step-final')); ?>
                    <div class="form-group">
                        <label for="password"><?php echo lang('password'); ?> <span class="required">*</span></label>
                        <input type="password"
                               class="form-control <?php echo form_error('password') ? 'is-invalid' : ''; ?>"
                               id="password"
                               name="password"
                               value="<?php if(APPLICATION_MODE == 'demo'){ echo "123456"; }else{ echo set_value('password');} ?>"
                               placeholder="Enter new password"
                               required>
                        <?php if (form_error('password')) { ?>
                            <div class="invalid-feedback">
                                <?php echo form_error('password'); ?>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password"><?php echo lang('confirm_password'); ?> <span class="required">*</span></label>
                        <input type="password"
                               class="form-control <?php echo form_error('confirm_password') ? 'is-invalid' : ''; ?>"
                               id="confirm_password"
                               name="confirm_password"
                               value="<?php echo set_value('confirm_password'); ?>"
                               placeholder="Confirm new password"
                               required>
                        <?php if (form_error('confirm_password')) { ?>
                            <div class="invalid-feedback">
                                <?php echo form_error('confirm_password'); ?>
                            </div>
                        <?php } ?>
                    </div>

                    <input type="hidden" name="id" value="<?php echo escape_output($id); ?>">
                    <input type="hidden" name="matchQuestion" value="<?php echo escape_output($matchQuestion); ?>">
                    <input type="hidden" name="matchAnswer" value="<?php echo escape_output($matchAnswer); ?>">

                    <button type="submit" name="submit" value="submit" class="btn btn-primary btn-block">
                        <?php echo lang('submit'); ?>
                    </button>
                <?php echo form_close(); ?>
            </div>

            <div class="auth-footer">
                <a href="<?php echo base_url()?>authentication" class="back-link">
                    <i class="fa fa-arrow-left"></i> <?php echo lang('back_to_login'); ?>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
