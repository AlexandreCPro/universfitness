<?php

class CreneauController
{
    // Planning en lecture seule : les créneaux se créent via les réservations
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
}
