<?php

/**
 * Matrice des droits : ce que chaque rôle peut faire. C'est la description de ce que le code applique
 * (chaque contrôleur commence par exigerRole([...])). Les droits sont fixes dans le code, pas dans la base :
 * un administrateur peut changer le RÔLE d'une personne, mais pas inventer de nouveaux droits.
 *
 * Valeurs : true = oui, false = non, 'perso' = seulement ses propres données.
 */
class Droits
{
    public const ROLES = ['admin' => 'Administrateur', 'employe' => 'Employé', 'adherent' => 'Adhérent'];

    // [fonctionnalité, admin, employé, adhérent]
    public const MATRICE = [
        ['Tableau de bord administrateur',                 true,  false, false],
        ['Tableau de bord employé',                        false, true,  false],
        ['Adhérents (liste, fiche, ajout, modification, suppression)', true, true, false],
        ['Encaisser un abonnement depuis la fiche adhérent', true, true,  false],
        ['Activités et salles',                            true,  true,  false],
        ['Créneaux (planning) et réservations de tous les adhérents', true, true, false],
        ['Matériel, marques, modèles, catégories, états',  true,  true,  false],
        ['Maintenance du matériel',                        true,  true,  false],
        ['Formules d\'abonnement et avantages (créer, modifier, supprimer)', true, false, false],
        ['Utilisateurs et rôles (employés, administrateurs)', true, false, false],
        ['Journal d\'activité',                            true,  false, false],
        ['Droits et paramètres',                           true,  false, false],
        ['Réserver et annuler un cours',                   false, false, 'perso'],
        ['Payer son abonnement, voir son reçu',            false, false, 'perso'],
        ['Voir son espace (planning, activités, mon abonnement)', false, false, 'perso'],
    ];
}
