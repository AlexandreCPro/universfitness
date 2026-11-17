<?php

// Tableau de bord de l'administrateur (modèle : Stats)
class StatsController
{
    public static function dashboard(): void
    {
        exigerRole(['admin']);

        view('admin/dashboard', [
            'nbAdherents'      => Stats::nbAdherents(),
            'nbActifs'         => Stats::nbAdherentsActifs(),
            'nbFinDepassee'    => Stats::nbFinDepassee(),
            'nbResaAujourdhui' => Stats::nbReservationsAujourdhui(),
            'nbCreneaux'       => Stats::nbCreneauxAujourdhui(),
            'nbActivites'      => Stats::nbActivites(),
            'nbSalles'         => Stats::nbSalles(),
            'materiel'         => Stats::materielParEtat(),
            'resaParActivite'  => Stats::reservationsParActivite(),
            'resaParJour'      => Stats::reservationsParJour(7),
            'parStatut'        => Stats::adherentsParStatut(),
            'derniers'         => Stats::derniersAdherents(5),
            'bientotExpires'   => Stats::abonnementsBientotExpires(30),
        ]);
    }
}
