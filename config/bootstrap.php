<?php

define('BASE', str_replace('/public/index.php', '', $_SERVER['SCRIPT_NAME']));

define('VIEWS', ROOT . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR);
define('CORE', ROOT . DIRECTORY_SEPARATOR . 'core' . DIRECTORY_SEPARATOR);
define('MODELS', ROOT . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR);

// Chargement automatique : "new Adherent()" charge models/Adherent.php tout seul
spl_autoload_register(function (string $class): void {
    $file = MODELS . $class . '.php';
    if (is_file($file)) {
        include_once $file;
    }
});

include CORE . 'Router.php';
include ROOT . '/controller/index.php';

$router = new Router;

include ROOT . '/config/routes.php';
