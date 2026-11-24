-- Complète donnees_test.sql pour les pages Réservations / Créneaux.
-- À importer UNE SEULE FOIS, après donnees_test.sql.
-- Rattache chaque réservation de démonstration à un adhérent (table prevoit)
-- et ajoute les créneaux (salle) qui manquaient.
-- (Suppose que les 5 adhérents de démonstration ont les numéros 1 à 5.)

INSERT IGNORE INTO `prevoit` (`Id_Res`, `Num_Adh`) VALUES
(1, 1), (2, 2), (3, 4), (4, 1),
(5, 2), (6, 4), (7, 1), (8, 2),
(9, 1), (10, 4), (11, 2), (12, 1),
(13, 4), (14, 2), (15, 1);

INSERT INTO `creneau` (`Id_Salle`, `Id_Act`, `Id_Res`)
SELECT 3, r.`Id_Act`, r.`Id_Res`
FROM `reservation` r
WHERE r.`Id_Res` BETWEEN 1 AND 15
  AND NOT EXISTS (SELECT 1 FROM `creneau` c WHERE c.`Id_Res` = r.`Id_Res`);
