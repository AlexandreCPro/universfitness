# Univers Fitness

Site web de gestion d'une salle de sport : adhérents, abonnements, réservations, matériel, maintenance.
Projet de BTS SIO option SLAM, en PHP (MVC maison, sans framework) et MySQL / MariaDB.

**Sommaire :** [Installation](#installation-pas-à-pas) · [Comptes de test](#comptes-de-test) · [Problèmes fréquents](#problèmes-fréquents) · [Structure](#structure) · [Architecture](#architecture-consignes-du-prof) · [Code expliqué](#code-expliqué)

## Installation pas à pas

Compter environ 10 minutes, sous Windows avec XAMPP.

### Étape 1 : installer les outils

- **XAMPP** avec PHP 8.1 ou plus récent : <https://www.apachefriends.org/fr/>
- **Composer** : <https://getcomposer.org/download/> (fichier `Composer-Setup.exe`). S'il demande où est PHP, choisir `C:\xampp\php\php.exe`.
- **Git** (facultatif) : <https://git-scm.com/downloads>

Pour vérifier, ouvrir un **nouveau** terminal :

```bash
C:\xampp\php\php.exe -v
composer -V
```

### Étape 2 : récupérer le projet

Le projet se place dans le dossier `htdocs` de XAMPP :

```bash
cd C:\xampp\htdocs
git clone https://github.com/AlexandreCPro/universfitness.git
cd universfitness
```

Sans Git : sur GitHub, **Code > Download ZIP**, extraire dans `C:\xampp\htdocs`, puis renommer le dossier `universfitness-main` en `universfitness`. Le fichier `composer.json` doit se trouver directement dans `C:\xampp\htdocs\universfitness`.

### Étape 3 : installer la dépendance PHP

Dans le dossier du projet :

```bash
composer install
```

Cette commande crée le dossier `vendor/`, qui contient `phpdotenv` (la bibliothèque qui lit le fichier `.env`). Ce dossier n'est pas sur GitHub : l'étape est obligatoire.

### Étape 4 : créer la base de données

1. Dans le panneau XAMPP, démarrer **Apache** et **MySQL**.
2. Ouvrir <http://localhost/phpmyadmin>, puis **Nouvelle base de données**.
3. Nom : `univers_fitness`. Interclassement : `utf8mb4_general_ci`. Cliquer sur **Créer**.
4. Cliquer sur la base `univers_fitness`, puis sur l'onglet **Importer**. Importer les 5 fichiers du dossier `database/`, un par un, **dans cet ordre et une seule fois chacun** :

| Ordre | Fichier | Contenu |
|---|---|---|
| 1 | `univers_fitness.sql` | les tables et les clés étrangères |
| 2 | `communes.sql` | les 34 868 communes de France (peut prendre quelques secondes) |
| 3 | `triggers.sql` | les triggers qui contrôlent la capacité des activités |
| 4 | `donnees_test.sql` | les comptes de test, activités, salles, matériel, réservations |
| 5 | `donnees_test_reservations.sql` | le lien entre les réservations et les adhérents |

L'ordre compte : chaque fichier utilise des tables ou des données créées par les précédents.

> `migrations.sql` ne sert **pas** pour une nouvelle installation. Il met à jour une base créée avec une ancienne version du projet.

### Étape 5 : créer le fichier `.env`

À la racine du projet (à côté de `composer.json`), créer un fichier nommé exactement `.env` :

```ini
DB_HOST=localhost
DB_NAME=univers_fitness
DB_USER=root
DB_PASSWORD=
APP_DEBUG=true
```

Ce sont les valeurs par défaut de XAMPP : utilisateur `root`, mot de passe vide. `APP_DEBUG=true` affiche le détail des erreurs ; sans cette ligne, le site affiche seulement « Erreur 500 ».

Avec le Bloc-notes, choisir **Type : Tous les fichiers** à l'enregistrement, sinon Windows crée `.env.txt`.

### Étape 6 : ouvrir le site

- Accueil : <http://localhost/universfitness/public/index.php>
- Connexion : <http://localhost/universfitness/public/index.php/connexion>

### Étape 7 : vérifier que tout fonctionne

1. Se connecter avec `admin` / `admin123` : le tableau de bord s'affiche avec ses graphiques.
2. Ouvrir **Adhérents** : 5 adhérents sont dans la liste.
3. Créer un adhérent et taper `bri` dans le champ commune : Brive-la-Gaillarde est proposée.
4. Ouvrir **Réservations** : chaque réservation affiche le nom d'un adhérent. Si les noms manquent, le fichier 5 n'a pas été importé après le fichier 4.

## Comptes de test

| Rôle | Identifiant | Mot de passe | Page d'arrivée |
|---|---|---|---|
| Administrateur | `admin` | `admin123` | `/admin` |
| Employé | `jmoreau` | `employe123` | `/espace/employe` |
| Adhérent | `jdupont` | `adherent123` | `/espace/adherent` |

La connexion se fait avec l'identifiant, pas avec l'email. Il est généré à la création d'une personne : initiale du prénom + nom, en minuscules et sans accents (Jean Dupont donne `jdupont`, puis `jdupont2` s'il existe déjà).

