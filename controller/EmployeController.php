<?php

class EmployeController
{
    public static function read(): void
    {
        if (isset($_GET['id'])) {
            $item = Employe::getById((int)$_GET['id']);
            if (!$item) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/employe');
            }
            view('employe/show', compact('item'));
        } else {
            $items = Employe::getAll();
            view('employe/index', compact('items'));
        }
    }

    public static function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            view('employe/new');
            return;
        }

        $errors = Employe::errors($_POST);
        if ($errors) {
            self::refuser($errors, '/employe/new');
        }

        try {
            $item = Employe::fromForm($_POST);
            $item->insert();
        } catch (PDOException $e) {
            self::refuser(["Impossible d'enregistrer : " . self::messageSql($e)], '/employe/new');
        }

        flash('success', 'Employé ajouté : ' . $item->getNomComplet() . '.');
        redirect('/employe');
    }

    public static function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $item = Employe::getById((int)($_GET['id'] ?? 0));
            if (!$item) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/employe');
            }
            view('employe/edit', compact('item'));
        } else {
            $id = (int)($_POST['id'] ?? 0);
            if (!Employe::getById($id)) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/employe');
            }

            $errors = Employe::errors($_POST, $id);
            if ($errors) {
                self::refuser($errors, "/employe/edit?id=$id");
            }

            try {
                $item = Employe::fromForm($_POST, $id);
                $item->update();
            } catch (PDOException $e) {
                self::refuser(["Impossible de modifier : " . self::messageSql($e)], "/employe/edit?id=$id");
            }

            flash('success', 'Modifications enregistrées : ' . $item->getNomComplet() . '.');
            redirect('/employe');
        }
    }

    public static function delete(): void
    {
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
