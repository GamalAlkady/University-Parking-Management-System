    <?php init_admin_header(); ?>

<?php $items = (new Parking())->GetAll();

//assets($items[0]['photo'], 'assets/images/parking.jpg');
//die();
if (has_success()) {
    render_toaster(success());
    clear_success();
}
?>

<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title"><?= __("Manage Parkings"); ?></h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <!--                            <li class="breadcrumb-item active">Users-->
                    </li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-6 col-12 p-0">
        <div class="form-group text-center float-md-right">
            <!-- Outline Round Floating button -->
            <!--            <a href="add_parking" class="btn btn-float btn-outline-primary btn-round"><i class="la la-plus"></i></a>-->
        </div>
    </div>
</div>

<div class="content-body">
    <section id="description" class="card">
        <div class="card-header">
            <?php
            if (EmpPermission::isAddParking()) {
                ?>
                <form class="form form-parking mt-2" action="add_parking" method="post"
                      enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="add_parking" id="parking_id">
                    <input type="hidden" name="employee_id" value="<?= get_session('emp_id') ?>">
                    <div class="form-body">
                        <?php
                        if (has_error()) {
                            render_alert(errors());
                            clear_error();
                        }
                        ?>

                        <!--                            row1-->
                        <div class="d-flex justify-content-between align-items-start pr-1  ">
                            <?php
                            echo render_input("name", '', old('name'), "text",
                                ["required" => '', "data-validation-required-message" => "This field is required"], [],
                                'col-md-4 d-flex  align-items-center justify-content-between  m-0  ', 'border-primary ml-2 float-right',
                                'w-75');

                            echo render_file_input("photo", '', old_file('photo', __('Photo')), "file", [], [], 'col-md-4 d-flex  align-items-center justify-content-between  m-0  ', 'custom-file-input');
                            ?>
                            <button type="submit" class="btn btn-primary">
                                <i class="la la-save"></i> <?= __("Save"); ?>
                            </button>
                        </div>

                    </div>
                </form>
                <?php
            } else {
                ?>
                <h4 class="card-title"><?= __('Parkings Details') ?></h4>
            <?php } ?>
        </div>
        <div class="dropdown-divider"></div>

        <div class="card-content">
            <div class="card-body">
                <div class="card-text overflow-auto">

                    <div class="row m-0">
                        <?php
                        foreach ($items as $item) {
                            ?>
                            <div class="col-xl-3 col-md-6 col-sm-12 " style="padding: 5px">
                                <div class="card" style="background-color: #eee">
                                    <div class="card-content box-shadow-1">
                                        <img class="card-img-top img-fluid"
                                             src="<?= assets($item['photo'], 'assets/images/parking.jpg') ?>"
                                             style="height: 150px" alt="image parking">
                                        <div class="card-body parking pb-1">
                                            <h3 class="title"><?= $item['name'] ?></h3>
                                            <!--                                        <p class="card-text">Icing powder caramels macaroon. Toffee sugar plum brownie pastry-->
                                            <!--                                            gummies jelly.</p>-->
                                            <div class="d-flex justify-content-between w-100 mt-1">
                                                <?php
                                                if (EmpPermission::isEditParking()) {
                                                    $attr = ['name' => 'edit_parking', 'class' => 'btn btn-outline-primary btn-edit', 'value' => $item['id']];
                                                    echo render_button($attr, '', '<i class="la la-edit"></i>', '', '',);
                                                }
                                                if (EmpPermission::isDeleteParking()) {
                                                    $attr = ['name' => 'delete_parking', 'class' => 'btn btn-outline-danger btn-delete', 'value' => $item['id']];
                                                    echo render_button($attr, '', '<i class="la la-trash"></i>', '', '', 'delete_parking','post','<input type="text" hidden name="photo" value="'.$item['photo'].'">');
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php clear_old();?>
<?php init_admin_footer(); ?>

