<?php 
$notification_number = 0;
if(count($notifications)>0){
    $notification_number = count($notifications);
}

/************************************************************************************************************************
 * Construct notification list ***********************************************************************************
 * **********************************************************************************************************************
 */
$notification_list_show = '';

foreach ($notifications as $single_notification){
    $notification_list_show .= '<div class="single_row_notification fix" id="single_notification_row_'.$single_notification->id.'">';
    $notification_list_show .= '<div class="fix single_notification_check_box">';
    $notification_list_show .= '<label class="waiter-checkbox-target" for="single_notification_'.$single_notification->id.'">';
    $notification_list_show .= '<input class="single_notification_checkbox" type="checkbox" aria-label="'.escape_output(lang('select_all')).'" id="single_notification_'.$single_notification->id.'" value="'.$single_notification->id.'">';
    $notification_list_show .= '</label>';
    $notification_list_show .= '</div>';
    $notification_list_show .= '<div class="fix single_notification">'.$single_notification->notification.'</div>';
    $notification_list_show .= '<div class="single_serve_button">';
    $notification_list_show .= '<button class="bg-blue-btn btn single_serve_b" id="notification_serve_button_'.$single_notification->id.'">'.lang('collect').'</button>';
    $notification_list_show .= '</div>';
    $notification_list_show .= '</div>';
    
}

/************************************************************************************************************************
 * End of Construct notification list ***********************************************************************************
 * **********************************************************************************************************************
 */


?>
<?php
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
    }
    if(isset($wl->favicon) && $wl->favicon){
        $favicon = base_url()."images/".$wl->favicon;
    }else{
        $favicon = base_url()."images/favicon.ico";
    }
}
$mode = APPLICATION_lcl; 
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo escape_output($site_name); ?></title>
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>frequent_changing/waiter_panel/css/style.css?v=theme-1">
    <link href="<?php echo base_url(); ?>frequent_changing/waiter_panel/css/yantramanav.css" rel="stylesheet">
    <link rel="stylesheet"
          href="<?php echo base_url(); ?>assets/bower_components/font-awesome/v5/all.min.css">
    <link href="<?php echo base_url(); ?>frequent_changing/waiter_panel/css/lobster.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/bower_components/select2/dist/css/select2.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>asset/plugins/iCheck/minimal/color-scheme.css">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/common.css?v=theme-1">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/css/custom/waiterPanel.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/kitchen_panel/css/custom_kitchen_panel.css">

    <script src="<?php echo base_url()?>frequent_changing/bar_panel/js/jquery-3.3.1.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>frequent_changing/waiter_panel/js/jquery.slimscroll.min.js">
    </script>
    <script src="<?php echo base_url(); ?>assets/POS/sweetalert2/dist/sweetalert.min.js"></script>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/POS/sweetalert2/dist/sweetalert.min.css">
    <script type="text/javascript"
        src="<?php echo base_url(); ?>assets/bower_components/select2/dist/js/select2.full.min.js"></script>

    <base data-base="<?php echo base_url(); ?>">
    </base>
    <base data-collect-vat="<?php echo escape_output($this->session->userdata('collect_vat')); ?>">
    </base>
    <base data-currency="<?php echo escape_output($this->session->userdata('currency')); ?>">
    </base>
    <base data-role="<?php echo escape_output($this->session->userdata('role')); ?>">
    </base>

    <!-- Favicon -->
    <link rel="shortcut icon" href="<?php echo escape_output($favicon) ?>" type="image/x-icon">
    
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css-framework/bootstrap-new/bootstrap.min.css?v=theme-1">
    <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/newDesign/style.css?v=theme-1">
    <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/waiter_panel/css/inline_custom.css">
    <?php $this->load->view('partials/white_label_theme', array('white_label' => $wl)); ?>
    <link rel="stylesheet" href="<?php echo base_url(); ?>frequent_changing/waiter_panel/css/waiter-panel-redesign.css?v=1.0">
</head>

