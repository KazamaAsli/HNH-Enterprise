<script type="text/javascript" src="<?php echo base_url('frequent_changing/js/setting.js'); ?>"></script>
<style>
    .theme-color-control {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
    }

    .theme-color-control .form-control-color {
        width: 64px;
        min-width: 64px;
        height: 44px;
        padding: 4px;
        cursor: pointer;
    }

    .theme-color-control .form-control-color:focus-visible,
    #reset_theme_color:focus-visible {
        outline: 3px solid var(--app-primary-alpha-27, rgba(30, 58, 95, 0.27));
        outline-offset: 2px;
    }

    .theme-color-value {
        min-width: 96px;
        padding: 10px 12px;
        border: 1px solid #d8dee8;
        border-radius: 8px;
        background: #f8fafc;
        color: #0f172a;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-weight: 700;
        text-align: center;
    }

    .theme-color-preview {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 12px;
        padding: 12px;
        border: 1px solid var(--app-primary-border, #B8C7D9);
        border-radius: 10px;
        background: var(--app-primary-soft, #E9EFF6);
    }

    .theme-color-preview__swatch {
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        border: 2px solid #fff;
        border-radius: 9px;
        background: var(--app-primary, #1E3A5F);
        box-shadow: 0 0 0 1px var(--app-primary-border, #B8C7D9);
    }

    .theme-color-preview__button {
        padding: 8px 14px;
        border: 0;
        border-radius: 8px;
        background: var(--app-primary, #1E3A5F);
        color: var(--app-on-primary, #fff);
        font-weight: 600;
        pointer-events: none;
    }

    .theme-color-help {
        display: block;
        margin-top: 8px;
        color: #64748b;
        line-height: 1.5;
    }

    @media (max-width: 575px) {
        .theme-color-control {
            align-items: stretch;
        }

        #reset_theme_color {
            width: 100%;
            min-height: 44px;
        }
    }
</style>
<!-- Main content -->
<section class="main-content-wrapper">

    <?php
    if ($this->session->flashdata('exception')) {

        echo '<section class="alert-wrapper"><div class="alert alert-success alert-dismissible fade show"> 
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <div class="alert-body"><p><i class="m-right fa fa-check"></i>';
        echo escape_output($this->session->flashdata('exception'));unset($_SESSION['exception']);
        echo '</p></div></div></section>';
    }
    ?>

    <section class="content-header">
        <h3 class="top-left-header">
            <?php echo lang('whitelabel'); ?>
        </h3>

    </section>

    <div class="box-wrapper">
            <div class="table-box">
            
                <?php
                $attributes = array('id' => 'restaurant_setting_form');
                $outlet_information = isset($outlet_information->white_label) && $outlet_information->white_label
                    ? json_decode($outlet_information->white_label)
                    : (object) array();
                $pos_font_size = isset($outlet_information->pos_font_size)
                    ? max(12, min(24, (int) $outlet_information->pos_font_size))
                    : 16;
                $theme_color = normalizeWhiteLabelThemeColor(
                    isset($outlet_information->theme_color) ? $outlet_information->theme_color : ''
                );
                echo form_open_multipart(base_url('WhiteLabel/index/' . $this->session->userdata('company_id')),$attributes); ?>
                <div class="box-body">
                    <div class="row">
                        <div class="col-sm-12 mb-2 col-md-4">
                            <div class="form-group">
                                <label><?php echo lang('site_name'); ?> <span class="required_star">*</span></label>
                                <input tabindex="1" autocomplete="off" type="text" id="site_name" name="site_name" class="form-control" placeholder="<?php echo lang('site_name'); ?>" value="<?php echo escape_output($outlet_information->site_name); ?>">
                            </div>
                            <?php if (form_error('site_name')) { ?>
                                <div class="callout callout-danger my-2">
                                    <?php echo form_error('site_name'); ?>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="col-sm-12 mb-2 col-md-4">
                            <div class="form-group">
                                <div class="form-label-action">
                                    <input type="hidden" name="system_logo_p" value="<?php echo escape_output($outlet_information->system_logo)?>">
                                    <label><?php echo lang('system_logo'); ?> (Width: 191px, Height:40px )</label>
                                    
                                </div>
                                

                                <table>
                                    <tr>
                                        <td>
                                        <input type="file" id="logo" accept="image/*" name="system_logo" class="form-control">

                                        </td>
                                        <td> 
                                        <a data-file_path="<?php echo base_url()?>images/<?php echo escape_output($outlet_information->system_logo); ?>"  data-id="1" class="new-btn h-40 show_preview" data-title="<?php echo lang('system_logo'); ?>" href="#"><i class="fa fa-eye"></i></a>
                                        </td>
                                    </tr>
                                </table>

                            </div>
                            <?php if (form_error('system_logo')) { ?>
                                <div class="callout callout-danger my-2">
                                    <?php echo form_error('system_logo'); ?>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="col-sm-12 mb-2 col-md-4">
                            <div class="form-group">
                                <div class="form-label-action">
                                    <input type="hidden" name="favicon_p" value="<?php echo escape_output($outlet_information->favicon)?>">
                                    <label><?php echo lang('favicon'); ?> (Width: 16px, Height:16px )</label>
                                   
                                </div>
                                
                                <table>
                                    <tr>
                                        <td>
                                        <input type="file" id="logo" accept="image/*" name="favicon" class="form-control">


                                        </td>
                                        <td> 
                                        <a data-file_path="<?php echo base_url()?>images/<?php echo escape_output($outlet_information->favicon); ?>"  data-id="1" class="new-btn h-40 show_preview" data-title="<?php echo lang('favicon'); ?>" href="#"><i class="fa fa-eye"></i></a>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <?php if (form_error('favicon')) { ?>
                                <div class="callout callout-danger my-2">
                                    <?php echo form_error('favicon'); ?>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-sm-12 mb-2 col-md-4">
                            <div class="form-group">
                                <label for="pos_font_size">Ukuran Font POS <span class="required_star">*</span></label>
                                <input
                                    type="number"
                                    id="pos_font_size"
                                    name="pos_font_size"
                                    class="form-control"
                                    min="12"
                                    max="24"
                                    step="1"
                                    value="<?php echo escape_output(set_value('pos_font_size', $pos_font_size)); ?>"
                                    required
                                >
                                <small class="form-text text-muted">Berlaku pada POS utama dan self-order (12–24 px).</small>
                            </div>
                            <?php if (form_error('pos_font_size')) { ?>
                                <div class="callout callout-danger my-2">
                                    <?php echo form_error('pos_font_size'); ?>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="col-sm-12 mb-2 col-md-4">
                            <?php $theme_color_error = form_error('theme_color'); ?>
                            <div class="form-group">
                                <label for="theme_color">
                                    <?php echo lang('system_theme_color'); ?>
                                    <span class="required_star">*</span>
                                </label>
                                <div class="theme-color-control">
                                    <input
                                        type="color"
                                        id="theme_color"
                                        name="theme_color"
                                        class="form-control form-control-color"
                                        value="<?php echo escape_output($theme_color); ?>"
                                        required
                                        aria-required="true"
                                        aria-invalid="<?php echo $theme_color_error ? 'true' : 'false'; ?>"
                                        aria-describedby="theme_color_help<?php echo $theme_color_error ? ' theme_color_error' : ''; ?>"
                                    >
                                    <output id="theme_color_value" class="theme-color-value" for="theme_color" aria-live="polite" aria-atomic="true">
                                        <?php echo escape_output($theme_color); ?>
                                    </output>
                                    <button type="button" id="reset_theme_color" class="btn btn-outline-secondary">
                                        <i class="fa fa-undo" aria-hidden="true"></i>
                                        <?php echo lang('reset_default_color'); ?>
                                    </button>
                                </div>
                                <div class="theme-color-preview" aria-label="<?php echo lang('theme_color_preview'); ?>">
                                    <span class="theme-color-preview__swatch" aria-hidden="true"></span>
                                    <span class="theme-color-preview__button"><?php echo lang('theme_color_preview'); ?></span>
                                </div>
                                <small id="theme_color_help" class="theme-color-help">
                                    <?php echo lang('theme_color_help'); ?>
                                </small>
                            </div>
                            <?php if ($theme_color_error) { ?>
                                <div id="theme_color_error" class="callout callout-danger my-2" role="alert">
                                    <?php echo $theme_color_error; ?>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="col-sm-12 mb-2 col-md-4">

                            <div class="form-group">
                                <label><?php echo lang('footer'); ?> <span class="required_star">*</span></label>
                                <textarea id="footer" rows="6" name="footer" class="form-control" placeholder="<?php echo lang('footer'); ?>"><?php echo escape_output($outlet_information->footer); ?></textarea>
                            </div>
                            <?php if (form_error('footer')) { ?>
                                <div class="callout callout-danger my-2">
                                    <?php echo form_error('footer'); ?>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <!-- /.box-body -->

                <div class="box-footer">
                    <button type="submit" name="submit" value="submit" class="btn bg-blue-btn me-2">
                        <i data-feather="upload"></i>
                        <?php echo lang('submit'); ?>
                    </button>
                </div>
                <?php echo form_close(); ?>
            </div>
    </div>


    <div class="modal fade" id="logo_preview" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel">
                        <?php echo lang('system_logo'); ?> </h4>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true"><i data-feather="x"></i></span></button>
                </div>
                <div class="modal-bod">
                    <div class="row">
                        <div class="col-md-12 site_logo_parent_div">
                            <img class="site_logo_parent_img" src="" id="show_id">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn bg-blue-btn" data-bs-dismiss="modal"><?php echo lang('cancel'); ?></button>
                </div>
            </div>

        </div>
    </div>

</section>
<script>
    (function () {
        "use strict";

        var picker = document.getElementById("theme_color");
        var valueOutput = document.getElementById("theme_color_value");
        var resetButton = document.getElementById("reset_theme_color");
        var form = document.getElementById("restaurant_setting_form");
        var defaultColor = "#1E3A5F";
        var contrastError = <?php echo json_encode(lang('theme_color_contrast_error')); ?>;

        if (!picker || !valueOutput) {
            return;
        }

        function hexToRgb(hex) {
            return [
                parseInt(hex.slice(1, 3), 16),
                parseInt(hex.slice(3, 5), 16),
                parseInt(hex.slice(5, 7), 16)
            ];
        }

        function mix(hex, target, weight) {
            var sourceRgb = hexToRgb(hex);
            var targetRgb = hexToRgb(target);
            var mixed = sourceRgb.map(function (channel, index) {
                return Math.round(channel + ((targetRgb[index] - channel) * weight));
            });

            return "#" + mixed.map(function (channel) {
                return channel.toString(16).padStart(2, "0");
            }).join("").toUpperCase();
        }

        function luminance(hex) {
            return hexToRgb(hex).map(function (channel) {
                channel = channel / 255;
                return channel <= 0.03928
                    ? channel / 12.92
                    : Math.pow((channel + 0.055) / 1.055, 2.4);
            }).reduce(function (total, channel, index) {
                return total + (channel * [0.2126, 0.7152, 0.0722][index]);
            }, 0);
        }

        function whiteContrast(hex) {
            return 1.05 / (luminance(hex) + 0.05);
        }

        function applyPreview(color) {
            color = color.toUpperCase();
            var rgb = hexToRgb(color).join(", ");
            var root = document.documentElement.style;

            valueOutput.textContent = color;
            root.setProperty("--app-primary", color);
            root.setProperty("--app-primary-strong", mix(color, "#000000", 0.22));
            root.setProperty("--app-primary-muted", mix(color, "#FFFFFF", 0.16));
            root.setProperty("--app-primary-subtle", mix(color, "#FFFFFF", 0.52));
            root.setProperty("--app-primary-soft", mix(color, "#FFFFFF", 0.90));
            root.setProperty("--app-primary-border", mix(color, "#FFFFFF", 0.70));
            root.setProperty("--app-primary-rgb", rgb);
            root.setProperty("--app-primary-alpha-10", "rgba(" + rgb + ", 0.10)");
            root.setProperty("--app-primary-alpha-27", "rgba(" + rgb + ", 0.27)");
            root.setProperty("--app-on-primary", whiteContrast(color) >= 4.5 ? "#FFFFFF" : "#0F172A");
            root.setProperty("--admin-nav-accent", color);
            root.setProperty("--admin-nav-accent-soft", "rgba(" + rgb + ", 0.10)");
            root.setProperty("--primary-color", color);
        }

        picker.addEventListener("input", function () {
            picker.setCustomValidity("");
            picker.setAttribute("aria-invalid", "false");
            applyPreview(picker.value);
        });

        if (resetButton) {
            resetButton.addEventListener("click", function () {
                picker.value = defaultColor;
                picker.setCustomValidity("");
                picker.setAttribute("aria-invalid", "false");
                applyPreview(defaultColor);
            });
        }

        if (form) {
            form.addEventListener("submit", function (event) {
                if (whiteContrast(picker.value) < 4.5) {
                    event.preventDefault();
                    picker.setCustomValidity(contrastError);
                    picker.setAttribute("aria-invalid", "true");
                    picker.reportValidity();
                    return;
                }

                picker.setCustomValidity("");
                picker.setAttribute("aria-invalid", "false");
            });
        }

        applyPreview(picker.value);
    }());
</script>
