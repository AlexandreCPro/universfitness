<?php

// Tableaux de bord de l'administrateur et de l'employé (modèle : Stats)
class StatsController
{
    public static function dashboard(): void
    {
        exigerRole(['admin']);
        Adherent::expirerAbonnements(); // les abonnements dépassés passent en « Expiré » avant d'afficher les chiffres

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
            'parFormule'       => Stats::adherentsParFormule(),
            'revenu'           => Stats::revenuMensuelEstime(),
            'derniers'         => Stats::derniersAdherents(5),
            'bientotExpires'   => Stats::abonnementsBientotExpires(30),
            'remplissage'      => Stats::tauxRemplissage(Creneau::getPlanning(date('Y-m-d')), 7),
            'nbMaint'          => Stats::nbMaintenancesEnCours(),
            'maintenances'     => Stats::maintenancesEnCours(5),
            'maintParStatut'   => Stats::maintenancesParStatut(),
        ]);
    }

    // Tableau de bord de l'employé : l'activité du jour, ce qu'il y a à faire, le matériel
    public static function employe(): void
    {
        exigerRole(['employe']);
        Adherent::expirerAbonnements();

        // Planning à partir d'aujourd'hui : on en tire les cours du jour, et le taux de remplissage des 7 prochains jours
        $aujourdhui = date('Y-m-d');
        $planning   = Creneau::getPlanning($aujourdhui);
        $coursJour  = array_filter($planning, fn(array $c) => $c['Date_Res'] === $aujourdhui && $c['inscrits'] > 0);

        view('espace/employe', [
            'nbActifs'         => Stats::nbAdherentsActifs(),
            'nbAdherents'      => Stats::nbAdherents(),
            'nbResaAujourdhui' => Stats::nbReservationsAujourdhui(),
            'nbFinDepassee'    => Stats::nbFinDepassee(),
            'coursJour'        => $coursJour,
            'remplissage'      => Stats::tauxRemplissage($planning, 7),
            'nbMaint'          => Stats::nbMaintenancesEnCours(),
            'maintenances'     => Stats::maintenancesEnCours(5),
            'materiel'         => Stats::materielParEtat(),
            'nbAPrevoir'       => Stats::nbMaterielAPrevoir(),
            'aPrevoir'         => Stats::materielAPrevoir(5),
            'resaParActivite'  => Stats::reservationsParActivite(),
            'resaParJour'      => Stats::reservationsParJour(7),
            'bientotExpires'   => Stats::abonnementsBientotExpires(7),
        ]);
    }
}