Ces comptes servent à la démonstration : ils seraient à supprimer avant une vraie mise en ligne.

## Problèmes fréquents

Si la page affiche « Erreur 500 », le détail est à la fin du fichier `C:\xampp\apache\logs\error.log`.

| Message ou symptôme | Cause | Solution |
|---|---|---|
| `Class "Dotenv\Dotenv" not found` ou `vendor/autoload.php` introuvable | dossier `vendor/` absent | refaire l'étape 3 |
| `Unable to read any of the environment file(s)` | fichier `.env` absent ou nommé `.env.txt` | refaire l'étape 5 |
| `Connexion à la base de données impossible` | MySQL arrêté, ou mauvaises valeurs dans `.env` | démarrer MySQL, vérifier le nom de la base et le mot de passe |
| `Table ... already exists` pendant l'import | fichier déjà importé | supprimer la base, la recréer vide et refaire l'étape 4 |
| `Table ... doesn't exist` | un fichier SQL manque ou l'ordre est faux | supprimer la base, la recréer vide et refaire l'étape 4 |
| `composer` n'est pas reconnu | terminal ouvert avant l'installation | fermer puis rouvrir le terminal |
| Composer signale que l'extension `zip` manque | extension désactivée dans XAMPP | dans `C:\xampp\php\php.ini`, enlever le `;` devant `extension=zip`, puis relancer `composer install` |
| Page 404 d'Apache | dossier mal placé ou mal nommé | vérifier que `C:\xampp\htdocs\universfitness\public\index.php` existe |
| Apache ne démarre pas | port 80 déjà pris par un autre logiciel | fermer ce logiciel, ou changer le port d'Apache et ouvrir `http://localhost:8080/...` |

## Structure
- `models/` : `Personne` (classe mère) ← `Adherent`, `Admin`, `Employe` ; `RoleStaff`.
- `controller/` : 1 controller = 1 modèle (`AdherentController`, `StatsController`, `ConnexionController`…). `config/routes.php` + `core/` : routeur et fonctions communes.
- Connexion : `ConnexionController` cherche l'identifiant (`Login_Per`) dans `administrateur`, `employe` puis `adherent`, vérifie le mot de passe haché (`password_verify`) et stocke le rôle en session. Chaque action protégée commence par `exigerRole([...])` (`core/functions.php`).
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

## Code expliqué

Les passages les plus techniques du projet, avec la notion de BTS SIO SLAM correspondante. Les extraits viennent du code ; `// ...` signale une partie coupée.

