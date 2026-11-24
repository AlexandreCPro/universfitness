<?php

class EmployeController
{
    public static function read(): void
    {
        exigerRole(['admin']);

        if (isset($_GET['id'])) {
            $item = Employe::getById((int)$_GET['id']);
            if (!$item) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/employe');
            }
            view('employe/show', compact('item'));
        } else {
            $items = Employe::getAll();
            $libellesRoles = array_column(RoleStaff::getAllLibelles(), 'Libelle_Staff', 'Id_RoleStaff');
            view('employe/index', compact('items', 'libellesRoles'));
        }
    }

    public static function create(): void
    {
        exigerRole(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            view('employe/new', ['roles' => RoleStaff::getAllLibelles()]);
            return;
        }

        $errors = Employe::errors($_POST);
        if ($errors) {
            refuser($errors, '/employe/new');
        }

        try {
            $item = Employe::fromForm($_POST);
            $item->insert();
        } catch (PDOException $e) {
            refuser(["Impossible d'enregistrer : " . messageSql($e)], '/employe/new');
        }

        flash('success', 'Employé ajouté : ' . $item->getNomComplet() . '. Identifiant de connexion : ' . $item->getLoginPer() . '.');
        redirect('/employe');
    }

    public static function update(): void
    {
        exigerRole(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $item = Employe::getById((int)($_GET['id'] ?? 0));
            if (!$item) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/employe');
            }
            view('employe/edit', ['item' => $item, 'roles' => RoleStaff::getAllLibelles()]);
        } else {
            $id = (int)($_POST['id'] ?? 0);
            if (!Employe::getById($id)) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/employe');
            }

            $errors = Employe::errors($_POST, $id);
            if ($errors) {
                refuser($errors, "/employe/edit?id=$id");
            }

            try {
                $item = Employe::fromForm($_POST, $id);
                $item->update();
            } catch (PDOException $e) {
                refuser(["Impossible de modifier : " . messageSql($e)], "/employe/edit?id=$id");
            }

            flash('success', 'Modifications enregistrées : ' . $item->getNomComplet() . '.');
            redirect('/employe');
        }
    }

    public static function delete(): void
    {
        exigerRole(['admin']);

        $item = Employe::getById((int)($_POST['id'] ?? 0));
        if ($item) {
            try {
                $item->delete();
                flash('success', 'Employé supprimé : ' . $item->getNomComplet() . '.');
            } catch (PDOException $e) {
                flash('error', "Impossible de supprimer : cet enregistrement est encore utilisé ailleurs.");
            }
        } else {
            flash('error', 'Enregistrement introuvable.');
        }
        redirect('/employe');
    }

}
