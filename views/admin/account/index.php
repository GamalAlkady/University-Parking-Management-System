<?php
if (isLogin()) redirect('admin');
//echo json_encode('login : '.isLogin());
//die();
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="Modern admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities with bitcoin dashboard.">
    <meta name="keywords" content="admin template, modern admin template, dashboard template, flat admin template, responsive admin template, web app, crypto dashboard, bitcoin dashboard">
    <meta name="author" content="PIXINVENT">
    <title>Login</title>
    <?php include_admin_file('include_top')?>

</head>
<body class="vertical-layout vertical-menu 1-column  bg-full-screen-image menu-expanded blank-page blank-page"
      data-open="click" data-menu="vertical-menu" data-col="1-column">
<!-- ////////////////////////////////////////////////////////////////////////////-->
<div class="app-content content">
    <div class="content-wrapper">
        <div class="content-header row">
        </div>
        <div class="content-body">
            <section class="flexbox-container">
                <div class="col-12 d-flex align-items-center justify-content-center">
                    <div class="col-md-4 col-10 box-shadow-2 p-0">

                        <div class="card border-grey border-lighten-3 px-1 py-1 m-0">

                            <div class="card-header border-0">
                                <div class="card-title text-center">
                                    <img src="<?php echo  assets('assets/images/logo/logo.jpg')?>" width="150px" alt="branding logo">
                                </div>
                                <h6 class="card-subtitle d-none line-on-side text-muted text-center font-small-3 pt-2">
                                    <span>Easily Using</span>
                                </h6>
                            </div>

                            <div class="card-content">

                                <div class="card-body">
                                    <form class="form-horizontal" action="login" method="post" novalidate>
                                        <?php
                                        if (has_error()){
                                            render_alert(errors());
                                            clear_error();
                                        }
                                        ?>
                                        <input type="hidden" name="login_admin" value="">
                                        <fieldset class="form-group position-relative has-icon-left">
                                            <input type="email" name="email" class="form-control" id="user-name" placeholder="Your Email" value="admin@admin.com"
                                                   required>
                                            <div class="form-control-position">
                                                <i class="ft-user"></i>
                                            </div>
                                        </fieldset>

                                        <fieldset class="form-group position-relative has-icon-left">
                                            <input type="password" name="password" class="form-control" id="user-password" placeholder="Enter Password" value="admin"
                                                   required>
                                            <div class="form-control-position">
                                                <i class="la la-key"></i>
                                            </div>
                                        </fieldset>

                                        <div class="form-group row">
                                            <div class="col-md-6 col-12 text-center text-sm-left">
<!--                                                <fieldset>-->
<!--                                                    <input type="checkbox" id="remember-me" class="chk-remember">-->
<!--                                                    <label for="remember-me"> Remember Me</label>-->
<!--                                                </fieldset>-->
                                            </div>
<!--                                            <div class="col-md-6 col-12 float-sm-left text-center text-sm-right"><a href="recover-password.html" class="card-link">Forgot Password?</a></div>-->
                                        </div>
                                        <button type="submit" class="btn btn-outline-info btn-block"><i class="ft-unlock"></i> Login</button>
                                    </form>
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
<!-- ////////////////////////////////////////////////////////////////////////////-->

<!-- END PAGE LEVEL JS-->
</body>
</html>
