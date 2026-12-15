<?php

/**
 * Formules d'abonnement (table type_abonnement) :
 *  - gestion des formules par l'administrateur : read / create / update / delete ;
 *  - souscription : choisir (page de paiement), souscrire (enregistre le paiement), recu.
 * Le paiement est SIMULÉ : aucun moyen de paiement réel, on enregistre seulement l'abonnement.
 */
class AbonnementController
{
    // ---------- Gestion des formules (administrateur) ----------

    public static function read(): void
    {
        exigerRole(['admin']);
        $items = TypeAbonnement::getAll();
        view('abonnement/index', compact('items'));
    }

    public static function create(): void
    {
        exigerRole(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            view('abonnement/new');
            return;
        }

        $errors = TypeAbonnement::errors($_POST);
        if ($errors) {
            refuser($errors, '/abonnement/new');
        }

        try {
            $item = TypeAbonnement::fromForm($_POST);
            $item->insert();
        } catch (PDOException $e) {
            refuser(["Impossible d'enregistrer : " . messageSql($e)], '/abonnement/new');
        }

        // On enchaîne sur la modification pour ajouter tout de suite les avantages de la formule
        flash('success', 'Formule créée : ' . $item->getLibelle() . '. Ajoute maintenant ses avantages.');
        redirect('/abonnement/edit?id=' . $item->getId());
    }

    public static function update(): void
    {
        exigerRole(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $item = TypeAbonnement::getById((int)($_GET['id'] ?? 0));
            if (!$item) {
                flash('error', 'Formule introuvable.');
                redirect('/abonnement');
            }
            view('abonnement/edit', compact('item'));
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if (!TypeAbonnement::getById($id)) {
            flash('error', 'Formule introuvable.');
            redirect('/abonnement');
        }

        $errors = TypeAbonnement::errors($_POST, $id);
        if ($errors) {
            refuser($errors, '/abonnement/edit?id=' . $id);
        }

        try {
            TypeAbonnement::fromForm($_POST, $id)->update();
        } catch (PDOException $e) {
            refuser(['Impossible de modifier : ' . messageSql($e)], '/abonnement/edit?id=' . $id);
        }

        flash('success', 'Formule modifiée.');
        redirect('/abonnement');
    }

    public static function delete(): void
    {
        exigerRole(['admin']);

        $item = TypeAbonnement::getById((int)($_POST['id'] ?? 0));
        if (!$item) {
            flash('error', 'Formule introuvable.');
            redirect('/abonnement');
        }

        // On ne supprime pas une formule qui a encore des adhérents (même expirés)
        $nb = $item->compterAdherents();
        if ($nb > 0) {
            flash('error', "Impossible de supprimer « " . $item->getLibelle() . " » : $nb adhérent(s) ont cette formule.");
            redirect('/abonnement');
        }

        try {
            $item->delete();
            flash('success', 'Formule supprimée.');
        } catch (PDOException $e) {
            flash('error', "Impossible de supprimer « " . $item->getLibelle() . " » : " . messageSql($e));
        }
        redirect('/abonnement');
    }

    // ---------- Souscription ----------

    /** Page de paiement (simulé) d'une formule : on y arrive avec le bouton « Choisir cette formule » de l'accueil. */
    public static function choisir(): void
    {
        $idFormule = (int)($_GET['formule'] ?? 0);
        $formule   = TypeAbonnement::getById($idFormule);
        if (!$formule) {
            flash('error', 'Formule introuvable.');
            redirect('/');
        }

        $user = utilisateur(); // démarre aussi la session

        // Visiteur : on garde la formule voulue, puis on l'envoie se connecter
        if ($user === null) {
            $_SESSION['formule_voulue'] = $idFormule;
            flash('info', 'Connecte-toi pour souscrire à la formule « ' . $formule->getLibelle() . " ». Pas encore de compte ? Demande-le à l'accueil de la salle.");
            redirect('/connexion');
        }

        if ($user['role'] !== 'adherent') {
            flash('error', "Seul un adhérent peut souscrire ici. Pour abonner quelqu'un, ouvre sa fiche adhérent.");
            redirect(accueilRole($user['role']));
        }

        unset($_SESSION['formule_voulue']);

        $adh = Adherent::getById((int)$user['id']);
        view('abonnement/choisir', [
            'formule'    => $formule,
            'adh'        => $adh,
            'nouvelleFin' => $adh->prochaineFin(),
            'erreurs'    => $adh->erreursSouscription($idFormule),
        ]);
    }

    /**
     * Enregistre le paiement. Deux cas :
     *  - un adhérent paie pour LUI : son numéro vient de la SESSION (jamais du formulaire, sinon il pourrait payer à la place d'un autre) ;
     *  - le personnel (admin / employé) encaisse pour l'adhérent dont la fiche est ouverte.
     */
    public static function souscrire(): void
    {
        exigerRole(['admin', 'employe', 'adherent']);

        $user    = utilisateur();
        $idType  = (int)($_POST['idTypeAbo'] ?? 0);
        $estAdh  = $user['role'] === 'adherent';
        $idAdh   = $estAdh ? (int)$user['id'] : (int)($_POST['idAdh'] ?? 0);
        $retour  = $estAdh ? '/abonnement/choisir?formule=' . $idType : '/adherent/show?id=' . $idAdh;

        $adh = Adherent::getById($idAdh);
        if (!$adh) {
            flash('error', 'Adhérent introuvable.');
            redirect(accueilRole($user['role']));
        }

        // Le prix n'est JAMAIS lu dans le formulaire : il vient de la base (via la formule)
        $erreurs = $adh->erreursSouscription($idType);
        if ($erreurs) {
            refuser($erreurs, $retour);
        }

        try {
            $adh->souscrire($idType);
        } catch (PDOException $e) {
            refuser(["Impossible d'enregistrer l'abonnement : " . messageSql($e)], $retour);
        }

        if ($estAdh) {
            flash('success', 'Paiement accepté (simulation). Ton abonnement est actif !');
            redirect('/abonnement/recu');
        }

        flash('success', 'Abonnement de ' . $adh->getNomComplet() . ' prolongé jusqu\'au ' . Adherent::sqlVersFr($adh->getDateFinAdh()) . '.');
        redirect('/adherent/show?id=' . $idAdh);
    }

    /** Reçu de paiement (simulé) de l'adhérent connecté, imprimable. */
    public static function recu(): void
    {
        exigerRole(['adherent']);

        $adh     = Adherent::getById((int)utilisateur()['id']);
        $formule = TypeAbonnement::getById($adh->getIdTypeAbo());
        if (!$formule) {
            flash('error', "Aucun abonnement à afficher.");
            redirect('/espace/adherent');
        }
        view('abonnement/recu', compact('adh', 'formule'));
    }
}
