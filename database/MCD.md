# MCD – Univers Fitness (version corrigée)

```mermaid
erDiagram
    PERSONNE ||--o| ADHERENT : "est un"
    PERSONNE ||--o| EMPLOYE : "est un"
    PERSONNE ||--o| ADMINISTRATEUR : "est un"
    STATUT_ADHERENT ||--o{ ADHERENT : "a pour statut"
    TYPE_ABONNEMENT |o--o{ ADHERENT : "choisit"
    PRIX_ABONNEMENT ||--o{ TYPE_ABONNEMENT : "tarife"
    ADMINISTRATEUR ||--o{ OFFRE : "crée"
    TYPE_ABONNEMENT ||--o{ OFFRE : "est proposé dans"
    ROLE_STAFF ||--o{ EMPLOYE : "occupe"
    ROLE_STAFF ||--o{ ADMINISTRATEUR : "occupe"
    ACTIVITE |o--o{ ROLE_STAFF : "encadre"
    ADHERENT ||--o{ PREVOIT : "réserve"
    RESERVATION ||--o{ PREVOIT : "est réservée par"
    STATUT_RESERVATION ||--o{ RESERVATION : "a pour statut"
    ACTIVITE ||--o{ RESERVATION : "concerne"
    RESERVATION ||--o{ CRENEAU : "se déroule dans"
    SALLE ||--o{ CRENEAU : "accueille"
    ACTIVITE ||--o{ CRENEAU : "est pratiquée dans"
    ETAT_SALLE ||--o{ SALLE : "décrit"
    SALLE ||--o{ MATERIEL : "contient"
    ETAT_MATERIEL ||--o{ MATERIEL : "décrit"
    MODELE ||--o{ MATERIEL : "type"
    CATEGORIE ||--o{ MATERIEL : "classe"
    MARQUE ||--o{ MATERIEL : "fabrique"
    MATERIEL ||--o{ MAINTENANCE : "fait l'objet de"
    STATUT_MAINTENANCE ||--o{ MAINTENANCE : "a pour statut"
    PRIORITE_MAINTENANCE ||--o{ MAINTENANCE : "a pour priorité"

    PERSONNE { int Id_Per PK
               string Email_Per UK
               string Tel_Per
               string Nom_Per
               string Prenom_Per
               string mdp_personne }
    ADHERENT { int Id_Per PK,FK
               int Num_Adh UK "auto"
               date DateIns_Adh
               date DateFin_Adh
               int Id_StatutAdh FK
               int Id_TypeAbo FK "nullable" }
    EMPLOYE { int Id_Per PK,FK
              int Num_Emp UK "auto"
              int Id_RoleStaff FK }
    ADMINISTRATEUR { int Id_Per PK,FK
                     int Num_Admin UK "auto"
                     int Id_RoleStaff FK }
    TYPE_ABONNEMENT { int Id_TypeAbo PK
                      string Libelle_TypeAbo
                      int Id_PrixAbo FK }
```

## Ce qui a été corrigé

| Problème | Correction |
|---|---|
| `type_abonnement.Id_Per` pointait vers **un** adhérent : un type d'abonnement (catalogue : Mensuel, Annuel…) appartenait à une seule personne. | Colonne supprimée. C'est l'adhérent qui choisit son type : nouvelle colonne `adherent.Id_TypeAbo` (facultative). Les liens existants sont recopiés avant suppression. |
| `adherent`, `administrateur`, `employe` → `personne` sans règle de suppression. | `ON DELETE CASCADE` : supprimer la personne supprime sa ligne fille. Reste bloqué si l'adhérent a encore des réservations. |
| Un même email pouvait exister pour plusieurs personnes. | Clé unique sur `personne.Email_Per` (plusieurs NULL autorisés). |
| Fin d'abonnement possible avant l'inscription. | Contrainte `CHECK (DateFin_Adh >= DateIns_Adh)`. |
| Aucun statut dans `statut_adherent` → formulaire inutilisable. | Statuts de base : Actif, Expiré, Suspendu (seulement si la table est vide). |

## À décider de ton côté (non modifié, ce n'est pas clairement une erreur)

- `creneau` contient `Id_Act` **et** `Id_Res`, alors que `reservation` contient déjà `Id_Act` : l'activité peut être renseignée à deux endroits et se contredire.
- `prix_abonnement` est une table à part pour un seul prix par type : une colonne `Prix_Abo` dans `type_abonnement` suffirait, sauf si plusieurs types partagent volontairement le même tarif.
- `reservation.Duree_Res` et `salle.Superficie_Salle` sont en texte : un nombre (minutes, m²) permettrait calculs et tris.
- Une personne peut être à la fois adhérent et employé (rien ne l'empêche). Si ce n'est pas voulu, il faut une règle d'exclusion.


## Ajout (décembre 2026) : maintenance du matériel

Le cahier des charges demande de déclarer une panne, de suivre la demande (problème, date, priorité, statut) et de **conserver l'historique** des interventions. Le MCD n'avait aucune table pour ça : **3 tables ont été ajoutées**, rien d'autre n'a été modifié.

```mermaid
erDiagram
    MATERIEL ||--o{ MAINTENANCE : "fait l'objet de"
    STATUT_MAINTENANCE ||--o{ MAINTENANCE : "a pour statut"
    PRIORITE_MAINTENANCE ||--o{ MAINTENANCE : "a pour priorité"
    MAINTENANCE { int Id_Maint PK
                  string Probleme_Maint
                  date DateDemande_Maint
                  date DateFin_Maint "nullable"
                  int Num_Inventaire FK
                  int Id_StatutMaint FK
                  int Id_PrioriteMaint FK }
    STATUT_MAINTENANCE { int Id_StatutMaint PK
                         string Libelle_StatutMaint }
    PRIORITE_MAINTENANCE { int Id_PrioriteMaint PK
                           string Libelle_PrioriteMaint }
```

Statuts : 1 Ouverte, 2 Prise en charge, 3 En attente de pièce, 4 Terminée. Priorités : 1 Basse, 2 Normale, 3 Haute, 4 Urgente. Script : `migration_maintenance.sql` (base existante) ou `univers_fitness.sql` (base neuve).

## Ajout (décembre 2026) : journal d'activité et paramètres

Deux tables **indépendantes** (aucune clé étrangère, aucune table existante modifiée) :

| Table | Colonnes | Rôle |
|---|---|---|
| `journal_activite` | `Id_Journal` (PK), `DateHeure_Journal`, `IdPer_Journal`, `Nom_Journal`, `Role_Journal`, `Action_Journal`, `Objet_Journal`, `Detail_Journal`, `Ip_Journal` | qui a fait quoi, quand et d'où |
| `parametre` | `Cle_Param` (PK), `Valeur_Param` | réglages modifiables par l'administrateur |

Pas de clé étrangère dans le journal : la ligne doit survivre à la suppression de la personne ou de l'objet concerné (une trace n'est pas une relation). Paramètres : `cours_performance` (8), `avance_max_mois` (3), `delai_maintenance_mois` (6), `inactivite_minutes` (120). Script : `migration_journal_parametres.sql` (base existante) ou `univers_fitness.sql` (base neuve).
