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

// --- Espace employé et espace adhérent (EspaceController) ---
$router->get('/espace/employe',  fn() => StatsController::employe());   // tableau de bord de l'employé
$router->get('/espace/adherent', fn() => EspaceController::adherent());
$router->get('/espace/planning',     fn() => EspaceController::planning());
$router->get('/espace/reservations', fn() => EspaceController::reservations());
$router->get('/espace/activites',    fn() => EspaceController::activites());
$router->get('/espace/abonnement',   fn() => EspaceController::abonnement());
$router->get('/espace/profil',        fn() => EspaceController::profil());
$router->patch('/espace/profil',      fn() => EspaceController::modifierProfil());
$router->patch('/espace/profil/mdp',  fn() => EspaceController::modifierMotDePasse());
$router->post('/espace/reserver',    fn() => EspaceController::reserver());
$router->patch('/espace/annuler',    fn() => EspaceController::annuler());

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
$router->get('/materiel/recherche',  fn() => MaterielController::recherche());
$router->get('/materiel',            fn() => MaterielController::read());
$router->get('/materiel/show',       fn() => MaterielController::read());
$router->get('/materiel/new',        fn() => MaterielController::create());
$router->post('/materiel/store',     fn() => MaterielController::create());
$router->get('/materiel/edit',       fn() => MaterielController::update());
$router->patch('/materiel/update',   fn() => MaterielController::update());
$router->delete('/materiel/destroy', fn() => MaterielController::delete());

// --- Journal d'activité (lecture seule) et droits / paramètres : administrateur ---
$router->get('/journal',            fn() => JournalController::read());
$router->get('/parametre',          fn() => ParametreController::read());
$router->patch('/parametre/update', fn() => ParametreController::update());

// --- Maintenance du matériel (pas de suppression : on garde l'historique) ---
$router->get('/maintenance',          fn() => MaintenanceController::read());
$router->get('/maintenance/new',      fn() => MaintenanceController::create());
$router->post('/maintenance/store',   fn() => MaintenanceController::create());
$router->get('/maintenance/edit',     fn() => MaintenanceController::update());
$router->patch('/maintenance/update', fn() => MaintenanceController::update());

// --- Listes de référence du matériel : marques, modèles, catégories, états ---
// Les 4 pages sont identiques (trait GestionReferentiel) : une boucle suffit pour déclarer leurs routes.
foreach (['marque' => MarqueController::class, 'modele' => ModeleController::class, 'categorie' => CategorieController::class, 'etatmat' => EtatMaterielController::class] as $chemin => $controleur) {
    $router->get("/$chemin",            fn() => $controleur::read());
    $router->post("/$chemin/store",     fn() => $controleur::create());
    $router->get("/$chemin/edit",       fn() => $controleur::update());
    $router->patch("/$chemin/update",   fn() => $controleur::update());
    $router->delete("/$chemin/destroy", fn() => $controleur::delete());
}

// --- Réservations (ReservationController, modèle Reservation : tables reservation + prevoit + creneau) ---
$router->get('/reservation',            fn() => ReservationController::read());
$router->get('/reservation/new',        fn() => ReservationController::create());
$router->post('/reservation/store',     fn() => ReservationController::create());
$router->get('/reservation/edit',       fn() => ReservationController::update());
$router->patch('/reservation/update',   fn() => ReservationController::update());
$router->delete('/reservation/destroy', fn() => ReservationController::delete());

// --- Planning des créneaux (modèle Creneau) : l'employé peut créer ou supprimer un créneau seul ---
$router->get('/creneau',            fn() => CreneauController::read());
$router->get('/creneau/new',        fn() => CreneauController::create());
$router->post('/creneau/store',     fn() => CreneauController::create());
$router->delete('/creneau/destroy', fn() => CreneauController::delete());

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

// --- Abonnements : formules (admin) + souscription / paiement simulé (AbonnementController, modèle TypeAbonnement) ---
$router->get('/abonnement',             fn() => AbonnementController::read());
$router->get('/abonnement/new',         fn() => AbonnementController::create());
$router->post('/abonnement/store',      fn() => AbonnementController::create());
$router->get('/abonnement/edit',        fn() => AbonnementController::update());
$router->patch('/abonnement/update',    fn() => AbonnementController::update());
$router->delete('/abonnement/destroy',  fn() => AbonnementController::delete());
$router->get('/abonnement/choisir',     fn() => AbonnementController::choisir());
$router->post('/abonnement/souscrire',  fn() => AbonnementController::souscrire());
$router->get('/abonnement/recu',        fn() => AbonnementController::recu());

// --- Avantages d'une formule (OffreController, modèle Offre) ---
$router->post('/offre/store',    fn() => OffreController::create());
$router->delete('/offre/destroy', fn() => OffreController::delete());
