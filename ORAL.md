# Guide pour l'oral — Univers Fitness

> Ce fichier sert à **expliquer le code à voix haute**. Chaque partie suit le même schéma : *ce que c'est → où c'est dans le code → la phrase à dire*.
> Mis à jour à chaque nouvelle fonctionnalité (dernière : **système d'abonnement**).

---

## 1. Le projet en 30 secondes

Univers Fitness est un site de **gestion d'une salle de sport** écrit en **PHP / MySQL sans framework**, en **MVC** (Modèle – Vue – Contrôleur), avec PDO.
Il y a 3 rôles : **administrateur**, **employé (accueil)**, **adhérent**. L'admin gère tout, l'employé gère le quotidien (adhérents, réservations, matériel), l'adhérent voit son abonnement et ses réservations.

Fonctionnalités : adhérents (avec autocomplétion de la commune), activités, salles, créneaux, réservations (avec règles métier), matériel, utilisateurs & rôles, tableau de bord, **abonnements (formules, paiement simulé)**.

---

## 2. Le trajet d'une requête (à savoir dessiner au tableau)

```
Navigateur
   │  http://localhost/.../index.php/activite
   ▼
public/index.php ──► config/bootstrap.php  (cookie de session sécurisé, en-têtes HTTP, chargement des classes)
   ▼
core/Router.php     (vérifie le jeton CSRF des POST, trouve la route)
   ▼
config/routes.php   ($router->get('/activite', fn() => ActiviteController::read()))
   ▼
controller/ActiviteController.php   ← vérifie le rôle (exigerRole), valide les données
   ▼
models/Activite.php   ← requêtes SQL préparées (PDO) via le Singleton Database
   ▼
views/activite/index.php   ← HTML, toutes les sorties passent par e() (anti-XSS)
   ▼
views/partials/layout.php  (menu, messages flash, footer)
```

**Phrase à dire :** « Le routeur ne contient aucune logique : il appelle une méthode du contrôleur. Le contrôleur contrôle les droits et les données, le modèle parle à la base, la vue affiche. Chaque couche a un seul rôle. »

---

## 3. Les consignes du prof, une par une

### 3.1 POO : classes, private/public, getters/setters
- **Où :** `models/Activite.php` (exemple le plus simple).
- Les attributs sont `private` ; on les lit avec des **getters** (`getNom()`) et on les modifie avec des **setters** (`setNom()`).
- **Héritage :** `Personne` (classe abstraite) → `Adherent`, `Admin`, `Employe`. Les champs communs (nom, email, mot de passe haché…) sont écrits une seule fois dans `Personne`.
- **Phrase :** « Un objet protège ses données : on ne touche pas aux attributs directement, on passe par les getters/setters. »

### 3.2 Singleton
- **Où :** `models/Database.php`.
- **Principe :** une classe qui n'a qu'**une seule instance** pour toute l'application. Ici : **une seule connexion à la base**.
- 3 ingrédients : constructeur `private` (impossible de faire `new Database()`), clonage `private`, méthode `static getInstance()` qui crée l'objet au premier appel puis le renvoie toujours.

```php
public static function getInstance(): Database
{
    if (self::$instance === null) {
        self::$instance = new Database();
    }
    return self::$instance;
}
```
- **Phrase :** « Sans Singleton, chaque modèle ouvrirait sa propre connexion MySQL. Avec lui, il y en a une seule, partagée. »

### 3.3 `trait` plutôt que `extends` (remarque du prof)
- Une classe PHP ne peut hériter que d'**une seule** classe (`Adherent extends Personne` : elle ne peut pas aussi hériter d'une classe « Model »).
- Solution : le **trait** `models/AccesBdd.php`, inclus avec `use AccesBdd;` dans chaque modèle. Il apporte la méthode `pdo()` sans utiliser l'héritage.
- **Phrase :** « Un trait, c'est du code réutilisable qu'on colle dans une classe, comme un include de méthodes. On peut en utiliser plusieurs, alors qu'on ne peut avoir qu'un seul parent. »

### 3.4 MVC : 1 modèle + plusieurs vues + 1 contrôleur par table
Exemple complet avec la table `activite` :

| Rôle | Fichier |
|---|---|
| Modèle | `models/Activite.php` |
| Contrôleur | `controller/ActiviteController.php` |
| Vues | `views/activite/index.php` (liste), `new.php`, `edit.php`, `_form.php` (formulaire partagé) |
| Routes | `config/routes.php` (bloc « Activités ») |

Même schéma pour Salle, Matériel, Réservation, Adherent, Admin, Employe, RoleStaff, **TypeAbonnement** (avec `Offre`).

### 3.5 Réutilisabilité (le point important)
| Ce qui est écrit **une fois** | Réutilisé par |
|---|---|
| `AccesBdd` (trait, connexion PDO) | tous les modèles |
| `_form.php` | `new.php` **et** `edit.php` de chaque module |
| `autocomplete.js` + `champAutocomplete()` | commune (adhérent) **et** adhérent (réservation) |
| `options()` | toutes les listes déroulantes |
| `refuser()`, `messageSql()` | tous les contrôleurs |
| `Personne::insert/update/delete` | Adhérent, Admin, Employé |
| `Adherent::souscrire()` | l'adhérent qui paie **et** l'employé qui encaisse |

### 3.6 Relations
**1,1 – 1,N → clé étrangère dans la classe « fille »**, puis :
- **liste courte → liste déroulante** : statut, état, salle, activité, formule d'abonnement (`options()`) ;
- **liste longue, ou qu'on doit pouvoir enrichir → autocomplétion** : commune (35 000 lignes), adhérent d'une réservation.

