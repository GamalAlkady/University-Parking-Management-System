<?php
session_start();

require_once 'config/config.php';
require_once 'vendor' . DS . 'autoload.php';
require_once 'database/DBS.php';
require_once 'helpers/helper.php';
require_once 'helpers/fields_helper.php';
require_once 'helpers/admin_helper.php';
require_once 'helpers/home_helper.php';
$GLOBALS['lang']=require_once './lang/lang_en.php';

include_once 'routes/Request.php';
include_once 'routes/Router.php';

spl_autoload_register('load_model');

require_once 'routes/admin.php';
require_once 'routes/web.php';
die();
?>