-- Migration : met en place les 3 formules du site (Essentiel 20 €, Performance 29 €, Illimité 49 €)
-- et leurs avantages. À importer UNE SEULE FOIS sur une base qui contient encore Mensuel / Trimestriel / Annuel.
-- (Base neuve : univers_fitness.sql + donnees_test.sql contiennent déjà tout, ne rien faire.)
-- Les numéros des formules (1, 2, 3) ne changent pas : les adhérents gardent leur lien.
-- Il faut au moins un administrateur dont l'identifiant est « admin » (sinon, ajoute les avantages depuis le menu Abonnements).

UPDATE `type_abonnement` SET `Libelle_TypeAbo` = 'Essentiel'   WHERE `Id_TypeAbo` = 1;
UPDATE `type_abonnement` SET `Libelle_TypeAbo` = 'Performance' WHERE `Id_TypeAbo` = 2;
UPDATE `type_abonnement` SET `Libelle_TypeAbo` = 'Illimité'    WHERE `Id_TypeAbo` = 3;

UPDATE `prix_abonnement` p JOIN `type_abonnement` t ON t.`Id_PrixAbo` = p.`Id_PrixAbo` SET p.`Prix_Abo` = 20.00 WHERE t.`Id_TypeAbo` = 1;
UPDATE `prix_abonnement` p JOIN `type_abonnement` t ON t.`Id_PrixAbo` = p.`Id_PrixAbo` SET p.`Prix_Abo` = 29.00 WHERE t.`Id_TypeAbo` = 2;
UPDATE `prix_abonnement` p JOIN `type_abonnement` t ON t.`Id_PrixAbo` = p.`Id_PrixAbo` SET p.`Prix_Abo` = 49.00 WHERE t.`Id_TypeAbo` = 3;

DELETE FROM `offre` WHERE `Id_TypeAbo` IN (1, 2, 3);

INSERT INTO `offre` (`Lib_Offre`, `Id_TypeAbo`, `Num_Admin`)
SELECT v.lib, v.typ, a.Num_Admin
FROM `administrateur` a
JOIN (
    SELECT 'Accès 7j/7' AS lib, 1 AS typ
    UNION ALL SELECT 'Plateaux force & cardio', 1
    UNION ALL SELECT 'Application UNIVERS FITNESS', 1
    UNION ALL SELECT 'Tout Essentiel', 2
    UNION ALL SELECT '8 cours collectifs / mois', 2
    UNION ALL SELECT 'Bilan trimestriel', 2
    UNION ALL SELECT 'Tout Performance', 3
    UNION ALL SELECT 'Cours collectifs illimités', 3
    UNION ALL SELECT '1 coaching individuel / mois', 3
) v
WHERE a.`Login_Per` = 'admin';
