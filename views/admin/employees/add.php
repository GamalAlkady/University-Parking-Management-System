<?php init_admin_header(); ?>

<div class="col-md-12">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title" id="from-actions-bottom-right">Add Employee</h4>
            <a class="heading-elements-toggle"><i class="la la-ellipsis-v font-medium-3"></i></a>
            <div class="heading-elements">

            </div>
        </div>
        <div class="card-content collpase show">
            <div class="card-body">

                <form class="form" action="add_employee" method="post" enctype="multipart/form-data" novalidate>
                    <input type="hidden" name="add_staff">
                    <div class="form-body">
                        <?php

                        if (has_error()) {
                            render_alert(errors());
                            clear_error();
                        }
                        ?>


                        <!--                            row1-->
                        <div class="row">
                            <?php
                            echo render_input("full_name", __("Full Name"), old('full_name'), "text", ["required" => '', "data-validation-required-message" => "This field is required"], [], 'col-md-3 mb-2', 'border-primary');
                            echo render_input("nick_name", __("Nick Name"), old('nick_name'), "text", [], [], 'col-md-3 mb-2', 'border-primary');
                            echo render_input("username", __("User Name"), old('username'), "text", ["required" => '', "data-validation-required-message" => "This field is required"], [], 'col-md-3 mb-2', 'border-primary');
                            echo render_input("password", __("Password"), old('password', '12345'), "password", ["required" => '', "data-validation-required-message" => "This field is required"], [], 'col-md-3 mb-2', 'border-primary');
                            ?>
                        </div>

                        <!--                            row2-->
                        <div class="row">

                            <?php

                            render_yes_no_option("gender", "Gender", "Gender", true, "Male", "Female");

                            $roles = (new Role())->GetAllWhere('name', EmpRole::Admin->name, '!=');

                            if (empty($roles) or is_null($roles)) $roles = [];
                            echo render_select('role', $roles, ['name', 'name'], 'Select Role', old('role'),
                                [], [], 'col-md-3 mb-2', 'form-control');

                            echo render_file_input("photo", __("Photo"), old_file('photo', __('Photo')), "file", [], [], 'col-md-3 mb-2', 'custom-file-input');
                            ?>

                        </div>


                        <h4 class="form-section"><i class="ft-mail"></i><?= __("Information Contact"); ?></h4>

                        <div class="row">
                            <?php echo render_input("phone_number", __("Phone Number"), old('phone_number'), "number", [], [], 'col-12 mb-2', 'border-primary'); ?>
                        </div>

                        <div class="row">
                            <?php echo render_input("email", "Email", old('email'), "tel", ["required" => '', "data-validation-required-message" => "This field is required"], [], 'col-12 mb-2', 'border-primary'); ?>
                        </div>

                    </div>
                    <div class="form-actions right">
                        <a href="employees" class="btn text-white btn-warning mr-1">
                            <i class="ft-x"></i> <?= __("Cancel"); ?>
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="la la-check-square-o"></i> <?= __("Save"); ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php init_admin_footer(); ?>
