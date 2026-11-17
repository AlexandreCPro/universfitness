<?php

// 1 controller = 1 model : chaque route appelle directement la méthode
// du controller concerné (pas de dispatch générique par ENTITY).

$router->get('/', fn() => HomeController::index());

// --- Connexion : un seul formulaire, la redirection dépend du rôle (admin / employé / adhérent) ---
$router->get('/connexion',     fn() => ConnexionController::index());
$router->post('/connexion',    fn() => ConnexionController::connecter());
$router->post('/deconnexion',  fn() => ConnexionController::deconnecter());

// --- Tableau de bord administrateur (StatsController, modèle Stats) ---
$router->get('/admin', fn() => StatsController::dashboard());

// --- Pages d'accueil des autres rôles (EspaceController, à compléter plus tard) ---
$router->get('/espace/employe',  fn() => EspaceController::employe());
$router->get('/espace/adherent', fn() => EspaceController::adherent());

// --- Adhérents (controller/AdherentController.php, modèle Adherent, vues adherent/*) ---
$router->get('/adherent',            fn() => AdherentController::read());
$router->get('/adherent/show',       fn() => AdherentController::read());
$router->get('/adherent/new',        fn() => AdherentController::create());
$router->post('/adherent/store',     fn() => AdherentController::create());
$router->get('/adherent/edit',       fn() => AdherentController::update());
$router->patch('/adherent/update',   fn() => AdherentController::update());
$router->delete('/adherent/destroy', fn() => AdherentController::delete());

// --- Autocomplétion des communes (renvoie du JSON, utilisé par public/js/commune.js) ---
$router->get('/commune/recherche', fn() => CommuneController::recherche());
