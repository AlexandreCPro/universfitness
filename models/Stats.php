<?php

/**
 * Chiffres du tableau de bord (que des SELECT COUNT / GROUP BY).
 * Les dates sont envoyées par PHP (date('Y-m-d')) plutôt que par CURDATE() de MySQL.
 */
class Stats
{
    use AccesBdd;

    /** Exécute une requête qui renvoie un seul nombre (COUNT). */
    private static function compter(string $sql, array $params = []): int
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function nbAdherents(): int
    {
        return self::compter('SELECT COUNT(*) FROM adherent');
    }

    public static function nbAdherentsActifs(): int
    {
        return self::compter(
            "SELECT COUNT(*) FROM adherent a
             JOIN statut_adherent s ON s.Id_StatutAdh = a.Id_StatutAdh
             WHERE LOWER(s.Libelle_StatutAdh) = 'actif'"
        );
    }

    /** Adhérents dont la date de fin d'abonnement est déjà passée. */
    public static function nbFinDepassee(): int
    {
        return self::compter(
            'SELECT COUNT(*) FROM adherent WHERE DateFin_Adh < :jour',
            ['jour' => date('Y-m-d')]
        );
    }

    public static function nbReservationsAujourdhui(): int
    {
        return self::compter('SELECT COUNT(*) FROM reservation WHERE Date_Res = :jour', ['jour' => date('Y-m-d')]);
    }

    /** Un créneau est lié à une réservation, c'est elle qui porte la date. */
    public static function nbCreneauxAujourdhui(): int
    {
        return self::compter(
            'SELECT COUNT(*) FROM creneau c JOIN reservation r ON r.Id_Res = c.Id_Res WHERE r.Date_Res = :jour',
            ['jour' => date('Y-m-d')]
        );
    }

    public static function nbActivites(): int
    {
        return self::compter('SELECT COUNT(*) FROM activite');
    }

    public static function nbSalles(): int
    {
        return self::compter('SELECT COUNT(*) FROM salle');
    }

    /** ['Disponible' => 12, 'Maintenance' => 2, ...] (les états sans matériel sont à 0). */
    public static function materielParEtat(): array
    {
        return self::paires(
            'SELECT e.Libelle_EtatMat, COUNT(m.Num_Inventaire)
             FROM etat_materiel e
             LEFT JOIN materiel m ON m.Id_EtatMat = e.Id_EtatMat
             GROUP BY e.Id_EtatMat, e.Libelle_EtatMat
             ORDER BY e.Id_EtatMat'
        );
    }

    /** Matériel dont la dernière maintenance date de plus de N mois (paramètre delai_maintenance_mois, 6 par défaut) (ou jamais faite). */
    public static function nbMaterielAPrevoir(): int
    {
        return self::compter(
            'SELECT COUNT(*) FROM materiel WHERE DateDerniereMaintenance_Mat IS NULL OR DateDerniereMaintenance_Mat < :limite',
            ['limite' => date('Y-m-d', strtotime('-' . Parametre::valeur('delai_maintenance_mois') . ' months'))]
        );
    }

    /** Les $nb équipements les plus en retard de maintenance. */
    public static function materielAPrevoir(int $nb = 5): array
    {
        $stmt = self::pdo()->prepare(
            'SELECT m.Num_Inventaire, m.Nom_Mat, s.Nom_Salle, m.DateDerniereMaintenance_Mat
             FROM materiel m
             LEFT JOIN salle s ON s.Id_Salle = m.Id_Salle
             WHERE m.DateDerniereMaintenance_Mat IS NULL OR m.DateDerniereMaintenance_Mat < :limite
             ORDER BY m.DateDerniereMaintenance_Mat, m.Num_Inventaire
             LIMIT ' . (int)$nb
        );
        $stmt->execute(['limite' => date('Y-m-d', strtotime('-' . Parametre::valeur('delai_maintenance_mois') . ' months'))]);
        return $stmt->fetchAll();
    }

    /** Interventions de maintenance pas encore terminées. */
    public static function nbMaintenancesEnCours(): int
    {
        return self::compter('SELECT COUNT(*) FROM maintenance WHERE Id_StatutMaint <> :fin', ['fin' => Maintenance::STATUT_TERMINEE]);
    }

