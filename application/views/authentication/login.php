<?php
$wl = getWhiteLabel();
$site_name = '';
// HNH Phase 6.2: production brand assets (assets/branding/)
$system_logo = base_url()."assets/branding/logo-main.png";
$favicon = base_url()."assets/branding/favicon.ico";
if($wl){
    if(!empty($wl->site_name))   $site_name   = $wl->site_name;
    // HNH Phase 6.3: login banner ALWAYS uses the official assets/branding/logo-main.png
    // (README branding: logo-main dipakai pada Login). The old whitelabel banner
    // file in images/ is no longer used.
    // HNH Phase 6.3: favicon ALWAYS the official assets/branding set (old removed).
}
$company      = getMainCompany();
// HNH Phase 6.2: brand title default (HNH Enterprise ERP)
$display_name = ($site_name && $site_name !== 'HNH Enterprise') ? $site_name : 'HNH Enterprise ERP';

$active_login_button = $this->session->flashdata('active_login_button');
unset($_SESSION['active_login_button']);
if(!$active_login_button) $active_login_button = $company->active_login_button;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo escape_output($display_name); ?> - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/pin_login/src/jquery.pinlogin.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/css/auth_modern.css?v=theme-1">
    <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/notify/toastr.css">
    <link rel="icon" href="<?php echo escape_output($favicon); ?>" type="image/x-icon">
    <!-- HNH Phase 6.3: favicon set — official assets/branding files only -->
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo base_url(); ?>assets/branding/favicon-16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo base_url(); ?>assets/branding/favicon-32.png">
    <?php $this->load->view('partials/white_label_theme', array('white_label' => $wl)); ?>

    <script src="<?php echo base_url(); ?>assets/bower_components/jquery/dist/jquery.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/pin_login/dist/jquery.pinlogin.min.js"></script>
    <script src="<?php echo base_url(); ?>frequent_changing/js/login.js?v=1.1"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            height: 100vh;
            overflow: hidden;
            margin: 0;
            padding: 0;
        }
        .auth-split-container {
            display: flex;
            height: 100vh;
            width: 100%;
        }
        .auth-left-panel {
            flex: 0 0 45%;
            background: linear-gradient(135deg, var(--app-primary-muted, #315A82) 0%, var(--app-primary-strong, #142A45) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px;
            color: white;
            position: relative;
            overflow: hidden;
        }
        .auth-left-panel::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 15s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.3; }
        }
        .auth-left-content {
            position: relative;
            z-index: 1;
            max-width: 500px;
        }
        /* HNH login watermark: the official logo-main.png is used as a soft hero
           background on the left panel (center / contain / no-repeat / ~8% opacity).
           The Welcome text stays in front (z-index 1 above the watermark layer). */
        .auth-left-panel::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url('<?php echo $system_logo; ?>');
            background-position: center;
            background-repeat: no-repeat;
            background-size: contain;
            opacity: 0.08;
            pointer-events: none;
            z-index: 0;
        }
        .auth-left-title {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        .auth-left-subtitle {
            font-size: 18px;
            line-height: 1.6;
            opacity: 0.95;
            margin-bottom: 40px;
        }
        .auth-features {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .feature-icon {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .feature-text {
            font-size: 16px;
            line-height: 1.4;
        }
        .auth-right-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            overflow-y: auto;
        }
        .auth-form-container {
            width: 100%;
            max-width: 440px;
            padding: 40px;
        }
        .auth-form-header {
            margin-bottom: 32px;
        }
        .auth-form-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }
        .auth-form-header p {
            font-size: 15px;
            color: #6b7280;
        }
        .login-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 24px;
        }
        .login-tab {
            flex: 1;
            padding: 12px;
            text-align: center;
            background: #f3f4f6;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            color: #6b7280;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .login-tab:hover {
            background: #e5e7eb;
        }
        .login-tab.active_login_btn {
            background: linear-gradient(135deg, var(--app-primary-muted, #315A82) 0%, var(--app-primary-strong, #142A45) 100%);
            color: #ffffff;
            border-color: var(--app-primary-muted, #315A82);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }
        .required {
            color: #ef4444;
        }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            font-size: 15px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--app-primary-muted, #315A82);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .form-control.is-invalid {
            border-color: #ef4444;
        }
        .invalid-feedback {
            color: #ef4444;
            font-size: 13px;
            margin-top: 6px;
        }
        .btn {
            padding: 12px 24px;
            font-size: 15px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--app-primary-muted, #315A82) 0%, var(--app-primary-strong, #142A45) 100%);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3);
        }
        .btn-block {
            width: 100%;
            display: block;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        .login-forgot {
            text-align: center;
            margin-top: 16px;
        }
        .login-forgot a {
            color: #6b7280;
            text-decoration: none;
            font-size: 14px;
        }
        .login-forgot a:hover {
            color: var(--app-primary-muted, #315A82);
        }
        .login-signup {
            text-align: center;
            margin-top: 16px;
        }
        .login-signup a {
            color: var(--app-primary-muted, #315A82);
            text-decoration: none;
            font-weight: 600;
        }
        .login-version {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: #9ca3af;
        }
        .demo-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }
        .btn_demo {
            flex: 1 1 auto;
            min-width: 80px;
            padding: 8px 12px;
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            color: #374151;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            text-align: center;
            transition: all 0.3s ease;
        }
        .btn_demo:hover {
            background: var(--app-primary-muted, #315A82);
            color: #ffffff;
            border-color: var(--app-primary-muted, #315A82);
        }
        .login-pin-wrap {
            margin-bottom: 24px;
        }
        .display_none_login {
            display: none;
        }
        .cta-demo-link, .cta-default-whatsapp {
            margin-top: 16px;
            text-align: center;
        }
        .custom_shadow {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        @media (max-width: 1024px) {
            .auth-split-container {
                flex-direction: column;
            }
            .auth-left-panel {
                flex: 0 0 auto;
                min-height: 300px;
                padding: 40px 30px;
            }
            .auth-left-title {
                font-size: 32px;
            }
            .auth-features {
                display: none;
            }
            .auth-right-panel {
                flex: 1;
            }
        }
    </style>
</head>
<body>
    <div class="auth-split-container">
        <div class="auth-left-panel">
            <div class="auth-left-content">
                <h1 class="auth-left-title">Welcome to <?php echo escape_output($display_name); ?></h1>
                <p class="auth-left-subtitle">Modern business management platform designed to streamline your operations and boost efficiency.</p>

                <div class="auth-features">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fa fa-dashboard"></i>
                        </div>
                        <div class="feature-text">
                            <strong>Real-time Analytics</strong><br>
                            Track sales and performance instantly
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fa fa-mobile"></i>
                        </div>
                        <div class="feature-text">
                            <strong>Multi-device Support</strong><br>
                            Access from anywhere, anytime
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fa fa-lock"></i>
                        </div>
                        <div class="feature-text">
                            <strong>Secure & Reliable</strong><br>
                            Your data is protected with encryption
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="auth-right-panel">
            <div class="auth-form-container">
                <div class="auth-form-header">
                    <h1>Sign In</h1>
                    <p>Enter your credentials to access your account</p>
                </div>

                <input type="hidden" value="<?php echo escape_output($company->login_type); ?>" id="login_button_type">

                <?php if($company->login_type == 1): ?>
                <div class="login-tabs">
                    <a href="#" class="login-tab btn_login_pin_type <?php echo $active_login_button==1?'active_login_btn':''; ?> active_login_button" data-id="1">
                        <i class="fa fa-user"></i> Username
                    </a>
                    <a href="#" class="login-tab btn_login_pin_type btn_pin_trigger <?php echo $active_login_button==2?'active_login_btn':''; ?> active_login_button" data-id="2">
                        <i class="fa fa-lock"></i> PIN
                    </a>
                </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('exception_1')): ?>
                    <div class="alert alert-danger">
                        <i class="fa fa-times"></i>
                        <span><?php echo escape_output($this->session->flashdata('exception_1')); unset($_SESSION['exception_1']); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('exception')): ?>
                    <div class="alert alert-success">
                        <i class="fa fa-check"></i>
                        <span><?php echo escape_output($this->session->flashdata('exception')); unset($_SESSION['exception']); ?></span>
                    </div>
                <?php endif; ?>

                <?php echo form_open(base_url().'Authentication/loginCheck', ['novalidate'=>'novalidate']); ?>

                    <div class="login-pin-wrap div_1 display_none_login" id="loginpin"></div>
                    <input type="hidden" name="login_pin" id="login_pin" value="">
                    <input type="hidden" name="active_login_button_hidden" id="active_login_button_hidden" value="<?php echo $active_login_button; ?>">

                    <div class="form-group div_2">
                        <label for="email_address"><?php echo lang('email_address'); ?> <span class="required">*</span></label>
                        <input type="text"
                               class="form-control <?php echo form_error('email_address') ? 'is-invalid' : ''; ?>"
                               id="email_address"
                               name="email_address"
                               value="<?php echo APPLICATION_MODE=='demo' ? 'admin@hnhenterprise.local' : set_value('email_address'); ?>"
                               placeholder="<?php echo lang('email_address'); ?>"
                               required>
                        <?php if(form_error('email_address')): ?>
                            <div class="invalid-feedback"><?php echo form_error('email_address'); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="form-group div_2">
                        <label for="password"><?php echo lang('password'); ?> <span class="required">*</span></label>
                        <input type="password"
                               class="form-control <?php echo form_error('password') ? 'is-invalid' : ''; ?>"
                               id="password"
                               name="password"
                               value="<?php echo APPLICATION_MODE=='demo' ? 'HNH@2026!' : set_value('password'); ?>"
                               placeholder="••••••••"
                               required>
                        <?php if(form_error('password')): ?>
                            <div class="invalid-feedback"><?php echo form_error('password'); ?></div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block div_2 submit_login" name="submit" value="submit">
                        <i class="fa fa-sign-in"></i> <?php echo lang('login'); ?>
                    </button>

                <?php echo form_close(); ?>

                <div class="login-forgot">
                    <a href="<?php echo base_url(); ?>forgot-password-step-one">
                        <i class="fa fa-question-circle"></i> <?php echo lang('forgot_password'); ?>
                    </a>
                </div>

                <?php if(isServiceAccessOnly('sGmsJaFJE') && $company->saas_landing_page==1): ?>
                <div class="login-signup">
                    <a href="<?php echo base_url(); ?>#pricing"><?php echo lang('Signup'); ?></a>
                </div>
                <?php endif; ?>

                <?php $system_version_number = $this->session->userdata('system_version_number'); ?>
                <?php if($system_version_number): ?>
                    <div class="login-version">v<?php echo escape_output($system_version_number); ?></div>
                <?php endif; ?>

                <?php if(APPLICATION_MODE == 'demo'): ?>
                <div class="demo-wrap">
                    <a class="set_data btn_demo" data-email="admin@hnhenterprise.local" data-password="HNH@2026!" href="#">Administrator</a>
                </div>
                <?php
                $language_manifesto = isset($company->language_manifesto) ? $company->language_manifesto : '';
                ?>
                <div class="cta-demo-link" style="display:none;">
                    <?php if(str_rot13($language_manifesto)=="eriutoeri"):?>
                        <a class="btn btn-primary custom_shadow" href="https://hnh-enterprise.com" target="_blank">Buy Now</a>
                    <?php else:?>
                        <a class="btn btn-primary custom_shadow" href="https://hnh-enterprise.com" target="_blank">Buy Now</a>
                    <?php endif;?>
                </div>
                <div class="cta-default-whatsapp">
                    <a class="btn btn-primary custom_shadow" href="https://wa.me/8801812391633" target="_blank" rel="noopener">
                        <i class="fa fa-whatsapp"></i> Any questions?
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="<?php echo base_url(); ?>frequent_changing/notify/toastr.js"></script>
    <script>window.APPLICATION_MODE = '<?php echo defined("APPLICATION_MODE") ? APPLICATION_MODE : "live"; ?>';</script>
    <script src="<?php echo base_url(); ?>frequent_changing/js/demo-cta.js"></script>
</body>
</html>
