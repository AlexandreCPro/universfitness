-- ============================================================
-- Trigger : contrôle de la capacité d'une activité (entre 1 et 500)
--
-- Le site PHP vérifie déjà ce point (Activite::errors()). Le trigger est
-- une 2e barrière, DANS la base : même si on ajoute une activité directement
-- dans phpMyAdmin, une capacité invalide est refusée.
--
-- À importer UNE FOIS dans phpMyAdmin (onglet Importer) après univers_fitness.sql.
-- Le fichier peut être réimporté sans erreur (DROP TRIGGER IF EXISTS).
--
-- BEFORE  = le contrôle se fait AVANT l'écriture (on peut donc la refuser)
-- NEW     = la nouvelle valeur que l'on essaie d'écrire
-- SIGNAL  = provoque une erreur : la requête est annulée
-- ============================================================

DROP TRIGGER IF EXISTS verif_capacite_activite_insert;
DROP TRIGGER IF EXISTS verif_capacite_activite_update;

DELIMITER //

-- À l'ajout d'une activité
CREATE TRIGGER verif_capacite_activite_insert
BEFORE INSERT ON activite
FOR EACH ROW
BEGIN
    IF NEW.Capacite_Act IS NULL OR NEW.Capacite_Act < 1 OR NEW.Capacite_Act > 500 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'la capacité doit être un entier entre 1 et 500.';
    END IF;
END //

-- À la modification d'une activité (même règle)
CREATE TRIGGER verif_capacite_activite_update
BEFORE UPDATE ON activite
FOR EACH ROW
BEGIN
    IF NEW.Capacite_Act IS NULL OR NEW.Capacite_Act < 1 OR NEW.Capacite_Act > 500 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'la capacité doit être un entier entre 1 et 500.';
    END IF;
END //

DELIMITER ;

-- Pour vérifier :
--   SHOW TRIGGERS;
--   INSERT INTO activite (Nom_Act, Capacite_Act) VALUES ('Essai', 0);   -> erreur #1644
