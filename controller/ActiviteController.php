<?php

class ActiviteController
{
    // Liste courte : la salle se choisit dans une liste déroulante
    private static function listes(): array
    {
        return ['salles' => array_map(fn(Salle $s) => ['id' => $s->getId(), 'libelle' => $s->getNom() . ' (' . $s->getCapacite() . ' pl.)'], Salle::getAll())];
    }

    public static function read(): void
    {
        exigerRole(['admin', 'employe']);
        $items = Activite::getAll();
        view('activite/index', compact('items'));
    }

    public static function create(): void
    {
        exigerRole(['admin', 'employe']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            view('activite/new', self::listes());
            return;
        }

        $errors = Activite::errors($_POST);
        if ($errors) {
            refuser($errors, '/activite/new');
        }

        try {
            $item = Activite::fromForm($_POST);
            $item->insert();
        } catch (PDOException $e) {
            refuser(["Impossible d'enregistrer : " . messageSql($e)], '/activite/new');
        }

        flash('success', 'Activité ajoutée : ' . $item->getNom() . '.');
        redirect('/activite');
    }

    public static function update(): void
    {
        exigerRole(['admin', 'employe']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $item = Activite::getById((int)($_GET['id'] ?? 0));
            if (!$item) {
                flash('error', 'Activité introuvable.');
                redirect('/activite');
            }
            view('activite/edit', compact('item') + self::listes());
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if (!Activite::getById($id)) {
            flash('error', 'Activité introuvable.');
            redirect('/activite');
        }

        $errors = Activite::errors($_POST, $id);
        if ($errors) {
            refuser($errors, '/activite/edit?id=' . $id);
        }

        try {
            Activite::fromForm($_POST, $id)->update();
        } catch (PDOException $e) {
            refuser(['Impossible de modifier : ' . messageSql($e)], '/activite/edit?id=' . $id);
        }

        flash('success', 'Activité modifiée.');
        redirect('/activite');
    }

    public static function delete(): void
    {
        exigerRole(['admin', 'employe']);

        $item = Activite::getById((int)($_POST['id'] ?? 0));
        if (!$item) {
            flash('error', 'Activité introuvable.');
            redirect('/activite');
        }

        try {
            $item->delete();
            flash('success', 'Activité supprimée.');
        } catch (PDOException $e) {
            flash('error', "Impossible de supprimer « " . $item->getNom() . " » : elle est encore utilisée (réservations, créneaux...).");
        }
        redirect('/activite');
    }
}
