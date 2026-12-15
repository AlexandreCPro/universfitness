<?php

/**
 * Trait commun aux 4 contrôleurs des listes de référence du matériel (marque, modèle, catégorie, état).
 * Le code des 4 pages est identique : on l'écrit une fois ici. Chaque contrôleur indique seulement
 * son modèle (MODELE), son adresse (URL) et le titre de sa page (TITRE).
 */
trait GestionReferentiel
{
    // Liste + formulaire d'ajout sur la même page
    public static function read(): void
    {
        exigerRole(['admin', 'employe']);
        $modele = static::MODELE;
        view('referentiel/index', ['items' => $modele::getAll(), 'url' => static::URL, 'titre' => static::TITRE, 'nom' => $modele::NOM]);
    }

    public static function create(): void
    {
        exigerRole(['admin', 'employe']);
        $modele = static::MODELE;

        $errors = $modele::errors($_POST);
        if ($errors) {
            refuser($errors, static::URL);
        }

        try {
            $item = $modele::fromForm($_POST);
            $item->insert();
        } catch (PDOException $e) {
            refuser(["Impossible d'enregistrer : " . messageSql($e)], static::URL);
        }

        flash('success', 'Enregistré : « ' . $item->getLibelle() . ' ».');
        redirect(static::URL);
    }

    public static function update(): void
    {
        exigerRole(['admin', 'employe']);
        $modele = static::MODELE;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $item = $modele::getById((int)($_GET['id'] ?? 0));
            if (!$item || $item->estProtege()) {
                flash('error', $item ? 'Cet élément est utilisé par le programme : il ne peut pas être modifié.' : 'Élément introuvable.');
                redirect(static::URL);
            }
            view('referentiel/edit', ['item' => $item, 'url' => static::URL, 'titre' => static::TITRE, 'nom' => $modele::NOM]);
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if (!$modele::getById($id)) {
            flash('error', 'Élément introuvable.');
            redirect(static::URL);
        }

        $errors = $modele::errors($_POST, $id);
        if ($errors) {
            refuser($errors, static::URL . '/edit?id=' . $id);
        }

        try {
            $modele::fromForm($_POST, $id)->update();
        } catch (PDOException $e) {
            refuser(['Impossible de modifier : ' . messageSql($e)], static::URL . '/edit?id=' . $id);
        }

        flash('success', 'Modifié.');
        redirect(static::URL);
    }

    public static function delete(): void
    {
        exigerRole(['admin', 'employe']);
        $modele = static::MODELE;

        $item = $modele::getById((int)($_POST['id'] ?? 0));
        if (!$item) {
            flash('error', 'Élément introuvable.');
            redirect(static::URL);
        }
        if ($item->estProtege()) {
            flash('error', 'Cet élément est utilisé par le programme : il ne peut pas être supprimé.');
            redirect(static::URL);
        }
        if ($item->getNbMateriel() > 0) {
            flash('error', 'Impossible de supprimer « ' . $item->getLibelle() . ' » : ' . $item->getNbMateriel() . ' équipement(s) l\'utilisent encore.');
            redirect(static::URL);
        }

        try {
            $item->delete();
            flash('success', 'Supprimé : « ' . $item->getLibelle() . ' ».');
        } catch (PDOException $e) {
            flash('error', 'Impossible de supprimer : ' . messageSql($e));
        }
        redirect(static::URL);
    }
}
