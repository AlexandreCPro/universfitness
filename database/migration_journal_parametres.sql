-- Migration : journal d'activité et paramètres (2 nouvelles tables).
-- À importer UNE FOIS sur une base déjà créée avec l'ancienne version de univers_fitness.sql.
-- (Une base neuve n'en a pas besoin : univers_fitness.sql contient déjà ces tables.)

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
