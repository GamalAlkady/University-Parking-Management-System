<?php init_admin_header(); ?>

<?php
if (has_success()) render_toaster(get_session('success'));

$role= $_GET['role'];
$values = (new Permission())->GetName(['role'=>$role]);

?>

<div class="content-header row ">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title"><?= __("Manage Permissions"); ?></h3>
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
<!--<div>-->
<div class="content-body col-6 m-auto">
    <section id="description" class="card">
        <div class="card-header">
            <h2 class="card-title font-medium-5"><?= __('Permissions')?></h2>
        </div>
        <div class="dropdown-divider"></div>
        <form action="permission" method="post">
            <div class="card-content">
                <div class="card-body">
                    <div class="row ">
                        <div class="col-12">
                            <div class="row skin skin-flat">
                                <div class="col-md-12 col-sm-12">
                                    <input type="text" hidden name="role" value="<?= $role ?>">
                                    <?php
                                    $arr = EmpRole::cases();
                                    $emp_roles = (array_column($arr, 'value', 'name'));
                                    unset($emp_roles[EmpRole::Admin->name]);
                                    $class_group = 'class="d-flex justify-content-between"';
                                    echo render_checkbox('name="permissions[]"', $emp_roles,$values, $class_group);
                                    ?>
                                </div>

                            </div>
                            <!--                    --><?php //include VIEWS_PATH . DS . 'includes' . DS . 'table.php'; ?>
                        </div>

                    </div>
                </div>
            </div>
            <div class="dropdown-divider"></div>

            <div class="card-footer pt-0 pb-0">
            <button type="submit" class="btn btn-primary float-right mb-1"><span class="la la-save"></span> <?= __('Save')?></button>
             </div>
        </form>
    </section>
</div>
<!--</div>-->
<?php init_admin_footer(); ?>
