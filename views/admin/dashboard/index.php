    <?php init_admin_header();?>

    <?php
    set_session('emp_count', (new Emp())->count());
    set_session('parking_count', (new Parking())->count());
    set_session('slot_count', (new Slot())->count());
    set_session('student_count', (new Students())->count());

    ?>

    <div class="content-header row">
        <div class="content-header-left col-md-6 col-12 mb-2">
            <h3 class="content-header-title"><?= __("Dashboard"); ?></h3>
            <div class="row breadcrumbs-top">
                <div class="breadcrumb-wrapper col-12">
                    <ol class="breadcrumb">
                        <!--                            <li class="breadcrumb-item active">Users-->
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content-body">
        <!-- Human Resorces-->
        <div class="row">
            <!--    Employees  -->
            <div class="col-xl-3 col-lg-6 col-12">
                <div class="card pull-up">
                    <div class="card-content">
                        <div class="card-body">
                            <div class="media d-flex">
                                <div class="media-body text-left">
                                    <h3 class="info"><?= get_session('emp_count', 0) ?></h3>
                                    <a href="employees"><h6><?= __('Employees') ?></h6></a>
                                </div>
                                <div>
                                    <i class="icon-users info font-large-2 float-right"></i>
                                </div>
                            </div>
                            <div class="progress progress-sm mt-1 mb-0 box-shadow-2">
                                <div class="progress-bar bg-gradient-x-info" role="progressbar" style="width: 80%"
                                     aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--    Parkings-->
            <div class="col-xl-3 col-lg-6 col-12">
                <div class="card pull-up">
                    <div class="card-content">
                        <div class="card-body">
                            <div class="media d-flex">
                                <div class="media-body text-left">
                                    <h3 class="success"><?= get_session('parking_count', 0) ?></h3>
                                    <a href="parkings"><h6><?= __('Parkings') ?></h6></a>
                                </div>
                                <div>
                                    <i class="icon-user-follow success font-large-2 float-right"></i>
                                </div>
                            </div>
                            <div class="progress progress-sm mt-1 mb-0 box-shadow-2">
                                <div class="progress-bar bg-gradient-x-success" role="progressbar" style="width: 75%"
                                     aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--    Slots-->
            <div class="col-xl-3 col-lg-6 col-12">
                <div class="card pull-up">
                    <div class="card-content">
                        <div class="card-body">
                            <div class="media d-flex">
                                <div class="media-body text-left">
                                    <h3 class="primary"><?= get_session('slot_count', 0) ?></h3>
                                    <a href="slots"><h6><?= __('Slots') ?></h6></a>
                                </div>
                                <div>
                                    <i class="icon-user-follow primary font-large-2 float-right"></i>
                                </div>
                            </div>
                            <div class="progress progress-sm mt-1 mb-0 box-shadow-2">
                                <div class="progress-bar bg-gradient-x-primary" role="progressbar" style="width: 75%"
                                     aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--    students -->
            <div class="col-xl-3 col-lg-6 col-12">
                <div class="card pull-up">
                    <div class="card-content">
                        <div class="card-body">
                            <div class="media d-flex">
                                <div class="media-body text-left">
                                    <h3 class="warning"><?= get_session('student_count', 0) ?></h3>
                                    <a href="students"><h6><?= __('Students') ?></h6></a>
                                </div>
                                <div>
                                    <i class="fas fa-user-graduate warning font-large-2 float-right"></i>
                                </div>
                            </div>
                            <div class="progress progress-sm mt-1 mb-0 box-shadow-2">
                                <div class="progress-bar bg-gradient-x-warning" role="progressbar" style="width: 65%"
                                     aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php
        $tables = [
            ['table' => "students ON students.IDUniversity = booking.students_id", 'select' => 'students.name as student_name'],
            ['table' => 'vehicle', 'select' => 'vehicle.model']
        ];

        $date = date('Y-m-d');
        $items = (new Booking())->GetAllWith($tables, 'booking.created_at  between "' . $date . '" and "' . date('Y-m-d', strtotime($date . ' +1 days')) . '"');
        ?>

        <?php
        $table['table'] = 'booking';
        $table['rows'] = $items;

        $table['width'] = [__('Actions') => '20%'];
        $table['columns_header'] = [__('Status Booking'), __('Number Order'), __('Student Name'), __('Vehicle Model'), 'Start Time', 'End Time', __('Actions')];
        ?>

        <!-- Requests Today-->
        <div class="row">
            <div id="recent-transactions" class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"><?= __('Requests Today') ?></h4>
                        <a class="heading-elements-toggle"><i class="la la-ellipsis-v font-medium-3"></i></a>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li><a class="btn btn-sm btn-danger box-shadow-2 round btn-min-width pull-right"
                                       href="reservation" target="_self"><?= __("Go To Reservation") ?></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-content">
                        <div class="table-responsive">
                            <table id="recent-orders" class="table table-hover table-xl mb-0">
                                <thead>
                                <tr>
                                    <?php
                                    foreach ($table['columns_header'] as $column) {
                                        $w = '';
                                        if (isset($table['width']) and isset($table['width'][$column])) $w = "width=" . $table['width'][$column];
                                        echo "<th class='border-top-0' $w>$column</th>";
                                    } ?>
                                </tr>
                                </thead>

                                <tbody>

                                <?php
                                //                            if no data
                                if (count($items) == 0) { ?>
                                    <tr>
                                        <td colspan="<?= count($table['columns_header']) ?>">
                                            <?= render_alert('No data', 'alert-info text-center') ?>
                                        </td>
                                    </tr>
                                <?php } ?>


                                <?php

                                foreach ($items as $item) {
                                    $first_column = 'success';
                                    if ($item['status_booking'] == 'new') {
                                        $first_column = 'warning';
                                    } elseif ($item['status_booking'] == 'reserved') {
                                        $first_column = 'success';
                                    } elseif ($item['status_booking'] == 'reject') {
                                        $first_column = 'danger';
                                    }

                                    ?>
                                    <tr>
                                        <td class="text-truncate"><i
                                                class="la la-dot-circle-o <?= $first_column ?> font-medium-1 mr-1"></i>
                                            <?= $item['status_booking'] ?>
                                        </td>
                                        <td class="text-truncate"><a href="#">#RB-<?= $item['id'] ?></a></td>
                                        <td class="text-truncate"><?= $item['student_name'] ?></td>
                                        <td class="text-truncate">
                                            <span class="avatar avatar-xs"><?= $item['model'] ?></span>
                                        </td>
                                        <td class="text-truncate p-1">
                                            <span><?= $item['start_time'] ?></span>
                                        </td>
                                        <td class="text-truncate"><?= $item['end_time'] ?>-M</td>
                                        <td>
                                            <?php
                                            if ($item['status_booking'] == 'new') {
                                                ?>
                                                <form action="post_request" method="post">
                                                    <input type="text" name="return_url" value="dashboard" hidden>
                                                    <button type="submit" name="accept_booking" value="<?= $item['id'] ?>"
                                                            class="btn btn-sm btn-outline-success round"><?= __('Accept') ?></button>
                                                    <button type="submit" name="reject_booking" value="<?= $item['id'] ?>"
                                                            class="btn btn-sm btn-outline-danger round"><?= __('Reject') ?></button>
                                                </form>
                                            <?php } else { ?>
                                                <button type="submit" name="accept_booking" disabled
                                                        value="<?= $item['id'] ?>"
                                                        class="btn btn-sm  btn-lighten-5 <?= (($first_column == 'success') ? 'text-success' : 'text-danger') ?>  round disabled"><?= __((($first_column == 'success') ? 'Accepted' : 'Rejected')) ?></button>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <?php init_admin_footer();?>
