<?php

define('DIR_ROOT', './');
define('DIR_CORE', DIR_ROOT . 'core/');

session_start();

include(DIR_CORE . 'constants.php');
include(DIR_CORE . 'functions_common.php');
include(DIR_ROOT . 'config.php');


$_db = mysqli_connect($_config['db_hostname'], $_config['db_username'], $_config['db_password'], $_config['db_name']);

$_action = $_GET['action'] ?? '';
$_module = $_GET['module'] ?? 'home';
$_output = [
    'messages' => [],
    'errors' => [],
    'breadcrumbs' => [],
    'view_name' => ''
];

if (isset($_SESSION['flash_messages'])) {

    $_output['messages'] = $_SESSION['flash_messages']['messages'];
    $_output['errors'] = $_SESSION['flash_messages']['errors'];

    unset($_SESSION['flash_messages']);
}

$_user = null;

$module_name = sprintf("%s%s%s.php", 
                        DIR_MODULES,
                        PREFIX_MODULES,
                        $_module    
                            );

if (file_exists($module_name)) {
    include($module_name); 
} else {
    include(DIR_MODULES . PREFIX_MODULES . 'error404.php');
}

include(DIR_VIEWS . 'page-header.php');
include(DIR_VIEWS . 'page-nav.php');
include(DIR_VIEWS . 'page-body.php');
include($_output['view_name']);
include(DIR_VIEWS . 'page-footer.php');


mysqli_close($_db);
session_write_close();

?>