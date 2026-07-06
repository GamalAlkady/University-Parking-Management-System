<?php
if (!isset($path)) $path='assets2/';
?>

<script src="<?php assets($path."js/vendor/modernizr.js")?>"></script>
<script src="https://code.jquery.com/jquery-3.2.1.min.js"
        integrity="sha256-hwg4gsxgFZhOsEEamdOYGBf13FyQuiTwlAQgxVSNgt4=" crossorigin="anonymous"></script>
<script src="<?php assets($path."js/vendor/jquery-3.2.1.min.js")?>"></script>
<script>
    window.jQuery || document.write('<script src="<?php assets($path."js/vendor/jquery-3.2.1.min.js")?>"><\/script>')
</script>
<script src="https://unpkg.com/popper.js@1.12.6/dist/umd/popper.js"
        integrity="sha384-fA23ZRQ3G/J53mElWqVJEGJzU0sTs+SvzG8fXVWP+kJQ1lwFAOkcUOysnlKJC33U" crossorigin="anonymous">
</script>
<script src="https://unpkg.com/bootstrap-material-design@4.1.1/dist/js/bootstrap-material-design.js"
        integrity="sha384-CauSuKpEqAFajSpkdjv3z9t8E7RlpJ1UP0lKM/+NdtSarroVKu069AlsRPKkFBz9" crossorigin="anonymous">
</script>

<!--<script src="assets/vendors/js/forms/icheck/icheck.min.js" type="text/javascript"></script>-->
<script src="assets/vendors/js/forms/validation/jqBootstrapValidation.js" type="text/javascript"></script>
<script src="assets/js/scripts/forms/validation/form-validation.js" type="text/javascript"></script>

<!--<script src="https://cdn.jsdelivr.net/npm/chart.js@2.8.0"></script>-->
<script>
    $(document).ready(function () {
        $('body').bootstrapMaterialDesign();
    });
</script>
<script>
    ! function (d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (!d.getElementById(id)) {
            js = d.createElement(s);
            js.id = id;
            js.src = 'https://weatherwidget.io/js/widget.min.js';
            fjs.parentNode.insertBefore(js, fjs);
        }
    }(document, 'script', 'weatherwidget-io-js');
</script>
<script src="<?=assets($path."js/main.js")?>"></script>
<script src="<?=assets("assets/js/_js.js")?>"></script>