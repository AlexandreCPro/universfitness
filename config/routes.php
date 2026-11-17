<?php

// 1 controller = 1 model : chaque route appelle directement la méthode
// du controller concerné (pas de dispatch générique par ENTITY).

$router->get('/', fn() => HomeController::index());

$router->get('/connexion', fn() => ConnexionController::index());

// --- Adhérents (controller/AdherentController.php, modèle Adherent, vues adherent/*) ---
$router->get('/adherent',            fn() => AdherentController::read());
$router->get('/adherent/show',       fn() => AdherentController::read());
$router->get('/adherent/new',        fn() => AdherentController::create());
$router->post('/adherent/store',     fn() => AdherentController::create());
$router->get('/adherent/edit',       fn() => AdherentController::update());
$router->patch('/adherent/update',   fn() => AdherentController::update());
$router->delete('/adherent/destroy', fn() => AdherentController::delete());

// NB : AdminController (modèle Admin = staff "administrateur") et EmployeController
// existent déjà (classes prêtes), mais aucune vue n'a encore été faite pour eux
// (views/admin/* appartenait en réalité à Adherent, pas à Admin — dossier supprimé
// du merge pour ne pas avoir deux pages différentes qui prétendent gérer la même chose).
// Prochaine étape possible : créer views/staff/{index,new,edit,show,_form}.php puis
// router /administrateur/* vers AdminController, sur le même modèle que /adherent.

// --- Autocomplétion des communes (renvoie du JSON, utilisé par public/js/commune.js) ---
$router->get('/commune/recherche', fn() => CommuneController::recherche());
