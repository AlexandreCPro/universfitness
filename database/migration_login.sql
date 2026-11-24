-- Migration : ajoute l'identifiant de connexion (Login_Per) aux 3 tables si ta base existe déjà.
-- À importer UNE SEULE FOIS. (Base neuve : univers_fitness.sql contient déjà la colonne, ne rien faire.)

ALTER TABLE `adherent`       ADD COLUMN `Login_Per` varchar(30) DEFAULT NULL AFTER `Prenom_Per`, ADD UNIQUE KEY `uq_adherent_login` (`Login_Per`);
ALTER TABLE `administrateur` ADD COLUMN `Login_Per` varchar(30) DEFAULT NULL AFTER `Prenom_Per`, ADD UNIQUE KEY `uq_administrateur_login` (`Login_Per`);
ALTER TABLE `employe`        ADD COLUMN `Login_Per` varchar(30) DEFAULT NULL AFTER `Prenom_Per`, ADD UNIQUE KEY `uq_employe_login` (`Login_Per`);

-- Comptes de donnees_test.sql
UPDATE `administrateur` SET `Login_Per` = 'admin'   WHERE `Email_Per` = 'admin@univers-fitness.fr';
UPDATE `employe`        SET `Login_Per` = 'jmoreau' WHERE `Email_Per` = 'employe@univers-fitness.fr';
UPDATE `adherent`       SET `Login_Per` = 'jdupont' WHERE `Email_Per` = 'adherent@univers-fitness.fr';

-- Autres lignes : initiale du prénom + nom en minuscules (ex : Sophie Martin => smartin).
-- Si deux personnes donnent le même identifiant, MySQL refuse (erreur 1062) : corrige l'une à la main.
UPDATE `adherent`       SET `Login_Per` = LOWER(CONCAT(LEFT(`Prenom_Per`, 1), REPLACE(`Nom_Per`, ' ', ''))) WHERE `Login_Per` IS NULL;
UPDATE `administrateur` SET `Login_Per` = LOWER(CONCAT(LEFT(`Prenom_Per`, 1), REPLACE(`Nom_Per`, ' ', ''))) WHERE `Login_Per` IS NULL;
UPDATE `employe`        SET `Login_Per` = LOWER(CONCAT(LEFT(`Prenom_Per`, 1), REPLACE(`Nom_Per`, ' ', ''))) WHERE `Login_Per` IS NULL;
