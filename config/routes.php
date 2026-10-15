<?php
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

// Autocomplétion des communes (renvoie du JSON)
$router->get(new Route('/commune/recherche', 'rechercheCommune'));

$router->get(new Route('/404', 'notFound'));
