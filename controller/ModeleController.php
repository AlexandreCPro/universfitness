<?php

// Modèles du matériel (modèle Modele) : tout le code est dans le trait GestionReferentiel
class ModeleController
{
    use GestionReferentiel;

    public const MODELE = Modele::class;
    public const URL    = '/modele';
    public const TITRE  = 'Modèles';
}
