<?php

class ConnexionController
{
    // Affiche le formulaire (si on est déjà connecté, on renvoie vers son espace)
    public static function index(): void
    {
        $user = utilisateur();
        if ($user !== null) {
            redirect(accueilRole($user['role']));
        }
        include VIEWS . 'connexion.php';
    }

    // Vérifie identifiant + mot de passe dans les 3 tables et ouvre la session avec le bon rôle
    public static function connecter(): void
    {
        utilisateur(); // démarre la session si besoin

        // Protection contre les essais en boucle : 5 échecs => on attend 1 minute
        if (($_SESSION['bloque_jusqua'] ?? 0) > time()) {
            flash('error', 'Trop de tentatives. Réessaie dans ' . ($_SESSION['bloque_jusqua'] - time()) . ' secondes.');
            redirect('/connexion');
        }

        $login = mb_strtolower(trim($_POST['login'] ?? ''));
        $mdp   = (string)($_POST['mdp'] ?? '');

        // rôle => classe du modèle (chaque classe sait chercher dans sa propre table)
        $comptes = ['admin' => Admin::class, 'employe' => Employe::class, 'adherent' => Adherent::class];

        if ($login !== '' && $mdp !== '') {
            foreach ($comptes as $role => $classe) {
                $personne = $classe::getByLogin($login);
                if ($personne !== null && $personne->verifierMotDePasse($mdp)) {
                    session_regenerate_id(true); // nouvel identifiant de session après connexion
                    unset($_SESSION['echecs'], $_SESSION['bloque_jusqua']);
                    $_SESSION['user'] = [
                        'id'   => $personne->getIdPer(),
                        'role' => $role,
                        'nom'  => $personne->getNomComplet(),
                    ];
                    Adherent::expirerAbonnements(); // met à jour les statuts des abonnements dépassés
                    flash('success', 'Bienvenue ' . $personne->getPrenomPer() . ' !');

                    // Un visiteur avait cliqué sur « Choisir cette formule » avant de se connecter : on le ramène au paiement
                    $formule = (int)($_SESSION['formule_voulue'] ?? 0);
                    if ($role === 'adherent' && $formule > 0) {
                        redirect('/abonnement/choisir?formule=' . $formule);
                    }
                    unset($_SESSION['formule_voulue']);
                    redirect(accueilRole($role));
                }
            }
        }

        // On note la tentative ratée (identifiant tapé, jamais le mot de passe)
        Journal::ecrire('Échec de connexion', 'session', 'Identifiant tenté : ' . mb_substr($login, 0, 50), []);

        $_SESSION['echecs'] = ($_SESSION['echecs'] ?? 0) + 1;
        if ($_SESSION['echecs'] >= 5) {
            $_SESSION['bloque_jusqua'] = time() + 60;
            $_SESSION['echecs'] = 0;
        }

        // Même message pour "identifiant inconnu" et "mauvais mot de passe" (on ne révèle pas lequel)
        flash('error', 'Identifiant ou mot de passe incorrect.');
        flashOld(['login' => $login]);
        redirect('/connexion');
    }

    public static function deconnecter(): void
    {
        utilisateur(); // démarre la session si besoin
        Journal::ecrire('Déconnexion', 'session'); // avant de vider la session (sinon on ne saurait plus qui part)
        $_SESSION = [];               // on vide toute la session (utilisateur, jeton CSRF, formule choisie...)
        session_regenerate_id(true);
        flash('success', 'Tu es déconnecté.');
        redirect('/connexion');
    }
}
