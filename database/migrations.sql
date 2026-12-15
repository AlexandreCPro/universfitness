-- ============================================================================================
-- MIGRATIONS : toutes les modifications de la base depuis la première version de univers_fitness.sql
-- ============================================================================================
-- À importer sur une base EXISTANTE (phpMyAdmin > ta base > Importer). Une base neuve n'en a pas besoin :
-- univers_fitness.sql contient déjà tout.
--
-- Ce fichier peut être réimporté sans risque : chaque étape vérifie d'abord si elle a déjà été faite
-- (colonne, clé ou table déjà présente => on ne fait rien). Tu peux donc l'importer même si tu as déjà
-- importé certains anciens fichiers de migration à la main.
--
-- Contenu, dans l'ordre :
--   1. Identifiant de connexion (Login_Per) sur adherent, administrateur, employe
--   2. Formules d'abonnement Essentiel / Performance / Illimité et leurs avantages
--   3. Maintenance du matériel (3 tables)
--   4. Journal d'activité et paramètres (2 tables)
--   5. Durée et salle des activités (2 colonnes sur activite)
--   6. Créneaux créés par l'employé (Id_Res facultatif + 3 colonnes sur creneau)
--   7. Localisation des salles (1 colonne sur salle)
-- ============================================================================================

-- Petite procédure d'aide : ajoute une colonne (COLONNE), un index (INDEX) ou une clé étrangère (CLE) SEULEMENT si elle n'existe pas déjà.
-- (Elle est supprimée à la fin du fichier.)
DROP PROCEDURE IF EXISTS uf_ajouter;
DELIMITER $$
CREATE PROCEDURE uf_ajouter(IN p_type VARCHAR(20), IN p_table VARCHAR(64), IN p_nom VARCHAR(64), IN p_definition VARCHAR(600))
BEGIN
  DECLARE n INT DEFAULT 0;
  IF p_type = 'COLONNE' THEN
    SELECT COUNT(*) INTO n FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = p_table AND COLUMN_NAME = p_nom;
  ELSEIF p_type = 'INDEX' THEN
    SELECT COUNT(*) INTO n FROM information_schema.STATISTICS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = p_table AND INDEX_NAME = p_nom;
  ELSE
    SELECT COUNT(*) INTO n FROM information_schema.TABLE_CONSTRAINTS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = p_table AND CONSTRAINT_NAME = p_nom;
  END IF;
  IF n = 0 THEN
    SET @uf_sql = CONCAT('ALTER TABLE `', p_table, '` ADD ', p_definition);
    PREPARE uf_st FROM @uf_sql;
    EXECUTE uf_st;
    DEALLOCATE PREPARE uf_st;
  END IF;
END$$
DELIMITER ;

-- ============================================================================================
-- 1. Identifiant de connexion (Login_Per)
-- ============================================================================================
CALL uf_ajouter('COLONNE', 'adherent',       'Login_Per', 'COLUMN `Login_Per` varchar(30) DEFAULT NULL AFTER `Prenom_Per`');
CALL uf_ajouter('INDEX',   'adherent',       'uq_adherent_login', 'UNIQUE KEY `uq_adherent_login` (`Login_Per`)');
CALL uf_ajouter('COLONNE', 'administrateur', 'Login_Per', 'COLUMN `Login_Per` varchar(30) DEFAULT NULL AFTER `Prenom_Per`');
CALL uf_ajouter('INDEX',   'administrateur', 'uq_administrateur_login', 'UNIQUE KEY `uq_administrateur_login` (`Login_Per`)');
CALL uf_ajouter('COLONNE', 'employe',        'Login_Per', 'COLUMN `Login_Per` varchar(30) DEFAULT NULL AFTER `Prenom_Per`');
CALL uf_ajouter('INDEX',   'employe',        'uq_employe_login', 'UNIQUE KEY `uq_employe_login` (`Login_Per`)');

-- Comptes de donnees_test.sql
UPDATE `administrateur` SET `Login_Per` = 'admin'   WHERE `Email_Per` = 'admin@univers-fitness.fr' AND `Login_Per` IS NULL;
UPDATE `employe`        SET `Login_Per` = 'jmoreau' WHERE `Email_Per` = 'employe@univers-fitness.fr' AND `Login_Per` IS NULL;
UPDATE `adherent`       SET `Login_Per` = 'jdupont' WHERE `Email_Per` = 'adherent@univers-fitness.fr' AND `Login_Per` IS NULL;

-- Autres lignes : initiale du prénom + nom en minuscules (ex : Sophie Martin => smartin).
-- Si deux personnes donnent le même identifiant, MySQL refuse (erreur 1062) : corrige l'une à la main.
UPDATE `adherent`       SET `Login_Per` = LOWER(CONCAT(LEFT(`Prenom_Per`, 1), REPLACE(`Nom_Per`, ' ', ''))) WHERE `Login_Per` IS NULL;
UPDATE `administrateur` SET `Login_Per` = LOWER(CONCAT(LEFT(`Prenom_Per`, 1), REPLACE(`Nom_Per`, ' ', ''))) WHERE `Login_Per` IS NULL;
UPDATE `employe`        SET `Login_Per` = LOWER(CONCAT(LEFT(`Prenom_Per`, 1), REPLACE(`Nom_Per`, ' ', ''))) WHERE `Login_Per` IS NULL;

