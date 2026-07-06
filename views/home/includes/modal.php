<div class="modal w-lg fade " id="reservedSlot" tabindex="-1" role="dialog"
     aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog " role="document">
        <div class="modal-content card shade">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?= __("Reserved Vehicle") ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form class="form" id="reservedForm" action="post_request"  method="post" enctype="multipart/form-data" novalidate>
                <div class="modal-body overflow-auto">
                    <?php
                    $vehicles = (new Vehicle())->GetAllWhere('students_id', get_session("id"));

                    //                var_dump($vehicles);
                    if (empty($vehicles) or is_null($vehicles)) $vehicles = [];
                    echo render_select('select_vehicle', $vehicles, ['id', 'name'], 'Select Vehicle', old('role'),
                        ["required" => '', "data-validation-required-message" => "This field is required"], [], 'col-md-12 mb-2', 'form-control');


                    ?>

                    <div class="form-check pt-2 pl-4">
                        <input type="checkbox" class="form-check-input" id="new_vehicle" data-toggle="collapse"
                               data-target="#collapseOne" aria-expanded="true"
                               aria-controls="collapseOne">
                        <label class="form-check-label" for="new_vehicle"><?= __("Add New Vehicle") ?></label>
                    </div>

                    <!--        add vehicle        -->
                    <div id="accordion " class="accordion card shade ">
                        <div class="">

                            <div id="collapseOne" class="collapse" aria-labelledby="headingOne"
                                 data-parent="#accordion">
                                <div class="card-body">
                                    <div class="row">
                                        <?php
                                        echo render_input("model", __("Model Vehicle"), "", "text", ["required" => '', "data-validation-required-message" => "This field is required"], [], 'col-md-6 mb-2', '');
                                        echo render_input("vehicle_name", __("Name Vehicle"), "", "text", [], [], 'col-md-6 mb-2', '');
                                        echo render_file_input("img", __("Image"), "", "file", [], [], 'col-md-12 mb-2', 'custom-file-input');
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row m-0">
                        <?php
                        echo render_input("start_time", __("Start Time"), "", "time", ["required" => '', "data-validation-required-message" => "This field is required"], [], 'col-md-6 mb-2', '');
                        echo render_input("end_time", __("End Time"), "", "time", ["required" => '', "data-validation-required-message" => "This field is required"], [], 'col-md-6 mb-2', '');
                        ?>
                    </div>
                </div>

                <div class="modal-footer col-12">
                    <button type="button" class="btn outlined o-danger c-danger" data-dismiss="modal">Close</button>
                    <button type="button" id="reserveVehicle" class="btn outlined c-second">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>