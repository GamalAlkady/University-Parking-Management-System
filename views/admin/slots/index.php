<?php init_admin_header(); ?>

<?php
$items = (new Slot())->GetAllWhere('status',0);
//$reserved = (new Slot())->GetAllWhere('status',1);

$tables = [
    ['table' => 'booking  ON booking.slot_id = slot.id','select' => 'booking.students_id'],
    ['table' => "students ON students.IDUniversity = booking.students_id", 'select' => 'students.name as student_name'],

];
$reserved = (new Slot())->GetAllWith($tables, 'status = "1"');
if (has_success()) {
    render_toaster(success());
    clear_success();
}
?>

<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title"><?= __("Manage Slots"); ?></h3>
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
            <!--            <a href="add_slot" class="btn btn-float btn-outline-primary btn-round"><i class="la la-plus"></i></a>-->
        </div>
    </div>
</div>

<div class="content-body">
    <section id="description" class="card">
        <div class="card-header">

            <?php
            if (EmpPermission::isAddSlot()) {
            ?>
            <form class="form form-slot mt-2" action="add_slot" method="post" enctype="multipart/form-data" novalidate>
                <input type="hidden" name="add_slot" id="slot_id">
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

                        $parkings=(new Parking())->GetAll();
                        echo render_select('parking_name',$parkings,['name','name'],'',old('parking_name'),
                            ["required"=>'',"data-validation-required-message"=>"This field is required"],[],'col-md-3 mb-2','form-control',false);

                        echo render_file_input("img", '', old_file('img', __('Photo')), "file", [], [], 'col-md-4 d-flex  align-items-center justify-content-between  m-0  ', 'custom-file-input');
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
            <h4 class="card-title"><?=__('Parkings Details')?></h4>
            <?php } ?>

        </div>
        <div class="dropdown-divider"></div>

        <div class="card-content">
            <div class="card-body">
                <div class="card-text overflow-auto">

                    <div class="col-xl-12 col-lg-12 p-0">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body p-0">
                                    <ul class="nav nav-tabs nav-top-border no-hover-bg nav-justified">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="available-tab1" data-toggle="tab" href="#available" aria-controls="available"
                                               aria-expanded="true"><?= __('Available')?></a>
                                        </li>

                                        <li class="nav-item">
                                            <a class="nav-link " id="booking-tab1" data-toggle="tab" href="#booking" aria-controls="booking"
                                               aria-expanded="true"><?= __('Reserved')?></a>
                                        </li>
                                    </ul>
                                    <div class="tab-content ">
                                        <div role="tabpanel" class="tab-pane active" id="available" aria-labelledby="active-tab1" aria-expanded="true">
                                            <div class="row m-0">
                                                <?php
                                                if (count($items)==0){
                                                    echo render_alert(__('There is no any available slots'),'alert-info w-100 text-center font-medium-4');
                                                }else {
                                                    echo render_cart($items);
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <div class="tab-pane" id="booking" role="tabpanel" aria-labelledby="link-tab1" aria-expanded="false">
                                            <div class="row m-0">
                                                <?php
                                                if (count($reserved)==0){
                                                 echo render_alert(__('There is no any reserved slots'),'alert-info w-100 text-center font-medium-4');
                                                }else {
                                                    echo render_cart($reserved,'student_name');
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php clear_old();?>
<?php init_admin_footer(); ?>

