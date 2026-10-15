# Univers Fitness

Application PHP (MVC léger, sans framework) + MariaDB/MySQL.

## Installation (XAMPP)
1. Créer la base : phpMyAdmin > Importer > `database/univers_fitness.sql` (base vide).
   - Base déjà existante (ancienne structure avec une table `personne`) : la supprimer et la recréer vide avant d'importer. Il n'y a plus de table `personne` : ses champs sont dans `adherent`, `administrateur` et `employe`.
2. Importer ensuite `database/communes.sql` (table `commune` avec les 34 868 communes + colonne `adherent.Code_Insee`), **une seule fois**.
3. Identifiants de connexion : `models/Database.php`.
4. Ouvrir `http://localhost/universfitness/public/index.php/adherent`.

## Structure
- `models/` : `Personne` (classe mère) ← `Adherent`, `Admin`, `Employe` ; `RoleStaff`.
- `controller.php`, `config/routes.php`, `core/` : routeur et fonctions communes.
- `views/adherent/` : une vue par page : liste (`index.php`), création (`new.php`), fiche (`show.php`), modification (`edit.php`), formulaire partagé `_form.php`.
- `database/MCD.md` : schéma et corrections du MCD.
- Autocomplétion de la commune (formulaire adhérent, dès 3 lettres) : `models/Commune.php` (recherche SQL), route JSON `/commune/recherche` (`controller.php`), `public/js/commune.js` (liste déroulante) ; données dans `database/communes.sql`.
