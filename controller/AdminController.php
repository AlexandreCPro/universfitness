<?php

class AdminController
{
    public static function read(): void
    {
        if (isset($_GET['id'])) {
            $item = Admin::getById((int)$_GET['id']);
            if (!$item) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/admin');
            }
            view('admin/show', compact('item'));
        } else {
            $items = Admin::getAll();
            view('admin/index', compact('items'));
        }
    }

    public static function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            view('admin/new');
            return;
        }

        $errors = Admin::errors($_POST);
        if ($errors) {
            self::refuser($errors, '/admin/new');
        }

        try {
            $item = Admin::fromForm($_POST);
            $item->insert();
        } catch (PDOException $e) {
            self::refuser(["Impossible d'enregistrer : " . self::messageSql($e)], '/admin/new');
        }

        flash('success', 'Administrateur ajouté : ' . $item->getNomComplet() . '.');
        redirect('/admin');
    }

    public static function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $item = Admin::getById((int)($_GET['id'] ?? 0));
            if (!$item) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/admin');
            }
            view('admin/edit', compact('item'));
        } else {
            $id = (int)($_POST['id'] ?? 0);
            if (!Admin::getById($id)) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/admin');
            }

            $errors = Admin::errors($_POST, $id);
            if ($errors) {
                self::refuser($errors, "/admin/edit?id=$id");
            }

            try {
                $item = Admin::fromForm($_POST, $id);
                $item->update();
            } catch (PDOException $e) {
                self::refuser(["Impossible de modifier : " . self::messageSql($e)], "/admin/edit?id=$id");
            }

            flash('success', 'Modifications enregistrées : ' . $item->getNomComplet() . '.');
            redirect('/admin');
        }
    }

    public static function delete(): void
    {
        $item = Admin::getById((int)($_POST['id'] ?? 0));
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
        redirect('/admin');
    }

    private static function refuser(array $errors, string $retour): never
    {
        foreach ($errors as $message) {
            flash('error', $message);
        }
        flashOld($_POST);
        redirect($retour);
    }

    private static function messageSql(PDOException $e): string
    {
        return ($e->errorInfo[1] ?? 0) === 1062
            ? 'une valeur unique existe déjà (email ?).'
            : 'erreur de base de données.';
    }
}
