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
    <title><?php echo escape_output($site_name); ?> - Forgot Password</title>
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
                <h1><?php echo lang('step_1'); ?></h1>
                <p>Enter your email address to reset your password</p>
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

                <?php echo form_open(base_url('forgot-password-step-one')); ?>
                    <div class="form-group">
                        <label for="email_address"><?php echo lang('email_address'); ?> <span class="required">*</span></label>
                        <input type="email"
                               class="form-control <?php echo form_error('email_address') ? 'is-invalid' : ''; ?>"
                               id="email_address"
                               name="email_address"
                               value="<?php echo set_value('email_address'); ?>"
                               placeholder="Enter your email address"
                               required>
                        <?php if (form_error('email_address')) { ?>
                            <div class="invalid-feedback">
                                <?php echo form_error('email_address'); ?>
                            </div>
                        <?php } ?>
                    </div>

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
