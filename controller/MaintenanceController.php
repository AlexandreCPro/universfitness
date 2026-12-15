<?php

class MaintenanceController
{
    private const FILTRES = ['en_cours' => 'En cours', 'terminees' => 'Terminées', 'toutes' => 'Toutes'];

    public static function read(): void
    {
        exigerRole(['admin', 'employe']);

        $filtre = array_key_exists($_GET['filtre'] ?? '', self::FILTRES) ? $_GET['filtre'] : 'en_cours';
        $items  = Maintenance::getAll($filtre);
        view('maintenance/index', ['items' => $items, 'filtre' => $filtre, 'filtres' => self::FILTRES]);
    }

    public static function create(): void
    {
        exigerRole(['admin', 'employe']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            // Bouton « Déclarer une panne » de la fiche d'un équipement : l'équipement est déjà rempli
            $mat = isset($_GET['materiel']) ? Materiel::getById((int)$_GET['materiel']) : null;
            view('maintenance/new', ['priorites' => Maintenance::getListe('priorite'), 'mat' => $mat]);
            return;
        }

        $errors = Maintenance::errors($_POST);
        if ($errors) {
            refuser($errors, '/maintenance/new');
        }

        try {
            $item = Maintenance::fromForm($_POST);
            $item->insert();
        } catch (PDOException $e) {
            refuser(["Impossible d'enregistrer : " . messageSql($e)], '/maintenance/new');
        }

        flash('success', 'Panne déclarée : le matériel passe en maintenance.');
        redirect('/maintenance');
    }

    public static function update(): void
    {
        exigerRole(['admin', 'employe']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $item = Maintenance::getById((int)($_GET['id'] ?? 0));
            if (!$item || $item->estTerminee()) {
                flash('error', $item ? "Cette intervention est terminée : elle reste dans l'historique." : 'Intervention introuvable.');
                redirect('/maintenance');
            }
            view('maintenance/edit', ['item' => $item, 'statuts' => Maintenance::getListe('statut'), 'priorites' => Maintenance::getListe('priorite')]);
            return;
        }

        $id   = (int)($_POST['id'] ?? 0);
        $item = Maintenance::getById($id);
        if (!$item) {
            flash('error', 'Intervention introuvable.');
            redirect('/maintenance');
        }

        $errors = Maintenance::errors($_POST, $item);
        if ($errors) {
            refuser($errors, '/maintenance/edit?id=' . $id);
        }

        try {
            Maintenance::fromForm($_POST, $item)->update((int)($_POST['etatApres'] ?? Maintenance::ETAT_DISPONIBLE));
        } catch (PDOException $e) {
            refuser(['Impossible de modifier : ' . messageSql($e)], '/maintenance/edit?id=' . $id);
        }

        flash('success', $item->estTerminee() ? 'Intervention terminée : le matériel est de nouveau géré.' : 'Intervention mise à jour.');
        redirect('/maintenance');
    }
}
