<?php

/**
 * Chiffres du tableau de bord (que des SELECT COUNT / GROUP BY).
 * Les dates sont envoyées par PHP (date('Y-m-d')) plutôt que par CURDATE() de MySQL.
 */
class Stats
{
    private static ?PDO $pdo = null;

    private static function pdo(): PDO
    {
        return self::$pdo ??= Database::getPdo();
    }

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
