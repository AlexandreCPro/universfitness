<?php
<<<<<<< HEAD

$router->get('/',                 fn() => HomeController::index());
$router->get('/connexion',        fn() => ConnexionController::index());
$router->get('/admin',            fn() => AdherentController::read());
$router->get('/admin/show',       fn() => AdherentController::read());
$router->get('/admin/new',        fn() => AdherentController::create());
$router->post('/admin/store',     fn() => AdherentController::create());
$router->get('/admin/edit',       fn() => AdherentController::update());
$router->patch('/admin/update',   fn() => AdherentController::update());
$router->delete('/admin/destroy', fn() => AdherentController::delete());

$router->get('/commune/recherche', fn() => CommuneController::recherche());
=======
include CORE . 'Router/Route.php';

// Entités gérées par le CRUD générique (une entité = models/X.php + views/x/)
$entities = ['adherent'];

foreach ($entities as $e) {
    $router->get(new Route("/$e",            'read'));
    $router->get(new Route("/$e/show",       'read'));
    $router->get(new Route("/$e/new",        'create'));
    $router->post(new Route("/$e/store",     'create'));
    $router->get(new Route("/$e/edit",       'update'));
    $router->patch(new Route("/$e/update",   'update'));
    $router->delete(new Route("/$e/destroy", 'delete'));
}

$router->get(new Route('/404', 'notFound'));
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
