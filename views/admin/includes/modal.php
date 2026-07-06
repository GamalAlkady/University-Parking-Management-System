<div class="card-content collapse show">
    <div class="card-body">
        <div class="row my-2">
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="form-group">

                    <!-- Modal -->
                    <div class="modal fade text-left" id="changeRoleEmp" tabindex="-1" role="dialog"
                         aria-labelledby="myModalLabel1"
                         aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel1"><?= __('Change Role Employee') ?></h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form action="add_employee" method="post">
                                    <div class="modal-body">

                                        <?php
                                        $roles = (new Role())->GetAllWhere('name', EmpRole::Admin->name, '!=');

                                        if (empty($roles) or is_null($roles)) $roles = [];
                                        echo render_select('role', $roles, ['name', 'name'], 'Select Role', old('role'),
                                            ["required" => '', "data-validation-required-message" => "This field is required"], [], 'col-md-12 mb-2', 'form-control');

                                        ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn grey btn-outline-secondary"
                                                data-dismiss="modal"><?= __('Close') ?></button>
                                        <button type="submit" id="changeRole" name="change_role"
                                                class="btn btn-outline-primary"><?= __('Save changes') ?></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>