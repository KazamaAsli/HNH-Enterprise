<?php
$white_label_theme_source = isset($white_label) ? $white_label : (isset($wl) ? $wl : null);
$white_label_theme = getWhiteLabelThemeColors($white_label_theme_source);
$pos_font_size = 16;
if (is_object($white_label_theme_source) && isset($white_label_theme_source->pos_font_size)) {
    $pos_font_size = (int) $white_label_theme_source->pos_font_size;
} elseif (is_array($white_label_theme_source) && isset($white_label_theme_source['pos_font_size'])) {
    $pos_font_size = (int) $white_label_theme_source['pos_font_size'];
}
$pos_font_size = max(12, min(24, $pos_font_size));
?>
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/plugins/local/google_font.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/app-typography.css?v=1.0">
<meta name="theme-color" content="<?php echo escape_output($white_label_theme['primary']); ?>">
<style id="white-label-theme">
    :root {
        --app-primary: <?php echo escape_output($white_label_theme['primary']); ?>;
        --app-primary-strong: <?php echo escape_output($white_label_theme['primary_strong']); ?>;
        --app-primary-muted: <?php echo escape_output($white_label_theme['primary_muted']); ?>;
        --app-primary-subtle: <?php echo escape_output($white_label_theme['primary_subtle']); ?>;
        --app-primary-soft: <?php echo escape_output($white_label_theme['primary_soft']); ?>;
        --app-primary-border: <?php echo escape_output($white_label_theme['primary_border']); ?>;
        --app-primary-rgb: <?php echo escape_output($white_label_theme['primary_rgb']); ?>;
        --app-primary-alpha-10: <?php echo escape_output($white_label_theme['primary_alpha_10']); ?>;
        --app-primary-alpha-27: <?php echo escape_output($white_label_theme['primary_alpha_27']); ?>;
        --app-on-primary: <?php echo escape_output($white_label_theme['on_primary']); ?>;
        --admin-nav-accent: var(--app-primary);
        --admin-nav-accent-soft: var(--app-primary-alpha-10);
        --primary-color: var(--app-primary);
        --pos-base-font-size: <?php echo (int) $pos_font_size; ?>px;
    }

    body.pos-redesign {
        --pos-primary: var(--app-primary);
        --pos-primary-strong: var(--app-primary-strong);
        --pos-primary-soft: var(--app-primary-soft);
        --pos-primary-border: var(--app-primary-border);
        font-size: var(--pos-base-font-size);
    }

    body.pos-redesign button,
    body.pos-redesign input,
    body.pos-redesign select,
    body.pos-redesign textarea,
    body.pos-redesign .item_name {
        font-size: var(--pos-base-font-size);
    }
</style>
<script>
    window.APP_THEME_COLOR = <?php echo json_encode($white_label_theme['primary']); ?>;
    window.APP_THEME_COLORS = <?php echo json_encode(array(
        'primary' => $white_label_theme['primary'],
        'strong' => $white_label_theme['primary_strong'],
        'muted' => $white_label_theme['primary_muted'],
        'subtle' => $white_label_theme['primary_subtle'],
        'soft' => $white_label_theme['primary_soft'],
        'border' => $white_label_theme['primary_border'],
        'onPrimary' => $white_label_theme['on_primary']
    )); ?>;
</script>
