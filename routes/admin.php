<?php
if(!isset($router)) $router = new Router(new Request);

$router->post('/notfound', function () {
    include  View('/index','notfound',true);
});

$router->get('/admin', function () {
    include  View('/dashboard/index','admin');
});

$router->get('/admin/login', function () {
    include  View('/account/index','admin');
});

$router->get('/admin/logout', function () {
    include  View('/account/logout','admin');
});

$router->post('/admin/login', function () {
    include  View('/account/login','admin');
});



$router->get('/admin/dashboard', function () {
    include  View('/dashboard/index','admin');
});


$router->get('/admin/employees', function () {
    include  View('/employees/index','admin');
});

$router->get('/admin/profile', function () {
    include  View('/employees/profile','admin');
});


$router->get('/admin/add_employee', function () {
    include  View('/employees/add','admin');
});

$router->get('/admin/edit_profile', function () {
    include  View('/employees/edit_profile','admin');
});

$router->post('/admin/add_employee', function () {
    include  View('/employees/operations','admin');
});

$router->post('/admin/post_employee', function () {
    include  View('/employees/operations','admin');
});

// students
$router->get('/admin/students', function () {
    include  View('/students/index','admin');
});

$router->post('/admin/post_student', function () {
    include  View('/students/operations','admin');
});

// roles
$router->get('/admin/roles', function () {
    if (EmpPermission::isManageRoles()) {
        include View('/roles/index', 'admin');
    }else{
        include View('/permission', 'admin');
    }
});

$router->post('/admin/post_role', function () {
    if (EmpPermission::isManageRoles()) {
        include  View('/roles/operations','admin');
    }else{
        include View('/permission', 'admin');
    }
});

// parkings
$router->get('/admin/parkings', function () {
    include  View('/parkings/index','admin');
});

$router->post('/admin/add_parking', function () {
    include  View('/parkings/operations','admin');
});

$router->post('/admin/delete_parking', function () {
    include  View('/parkings/operations','admin');
});

// slots
$router->get('/admin/slots', function () {
    include  View('/slots/index','admin');
});

$router->post('/admin/add_slot', function () {
    include  View('/slots/operations','admin');
});

$router->post('/admin/delete_slot', function () {
    include  View('/slots/operations','admin');
});

// requests
$router->get('/admin/reservation', function () {
    include  View('/reservation/index','admin');
});

$router->get('/admin/requests', function () {
    include  View('/reservation/requests','admin');
});

$router->post('/admin/post_request', function () {
    include  View('/reservation/operations','admin');
});

// permissions
$router->get('/admin/manage_permissions', function () {
    include  View('/permissions/index','admin');
});

$router->post('/admin/permission', function () {
    include  View('/permissions/operations','admin');
});