    /** Les $nb interventions en cours les plus urgentes (équipement, salle, problème, priorité, statut, date). */
    public static function maintenancesEnCours(int $nb = 5): array
    {
        $stmt = self::pdo()->prepare(
            'SELECT mt.Id_Maint, mt.Probleme_Maint, mt.DateDemande_Maint, mt.Num_Inventaire, mt.Id_PrioriteMaint,
                    m.Nom_Mat, s.Nom_Salle, st.Libelle_StatutMaint, p.Libelle_PrioriteMaint
             FROM maintenance mt
             INNER JOIN materiel m ON m.Num_Inventaire = mt.Num_Inventaire
             LEFT JOIN salle s ON s.Id_Salle = m.Id_Salle
             INNER JOIN statut_maintenance st ON st.Id_StatutMaint = mt.Id_StatutMaint
             INNER JOIN priorite_maintenance p ON p.Id_PrioriteMaint = mt.Id_PrioriteMaint
             WHERE mt.Id_StatutMaint <> :fin
             ORDER BY mt.Id_PrioriteMaint DESC, mt.DateDemande_Maint, mt.Id_Maint
             LIMIT ' . (int)$nb
        );
        $stmt->execute(['fin' => Maintenance::STATUT_TERMINEE]);
        return $stmt->fetchAll();
    }

    /** ['Ouverte' => 1, 'Prise en charge' => 1, 'En attente de pièce' => 0] : interventions en cours par statut. */
    public static function maintenancesParStatut(): array
    {
        return self::paires(
            'SELECT st.Libelle_StatutMaint, COUNT(mt.Id_Maint)
             FROM statut_maintenance st
             LEFT JOIN maintenance mt ON mt.Id_StatutMaint = st.Id_StatutMaint
             WHERE st.Id_StatutMaint <> ' . Maintenance::STATUT_TERMINEE . '
             GROUP BY st.Id_StatutMaint, st.Libelle_StatutMaint
             ORDER BY st.Id_StatutMaint'
        );
    }

    /**
     * Taux de remplissage des cours : places réservées / places disponibles, sur les cours des $jours prochains jours
     * (aujourd'hui compris). Calcul pur : on lui passe le planning (Creneau::getPlanning), il ne touche pas à la base.
     * Un cours sans inscrit n'existe pas (le créneau naît avec la 1re réservation) : il n'est pas compté.
     * @return array{taux:int, inscrits:int, places:int, nbCours:int, parActivite:array<string,int>}
     */
    public static function tauxRemplissage(array $planning, int $jours = 7): array
    {
        $limite   = date('Y-m-d', strtotime('+' . ($jours - 1) . ' days'));
        $inscrits = 0;
        $places   = 0;
        $nbCours  = 0;
        $parAct   = [];   // nom activité => [inscrits, places]
        foreach ($planning as $c) {
            if ($c['inscrits'] < 1 || $c['Date_Res'] > $limite) {
                continue;
            }
            $inscrits += $c['inscrits'];
            $places   += $c['places'];
            $nbCours++;
            $parAct[$c['Nom_Act']] ??= [0, 0];
            $parAct[$c['Nom_Act']][0] += $c['inscrits'];
            $parAct[$c['Nom_Act']][1] += $c['places'];
        }
        $parActivite = [];
        foreach ($parAct as $nom => [$i, $p]) {
            $parActivite[$nom] = $p > 0 ? (int)round($i * 100 / $p) : 0;
        }
        arsort($parActivite);
        return [
            'taux'        => $places > 0 ? (int)round($inscrits * 100 / $places) : 0,
            'inscrits'    => $inscrits,
            'places'      => $places,
            'nbCours'     => $nbCours,
            'parActivite' => $parActivite,
        ];
    }

    /** ['Yoga' => 8, 'Zumba' => 5, ...] */
    public static function reservationsParActivite(): array
    {
        return self::paires(
            'SELECT a.Nom_Act, COUNT(r.Id_Res)
             FROM activite a
             LEFT JOIN reservation r ON r.Id_Act = a.Id_Act
             GROUP BY a.Id_Act, a.Nom_Act
             ORDER BY COUNT(r.Id_Res) DESC, a.Nom_Act'
        );
    }

