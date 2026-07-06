<?php
if (!isset($path)) $path=BASEPATH.'/';
if(!isset($css_folder))$css_folder="css";
?>

<link rel="apple-touch-icon" href="<?=$path?>/assets/images/ico/apple-icon-120.png">
<link rel="shortcut icon" type="image/x-icon" href="<?=$path?>assets/images/ico/favicon.ico">
<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Quicksand:300,400,500,700" rel="stylesheet">
<link href="<?=$path?>assets/fonts/line-awesome/css/line-awesome.min.css" rel="stylesheet">
<link href="<?=$path?>assets/fonts/line-awesome/css/line-awesome-font-awesome.css" rel="stylesheet">
<link href="<?=$path?>assets/fontawesome_free_5.15.4/css/all.css" rel="stylesheet">

<!-- BEGIN VENDOR CSS-->
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/<?=$css_folder?>/vendors.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/vendors/css/weather-icons/climacons.min.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/vendors/css/charts/morris.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/vendors/css/charts/chartist.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/vendors/css/charts/chartist-plugin-tooltip.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/fonts/meteocons/style.css">

<!--  START CHECKBOX -->
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/vendors/css/forms/icheck/icheck.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/vendors/css/forms/icheck/custom.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/css/plugins/forms/checkboxes-radios.css">
<!--  END CHECKBOX -->

<!-- start tables -->
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/vendors/css/tables/datatable/datatables.min.css">
<!--<link rel="stylesheet" type="text/css" href="--><?//=$path?><!--assets/vendors/css/tables/extensions/responsive.dataTables.min.css">-->
<!--<link rel="stylesheet" type="text/css" href="--><?//=$path?><!--assets/vendors/css/tables/extensions/fixedColumns.dataTables.min.css">-->
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/vendors/css/tables/extensions/buttons.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/vendors/css/tables/datatable/buttons.bootstrap4.min.css">
<!--<link rel="stylesheet" type="text/css" href="--><?//=$path?><!--assets/vendors/css/tables/extensions/colReorder.dataTables.min.css">-->
<!-- end tables-->

<link rel="stylesheet" type="text/css" href="<?=$path?>assets/vendors/css/extensions/toastr.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/vendors/css/forms/toggle/bootstrap-switch.min.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/vendors/css/forms/toggle/switchery.min.css">

<!-- END VENDOR CSS-->

<!-- BEGIN MODERN CSS-->
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/<?=$css_folder?>/app.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/<?=$css_folder?>/custom-rtl.css">
<!-- END MODERN CSS-->

<!-- BEGIN Page Level CSS-->
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/<?=$css_folder?>/core/menu/menu-types/vertical-menu.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/<?=$css_folder?>/core/colors/palette-gradient.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/fonts/simple-line-icons/style.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/<?=$css_folder?>/pages/timeline.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/<?=$css_folder?>/pages/dashboard-ecommerce.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/<?=$css_folder?>/plugins/forms/validation/form-validation.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/<?=$css_folder?>/plugins/forms/switch.css">
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/<?=$css_folder?>/plugins/extensions/toastr.css">
<!-- END Page Level CSS-->
<!-- BEGIN Custom CSS-->
<link rel="stylesheet" type="text/css" href="<?=$path?>assets/css/style.css">
<!-- END Custom CSS-->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">


<!-- include js-->
<script src="<?=$path?>assets/js/jquery.min.js" type="text/javascript"></script>

<!-- toastr -->
<script src="<?=$path?>assets/vendors/js/extensions/toastr.min.js" type="text/javascript"></script>
<script src="<?=$path?>assets/js/scripts/extensions/toastr.js" type="text/javascript"></script>
<!-- END PAGE VENDOR JS-->
