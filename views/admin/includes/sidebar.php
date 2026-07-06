<div class="main-menu menu-fixed menu-light menu-accordion    menu-shadow " data-scroll-to-active="true">
    <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">

            <li class=" nav-item">
                <a href="dashboard"><i class="la la-home"></i>
                    <span class="menu-title" data-i18n="nav.dash.main"><?= __('Dashboard') ?></span>
                </a>
            </li>

            <li class=" nav-item">
                <a href="employees"><i class="la la-users"></i>
                    <span class="menu-title" data-i18n="nav.dash.main"><?= __('Employees') ?></span>
                </a>
            </li>


            <li class=" nav-item">
                <a href="students"><i class="la la-users"></i>
                    <span class="menu-title" data-i18n="nav.dash.main"><?= __('Students') ?></span>
                </a>
            </li>

            <li class=" nav-item">
                <a href="parkings"><i class="la la-car"></i>
                    <span class="menu-title" data-i18n="nav.dash.main"><?= __('Parkings') ?></span>
                </a>
            </li>

            <li class=" nav-item">
                <a href="slots"><i class="la la-car"></i>
                    <span class="menu-title" data-i18n="nav.dash.main"><?= __('Slots') ?></span>
                </a>
            </li>

            <li class=" nav-item">
                <a href="reservation"><i class="la la-car"></i>
                    <span class="menu-title" data-i18n="nav.dash.main"><?= __('Reservation') ?></span>
                </a>
            </li>

            <li class=" nav-item">
                <a href="requests"><i class="la la-car"></i>
                    <span class="menu-title" data-i18n="nav.dash.main"><?= __('Requests') ?></span>
                    <span class="badge badge badge-info badge-pill float-right mr-2"><?= get_session('request_count', 0) ?></span>
                </a>
            </li>


            <?php
            if (EmpPermission::isManageRoles()){
            ?>
            <li class=" nav-item">
                <a href="roles"><i class="la la-user-secret"></i>
                    <span class="menu-title" data-i18n="nav.dash.main"><?= __('Manage Roles') ?></span>
                </a>
            </li>
            <?php }?>
        </ul>
    </div>
</div>