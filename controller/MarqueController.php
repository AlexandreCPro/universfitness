<?php

// Marques du matériel (modèle Marque) : tout le code est dans le trait GestionReferentiel
class MarqueController
{
    use GestionReferentiel;

    public const MODELE = Marque::class;
    public const URL    = '/marque';
    public const TITRE  = 'Marques';
}
