<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <!-- HNH Phase 6.2: branded error page (assets/branding/) -->
        <title>HNH Enterprise ERP - Database Error</title>
        <link rel="stylesheet" href="frequent_changing/css/error_custom.css">
        <link rel="icon" href="<?php echo function_exists('base_url') ? base_url('assets/branding/favicon.ico') : 'assets/branding/favicon.ico'; ?>">
        <link rel="icon" type="image/png" sizes="16x16" href="<?php echo function_exists('base_url') ? base_url('assets/branding/favicon-16.png') : 'assets/branding/favicon-16.png'; ?>">
        <link rel="icon" type="image/png" sizes="32x32" href="<?php echo function_exists('base_url') ? base_url('assets/branding/favicon-32.png') : 'assets/branding/favicon-32.png'; ?>">
    </head>
    <body>
        <div id="container">
            <p class="hnh-error-brand">
                <img src="<?php echo function_exists('base_url') ? base_url('assets/branding/logo-main.png') : 'assets/branding/logo-main.png'; ?>" alt="HNH Enterprise ERP" style="height:42px;width:auto">
            </p>
            <h1><?php echo ($heading) ?></h1>
            <?php echo ($message) ?>
        </div>
    </body>
</html>