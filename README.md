# Univers Fitness

Application PHP (MVC léger, sans framework) + MariaDB/MySQL.

## Installation (XAMPP)
1. Créer la base : phpMyAdmin > Importer > `database/univers_fitness.sql` (base vide).
   - Base déjà existante (ancienne structure avec une table `personne`) : la supprimer et la recréer vide avant d'importer. Il n'y a plus de table `personne` : ses champs sont dans `adherent`, `administrateur` et `employe`.
2. Importer ensuite `database/communes.sql` (table `commune` avec les 34 868 communes + colonne `adherent.Code_Insee`), **une seule fois**, puis `database/donnees_test_reservations.sql` (rattache les réservations de démonstration à des adhérents pour les pages Réservations / Créneaux).
3. (Base existante, créée avec une ancienne version : importer `database/migrations.sql`. Ce fichier unique regroupe toutes les modifications faites depuis, dans l'ordre ; il peut être réimporté sans risque. Une base neuve n'en a pas besoin : `univers_fitness.sql` contient déjà tout.) Importer `database/triggers.sql` (trigger qui contrôle la capacité des activités, réimportable sans risque), puis `database/donnees_test.sql` (comptes de test, activités, matériel, réservations de démonstration), **une seule fois**.
4. Identifiants de la base : fichier `.env` (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`, et en développement `APP_DEBUG=true` pour afficher le détail des erreurs ; sans cette ligne, le visiteur ne voit qu'« Erreur 500 » et le détail va dans le journal d'Apache), puis `composer install`.
5. Ouvrir `http://localhost/universfitness/public/index.php/connexion`.

## Comptes de test (à supprimer avant une vraie mise en ligne)
| Rôle | Identifiant | Mot de passe | Arrive sur |
|---|---|---|---|
| Administrateur | admin | admin123 | `/admin` (tableau de bord) |
| Employé | jmoreau | employe123 | `/espace/employe` |
| Adhérent | jdupont | adherent123 | `/espace/adherent` |

L'identifiant est généré automatiquement à la création d'une personne : initiale du prénom + nom, en minuscules et sans accents (Jean Dupont => `jdupont`, un deuxième => `jdupont2`). Base déjà créée : importer `database/migrations.sql` (une seule fois).

## Structure
- `models/` : `Personne` (classe mère) ← `Adherent`, `Admin`, `Employe` ; `RoleStaff`.
- `controller/` : 1 controller = 1 modèle (`AdherentController`, `StatsController`, `ConnexionController`…). `config/routes.php` + `core/` : routeur et fonctions communes.
- Connexion : `ConnexionController` cherche l'email dans `administrateur`, `employe` puis `adherent`, vérifie le mot de passe haché (`password_verify`) et stocke le rôle en session. Chaque action protégée commence par `exigerRole([...])` (`core/functions.php`).
- Tableau de bord admin : `models/Stats.php` (requêtes COUNT / GROUP BY), `controller/StatsController.php`, `views/admin/dashboard.php`, menu latéral dans `views/partials/layout.php`.
- Matériel, réservations, créneaux : `models/Materiel.php`, `models/Reservation.php` (une réservation écrit dans 3 tables : `reservation`, `prevoit`, `creneau`, dans une transaction), `models/Creneau.php` (planning en lecture seule). Règles de réservation (salle ouverte, pas de chevauchement, cours complet, abonnement valide) dans `Reservation::errors()`.
- Utilisateurs & rôles (admin uniquement) : `EmployeController`, `AdminController` (routes `/employe`, `/administrateur`), `RoleController` + `models/RoleStaff.php`. On ne peut pas supprimer son propre compte ni le dernier administrateur.
- Règle SQL du projet : requêtes préparées partout, colonnes listées explicitement (jamais de `SELECT *`), pas de fonction qui renvoie un bout de SQL à compléter : chaque méthode du modèle contient sa requête complète.
- Créneaux : `models/Creneau.php`, `controller/CreneauController.php`, vues `views/creneau/` (planning, nouveau créneau). L'employé crée ou supprime un créneau ; un créneau sans inscrit peut être supprimé. Voir `database/MCD.md` (Id_Res facultatif).
- Activités et salles : `models/Activite.php`, `models/Salle.php`, `controller/ActiviteController.php`, `controller/SalleController.php`, vues `views/activite/` et `views/salle/` (liste, nouveau, modification ; la fiche d'une salle montre son matériel). Accessible aux admins (menu latéral) et aux employés (barre du haut). Durée, salle imposée et coachs d'une activité : voir `database/MCD.md` et `public/js/activite-defauts.js` (pré-remplissage des formulaires de réservation).
- `views/adherent/` : une vue par page : liste (`index.php`), création (`new.php`), fiche (`show.php`), modification (`edit.php`), formulaire partagé `_form.php`.
- Tableau de bord employé : `StatsController::employe()` (modèle `Stats`), vue `views/espace/employe.php`. Détail dans `ORAL.md` (§4 ter).
- Espace adhérent : `controller/EspaceController.php`, vues `views/espace/` (accueil, planning avec réservation en 1 clic, mes réservations avec annulation, activités, mon abonnement, mon profil). Détail dans `ORAL.md` (§4 bis et §4 nonies).
- Mode clair / sombre : variables CSS dans `public/css/style.css`, interrupteur `views/partials/_theme_switch.php` + `public/js/theme.js` (§4 nonies).
- Abonnements : `models/TypeAbonnement.php` (formule + prix + collection d'`Offre`), `models/Offre.php` (avantages), `controller/AbonnementController.php` (formules côté admin, souscription, reçu), `controller/OffreController.php`, vues `views/abonnement/`. Les formules de la page d'accueil viennent de la base. Paiement **simulé**. Détail des règles et de la sécurité dans `ORAL.md`.
- Listes de référence du matériel (marques, modèles, catégories, états) : traits `models/Referentiel.php` et `controller/GestionReferentiel.php`, 4 petites classes + 4 petits contrôleurs, 2 vues `views/referentiel/`. Routes `/marque`, `/modele`, `/categorie`, `/etatmat`.
- Maintenance du matériel : `models/Maintenance.php`, `controller/MaintenanceController.php`, vues `views/maintenance/` (routes `/maintenance`) ; historique sur la fiche du matériel. Taux de remplissage et maintenances en cours sur les deux tableaux de bord (`Stats::tauxRemplissage()`). Détail dans `ORAL.md` (§4 quater).
- Journal d'activité (`/journal`) : `models/Journal.php`, écrit par `redirect()`, `ConnexionController` et `exigerRole()` ; lecture seule, filtres, pagination. Droits et paramètres (`/parametre`) : `models/Droits.php` (matrice), `models/Parametre.php` (4 réglages avec bornes). Détail dans `ORAL.md` (§4 quinquies).
- `ORAL.md` : guide pour expliquer le projet à l'oral (architecture, consignes du prof, sécurité, questions probables).
- `database/MCD.md` : schéma et corrections du MCD.
- Autocomplétion de la commune (formulaire adhérent, dès 3 lettres) : `models/Commune.php` (recherche SQL), route JSON `/commune/recherche` (`CommuneController`), `public/js/autocomplete.js` (script réutilisable : même code pour les communes et les adhérents), helper PHP `champAutocomplete()` ; données dans `database/communes.sql`.

## Architecture (consignes du prof)

- **POO** : propriétés `private`, accès par getters/setters ; `Personne` (abstraite) est la classe mère d'`Adherent`, `Admin` et `Employe`.
- **Singleton** : `models/Database.php` (constructeur privé, `getInstance()`, clonage interdit) : une seule connexion PDO pour toute l'application.
- **Réutilisabilité** : le trait `models/AccesBdd.php` (`use AccesBdd;`) donne `pdo()` à tous les modèles ; `autocomplete.js` + `champAutocomplete()` servent pour toutes les autocomplétions ; `options()`, `refuser()`, `messageSql()` sont partagés par les contrôleurs.
- **MVC** : 1 modèle + 1 contrôleur + plusieurs vues (`index`, `new`, `edit`, `show`, `_form`) par entité.
- **Relations 1,N** : clé étrangère dans la table fille. Liste déroulante quand la liste est courte (état, statut, salle, activité...), autocomplétion quand elle est longue (communes, adhérents).
- **Relation N,N** : l'adhérent contient une collection de réservations (`Adherent::getReservations()`, `ajouterReservation()`), affichée sur sa fiche.

