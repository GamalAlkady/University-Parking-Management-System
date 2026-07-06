<?php init_admin_header();?>

<?php
$emps = (new Emp())->GetAll();
?>

<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title"><?=__("manage_emp");?></h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <!--                            <li class="breadcrumb-item active">Users-->
                    </li>
                </ol>
            </div>
        </div>
    </div>
    <?php
    if (EmpPermission::isAdmin()){
    ?>
    <div class="content-header-right col-md-6 col-12">
        <div class="form-group text-center float-md-right">
            <!-- Outline Round Floating button -->
            <a  href="add_employee" class="btn btn-float btn-outline-primary btn-round"><i class="la la-plus"></i></a>
        </div>
    </div>
    <?php } ?>
</div>

<div class="content-body">
    <section id="description" class="card">
        <div class="card-header">
            <h4 class="card-title">Employees Details</h4>
            <?php
            if (has_error()){
                $errors=errors();
                render_alert($errors);
                clear_error();
            }
            elseif (has_success()){
                render_toaster(success());
                clear_success();
            }

            ?>
        </div>

        <div class="card-content">
            <div class="card-body">
                <div class="card-text overflow-auto">
                    <?php
                    $table['name']='emp';
                    $table['rows']=$emps;
                    $table['width']=[__("Full Name")=>'30%'];
                    $table['columns_header']=[__("Full Name"),__('Role'),__('User Name'),__('Email'),__('Phone Number'),__('Gender')];
                    $table['columns_body']=[['full_name','nick_name'],'role','username','email','phone_number','gender'];

                    if (EmpPermission::isDeleteEmp() or EmpPermission::isChangeRoleEmp()){
                        $table['width'][__('Actions')]='10%';
                        array_push($table['columns_header'],__('Actions'));
                        array_push($table['columns_body'],'actions');
                        $table['actions']=['delete'=>'post_employee','role'=>'changeRoleEmp'];

                    }


                    ?>

                    <?php include_admin_file("table",['table'=>$table]); ?>
                </div>
            </div>
        </div>
    </section>
</div>
<?php include_admin_file('modal');?>
<?php init_admin_footer();?>

