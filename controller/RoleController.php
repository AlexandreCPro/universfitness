<?php

class RoleController
{
    public static function read(): void
    {
        exigerRole(['admin']);
        $items = RoleStaff::getAll();
        view('role/index', compact('items'));
    }

    public static function create(): void
    {
        exigerRole(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            view('role/new', ['activites' => Activite::getAll()]);
            return;
        }

        $errors = RoleStaff::errors($_POST);
        if ($errors) {
            refuser($errors, '/role/new');
        }

        try {
            $item = RoleStaff::fromForm($_POST);
            $item->insert();
        } catch (PDOException $e) {
            refuser(["Impossible d'enregistrer : " . messageSql($e)], '/role/new');
        }

        flash('success', 'Rôle ajouté : ' . $item->getLibelle() . '.');
        redirect('/role');
    }

    public static function update(): void
    {
        exigerRole(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $item = RoleStaff::getById((int)($_GET['id'] ?? 0));
            if (!$item) {
                flash('error', 'Rôle introuvable.');
                redirect('/role');
            }
            view('role/edit', ['item' => $item, 'activites' => Activite::getAll()]);
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if (!RoleStaff::getById($id)) {
            flash('error', 'Rôle introuvable.');
            redirect('/role');
        }

        $errors = RoleStaff::errors($_POST, $id);
        if ($errors) {
            refuser($errors, '/role/edit?id=' . $id);
        }

        try {
            RoleStaff::fromForm($_POST, $id)->update();
        } catch (PDOException $e) {
            refuser(['Impossible de modifier : ' . messageSql($e)], '/role/edit?id=' . $id);
        }

        flash('success', 'Rôle modifié.');
        redirect('/role');
    }

    public static function delete(): void
    {
        exigerRole(['admin']);

        $item = RoleStaff::getById((int)($_POST['id'] ?? 0));
        if (!$item) {
            flash('error', 'Rôle introuvable.');
            redirect('/role');
        }

        try {
            $item->delete();
            flash('success', 'Rôle supprimé.');
        } catch (PDOException $e) {
            flash('error', 'Impossible de supprimer « ' . $item->getLibelle() . ' » : ce rôle est encore attribué à des utilisateurs.');
        }
        redirect('/role');
    }
}
