<?php
if (isLogin('home')) redirect('home');

//echo json_encode('login');
//die();
//dir('login');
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
    <?php include_home_file('include_top')?>

</head>
<body class="">

<div class="bmd-layout-container bmd-drawer-f-l avam-container animated ">
    <main class="bmd-layout-content">
        <div class="container-fluid">
            <div class="main_wrapper">


                <!-- form -->

                <div class="row ">
                    <div class="col-md-5 card shade mw-center mh-center">
                        <img src="<?=assets("assets/images/logo/logo.jpg")?>" alt="..." class="mw-center " height="130" width="300">
                        <hr class="hr-dashed m-0">
                        <form class="" action="login" method="post">
                            <div class="form-group m-0">
                                <label for="email"><?=__("Email")?></label>
                                <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp" placeholder="<?=__("Enter Email")?>">
                            </div>
                            <div class="form-group mb-2">
                                <label for="password"><?=__("Password")?></label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="<?=__("Enter Password")?>">
                            </div>

                            <div class="form-check pt-2 col-3">
                                <a href="register" role="button" class="card-link  py-2 "><?=__("Sign In")?></a>
                            </div>
                            <button type="submit" name="login_student" class="btn shade f-primary btn-block"><?=__("Login")?></button>
                        </form>
                    </div>

                </div>
                <!--  -->
            </div>

        </div>
    </main>
</div>

</div>

<?php include_home_file("include_bottom");?>>

</body>
</html>
