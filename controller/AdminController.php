<?php

class AdminController
{
    public static function read(): void
    {
        exigerRole(['admin']);

        if (isset($_GET['id'])) {
            $item = Admin::getById((int)$_GET['id']);
            if (!$item) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/administrateur');
            }
            view('administrateur/show', compact('item'));
        } else {
            $items = Admin::getAll();
            $libellesRoles = array_column(RoleStaff::getAllLibelles(), 'Libelle_Staff', 'Id_RoleStaff');
            view('administrateur/index', compact('items', 'libellesRoles'));
        }
    }

    public static function create(): void
    {
        exigerRole(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            view('administrateur/new', ['roles' => RoleStaff::getAllLibelles()]);
            return;
        }

        $errors = Admin::errors($_POST);
        if ($errors) {
            refuser($errors, '/administrateur/new');
        }

        try {
            $item = Admin::fromForm($_POST);
            $item->insert();
        } catch (PDOException $e) {
            refuser(["Impossible d'enregistrer : " . messageSql($e)], '/administrateur/new');
        }

        flash('success', 'Administrateur ajouté : ' . $item->getNomComplet() . '. Identifiant de connexion : ' . $item->getLoginPer() . '.');
        redirect('/administrateur');
    }

    public static function update(): void
    {
        exigerRole(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $item = Admin::getById((int)($_GET['id'] ?? 0));
            if (!$item) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/administrateur');
            }
            view('administrateur/edit', ['item' => $item, 'roles' => RoleStaff::getAllLibelles()]);
        } else {
            $id = (int)($_POST['id'] ?? 0);
            if (!Admin::getById($id)) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/administrateur');
            }

            $errors = Admin::errors($_POST, $id);
            if ($errors) {
                refuser($errors, "/administrateur/edit?id=$id");
            }

            try {
                $item = Admin::fromForm($_POST, $id);
                $item->update();
            } catch (PDOException $e) {
                refuser(["Impossible de modifier : " . messageSql($e)], "/administrateur/edit?id=$id");
            }

            flash('success', 'Modifications enregistrées : ' . $item->getNomComplet() . '.');
            redirect('/administrateur');
        }
    }

    public static function delete(): void
    {
        exigerRole(['admin']);

        $item = Admin::getById((int)($_POST['id'] ?? 0));

        // Garde-fous : on ne se supprime pas soi-même, et il doit toujours rester un administrateur
        if ($item && $item->getNumAdmin() === (utilisateur()['id'] ?? null)) {
            flash('error', 'Tu ne peux pas supprimer ton propre compte.');
            redirect('/administrateur');
        }
        if ($item && count(Admin::getAll()) <= 1) {
            flash('error', "Impossible de supprimer le dernier administrateur.");
            redirect('/administrateur');
        }

        if ($item) {
            try {
                $item->delete();
                flash('success', 'Administrateur supprimé : ' . $item->getNomComplet() . '.');
            } catch (PDOException $e) {
                flash('error', "Impossible de supprimer : cet enregistrement est encore utilisé ailleurs.");
            }
        } else {
            flash('error', 'Enregistrement introuvable.');
        }
        redirect('/administrateur');
    }
}
