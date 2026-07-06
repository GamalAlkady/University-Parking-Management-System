<?php

if (!function_exists('init_home_header')) {
    function init_home_header()
    {
        ob_start();

        ?>

        <!DOCTYPE html>
        <html>

        <head>
            <meta charset="utf-8">
            <meta http-equiv="x-ua-compatible" content="ie=edge">
            <title>Nozha admin panel</title>
            <meta name="google-site-verification" content="kk5Fdpx355TSI9qMxCMUXQ9bBhFZu0DveMlcV-H1Qzk" />
            <meta name="description" content="nozha admin panel fully support rtl with complete dark mode css to use. ">
            <meta name=”robots” content="index, follow">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>UB Parking</title>

            <?php include_home_file("include_top");?>

        </head>

        <body class="">
            <div class="bmd-layout-container bmd-drawer-f-l avam-container animated">
<!--            <div class="bmd-layout-container bmd-drawer-f-l avam-container animated bmd-drawer-in">-->
        <?php include_home_file("navbar");?>
<!--        --><?php //include_home_file("sidebar");?>

        <?php
        $header = ob_get_contents();
        ob_end_clean();
        echo $header;
    }
}

if (!function_exists('init_home_footer')) {
    function init_home_footer()
    {
        ob_start(); ?>

        </div>
<!--        --><?php //include ROOTPATH.'/includes/include_bottom.php'?>
        <?php include_home_file("include_bottom");?>
<!--        --><?php //include ADMIN_PATH.'includes/footer.php'?>
        </body>


        <?php
        $footer = ob_get_contents();
        ob_end_clean();
        echo $footer;
    }
}