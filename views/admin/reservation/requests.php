<?php init_admin_header(); ?>

<?php
//$dbs = new DBS('user');
$tables = [
    ['table' => "students ON students.IDUniversity = booking.students_id", 'select' => 'students.name as student_name'],
    ['table' => 'vehicle', 'select' => 'vehicle.model']
];

$items = (new Booking())->GetAllWith($tables, 'status_booking = "new"');
?>


<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title"><?= __('Reservation') ?></h3>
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
        <div class="btn-group float-md-right">
            <!--                    <a href="employees" class="btn btn-info round  text-white box-shadow-2 px-1" id="btnGroupDrop1" type="button"><i class="la la-plus icon-left"></i> </a>-->
        </div>
    </div>
</div>

<div class="content-body">
    <?php
    $table['table'] = 'booking';
    $table['rows'] = $items;

    $table['columns_header'] = [__('Id University'), __('Student Name'), __('Vehicle Model'), 'Start Time', 'End Time'];
    $table['columns_body'] = ['students_id', 'student_name', 'model', 'start_time', 'end_time'];

    if (EmpPermission::isAcceptRequest()) {
        $table['width'] = [__('Actions') => '20%'];
        array_push($table['columns_header'], __('Actions'));
        array_push($table['columns_body'], 'actions');
        $table['actions'] = ['url'=>'post_request','accept' => '', 'reject' => ''];
    }

    ?>

    <section id="select-inputs">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title"></h4>
                        <a class="heading-elements-toggle"><i class="la la-ellipsis-v font-medium-3"></i></a>
                        <div class="heading-elements">
                            <ul class="list-inline mb-0">
                                <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-content collapse show">
                        <div class="card-body">
                            <div class="table-responsive">
                                <?php include_admin_file("table2",['table'=>$table]); ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>
<?php init_admin_footer(); ?>
<?php
//var_dump(get_session('accept_booking'));

if (has_session('accept_booking')) {
    ?>
    <script>
        id = parseInt("<?=get_session('accept_booking')?>");
        timeout=parseInt("<?=get_session("duration")?>");

        console.log(timeout,(timeout*60*1000))

        var intervalid = setInterval(() => {
            $.post("post_request",
                {"id": id, "status_booking": "completed"},
                function (data, status) {
                    alert(data + 'Status: ' + status);
                });
            clearInterval(intervalid);
            // window.location.href = "reservation";
        }, (2000))

    </script>
    <?php
    clear_sessions(['accept_booking','duration']);
}
?>