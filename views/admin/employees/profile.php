<?php init_admin_header();?>

<?php
$emp=(new Emp())->Where(['id'=>get_session('emp_id')]);
?>

<div class="content-body">
            <div id="user-profile">
                <div class="row">
                    <div class="col-12">
                        <div class="card profile-with-cover">
                            <div class="card-img-top img-fluid background-no-repeat height-300" style="background: url('<?=assets("assets/images/logo/Bisha.png")?>'); background-size: contain"></div>
                            <div class="media profil-cover-details w-100">
                                <div class="media-left pl-2 pt-2">
                                    <a href="#" class="profile-image">
                                        <img src="<?=assets($emp['photo'])?>" class="rounded-circle img-border height-100"
                                             alt="Card image">
                                    </a>
                                </div>
                                <div class="media-body pt-3 px-2">
                                    <div class="row">
                                        <div class="col">
                                            <h3 class="card-title"><?=$emp['username']?></h3>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <nav class="navbar navbar-light navbar-profile align-self-end">
                                <button class="navbar-toggler d-sm-none" type="button" data-toggle="collapse" aria-expanded="false"
                                        aria-label="Toggle navigation"></button>
                                <nav class="navbar navbar-expand-lg">
                                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                        <ul class="navbar-nav mr-auto">
                                            <li class="nav-item">
                                                <a class="nav-link" href="edit_profile"><i class="la la-edit"></i> <?=__("Edit")?></a>
                                            </li>
                                        </ul>
                                    </div>
                        </div>
                        </nav>
                    </div>
                </div>
            </div>
            <section id="timeline" class="timeline-center timeline-wrapper">
                <h1 class=" text-center"><?=__("Details")?></h1>

                <ul class="timeline">
                    <li class="timeline-line"></li>
                    <li class="timeline-item">

                        <div class="timeline-card card border-grey border-lighten-2">
                            <div class="card-content">
                                <div class="card-content">
                                    <div class="card-body">
                                        <div class="row p-1 border rounded box-shadow-1 border-blue mb-1"><b><?=__("Name")?></b> :  <span class="ml-1"><?=$emp['full_name'].' '.$emp['nick_name']?></span></div>
                                        <div class="row p-1 border rounded box-shadow-1 border-blue mb-1"><b><?=__("Phone Number")?></b> :  <span class="ml-1"><?=$emp['phone_number']?></span></div>
                                        <div class="row p-1 border rounded box-shadow-1 border-blue mb-1"><b><?=__("Email")?></b> :  <span class="ml-1"><?=$emp['email']?></span></div>
                                        <div class="row p-1 border rounded box-shadow-1 border-blue "><b><?=__("Role")?></b> :  <span class="badge badge-primary ml-1"><?=$emp['role']?></span> </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </section>
        </div>

<?php include_admin_file('modal');?>
<?php init_admin_footer();?>

