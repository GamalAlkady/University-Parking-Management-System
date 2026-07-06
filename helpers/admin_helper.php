<?php

if (!function_exists('init_admin_header')) {
    function init_admin_header()
    {
        set_session('request_count',(new Booking())->count());

        ob_start();

        ?>

        <!DOCTYPE html>
        <html>

        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>UB Parking</title>

            <?php include_admin_file("include_top");?>

        </head>

        <body class="vertical-layout vertical-menu 2-columns   menu-expanded fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">

        <?php
        include_admin_file("navbar");
        include_admin_file("sidebar");

        ?>
        <div class="app-content content">
        <div class="content-wrapper">

        <?php
        $header = ob_get_contents();
        ob_end_clean();
        echo $header;
    }
}

if (!function_exists('init_admin_footer')) {
    function init_admin_footer()
    {
        ob_start(); ?>

        </div>
        </div>
        <?php include_admin_file("include_bottom");?>
        <?php include_admin_file("footer");?>
        </body>


        <?php
        $footer = ob_get_contents();
        ob_end_clean();
        echo $footer;
    }
}