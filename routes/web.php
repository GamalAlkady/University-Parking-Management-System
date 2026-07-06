<?php
if(!isset($router)) $router = new Router(new Request);
$router->get('/', function () {
    include  View('index','home',true);
});

$router->get('/home', function () {
    include  View('index','home',true);
});

$router->get('/notfound', function () {
    include  View('index','notfound',true);
});

$router->get('/logout', function () {
    include  View('/account/logout','home');
});

$router->get('/login', function () {
    include  View('/account/index','home');
});

$router->get('/register', function () {
    include  View('/account/register','home',true);
});

$router->post('/register', function () {
    include  View('/account/register','home',true);
});

$router->post('/login', function () {
    include  View('/account/login','home');
});

$router->post('/post_request', function () {
    include  View('/reservation/operations','home');
});

$router->post('/home/post_request', function () {
    include  View('/reservation/operations','home');
});

$router->get('/profile', function () {
    include  View('/profile/index','home');
});

$router->post('/edit_profile', function () {
    include  View('/profile/operations','home');
});