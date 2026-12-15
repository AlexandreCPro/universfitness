<?php

// États du matériel du matériel (modèle EtatMateriel) : tout le code est dans le trait GestionReferentiel
class EtatMaterielController
{
    use GestionReferentiel;

    public const MODELE = EtatMateriel::class;
    public const URL    = '/etatmat';
    public const TITRE  = 'États du matériel';
}
