<?php
    $getCompanyInfo = getCompanyInfo();
    $wl = json_decode(isset($getCompanyInfo->white_label) && $getCompanyInfo->white_label ? $getCompanyInfo->white_label : '');
    $system_logo = '';
    $site_name = '';
    $favicon = '';
    $wl = getWhiteLabel();
    $favicon = '';
    if($wl){
        if($wl->site_name){
            $site_name = $wl->site_name;
        }
        if($wl->footer){
            $footer = $wl->footer;
        }
        if($wl->system_logo){
            $system_logo = base_url()."images/".$wl->system_logo;
        }else{
            $system_logo = base_url()."images/logo.png";
        }
        // HNH Phase 3.14: only use the stored favicon when the file actually exists
        // (a stale whitelabel filename caused a 404 console error on every page load)
        if(isset($wl->favicon) && $wl->favicon && file_exists(FCPATH . 'images/' . $wl->favicon)){
            $favicon = base_url()."images/".$wl->favicon;
        }else{
            $favicon = base_url()."images/favicon.ico";
        }
    }
    $data_c = getLanguageManifesto();
    $language_manifesto = $this->session->userdata('language_manifesto');
    $designation = $this->session->userdata('designation');
    $outlet_id = $this->session->userdata('outlet_id');
    $user_id = $this->session->userdata('user_id');
    $uri = $this->uri->segment(2);
    $language = $this->session->userdata('language');
    // HNH Phase 4.2A: only English and Indonesian are supported. Normalize any
    // stale/unsupported session value to English so the layout never renders
    // removed-language styles.
    if (!checkAvailableLang($language)) {
        $language = 'english';
    }

    // HNH Phase 3.9: the dashboard greeting (logo + title + subtitle) is rendered
    // inside the topbar header ONLY on the Dashboard page.
    $is_dashboard = (strtolower((string) $this->uri->segment(1)) === 'dashboard');

    $theme_colors = getWhiteLabelThemeColors($wl);
    $base_color = $theme_colors['primary'];
    $base_color2 = $theme_colors['primary_hex_alpha_10'];
    $dashboard_chart_color = $theme_colors['primary_hex_alpha_27'];


