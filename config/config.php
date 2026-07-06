<?php

if(!defined('DS')) {
    define('DS', DIRECTORY_SEPARATOR);
}


defined('BASEPATH')       ? null : define('BASEPATH','/UB_Parking');
defined('ROOTPATH')       ? null : define('ROOTPATH',$_SERVER['DOCUMENT_ROOT'].BASEPATH);

define('ADMIN_PATH', ROOTPATH.'/views/admin' . DS);
define('User_PATH', 'views/user' . DS);

define('APP_PATH', realpath(dirname(__FILE__)) . DS . '..');
define('VIEWS_PATH', APP_PATH . DS . 'views' . DS);

// Database Credentials
defined('DATABASE_HOST_NAME')       ? null : define ('DATABASE_HOST_NAME', 'localhost');
defined('DATABASE_USER_NAME')       ? null : define ('DATABASE_USER_NAME', 'root');
defined('DATABASE_PASSWORD')        ? null : define ('DATABASE_PASSWORD', '');
defined('DATABASE_DB_NAME')         ? null : define ('DATABASE_DB_NAME', 'inet_vehicleparking');
defined('DATABASE_PORT_NUMBER')     ? null : define ('DATABASE_PORT_NUMBER', 3306);
defined('DATABASE_CONN_DRIVER')     ? null : define ('DATABASE_CONN_DRIVER', 1);


// define the path to our uploaded files
defined('UPLOAD_PATH')     ? null : define ('UPLOAD_PATH', 'uploads'.DS);
defined('UPLOAD_PATH_EMP')     ? null : define ('UPLOAD_PATH_EMP', UPLOAD_PATH . 'emps/');
defined('UPLOAD_PATH_Parking')     ? null : define ('UPLOAD_PATH_Parking', UPLOAD_PATH . 'parkings/');
defined('UPLOAD_PATH_Slot')     ? null : define ('UPLOAD_PATH_Slot', UPLOAD_PATH . 'slots/');
defined('UPLOAD_PATH_STUDENT')     ? null : define ('UPLOAD_PATH_STUDENT', UPLOAD_PATH . 'students/');
defined('UPLOAD_PATH_VEHICLE')     ? null : define ('UPLOAD_PATH_VEHICLE', UPLOAD_PATH . 'vehicles/');