-- ============================================================================================
-- 2. Formules d'abonnement : Essentiel 20 €, Performance 29 €, Illimité 49 € et leurs avantages
-- ============================================================================================
-- Remplace les anciennes formules Mensuel / Trimestriel / Annuel. Les numéros (1, 2, 3) ne changent pas :
-- les adhérents gardent leur lien. Il faut un administrateur dont l'identifiant est « admin » (sinon, ajoute
-- les avantages depuis le menu Abonnements).
-- @formules_deja_la = 1 quand la formule 1 s'appelle déjà « Essentiel » : dans ce cas on ne touche à rien
-- (on ne veut pas écraser les prix ou avantages que tu aurais modifiés depuis le site).
SET @formules_deja_la = (SELECT COUNT(*) FROM `type_abonnement` WHERE `Id_TypeAbo` = 1 AND `Libelle_TypeAbo` = 'Essentiel');

UPDATE `type_abonnement` SET `Libelle_TypeAbo` = 'Essentiel'   WHERE `Id_TypeAbo` = 1 AND @formules_deja_la = 0;
UPDATE `type_abonnement` SET `Libelle_TypeAbo` = 'Performance' WHERE `Id_TypeAbo` = 2 AND @formules_deja_la = 0;
UPDATE `type_abonnement` SET `Libelle_TypeAbo` = 'Illimité'    WHERE `Id_TypeAbo` = 3 AND @formules_deja_la = 0;

UPDATE `prix_abonnement` p JOIN `type_abonnement` t ON t.`Id_PrixAbo` = p.`Id_PrixAbo` SET p.`Prix_Abo` = 20.00 WHERE t.`Id_TypeAbo` = 1 AND @formules_deja_la = 0;
UPDATE `prix_abonnement` p JOIN `type_abonnement` t ON t.`Id_PrixAbo` = p.`Id_PrixAbo` SET p.`Prix_Abo` = 29.00 WHERE t.`Id_TypeAbo` = 2 AND @formules_deja_la = 0;
UPDATE `prix_abonnement` p JOIN `type_abonnement` t ON t.`Id_PrixAbo` = p.`Id_PrixAbo` SET p.`Prix_Abo` = 49.00 WHERE t.`Id_TypeAbo` = 3 AND @formules_deja_la = 0;

DELETE FROM `offre` WHERE `Id_TypeAbo` IN (1, 2, 3) AND @formules_deja_la = 0;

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
WHERE a.`Login_Per` = 'admin' AND @formules_deja_la = 0;

-- ============================================================================================
-- 3. Maintenance du matériel (3 tables)
-- ============================================================================================

