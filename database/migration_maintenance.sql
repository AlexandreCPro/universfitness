-- Migration : maintenance du matériel (3 nouvelles tables).
-- À importer UNE FOIS sur une base déjà créée avec l'ancienne version de univers_fitness.sql.
-- (Une base neuve n'en a pas besoin : univers_fitness.sql contient déjà ces tables.)

-- ============================================================
-- Maintenance du matériel (ajout au MCD : 3 tables)
-- Une demande de maintenance = un problème sur UN équipement, avec une priorité
-- et un statut (Ouverte -> Prise en charge -> En attente de pièce -> Terminée).
-- Les demandes ne sont jamais supprimées : elles forment l'historique de l'équipement.
-- ============================================================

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
