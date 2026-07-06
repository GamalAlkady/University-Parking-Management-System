<div class="modal w-lg fade " id="editStudentData" tabindex="-1" role="dialog"
     aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog " role="document">
        <div class="modal-content card shade">
            <div class="modal-header">

            </div>
            <form class="form" action="edit_profile"  method="post" enctype="multipart/form-data" novalidate>
                <div class="modal-body overflow-auto">
                    <?php
                    $student = (new Students())->Where(['IDUniversity'=>get_session('id')]);
                    if (empty($student) or is_null($student)) $student = [];
                    echo render_input("IDUniversity", __("ID University"), $student['IDUniversity'], "text", ['disabled'=>''], [], 'col-md-12 mb-2', '');
                    echo render_input("name", __("Enter your name"), $student['name'], "text", ["required" => '', "data-validation-required-message" => "This field is required"], [], 'col-md-12 mb-2', '');
                    echo render_input("email", __("Enter your email"), $student['email'], "text", ["required" => '', "data-validation-required-message" => "This field is required"], [], 'col-md-12 mb-2');
                    echo render_input("password", __("Enter your password"), $student['password'], "password", ["required" => '', "data-validation-required-message" => "This field is required"], [], 'col-md-12 mb-2');
                    echo render_file_input("photo", __("Your photo"), $student['photo'], "file", [], [], 'col-md-12 mb-2', 'custom-file-input');
                    ?>

                    <input type="hidden" name="edit_student" value="<?=get_session('id')?>">
                    <input type="hidden" name="photo" value="<?=$student['photo']?>">
                </div>

                <div class="modal-footer col-12">
                    <button type="button" class="btn outlined o-danger c-danger" data-dismiss="modal">Close</button>
                    <button type="submit" id="reserveVehicle" class="btn outlined c-second">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