CREATE TABLE IF NOT EXISTS `statut_maintenance` (
  `Id_StatutMaint` int(11) NOT NULL AUTO_INCREMENT,
  `Libelle_StatutMaint` varchar(50) NOT NULL,
  PRIMARY KEY (`Id_StatutMaint`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `priorite_maintenance` (
  `Id_PrioriteMaint` int(11) NOT NULL AUTO_INCREMENT,
  `Libelle_PrioriteMaint` varchar(50) NOT NULL,
  PRIMARY KEY (`Id_PrioriteMaint`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `maintenance` (
  `Id_Maint` int(11) NOT NULL AUTO_INCREMENT,
  `Probleme_Maint` varchar(255) NOT NULL,
  `DateDemande_Maint` date NOT NULL,
  `DateFin_Maint` date DEFAULT NULL,
  `Num_Inventaire` int(11) NOT NULL,
  `Id_StatutMaint` int(11) NOT NULL,
  `Id_PrioriteMaint` int(11) NOT NULL,
  PRIMARY KEY (`Id_Maint`),
  KEY `Num_Inventaire` (`Num_Inventaire`),
  KEY `Id_StatutMaint` (`Id_StatutMaint`),
  KEY `Id_PrioriteMaint` (`Id_PrioriteMaint`),
  CONSTRAINT `maintenance_ibfk_1` FOREIGN KEY (`Num_Inventaire`) REFERENCES `materiel` (`Num_Inventaire`),
  CONSTRAINT `maintenance_ibfk_2` FOREIGN KEY (`Id_StatutMaint`) REFERENCES `statut_maintenance` (`Id_StatutMaint`),
  CONSTRAINT `maintenance_ibfk_3` FOREIGN KEY (`Id_PrioriteMaint`) REFERENCES `priorite_maintenance` (`Id_PrioriteMaint`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Listes de référence (INSERT IGNORE : on peut réimporter sans erreur). Ne pas changer ces numéros : le programme s'en sert.
INSERT IGNORE INTO `statut_maintenance` (`Id_StatutMaint`, `Libelle_StatutMaint`) VALUES
(1, 'Ouverte'),
(2, 'Prise en charge'),
(3, 'En attente de pièce'),
(4, 'Terminée');

INSERT IGNORE INTO `priorite_maintenance` (`Id_PrioriteMaint`, `Libelle_PrioriteMaint`) VALUES
(1, 'Basse'),
(2, 'Normale'),
(3, 'Haute'),
(4, 'Urgente');

-- ============================================================================================
-- 4. Journal d'activité et paramètres (2 tables)
-- ============================================================================================

CREATE TABLE IF NOT EXISTS `journal_activite` (
  `Id_Journal` int(11) NOT NULL AUTO_INCREMENT,
  `DateHeure_Journal` datetime NOT NULL,
  `IdPer_Journal` int(11) DEFAULT NULL,
  `Nom_Journal` varchar(100) DEFAULT NULL,
  `Role_Journal` varchar(20) DEFAULT NULL,
  `Action_Journal` varchar(40) NOT NULL,
  `Objet_Journal` varchar(40) DEFAULT NULL,
  `Detail_Journal` varchar(255) DEFAULT NULL,
  `Ip_Journal` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`Id_Journal`),
  KEY `idx_journal_date` (`DateHeure_Journal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `parametre` (
  `Cle_Param` varchar(50) NOT NULL,
  `Valeur_Param` int(11) NOT NULL,
  PRIMARY KEY (`Cle_Param`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `parametre` (`Cle_Param`, `Valeur_Param`) VALUES
('cours_performance', 8),
('avance_max_mois', 3),
('delai_maintenance_mois', 6),
('inactivite_minutes', 120);

-- ============================================================================================
-- 5. Durée et salle d'une activité (2 colonnes ajoutées à `activite`)
-- ============================================================================================
-- Duree_Act : NULL = durée « Libre » (choisie à chaque réservation) ; sinon '45 min', '1 h'...
-- Id_Salle  : NULL = pas de salle imposée ; sinon la salle où l'activité a lieu.
-- Le coach n'a pas besoin de colonne : le lien existe déjà (role_staff.Id_Act, rôle « Coach Zumba » lié à l'activité).
CALL uf_ajouter('COLONNE', 'activite', 'Duree_Act', 'COLUMN `Duree_Act` varchar(50) DEFAULT NULL');
CALL uf_ajouter('COLONNE', 'activite', 'Id_Salle',  'COLUMN `Id_Salle` int(11) DEFAULT NULL');
CALL uf_ajouter('INDEX',   'activite', 'Id_Salle',  'KEY `Id_Salle` (`Id_Salle`)');
CALL uf_ajouter('CLE', 'activite', 'activite_ibfk_1', 'CONSTRAINT `activite_ibfk_1` FOREIGN KEY (`Id_Salle`) REFERENCES `salle` (`Id_Salle`)');

-- ============================================================================================
-- 6. Créneaux créés directement par l'employé (sans réservation)
-- ============================================================================================
-- Avant : un créneau n'existait que lié à une réservation (Id_Res obligatoire), la date et l'heure étaient sur `reservation`.
-- Maintenant :
--   * Id_Res devient facultatif : NULL = créneau créé seul par l'employé, personne n'est encore inscrit ;
--   * Date_Cre / Heure_Cre / Duree_Cre portent la date, l'heure et la durée de ce créneau « seul »
--     (NULL quand le créneau est lié à une réservation : la date vient alors de la réservation).
ALTER TABLE `creneau` MODIFY `Id_Res` int(11) DEFAULT NULL;   -- sans danger si c'est déjà fait
CALL uf_ajouter('COLONNE', 'creneau', 'Date_Cre',  'COLUMN `Date_Cre` date DEFAULT NULL');
CALL uf_ajouter('COLONNE', 'creneau', 'Heure_Cre', 'COLUMN `Heure_Cre` time DEFAULT NULL');
CALL uf_ajouter('COLONNE', 'creneau', 'Duree_Cre', 'COLUMN `Duree_Cre` varchar(50) DEFAULT NULL');

-- ============================================================================================
-- 7. Localisation des salles (cahier des charges §9)
-- ============================================================================================
-- Texte libre, facultatif : « Rez-de-chaussée, aile nord », « 1er étage »...
-- Les équipements regroupés par type (8 vélos, 6 tapis...) ne demandent aucune colonne : on compte le matériel par modèle.
CALL uf_ajouter('COLONNE', 'salle', 'Localisation_Salle', 'COLUMN `Localisation_Salle` varchar(100) DEFAULT NULL');

-- ============================================================================================
-- Fin : on supprime la procédure d'aide
-- ============================================================================================
DROP PROCEDURE IF EXISTS uf_ajouter;
