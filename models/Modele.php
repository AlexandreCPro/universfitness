<?php

/** Table `modele` : le modèle d'un équipement (tapis de course, banc...) (liste de référence du matériel). */
class Modele
{
    use Referentiel;

    public const TABLE    = 'modele';
    public const COL_ID   = 'Id_Mod';
    public const COL_LIB  = 'Libelle_Mod';
    public const NOM      = 'Modèle';
    public const PROTEGES = [];
}
