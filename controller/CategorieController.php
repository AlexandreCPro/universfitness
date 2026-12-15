<?php

// Catégories du matériel (modèle Categorie) : tout le code est dans le trait GestionReferentiel
class CategorieController
{
    use GestionReferentiel;

    public const MODELE = Categorie::class;
    public const URL    = '/categorie';
    public const TITRE  = 'Catégories';
}
