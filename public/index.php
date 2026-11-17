<?php

session_start();

define('ROOT', dirname(__FILE__, 2));
define('BASE', str_replace('/public/index.php', '', $_SERVER['SCRIPT_NAME']));
define('VIEWS', ROOT . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR);
define('CORE',  ROOT . DIRECTORY_SEPARATOR . 'core'  . DIRECTORY_SEPARATOR);
define('MODELS', ROOT . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR);

include MODELS . 'index.php';
include ROOT . '/controller/index.php';
include CORE . 'functions.php';
include CORE . 'Router.php';

$router = new Router;
include ROOT . '/config/routes.php';

$router->run($_SERVER['PATH_INFO'] ?? '/');
