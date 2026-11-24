<?php

class ReservationController
{
    private static function listes(): array
    {
        return [
            'activites' => Activite::getAll(),
            'salles'    => Salle::getAll(),
            'statuts'   => Reservation::getStatuts(),
            'durees'    => Reservation::DUREES,
        ];
    }

    public static function read(): void
    {
        exigerRole(['admin', 'employe']);

        $idStatut = (int)($_GET['statut'] ?? 0);
        $date     = trim($_GET['date'] ?? '');
        $items    = Reservation::getAll($idStatut, $date);
        $statuts  = Reservation::getStatuts();
        view('reservation/index', compact('items', 'statuts', 'idStatut', 'date'));
    }

    public static function create(): void
    {
        exigerRole(['admin', 'employe']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            view('reservation/new', self::listes());
            return;
        }

        $errors = Reservation::errors($_POST);
        if ($errors) {
            refuser($errors, '/reservation/new');
        }

        try {
            $item = Reservation::fromForm($_POST);
            $item->insert();
        } catch (PDOException $e) {
            refuser(["Impossible d'enregistrer : " . messageSql($e)], '/reservation/new');
        }

        flash('success', 'Réservation enregistrée (n° ' . $item->getId() . ').');
        redirect('/reservation');
    }

    public static function update(): void
    {
        exigerRole(['admin', 'employe']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $item = Reservation::getById((int)($_GET['id'] ?? 0));
            if (!$item) {
                flash('error', 'Réservation introuvable.');
                redirect('/reservation');
            }
            view('reservation/edit', ['item' => $item] + self::listes());
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if (!Reservation::getById($id)) {
            flash('error', 'Réservation introuvable.');
            redirect('/reservation');
        }

        $errors = Reservation::errors($_POST, $id);
        if ($errors) {
            refuser($errors, '/reservation/edit?id=' . $id);
        }

        try {
            Reservation::fromForm($_POST, $id)->update();
        } catch (PDOException $e) {
            refuser(['Impossible de modifier : ' . messageSql($e)], '/reservation/edit?id=' . $id);
        }

        flash('success', 'Réservation modifiée.');
        redirect('/reservation');
    }

    public static function delete(): void
    {
        exigerRole(['admin', 'employe']);

        $item = Reservation::getById((int)($_POST['id'] ?? 0));
        if (!$item) {
            flash('error', 'Réservation introuvable.');
            redirect('/reservation');
        }

        try {
            $item->delete();
            flash('success', 'Réservation supprimée.');
        } catch (PDOException $e) {
            flash('error', 'Impossible de supprimer cette réservation.');
        }
        redirect('/reservation');
    }
}
