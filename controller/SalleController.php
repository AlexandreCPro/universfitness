<?php

class SalleController
{
    public static function read(): void
    {
        exigerRole(['admin', 'employe']);

        if (isset($_GET['id'])) {
            $item = Salle::getById((int)$_GET['id']);
            if (!$item) {
                flash('error', 'Salle introuvable.');
                redirect('/salle');
            }
            $materiel    = Salle::getMateriel($item->getId());
            $equipements = Salle::getEquipements($item->getId());
            view('salle/show', compact('item', 'materiel', 'equipements'));
        } else {
            $items = Salle::getAll();
            view('salle/index', compact('items'));
        }
    }

    public static function create(): void
    {
        exigerRole(['admin', 'employe']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $etats = Salle::getEtats();
            view('salle/new', compact('etats'));
            return;
        }

        $errors = Salle::errors($_POST);
        if ($errors) {
            refuser($errors, '/salle/new');
        }

        try {
            $item = Salle::fromForm($_POST);
            $item->insert();
        } catch (PDOException $e) {
            refuser(["Impossible d'enregistrer : " . messageSql($e)], '/salle/new');
        }

        flash('success', 'Salle ajoutée : ' . $item->getNom() . '.');
        redirect('/salle');
    }

    public static function update(): void
    {
        exigerRole(['admin', 'employe']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $item = Salle::getById((int)($_GET['id'] ?? 0));
            if (!$item) {
                flash('error', 'Salle introuvable.');
                redirect('/salle');
            }
            $etats = Salle::getEtats();
            view('salle/edit', compact('item', 'etats'));
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if (!Salle::getById($id)) {
            flash('error', 'Salle introuvable.');
            redirect('/salle');
        }

        $errors = Salle::errors($_POST, $id);
        if ($errors) {
            refuser($errors, '/salle/edit?id=' . $id);
        }

        try {
            Salle::fromForm($_POST, $id)->update();
        } catch (PDOException $e) {
            refuser(['Impossible de modifier : ' . messageSql($e)], '/salle/edit?id=' . $id);
        }

        flash('success', 'Salle modifiée.');
        redirect('/salle');
    }

    public static function delete(): void
    {
        exigerRole(['admin', 'employe']);

        $item = Salle::getById((int)($_POST['id'] ?? 0));
        if (!$item) {
            flash('error', 'Salle introuvable.');
            redirect('/salle');
        }

        try {
            $item->delete();
            flash('success', 'Salle supprimée.');
        } catch (PDOException $e) {
            flash('error', "Impossible de supprimer « " . $item->getNom() . " » : elle contient du matériel ou des créneaux.");
        }
        redirect('/salle');
    }
}