    /** Revenu mensuel estimé : somme des prix des formules des adhérents actifs. */
    public static function revenuMensuelEstime(): float
    {
        $stmt = self::pdo()->prepare(
            'SELECT COALESCE(SUM(p.Prix_Abo), 0)
             FROM adherent a
             JOIN type_abonnement t ON t.Id_TypeAbo = a.Id_TypeAbo
             JOIN prix_abonnement p ON p.Id_PrixAbo = t.Id_PrixAbo
             WHERE a.Id_StatutAdh = :actif'
        );
        $stmt->bindValue('actif', Adherent::STATUT_ACTIF, PDO::PARAM_INT);
        $stmt->execute();
        return (float)$stmt->fetchColumn();
    }

    /** Adhérents actifs par formule : ['Essentiel' => 10, 'Performance' => 25, ...] */
    public static function adherentsParFormule(): array
    {
        $stmt = self::pdo()->prepare(
            'SELECT t.Libelle_TypeAbo, COUNT(a.Num_Adh)
             FROM type_abonnement t
             JOIN prix_abonnement p ON p.Id_PrixAbo = t.Id_PrixAbo
             LEFT JOIN adherent a ON a.Id_TypeAbo = t.Id_TypeAbo AND a.Id_StatutAdh = :actif
             GROUP BY t.Id_TypeAbo, t.Libelle_TypeAbo, p.Prix_Abo
             ORDER BY p.Prix_Abo'
        );
        $stmt->bindValue('actif', Adherent::STATUT_ACTIF, PDO::PARAM_INT);
        $stmt->execute();

        $resultat = [];
        foreach ($stmt->fetchAll(PDO::FETCH_NUM) as [$libelle, $nb]) {
            $resultat[(string)$libelle] = (int)$nb;
        }
        return $resultat;
    }

    /** ['Actif' => 40, 'Expiré' => 5, ...] */
    public static function adherentsParStatut(): array
    {
        return self::paires(
            'SELECT s.Libelle_StatutAdh, COUNT(a.Num_Adh)
             FROM statut_adherent s
             LEFT JOIN adherent a ON a.Id_StatutAdh = s.Id_StatutAdh
             GROUP BY s.Id_StatutAdh, s.Libelle_StatutAdh
             ORDER BY s.Id_StatutAdh'
        );
    }

    /** Réservations des $nb derniers jours, y compris les jours à 0 : ['2026-11-11' => 3, ...] */
    public static function reservationsParJour(int $nb = 7): array
    {
        $jours = [];
        for ($i = $nb - 1; $i >= 0; $i--) {
            $jours[date('Y-m-d', strtotime("-$i day"))] = 0;
        }

        $stmt = self::pdo()->prepare(
            'SELECT Date_Res, COUNT(*) FROM reservation WHERE Date_Res >= :debut GROUP BY Date_Res'
        );
        $stmt->execute(['debut' => array_key_first($jours)]);
        foreach ($stmt->fetchAll(PDO::FETCH_NUM) as [$jour, $n]) {
            if (isset($jours[$jour])) $jours[$jour] = (int)$n;
        }
        return $jours;
    }

    /** Les $nb derniers adhérents inscrits. */
    public static function derniersAdherents(int $nb = 5): array
    {
        return self::pdo()->query(
            'SELECT Num_Adh, Prenom_Per, Nom_Per, DateIns_Adh FROM adherent ORDER BY Num_Adh DESC LIMIT ' . (int)$nb
        )->fetchAll();
    }

    /** Adhérents dont l'abonnement se termine dans les $jours prochains jours. */
    public static function abonnementsBientotExpires(int $jours = 30): array
    {
        $stmt = self::pdo()->prepare(
            'SELECT Num_Adh, Prenom_Per, Nom_Per, DateFin_Adh FROM adherent
             WHERE DateFin_Adh BETWEEN :debut AND :fin ORDER BY DateFin_Adh'
        );
        $stmt->execute(['debut' => date('Y-m-d'), 'fin' => date('Y-m-d', strtotime("+$jours day"))]);
        return $stmt->fetchAll();
    }

    /** Requête à 2 colonnes (libellé, nombre) => tableau [libellé => nombre]. */
    private static function paires(string $sql): array
    {
        $resultat = [];
        foreach (self::pdo()->query($sql)->fetchAll(PDO::FETCH_NUM) as [$libelle, $nb]) {
            $resultat[(string)$libelle] = (int)$nb;
        }
        return $resultat;
    }
}
