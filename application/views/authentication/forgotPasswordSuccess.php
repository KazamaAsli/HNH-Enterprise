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
    <title><?php echo escape_output($site_name); ?> - Password Sent</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/css/auth_modern.css?v=theme-1">
    <?php $this->load->view('partials/white_label_theme', array('white_label' => $wl)); ?>
    <link rel="icon" href="<?php echo base_url(); ?>assets/branding/favicon.ico" type="image/x-icon">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url(); ?>assets/branding/favicon-16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo base_url(); ?>assets/branding/favicon-32.png">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo">
                    <img src="<?php echo escape_output($system_logo); ?>" alt="<?php echo escape_output($site_name); ?>">
                </div>
                <h1>Password Sent Successfully</h1>
                <p>Check your email for the new password</p>
            </div>

            <div class="auth-body" style="text-align: center; padding: 50px 30px;">
                <div style="margin-bottom: 30px;">
                    <i class="fa fa-check-circle" style="font-size: 80px; color: #10b981;"></i>
                </div>
                <p style="font-size: 15px; color: #6b7280; margin-bottom: 30px;">
                    An auto-generated password has been sent to your email address. Please check your inbox and use it to login.
                </p>
                <a href="<?php echo base_url(); ?>Authentication/index" class="btn btn-primary btn-block">
                    <i class="fa fa-sign-in"></i> Go to Login Page
                </a>
            </div>
        </div>
    </div>
</body>
</html>
