-- Données de démonstration : comptes de connexion + de quoi remplir le tableau de bord.
-- À importer UNE SEULE FOIS, après univers_fitness.sql (et communes.sql).
-- Les dates sont relatives à aujourd'hui (CURDATE) : le tableau de bord est toujours "vivant".
--
-- COMPTES DE TEST (à supprimer avant une vraie mise en ligne) :
--   admin     / admin123     -> administrateur
--   jmoreau   / employe123   -> employé
--   jdupont   / adherent123  -> adhérent
--   lrossi    / employe123   -> employé, coach Yoga
--   clopez    / employe123   -> employé, coach Zumba
-- (les mots de passe sont stockés hachés avec password_hash, jamais en clair)

-- Tables de référence
INSERT IGNORE INTO `role_staff` (`Id_RoleStaff`, `Libelle_Staff`, `Id_Act`) VALUES
(1, 'Administrateur', NULL),
(2, 'Accueil', NULL),
(3, 'Coach', NULL);

INSERT IGNORE INTO `etat_materiel` (`Id_EtatMat`, `Libelle_EtatMat`) VALUES
(1, 'Disponible'),
(2, 'Maintenance'),
(3, 'Hors service');

INSERT IGNORE INTO `etat_salle` (`Id_EtatSalle`, `Libelle_EtatSalle`) VALUES
(1, 'Ouverte'),
(2, 'Fermée');

INSERT IGNORE INTO `statut_reservation` (`Id_StatutRes`, `Libelle_StatutRes`) VALUES
(1, 'Réservée'),
(2, 'Annulée'),
(3, 'Présente'),
(4, 'Absente');

INSERT IGNORE INTO `categorie` (`Id_Cat`, `Libelle_Cat`) VALUES
(1, 'Cardio'),
(2, 'Musculation');

INSERT IGNORE INTO `marque` (`Id_Mar`, `Nom_Mar`) VALUES
(1, 'Technogym'),
(2, 'Life Fitness');

INSERT IGNORE INTO `modele` (`Id_Mod`, `Libelle_Mod`) VALUES
(1, 'Vélo elliptique'),
(2, 'Tapis de course'),
(3, 'Banc de musculation');

INSERT INTO `salle` (`Id_Salle`, `Nom_Salle`, `Capacite_Salle`, `Superficie_Salle`, `Id_EtatSalle`, `Localisation_Salle`) VALUES
(1, 'Salle cardio', 30, '120 m²', 1, 'Rez-de-chaussée, aile nord'),
(2, 'Salle musculation', 25, '150 m²', 1, 'Rez-de-chaussée, aile sud'),
(3, 'Salle cours collectifs', 25, '100 m²', 1, '1er étage');

-- Activités du cahier des charges (la ligne "test" de l'ancien jeu d'essai, id 6, reste en place)
-- Duree_Act : NULL = durée libre (choisie à la réservation) ; Id_Salle : salle où l'activité a lieu
INSERT INTO `activite` (`Id_Act`, `Nom_Act`, `Capacite_Act`, `Duree_Act`, `Id_Salle`) VALUES
(1, 'Musculation', 20, NULL,     2),
(2, 'Fitness', 20, '1 h',        3),
(3, 'Cross-training', 15, '1 h', 3),
(4, 'Yoga', 15, '1 h',           3),
(5, 'Cycling', 20, '45 min',     1),
(7, 'Zumba', 25, '1 h',          3);

-- Un rôle « coach » par activité (role_staff.Id_Act) : c'est le lien entre un coach et son activité
-- (après les activités, à cause de la clé étrangère)
INSERT IGNORE INTO `role_staff` (`Id_RoleStaff`, `Libelle_Staff`, `Id_Act`) VALUES
(4, 'Coach Yoga', 4),
(5, 'Coach Zumba', 7);

