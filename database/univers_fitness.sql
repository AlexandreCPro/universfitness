-- Univers Fitness : schéma complet (MCD corrigé), à importer sur une base VIDE.
-- Pour une base existante, utiliser database/migration_mcd.sql.

CREATE DATABASE IF NOT EXISTS `univers_fitness` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `univers_fitness`;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

/*M!999999\- enable the sandbox mode */ 
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `activite` (
  `Id_Act` int(11) NOT NULL AUTO_INCREMENT,
  `Nom_Act` varchar(50) DEFAULT NULL,
  `Capacite_Act` int(11) DEFAULT NULL,
  PRIMARY KEY (`Id_Act`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `adherent` (
  `Id_Per` int(11) NOT NULL,
  `Num_Adh` int(11) NOT NULL AUTO_INCREMENT,
  `DateIns_Adh` date DEFAULT NULL,
  `DateFin_Adh` date DEFAULT NULL,
  `Id_StatutAdh` int(11) NOT NULL,
  `Id_TypeAbo` int(11) DEFAULT NULL,
  PRIMARY KEY (`Id_Per`),
  UNIQUE KEY `Num_Adh` (`Num_Adh`),
  KEY `Id_StatutAdh` (`Id_StatutAdh`),
  KEY `Id_TypeAbo` (`Id_TypeAbo`),
  CONSTRAINT `adherent_ibfk_2` FOREIGN KEY (`Id_StatutAdh`) REFERENCES `statut_adherent` (`Id_StatutAdh`),
  CONSTRAINT `fk_adherent_personne` FOREIGN KEY (`Id_Per`) REFERENCES `personne` (`Id_Per`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_adherent_typeabo` FOREIGN KEY (`Id_TypeAbo`) REFERENCES `type_abonnement` (`Id_TypeAbo`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `chk_adherent_dates` CHECK (`DateFin_Adh` is null or `DateIns_Adh` is null or `DateFin_Adh` >= `DateIns_Adh`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `administrateur` (
  `Id_Per` int(11) NOT NULL,
  `Num_Admin` int(11) NOT NULL AUTO_INCREMENT,
  `Id_RoleStaff` int(11) NOT NULL,
  PRIMARY KEY (`Id_Per`),
  UNIQUE KEY `Num_Admin` (`Num_Admin`),
  KEY `Id_RoleStaff` (`Id_RoleStaff`),
  CONSTRAINT `administrateur_ibfk_2` FOREIGN KEY (`Id_RoleStaff`) REFERENCES `role_staff` (`Id_RoleStaff`),
  CONSTRAINT `fk_administrateur_personne` FOREIGN KEY (`Id_Per`) REFERENCES `personne` (`Id_Per`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorie` (
  `Id_Cat` int(11) NOT NULL AUTO_INCREMENT,
  `Libelle_Cat` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`Id_Cat`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `creneau` (
  `Id_Cre` int(11) NOT NULL AUTO_INCREMENT,
  `Id_Salle` int(11) NOT NULL,
  `Id_Act` int(11) NOT NULL,
  `Id_Res` int(11) NOT NULL,
  PRIMARY KEY (`Id_Cre`),
  KEY `Id_Salle` (`Id_Salle`),
  KEY `Id_Act` (`Id_Act`),
  KEY `Id_Res` (`Id_Res`),
  CONSTRAINT `creneau_ibfk_1` FOREIGN KEY (`Id_Salle`) REFERENCES `salle` (`Id_Salle`),
  CONSTRAINT `creneau_ibfk_2` FOREIGN KEY (`Id_Act`) REFERENCES `activite` (`Id_Act`),
  CONSTRAINT `creneau_ibfk_3` FOREIGN KEY (`Id_Res`) REFERENCES `reservation` (`Id_Res`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `employe` (
  `Id_Per` int(11) NOT NULL,
  `Num_Emp` int(11) NOT NULL AUTO_INCREMENT,
  `Id_RoleStaff` int(11) NOT NULL,
  PRIMARY KEY (`Id_Per`),
  UNIQUE KEY `Num_Emp` (`Num_Emp`),
  KEY `Id_RoleStaff` (`Id_RoleStaff`),
  CONSTRAINT `employe_ibfk_2` FOREIGN KEY (`Id_RoleStaff`) REFERENCES `role_staff` (`Id_RoleStaff`),
  CONSTRAINT `fk_employe_personne` FOREIGN KEY (`Id_Per`) REFERENCES `personne` (`Id_Per`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `etat_materiel` (
  `Id_EtatMat` int(11) NOT NULL AUTO_INCREMENT,
  `Libelle_EtatMat` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`Id_EtatMat`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `etat_salle` (
  `Id_EtatSalle` int(11) NOT NULL AUTO_INCREMENT,
  `Libelle_EtatSalle` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`Id_EtatSalle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `marque` (
  `Id_Mar` int(11) NOT NULL AUTO_INCREMENT,
  `Nom_Mar` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`Id_Mar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `materiel` (
  `Num_Inventaire` int(11) NOT NULL AUTO_INCREMENT,
  `Nom_Mat` varchar(50) DEFAULT NULL,
  `DateAchat_Mat` date DEFAULT NULL,
  `PrixAchat_Mat` decimal(15,2) DEFAULT NULL,
  `DateDerniereMaintenance_Mat` date DEFAULT NULL,
  `Id_Salle` int(11) NOT NULL,
  `Id_EtatMat` int(11) NOT NULL,
  `Id_Mod` int(11) NOT NULL,
  `Id_Cat` int(11) NOT NULL,
  `Id_Mar` int(11) NOT NULL,
  PRIMARY KEY (`Num_Inventaire`),
  KEY `Id_Salle` (`Id_Salle`),
  KEY `Id_EtatMat` (`Id_EtatMat`),
  KEY `Id_Mod` (`Id_Mod`),
  KEY `Id_Cat` (`Id_Cat`),
  KEY `Id_Mar` (`Id_Mar`),
  CONSTRAINT `materiel_ibfk_1` FOREIGN KEY (`Id_Salle`) REFERENCES `salle` (`Id_Salle`),
  CONSTRAINT `materiel_ibfk_2` FOREIGN KEY (`Id_EtatMat`) REFERENCES `etat_materiel` (`Id_EtatMat`),
  CONSTRAINT `materiel_ibfk_3` FOREIGN KEY (`Id_Mod`) REFERENCES `modele` (`Id_Mod`),
  CONSTRAINT `materiel_ibfk_4` FOREIGN KEY (`Id_Cat`) REFERENCES `categorie` (`Id_Cat`),
  CONSTRAINT `materiel_ibfk_5` FOREIGN KEY (`Id_Mar`) REFERENCES `marque` (`Id_Mar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `modele` (
  `Id_Mod` int(11) NOT NULL AUTO_INCREMENT,
  `Libelle_Mod` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`Id_Mod`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `offre` (
  `Id_Offre` int(11) NOT NULL AUTO_INCREMENT,
  `Lib_Offre` varchar(50) DEFAULT NULL,
  `Id_TypeAbo` int(11) DEFAULT NULL,
  `Id_Per` int(11) NOT NULL,
  PRIMARY KEY (`Id_Offre`),
  KEY `Id_TypeAbo` (`Id_TypeAbo`),
  KEY `Id_Per` (`Id_Per`),
  CONSTRAINT `offre_ibfk_1` FOREIGN KEY (`Id_TypeAbo`) REFERENCES `type_abonnement` (`Id_TypeAbo`),
  CONSTRAINT `offre_ibfk_2` FOREIGN KEY (`Id_Per`) REFERENCES `administrateur` (`Id_Per`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personne` (
  `Id_Per` int(11) NOT NULL AUTO_INCREMENT,
  `Email_Per` varchar(50) DEFAULT NULL,
  `Tel_Per` varchar(15) DEFAULT NULL,
  `Nom_Per` varchar(50) DEFAULT NULL,
  `Prenom_Per` varchar(50) DEFAULT NULL,
  `mdp_personne` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`Id_Per`),
  UNIQUE KEY `uq_personne_email` (`Email_Per`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `prevoit` (
  `Id_Per` int(11) NOT NULL,
  `Id_Res` int(11) NOT NULL,
  PRIMARY KEY (`Id_Per`,`Id_Res`),
  KEY `Id_Res` (`Id_Res`),
  CONSTRAINT `prevoit_ibfk_1` FOREIGN KEY (`Id_Per`) REFERENCES `adherent` (`Id_Per`),
  CONSTRAINT `prevoit_ibfk_2` FOREIGN KEY (`Id_Res`) REFERENCES `reservation` (`Id_Res`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `prix_abonnement` (
  `Id_PrixAbo` int(11) NOT NULL AUTO_INCREMENT,
  `Prix_Abo` decimal(15,2) DEFAULT NULL,
  PRIMARY KEY (`Id_PrixAbo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservation` (
  `Id_Res` int(11) NOT NULL AUTO_INCREMENT,
  `Date_Res` date DEFAULT NULL,
  `Heure_Res` time DEFAULT NULL,
  `Duree_Res` varchar(50) DEFAULT NULL,
  `Id_StatutRes` int(11) NOT NULL,
  `Id_Act` int(11) NOT NULL,
  PRIMARY KEY (`Id_Res`),
  KEY `Id_StatutRes` (`Id_StatutRes`),
  KEY `Id_Act` (`Id_Act`),
  CONSTRAINT `reservation_ibfk_1` FOREIGN KEY (`Id_StatutRes`) REFERENCES `statut_reservation` (`Id_StatutRes`),
  CONSTRAINT `reservation_ibfk_2` FOREIGN KEY (`Id_Act`) REFERENCES `activite` (`Id_Act`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_staff` (
  `Id_RoleStaff` int(11) NOT NULL AUTO_INCREMENT,
  `Libelle_Staff` varchar(50) DEFAULT NULL,
  `Id_Act` int(11) DEFAULT NULL,
  PRIMARY KEY (`Id_RoleStaff`),
  KEY `Id_Act` (`Id_Act`),
  CONSTRAINT `role_staff_ibfk_1` FOREIGN KEY (`Id_Act`) REFERENCES `activite` (`Id_Act`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `salle` (
  `Id_Salle` int(11) NOT NULL AUTO_INCREMENT,
  `Nom_Salle` varchar(50) DEFAULT NULL,
  `Capacite_Salle` int(11) DEFAULT NULL,
  `Superficie_Salle` varchar(50) DEFAULT NULL,
  `Id_EtatSalle` int(11) NOT NULL,
  PRIMARY KEY (`Id_Salle`),
  KEY `Id_EtatSalle` (`Id_EtatSalle`),
  CONSTRAINT `salle_ibfk_1` FOREIGN KEY (`Id_EtatSalle`) REFERENCES `etat_salle` (`Id_EtatSalle`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `statut_adherent` (
  `Id_StatutAdh` int(11) NOT NULL AUTO_INCREMENT,
  `Libelle_StatutAdh` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`Id_StatutAdh`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `statut_reservation` (
  `Id_StatutRes` int(11) NOT NULL AUTO_INCREMENT,
  `Libelle_StatutRes` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`Id_StatutRes`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `type_abonnement` (
  `Id_TypeAbo` int(11) NOT NULL AUTO_INCREMENT,
  `Libelle_TypeAbo` varchar(50) DEFAULT NULL,
  `Id_PrixAbo` int(11) NOT NULL,
  PRIMARY KEY (`Id_TypeAbo`),
  KEY `Id_PrixAbo` (`Id_PrixAbo`),
  CONSTRAINT `type_abonnement_ibfk_1` FOREIGN KEY (`Id_PrixAbo`) REFERENCES `prix_abonnement` (`Id_PrixAbo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET FOREIGN_KEY_CHECKS = 1;

-- Statuts de base
INSERT INTO `statut_adherent` (`Libelle_StatutAdh`) VALUES ('Actif'), ('Expiré'), ('Suspendu');
