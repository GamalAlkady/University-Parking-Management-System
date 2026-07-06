<?php
$student=new Students();

if (isset($_POST["register_student"])){
    $student->Insert();
}
if (has_success()) {
//    render_toaster(success());
    clear_success();
    redirect("home");
}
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

<div class="bmd-layout-container bmd-drawer-f-l avam-container animated c-second" >
    <main class="bmd-layout-content">
        <div class="container-fluid">
            <div class="main_wrapper">


                <!-- form -->

                <div class="row ">
                    <div class="col-md-5 card shade mw-center mh-center ">
                        <hr class="hr-dashed m-0">
                        <form class="" action="register" method="post" enctype="multipart/form-data">
                            <?php
                            if (has_error()) {
                                render_alert(errors());
                                clear_error();
                            }
                            ?>

                            <input name="register_student" hidden>
                            <div class="form-group m-0">
                                <label for="IDUniversity"><?=__("Number University")?></label>
                                <input type="text" class="form-control" id="IDUniversity" name="IDUniversity" aria-describedby="emailHelp" placeholder="<?=__("Enter Number University")?>">
                            </div>

                            <div class="form-group m-0">
                                <label for="name"><?=__("Name")?></label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="<?=__("Enter Name")?>">
                            </div>


                            <div class="form-group m-0">
                                <label for="phone_number"><?=__("Phone Number")?></label>
                                <input type="text" class="form-control" id="phone_number" name="phone_number" placeholder="<?=__("Enter Phone Number")?>">
                            </div>

                            <div class="form-group m-0">
                                <label for="email"><?=__("Email")?></label>
                                <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp" placeholder="<?=__("Enter Email")?>">
                            </div>
                            <div class="form-group mb-2">
                                <label for="password"><?=__("Password")?></label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="<?=__("Enter Password")?>">
                            </div>

                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="photo" name="photo">
                                <label class="custom-file-label" for="photo">Choose file</label>
                            </div>
                            <button type="submit" class="btn shade f-primary btn-block mt-2">Submit</button>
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
