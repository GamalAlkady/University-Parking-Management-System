<?php init_admin_header(); ?>

<?php

$items = (new Role())->GetAllWhere('name',EmpRole::Admin->name,'!=');

if (isset($_GET['emp'])) {$emp_id=$_GET['emp'];}
//var_dump();

    //exit();
//    $emps=$dbs->getAllWith('user','governorate_id','governorates.name as governorate');
if (has_success()) render_toaster(get_session(Toaster::SUCCESS->name));
?>

<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title"><?=__("Manage Roles");?></h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <!--                            <li class="breadcrumb-item active">Users-->
                    </li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-6 col-12">
        <div class="form-group text-center float-md-right">
            <!-- Outline Round Floating button -->
<!--            <a  href="add_role" class="btn btn-float btn-outline-primary btn-round"><i class="la la-plus"></i></a>-->
        </div>
    </div>
</div>

    <div class="content-body ">
    <section id="description" class="card">
        <div class="card-header">
            <form class="form" action="post_role" method="post" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="add_role">
                <div class="form-body">
                    <?php if (has_error()){
                            render_alert(errors());
                        clear_error();
                    }
                    else{
                        clear_old();
                    }
                    ?>


                    <!--                            row1-->
                    <div class="d-flex justify-content-between align-items-center pr-1  ">
                        <?php
                        echo render_input("name",__("Name"),old('name'),"text",
                            ["required"=>'',"data-validation-required-message"=>"This field is required"],[],
                            'col-md-4 d-flex  align-items-center justify-content-between  m-0  ','border-primary ml-2 float-right',
                            'w-75');
                        ?>
                        <button type="submit" class="btn btn-primary">
                            <i class="la la-save"></i> <?=__("Save"); ?>
                        </button>
                    </div>

                </div>
            </form>

        </div>

        <div class="dropdown-divider"></div>
        <div class="card-content">
            <div class="card-body">
                <div class="row " >
                    <?php
                    $table['name']="role";
                    $table['rows']=$items;
                    $table['value_role']='name';
                    $table['width']=['Number'=>"5%",__('Status')=>"10%",__('Actions')=>'10%'];
                    $table['columns_header']=[__('Name'),__('Status'),__('Actions')];
                    $table['columns_body']=['name','is_active','dropdown'];
                    $table['actions']=['delete'=>'post_role','permissions'=>'manage_permissions?role='];
                    ?>

                    <div class="col-7">
                        <?php include_admin_file("table",['table'=>$table]); ?>
                    </div>
                    <div class="col d-none">
                        <h2><?= __('Information') ?></h2>
                        <div class="alert w-100 mb-2" style="background-color: #edf8ff!important;border: 1px solid #dff7f6;" role="alert">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php init_admin_footer(); ?>
