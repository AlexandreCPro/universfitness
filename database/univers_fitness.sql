-- ============================================================
-- Univers Fitness : schéma de la base `univers_fitness`
-- Héritage de Personne (XT) : la table `personne` n'existe plus.
-- Les champs communs (Email_Per, Tel_Per, Nom_Per, Prenom_Per, mdp_personne)
-- sont dans adherent (PK Num_Adh), administrateur (PK Num_Admin) et
-- employe (PK Num_Emp), comme le code de models/Personne.php l'attend.
-- À importer sur une base VIDE (phpMyAdmin > Importer).
-- ============================================================

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 13 oct. 2026 à 16:57
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `univers_fitness`
--

-- --------------------------------------------------------

--
-- Structure de la table `activite`
--

CREATE TABLE `activite` (
  `Id_Act` int(11) NOT NULL,
  `Nom_Act` varchar(50) DEFAULT NULL,
  `Capacite_Act` int(11) DEFAULT NULL,
  `Duree_Act` varchar(50) DEFAULT NULL,
  `Id_Salle` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `activite`
--

INSERT INTO `activite` (`Id_Act`, `Nom_Act`, `Capacite_Act`, `Duree_Act`, `Id_Salle`) VALUES
(6, 'test', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `adherent`
--

CREATE TABLE `adherent` (
  `Num_Adh` int(11) NOT NULL,
  `Email_Per` varchar(50) DEFAULT NULL,
  `Tel_Per` varchar(15) DEFAULT NULL,
  `Nom_Per` varchar(50) DEFAULT NULL,
  `Prenom_Per` varchar(50) DEFAULT NULL,
  `Login_Per` varchar(30) DEFAULT NULL,
  `mdp_personne` varchar(255) DEFAULT NULL,
  `DateIns_Adh` date DEFAULT NULL,
  `DateFin_Adh` date DEFAULT NULL,
  `Id_StatutAdh` int(11) NOT NULL,
  `Id_TypeAbo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `administrateur`
--

CREATE TABLE `administrateur` (
  `Num_Admin` int(11) NOT NULL,
  `Email_Per` varchar(50) DEFAULT NULL,
  `Tel_Per` varchar(15) DEFAULT NULL,
  `Nom_Per` varchar(50) DEFAULT NULL,
  `Prenom_Per` varchar(50) DEFAULT NULL,
  `Login_Per` varchar(30) DEFAULT NULL,
  `mdp_personne` varchar(255) DEFAULT NULL,
  `Id_RoleStaff` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `Id_Cat` int(11) NOT NULL,
  `Libelle_Cat` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `creneau`
--

CREATE TABLE `creneau` (
  `Id_Cre` int(11) NOT NULL,
  `Id_Salle` int(11) NOT NULL,
  `Id_Act` int(11) NOT NULL,
  `Id_Res` int(11) DEFAULT NULL,
  `Date_Cre` date DEFAULT NULL,
  `Heure_Cre` time DEFAULT NULL,
  `Duree_Cre` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `employe`
--

CREATE TABLE `employe` (
  `Num_Emp` int(11) NOT NULL,
  `Email_Per` varchar(50) DEFAULT NULL,
  `Tel_Per` varchar(15) DEFAULT NULL,
  `Nom_Per` varchar(50) DEFAULT NULL,
  `Prenom_Per` varchar(50) DEFAULT NULL,
  `Login_Per` varchar(30) DEFAULT NULL,
  `mdp_personne` varchar(255) DEFAULT NULL,
  `Id_RoleStaff` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `etat_materiel`
--

CREATE TABLE `etat_materiel` (
  `Id_EtatMat` int(11) NOT NULL,
  `Libelle_EtatMat` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `etat_salle`
--

CREATE TABLE `etat_salle` (
  `Id_EtatSalle` int(11) NOT NULL,
  `Libelle_EtatSalle` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `marque`
--

CREATE TABLE `marque` (
  `Id_Mar` int(11) NOT NULL,
  `Nom_Mar` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `materiel`
--

CREATE TABLE `materiel` (
  `Num_Inventaire` int(11) NOT NULL,
  `Nom_Mat` varchar(50) DEFAULT NULL,
  `DateAchat_Mat` date DEFAULT NULL,
  `PrixAchat_Mat` decimal(15,2) DEFAULT NULL,
  `DateDerniereMaintenance_Mat` date DEFAULT NULL,
  `Id_Salle` int(11) NOT NULL,
  `Id_EtatMat` int(11) NOT NULL,
  `Id_Mod` int(11) NOT NULL,
  `Id_Cat` int(11) NOT NULL,
  `Id_Mar` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `modele`
--

CREATE TABLE `modele` (
  `Id_Mod` int(11) NOT NULL,
  `Libelle_Mod` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `offre`
--

CREATE TABLE `offre` (
  `Id_Offre` int(11) NOT NULL,
  `Lib_Offre` varchar(50) DEFAULT NULL,
  `Id_TypeAbo` int(11) DEFAULT NULL,
  `Num_Admin` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `prevoit`
--

CREATE TABLE `prevoit` (
  `Id_Res` int(11) NOT NULL,
  `Num_Adh` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `prix_abonnement`
--

CREATE TABLE `prix_abonnement` (
  `Id_PrixAbo` int(11) NOT NULL,
  `Prix_Abo` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

CREATE TABLE `reservation` (
  `Id_Res` int(11) NOT NULL,
  `Date_Res` date DEFAULT NULL,
  `Heure_Res` time DEFAULT NULL,
  `Duree_Res` varchar(50) DEFAULT NULL,
  `Id_StatutRes` int(11) NOT NULL,
  `Id_Act` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `role_staff`
--

CREATE TABLE `role_staff` (
  `Id_RoleStaff` int(11) NOT NULL,
  `Libelle_Staff` varchar(50) DEFAULT NULL,
  `Id_Act` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `salle`
--

CREATE TABLE `salle` (
  `Id_Salle` int(11) NOT NULL,
  `Nom_Salle` varchar(50) DEFAULT NULL,
  `Capacite_Salle` int(11) DEFAULT NULL,
  `Superficie_Salle` varchar(50) DEFAULT NULL,
  `Id_EtatSalle` int(11) NOT NULL,
  `Localisation_Salle` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `statut_adherent`
--

CREATE TABLE `statut_adherent` (
  `Id_StatutAdh` int(11) NOT NULL,
  `Libelle_StatutAdh` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `statut_reservation`
--

CREATE TABLE `statut_reservation` (
  `Id_StatutRes` int(11) NOT NULL,
  `Libelle_StatutRes` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `type_abonnement`
--

CREATE TABLE `type_abonnement` (
  `Id_TypeAbo` int(11) NOT NULL,
  `Libelle_TypeAbo` varchar(50) DEFAULT NULL,
  `Id_PrixAbo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `activite`
--
ALTER TABLE `activite`
  ADD PRIMARY KEY (`Id_Act`),
  ADD KEY `Id_Salle` (`Id_Salle`);

--
-- Index pour la table `adherent`
--
ALTER TABLE `adherent`
  ADD PRIMARY KEY (`Num_Adh`),
  ADD UNIQUE KEY `uq_adherent_login` (`Login_Per`),
  ADD KEY `Id_StatutAdh` (`Id_StatutAdh`),
  ADD KEY `adherent_ibfk_3` (`Id_TypeAbo`);

--
-- Index pour la table `administrateur`
--
ALTER TABLE `administrateur`
  ADD PRIMARY KEY (`Num_Admin`),
  ADD UNIQUE KEY `uq_administrateur_login` (`Login_Per`),
  ADD KEY `Id_RoleStaff` (`Id_RoleStaff`);

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`Id_Cat`);

--
-- Index pour la table `creneau`
--
ALTER TABLE `creneau`
  ADD PRIMARY KEY (`Id_Cre`),
  ADD KEY `Id_Salle` (`Id_Salle`),
  ADD KEY `Id_Act` (`Id_Act`),
  ADD KEY `Id_Res` (`Id_Res`);

--
-- Index pour la table `employe`
--
ALTER TABLE `employe`
  ADD PRIMARY KEY (`Num_Emp`),
  ADD UNIQUE KEY `uq_employe_login` (`Login_Per`),
  ADD KEY `Id_RoleStaff` (`Id_RoleStaff`);

--
-- Index pour la table `etat_materiel`
--
ALTER TABLE `etat_materiel`
  ADD PRIMARY KEY (`Id_EtatMat`);

--
-- Index pour la table `etat_salle`
--
ALTER TABLE `etat_salle`
  ADD PRIMARY KEY (`Id_EtatSalle`);

--
-- Index pour la table `marque`
--
ALTER TABLE `marque`
  ADD PRIMARY KEY (`Id_Mar`);

--
-- Index pour la table `materiel`
--
ALTER TABLE `materiel`
  ADD PRIMARY KEY (`Num_Inventaire`),
  ADD KEY `Id_Salle` (`Id_Salle`),
  ADD KEY `Id_EtatMat` (`Id_EtatMat`),
  ADD KEY `Id_Mod` (`Id_Mod`),
  ADD KEY `Id_Cat` (`Id_Cat`),
  ADD KEY `Id_Mar` (`Id_Mar`);

--
-- Index pour la table `modele`
--
ALTER TABLE `modele`
  ADD PRIMARY KEY (`Id_Mod`);

--
-- Index pour la table `offre`
--
ALTER TABLE `offre`
  ADD PRIMARY KEY (`Id_Offre`),
  ADD KEY `Id_TypeAbo` (`Id_TypeAbo`),
  ADD KEY `offre_ibfk_2` (`Num_Admin`);

--
-- Index pour la table `prevoit`
--
ALTER TABLE `prevoit`
  ADD PRIMARY KEY (`Num_Adh`,`Id_Res`),
  ADD KEY `Id_Res` (`Id_Res`);

--
-- Index pour la table `prix_abonnement`
--
ALTER TABLE `prix_abonnement`
  ADD PRIMARY KEY (`Id_PrixAbo`);

--
-- Index pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`Id_Res`),
  ADD KEY `Id_StatutRes` (`Id_StatutRes`),
  ADD KEY `Id_Act` (`Id_Act`);

--
-- Index pour la table `role_staff`
--
ALTER TABLE `role_staff`
  ADD PRIMARY KEY (`Id_RoleStaff`),
  ADD KEY `Id_Act` (`Id_Act`);

--
-- Index pour la table `salle`
--
ALTER TABLE `salle`
  ADD PRIMARY KEY (`Id_Salle`),
  ADD KEY `Id_EtatSalle` (`Id_EtatSalle`);

--
-- Index pour la table `statut_adherent`
--
ALTER TABLE `statut_adherent`
  ADD PRIMARY KEY (`Id_StatutAdh`);

--
-- Index pour la table `statut_reservation`
--
ALTER TABLE `statut_reservation`
  ADD PRIMARY KEY (`Id_StatutRes`);

--
-- Index pour la table `type_abonnement`
--
ALTER TABLE `type_abonnement`
  ADD PRIMARY KEY (`Id_TypeAbo`),
  ADD KEY `Id_PrixAbo` (`Id_PrixAbo`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `activite`
--
ALTER TABLE `activite`
  MODIFY `Id_Act` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `adherent`
--
ALTER TABLE `adherent`
  MODIFY `Num_Adh` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `administrateur`
--
ALTER TABLE `administrateur`
  MODIFY `Num_Admin` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `Id_Cat` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `creneau`
--
ALTER TABLE `creneau`
  MODIFY `Id_Cre` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `employe`
--
ALTER TABLE `employe`
  MODIFY `Num_Emp` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `etat_materiel`
--
ALTER TABLE `etat_materiel`
  MODIFY `Id_EtatMat` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `etat_salle`
--
ALTER TABLE `etat_salle`
  MODIFY `Id_EtatSalle` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `marque`
--
ALTER TABLE `marque`
  MODIFY `Id_Mar` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `materiel`
--
ALTER TABLE `materiel`
  MODIFY `Num_Inventaire` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `modele`
--
ALTER TABLE `modele`
  MODIFY `Id_Mod` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `offre`
--
ALTER TABLE `offre`
  MODIFY `Id_Offre` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `prix_abonnement`
--
ALTER TABLE `prix_abonnement`
  MODIFY `Id_PrixAbo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `Id_Res` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `role_staff`
--
ALTER TABLE `role_staff`
  MODIFY `Id_RoleStaff` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `salle`
--
ALTER TABLE `salle`
  MODIFY `Id_Salle` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `statut_adherent`
--
ALTER TABLE `statut_adherent`
  MODIFY `Id_StatutAdh` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `statut_reservation`
--
ALTER TABLE `statut_reservation`
  MODIFY `Id_StatutRes` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `type_abonnement`
--
ALTER TABLE `type_abonnement`
  MODIFY `Id_TypeAbo` int(11) NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `adherent`
--
ALTER TABLE `adherent`
  ADD CONSTRAINT `adherent_ibfk_2` FOREIGN KEY (`Id_StatutAdh`) REFERENCES `statut_adherent` (`Id_StatutAdh`),
  ADD CONSTRAINT `adherent_ibfk_3` FOREIGN KEY (`Id_TypeAbo`) REFERENCES `type_abonnement` (`Id_TypeAbo`);

--
-- Contraintes pour la table `administrateur`
--
ALTER TABLE `administrateur`
  ADD CONSTRAINT `administrateur_ibfk_2` FOREIGN KEY (`Id_RoleStaff`) REFERENCES `role_staff` (`Id_RoleStaff`);

--
-- Contraintes pour la table `creneau`
--
ALTER TABLE `creneau`
  ADD CONSTRAINT `creneau_ibfk_1` FOREIGN KEY (`Id_Salle`) REFERENCES `salle` (`Id_Salle`),
  ADD CONSTRAINT `creneau_ibfk_2` FOREIGN KEY (`Id_Act`) REFERENCES `activite` (`Id_Act`),
  ADD CONSTRAINT `creneau_ibfk_3` FOREIGN KEY (`Id_Res`) REFERENCES `reservation` (`Id_Res`);

--
-- Contraintes pour la table `employe`
--
ALTER TABLE `employe`
  ADD CONSTRAINT `employe_ibfk_2` FOREIGN KEY (`Id_RoleStaff`) REFERENCES `role_staff` (`Id_RoleStaff`);

--
-- Contraintes pour la table `materiel`
--
ALTER TABLE `materiel`
  ADD CONSTRAINT `materiel_ibfk_1` FOREIGN KEY (`Id_Salle`) REFERENCES `salle` (`Id_Salle`),
  ADD CONSTRAINT `materiel_ibfk_2` FOREIGN KEY (`Id_EtatMat`) REFERENCES `etat_materiel` (`Id_EtatMat`),
  ADD CONSTRAINT `materiel_ibfk_3` FOREIGN KEY (`Id_Mod`) REFERENCES `modele` (`Id_Mod`),
  ADD CONSTRAINT `materiel_ibfk_4` FOREIGN KEY (`Id_Cat`) REFERENCES `categorie` (`Id_Cat`),
  ADD CONSTRAINT `materiel_ibfk_5` FOREIGN KEY (`Id_Mar`) REFERENCES `marque` (`Id_Mar`);

--
-- Contraintes pour la table `offre`
--
ALTER TABLE `offre`
  ADD CONSTRAINT `offre_ibfk_1` FOREIGN KEY (`Id_TypeAbo`) REFERENCES `type_abonnement` (`Id_TypeAbo`),
  ADD CONSTRAINT `offre_ibfk_2` FOREIGN KEY (`Num_Admin`) REFERENCES `administrateur` (`Num_Admin`);

--
-- Contraintes pour la table `prevoit`
--
ALTER TABLE `prevoit`
  ADD CONSTRAINT `prevoit_ibfk_1` FOREIGN KEY (`Num_Adh`) REFERENCES `adherent` (`Num_Adh`),
  ADD CONSTRAINT `prevoit_ibfk_2` FOREIGN KEY (`Id_Res`) REFERENCES `reservation` (`Id_Res`);

--
-- Contraintes pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `reservation_ibfk_1` FOREIGN KEY (`Id_StatutRes`) REFERENCES `statut_reservation` (`Id_StatutRes`),
  ADD CONSTRAINT `reservation_ibfk_2` FOREIGN KEY (`Id_Act`) REFERENCES `activite` (`Id_Act`);

--
-- Contraintes pour la table `role_staff`
--
ALTER TABLE `role_staff`
  ADD CONSTRAINT `role_staff_ibfk_1` FOREIGN KEY (`Id_Act`) REFERENCES `activite` (`Id_Act`);

--
-- Contraintes pour la table `salle`
--
ALTER TABLE `salle`
  ADD CONSTRAINT `salle_ibfk_1` FOREIGN KEY (`Id_EtatSalle`) REFERENCES `etat_salle` (`Id_EtatSalle`);

--
-- Contraintes pour la table `type_abonnement`
--
ALTER TABLE `type_abonnement`
  ADD CONSTRAINT `type_abonnement_ibfk_1` FOREIGN KEY (`Id_PrixAbo`) REFERENCES `prix_abonnement` (`Id_PrixAbo`);

--
-- Données de base
-- Le formulaire adhérent exige un statut ET un type d'abonnement : il faut
-- donc au moins un statut et un type en base. Prix et types = EXEMPLES à adapter.
--
INSERT INTO `statut_adherent` (`Libelle_StatutAdh`) VALUES
('Actif'),
('Expiré'),
('Suspendu');

-- Les 3 formules du site (prix par mois, sans engagement). Leurs avantages (table `offre`) sont dans donnees_test.sql
-- car chaque offre garde l'administrateur qui l'a créée : ils s'ajoutent aussi depuis le menu « Abonnements ».
INSERT INTO `prix_abonnement` (`Id_PrixAbo`, `Prix_Abo`) VALUES
(1, 20.00),
(2, 29.00),
(3, 49.00);

INSERT INTO `type_abonnement` (`Id_TypeAbo`, `Libelle_TypeAbo`, `Id_PrixAbo`) VALUES
(1, 'Essentiel', 1),
(2, 'Performance', 2),
(3, 'Illimité', 3);

-- Listes de référence nécessaires aux formulaires (salles, matériel, réservations, rôles).
-- INSERT IGNORE : sans effet si les lignes existent déjà (on peut donc réimporter sans erreur).
INSERT IGNORE INTO `etat_salle` (`Id_EtatSalle`, `Libelle_EtatSalle`) VALUES
(1, 'Ouverte'),
(2, 'Fermée');

INSERT IGNORE INTO `etat_materiel` (`Id_EtatMat`, `Libelle_EtatMat`) VALUES
(1, 'Disponible'),
(2, 'Maintenance'),
(3, 'Hors service');

INSERT IGNORE INTO `statut_reservation` (`Id_StatutRes`, `Libelle_StatutRes`) VALUES
(1, 'Réservée'),
(2, 'Annulée'),
(3, 'Présente'),
(4, 'Absente');

INSERT IGNORE INTO `role_staff` (`Id_RoleStaff`, `Libelle_Staff`, `Id_Act`) VALUES
(1, 'Administrateur', NULL),
(2, 'Accueil', NULL),
(3, 'Coach', NULL);

INSERT IGNORE INTO `categorie` (`Id_Cat`, `Libelle_Cat`) VALUES
(1, 'Cardio'),
(2, 'Musculation'),
(3, 'Accessoires');

INSERT IGNORE INTO `marque` (`Id_Mar`, `Nom_Mar`) VALUES
(1, 'Technogym'),
(2, 'Life Fitness'),
(3, 'Decathlon');

INSERT IGNORE INTO `modele` (`Id_Mod`, `Libelle_Mod`) VALUES
(1, 'Vélo elliptique'),
(2, 'Tapis de course'),
(3, 'Banc de musculation'),
(4, 'Vélo de cycling'),
(5, 'Haltères');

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

-- ============================================================
-- Journal d'activité et paramètres (ajout au MCD : 2 tables)
-- journal_activite : qui a fait quoi et quand. Pas de clé étrangère : une ligne du journal doit rester
--   même si la personne ou l'objet concerné est supprimé ensuite (c'est une trace, pas une relation).
-- parametre : réglages de l'application modifiables par l'administrateur (clé -> valeur entière).
--   Les bornes (min / max) sont dans le code (models/Parametre.php), pas dans la base.
-- ============================================================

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

-- Contrainte de la salle d'une activité (créée après la table `salle`)
ALTER TABLE `activite`
  ADD CONSTRAINT `activite_ibfk_1` FOREIGN KEY (`Id_Salle`) REFERENCES `salle` (`Id_Salle`);

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
