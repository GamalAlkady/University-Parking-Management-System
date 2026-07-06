<header class="bmd-layout-header ">
    <div class="navbar navbar-light bg-faded animate__animated animate__fadeInDown">
        <p></p>
        <ul class="nav navbar-nav ">
            <?php
            if (isLogin('home')) {
                $bookings = new Booking();
                $query = $bookings->getQuery(["is_notify" => 0, "students_id" => get_session("id")]);
                $query = $query->where("status_booking",['reserved', 'reject']);
//                $query = $query->where("status_booking = 'reserved' OR status_booking='reject'");
                $query = $query->leftJoin("slot")->select("slot.name");
                $new_notifies = $query->fetchAll();
                ?>
                <!--            Notifications -->
                <li class="nav-item">
                    <div class="dropdown">
                        <button class="btn  dropdown-toggle m-0 btn-notify" type="button" id="dropdownMenu3"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="far fa-bell  fa-lg "></i>
                            <span class="badge badge-pill badge-warning animate__animated animate__flash animate__repeat-3 animate__slower animate__delay-2s"><?= count($new_notifies) ?></span>
                        </button>
                        <div aria-labelledby="dropdownMenu2"
                             class="dropdown-menu dropdown-menu-left dropdown-menu dropdown-menu-right-lg">
                            <span class="dropdown-item dropdown-header"><?= count($new_notifies) ?> Notifications</span>
                            <div class="dropdown-divider"></div>
                            <?php
                            foreach ($new_notifies as $new_notify) {
                                ?>
                                <input type="hidden" name="idsBooking" value="<?=$new_notify['id']?>">
                                <?php
                                if ($new_notify['status_booking'] == 'reject') {
                                    ?>
                                    <p class="dropdown-item c-forth mb-1"><?= __("Reject request to reserve") . " " . $new_notify['name'] ?>
                                        <br>
                                        <small><?= $new_notify['describe_reject'] ?></small>
                                    </p>
                                <?php } else { ?>
                                    <p class="dropdown-item c-success m-1"><?= (__("ِAccept request to reserve") . " " . $new_notify['name']); ?></p>
                                    <?php
                                }?>
<!--                                <div class="dropdown-divider"></div>-->
                                <?php
                            } // end for
                            ?>
                        </div>
                    </div>
                </li>
                <!--            Profile -->
                <li class="nav-item">
                    <div class="dropdown">
                        <button class="btn  dropdown-toggle m-0" type="button" id="dropdownMenu4"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img src="<?= assets(get_session('photo'), "assets/images/account.png") ?>" alt="..."
                                 class="rounded-circle screen-user-profile">
                        </button>
                        <div aria-labelledby="dropdownMenu4"
                             class="dropdown-menu dropdown-menu-right dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" role="button" href="profile"><i
                                        class="far fa-user fa-sm c-main mr-2"></i><?= __("Profile") ?></a>

                            <button onclick="dark()" class="dropdown-item" type="button"><i
                                        class="fas fa-moon fa-sm c-main mr-2"></i><?= __("Dark Mode") ?></button>

                            <a class="dropdown-item" role="button" href="logout"><i
                                        class="fas fa-sign-out-alt c-main fa-sm mr-2"></i><?= __("Sign Out") ?></a>
                        </div>
                    </div>
                </li>
                <?php
            } else {
                ?>
                <div class="c-grey text-center ">
                    <a role="button" href="login" class="btn main f-first btn-block fnt-xxs m-0"><?= __("Login") ?></a>
                </div>
                <?php
            }
            ?>

        </ul>
    </div>
</header>