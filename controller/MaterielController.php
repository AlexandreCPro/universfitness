<?php

class MaterielController
{
    // Les 5 listes déroulantes du formulaire
    private static function listes(): array
    {
        return [
            'salles'     => Materiel::getListe('idSalle'),
            'etats'      => Materiel::getListe('idEtat'),
            'modeles'    => Materiel::getListe('idMod'),
            'categories' => Materiel::getListe('idCat'),
            'marques'    => Materiel::getListe('idMar'),
        ];
    }

    /** Autocomplétion (JSON) : équipements dont le nom commence par ce qui est tapé. */
    public static function recherche(): void
    {
        exigerRole(['admin', 'employe']);
        header('Content-Type: application/json; charset=utf-8');

        $texte = trim($_GET['q'] ?? '');
        echo json_encode(mb_strlen($texte) < 2 ? [] : Materiel::rechercher($texte), JSON_UNESCAPED_UNICODE);
    }

    public static function read(): void
    {
        exigerRole(['admin', 'employe']);

        if (isset($_GET['id'])) {
            $item = Materiel::getById((int)$_GET['id']);
            if (!$item) {
                flash('error', 'Matériel introuvable.');
                redirect('/materiel');
            }
            view('materiel/show', compact('item'));
            return;
        }

        $idSalle = (int)($_GET['salle'] ?? 0);
        $idEtat  = (int)($_GET['etat'] ?? 0);
        $items   = Materiel::getAll($idSalle, $idEtat);
        $salles  = Materiel::getListe('idSalle');
        $etats   = Materiel::getListe('idEtat');
        $limite  = date('Y-m-d', strtotime('-' . Parametre::valeur('delai_maintenance_mois') . ' months')); // maintenance "à prévoir" au-delà du délai réglé par l'admin
        view('materiel/index', compact('items', 'salles', 'etats', 'idSalle', 'idEtat', 'limite'));
    }

    public static function create(): void
    {
        exigerRole(['admin', 'employe']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            view('materiel/new', self::listes());
            return;
        }

        $errors = Materiel::errors($_POST);
        if ($errors) {
            refuser($errors, '/materiel/new');
        }

        try {
            $item = Materiel::fromForm($_POST);
            $item->insert();
        } catch (PDOException $e) {
            refuser(["Impossible d'enregistrer : " . messageSql($e)], '/materiel/new');
        }

        flash('success', 'Matériel ajouté : ' . $item->getNom() . ' (n° ' . $item->getId() . ').');
        redirect('/materiel');
    }

    public static function update(): void
    {
        exigerRole(['admin', 'employe']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $item = Materiel::getById((int)($_GET['id'] ?? 0));
            if (!$item) {
                flash('error', 'Matériel introuvable.');
                redirect('/materiel');
            }
            view('materiel/edit', ['item' => $item] + self::listes());
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if (!Materiel::getById($id)) {
            flash('error', 'Matériel introuvable.');
            redirect('/materiel');
        }

        $errors = Materiel::errors($_POST);
        if ($errors) {
            refuser($errors, '/materiel/edit?id=' . $id);
        }

        try {
            Materiel::fromForm($_POST, $id)->update();
        } catch (PDOException $e) {
            refuser(['Impossible de modifier : ' . messageSql($e)], '/materiel/edit?id=' . $id);
        }

        flash('success', 'Matériel modifié.');
        redirect('/materiel');
    }

    public static function delete(): void
    {
        exigerRole(['admin', 'employe']);

        $item = Materiel::getById((int)($_POST['id'] ?? 0));
        if (!$item) {
            flash('error', 'Matériel introuvable.');
            redirect('/materiel');
        }

        try {
            $item->delete();
            flash('success', 'Matériel supprimé.');
        } catch (PDOException $e) {
            flash('error', 'Impossible de supprimer « ' . $item->getNom() . ' » : ' . messageSql($e));
        }
        redirect('/materiel');
    }
}
