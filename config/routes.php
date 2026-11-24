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
$router->get('/adherent/recherche',   fn() => AdherentController::recherche());
$router->get('/adherent/show',       fn() => AdherentController::read());
$router->get('/adherent/new',        fn() => AdherentController::create());
$router->post('/adherent/store',     fn() => AdherentController::create());
$router->get('/adherent/edit',       fn() => AdherentController::update());
$router->patch('/adherent/update',   fn() => AdherentController::update());
$router->delete('/adherent/destroy', fn() => AdherentController::delete());

// --- Autocomplétion des communes (renvoie du JSON, utilisé par public/js/autocomplete.js) ---
$router->get('/commune/recherche', fn() => CommuneController::recherche());

// --- Activités (ActiviteController, modèle Activite, vues activite/*) ---
$router->get('/activite',            fn() => ActiviteController::read());
$router->get('/activite/new',        fn() => ActiviteController::create());
$router->post('/activite/store',     fn() => ActiviteController::create());
$router->get('/activite/edit',       fn() => ActiviteController::update());
$router->patch('/activite/update',   fn() => ActiviteController::update());
$router->delete('/activite/destroy', fn() => ActiviteController::delete());

// --- Salles (SalleController, modèle Salle, vues salle/*) ---
$router->get('/salle',            fn() => SalleController::read());
$router->get('/salle/show',       fn() => SalleController::read());
$router->get('/salle/new',        fn() => SalleController::create());
$router->post('/salle/store',     fn() => SalleController::create());
$router->get('/salle/edit',       fn() => SalleController::update());
$router->patch('/salle/update',   fn() => SalleController::update());
$router->delete('/salle/destroy', fn() => SalleController::delete());

// --- Matériel (MaterielController, modèle Materiel) ---
$router->get('/materiel',            fn() => MaterielController::read());
$router->get('/materiel/show',       fn() => MaterielController::read());
$router->get('/materiel/new',        fn() => MaterielController::create());
$router->post('/materiel/store',     fn() => MaterielController::create());
$router->get('/materiel/edit',       fn() => MaterielController::update());
$router->patch('/materiel/update',   fn() => MaterielController::update());
$router->delete('/materiel/destroy', fn() => MaterielController::delete());

// --- Réservations (ReservationController, modèle Reservation : tables reservation + prevoit + creneau) ---
$router->get('/reservation',            fn() => ReservationController::read());
$router->get('/reservation/new',        fn() => ReservationController::create());
$router->post('/reservation/store',     fn() => ReservationController::create());
$router->get('/reservation/edit',       fn() => ReservationController::update());
$router->patch('/reservation/update',   fn() => ReservationController::update());
$router->delete('/reservation/destroy', fn() => ReservationController::delete());

// --- Planning des créneaux (lecture seule, modèle Creneau) ---
$router->get('/creneau', fn() => CreneauController::read());

// --- Utilisateurs & rôles : réservé aux administrateurs ---
$router->get('/employe',            fn() => EmployeController::read());
$router->get('/employe/new',        fn() => EmployeController::create());
$router->post('/employe/store',     fn() => EmployeController::create());
$router->get('/employe/edit',       fn() => EmployeController::update());
$router->patch('/employe/update',   fn() => EmployeController::update());
$router->delete('/employe/destroy', fn() => EmployeController::delete());

$router->get('/administrateur',            fn() => AdminController::read());
$router->get('/administrateur/new',        fn() => AdminController::create());
$router->post('/administrateur/store',     fn() => AdminController::create());
$router->get('/administrateur/edit',       fn() => AdminController::update());
$router->patch('/administrateur/update',   fn() => AdminController::update());
$router->delete('/administrateur/destroy', fn() => AdminController::delete());

$router->get('/role',            fn() => RoleController::read());
$router->get('/role/new',        fn() => RoleController::create());
$router->post('/role/store',     fn() => RoleController::create());
$router->get('/role/edit',       fn() => RoleController::update());
$router->patch('/role/update',   fn() => RoleController::update());
$router->delete('/role/destroy', fn() => RoleController::delete());
