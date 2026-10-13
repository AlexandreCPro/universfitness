<?php

class Controller
{
    public static function read(): void
    {
        $class = ucfirst(ENTITY);

        if (isset($_GET['id'])) {
            $item = $class::getById((int)$_GET['id']);

            if (!$item) {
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

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            view(ENTITY . '/new');
        } else {
            $item = $class::fromForm($_POST);

            if (!$item) {
                flash('error', 'Formulaire invalide : vérifie les champs.');
                redirect('/' . ENTITY . '/new');
            }

            $item->insert();

            flash('success', 'Enregistrement ajouté avec succès !');
            redirect('/' . ENTITY);
        }
    }

    public static function update(): void
    {
        $class = ucfirst(ENTITY);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $item = $class::getById((int)($_GET['id'] ?? 0));

            if (!$item) {
                redirect('/' . ENTITY);
            }

            view(ENTITY . '/edit', compact('item'));
        } else {
            $id   = (int)($_POST['id'] ?? 0);
            $item = $class::fromForm($_POST, $id);

            if (!$item) {
                flash('error', 'Formulaire invalide : vérifie les champs.');
                redirect('/' . ENTITY . "/edit?id=$id");
            }

            $item->update();

            flash('success', 'Enregistrement modifié avec succès !');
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
                flash('success', 'Enregistrement supprimé.');
            } catch (PDOException $e) {
                // clé étrangère : l'enregistrement est encore utilisé ailleurs
                flash('error', "Impossible de supprimer : cet enregistrement est encore utilisé.");
            }
        }

        redirect('/' . ENTITY);
    }

    public static function notFound(): void
    {
        http_response_code(404);
        view('error/404');
    }
}
