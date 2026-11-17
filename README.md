# Univers Fitness

Application PHP (MVC léger, sans framework) + MariaDB/MySQL.

## Installation (XAMPP)
1. Créer la base : phpMyAdmin > Importer > `database/univers_fitness.sql` (base vide).
   - Base déjà existante (ancienne structure avec une table `personne`) : la supprimer et la recréer vide avant d'importer. Il n'y a plus de table `personne` : ses champs sont dans `adherent`, `administrateur` et `employe`.
2. Importer ensuite `database/communes.sql` (table `commune` avec les 34 868 communes + colonne `adherent.Code_Insee`), **une seule fois**.
3. Importer enfin `database/donnees_test.sql` (comptes de test, activités, matériel, réservations de démonstration), **une seule fois**.
4. Identifiants de la base : fichier `.env` (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`), puis `composer install`.
5. Ouvrir `http://localhost/universfitness/public/index.php/connexion`.

## Comptes de test (à supprimer avant une vraie mise en ligne)
| Rôle | Email | Mot de passe | Arrive sur |
|---|---|---|---|
| Administrateur | admin@univers-fitness.fr | admin123 | `/admin` (tableau de bord) |
| Employé | employe@univers-fitness.fr | employe123 | `/espace/employe` |
| Adhérent | adherent@univers-fitness.fr | adherent123 | `/espace/adherent` |

## Structure
- `models/` : `Personne` (classe mère) ← `Adherent`, `Admin`, `Employe` ; `RoleStaff`.
- `controller/` : 1 controller = 1 modèle (`AdherentController`, `StatsController`, `ConnexionController`…). `config/routes.php` + `core/` : routeur et fonctions communes.
- Connexion : `ConnexionController` cherche l'email dans `administrateur`, `employe` puis `adherent`, vérifie le mot de passe haché (`password_verify`) et stocke le rôle en session. Chaque action protégée commence par `exigerRole([...])` (`core/functions.php`).
- Tableau de bord admin : `models/Stats.php` (requêtes COUNT / GROUP BY), `controller/StatsController.php`, `views/admin/dashboard.php`, menu latéral dans `views/partials/layout.php`.
- `views/adherent/` : une vue par page : liste (`index.php`), création (`new.php`), fiche (`show.php`), modification (`edit.php`), formulaire partagé `_form.php`.
- `database/MCD.md` : schéma et corrections du MCD.
- Autocomplétion de la commune (formulaire adhérent, dès 3 lettres) : `models/Commune.php` (recherche SQL), route JSON `/commune/recherche` (`controller.php`), `public/js/commune.js` (liste déroulante) ; données dans `database/communes.sql`.
