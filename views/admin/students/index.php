<?php
//$dbs = new DBS('user');
$emps = (new Students())->GetAll();
//    $emps=$dbs->getAllWith('user','governorate_id','governorates.name as governorate');

//$page = "AddUser";
?>
<?php init_admin_header(); ?>


<div class="content-header row">
            <div class="content-header-left col-md-6 col-12 mb-2">
                <h3 class="content-header-title"><?=__('Students')?></h3>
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
                <div class="btn-group float-md-right" >
<!--                    <a href="employees" class="btn btn-info round  text-white box-shadow-2 px-1" id="btnGroupDrop1" type="button"><i class="la la-plus icon-left"></i> </a>-->
                </div>
            </div>
        </div>

<div class="content-body">
            <section id="description" class="card">
                <div class="card-header">
                    <h4 class="card-title">Users Details</h4>

                </div>
                <div class="card-content">
                    <div class="card-body">
                        <div class="card-text  overflow-auto">
                            <?php
                            $table['name']='student';
                            $table['rows'] = $emps;

                            $table['columns_header'] = [__('Name'), __('IDUniversity'), __('Email'), __('Phone Number')];
                            $table['columns_body'] = ['name', 'IDUniversity', 'email', 'phone_number'];
                            $table['actions'] = [''];

                            if (EmpPermission::isBlockStudent()){
                                array_push($table['columns_header'],__('Block'));
                                array_push($table['columns_body'],'block');
                                $table['actions']=[''];
                            }

                            ?>

                            <?php include_admin_file("table",['table'=>$table]); ?>
                        </div>
                    </div>
                </div>
            </section>
        </div>
<?php init_admin_footer(); ?>
