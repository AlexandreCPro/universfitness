-- ============================================================
-- Migration MCD - Univers Fitness
-- À importer (phpMyAdmin > base univers_fitness > Importer) sur la base
-- EXISTANTE. Ne supprime aucune donnée de personne / adherent / employe /
-- administrateur. Peut être relancé sans danger sauf indication contraire.
-- ============================================================

SET NAMES utf8mb4;

-- 1) Héritage "personne" : adherent / administrateur / employe partagent
--    la clé Id_Per de personne. Supprimer une personne supprime sa ligne
--    fille (mais reste bloqué si l'adhérent a encore des réservations).
ALTER TABLE `adherent`       DROP FOREIGN KEY `adherent_ibfk_1`;
ALTER TABLE `administrateur` DROP FOREIGN KEY `administrateur_ibfk_1`;
ALTER TABLE `employe`        DROP FOREIGN KEY `employe_ibfk_1`;

ALTER TABLE `adherent`
  ADD CONSTRAINT `fk_adherent_personne` FOREIGN KEY (`Id_Per`) REFERENCES `personne` (`Id_Per`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `administrateur`
  ADD CONSTRAINT `fk_administrateur_personne` FOREIGN KEY (`Id_Per`) REFERENCES `personne` (`Id_Per`) ON DELETE CASCADE ON UPDATE CASCADE;
ALTER TABLE `employe`
  ADD CONSTRAINT `fk_employe_personne` FOREIGN KEY (`Id_Per`) REFERENCES `personne` (`Id_Per`) ON DELETE CASCADE ON UPDATE CASCADE;

-- 2) Un email = une personne (plusieurs NULL autorisés).
--    Si cette commande échoue : des emails sont en double, à corriger avant.
ALTER TABLE `personne` ADD UNIQUE KEY `uq_personne_email` (`Email_Per`);

-- 3) Le type d'abonnement est un catalogue (Mensuel, Annuel...) : il ne doit
--    pas pointer vers UN adhérent. C'est l'adhérent qui choisit son type.
ALTER TABLE `adherent` ADD COLUMN `Id_TypeAbo` int(11) DEFAULT NULL AFTER `Id_StatutAdh`;

-- on conserve les liens existants avant de supprimer l'ancienne colonne
UPDATE `adherent` a
  JOIN `type_abonnement` t ON t.`Id_Per` = a.`Id_Per`
   SET a.`Id_TypeAbo` = t.`Id_TypeAbo`;

ALTER TABLE `type_abonnement` DROP FOREIGN KEY `type_abonnement_ibfk_2`;
ALTER TABLE `type_abonnement` DROP KEY `Id_Per`;
ALTER TABLE `type_abonnement` DROP COLUMN `Id_Per`;

ALTER TABLE `adherent`
  ADD KEY `Id_TypeAbo` (`Id_TypeAbo`),
  ADD CONSTRAINT `fk_adherent_typeabo` FOREIGN KEY (`Id_TypeAbo`) REFERENCES `type_abonnement` (`Id_TypeAbo`) ON DELETE SET NULL ON UPDATE CASCADE;

-- 4) Cohérence des dates : la fin ne peut pas précéder l'inscription.
ALTER TABLE `adherent`
  ADD CONSTRAINT `chk_adherent_dates` CHECK (`DateFin_Adh` IS NULL OR `DateIns_Adh` IS NULL OR `DateFin_Adh` >= `DateIns_Adh`);

-- 5) Statuts de base (seulement si la table est vide) : sans eux, le
--    formulaire d'adhérent n'a aucun statut à proposer.
INSERT INTO `statut_adherent` (`Libelle_StatutAdh`)
SELECT x.l FROM (SELECT 'Actif' AS l UNION ALL SELECT 'Expiré' UNION ALL SELECT 'Suspendu') x
WHERE NOT EXISTS (SELECT 1 FROM `statut_adherent`);