<body class="waiter-panel-redesign">

    <input type="hidden" id="csrf_name_" value="<?php echo escape_output($this->security->get_csrf_token_name()); ?>">
    <input type="hidden" id="csrf_value_" value="<?php echo escape_output($this->security->get_csrf_hash()); ?>">
    <input type="hidden" id="waiter_empty_title" value="<?php echo escape_output(lang('no_notifications_yet')); ?>">
    <input type="hidden" id="waiter_empty_copy" value="<?php echo escape_output(lang('live_service_updates')); ?>">

    <span class="ir_display_none" id="selected_order_for_refreshing_help"></span>

    <div class="wrapper waiter-shell">
        <header class="top waiter-command-header">
            <div class="waiter-identity">
                <span class="waiter-identity-icon" aria-hidden="true">
                    <i class="fas fa-concierge-bell"></i>
                </span>
                <div class="waiter-identity-copy">
                    <span class="waiter-eyebrow"><?php echo lang('waiter_panel'); ?></span>
                    <h1 class="main_header">
                        <?php echo escape_output($this->session->userdata('outlet_name')); ?>
                    </h1>
                    <span class="waiter-user">
                        <?php echo escape_output($this->session->userdata('full_name')); ?>
                    </span>
                </div>
            </div>

            <div class="header_button_div waiter-actions">
                <?php if($mode!='lcl'):?>
                    <?php echo form_open(base_url() . 'Authentication/setlanguage', array('id' => 'language')) ?>
                    <select tabindex="2" class="form-control select2 ir_w_100" name="language"
                            aria-label="Language" onchange="this.form.submit()">
                        <?php
                        $dir = glob("application/language/*", GLOB_ONLYDIR);
                        $language = $this->session->userdata('language');
                        foreach ($dir as $value):
                            $separete = explode("language/", $value);
                        ?>
                            <option value="<?php echo escape_output($separete[1])?>" <?php
                                echo isset($language) && $language == $separete[1] ? 'selected' : '';
                            ?>>
                                <?php echo ucfirstcustom($separete[1])?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php echo form_close(); ?>
                <?php endif?>

                <button type="button" class="btn bg-blue-btn" id="notification_button"
                        aria-controls="waiter-notification-inbox">
                    <i class="fas fa-bell" aria-hidden="true"></i>
                    <span><?php echo lang('notification'); ?></span>
                    <span id="notification_counter"><?php echo escape_output($notification_number); ?></span>
                </button>

                <button type="button" class="btn bg-blue-btn" id="help_button">
                    <i class="fas fa-question-circle" aria-hidden="true"></i>
                    <span><?php echo lang('help'); ?></span>
                </button>

                <a class="btn bg-blue-btn" href="<?php echo base_url(); ?>Authentication/userProfile">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>
                    <span><?php echo lang('back'); ?></span>
                </a>

                <a class="btn bg-blue-btn" href="<?php echo base_url(); ?>Authentication/logOut">
                    <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                    <span><?php echo lang('logout'); ?></span>
                </a>
            </div>
        </header>

        <main class="bottom waiter-workspace">
            <section class="waiter-overview" aria-labelledby="waiter-overview-title">
                <div class="waiter-overview-copy">
                    <span class="waiter-eyebrow"><?php echo lang('live_service_updates'); ?></span>
                    <h2 id="waiter-overview-title"><?php echo lang('notifications_ready_to_collect'); ?></h2>
                    <p><?php echo lang('select_notifications_to_manage'); ?></p>
                </div>
                <div class="waiter-overview-metrics" aria-label="<?php echo lang('notification'); ?>">
                    <div class="waiter-metric">
                        <span class="waiter-metric-icon" aria-hidden="true">
                            <i class="fas fa-bell"></i>
                        </span>
                        <span class="waiter-metric-copy">
                            <strong id="waiter_notification_metric"><?php echo (int) $notification_number; ?></strong>
                            <span><?php echo lang('notification'); ?></span>
                        </span>
                    </div>
                    <div class="waiter-metric">
                        <span class="waiter-metric-icon" aria-hidden="true">
                            <i class="fas fa-signal"></i>
                        </span>
                        <span class="waiter-metric-copy">
                            <strong>Live</strong>
                            <span><?php echo lang('live_service_updates'); ?></span>
                        </span>
                    </div>
                </div>
            </section>

            <section class="notification_wrapper waiter-inbox" id="waiter-notification-inbox"
                     tabindex="-1" aria-labelledby="waiter-inbox-title">
                <header class="waiter-inbox-header">
                    <div class="waiter-inbox-title">
                        <span class="waiter-inbox-title-icon" aria-hidden="true">
                            <i class="fas fa-tasks"></i>
                        </span>
                        <div>
                            <h3 id="waiter-inbox-title"><?php echo lang('notification_list'); ?></h3>
                            <p><?php echo lang('select_notifications_to_manage'); ?></p>
                        </div>
                    </div>
                    <div class="waiter-select-all">
                        <input type="checkbox" id="select_all_notification">
                        <label for="select_all_notification"><?php echo lang('select_all'); ?></label>
                    </div>
                </header>

                <div id="notification_list_holder" aria-live="polite">
                    <?php if ($notification_number > 0): ?>
                        <!--This variable could not be escaped because this is html content-->
                        <?php echo ($notification_list_show);?>
                    <?php else: ?>
                        <div class="waiter-empty-state" data-empty-state>
                            <i class="fas fa-bell-slash" aria-hidden="true"></i>
                            <strong><?php echo lang('no_notifications_yet'); ?></strong>
                            <span><?php echo lang('live_service_updates'); ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <footer class="waiter-inbox-footer">
                    <p><?php echo lang('select_notifications_to_manage'); ?></p>
                    <button type="button" class="btn bg-red-btn" id="notification_remove_all">
                        <i class="fas fa-trash" aria-hidden="true"></i>
                        <?php echo lang('remove'); ?>
                    </button>
                </footer>
            </section>
        </main>
    </div>

    <!-- The Modal -->
    <div id="help_modal" class="modal">

        <!-- Modal content -->
        <div class="modal-content" id="modal_help_content">
            <button type="button" class="cross_button_to_close" id="cross_button_to_close"
                    aria-label="<?php echo lang('close'); ?>">&times;</button>
        
            <h1 class="main_header"><?php echo lang('help'); ?></h1>
            <p class="help_content">
                <?php echo lang('waiter_help_text_first_para'); ?><br>
                <?php echo lang('waiter_help_text_second_para'); ?><br />
                <?php echo lang('waiter_help_text_third_para'); ?>

            </p>
        </div>

    </div>
    <?php if(APPLICATION_MODE == 'demo'): ?>
                <?php
                $company = getMainCompany();
                $language_manifesto = $company->language_manifesto;
                if(str_rot13($language_manifesto)=="eriutoeri"):?>
                    <a class="btn btn-danger custom_shadow" href="https://codecanyon.net/item/irestora-plus-multi-outlet-next-gen-restaurant-pos/24077441" target="_blank">&nbsp;&nbsp;Buy Now&nbsp;&nbsp;</a>
                <?php else:?>
                    <a class="btn btn-danger custom_shadow" href="https://codecanyon.net/item/irestora-plus-next-gen-restaurant-pos/23033741" target="_blank">&nbsp;&nbsp;Buy Now&nbsp;&nbsp;</a>
                <?php endif;?>
    <?php endif; ?>
    <!-- end of item modal -->
    <script src="<?php echo base_url(); ?>assets/css-framework/bootstrap-new/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>frequent_changing/kitchen_panel/js/marquee.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>frequent_changing/kitchen_panel/js/datable.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>frequent_changing/kitchen_panel/js/jquery.cookie.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/POS/js/howler.min.js"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>frequent_changing/waiter_panel/js/custom.js?v=2.0"></script>
</body>

</html>

<!-- 



-->
