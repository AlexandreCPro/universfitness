<?php

class Controller
{
    public static function read(): void
    {
        $class = ucfirst(ENTITY);

        if (isset($_GET['id'])) {
            $item = $class::getById((int)$_GET['id']);

            if (!$item) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/' . ENTITY);
            }

            view(ENTITY . '/show', compact('item'));
        } else {
            $items = $class::getAll();

            view(ENTITY . '/index', compact('items'));
        }
    }

    public static function create(): void
    {
        $class = ucfirst(ENTITY);

        // GET : page de création (formulaire seul)
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            view(ENTITY . '/new');
            return;
        }

        $errors = $class::errors($_POST);

        if ($errors) {
            self::refuser($errors, '/' . ENTITY . '/new');
        }

        try {
            $item = $class::fromForm($_POST);
            $item->insert();
        } catch (PDOException $e) {
            // ex. email déjà pris entre la validation et l'insertion
            self::refuser(["Impossible d'enregistrer : " . self::messageSql($e)], '/' . ENTITY . '/new');
        }

        flash('success', 'Adhérent ajouté : ' . $item->getNomComplet() . ' (n° ' . $item->getNumAdh() . ').');
        redirect('/' . ENTITY);
    }

    public static function update(): void
    {
        $class = ucfirst(ENTITY);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $item = $class::getById((int)($_GET['id'] ?? 0));

            if (!$item) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/' . ENTITY);
            }

            view(ENTITY . '/edit', compact('item'));
        } else {
            $id = (int)($_POST['id'] ?? 0);

            if (!$class::getById($id)) {
                flash('error', 'Enregistrement introuvable.');
                redirect('/' . ENTITY);
            }

            $errors = $class::errors($_POST, $id);

            if ($errors) {
                self::refuser($errors, '/' . ENTITY . "/edit?id=$id");
            }

            try {
                $item = $class::fromForm($_POST, $id);
                $item->update();
            } catch (PDOException $e) {
                self::refuser(["Impossible de modifier : " . self::messageSql($e)], '/' . ENTITY . "/edit?id=$id");
            }

            flash('success', 'Modifications enregistrées : ' . $item->getNomComplet() . '.');
            redirect('/' . ENTITY);
        }
    }

    public static function delete(): void
    {
        $class = ucfirst(ENTITY);
        $item  = $class::getById((int)($_POST['id'] ?? 0));

        if ($item) {
            try {
                $item->delete();
                flash('success', 'Adhérent supprimé : ' . $item->getNomComplet() . '.');
            } catch (PDOException $e) {
                // clé étrangère : l'enregistrement est encore utilisé ailleurs (réservations...)
                flash('error', "Impossible de supprimer : cet enregistrement est encore utilisé ailleurs (réservations, etc.).");
            }
        } else {
            flash('error', 'Enregistrement introuvable.');
        }

        redirect('/' . ENTITY);
    }

    // Appelé par l'autocomplétion : /commune/recherche?q=bri  =>  JSON (comme recherche_clients.php du prof)
    public static function rechercheCommune(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $recherche = trim($_GET['q'] ?? '');


        // Moins de 3 lettres : trop de résultats, on ne cherche pas
        if (mb_strlen($recherche) < 3) {
            echo json_encode([]);
            return;
        }


        echo json_encode(Commune::rechercher($recherche), JSON_UNESCAPED_UNICODE);
    }

    public static function notFound(): void
    {
        http_response_code(404);
        view('error/404');
    }

    // Affiche les erreurs, garde la saisie, et renvoie vers le formulaire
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
