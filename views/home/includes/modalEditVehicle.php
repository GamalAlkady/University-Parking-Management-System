<div class="modal w-lg fade " id="editVehicleData" tabindex="-1" role="dialog"
     aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog " role="document">
        <div class="modal-content card shade">
            <div class="modal-header">

            </div>
            <form class="form" action="edit_profile"  method="post" enctype="multipart/form-data" novalidate>
                <div class="modal-body overflow-auto">
                    <?php
                    echo render_input("vehicle_name", __("Enter vehicle name"), '', "text", ["required" => '', "data-validation-required-message" => "This field is required"], [], 'col-md-12 mb-2', '');
                    echo render_input("model", __("Enter vehicle email"), '', "text", ["required" => '', "data-validation-required-message" => "This field is required"], [], 'col-md-12 mb-2');
                    echo render_file_input("photo1", __("photo"), '', "file", [], [], 'col-md-12 mb-2', 'custom-file-input');
                    ?>

                    <input type="hidden" name="edit_vehicle" value="">
                    <input type="hidden" name="img" value="">
                </div>

                <div class="modal-footer col-12">
                    <button type="button" class="btn outlined o-danger c-danger" data-dismiss="modal">Close</button>
                    <button type="submit"  class="btn outlined c-second">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>