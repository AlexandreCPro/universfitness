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

    // Vérifie email + mot de passe dans les 3 tables et ouvre la session avec le bon rôle
    public static function connecter(): void
    {
        $email = trim($_POST['email'] ?? '');
        $mdp   = (string)($_POST['mdp'] ?? '');

        // rôle => classe du modèle (chaque classe sait chercher dans sa propre table)
        $comptes = ['admin' => Admin::class, 'employe' => Employe::class, 'adherent' => Adherent::class];

        if ($email !== '' && $mdp !== '') {
            foreach ($comptes as $role => $classe) {
                $personne = $classe::getByEmail($email);
                if ($personne !== null && $personne->verifierMotDePasse($mdp)) {
                    session_regenerate_id(true); // nouvel identifiant de session après connexion
                    $_SESSION['user'] = [
                        'id'   => $personne->getIdPer(),
                        'role' => $role,
                        'nom'  => $personne->getNomComplet(),
                    ];
                    flash('success', 'Bienvenue ' . $personne->getPrenomPer() . ' !');
                    redirect(accueilRole($role));
                }
            }
        }

        // Même message pour "email inconnu" et "mauvais mot de passe" (on ne révèle pas lequel)
        flash('error', 'Email ou mot de passe incorrect.');
        flashOld(['email' => $email]);
        redirect('/connexion');
    }

    public static function deconnecter(): void
    {
        utilisateur(); // démarre la session si besoin
        unset($_SESSION['user']);
        session_regenerate_id(true);
        flash('success', 'Tu es déconnecté.');
        redirect('/connexion');
    }
}
