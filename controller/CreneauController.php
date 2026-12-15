<?php

class CreneauController
{
    // Planning : cours réservés + créneaux créés directement par l'employé
    public static function read(): void
    {
        exigerRole(['admin', 'employe']);

        $depuis = trim($_GET['depuis'] ?? '');
        if ($depuis === '') {
            $depuis = date('Y-m-d');
        }
        $idSalle  = (int)($_GET['salle'] ?? 0);
        $creneaux = Creneau::getPlanning($depuis, $idSalle);
        $salles   = Salle::getAll();
        view('creneau/index', compact('creneaux', 'salles', 'depuis', 'idSalle'));
    }

    public static function create(): void
    {
        exigerRole(['admin', 'employe']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            view('creneau/new', [
                'activites' => Activite::getAll(),
                'salles'    => Salle::getAll(),
            ]);
            return;
        }

        $errors = Creneau::errors($_POST);
        if ($errors) {
            refuser($errors, '/creneau/new');
        }

        try {
            $item = Creneau::fromForm($_POST);
            $item->insert();
        } catch (PDOException $e) {
            refuser(["Impossible d'enregistrer : " . messageSql($e)], '/creneau/new');
        }

        flash('success', 'Créneau créé pour le ' . dateFr($item->getDate()) . ' à ' . $item->getHeure() . '.');
        redirect('/creneau?depuis=' . urlencode($item->getDate()));
    }

    public static function delete(): void
    {
        exigerRole(['admin', 'employe']);

        $item = Creneau::getById((int)($_POST['id'] ?? 0));
        if (!$item) {
            flash('error', 'Créneau introuvable (ou lié à une réservation).');
            redirect('/creneau');
        }
        if ($item->getNbInscrits() > 0) {
            flash('error', 'Impossible de supprimer : des adhérents sont déjà inscrits à ce cours.');
            redirect('/creneau');
        }

        try {
            $item->delete();
        } catch (PDOException $e) {
            flash('error', 'Impossible de supprimer : ' . messageSql($e));
            redirect('/creneau');
        }

        flash('success', 'Créneau supprimé.');
        redirect('/creneau');
    }
}