**1,N – 1,N → collection d'objets (exemple « Dupont + liste de courses »)** :
- **Adhérent ↔ Réservation** (table `prevoit`) : l'objet `Adherent` contient un tableau de `Reservation` → `getReservations()`, `ajouterReservation()`. Affiché sur sa fiche et dans son espace.
- **Formule ↔ Offre** : l'objet `TypeAbonnement` contient ses `Offre` (les avantages) → `getOffres()`, `ajouterOffre()`.
- Les collections se chargent **à la demande** (la première fois qu'on les demande), puis restent en mémoire dans l'objet.
- **Phrase :** « Comme Dupont et sa liste de courses : l'objet Adhérent possède sa liste de réservations. »

### 3.7 Expérience utilisateur (« imagine qu'il est fainéant »)
- Autocomplétion : on tape 3 lettres, on clique, fini (plus de liste de 35 000 communes).
- **Un visiteur clique « Choisir cette formule »** → on le renvoie se connecter → **après la connexion il revient directement sur le paiement** de la formule voulue.
- « Renouveler » en **un clic** depuis son espace ; le **prix et la nouvelle date de fin sont affichés avant de payer**.
- Fiche adhérent : lien « Nouvelle réservation pour cet adhérent » (formulaire déjà prérempli).
- Messages clairs (« Quota atteint : … ») au lieu d'erreurs techniques.
- Les statuts « Expiré » se mettent à jour **tout seuls**.

### 3.8 Le trigger (cours de SQL)
- **Où :** `database/triggers.sql` (à importer une fois dans phpMyAdmin, après `univers_fitness.sql`).
- **Ce qu'il fait :** il refuse toute activité dont la capacité n'est pas un entier entre **1 et 500**. Deux triggers, même règle : `verif_capacite_activite_insert` (BEFORE INSERT) et `verif_capacite_activite_update` (BEFORE UPDATE).
- **Pourquoi BEFORE :** on contrôle **avant** l'écriture, donc on peut la refuser. `NEW.Capacite_Act` = la valeur que l'on essaie d'écrire. `SIGNAL SQLSTATE '45000'` provoque une erreur et la requête est annulée.
- **Pourquoi en plus du PHP :** `Activite::errors()` vérifie déjà la capacité. Le trigger est une **deuxième barrière dans la base** : même en passant par phpMyAdmin ou une autre application, une capacité invalide est refusée (défense en profondeur).
- **Lien avec le code PHP :** si le trigger se déclenche, MySQL renvoie l'erreur 1644 avec notre message ; `messageSql()` (`core/functions.php`) l'affiche à l'utilisateur.
- **Démo :** dans phpMyAdmin, onglet SQL : `INSERT INTO activite (Nom_Act, Capacite_Act) VALUES ('Essai', 0);` → erreur #1644 « la capacité doit être un entier entre 1 et 500 ». Avec `20`, ça passe. `SHOW TRIGGERS;` les liste.
- **Pourquoi pas de table de log (exemple 3 du cours) :** ça ajouterait une table, et le MCD ne doit pas changer.

---

## 4. Le système d'abonnement (la nouveauté)

### 4.1 Les tables (le MCD n'a pas été modifié)
```
prix_abonnement (Id_PrixAbo, Prix_Abo)
type_abonnement (Id_TypeAbo, Libelle_TypeAbo, Id_PrixAbo)   ← la FORMULE (Essentiel, Performance, Illimité)
offre           (Id_Offre, Lib_Offre, Id_TypeAbo, Num_Admin) ← un AVANTAGE de la formule, créé par un admin
adherent        (..., DateFin_Adh, Id_StatutAdh, Id_TypeAbo)  ← la formule choisie + la date de fin
```
Les 3 formules : **Essentiel 20 €**, **Performance 29 €**, **Illimité 49 €** par mois, sans engagement. Elles viennent **de la base** : l'admin les modifie dans le menu *Abonnements*, la page d'accueil se met à jour toute seule.

### 4.2 Les règles métier
| Règle | Où |
|---|---|
| 1 paiement = **1 mois** de plus. Si l'abonnement n'est pas fini, le mois s'ajoute à la fin actuelle. | `Adherent::prochaineFin()` |
| **3 mois d'avance maximum** (empêche de payer sans limite) | `Adherent::erreursSouscription()` |
| Un compte **suspendu** ne peut pas payer (il passe à l'accueil) | `Adherent::erreursSouscription()` |
| Après paiement : statut **Actif** | `Adherent::souscrire()` |
| Date de fin dépassée → statut **Expiré** automatiquement | `Adherent::expirerAbonnements()` (appelée à la connexion et sur le tableau de bord) |
| **Quota de cours** : Essentiel 0, Performance 8 / mois, Illimité sans limite | `TypeAbonnement::COURS_PAR_MOIS` + `Reservation::errors()` |
| On ne supprime pas une formule qui a encore des adhérents | `AbonnementController::delete()` |
| Paiement **simulé** : aucune donnée bancaire, un reçu imprimable | `views/abonnement/recu.php` |

### 4.3 Le flux de paiement
1. Accueil → **Choisir cette formule** → `GET /abonnement/choisir?formule=2`
2. Pas connecté ? la formule est mise en session, redirection vers la connexion, puis retour automatique.
3. Page récap : prix, avantages, **nouvelle date de fin**, bouton « Payer (simulation) ».
4. `POST /abonnement/souscrire` → vérifications → `UPDATE adherent` → reçu.
5. Le personnel peut aussi encaisser depuis la **fiche adhérent** (même méthode `souscrire()`).

### 4.4 Le code à savoir expliquer
**Ajouter un mois sans déborder** (`31 janvier + 1 mois = 28 février`, pas 3 mars) :
```php
$d    = new DateTime($debut);
$jour = (int)$d->format('j');
$d->modify('first day of next month');
$d->setDate((int)$d->format('Y'), (int)$d->format('n'), min($jour, (int)$d->format('t')));
```
**Le formulaire n'envoie que la formule.** Le prix et l'adhérent sont **retrouvés côté serveur** :
```php
$idAdh = $estAdh ? (int)$user['id'] : (int)($_POST['idAdh'] ?? 0);  // un adhérent : son numéro vient de la SESSION
$erreurs = $adh->erreursSouscription($idType);                       // le prix vient de la base, jamais du formulaire
```
**Création d'une formule = 2 tables** (`prix_abonnement` puis `type_abonnement`) → **transaction** : soit tout est enregistré, soit rien (`beginTransaction / commit / rollBack` dans `TypeAbonnement::insert()`).

---

## 4 bis. L'espace adhérent (réserver et annuler tout seul)

**Idée :** l'adhérent est « fainéant » : tout doit se faire en 1 ou 2 clics, sans formulaire à remplir.

| Page | Adresse | Ce qu'elle fait |
|---|---|---|
| Accueil | `/espace/adherent` | prochain cours en grand, formule, jours restants, cours du mois (`5 / 8`), bandeau si l'abonnement est fini ou se termine dans 7 jours |
| Planning | `/espace/planning` | cours des 14 prochains jours, regroupés par jour, filtre par activité, bouton **Réserver** en 1 clic, « Réservé / Annuler », « Complet » |
| Mes réservations | `/espace/reservations` | « À venir » (avec **Annuler**) et « Historique » |
| Activités | `/espace/activites` | chaque activité + son prochain cours + lien vers le planning filtré |
| Mon abonnement | `/espace/abonnement` | formule, prix, avantages (la collection d'`Offre`), renouveler, reçu |

**Le code à savoir expliquer** (`controller/EspaceController.php`) :
- `adherentConnecte()` : appelle `exigerRole(['adherent'])`, met à jour les abonnements expirés et charge l'adhérent **depuis la session**.
- `reserver()` : l'identifiant de l'adhérent vient de la session (`$adh->getNumAdh()`), les autres champs (activité, salle, date, heure, durée) viennent du bouton. Puis on **réutilise** `Reservation::errors()` et `insert()` : ce sont les mêmes règles que pour l'employé (date passée, salle occupée, cours complet, quota de la formule…). On n'a rien recopié.
- `annuler()` : on vérifie que la réservation est **la sienne** (`getIdAdh() === son numéro`) et qu'elle est **à venir** (`estAVenir()`). On ne supprime pas la ligne : `Reservation::annuler()` passe juste le statut à « Annulée » (on garde l'historique, et ça libère le quota).
- `coursAVenir()` : réutilise `Creneau::getPlanning()` (le planning de l'employé). Un cours sans aucun inscrit n'est pas affiché : dans le MCD un créneau n'existe que s'il y a une réservation.
- Pourquoi « Réservé » s'affiche : on compare date + heure + salle + activité du cours avec les réservations de l'adhérent.
- Le formulaire « Propose ton horaire » utilise des **listes déroulantes** (liste courte) et crée le créneau : le premier inscrit ouvre le cours, les autres le rejoignent.

**Réutilisation :** `_reservation.php` (une ligne de réservation) est utilisée par l'accueil **et** par « Mes réservations ». `jourRelatif()` (« Aujourd'hui », « Demain ») et `jourLong()` sont dans `core/functions.php`.

**Menu :** `views/partials/layout.php` affiche le menu latéral selon le rôle (admin ou adhérent). Sur téléphone, il passe en barre horizontale.

---

## 4 ter. Le tableau de bord de l'employé

**Adresse :** `/espace/employe` (page d'arrivée après la connexion d'un employé). **Contrôleur :** `StatsController::employe()`. **Modèle :** `Stats`. **Vue :** `views/espace/employe.php`.

**Ce que l'employé voit (ce dont il a besoin pour sa journée) :**
- les chiffres du jour : réservations d'aujourd'hui, **taux de remplissage** des cours des 7 prochains jours, adhérents actifs, abonnements dépassés ;
- le matériel : disponible / en maintenance / hors service / **maintenance à prévoir** (dernière visite il y a plus de 6 mois) ;
- **les cours d'aujourd'hui** avec leur remplissage et un bouton **« Inscrire un adhérent »** (ouvre le formulaire de réservation déjà rempli : l'employé n'a plus qu'à choisir l'adhérent) ;
- 3 graphiques (réservations par activité, par jour, matériel par état) et 2 listes « à faire » : abonnements qui se terminent dans 7 jours, matériel à surveiller.

**Réutilisation (point important du prof) :**
- les chiffres et graphiques viennent des **mêmes méthodes `Stats`** que le tableau de bord admin ; on n'a ajouté que 2 requêtes (`nbMaterielAPrevoir()`, `materielAPrevoir()`) ;
- les cours du jour viennent de `Creneau::getPlanning()` (le même que la page Créneaux) ;
- `pourcent()`, `classeEtat()`, `totauxMateriel()`, `jourCourt()` et `lienReserver()` sont des fonctions de `core/functions.php` utilisées par **les deux** tableaux de bord et la page Créneaux (avant, elles étaient recopiées dans la vue admin).

**Sécurité :** `exigerRole(['employe'])` en première ligne : un adhérent ou un admin est redirigé. Toutes les valeurs affichées passent par `e()`.

**Maintenances en cours :** une carte « Maintenances en cours » (graphique par statut + les 5 plus urgentes) a été ajoutée, voir §4 quater. Elle existe aussi sur le tableau de bord admin, avec le **taux de remplissage** par activité.

---

## 4 quater. Référentiels du matériel, maintenance et tableaux de bord

### 4 quater.1 Les listes de référence (marques, modèles, catégories, états)

**Problème :** les listes déroulantes du formulaire matériel ne pouvaient être modifiées que dans phpMyAdmin. **Solution :** une petite page de gestion par liste (`/marque`, `/modele`, `/categorie`, `/etatmat`), avec des onglets sur la page Matériel.

**Les 4 tables ont la même forme (un numéro + un libellé), donc on n'écrit le code qu'une fois :**
- `models/Referentiel.php` est un **trait** (le même principe que `AccesBdd`, validé par le prof : un trait plutôt qu'un `extends`). Il contient `getAll`, `getById`, `insert`, `update`, `delete`, `errors`, `fromForm`, avec des propriétés privées, des getters et des setters.
- `Marque`, `Modele`, `Categorie` et `EtatMateriel` sont des classes de **6 lignes** : elles font `use Referentiel;` et déclarent seulement le nom de leur table et de leurs colonnes (`TABLE`, `COL_ID`, `COL_LIB`). Le trait les lit avec `static::TABLE`.
- `controller/GestionReferentiel.php` est le même principe côté contrôleur ; les 4 contrôleurs font `use GestionReferentiel;`. Les routes sont déclarées dans une boucle `foreach` dans `config/routes.php`.
- 2 vues pour les 4 pages : `views/referentiel/index.php` (liste + formulaire d'ajout) et `edit.php`.

**Règles :** libellé obligatoire, 50 caractères maximum, **pas de doublon** (sans tenir compte des majuscules). On **ne peut pas supprimer** un élément encore utilisé par du matériel (on le vérifie avant, et la clé étrangère le garantit en plus : erreur 1451). Les états **1, 2 et 3** (Disponible, Maintenance, Hors service) sont **protégés** (`PROTEGES = [1, 2, 3]`) : le programme s'en sert (maintenance, tableaux de bord), les renommer ou les supprimer casserait le site.

### 4 quater.2 La maintenance du matériel

**Le MCD a été complété (accord de l'équipe à prévoir) : 3 tables ajoutées**, `maintenance`, `statut_maintenance`, `priorite_maintenance` (`database/migrations.sql`, schéma dans `MCD.md`). Pourquoi pas juste un état « Maintenance » ? Il dit *que* le matériel est en panne, mais pas *pourquoi*, *depuis quand*, ni l'historique des pannes passées.

**Cycle de vie d'une demande :** Ouverte → Prise en charge → (En attente de pièce) → **Terminée**.
- **Déclarer une panne** (`Maintenance::insert()`) : crée la demande **et** passe le matériel à l'état « Maintenance ». Ce sont 2 tables modifiées, donc une **transaction** (tout ou rien, comme la réservation).
- **Terminer** (`Maintenance::update()`) : date de fin posée par le serveur, date de « dernière maintenance » du matériel mise à jour, matériel remis « Disponible » ou « Hors service » (choix de l'employé). Toujours dans une transaction.
- Une intervention **terminée ne se modifie plus et ne se supprime jamais** : c'est l'historique (et la clé étrangère empêche de supprimer un matériel qui a un historique).
- **Une seule intervention en cours par équipement** (sinon on ne sait plus quel état redonner au matériel).

**Relations (consignes du prof) :**
- 1,N en clé étrangère : l'équipement se choisit avec une **autocomplétion** (la liste est longue : `/materiel/recherche`, même `autocomplete.js` et même `champAutocomplete()` que pour les communes et les adhérents) ; la priorité et le statut (listes courtes) sont des **menus déroulants**.
- **Collection :** `Materiel::getMaintenances()` renvoie un tableau d'objets `Maintenance` (historique de l'équipement), chargé seulement quand on le demande (fiche du matériel).

**Sécurité :** `exigerRole(['admin','employe'])` sur toutes les routes (un adhérent est refusé, même en POST direct). La date de demande, le statut de départ et la date de fin ne viennent **jamais du formulaire** (le serveur les décide). Statut, priorité et équipement sont revérifiés en base. Recherche : les jokers `%` et `_` sont retirés avant le `LIKE`. Tout l'affichage passe par `e()`.

### 4 quater.3 Les tableaux de bord : taux de remplissage et maintenances

- `Stats::tauxRemplissage($planning, 7)` est un **calcul pur** : on lui donne le planning (`Creneau::getPlanning()`), il renvoie le taux global (places réservées ÷ places disponibles) et le taux par activité. Les **mêmes données** servent au tableau de bord admin et à celui de l'employé (avant, la boucle était écrite dans le contrôleur de l'employé).
- Les places disponibles d'un cours = `min(capacité de l'activité, capacité de la salle)`. Un cours sans inscrit n'est pas compté (le créneau n'existe qu'à partir de la 1re réservation).
- `Stats::nbMaintenancesEnCours()`, `maintenancesEnCours(5)` et `maintenancesParStatut()` alimentent la carte « Maintenances en cours ».
- 2 morceaux de vue réutilisés par les deux tableaux de bord : `views/partials/_carte_remplissage.php` et `_carte_maintenances.php`.

---

## 4 quinquies. Journal d'activité, droits et paramètres (administrateur)

### Le journal d'activité (`/journal`)

**Le MCD a été complété : 1 table `journal_activite`** (`migrations.sql` (étape 4)) : date et heure, id + nom + rôle de la personne, action, objet, détail, adresse IP. **Pas de clé étrangère, volontairement** : une ligne du journal doit rester même si la personne ou l'objet est supprimé ensuite (c'est une trace, pas une relation).

**Comment il se remplit : 3 points d'accrochage, pas un appel dans chaque contrôleur** (sinon on oublierait une page) :
- `redirect()` (`core/functions.php`) : après **chaque formulaire POST qui a réussi** (un message « success » est en session), `Journal::enregistrerSucces()` écrit la ligne. L'action vient de l'adresse (`/store` = Création, `/update` = Modification, `/destroy` = Suppression, `/souscrire` = Paiement, `/reserver` = Réservation...), le détail est le message déjà affiché à l'utilisateur ;
- `ConnexionController` : **échec de connexion** (identifiant tenté, **jamais le mot de passe**) et **déconnexion** (écrite avant de vider la session, sinon on ne saurait plus qui part) ;
- `exigerRole()` : **accès refusé** (quelqu'un a essayé d'ouvrir une page qui n'est pas pour lui : c'est ce qu'on veut voir dans un journal de sécurité).

**Ce qu'on ne journalise pas :** les consultations (GET) et les formulaires refusés par la validation (pas des actions réussies).

**Règles :** le journal est en **ajout seulement** (aucune route pour le modifier ou le supprimer). `Journal::ecrire()` ne fait **jamais planter** le site : si l'écriture échoue, on note l'erreur dans le journal du serveur et on continue. Page **admin uniquement**, avec filtres (action, rôle, nom, période), 30 lignes par page. Les filtres sont nettoyés (`Journal::filtres()` : date valide ou ignorée, rôle dans une liste fermée, jokers `%` et `_` retirés) et tous les affichages passent par `e()` (un identifiant tenté contenant du HTML s'affiche comme du texte).

### Droits et paramètres (`/parametre`)

**Les droits** : les droits sont **fixes dans le code** (chaque contrôleur commence par `exigerRole([...])`). La page montre la **matrice** des droits par rôle (`models/Droits.php`), en lecture seule. L'administrateur choisit le rôle de chaque personne (page Utilisateurs & rôles) mais ne peut pas inventer de droit : c'est volontaire (des droits modifiables en base sont une faille possible : si la table est modifiée, les protections tombent). **La matrice est testée** : un test appelle une page de chaque ligne avec chaque rôle et vérifie que le code réel correspond à ce que la matrice affiche.

**Les paramètres** : 1 table `parametre` (clé, valeur) pour 4 réglages modifiables :

| Réglage | Défaut | Bornes | Utilisé par |
|---|---|---|---|
| `cours_performance` | 8 | 1 à 31 | `TypeAbonnement::coursParMoisDe()` (quota de réservations) |
| `avance_max_mois` | 3 | 1 à 12 | `Adherent::moisAvanceMax()` (paiement d'avance) |
| `delai_maintenance_mois` | 6 | 1 à 24 | `Stats`, `MaterielController` (« maintenance à prévoir ») |
| `inactivite_minutes` | 120 | 5 à 480 | `utilisateur()` (déconnexion automatique) |

- Les libellés, valeurs par défaut et **bornes sont dans le code** (`Parametre::REGLAGES`), pas dans la base ni dans le formulaire : on ne fait confiance à aucun des deux. Une valeur hors bornes est refusée à l'enregistrement **et** ignorée à la lecture (retour à la valeur par défaut).
- Seules les clés de `REGLAGES` sont acceptées (impossible d'ajouter une clé inventée).
- `Parametre::valeur()` lit la base **une seule fois par requête** (cache `static`) et utilise la valeur par défaut si la table n'existe pas encore (migration pas importée) : le site ne plante pas.
- Chaque modification est écrite dans le journal par le mécanisme général (« Délai... : 6 → 12 mois »).

---

## 4 sexies. Activités : durée, salle et coach (cahier §4)

**Le MCD a été complété : 2 colonnes sur `activite`** (`migrations.sql` (étape 5)) : `Duree_Act` (texte, `NULL` = « Libre ») et `Id_Salle` (clé étrangère vers `salle`, `NULL` = pas de salle imposée). **Le coach n'a pas de colonne** : le lien existait déjà, `role_staff.Id_Act` relie un rôle (« Coach Zumba ») à une activité, et un employé a un rôle. Les coachs d'une activité sont donc les employés dont le rôle pointe vers elle (jointure `employe` → `role_staff`), lus par la méthode `Activite::getCoachs()` (collection chargée seulement quand on la demande, comme `Materiel::getMaintenances()`).

- **Où sont les règles ?** Dans `Reservation::errors()` : si l'activité impose une durée ou une salle, une réservation différente est **refusée avec un message** (« Cette activité dure 1 h », « …a lieu en Cours collectifs »). Je n'ai pas choisi de corriger en silence : l'utilisateur doit voir pourquoi.
- **Confort** : `public/js/activite-defauts.js` pré-remplit durée et salle quand on choisit l'activité (les valeurs viennent d'un attribut `data-defauts` écrit par `defautsActivites()`, échappé avec `e()`). **Ce n'est que du confort : le serveur revérifie tout**, on ne fait jamais confiance au navigateur.
- **Validation de la fiche activité** : la durée doit être dans la liste fermée `Reservation::DUREES`, la salle doit exister (sinon « salle inexistante »), et la capacité ne peut pas dépasser celle de la salle.
- **Zumba** : ajoutée aux données de test (1 h, 25 places, salle Cours collectifs) avec le coach Clara Lopez (`clopez` / `employe123`). Yoga a aussi un coach (`lrossi`).

## 4 septies. Créneaux créés directement par l'employé (cahier §2)

**Le MCD a été complété : `creneau` change** (`migrations.sql` (étape 6)). Avant, un créneau n'existait que lié à une réservation (`Id_Res` obligatoire) et la date/heure étaient sur `reservation` : impossible de publier un cours vide. Maintenant `Id_Res` est **facultatif** et `creneau` gagne `Date_Cre`, `Heure_Cre`, `Duree_Cre`. Deux sortes de lignes :

- **créneau lié** (`Id_Res` rempli) : la date/heure viennent de la réservation, les 3 nouvelles colonnes sont `NULL` ;
- **créneau seul** (`Id_Res` NULL) : créé par l'employé (`/creneau/new`), il porte sa propre date, heure et durée. Il y a 0 inscrit au départ.

- **Inscription** : l'adhérent réserve comme avant (même salle, activité, date, heure). Il n'y a pas de lien direct entre sa réservation et le créneau seul : c'est la **clé du cours** (date + heure + salle + activité) qui les relie. `Creneau::getPlanning()` fait deux requêtes puis **fusionne** en PHP : un cours = une ligne, avec le bon nombre d'inscrits.
- **Validation** (`Creneau::errors()`) : mêmes règles que la réservation : activité et salle existantes, salle ouverte, date pas dans le passé, durée dans la liste fermée, durée/salle imposées par l'activité, **salle libre** (pas de chevauchement avec une réservation ou un autre créneau) et pas de doublon.
- **Réservation** : `Reservation::errors()` tient maintenant compte des créneaux seuls (requête `UNION ALL`) : on ne peut pas réserver un autre cours qui chevauche un créneau publié dans la même salle, et un créneau seul ne compte jamais comme un inscrit.
- **Suppression** : seulement pour un créneau **seul** et **sans inscrit** (sinon on ferait disparaître le cours de personnes qui ont réservé). Un créneau lié à une réservation se gère par la réservation.
- **Impact** : le taux de remplissage du tableau de bord prend en compte les créneaux vides (c'est voulu : un cours vide fait baisser le taux), et le planning de l'espace adhérent les affiche, donc ils peuvent le réserver.

## 4 octies. Salles : localisation et équipements par type (cahier §9)

**Le MCD a été complété : 1 colonne sur `salle`** (`migrations.sql` (étape 7)) : `Localisation_Salle` (texte facultatif, 100 caractères, ex. « 1er étage »). C'est tout : **les équipements par type ne demandent aucune colonne**.

- **Équipements par type** : `Salle::getEquipements()` regroupe le matériel de la salle **par modèle** (`GROUP BY` sur `modele`) et compte le total et, avec `SUM(CASE WHEN ...)`, les pièces disponibles, en maintenance et hors service. On obtient « 8 vélos, 6 tapis, 4 elliptiques » en **une seule requête préparée**, au lieu de charger chaque machine puis de compter en PHP.
- **Pourquoi par modèle et pas par catégorie ?** La catégorie (Cardio, Musculation) est trop large pour dire « combien de vélos » ; le modèle (Vélo elliptique, Tapis de course) correspond à l'exemple du cahier des charges.
- La fiche garde en dessous le **détail pièce par pièce** (numéro d'inventaire et état), utile pour retrouver une machine précise.
- **Sécurité** : la localisation est validée (100 caractères maximum), enregistrée par requête préparée, affichée avec `e()` (une balise `<script>` saisie est affichée telle quelle, pas exécutée).

## 4 nonies. Mode clair / sombre et profil de l'adhérent

### Mode clair / sombre dans tous les espaces
- **Principe** : toutes les couleurs de `public/css/style.css` sont des **variables CSS** (`--bg-dark`, `--card-bg`, `--accent`, `--text-white`...) définies dans `:root` (sombre, par défaut). Le bloc `html[data-theme="light"]` ne fait que **redéfinir ces variables** : aucune page n'a de couleur écrite en dur, donc une seule feuille de style pour les deux thèmes.
- **Interrupteur** : `views/partials/_theme_switch.php` (inclus dans le menu admin/adhérent et dans la barre de l'employé) + `public/js/theme.js`, qui lit/écrit `localStorage['theme']` et pose `data-theme` sur `<html>`. Le script est dans le `<head>` pour éviter le « flash » de mauvaise couleur au chargement. Le choix est le même sur le site public et dans les espaces.
- **Tabulator** (tableau des adhérents) : son thème « midnight » est chargé après notre CSS, donc on le surcharge avec des sélecteurs plus précis (`html .tabulator ...`) qui utilisent nos variables.
- **Limite** : le choix est mémorisé par navigateur (pas dans la base).

### Mon profil (`/espace/profil`) : l'adhérent modifie ses informations
- **Deux formulaires séparés** : « Mes informations » (nom, prénom, email, téléphone, commune, identifiant) et « Mot de passe ».
- **Sécurité** : l'id de l'adhérent vient **toujours de la session** (jamais du formulaire) → impossible de modifier le compte d'un autre (IDOR). Le `UPDATE` de `Adherent::modifierProfil()` ne touche **que les colonnes personnelles** : même si on ajoute `idStatut`, `dateFin` ou `idTypeAbo` dans la requête, ils sont ignorés (protection contre l'affectation de masse). CSRF, requêtes préparées, sortie échappée comme partout.
- **Validation** : on réutilise `Personne::errors()` (nom, prénom, email unique sur les 3 tables, téléphone) + identifiant `[a-z0-9._-]{3,30}` unique sur les 3 tables + commune choisie dans la liste.
- **Mot de passe** : l'ancien est exigé (`password_verify`), 8 caractères minimum, confirmation identique, différent de l'ancien. Stocké avec `password_hash`. `session_regenerate_id(true)` après le changement. On n'utilise pas `refuser()` ici pour ne pas garder les mots de passe dans la session, et le journal ne les contient jamais.
- **Question probable** : « Pourquoi l'adhérent ne peut pas changer son abonnement ou son statut ici ? » → ce sont des données de gestion (paiement, suspension) : elles passent par le paiement ou par l'équipe.

### Images de la page d'accueil
- Photos des coachs (`lina.jpg`, `mehdi.jpg`, `clara.jpg`), fond du hero (`hero.jpg`) et fond du planning (`planning.jpg`) dans `public/assets/img/`. Elles sont **générées par IA** (ChatGPT) : à dire honnêtement si on te le demande. Les coachs de la page d'accueil sont des **profils d'illustration**, distincts des comptes employés de la base.
- Les URLs d'images passent par `asset()` pour fonctionner aussi quand le site n'est pas à la racine du serveur (ex. `localhost/sport_test/public`).

## 5. Sécurité : attaque → protection → où

| Attaque | Comment le site s'en protège | Où |
|---|---|---|
| **Injection SQL** : taper `' OR 1=1 --` dans un champ pour détourner la requête | **Requêtes préparées** (`prepare` + paramètres `:nom`). Jamais de variable collée dans le SQL. Pas de `SELECT *`. | tous les modèles |
| **XSS** : écrire `<script>…</script>` dans un champ pour l'exécuter chez les autres | Toute sortie passe par `e()` (`htmlspecialchars`). Côté JS : `textContent`, jamais `innerHTML`. | `core/functions.php` (`e()`), `autocomplete.js` |
| **CSRF** : un site pirate envoie un formulaire à ta place pendant que tu es connecté | **Jeton secret** par session dans chaque formulaire (`csrfField()`), vérifié sur tout POST. Cookie `SameSite=Lax`. | `core/Router.php`, `config/bootstrap.php` |
| **Vol de session** (via XSS) | Cookie de session **HttpOnly** (illisible par JavaScript) | `config/bootstrap.php` |
| **Fixation de session** | `session_regenerate_id(true)` à la connexion et à la déconnexion + `use_strict_mode` | `ConnexionController` |
| **Force brute** sur le mot de passe | **5 échecs = blocage 60 s** ; même message d'erreur si l'identifiant ou le mot de passe est faux (on ne dit pas lequel) | `ConnexionController::connecter()` |
| **Mots de passe volés en base** | Stockés **hachés** (`password_hash`), vérifiés avec `password_verify` | `Personne` |
| **Accès à une page sans en avoir le droit** | `exigerRole([...])` en première ligne de chaque action | tous les contrôleurs |
| **IDOR** : changer un numéro pour agir sur le compte d'un autre | Pour un adhérent, son numéro vient de la **session**, pas du formulaire | `AbonnementController::souscrire()` |
| **IDOR sur la réservation** : modifier `idAdh` ou `id` dans le formulaire pour réserver / annuler à la place d'un autre | `reserver()` ignore tout `idAdh` reçu (il vient de la session) ; `annuler()` vérifie que la réservation appartient à l'adhérent connecté | `EspaceController` |
| **Redirection ouverte** (`retour=http://site-pirate`) | `retour` n'est qu'un mot (`planning`, `accueil`…) cherché dans une **liste blanche** | `EspaceController::retour()` |
| **Triche sur le prix** (modifier le champ `prix` dans le navigateur) | Le prix n'est **jamais** lu dans le formulaire : il vient de la base | `AbonnementController::souscrire()` |
| **Données invalides** (prix négatif, date impossible, nom en double) | Validation **côté serveur** (`errors()`), en plus du HTML | `TypeAbonnement::errors()`, `Reservation::errors()`… |
| **Abus d'un mécanisme** (payer 50 fois d'avance) | Limite de 3 mois d'avance | `Adherent::erreursSouscription()` |
| **Injection SQL « de second ordre » / contournement par l'encodage** | `PDO::ATTR_EMULATE_PREPARES => false` : de **vraies** requêtes préparées, MySQL reçoit la requête et les valeurs séparément | `models/Database.php` |
| **Fuite d'informations par une erreur** (mot de passe de la base dans un message PHP) | Erreur de connexion interceptée (message neutre + journal du serveur) ; toute erreur imprévue affiche « Erreur 500 » sans détail (`APP_DEBUG=true` dans `.env` pour voir le détail en développement) | `models/Database.php`, `config/bootstrap.php` |
| **Session laissée ouverte** sur un poste partagé | Déconnexion automatique après 2 h d'inactivité ; déconnexion = session entièrement vidée | `utilisateur()`, `ConnexionController::deconnecter()` |
| **Cookie de session volé sur le réseau** | Cookie `Secure` activé automatiquement quand le site est en HTTPS | `config/bootstrap.php` |
| **Mot de passe faible** | 8 caractères minimum, stocké haché (bcrypt via `password_hash`) | `Personne::errors()` |
| **Lister les dossiers / lire README, .sql, .bat** | `Options -Indexes` + blocage des `.md`, `.sql`, `.bat` | `.htaccess` |
| **Endpoint public qui expose des données** | L'autocomplétion des communes est réservée au personnel connecté | `CommuneController` |
| **Fichiers sensibles accessibles** (`/.env` = mot de passe de la base) | `.htaccess` qui interdit `.env`, `database/`, `vendor/`, `models/`… (403) | `.htaccess` |
| **Clickjacking** (page affichée dans l'iframe d'un autre site) | En-tête `X-Frame-Options: SAMEORIGIN` | `config/bootstrap.php` |
| **Suppression en cascade dangereuse** | On refuse de supprimer ce qui est encore utilisé (formule avec adhérents, dernier admin, son propre compte) | contrôleurs |

**Audit du code (15/12/2026) :** relecture de tout le code. Vérifié : aucune requête SQL ne contient de variable collée (117 requêtes lues, toutes préparées ; les seuls `LIMIT` dynamiques sont des entiers typés `int`) ; aucune sortie HTML sans `e()` (les seules sorties « brutes » sont des nombres) ; les données passées au JavaScript utilisent `json_encode` avec `JSON_HEX_TAG`… ; **chaque route** (75) a une garde de rôle ou gère la session elle-même ; aucun `include` ni redirection construit avec une donnée de l'utilisateur ; aucun `var_dump` oublié.

**Ce qu'on n'a pas fait (à dire honnêtement) :** le blocage après 5 échecs de connexion est **par session** (un attaquant qui supprime son cookie repart de zéro : il faudrait une table des tentatives, donc modifier le MCD) ; les employés peuvent supprimer des adhérents, salles et activités (choix métier à confirmer avec le cahier des charges) ; pas de `Content-Security-Policy` (il y a des scripts dans les pages), pas de HTTPS en local donc pas de cookie `Secure`, pas de vrai paiement.

---

## 6. Questions probables du prof

**Pourquoi le coach n'est pas une colonne de `activite` ?** Parce que le lien existe déjà : `role_staff.Id_Act`. Ajouter `Id_Coach` dupliquerait l'information (risque d'incohérence) ; un coach est un employé, son rôle dit pour quelle activité.

**Pourquoi refuser la réservation au lieu de corriger la durée ?** Rejoindre un cours existant ne doit pas être cassé par une correction silencieuse, et le message explique la règle à l'utilisateur. Le JS ne fait que pré-remplir.

**Pourquoi rendre `Id_Res` facultatif plutôt que créer une réservation « vide » ?** Une réservation sans adhérent serait une ligne fantôme dans `reservation` (listes, statistiques, quotas faussés). Un créneau doit pouvoir exister sans personne : c'est le sens du cahier des charges (l'employé crée des créneaux horaires).

**Comment un adhérent s'inscrit à un créneau créé seul ?** En réservant le même cours : le planning regroupe par date + heure + salle + activité, donc sa réservation vient s'ajouter au cours déjà publié.

**Comment as-tu obtenu « 8 vélos, 6 tapis » sur la fiche d'une salle ?** Avec un `GROUP BY` sur le modèle et des `COUNT` / `SUM(CASE WHEN état = ...)` : c'est la base de données qui compte, pas une boucle PHP. Une seule requête, et aucune colonne de plus dans le MCD.

**Pourquoi PDO et des requêtes préparées ?** Pour séparer le SQL des données : la valeur saisie n'est jamais interprétée comme du SQL, donc pas d'injection.

**Pourquoi pas de `SELECT *` ?** On ne récupère que les colonnes utiles (moins de données qui circulent, et on ne laisse pas sortir par erreur le hash du mot de passe ou une colonne ajoutée plus tard).

**C'est quoi la différence entre `include` et `use` (trait) ?** `include` charge un fichier. `use` dans une classe copie les méthodes du trait dans cette classe. Il faut d'abord que le fichier du trait soit chargé (`models/index.php`), puis `use AccesBdd;` l'intègre.

**Pourquoi un trait et pas un `extends` ?** Une classe n'a qu'un seul parent. `Adherent` a déjà `Personne`.

**Pourquoi un Singleton ?** Une seule connexion à la base pour tous les modèles.

**Pourquoi le contrôleur ne contient pas de SQL ?** Chaque couche a un rôle : le SQL est dans le modèle, donc on le modifie à un seul endroit.

**À quoi sert `_form.php` ?** Le même formulaire sert à la création et à la modification (`$editing = isset($item)`), on ne le recopie pas.

**Comment tu gères un formulaire invalide ?** Le contrôleur appelle `errors()`. S'il y a des erreurs, `refuser()` enregistre les messages en session (« flash »), garde ce que l'utilisateur avait tapé (`old()`) et le renvoie sur le formulaire.

**Pourquoi une transaction pour une réservation ?** Elle écrit dans 3 tables (`reservation`, `prevoit`, `creneau`) : si l'une échoue, on annule tout pour ne pas avoir une réservation à moitié enregistrée.

**Pourquoi le prix n'est pas dans le formulaire de paiement ?** Un utilisateur peut modifier le HTML avec les outils du navigateur. Tout ce qui compte (prix, numéro d'adhérent) est retrouvé côté serveur.

**Pourquoi pas de table « paiement » ?** Le MCD ne devait pas être modifié, et le paiement est simulé : on enregistre l'effet (formule + date de fin), le reçu est reconstruit à l'affichage.

**Pourquoi un trigger alors que PHP vérifie déjà ?** Le PHP protège le site, le trigger protège la **base** : une donnée invalide ne peut pas entrer même par phpMyAdmin ou un autre programme. Si on supprimait le contrôle PHP par erreur, la base resterait cohérente.

**Pourquoi 3 tables de maintenance alors que le MCD était fixé ?** Il n'y avait aucun moyen d'enregistrer la panne (description, date, priorité, suivi, historique). L'ajout est isolé (il ne touche à aucune table existante) et a été validé avant de le faire.

**Pourquoi le journal n'a pas de clé étrangère ?** Une ligne du journal doit survivre à la suppression de la personne ou de l'objet concerné. Avec une clé étrangère, on ne pourrait plus supprimer un adhérent qui a une trace, ou on perdrait la trace.

**Pourquoi le journal est écrit dans `redirect()` et pas dans chaque contrôleur ?** Il y a une vingtaine d'actions : un appel par contrôleur serait oublié tôt ou tard. Toute action réussie se termine par un `redirect()`, donc un seul endroit suffit et couvre aussi les futures pages.

**Pourquoi les droits ne sont pas modifiables dans la base ?** Un droit modifiable en base, c'est une protection qu'on peut désactiver en modifiant une ligne (SQL injection, compte admin piraté). Les droits restent dans le code ; la base ne contient que des réglages sans danger, avec des bornes.

**Pourquoi une transaction quand on déclare une panne ?** Elle écrit dans 2 tables (`maintenance` et l'état du `materiel`) : si la 2e requête échoue, la 1re est annulée, on ne peut pas avoir une panne enregistrée avec un matériel encore « Disponible ».

**Pourquoi les 4 listes (marque, modèle...) n'ont pas chacune leur code ?** Elles ont exactement la même forme : un trait `Referentiel` (modèle) et un trait `GestionReferentiel` (contrôleur) évitent d'écrire 4 fois le même code.

**Où est le quota de cours par formule ?** Dans `TypeAbonnement::COURS_PAR_MOIS` (clé = numéro de formule). Une formule absente de la liste est illimitée. Amélioration possible : une colonne en base (mais ça modifierait le MCD).

---

## 7. Démo conseillée (5 minutes)

Comptes : `admin / admin123` · `jmoreau / employe123` · `jdupont / adherent123` (à supprimer avant la mise en ligne).

1. **Accueil** : montrer les 3 formules, dire qu'elles viennent de la base.
2. **Admin → Abonnements** : changer un prix, ajouter un avantage, recharger l'accueil.
3. **Visiteur** clique « Choisir cette formule » → connexion `jdupont` → arrive **directement** sur le paiement → payer → reçu.
4. **Espace adhérent** (`jdupont`) : accueil (prochain cours, `5 / 8`), puis **Planning** → clic sur **Réserver** → il apparaît dans **Mes réservations** → **Annuler** (le quota est libéré). Montrer qu'un cours « Complet » n'a pas de bouton.
5. **Admin → fiche de Karim Benali** (expiré) : « Encaisser » la formule Essentiel → il redevient **Actif**. Puis **Réservations** : réserver pour lui → refus « pas de cours collectifs ». Montrer l'**autocomplétion** de l'adhérent.
6. **Tableau de bord** admin : revenu mensuel estimé, adhérents par formule. Puis connexion `jmoreau` : **tableau de bord employé** (cours du jour, « Inscrire un adhérent », matériel à surveiller).
7. **Sécurité** : taper `<script>alert(1)</script>` dans un nom → affiché en texte ; ouvrir `/.env` → 403.

---

## 8. Limites et pistes d'amélioration
- Paiement simulé, pas de table de paiements ni de numéro de facture.
- Pas encore de page « Mon profil » pour que l'adhérent modifie ses coordonnées.
- Pas de limite d'heure pour annuler (on peut annuler jusqu'au début du cours).
- Tagline des formules (« Pour s'entraîner librement ») non stockée : le MCD n'a pas de colonne pour ça.
- Le journal n'est pas purgé (il grossit) et ne garde pas l'ancienne valeur des champs modifiés, seulement le message affiché. Les droits ne sont pas modifiables depuis le site.
- La maintenance ne peut pas être supprimée ni rouverte (choix voulu : historique). Pas de notification quand une panne est déclarée.
- `Content-Security-Policy` et cookie `Secure` à ajouter à la mise en ligne.
