<?php

class AdherentController
{
    /** Autocomplétion (JSON) : adhérents actifs dont le nom / prénom / identifiant commence par ce qui est tapé. */
    public static function recherche(): void
    {
        exigerRole(['admin', 'employe']);
        header('Content-Type: application/json; charset=utf-8');

        $texte = trim($_GET['q'] ?? '');
        echo json_encode(mb_strlen($texte) < 2 ? [] : Adherent::rechercher($texte), JSON_UNESCAPED_UNICODE);
    }

    public static function read(): void
    {
        exigerRole(['admin', 'employe']);

        if (isset($_GET['id'])) {
            $item = Adherent::getById((int)$_GET['id']);
            if (!$item) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/adherent');
            }
            $formules = TypeAbonnement::getAll(); // pour le bloc « Abonnement » de la fiche
            view('adherent/show', compact('item', 'formules'));
        } else {
            Adherent::expirerAbonnements();
            $items = Adherent::getAll();
            view('adherent/index', compact('items'));
        }
    }

    public static function create(): void
    {
        exigerRole(['admin', 'employe']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            view('adherent/new');
            return;
        }

        $errors = Adherent::errors($_POST);
        if ($errors) {
            self::refuser($errors, '/adherent/new');
        }

        try {
            $item = Adherent::fromForm($_POST);
            $item->insert();
        } catch (PDOException $e) {
            self::refuser(["Impossible d'enregistrer : " . self::messageSql($e)], '/adherent/new');
        }

        flash('success', 'Adhérent ajouté : ' . $item->getNomComplet() . ' (n° ' . $item->getNumAdh() . '). Identifiant de connexion : ' . $item->getLoginPer() . '.');
        redirect('/adherent');
    }

    public static function update(): void
    {
        exigerRole(['admin', 'employe']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $item = Adherent::getById((int)($_GET['id'] ?? 0));
            if (!$item) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/adherent');
            }
            view('adherent/edit', compact('item'));
        } else {
            $id = (int)($_POST['id'] ?? 0);
            if (!Adherent::getById($id)) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/adherent');
            }

            $errors = Adherent::errors($_POST, $id);
            if ($errors) {
                self::refuser($errors, "/adherent/edit?id=$id");
            }

            try {
                $item = Adherent::fromForm($_POST, $id);
                $item->update();
            } catch (PDOException $e) {
                self::refuser(["Impossible de modifier : " . self::messageSql($e)], "/adherent/edit?id=$id");
            }

            flash('success', 'Modifications enregistrées : ' . $item->getNomComplet() . '.');
            redirect('/adherent');
        }
    }

    public static function delete(): void
    {
        exigerRole(['admin', 'employe']);

        $item = Adherent::getById((int)($_POST['id'] ?? 0));
        if ($item) {
            try {
                $item->delete();
                flash('success', 'Adhérent supprimé : ' . $item->getNomComplet() . '.');
            } catch (PDOException $e) {
                flash('error', "Impossible de supprimer : cet enregistrement est encore utilisé ailleurs.");
            }
        } else {
            flash('error', 'Enregistrement introuvable.');
        }
        redirect('/adherent');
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
