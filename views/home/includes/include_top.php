<?php
if (!isset($path)) $path=BASEPATH.'/assets2/';
if(!isset($css_folder))$css_folder="assets2/";
?>

<link rel="apple-touch-icon" sizes="180x180" href="<?=assets($css_folder."img/favicon/apple-touch-icon.png")?>">
<link rel="icon" type="image/png" sizes="32x32" href="<?=assets($css_folder."img/favicon/favicon-32x32.png")?>">
<link rel="icon" type="image/png" sizes="16x16" href="<?=assets($css_folder."img/favicon/favicon-16x16.png")?>">
<link rel="manifest" href="<?=assets($css_folder."img/favicon/site.webmanifest")?>">
<link rel="mask-icon" href="<?=assets($css_folder."img/favicon/safari-pinned-tab.svg")?>" color="#5bbad5">
<meta name="msapplication-TileColor" content="#2b5797">
<meta name="theme-color" content="#ffffff">
<!-- Place favicon.ico in the root directory -->
<link rel="stylesheet" href="<?=assets($css_folder."css/normalize.css")?>">
<link href="<?=assets($css_folder."css/fontawsome/all.min.css")?>" rel="stylesheet">
<link rel="stylesheet"
      href="https://unpkg.com/bootstrap-material-design@4.1.1/dist/css/bootstrap-material-design.min.css"
      integrity="sha384-wXznGJNEXNG1NFsbm0ugrLFMQPWswR3lds2VeinahP8N0zJw9VWSopbjv2x7WCvX" crossorigin="anonymous">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"
      integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">


<!--<link rel="stylesheet" type="text/css" href="assets/vendors/css/forms/icheck/icheck.css">-->
<link rel="stylesheet" type="text/css" href="<?=assets("assets/css/plugins/forms/validation/form-validation.css")?>">


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

<!-- toaster js-->
<link rel="stylesheet" type="text/css" href="assets/vendors/css/extensions/toastr.css">
<script src="assets/js/jquery.min.js" type="text/javascript"></script>
<script src="assets/vendors/js/extensions/toastr.min.js" type="text/javascript"></script>

<link rel="stylesheet" href="<?=assets($css_folder."css/main.css")?>">