| Notion | Partie |
|---|---|
| Programmation orientée objet | [1 à 6](#1-classe-objet-et-encapsulation) |
| Architecture MVC | [7](#7-le-routeur-et-le-mvc) |
| Base de données et SQL | [8 à 12](#8-requête-préparée-pdo) |
| Sécurité | [13](#13-sécurité) |
| JavaScript asynchrone | [14](#14-autocomplétion-javascript-fetch-et-json) |
| Syntaxe PHP moderne | [15](#15-petit-lexique-de-syntaxe-php) |

### 1. Classe, objet et encapsulation

Une **classe** est un modèle, un **objet** est un exemplaire créé avec `new`. Fichier `models/TypeAbonnement.php` :

```php
private string $libelle;

public function getLibelle(): string { return $this->libelle; }
public function setLibelle(string $libelle): void { $this->libelle = $libelle; }
```

- `private` : l'attribut n'est accessible que dans la classe. C'est l'**encapsulation**.
- Le **getter** lit la valeur, le **setter** la modifie. Le reste du code passe par eux.
- `$this` désigne l'objet en cours.

| Visibilité | Accessible depuis |
|---|---|
| `private` | la classe seulement |
| `protected` | la classe et ses classes filles |
| `public` | partout |

### 2. Héritage et classe abstraite

Un adhérent, un employé et un administrateur ont tous un nom, un email et un mot de passe. Ces champs sont écrits une seule fois, dans la classe mère `models/Personne.php` :

```php
abstract class Personne
{
    protected string $nomPer;
    // ...
    abstract protected function champsSpecifiques(): array;
```

La classe fille récupère tout et ajoute ce qui lui est propre (`models/Admin.php`) :

```php
class Admin extends Personne
{
    // ...
        parent::__construct($id, $emailPer, $telPer, $nomPer, $prenomPer, $mdpPersonne);
        $this->idRoleStaff = $idRoleStaff;
```

- `extends` : `Admin` **est une** `Personne`, il hérite de ses attributs et méthodes.
- `abstract class` : on ne peut pas écrire `new Personne()`, seulement créer une de ses filles.
- `abstract function` : méthode sans code, que chaque fille est **obligée** d'écrire.
- `parent::__construct(...)` : appelle le constructeur de la mère pour remplir les champs communs.

Dans la base, il n'y a pas de table `personne` : ses champs sont recopiés dans `adherent`, `employe` et `administrateur`.

### 3. Polymorphisme et `static::`

`Personne::insert()` enregistre n'importe quelle fille, dans la bonne table :

```php
$cols = $this->colonnes();
$sql  = 'INSERT INTO ' . static::TABLE
      . ' (' . implode(', ', array_keys($cols)) . ')'
      . ' VALUES (:' . implode(', :', array_keys($cols)) . ')';
```

- `static::TABLE` prend la constante de la **classe qui appelle** : `adherent` pour un `Adherent`, `employe` pour un `Employe`. `self::TABLE` chercherait dans `Personne`.
- `array_keys($cols)` donne les noms des colonnes et `implode` les assemble. Résultat : `INSERT INTO employe (Email_Per, Tel_Per...) VALUES (:Email_Per, :Tel_Per...)`.
- Les noms de tables et de colonnes viennent du code, jamais de l'utilisateur. Les valeurs passent par des paramètres `:nom`.

**Polymorphisme :** le même appel donne un résultat différent selon l'objet. La connexion s'en sert aussi (`controller/ConnexionController.php`) :

```php
$comptes = ['admin' => Admin::class, 'employe' => Employe::class, 'adherent' => Adherent::class];
// ...
    foreach ($comptes as $role => $classe) {
        $personne = $classe::getByLogin($login);
```

`Admin::class` est le nom de la classe sous forme de texte. La boucle appelle `getByLogin()` sur les 3 classes, et chacune cherche dans sa propre table.

### 4. Trait

Une classe PHP n'a qu'**un seul parent**. `Adherent` hérite déjà de `Personne`, donc la connexion à la base est partagée avec un **trait** (`models/AccesBdd.php`) :

```php
trait AccesBdd
{
    protected static function pdo(): PDO
    {
        return Database::getInstance()->getConnection();
    }
}
```

`use AccesBdd;` dans une classe y ajoute la méthode `pdo()`. Une classe peut utiliser plusieurs traits.

Le trait `models/Referentiel.php` va plus loin : il contient tout le CRUD de 4 petites tables. La classe `Marque` ne donne plus que les noms (`models/Marque.php`) :

```php
class Marque
{
    use Referentiel;

    public const TABLE    = 'marque';
    public const COL_ID   = 'Id_Mar';
```

### 5. Singleton

Le **Singleton** est un patron de conception : une classe qui n'a qu'une seule instance. Ici, une seule connexion à la base pour toute la page (`models/Database.php`) :

```php
private static ?Database $instance = null;

private function __construct()
// ...
public static function getInstance(): Database
{
    if (self::$instance === null) {
        self::$instance = new Database();
    }

    return self::$instance;
}
```

- Constructeur `private` : `new Database()` est impossible depuis l'extérieur.
- `static` : l'attribut appartient à la classe et non à un objet, il est donc partagé.
- Le premier appel crée la connexion, les suivants renvoient la même.

### 6. Collection d'objets

Un adhérent possède une liste de réservations. L'objet `Adherent` contient donc un tableau d'objets `Reservation` (`models/Adherent.php`) :

```php
public function getReservations(): array
{
    if ($this->reservations === null) {
        $this->reservations = [];
        foreach (Reservation::getByAdherent((int)$this->getNumAdh()) as $reservation) {
            $this->ajouterReservation($reservation);
        }
    }

    return $this->reservations;
}
```

`null` veut dire « pas encore chargé ». La requête ne part que la première fois qu'on demande la liste : c'est le **chargement à la demande** (lazy loading).

### 7. Le routeur et le MVC

`config/routes.php` associe une adresse à une méthode de contrôleur :

```php
$router->get('/adherent',            fn() => AdherentController::read());
```

`fn() => ...` est une **fonction fléchée** (anonyme). Elle n'est pas exécutée ici : le routeur la garde et la lance seulement si l'adresse correspond (`core/Router.php`) :

```php
if ($method === 'POST' && array_key_exists('_method', $_POST)) {
    $method = strtoupper($_POST['_method']);
}
// ...
if (isset($this->routes[$method][$url])) {
    ($this->routes[$method][$url])();
```

- Un formulaire HTML ne connaît que GET et POST. Un champ caché `_method` permet de simuler PATCH (modifier) et DELETE (supprimer).
- Les `()` à la fin exécutent la fonction trouvée dans le tableau.

Trajet complet : `public/index.php` → **routeur** → **contrôleur** (droits, vérifications) → **modèle** (SQL) → **vue** (HTML).

La fonction `view()` (`core/functions.php`) place ensuite la page dans la mise en page commune :

```php
extract($parametres);
ob_start();
include VIEWS . $vue . '.php';
$_content = ob_get_clean();
include VIEWS . 'partials/layout.php';
```

- `extract` transforme `['adh' => $adh]` en variable `$adh` utilisable dans la vue.
- `ob_start` / `ob_get_clean` : le HTML est gardé en mémoire au lieu d'être affiché, puis inséré dans `layout.php`.

### 8. Requête préparée (PDO)

Exemple : vérifier qu'une commune existe (`models/Commune.php`).

```php
$stmt = self::pdo()->prepare('SELECT 1 FROM commune WHERE Code_Insee = :code LIMIT 1');
$stmt->execute(['code' => $codeInsee]);

return $stmt->fetchColumn() !== false;
```

`prepare` envoie la requête avec un emplacement `:code`, `execute` envoie la valeur à part. La saisie n'est donc jamais lue comme du SQL : c'est la protection contre l'**injection SQL**. Le projet n'utilise jamais `SELECT *` : seules les colonnes utiles sont lues.

### 9. Transaction

Une réservation écrit dans 3 tables : `reservation`, `prevoit` et `creneau`. Si la deuxième écriture échoue, il ne faut pas garder la première (`models/Reservation.php`, méthode `insert()`) :

```php
$pdo->beginTransaction();
try {
    $pdo->prepare('INSERT INTO reservation (Date_Res, Heure_Res, Duree_Res, Id_StatutRes, Id_Act) VALUES (:d, :h, :duree, :statut, :act)')
        ->execute(['d' => $this->date, 'h' => $this->heure, 'duree' => $this->duree, 'statut' => $this->idStatut, 'act' => $this->idAct]);
    $this->id = (int)$pdo->lastInsertId();
    $this->ecrireLiens();
    $pdo->commit();
    return true;
} catch (PDOException $e) {
    $pdo->rollBack();
    throw $e;
}
```

- `lastInsertId` récupère le numéro auto-incrémenté de la réservation. `ecrireLiens()` s'en sert comme clé étrangère dans `prevoit` et `creneau`.
- `commit` valide tout, `rollBack` annule tout : c'est **tout ou rien** (l'**atomicité**, le A de ACID).
- `throw $e` renvoie l'erreur au contrôleur, qui affiche un message lisible.

### 10. Jointures et `GROUP BY`

Compter le matériel d'une salle par modèle et par état, en une seule requête (`models/Salle.php`) :

```sql
SELECT mo.Libelle_Mod,
       COUNT(*) AS total,
       SUM(CASE WHEN m.Id_EtatMat = 1 THEN 1 ELSE 0 END) AS disponibles,
       -- ...
FROM materiel m
JOIN modele mo ON mo.Id_Mod = m.Id_Mod
WHERE m.Id_Salle = :id
GROUP BY mo.Id_Mod, mo.Libelle_Mod
```

- `JOIN` relie la clé étrangère `materiel.Id_Mod` à la clé primaire de `modele`.
- `GROUP BY` fait une ligne par modèle, `COUNT(*)` compte les machines de chaque groupe.
- `SUM(CASE WHEN ...)` ajoute 1 si la condition est vraie, 0 sinon : c'est un comptage avec condition.
- `LEFT JOIN`, utilisé ailleurs, garde aussi les lignes sans correspondance (un adhérent sans commune, par exemple).

### 11. Trigger

Un **trigger** est du code SQL lancé automatiquement par la base (`database/triggers.sql`) :

```sql
CREATE TRIGGER verif_capacite_activite_insert
BEFORE INSERT ON activite
FOR EACH ROW
BEGIN
    IF NEW.Capacite_Act IS NULL OR NEW.Capacite_Act < 1 OR NEW.Capacite_Act > 500 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'la capacité doit être un entier entre 1 et 500.';
    END IF;
END //
```

- `BEFORE INSERT` : avant l'ajout, donc on peut encore le refuser.
- `NEW` : la ligne que l'on essaie d'écrire.
- `SIGNAL` : déclenche une erreur et annule la requête.

Le PHP vérifie déjà la capacité. Le trigger protège aussi les ajouts faits directement dans phpMyAdmin. Test : `INSERT INTO activite (Nom_Act, Capacite_Act) VALUES ('Essai', 0);` renvoie l'erreur 1644.

### 12. Algorithme : deux cours se chevauchent-ils ?

Avant d'accepter une réservation, il faut vérifier que la salle est libre (`Reservation::errors()`) :

```php
$debut     = self::heureEnMinutes($heure);
$fin       = $debut + self::dureeEnMinutes($duree);
// ...
$chevauche  = $debut < $autreFin && $autreDebut < $fin;
```

Les heures sont converties en minutes depuis minuit pour pouvoir les comparer. Deux cours se chevauchent si **chacun commence avant la fin de l'autre**. Exemple : 18h00-19h00 et 18h30-19h30 se chevauchent (1080 < 1170 et 1110 < 1140), mais pas 18h00-19h00 et 19h00-20h00.

### 13. Sécurité

| Attaque | Principe | Protection dans le code |
|---|---|---|
| Injection SQL | écrire du SQL dans un champ | requêtes préparées (partie 8) |
| XSS | écrire du JavaScript dans un champ | `e()`, qui appelle `htmlspecialchars` sur ce qui est affiché |
| CSRF | un autre site envoie un formulaire à la place de l'utilisateur | jeton secret vérifié sur chaque POST |
| Vol de mots de passe | lecture de la base | `password_hash` et `password_verify` |
| Accès interdit | taper l'adresse d'une page réservée | `exigerRole([...])` au début de l'action |
| IDOR | changer un numéro pour agir sur le compte d'un autre | l'id de l'adhérent vient de la session |

**Mot de passe** (`models/Personne.php`) :

```php
$this->mdpPersonne = password_hash($motDePasseClair, PASSWORD_DEFAULT);
// ...
return password_verify($motDePasseClair, $this->mdpPersonne);
```

Un **hachage** ne se déchiffre pas, contrairement à un chiffrement. `password_verify` refait le calcul et compare les résultats.

**Jeton CSRF** (`core/functions.php`) :

```php
return $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
// ...
return hash_equals(csrfToken(), (string)($_POST['_token'] ?? ''));
```

Le jeton est aléatoire, gardé en session et placé dans un champ caché de chaque formulaire. Un autre site ne peut pas le connaître. `hash_equals` compare en un temps constant, ce qui évite de deviner le jeton en mesurant le temps de réponse.

La liste complète est dans `ORAL.md`, partie 5.

### 14. Autocomplétion (JavaScript, `fetch` et JSON)

Le navigateur interroge le serveur sans recharger la page : c'est le principe d'**AJAX** (`public/js/autocomplete.js`).

```js
clearTimeout(timer);
// ...
timer = setTimeout(async () => {
    const c = new AbortController();
    // ...
        const reponse = await fetch(url + '?q=' + encodeURIComponent(texte), { signal: c.signal });
        // ...
        const resultats = await reponse.json();
        // ...
}, 300);
```

- `setTimeout(..., 300)` + `clearTimeout` : la recherche part 300 ms après la dernière touche, pas à chaque lettre (**debounce**).
- `async` / `await` : attendre la réponse sans bloquer la page.
- `encodeURIComponent` : rend le texte valide dans une adresse (espaces, accents).
- `AbortController` : annule l'ancienne recherche si l'utilisateur continue de taper.
- Le serveur répond en **JSON** : `[{"id": "19031", "libelle": "Brive-la-Gaillarde (19100)", "detail": "Corrèze (19)"}]`.

### 15. Petit lexique de syntaxe PHP

| Syntaxe | Signification |
|---|---|
| `?string` | une chaîne **ou** `null` |
| `: void` / `: never` | ne renvoie rien / ne rend jamais la main (redirection puis `exit`) |
| `$a ?? 'x'` | `$a` s'il existe et n'est pas `null`, sinon `'x'` |
| `$a ??= []` | donne la valeur `[]` seulement si `$a` est `null` ou n'existe pas |
| `$objet?->methode()` | appelle la méthode, ou renvoie `null` si l'objet est `null` |
| `$a <=> $b` | renvoie -1, 0 ou 1 ; sert à trier avec `usort` |
| `===` | compare la valeur **et** le type (`0 === ''` est faux) |
| `(int)$x` | convertit en entier |
| `...$tableau` | déplie un tableau en plusieurs arguments |
| `match (...) { }` | comme `switch`, mais renvoie une valeur et compare avec `===` |
| `array_map(fn($x) => ..., $t)` | applique une fonction à chaque élément d'un tableau |
| `self::` / `static::` | la classe où le code est écrit / la classe qui appelle |
| `Classe::methode()` / `$objet->methode()` | méthode de la classe (`static`) / méthode d'un objet |
