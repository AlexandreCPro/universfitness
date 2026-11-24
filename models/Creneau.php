<?php

/**
 * Planning des créneaux : un créneau = une activité, dans une salle, à une date et une heure.
 * Les réservations des adhérents qui partagent la même salle / activité / date / heure sont regroupées.
 */
class Creneau
{
    use AccesBdd;

    /**
     * Créneaux à partir d'une date, avec le nombre d'inscrits (réservations non annulées).
     * @return array[]  chaque ligne : Date_Res, Heure_Res, Duree_Res, Id_Salle, Nom_Salle, Id_Act, Nom_Act, places, inscrits
     */
    public static function getPlanning(string $depuis, int $idSalle = 0): array
    {
        $stmt = self::pdo()->prepare(
            'SELECT r.Date_Res, r.Heure_Res, r.Duree_Res, s.Id_Salle, s.Nom_Salle, s.Capacite_Salle, a.Id_Act, a.Nom_Act, a.Capacite_Act,
                    SUM(CASE WHEN p.Num_Adh IS NOT NULL AND r.Id_StatutRes <> :annulee THEN 1 ELSE 0 END) AS inscrits
             FROM creneau c
             JOIN reservation r ON r.Id_Res = c.Id_Res
             JOIN salle s ON s.Id_Salle = c.Id_Salle
             JOIN activite a ON a.Id_Act = c.Id_Act
             LEFT JOIN prevoit p ON p.Id_Res = r.Id_Res
             WHERE r.Date_Res >= :depuis AND (:salle = 0 OR s.Id_Salle = :salle2)
             GROUP BY r.Date_Res, r.Heure_Res, r.Duree_Res, s.Id_Salle, s.Nom_Salle, s.Capacite_Salle, a.Id_Act, a.Nom_Act, a.Capacite_Act
             ORDER BY r.Date_Res, r.Heure_Res, s.Nom_Salle'
        );
        $stmt->bindValue('annulee', Reservation::STATUT_ANNULEE, PDO::PARAM_INT);
        $stmt->bindValue('depuis', $depuis);
        $stmt->bindValue('salle', $idSalle, PDO::PARAM_INT);   // PARAM_INT : comparaison "= 0" fiable
        $stmt->bindValue('salle2', $idSalle, PDO::PARAM_INT);
        $stmt->execute();

        $lignes = $stmt->fetchAll();
        foreach ($lignes as &$l) {
            $l['places']   = min((int)$l['Capacite_Act'], (int)$l['Capacite_Salle']);
            $l['inscrits'] = (int)$l['inscrits'];
        }
        return $lignes;
    }
}
