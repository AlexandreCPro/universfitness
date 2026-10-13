# Univers Fitness

Application PHP (MVC léger, sans framework) + MariaDB/MySQL.

## Installation (XAMPP)
1. Créer la base : phpMyAdmin > Importer > `database/univers_fitness.sql` (base vide).
   - Base déjà existante : importer **`database/migration_mcd.sql`** à la place (aucune donnée perdue).
2. Identifiants de connexion : `models/Database.php`.
3. Ouvrir `http://localhost/universfitness/public/index.php/adherent`.

## Structure
- `models/` : `Personne` (classe mère) ← `Adherent`, `Admin`, `Employe` ; `RoleStaff`.
- `controller.php`, `config/routes.php`, `core/` : routeur et fonctions communes.
- `views/adherent/` : une vue par page : liste (`index.php`), création (`new.php`), fiche (`show.php`), modification (`edit.php`), formulaire partagé `_form.php`.
- `database/MCD.md` : schéma et corrections du MCD.
