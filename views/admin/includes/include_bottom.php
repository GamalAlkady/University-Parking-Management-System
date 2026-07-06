<?php
if (!isset($path)) $path=BASEPATH.'/';
if(!isset($css_folder))$css_folder="css";
?>


<!-- BEGIN VENDOR JS-->
<script src="<?=$path?>assets/vendors/js/vendors.min.js" type="text/javascript"></script>
<!-- BEGIN VENDOR JS-->

<!-- BEGIN MODERN JS-->
<script src="<?=$path?>assets/js/core/app-menu.js" type="text/javascript"></script>
<script src="<?=$path?>assets/js/core/app.js" type="text/javascript"></script>
<script src="<?=$path?>assets/js/scripts/customizer.js" type="text/javascript"></script>
<!-- END MODERN JS-->

<!-- BEGIN PAGE VENDOR JS-->

<!--  START CHECKBOX -->
<script src="<?=$path?>assets/vendors/js/forms/icheck/icheck.min.js" type="text/javascript"></script>
<script src="<?=$path?>assets/js/scripts/forms/checkbox-radio.js" type="text/javascript"></script>
<script src="<?=$path?>assets/vendors/js/forms/validation/jqBootstrapValidation.js" type="text/javascript"></script>
<script src="<?=$path?>assets/vendors/js/forms/toggle/bootstrap-switch.min.js" type="text/javascript"></script>
<script src="<?=$path?>assets/vendors/js/forms/toggle/switchery.min.js" type="text/javascript"></script>
<!--  END CHECKBOX -->
<!-- START TABLES-->
<script src="<?=$path?>assets/vendors/js/tables/datatable/datatables.min.js" type="text/javascript"></script>
<script src="<?=$path?>assets/vendors/js/tables/datatable/dataTables.buttons.min.js"></script>
<!--<script src="--><?//=$path?><!--assets/vendors/js/tables/buttons.flash.min.js" type="text/javascript"></script>-->
<!--<script src="--><?//=$path?><!--assets/vendors/js/tables/jszip.min.js" type="text/javascript"></script>-->
<script src="<?=$path?>assets/vendors/js/tables/pdfmake.min.js" type="text/javascript"></script>
<script src="<?=$path?>assets/vendors/js/tables/vfs_fonts.js" type="text/javascript"></script>
<!--<script src="--><?//=$path?><!--assets/vendors/js/tables/buttons.html5.min.js" type="text/javascript"></script>-->
<!--<script src="--><?//=$path?><!--assets/vendors/js/tables/buttons.print.min.js" type="text/javascript"></script>-->
<script src="<?=$path?>assets/js/scripts/tables/datatables/datatable-advanced.js" type="text/javascript"></script>
<script src="<?=$path?>assets/js/scripts/tables/datatables-extensions/datatable-button/datatable-html5.js"></script>

<!-- END TABLES -->
<script src="<?=$path?>assets/vendors/js/forms/spinner/jquery.bootstrap-touchspin.js" type="text/javascript"></script>

<!-- END PAGE VENDOR JS-->

<!-- BEGIN PAGE LEVEL JS-->
<!--<script src="--><?//=$path?><!--assets/js/scripts/pages/dashboard-ecommerce.js" type="text/javascript"></script>-->
<script src="<?=$path?>assets/js/scripts/tables/datatables/datatable-api.js" type="text/javascript"></script>
<script src="<?=$path?>assets/js/scripts/forms/validation/form-validation.js" type="text/javascript"></script>
<script src="<?=$path?>assets/js/scripts/extensions/toastr.js" type="text/javascript"></script>
<!-- END PAGE LEVEL JS-->

<!-- BEGIN MY JS-->
<script src="<?=$path?>assets/js/_js.js" type="text/javascript"></script>
<!-- END MY JS-->
