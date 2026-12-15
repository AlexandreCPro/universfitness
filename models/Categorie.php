<?php

/** Table `categorie` : la catégorie d'un équipement (cardio, musculation...) (liste de référence du matériel). */
class Categorie
{
    use Referentiel;

    public const TABLE    = 'categorie';
    public const COL_ID   = 'Id_Cat';
    public const COL_LIB  = 'Libelle_Cat';
    public const NOM      = 'Catégorie';
    public const PROTEGES = [];
}
