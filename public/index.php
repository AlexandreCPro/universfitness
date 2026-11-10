<?php

define('ROOT', dirname(__FILE__, 2));
<<<<<<< HEAD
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
=======

include ROOT . '/config/bootstrap.php';
include CORE . 'functions.php';
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2

$router->run($_SERVER['PATH_INFO'] ?? '/');
