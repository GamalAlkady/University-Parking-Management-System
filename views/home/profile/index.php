<?php init_home_header(); ?>
<?php
$student=new Students();

$items=$student->Where(['IDUniversity'=>get_session('id')]);
$vehicles=(new Vehicle())->GetAllWhere('students_id',get_session('id'));

if (has_success()){
    render_toaster(success());
}
?>
    <main class="bmd-layout-content">
        <div class="container-fluid ">
<!--            profile-->
            <div class="jumbotron shade pt-5 d-flex">
                <a role="button" data-toggle="modal" data-target="#editStudentData">
                    <img src="<?=assets($items['photo'])?>" alt="user_photo" width="150" height="150" class="rounded-circle border border-blue">
                </a>
                <table class="ml-5 table table-bordered table-sm table-striped  tab-pane">
                    <tr>
                        <td><?=__("IDUniversity")?></td>
                        <td><?=$items['name']?></td>
                    </tr>
                    <tr>
                        <td><?=__("Email")?></td>
                        <td><?=$items['email']?></td>
                    </tr>
                    <tr>
                        <td><?=__("Phone Number")?></td>
                        <td><?=$items['phone_number']?></td>
                    </tr>
                    <tr>
                        <td><?=__("Status")?></td>
                        <td><span class="badge <?=(($items['block']==1)?"badge-danger":"badge-success")?>"><?=(($items['block']==1)?__("Block"):__("UnBlock"))?></span></td>
                    </tr>
                </table>
            </div>

<!--            vehicle-->
            <div class="dropdown-divider"></div>
            <h2><span><?=__("Vehicles")?></span></h2>

            <div class="jumbotron shade p-1 row m-0">
                <?php
                foreach ($vehicles as $vehicle) {
                ?>
                <div class="d-flex col-12 py-1 border rounded">
                    <a role="button" data-toggle="modal" data-target="#editVehicleData" data-vehicleid="<?= $vehicle['id']?>">
                        <img src="<?=assets($vehicle['img'],"")?>" alt="car photo" width="300" height="200" class=" border border-blue">
                    </a>
                    <table class="ml-5 table table-bordered table-sm table-striped w-100 tab-pane">
                        <tr>
                            <td width="40%"><?=__("Vehicle Name")?></td>
                            <td><?=$vehicle['name']?></td>
                        </tr>
                        <tr>
                            <td width="40%"><?=__("Model")?></td>
                            <td><?=$vehicle['model']?></td>
                        </tr>
                        <tr>
                            <td colspan="2" class="" height="40px">
                                <form action="edit_profile" method="post" class="w-100 p-1 m-0">
                                    <input type="hidden" name="img" value="<?=$vehicle['img']?>">
                                <button name="delete_vehicle" value="<?=$vehicle['id']?>" class="btn btn-danger"><?=__("Delete")?></button>
                                </form>
                            </td>
                        </tr>
                    </table>
                </div>
                    <?php
                }
                    ?>
            </div>
        </div>
    </main>

<?php include_home_file('modalEditStudent');?>
<?php include_home_file('modalEditVehicle');?>
<?php init_home_footer(); ?>