?>
<!DOCTYPE html>
<html>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo escape_output($site_name); ?></title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <!-- jQuery 3.7 -->
    <script src="<?php echo base_url(); ?>assets/bower_components/jquery/dist/jquery.min.js"></script>
    <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/newDesign/lib/currency-flags/dist/currency-flags.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/css/custom_css.css">
    <!-- Sweet alert -->
    <script src="<?php echo base_url(); ?>assets/POS/sweetalert2/dist/sweetalert.min.js"></script>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/POS/sweetalert2/dist/sweetalert.min.css">
    <!-- Numpad -->
    <script src="<?php echo base_url(); ?>assets/bower_components/numpad/jquery.numpad.js"></script>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/numpad/jquery.numpad.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/numpad/theme.css">
    <!--datepicker-->
    <!-- bootstrap datepicker -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/datepicker/datepicker.css">
    <!-- bootstrap datepicker -->
    <script src="<?php echo base_url(); ?>assets/bower_components/datepicker/bootstrap-datepicker.js"></script>
    <!-- Select2 -->
    <script src="<?php echo base_url(); ?>assets/bower_components/select2/dist/js/select2.full.min.js"></script>
    <!-- Select2 -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/select2/dist/css/select2.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css-framework/bootstrap-new/bootstrap.min.css?v=theme-1">
    <!-- New Admin Panel Design -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/newDesign/style.css?v=theme-1">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/fontawesome-free-6.5.1-web/css/all.min.css?var=1.6">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/jquery.mCustomScrollbar.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/perfect-scrollbar/dist/perfect-scrollbar.css">
    <!-- Favicon -->
    <link rel="shortcut icon" href="<?php echo escape_output($favicon) ?>" type="image/x-icon">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/AdminLTE.css?v=theme-1">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/custom/userHome.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/common.css?v=theme-1">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/nice-select/css/nice-select.css">
    <!-- Slick Slidear CSS -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/slick-slider/slick.css">
    <!-- Google Font -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/local/google_font.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/css/custom_tooltip.css?v=theme-1">
    <script src="<?php echo base_url(); ?>frequent_changing/js/user_home.js"></script>
    <link rel="manifest" href="<?php echo base_url(); ?>manifest.json">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="<?php echo isset($site_name) && $site_name ? escape_output($site_name) : 'HNH Enterprise'; ?>">
    <script>if('serviceWorker'in navigator){navigator.serviceWorker.register('<?php echo base_url(); ?>sw.js');}</script>
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/css/userHomeResponsive.css">
    <!-- User Home Navbar Redesign -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/css/userHomeNavbar.css?v=1.4">
    <?php if (strtolower((string) $this->uri->segment(1)) === 'integrationsettings'
        || strtolower((string) $this->uri->segment(1)) === 'integration'): ?>
        <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/css/integrationSettings.css?v=1.0">
    <?php endif; ?>
    <?php $this->load->view('partials/white_label_theme', array('white_label' => $wl)); ?>

    <style>
        :root {
            --admin-nav-accent: <?php echo $base_color?>;
            --admin-nav-accent-soft: <?php echo $base_color2?>;
        }
        .main-sidebar .sidebar-menu li.treeview > .treeview-menu .treeMenuActive a, .main-sidebar2 .sidebar-menu li.treeview > .treeview-menu .treeMenuActive a {
            color: <?php echo $base_color?>;
        }
        .main-sidebar .sidebar-menu li.treeview > .treeview-menu .treeMenuActive, .main-sidebar2 .sidebar-menu li.treeview > .treeview-menu .treeMenuActive {
            background-color: rgba(209, 196, 196, 0.168627451);
        }
        .main-sidebar .sidebar-menu li.treeview > .treeview-menu .treeMenuActive .child-menu:after, .main-sidebar2 .sidebar-menu li.treeview > .treeview-menu .treeMenuActive .child-menu:after {
            border: 3px solid <?php echo $base_color?>;
        }
        .menu-open .treeview-menu li:hover {
            color: <?php echo $base_color?>;
            background-color: #d1c4c42b;
        }
        .bg-blue-btn {
            background-color: <?php echo $base_color?> !important;
        }
        .bg-blue-btn:hover, .bg-blue-btn:focus {
            box-shadow: 0 8px 25px -8px <?php echo $base_color?> !important;
        }
        .new-btn {
            background-color: <?php echo $base_color2?> !important;
            color: <?php echo $base_color?> !important;
        }
        .new-btn:hover, .new-btn:focus {
            box-shadow: 0 8px 25px -8px <?php echo $base_color2?> !important;
        }
        .select2-container--default .select2-results__option[aria-selected=true] {
            background-color: <?php echo $base_color2?>;
            color: #143157 !important;
        }
        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: <?php echo $base_color2?>;
            color: #143157 !important;
        }
        .dataTables_wrapper .dataTables_paginate.paging_simple_numbers .paginate_button.active a {
            background-color: <?php echo $base_color?>;
        }

        .form-group .tooltip_custom {
            color: <?php echo $base_color?>;
        }
        .container input:checked ~ .checkmark {
            border-color: <?php echo $base_color?>;
            background-color: <?php echo $base_color?>;
            box-shadow: 0 2px 4px 0 <?php echo $base_color?>;
        }
        .form-group .form-control:focus {
            border-color: <?php echo $base_color?>;
        }
        .select2-container--default .select2-search--dropdown .select2-search__field {
            border-color:  <?php echo $base_color?>;
        }
        .main-header .navbar .navbar-custom-menu .lang-dropdown .lang-dropdown-menu li:hover {
            background-color: <?php echo $base_color2?>;
            color: <?php echo $base_color?>;
        }
        .main-header .navbar .navbar-custom-menu .lang-dropdown .lang-dropdown-menu li:hover a{
            color: <?php echo $base_color?>;
        }
        .main-header .navbar .navbar-custom-menu:last-child .c-dropdown-menu li a:hover {
            background-color: <?php echo $base_color2?>;
            color: <?php echo $base_color?>;
        }

        .form-group input[type=radio]:checked {
            background-color: <?php echo $base_color?>;
            border-color: <?php echo $base_color?>;
            box-shadow: 0 2px 5px <?php echo $base_color2?>;
        }
        .food_menu_slider .class_category:hover {
            border: 1px solid <?php echo $base_color?>;
        }
        .header_custom .class_category p{
            color: <?php echo $base_color?>;
        }
        .header_custom .active1 {
            border:  1px solid <?php echo $base_color?>;
        }
        .menu-item-custom .details .price {
            color: <?php echo $base_color?>;
        }
        .menu-item-custom .details .more-btn i{
            background-color: <?php echo $base_color?>;
        }
        .total-payable{
            background: <?php echo $base_color?>;
        }
        ::-webkit-scrollbar-thumb {
            background: <?php echo $base_color?>;
        }
        .custom_td{
            border: 1px solid transparent;
            color: <?php echo $base_color?>;
            background-color: <?php echo $base_color2?>;
        }
        .custom_td_active {
            border: 1px solid <?php echo $base_color?>;
            background-color: <?php echo $base_color?>;
        }
        .progress-bar {
            background-color: <?php echo $base_color2?>;
            color: <?php echo $base_color?>;
        }
        .grid_view2 .active{
            border: 1px solid <?php echo $base_color?>;
        }
        /* ---- HNH Phase 3.2 - Brand identity ---- */
        .hnh-brand-card { display: inline-flex; align-items: center; gap: 10px; min-width: 0; }
        .hnh-brand-logo { width: 44px; max-width: 100%; height: auto; border-radius: 10px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.22); flex: 0 0 auto; }
        .hnh-brand-text { display: flex; flex-direction: column; line-height: 1.18; min-width: 0; }
        .hnh-brand-name { font-size: 15px; font-weight: 800; color: #0f172a; letter-spacing: 0.2px; white-space: nowrap; }
        .hnh-brand-tagline { font-size: 10px; font-weight: 700; color: #2563EB; text-transform: uppercase; letter-spacing: 0.8px; white-space: nowrap; }
        .hnh-brand-version { font-size: 10px; font-weight: 500; color: #94a3b8; letter-spacing: 0.3px; }
    </style>        <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/css/userHomeSidebar.css?v=1.8">
    <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/css/listCreateAction.css?v=1.0">
    <!-- HNH Phase 3.12: Dashboard polish & UI consistency (loaded last so it layers over legacy styles) -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/css/userHomePolish.css?v=1.0">
    
<div class="loader"></div>
<body class="hold-transition skin-blue admin-navbar-redesign<?php echo $is_dashboard ? ' admin-dashboard-view' : ''; ?>">
<input type="hidden" id="base_color" value="<?php echo $base_color?>">
<input type="hidden" id="base_color2" value="<?php echo $base_color2?>">
<input type="hidden" id="dashboard_chart_color" value="<?php echo $dashboard_chart_color?>">
<input type="hidden" id="ingredient" value="<?php echo lang('ingredient'); ?>">
<input type="hidden" id="stock_value" value="<?php echo lang('stock_value'); ?>">
<input type="hidden" id="currency" value="<?php echo escape_output($this->session->userdata('currency')); ?>">
<input type="hidden" id="csrf_name_" value="<?php echo escape_output($this->security->get_csrf_token_name()); ?>">
<input type="hidden" id="csrf_value_" value="<?php echo escape_output($this->security->get_csrf_hash()); ?>">
<input type="hidden" id="warning" value="<?php echo lang('alert'); ?>">
<input type="hidden" id="a_error" value="<?php echo lang('error'); ?>">
<input type="hidden" id="ok" value="<?php echo lang('ok'); ?>">
<input type="hidden" id="cancel" value="<?php echo lang('cancel'); ?>">
<input type="hidden" id="are_you_sure" value="<?php echo lang('are_you_sure'); ?>">
<input type="hidden" id="duplicate_txt" value="<?php echo lang('duplicate_confirm'); ?>">
<input type="hidden" id="not_closed_yet" value="<?php echo lang('not_closed_yet'); ?>">
<input type="hidden" id="opening_balance" value="<?php echo lang('opening_balance'); ?>">
<input type="hidden" id="paid_amount" value="<?php echo lang('paid_amount'); ?>">
<input type="hidden" id="customer_due_receive" value="<?php echo lang('customer_due_receive'); ?>">
<input type="hidden" id="opening_balance" value="<?php echo lang('opening_balance'); ?>">
<input type="hidden" id="paid_amount" value="<?php echo lang('paid_amount'); ?>">
<input type="hidden" id="customer_due_receive" value="<?php echo lang('customer_due_receive'); ?>">
<input type="hidden" id="in_" value="<?php echo lang('in'); ?>">
<input type="hidden" id="cash" value="<?php echo lang('cash'); ?>">
<input type="hidden" id="txt_balance" value="<?php echo lang('balance'); ?>">
<input type="hidden" id="paypal" value="<?php echo lang('paypal'); ?>">
<input type="hidden" id="sale" value="<?php echo lang('sale'); ?>">
<input type="hidden" id="card" value="<?php echo lang('card'); ?>">
<input type="hidden" id="register_not_open" value="<?php echo lang('register_not_open'); ?>">
<input type="hidden" id="base_url_" value="<?php echo base_url(); ?>">
<input type="hidden" id="site_logo" value="<?php echo base_url(); ?>assets/media/logo.png">
<input type="hidden" id="site_favicon" value="<?php echo escape_output($favicon) ?>">
<input type="hidden" id="saas_m_ch" value="<?=file_exists(APPPATH.'controllers/Service.php')?'yes':''?>">
<input type="hidden" id="ir_precision" value="<?php echo escape_output($getCompanyInfo->precision)?>">
<input type="hidden" id="decimals_separator" value="<?php echo escape_output($getCompanyInfo->decimals_separator)?>">
<input type="hidden" id="thousands_separator" value="<?php echo escape_output($getCompanyInfo->thousands_separator)?>">
<input type="hidden" id="hidden_currency" value="<?php echo escape_output($getCompanyInfo->currency)?>">
<input type="hidden" id="currency_position" value="<?php echo escape_output($getCompanyInfo->currency_position)?>">
<input type="hidden" id="company_id_indexdb" value="<?php echo escape_output($this->session->userdata('company_id')); ?>">
<input type="hidden" id="user_id" value="<?php echo escape_output($this->session->userdata('user_id')); ?>">
<input type="hidden" class="active_menu_tmp" value="<?php echo escape_output($this->session->userdata('active_menu_tmp'))?>">
<input type="hidden" class="is_saas" value="<?php echo isServiceAccess('','','sGmsJaFJE')?>">
    <div class="main-preloader">
        <div class="lds-ring"><div></div><div></div><div></div><div></div></div>
    </div>
    <!-- Site wrapper -->
    <div class="wrapper">

        <header class="main-header admin-command-header">
            <nav class="navbar navbar-static-top admin-command-bar" aria-label="<?php echo lang('quick_links'); ?>">
                <div class="wrapper_up_wrapper admin-navbar-shell">
                    <div class="hh_wrapper admin-navbar-content">
                        <div class="navbar-custom-menu admin-navbar-primary">
                            <div class="menu-trigger-box">
                                <button type="button" data-toggle="push-menu" class="st admin-nav-icon-button admin-mobile-menu-trigger" aria-label="<?php echo lang('menu'); ?>" aria-controls="admin-primary-sidebar" aria-expanded="false">
                                    <i data-feather="align-right" aria-hidden="true"></i>
                                </button>
                                <button type="button" class="om admin-nav-icon-button" aria-label="<?php echo lang('quick_links'); ?>" aria-controls="admin-quick-actions" aria-expanded="false">
                                    <i data-feather="grid" aria-hidden="true"></i>
                                </button>
                            </div>
                            <ul class="screen-list admin-quick-actions" id="admin-quick-actions" aria-label="<?php echo lang('quick_links'); ?>">
                                <?php
                                // HNH Phase 3.6: check-in/check-out clock quick action removed (Welcome Card on dashboard).
                                $company_id = $this->session->userdata('company_id');
                                $user_id = $this->session->userdata('user_id');
                                ?>
                                <?php if ($this->session->userdata('outlet_id')) { ?>
                                <!-- User Account: style can be found in dropdown.less -->
                                
                                
                                <?php if ($this->session->userdata('role') == "Admin") { ?>
                                
                                <?php
                                        }
                                        $url = $this->uri->segment(2);
                                        if ($url == "addEditSale"):
                                            ?>
                                <li class="dropdown user user-menu">
                                    <a href="javascript:void(0)" onclick="shortcut();" class="new-btn admin-quick-action" aria-label="<?php echo lang('shortcut_keys'); ?>" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="<?php echo lang('shortcut_keys'); ?>">
                                        <i class="fa fa-keyboard-o" aria-hidden="true"></i>
                                        <span class="quick-action-label"><?php echo lang('shortcut_keys'); ?></span>
                                    </a>
                                </li>
                                <?php endif;
                                if($designation!="Waiter"):
                                ?>

                                    
                                <?php
                                    endif;
                                 } ?>
                            </ul>
                        </div>

                        <?php if ($is_dashboard): ?>
                        <!-- HNH Phase 3.9: Greeting merged into the topbar (the old standalone Greeting Card was removed) -->
                        <div class="navbar-custom-menu admin-navbar-greeting" id="admin-dashboard-greeting">
                            <div class="hnh-header-logo-wrap">
                                <img src="<?php echo base_url(); ?>images/hnh_logo.svg" alt="HNH Enterprise" class="hnh-header-logo">
                            </div>
                            <div class="hnh-header-text">
                                <h1 class="hnh-header-title">Halo, Sir. Sudah siap memuaskan ambisi hari ini? 😊</h1>
                                <p class="hnh-header-subtitle">Saatnya menggoda lebih banyak pelanggan, menaklukkan lebih banyak pasar, dan biarkan omzet berbicara lebih keras daripada kata-kata.</p>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="navbar-custom-menu admin-navbar-account">
                            <ul class="menu-list" aria-label="<?php echo lang('profile'); ?>">
                                    <li class="dropdown lang-dropdown">
                                        <?php
                                          // HNH Phase 4.2A: only English and Indonesian are supported.
                                          $available_langs = getAvailableLanguages(true);
                                          $language=$this->session->userdata('language');
                                          if (!checkAvailableLang($language)) {
                                              $language = 'english';
                                          }
                                          $active_lang_label = isset($available_langs[$language]) ? $available_langs[$language] : '🇬🇧 English';
                                        ?>
                                        <button class="dropdown-toggle new-btn admin-language-button" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-controls="admin-language-menu">
                                            <i data-feather="globe" aria-hidden="true"></i>
                                            <span><?php echo escape_output($active_lang_label)?></span>
                                            <i data-feather="chevron-down" class="admin-chevron" aria-hidden="true"></i>
                                        </button>
                                        <ul class="lang-dropdown-menu" id="admin-language-menu" role="menu">
                                            <?php
                                            foreach ($available_langs as $lang_key => $lang_label):?>
                                                    <li>
                                                        <a role="menuitem" href="<?php echo base_url()?>Authentication/setlanguage/<?php echo escape_output($lang_key)?>"> <span><?php echo escape_output($lang_label)?></span></a>
                                                    </li>
                                                <?php
                                            endforeach;
                                            ?>
                                        </ul>
                                    </li>
                                    <li class="user-info-box" tabindex="0" aria-haspopup="true" aria-label="<?php echo lang('profile'); ?>">
                                        <div class="user-profile">
                                            <div class="user-info">
                                                <p class="user-name"><?php echo escape_output($this->session->userdata('full_name')); ?></p>
                                                <?php
                                                    $role = $this->session->userdata('role');
                                                    $designation = $this->session->userdata('designation');
                                                ?>
                                                <span class="user-role"><?php echo escape_output($designation)?></span>
                                            </div>
                                            <img class="user-avatar" src="<?=base_url()?>images/avatar.png" alt="<?php echo escape_output($this->session->userdata('full_name')); ?>">
                                            <i data-feather="chevron-down" class="admin-chevron" aria-hidden="true"></i>
                                        </div>
                                        <div class="c-dropdown-menu" role="menu">
                                            <ul aria-label="<?php echo lang('profile'); ?>">
                                                <?php
                                                $getAccessURL = ucfirstcustom($this->uri->segment(1));
                                                $menu_access = $this->session->userdata('menu_access');
                                                if (isset($menu_access) && $menu_access && in_array($getAccessURL, $menu_access)):
                                                ?>
                                                <li  data-access="view-291" class="menu_assign_class"><a role="menuitem" href="<?php echo base_url()?>User/users"><i data-feather="sliders"></i> <?php echo lang('manage_users')?></a></li>
                                                <?php
                                                  endif;
                                                ?>
                                                <li  data-access="update-298" class="menu_assign_class"><a role="menuitem" href="<?php echo base_url()?>Authentication/changeProfile"><i data-feather="user"></i> <?php echo lang('change_profile')?></a></li>
                                                <li  data-access="update-300" class="menu_assign_class"><a role="menuitem" href="<?php echo base_url()?>Authentication/changePassword"><i data-feather="key"></i> <?php echo lang('change_password')?></a></li>
                                                <li   class="menu_assign_class"><a role="menuitem" href="<?=base_url()?>Authentication/logOut"><i data-feather="log-out"></i> <?php echo lang('logout')?></a></li>
                                            </ul>
                                        </div>
                                    </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
        </header>

        
        <!-- Left side column. contains the sidebar -->
        <aside id="admin-primary-sidebar" class="main-sidebar admin-sidebar" aria-label="<?php echo lang('main_navigation'); ?>">
            <!-- HNH Phase 3.7: sidebar collapse/minimize feature removed permanently -->
            <a href="<?php echo base_url()?>Authentication/userProfile" class="logo-wrapper admin-sidebar-brand" aria-label="<?php echo escape_output($site_name); ?>">
                <!-- logo for regular state and mobile devices -->
                <span class="logo-lg hnh_font_div hnh-brand-card">
                     <img src="<?php echo base_url(); ?>images/hnh_logo.svg" alt="HNH Enterprise" class="hnh-brand-logo">
                    <span class="hnh-brand-text">
                        <strong class="hnh-brand-name">HNH Enterprise</strong>
                        <small class="hnh-brand-tagline">Business Management</small>
                        <small class="hnh-brand-version">Build 1.0 Foundation</small>
                    </span>
                </span>
            </a>
            <!-- Admin Logo Part End -->
            <section class="sidebar" aria-label="<?php echo lang('main_navigation'); ?>">
                <!-- HNH Phase 3.10: Today Widget (informational only; realtime clock driven by user_home.js) -->
                <div class="user-panel hnh-today-widget" role="group" aria-label="Today">
                    <div class="hnh-today-row">
                        <span class="hnh-today-icon" aria-hidden="true">📅</span>
                        <span class="hnh-today-day" id="hnh_today_day">—</span>
                    </div>
                    <div class="hnh-today-date" id="hnh_today_date">—</div>
                    <div class="hnh-today-row">
                        <span class="hnh-today-icon" aria-hidden="true">🕒</span>
                        <span class="hnh-today-time" id="hnh_today_time" role="timer" aria-label="Jam realtime">--:--:--</span>
                    </div>
                </div>
                <!-- <ul class="sidebar-menu">
                    <li class="header"><?php echo lang('main_navigation'); ?></li>
                </ul> -->
                <div id="left_menu_to_scroll" class="admin-sidebar-scroll">
                    <!-- sidebar menu: : style can be found in sidebar.less -->
                    <ul class="sidebar-menu ps ps--active-x ps--active-y tree" data-widget="tree" aria-label="<?php echo lang('main_navigation'); ?>">
                        <li class="menu-header small border_bottom_none common_use">
                            <span class="menu-header-text"><?php echo lang('Common_Usages');?></span>
                        </li>
                        <li  class="menu_assign_class menu__cidirp_1 common_use" data-menu__cid="irp_1">
                            <a  href="<?php echo base_url()?>Authentication/userProfile">
                                <i data-feather="home"></i>
                                <span> <?php echo lang('home'); ?></span>
                            </a>
                        </li>
                        <?php if(isServiceAccess('','','sGmsJaFJE')): ?>
                        <li class="treeview menu__cidirp_2 common_use">
                            <a href="javascript:void(0)">
                                <i data-feather="sliders"></i>
                                <span><?php echo lang('Saas'); ?></span>
                            </a>
                            <ul class="treeview-menu">
                                <li data-access="saas" class="menu_assign_class" data-menu__cid="irp_2"><a class="child-menu" href="<?php echo base_url()?>Service/siteSetting">
                                        <?php echo lang('site_setting'); ?></a></li>

                                <li data-access="saas" class="menu_assign_class" data-menu__cid="irp_2"><a class="child-menu" href="<?php echo base_url()?>Service/emailSetting">
                                        <?php echo lang('email_setting'); ?></a></li>
 
                                <li data-access="saas" class="menu_assign_class" data-menu__cid="irp_2"><a class="child-menu" href="<?php echo base_url()?>Service/paymentSetting">
                                        <?php echo lang('Payment_Setting'); ?></a></li>
                                <li data-access="saas" class="menu_assign_class" data-menu__cid="irp_2"><a class="child-menu" href="<?php echo base_url()?>Service/addEditCompany">
                                        <?php echo lang('Add'); ?> <?php echo lang('Company'); ?></a></li>
                                <li data-access="saas" class="menu_assign_class" data-menu__cid="irp_2"><a class="child-menu" href="<?php echo base_url()?>Service/companies">
                                        <?php echo lang('List'); ?> <?php echo lang('Company'); ?></a></li>

                                <li data-access="saas" class="menu_assign_class" data-menu__cid="irp_2"><a class="child-menu" href="<?php echo base_url()?>Service/addManualPayment">
                                        <?php echo lang('Add'); ?> <?php echo lang('Manual_Payment'); ?></a></li>
                                <li data-access="saas" class="menu_assign_class" data-menu__cid="irp_2"><a class="child-menu" href="<?php echo base_url()?>Service/paymentHistory">
                                        <?php echo lang('List'); ?> <?php echo lang('Manual_Payment'); ?></a></li>
                                <li data-access="saas" class="menu_assign_class" data-menu__cid="irp_2"><a class="child-menu" href="<?php echo base_url()?>Service/addPricingPlan">
                                        <?php echo lang('Add'); ?> <?php echo lang('Pricing_Plan'); ?></a></li>
                                <li data-access="saas" class="menu_assign_class" data-menu__cid="irp_2"><a class="child-menu" href="<?php echo base_url()?>Service/pricingPlans">
                                        <?php echo lang('List'); ?> <?php echo lang('Pricing_Plan'); ?></a></li>
                            </ul>
                        </li>
                        <?php endif?>
                        <li data-access="view-1" class="menu_assign_class menu__cidirp_5 common_use" data-menu__cid="irp_5">
                            <a style="display: ;" href="<?php echo base_url()?>Dashboard/dashboard">
                                <i data-feather="bar-chart"></i>
                                <span> <?php echo lang('dashboard'); ?></span>
                            </a>
                        </li>
                        <li data-access="view-372" class="menu_assign_class menu__cidirp_50 common_use" data-menu__cid="irp_50">
                            <a style="display: ;" href="<?php echo base_url()?>Company/index">
                                <i data-feather="briefcase"></i>
                                <span> <?php echo lang('company'); ?></span>
                            </a>
                        </li>
                        <li data-access="view-375" class="menu_assign_class menu__cidirp_51 common_use" data-menu__cid="irp_51">
                            <a style="display: ;" href="<?php echo base_url()?>Products_services/index">
                                <i data-feather="package"></i>
                                <span> <?php echo lang('products_services'); ?></span>
                            </a>
                        </li>

                        <li class="treeview menu__cidirp_33 common_use">
                            <a href="javascript:void(0)">
                                <i data-feather="users"></i>
                                <span><?php echo lang('crm'); ?></span>
                            </a>
                            <ul class="treeview-menu">
                                <li data-access="view-380" class="menu_assign_class" data-menu__cid="irp_33"><a class="child-menu" href="<?php echo base_url()?>Crm/index">
                                        <?php echo lang('crm_dashboard'); ?></a></li>
                                <li data-access="view-382" class="menu_assign_class" data-menu__cid="irp_33"><a class="child-menu" href="<?php echo base_url()?>Crm_leads/index">
                                        <?php echo lang('leads'); ?></a></li>
                                <!-- HNH Phase 4.2: Master Customer (foundation for Quotation/SO/Invoice/Payment/Project/Maintenance) -->
                                <li data-access="view-446" class="menu_assign_class" data-menu__cid="irp_33"><a class="child-menu" href="<?php echo base_url()?>Customer/index">
                                        <?php echo lang('customers'); ?></a></li>
                                <li data-access="view-387" class="menu_assign_class" data-menu__cid="irp_33"><a class="child-menu" href="<?php echo base_url()?>Crm_companies/index">
                                        <?php echo lang('crm_companies'); ?></a></li>
                                <li data-access="view-392" class="menu_assign_class" data-menu__cid="irp_33"><a class="child-menu" href="<?php echo base_url()?>Crm_contacts/index">
                                        <?php echo lang('contacts'); ?></a></li>
                                <li data-access="view-397" class="menu_assign_class" data-menu__cid="irp_33"><a class="child-menu" href="<?php echo base_url()?>Crm_activities/index">
                                        <?php echo lang('activities'); ?></a></li>
                                <li data-access="view-402" class="menu_assign_class" data-menu__cid="irp_33"><a class="child-menu" href="<?php echo base_url()?>Crm_follow_ups/index">
                                        <?php echo lang('follow_up'); ?></a></li>
                                <li data-access="view-407" class="menu_assign_class" data-menu__cid="irp_33"><a class="child-menu" href="<?php echo base_url()?>Crm_timeline/index">
                                        <?php echo lang('timeline'); ?></a></li>
                            </ul>
                        </li>

                        <!-- HNH Phase 4.1: Finance (Kas HNH Enterprise) -->
                        <li class="treeview menu__cidirp_34 common_use">
                            <a href="javascript:void(0)">
                                <i data-feather="credit-card"></i>
                                <span><?php echo lang('finance'); ?></span>
                            </a>
                            <ul class="treeview-menu">
                                <li data-access="view-425" class="menu_assign_class" data-menu__cid="irp_34"><a class="child-menu" href="<?php echo base_url()?>Finance/index">
                                        <?php echo lang('finance_dashboard'); ?></a></li>
                                <li data-access="view-427" class="menu_assign_class" data-menu__cid="irp_34"><a class="child-menu" href="<?php echo base_url()?>Finance/kas">
                                        <?php echo lang('cash_dashboard'); ?></a></li>
                                <li data-access="view-429" class="menu_assign_class" data-menu__cid="irp_34"><a class="child-menu" href="<?php echo base_url()?>Finance_income/index">
                                        <?php echo lang('income'); ?></a></li>
                                <li data-access="view-434" class="menu_assign_class" data-menu__cid="irp_34"><a class="child-menu" href="<?php echo base_url()?>Finance_expense/index">
                                        <?php echo lang('expense'); ?></a></li>
                                <li data-access="view-439" class="menu_assign_class" data-menu__cid="irp_34"><a class="child-menu" href="<?php echo base_url()?>Finance_mutation/index">
                                        <?php echo lang('mutation'); ?></a></li>
                                <li data-access="view-441" class="menu_assign_class" data-menu__cid="irp_34"><a class="child-menu" href="<?php echo base_url()?>Finance_category/index">
                                        <?php echo lang('categories'); ?></a></li>
                            </ul>
                        </li>

                        <!-- HNH Phase 4.3: Sales (Quotation) -->
                        <li class="treeview menu__cidirp_35 common_use">
                            <a href="javascript:void(0)">
                                <i data-feather="file-text"></i>
                                <span><?php echo lang('sales'); ?></span>
                            </a>
                            <ul class="treeview-menu">
                                <li data-access="view-451" class="menu_assign_class" data-menu__cid="irp_35"><a class="child-menu" href="<?php echo base_url()?>Quotation/index">
                                        <?php echo lang('quotation'); ?></a></li>
                                <li data-access="view-456" class="menu_assign_class" data-menu__cid="irp_35"><a class="child-menu" href="<?php echo base_url()?>SalesOrder/index">
                                        <?php echo lang('sales_order'); ?></a></li>
                                <li data-access="view-461" class="menu_assign_class" data-menu__cid="irp_35"><a class="child-menu" href="<?php echo base_url()?>SalesInvoice/index">
                                        <?php echo lang('sales_invoice'); ?></a></li>
                            </ul>
                        </li>

                        <?php if(false): /* HNH Phase 3.2: Outlets menu hidden (single-company mode); re-enable for multi-company/branch */ ?>
                        <?php
                        if(str_rot13($language_manifesto)=="eriutoeri"):?>
                        <li class="treeview menu__cidirp_3 common_use">
                            <a href="javascript:void(0)">
                                <i data-feather="grid"></i>
                                <span><?php echo lang('outlets'); ?></span>
                            </a>
                            <ul class="treeview-menu">
                                <li data-access="add-67" class="menu_assign_class" data-menu__cid="irp_3"><a class="child-menu" href="<?php echo base_url()?>Outlet/addEditOutlet">
                                        <?php echo lang('Add'); ?> <?php echo lang('outlet'); ?></a></li>
                                <li data-access="view-67" class="menu_assign_class" data-menu__cid="irp_3"><a class="child-menu" href="<?php echo base_url()?>Outlet/outlets">
                                        <?php echo lang('List'); ?> <?php echo lang('outlet'); ?></a></li>
                            </ul>
                        </li>
                        <?php else:?>
                        <li data-access="update-67"  class="menu_assign_class menu__cidirp_3 common_use" data-menu__cid="irp_3">
                            <a style="display: ;" href="<?php echo base_url()?>Outlet/addEditOutlet/<?php echo escape_output($outlet_id)?>">
                                <i data-feather="tool"></i>
                                <span> <?php echo lang('outlet_setting'); ?></span>
                            </a>
                        </li>
                        <?php endif;?>
                        <?php endif; /* /HNH Phase 3.2: Outlets menu hidden */ ?>
                        

                        <li class="treeview menu__cidirp_32 check_main_menu common_use">
                            <a href="javascript:void(0)">
                                <i data-feather="settings"></i>
                                <span><?php echo lang('Settings'); ?></span>
                            </a>
                            <ul class="treeview-menu">
                                <?php
                                    $main_com = getMainCompany();
                                    $languge_manifesto = $main_com->languge_manifesto;
                                    if($languge_manifesto=="sGmsJaFJVE" && $user_id!=1):
                                ?>

                                <li data-access="" class="" data-menu__cid="irp_2"><a class="child-menu" href="<?php echo base_url()?>authentication/currentPlanDetails">
                                <?php echo lang('Current_Plan_Details'); ?> </a></li>
                                <?php endif?>

                                <li data-access="update-6" class="menu_assign_class" data-menu__cid="irp_32"><a class="child-menu" href="<?php echo base_url()?>setting/index">
                                        <?php echo lang('Settings'); ?></a></li>
                                 
                                <?php
                                if(!isFoodCourt()):
                                $wlb = $this->session->userdata('wlb');
                                if($wlb==1):
                                    if($getCompanyInfo->id==1):
                                ?>
                                <li data-access="update-49" class="menu_assign_class" data-menu__cid="irp_32"><a class="child-menu" href="<?php echo base_url(); ?>WhiteLabel">
                                        <?php echo lang('WhiteLabel'); ?></a></li>
                                    <?php
                                    endif;
                                endif;
                                endif;
                                ?>
                                
                                
                                
                                <li data-access="update_tax-52" class="menu_assign_class" data-menu__cid="irp_32"><a class="child-menu" href="<?php echo base_url()?>setting/tax">
                                        <?php echo lang('Tax_Setting'); ?></a></li>
                                <li data-access="add-55" class="menu_assign_class" data-menu__cid="irp_32"><a class="child-menu" href="<?php echo base_url()?>MultipleCurrency/addEditMultipleCurrency">
                                        <?php echo lang('Add'); ?> <?php echo lang('Multiple_Currency'); ?></a></li>
                                <li data-access="view-55" class="menu_assign_class" data-menu__cid="irp_32"><a class="child-menu" href="<?php echo base_url()?>MultipleCurrency/MultipleCurrencies">
                                        <?php echo lang('List'); ?> <?php echo lang('Multiple_Currency'); ?></a></li>
                                <?php if($company_id==1): ?>
                                    <?php if(!isServiceAccessOnly('sGmsJaFJE')): ?>
                                        <li data-access="update-60" class="menu_assign_class" data-menu__cid="irp_32"><a class="child-menu" href="<?php echo base_url()?>Update/index">
                                                <?php echo lang('software_update'); ?></a></li>
                                        <li data-access="uninstall-62" class="menu_assign_class" data-menu__cid="irp_32"><a class="child-menu" href="<?php echo base_url()?>Update/UninstallLicense">
                                            <?php echo lang('Uninstall_License'); ?></a></li>
                                    <?php endif; ?>
                                <?php endif; ?>
                              

                                <li data-access="add-260" class="menu_assign_class" data-menu__cid="irp_32"><a class="child-menu" href="<?php echo base_url()?>paymentMethod/addEditPaymentMethod">
                                        <?php echo lang('Add'); ?> <?php echo lang('payment_method'); ?></a></li>
                                <li data-access="view-260" class="menu_assign_class" data-menu__cid="irp_32"><a class="child-menu" href="<?php echo base_url()?>paymentMethod/paymentMethods">
                                        <?php echo lang('List'); ?> <?php echo lang('payment_method'); ?></a></li>
                                <?php if ((int) $this->session->userdata('user_id') === 1
                                    && (int) $this->session->userdata('company_id') === 1
                                    && $this->session->userdata('role') === 'Admin'): ?>
                                    <li data-access="" data-menu__cid="irp_32">
                                        <a class="child-menu" href="<?php echo base_url()?>integration/settings">
                                            Integrasi Midtrans &amp; Jurnal
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
 
                                <!-- End Sub Menu -->
                            </ul>
                        </li>

                        <li class="treeview menu__cidirp_1515">
                            <a href="javascript:void(0)">
                                <i data-feather="message-square"></i>
                                <span><?php echo lang('all_common_setting'); ?></span>

                            </a>
                            <ul class="treeview-menu">
                                <li data-access="view-321" class="menu_assign_class" data-menu__cid="irp_1515"><a class="child-menu" href="<?php echo base_url()?>Short_message_service/smsService"><?php echo lang('sms_settings'); ?></a></li>
                                <li data-access="all_setting-358" class="menu_assign_class" data-menu__cid="irp_1515"><a class="child-menu" href="<?php echo base_url()?>Frontend/emailSetting"><?php echo lang('email_setting'); ?></a></li>
                                <li data-access="view-332" class="menu_assign_class" data-menu__cid="irp_1515"><a class="child-menu" href="<?php echo base_url()?>Frontend/whatsappSetting"> <?php echo lang('whatsapp_setting'); ?></a></li>
                            </ul>
                        </li>
                        
                        
                        
                        
                        
                       

                        
                        <?php if(isServiceAccess('','','sGmsJaFJE')): ?>
                        <li data-access="view-291" class="menu_assign_class menu__cidirp_18 setting_report1" data-menu__cid="irp_18">
                            <a  href="<?php echo base_url()?>Plugin/plugins">
                                <i data-feather="pen-tool"></i>
                                <span> <?php echo lang('plugins'); ?></span>
                            </a>
                        </li>
                        <?php endif?>


                        

                        
                        
                        <li class="menu-header small border_bottom_none purchase_expense">
                            <span class="menu-header-text"><?php echo lang('Purchase_Expense');?></span>
                            <i data-feather="more-vertical"></i>
                        </li>
                        
                        <li class="treeview menu__cidirp_11 purchase_expense">
                            <a href="javascript:void(0)">
                                <i data-feather="arrow-left-circle"></i>
                                <span> <?php echo lang('expense'); ?></span>
                            </a>
                            <ul class="treeview-menu">
                                <li data-access="add-255" class="menu_assign_class" data-menu__cid="irp_11"><a class="child-menu" href="<?php echo base_url()?>expenseItems/addEditExpenseItem">
                                        <?php echo lang('Add'); ?> <?php echo lang('expense_item'); ?></a></li>
                                <li data-access="view-255" class="menu_assign_class" data-menu__cid="irp_11"><a class="child-menu" href="<?php echo base_url()?>expenseItems/expenseItems">
                                        <?php echo lang('List'); ?> <?php echo lang('expense_item'); ?></a></li>
                                <li data-access="add-142" class="menu_assign_class" data-menu__cid="irp_11"><a class="child-menu" href="<?php echo base_url()?>Expense/addEditExpense">
                                        <?php echo lang('Add'); ?> <?php echo lang('expense'); ?></a></li>
                                <li data-access="view-142" class="menu_assign_class" data-menu__cid="irp_11"><a class="child-menu" href="<?php echo base_url()?>Expense/expenses">
                                        <?php echo lang('List'); ?> <?php echo lang('expense'); ?></a></li>
                            </ul>
                        </li>

                        

                        <li class="menu-header small border_bottom_none account_attendance">
                            <span class="menu-header-text"><?php echo lang('Account_Attendance');?></span>
                            <i data-feather="more-vertical"></i>
                        </li>
                        <li class="treeview menu__cidirp_17 account_attendance">
                            <a href="javascript:void(0)">
                                <i data-feather="users"></i>
                                <span><?php echo lang('account_user'); ?></span>
                            </a>
                            <ul class="treeview-menu">
                                <li data-access="add-285" class="menu_assign_class" data-menu__cid="irp_17"><a class="child-menu" href="<?php echo base_url()?>Role/addEditRole"><?php echo lang('Add'); ?> <?php echo lang('role'); ?></a></li>
                                <li data-access="view-285" class="menu_assign_class" data-menu__cid="irp_17"><a class="child-menu" href="<?php echo base_url()?>Role/roles"><?php echo lang('List'); ?> <?php echo lang('role'); ?></a></li>
                                <li data-access="add-291" class="menu_assign_class" data-menu__cid="irp_17"><a class="child-menu" href="<?php echo base_url()?>User/addEditUser"><?php echo lang('Add'); ?> <?php echo lang('user'); ?></a></li>
                                <li data-access="view-291" class="menu_assign_class" data-menu__cid="irp_17"><a class="child-menu" href="<?php echo base_url()?>User/users"><?php echo lang('List'); ?> <?php echo lang('user'); ?></a></li>
                                <li data-access="update-298" class="menu_assign_class" data-menu__cid="irp_17"><a class="child-menu" href="<?php echo base_url()?>Authentication/changeProfile"><?php echo lang('change_profile'); ?></a></li>
                                <li data-access="update-300" class="menu_assign_class" data-menu__cid="irp_17"><a class="child-menu" href="<?php echo base_url()?>Authentication/changePassword"><?php echo lang('change_password'); ?></a></li>
                                <li data-access="update-330" class="menu_assign_class" data-menu__cid="irp_17"><a class="child-menu" href="<?php echo base_url()?>Authentication/changePin"><?php echo lang('changePin'); ?></a></li>
                                <li data-access="update-302" class="menu_assign_class" data-menu__cid="irp_17"><a class="child-menu" href="<?php echo base_url()?>Authentication/securityQuestion"><?php echo lang('SetSecurityQuestion'); ?></a></li>
                            </ul>
                        </li>
                        <li class="treeview menu__cidirp_14 account_attendance">
                            <a href="javascript:void(0)">
                                <i data-feather="clock"></i>
                                <span> <?php echo lang('attendance'); ?></span>
                            </a>
                            <ul class="treeview-menu">
                                <li data-access="add-155" class="menu_assign_class" data-menu__cid="irp_14"><a class="child-menu" href="<?php echo base_url()?>Attendance/addEditAttendance">
                                        <?php echo lang('Add'); ?> <?php echo lang('attendance'); ?></a></li>
                                <li data-access="view-155" class="menu_assign_class" data-menu__cid="irp_14"><a class="child-menu" href="<?php echo base_url()?>Attendance/attendances">
                                        <?php echo lang('List'); ?> <?php echo lang('attendance'); ?></a></li>
                            </ul>
                        </li>



                        <li class="menu-header small border_bottom_none setting_report1">
                            <span class="menu-header-text"><?php echo lang('Report_Settings');?></span>
                            <i data-feather="more-vertical"></i>
                        </li>
                        <li class="treeview menu__cidirp_15 setting_report1">
                            <a href="javascript:void(0)">
                                <i data-feather="book"></i>
                                <span><?php echo lang('report'); ?></span>

                            </a>
                            <ul class="treeview-menu">
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                
                                <li data-access="view-179" class="menu_assign_class" data-menu__cid="irp_15"><a class="child-menu" href="<?php echo base_url()?>Report/attendanceReport"><?php echo lang('attendance_report'); ?></a></li>
                                
                                <li data-access="view-191" class="menu_assign_class" data-menu__cid="irp_15"><a href="<?php echo base_url()?>Report/expenseReport"><?php echo lang('expense_report'); ?></a></li>
                                
                                <li data-access="view-201" class="menu_assign_class" data-menu__cid="irp_15"><a class="child-menu" href="<?php echo base_url()?>Report/auditLogReport"><?php echo lang('auditLogReport'); ?></a></li>
                                
                            </ul>
                        </li>

                        <li class="menu_assign_class">
                            <a href="<?php echo base_url()?>Authentication/logOut">
                                <i data-feather="log-out"></i>
                                <span> <?php echo lang('logout'); ?></span>
                            </a>
                        </li>

                        <div class="ps__rail-x" style="width: 70px; left: 0px; bottom: 0px;">
                            <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 21px;"></div>
                        </div>
                        <div class="ps__rail-y" style="top: 0px; height: 545px; right: 0px;">
                            <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 304px;"></div>
                        </div>
                    </ul>

                    <!-- HNH Phase 3.6: sidebar is click-only. Submenus open only when the user
                         clicks the parent menu; active-menu highlight is applied by user_home.js
                         on document ready (no auto-open on page load). -->

                </div>
            </section>
            <!-- /.sidebar -->
        </aside>
        <!-- =============================================== -->
 
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Main content -->
            <?php
                if (isset($main_content)) {
                    //This variable could not be escaped because this is html content
                    echo ($main_content);
                }
            ?>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <footer class="main-footer">
            <div class="row">
                <div class="col-md-12 ir_txt_center">
                    <strong><?php echo escape_output($footer); ?></strong> <span class='pull-right footer_version'> <?php echo lang('Version').$this->session->userdata('system_version_number')?></span>
                    <div class="hidden-lg"></div>
                </div>
            </div>
        </footer>
    </div>

    <div class="modal fade" id="todaysSummary" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="ShortCut">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title" id="myModalLabel"><?php echo lang('todays_summary'); ?></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true"><i data-feather="x"></i></span></button>
                </div>
                <div class="modal-body">
                    <div class="box-body table-responsive">
                        <table class="table">
                            <tr>
                                <td class="ir_w_80">
                                    <?php echo lang('purchase'); ?>(<?php echo lang('only_paid_amount'); ?>) (-)</td>
                                <td><span id="purchase_today_"></span></td>
                            </tr>
                            <tr>
                                <td><?php echo lang('sale'); ?>(<?php echo lang('only_paid_amount'); ?>) (+)</td>
                                <td><span id="sale_today"></span></td>
                            </tr>
                            <tr>
                                <td><?php echo lang('sale_return_amount'); ?> (-)</td>
                                <td><span id="sale_return_amount"></span></td>
                            </tr>
                            <tr>
                                <td><?php echo lang('total'); ?> <?php echo lang('vat'); ?> (-)</td>
                                <td><span id="totalVat"></span></td>
                            </tr>
                            <tr>
                                <td><?php echo lang('expense'); ?> (-)</td>
                                <td><span id="Expense"></span></td>
                            </tr>
                            <tr>
                                <td><?php echo lang('supplier_due_payment'); ?> (-)</td>
                                <td><span id="supplierDuePayment"></span></td>
                            </tr>
                            <tr>
                                <td><?php echo lang('customer_due_receive'); ?> (+)</td>
                                <td><span id="customerDueReceive"></span></td>
                            </tr>
                            <tr>
                                <td><?php echo lang('waste'); ?> (-)</td>
                                <td><span id="waste_today"></span></td>
                            </tr>
                            <tr class="border_top_daily_summery">
                                <td><b><?php echo lang('balance'); ?></b> = (<?php echo lang('sale'); ?> +
                                    <?php echo lang('customer_due_receive'); ?>) - (<?php echo lang('purchase'); ?> +
                                    <?php echo lang('supplier_due_payment'); ?> + <?php echo lang('expense'); ?>) + <?php echo lang('sale_return_amount'); ?></td>
                                <td><span id="balance"></span></td>
                            </tr>
                        </table>

                        <br>
                        <div id="showCashStatus"></div>

                    </div>
                </div>
            </div>
        </div>
    </div>
  <?php if(APPLICATION_MODE == 'demo'): ?> 
    <?php
    $company = getMainCompany();
    $language_manifesto = isset($company->language_manifesto) ? $company->language_manifesto : '';
    ?>
    <div class="cta-demo-link" style="text-align:center;display:none;">
        <?php if(str_rot13($language_manifesto)=="eriutoeri"):?>
            <a class="btn btn-danger custom_shadow" href="https://hnh-enterprise.com" target="_blank">&nbsp;&nbsp;Buy Now&nbsp;&nbsp;</a>
        <?php else:?>
            <a class="btn btn-danger custom_shadow" href="https://hnh-enterprise.com" target="_blank">&nbsp;&nbsp;Buy Now&nbsp;&nbsp;</a>
        <?php endif;?>
    </div>
    <div class="cta-default-whatsapp" style="text-align:center;">
        <a class="btn btn-success custom_shadow_wp" href="https://wa.me/8801812391633" target="_blank" rel="noopener">
        <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" aria-label="WhatsApp" role="img">
  <path fill="#25D366" d="M16 3C9.383 3 4 8.383 4 15c0 2.155.573 4.267 1.657 6.12L4 29l8.123-1.616A11.94 11.94 0 0 0 16 27c6.617 0 12-5.383 12-12S22.617 3 16 3z"/>
  <path fill="#FFFFFF" d="M23.2 19.1c-.3-.2-1.8-.9-2.1-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7 0c-.3-.2-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1s0-.5.2-.7c.2-.2.3-.4.5-.6.2-.2.2-.3.3-.5.1-.2 0-.4 0-.6 0-.2-.7-1.7-.9-2.3-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.2 1.2-1.2 2.9s1.2 3.3 1.4 3.5c.2.2 2.3 3.5 5.6 4.9.8.3 1.4.5 1.8.6.8.2 1.5.2 2 .1.6-.1 1.8-.7 2-1.4.2-.7.2-1.3.1-1.4 0-.2-.3-.3-.6-.5z"/>
  <path fill="#25D366" d="M16 6.2c-4.85 0-8.8 3.95-8.8 8.8 0 1.64.46 3.24 1.34 4.64l-.88 3.2 3.28-.86A8.74 8.74 0 0 0 16 23.8c4.85 0 8.8-3.95 8.8-8.8S20.85 6.2 16 6.2zm0 16.1c-1.46 0-2.89-.38-4.16-1.1l-.3-.17-1.95.51.52-1.9-.2-.31a7.3 7.3 0 0 1-1.17-3.96c0-4.03 3.28-7.3 7.3-7.3s7.3 3.28 7.3 7.3-3.28 7.3-7.3 7.3z"/>
</svg>
 Any questions?</a>
    </div>
 <?php endif;?>
<?php
//generating object for access module show/hide
$j = 1;
$menu_objects = "";
$access = $this->session->userdata('function_access');

if(isset($access) && $access):
    foreach($access as $value){
        if($j==count($access)){
            $menu_objects .="'".$value."'";
        }else{
            $menu_objects .="'".$value."',";
        }
        $j++;
    }
endif;
?>
    <script>
        /*This variable could not be escaped because this is building object*/
        window.menu_objects = [<?php echo ($menu_objects);?>];
    </script>
    <!-- Bootstrap 5.0.0 -->
    <script src="<?php echo base_url(); ?>assets/bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/css-framework/bootstrap-new/bootstrap.bundle.min.js"></script>

    <!-- FastClick -->
    <script src="<?php echo base_url(); ?>assets/bower_components/fastclick/lib/fastclick.js"></script>
    <script src="<?php echo base_url(); ?>assets/plugins/nice-select/js/jquery.nice-select.min.js"></script>
    <!-- AdminLTE App -->
    <script src="<?php echo base_url(); ?>assets/plugins/perfect-scrollbar/dist/perfect-scrollbar.min.js"></script>

    <script src="<?php echo base_url(); ?>assets/dist/js/adminlte.min.js"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="<?php echo base_url(); ?>assets/dist/js/demo.js"></script>
    <script src="<?php echo base_url(); ?>assets/dist/js/menu.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/POS/js/jquery.cookie.js"></script>
    <!-- custom scrollbar plugin -->
    <script src="<?php echo base_url(); ?>assets/dist/js/jquery.mCustomScrollbar.concat.min.js"></script>
    <!-- material icon -->
    <script src="<?php echo base_url(); ?>assets/dist/js/feather.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/app-number-format.js?v=1.1"></script>
    <script src="<?php echo base_url(); ?>frequent_changing/js/user_home_buttom.js"></script>
    <script>window.SIDEBAR_LIST_LABEL = <?php echo json_encode(lang('List')); ?>;</script>
    <script src="<?php echo base_url(); ?>frequent_changing/js/list_create_action.js?v=1.1"></script>
    <script src="<?php echo base_url(); ?>frequent_changing/js/media.js"></script>
    <script src="<?php echo base_url(); ?>frequent_changing/newDesign/js/new-script.js?v=1.1"></script>
    <script src="<?php echo base_url(); ?>assets/plugins/slick-slider/slick.min.js"></script>
    <script src="<?php echo base_url(); ?>frequent_changing/js/new_ui_design.js"></script>
    <script>window.APPLICATION_MODE = '<?php echo (defined("APPLICATION_MODE") ? APPLICATION_MODE : "live"); ?>';</script>
    <script src="<?php echo base_url(); ?>frequent_changing/js/demo-cta.js"></script>
</body>

</html>
