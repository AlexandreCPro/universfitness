<?php

$router->get('/',                 fn() => HomeController::index());
$router->get('/connexion',        fn() => ConnexionController::index());
$router->post('/connexion',       fn() => ConnexionController::connecter());
$router->get('/deconnexion',      fn() => ConnexionController::deconnecter());
$router->get('/admin',            fn() => AdherentController::read());
$router->get('/admin/show',       fn() => AdherentController::read());
$router->get('/admin/new',        fn() => AdherentController::create());
$router->post('/admin/store',     fn() => AdherentController::create());
$router->get('/admin/edit',       fn() => AdherentController::update());
$router->patch('/admin/update',   fn() => AdherentController::update());
$router->delete('/admin/destroy', fn() => AdherentController::delete());

$router->get('/commune/recherche', fn() => CommuneController::recherche());