-- Matériel (exemple du cahier des charges)
INSERT INTO `materiel` (`Num_Inventaire`, `Nom_Mat`, `DateAchat_Mat`, `PrixAchat_Mat`, `DateDerniereMaintenance_Mat`, `Id_Salle`, `Id_EtatMat`, `Id_Mod`, `Id_Cat`, `Id_Mar`) VALUES
(1, 'MAT-001', '2024-09-01', 2500.00, '2026-06-10', 1, 1, 1, 1, 1),
(2, 'MAT-002', '2024-09-01', 2500.00, '2026-10-15', 1, 2, 1, 1, 1),
(3, 'MAT-003', '2023-05-12',  900.00, '2026-03-02', 2, 1, 3, 2, 2),
(4, 'MAT-004', '2022-02-20', 3200.00, '2026-01-18', 1, 3, 2, 1, 1),
(5, 'MAT-005', '2024-01-08', 3200.00, '2026-08-21', 1, 1, 2, 1, 2),
(6, 'MAT-006', '2023-11-30',  950.00, '2026-05-05', 2, 2, 3, 2, 2);

-- Maintenance : 2 demandes en cours (MAT-002 et MAT-006 sont donc à l'état « Maintenance ») + 3 demandes terminées (historique)
INSERT INTO `maintenance` (`Probleme_Maint`, `DateDemande_Maint`, `DateFin_Maint`, `Num_Inventaire`, `Id_StatutMaint`, `Id_PrioriteMaint`) VALUES
('Courroie qui patine, le vélo saute', CURDATE() - INTERVAL 3 DAY, NULL, 2, 2, 3),
('Réglage du dossier bloqué, pièce commandée', CURDATE() - INTERVAL 8 DAY, NULL, 6, 3, 2),
('Écran qui ne s''allume plus', '2026-06-08', '2026-06-10', 1, 4, 1),
('Révision annuelle', '2026-02-25', '2026-03-02', 3, 4, 2),
('Moteur grillé : réparation impossible, mis hors service', '2026-01-10', '2026-01-18', 4, 4, 3);

-- Adhérents de démonstration (mot de passe de tous : adherent123)
INSERT INTO `adherent` (`Email_Per`, `Tel_Per`, `Nom_Per`, `Prenom_Per`, `Login_Per`, `mdp_personne`, `DateIns_Adh`, `DateFin_Adh`, `Id_StatutAdh`, `Id_TypeAbo`) VALUES
('adherent@univers-fitness.fr', '0600000001', 'Dupont', 'Jean', 'jdupont',   '$2y$10$Nest1oQQf.ExjRw.OR3/0.mpYhDArcQI19xrvoJidk4NtCWHd7eG.', CURDATE() - INTERVAL 60 DAY,  CURDATE() + INTERVAL 20 DAY,  1, 2),
('sophie.martin@test.fr',       '0600000002', 'Martin', 'Sophie', 'smartin', '$2y$10$Nest1oQQf.ExjRw.OR3/0.mpYhDArcQI19xrvoJidk4NtCWHd7eG.', CURDATE() - INTERVAL 200 DAY, CURDATE() + INTERVAL 165 DAY, 1, 3),
('karim.benali@test.fr',        '0600000003', 'Benali', 'Karim', 'kbenali',  '$2y$10$Nest1oQQf.ExjRw.OR3/0.mpYhDArcQI19xrvoJidk4NtCWHd7eG.', CURDATE() - INTERVAL 400 DAY, CURDATE() - INTERVAL 35 DAY,  2, 3),
('lea.petit@test.fr',           '0600000004', 'Petit',  'Léa', 'lpetit',    '$2y$10$Nest1oQQf.ExjRw.OR3/0.mpYhDArcQI19xrvoJidk4NtCWHd7eG.', CURDATE() - INTERVAL 15 DAY,  CURDATE() + INTERVAL 75 DAY,  1, 2),
('hugo.roux@test.fr',           '0600000005', 'Roux',   'Hugo', 'hroux',   '$2y$10$Nest1oQQf.ExjRw.OR3/0.mpYhDArcQI19xrvoJidk4NtCWHd7eG.', CURDATE() - INTERVAL 90 DAY,  CURDATE() + INTERVAL 5 DAY,   3, 1);

-- Comptes staff
INSERT INTO `administrateur` (`Email_Per`, `Tel_Per`, `Nom_Per`, `Prenom_Per`, `Login_Per`, `mdp_personne`, `Id_RoleStaff`) VALUES
('admin@univers-fitness.fr', '0600000010', 'Admin', 'Alex', 'admin', '$2y$10$Yn9H1a6dZYqV2HbteWm8eOWXLcWQzbjAagcU7zsGlVbofiWP4EaIe', 1);

-- Avantages des 3 formules (créés par l'administrateur « admin »)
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

INSERT INTO `employe` (`Email_Per`, `Tel_Per`, `Nom_Per`, `Prenom_Per`, `Login_Per`, `mdp_personne`, `Id_RoleStaff`) VALUES
('employe@univers-fitness.fr', '0600000020', 'Moreau', 'Julie', 'jmoreau', '$2y$10$b8YfW4Fq8sNajVbnDsmwxuVuK38eWO7.w7obYxV3zLoKXM.wU/eyK', 2),
-- Les 2 coachs (mot de passe : employe123, comme jmoreau) : leur rôle est lié à une activité (role_staff.Id_Act)
('lina.rossi@univers-fitness.fr', '0600000021', 'Rossi', 'Lina', 'lrossi', '$2y$10$b8YfW4Fq8sNajVbnDsmwxuVuK38eWO7.w7obYxV3zLoKXM.wU/eyK', 4),
('clara.lopez@univers-fitness.fr', '0600000022', 'Lopez', 'Clara', 'clopez', '$2y$10$b8YfW4Fq8sNajVbnDsmwxuVuK38eWO7.w7obYxV3zLoKXM.wU/eyK', 5);

-- Réservations (statut 1 = Réservée, 3 = Présente, 2 = Annulée) réparties sur les 7 derniers jours
INSERT INTO `reservation` (`Id_Res`, `Date_Res`, `Heure_Res`, `Duree_Res`, `Id_StatutRes`, `Id_Act`) VALUES
(1,  CURDATE(),                  '09:00:00', '1 h',    1, 4),
(2,  CURDATE(),                  '12:30:00', '1 h',    1, 3),
(3,  CURDATE(),                  '18:00:00', '1 h',    1, 2),
(4,  CURDATE(),                  '19:00:00', '45 min', 1, 5),
(5,  CURDATE() - INTERVAL 1 DAY, '18:00:00', '1 h',    3, 4),
(6,  CURDATE() - INTERVAL 1 DAY, '19:00:00', '1 h',    3, 2),
(7,  CURDATE() - INTERVAL 2 DAY, '18:00:00', '1 h',    3, 3),
(8,  CURDATE() - INTERVAL 2 DAY, '10:00:00', '45 min', 2, 5),
(9,  CURDATE() - INTERVAL 3 DAY, '18:00:00', '1 h',    3, 4),
(10, CURDATE() - INTERVAL 3 DAY, '19:00:00', '1 h',    3, 4),
(11, CURDATE() - INTERVAL 3 DAY, '12:00:00', '1 h',    3, 2),
(12, CURDATE() - INTERVAL 4 DAY, '18:00:00', '1 h',    3, 3),
(13, CURDATE() - INTERVAL 5 DAY, '18:00:00', '45 min', 3, 5),
(14, CURDATE() - INTERVAL 5 DAY, '19:00:00', '1 h',    4, 2),
(15, CURDATE() - INTERVAL 6 DAY, '09:00:00', '1 h',    3, 1);

-- Un créneau = une activité dans une salle, lié à sa réservation
INSERT INTO `creneau` (`Id_Salle`, `Id_Act`, `Id_Res`) VALUES
(3, 4, 1),
(3, 3, 2),
(3, 2, 3),
(1, 5, 4),
(3, 4, 5),
(3, 2, 6),
(3, 3, 7),
(3, 4, 9),
(2, 1, 15);
