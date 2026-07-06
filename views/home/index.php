<?php init_home_header(); ?>
<?php $folder = "assets2/"; ?>


<?php
$tables = [
    ['table' => 'booking  ON booking.slot_id = slot.id AND booking.status_booking="new"', 'select' => ['booking.students_id','booking.status_booking']],
];

//$items = (new Slot())->GetAllWhere('status', 0);
$items = (new Slot())->GetAllWith($tables,'status="0"');
$tables = [
    ['table' => 'booking  ON booking.slot_id = slot.id AND booking.status_booking="reserved"', 'select' => ['booking.students_id','booking.status_booking', 'booking.start_time', 'booking.end_time']],
    ['table' => "students ON students.IDUniversity = booking.students_id", 'select' => 'students.name as student_name'],
];
$reserved = (new Slot())->GetAllWith($tables, 'status = "1"');
if(isLogin('home'))
    $isBlock=(new Students())->Where(['IDUniversity'=>get_session('id')])['block'];
else $isBlock=0;

?>

<main class="bmd-layout-content">
    <div class="container-fluid ">

        <?php include_home_file("slideimage"); ?>

        <hr></hr>
        <div class="jumbotron shade pt-5">

            <!-- available parkings-->
            <h3 class="lite-text "><?= __("Available Parkings") ?></h3>
            <hr class="mt-0 mb-4">

            <?php

            if (!isLogin('home') or $isBlock==1) {
                ?>
                <!-- alert -->
                <div class="row">
                    <div class="alert col-12 <?=(!isLogin('home')?"alert-first":"alert-forth")?>  alert-shade alert-dismissible fade show text-center"
                         role="alert">
                        <strong class="fnt-code  <?=(!isLogin('home')?"c-dark":"c-white")?>" > <?= (!isLogin('home')?__("Login to reserve parking"):__("You are blocked")) ?></strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                </div>
                <!-- end of alert -->
                <?php
            }
            ?>
            <!-- cards -->
            <div class="row">
                <?php
                foreach ($items as $item) {
                    ?>
                    <div class="col col-xl-3 col-md-6 col-sm-12 p-2">
                        <div class="card shade outlined o-dark">
                            <img class="card-img-top"  src="<?= assets($item['img'], 'assets/images/parking.jpg') ?>"
                                 alt="Card image cap" height="300" width="100">
                            <div class="card-body pb-0">
                                <h5 class="card-title c-dark"><?= (empty($item['name']) ? $item['number_slot'] : $item['name']) ?></h5>
                                <p><?= __("Parking") . " : " . $item['parking_name'] ?> <br>
                            </div>

                            <div class="card-body pt-0">
                                <?php
                                $disabled = "disabled";
                                $text="Reserved";
                                if (isLogin('home') and $isBlock==0) $disabled = "";
                                if ($item['status_booking']=='new'){
                                    $disabled="disabled";
                                    $text="On-demand";
                                }
                                ?>
                                <button type="button" role="button"  data-toggle="modal" data-target="#reservedSlot"  class="btn-reserved btn text-center w-100 <?= $disabled ?> m-0"
                                         data-slot_id="<?= $item['id'] ?>"
                                         data-student_id="<?= get_session('id') ?>"
                                    <?= $disabled ?>
                                ><?= __($text) ?></button>
                            </div>
                        </div>
                    </div>

                <?php } ?>
            </div>
        </div>


        <hr></hr>
        <!--  reserved parking-->
        <div class="jumbotron shade pt-5">
            <h3 class="lite-text "><?= __("Reserved Parkings") ?></h3>
            <hr class="mt-0 mb-4">

            <div class="row">
                <?php
                foreach ($reserved as $item) {
                    ?>
                    <div class="col col-xl-3 col-md-6 col-sm-12 p-2">
                        <div class="card shade outlined o-second">
                            <img class="card-img-top" src="<?= assets($item['img'], 'assets/images/parking.jpg') ?>"
                                 alt="Card image cap" height="300" width="100">
                            <div class="card-body pb-0">
                                <h5 class="card-title c-main"><?= (empty($item['name']) ? $item['number_slot'] : $item['name']) ?></h5>
                                <p><?= __("Parking") . " : " . $item['parking_name'] ?> <br>
                            </div>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item"><?= __("Start Time") . " : " . $item['start_time'] ?></li>
                                <li class="list-group-item"><?= __("End Time") . " : " . $item['end_time'] . " M" ?></li>
                            </ul>
                        </div>
                    </div>

                <?php } ?>
            </div>

        </div>

    </div>
</main>
<?php include_home_file('modal');?>
<?php init_home_footer(); ?>
