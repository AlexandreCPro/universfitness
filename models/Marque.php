<?php

/** Table `marque` : la marque d'un équipement (Technogym, Decathlon...) (liste de référence du matériel). */
class Marque
{
    use Referentiel;

    public const TABLE    = 'marque';
    public const COL_ID   = 'Id_Mar';
    public const COL_LIB  = 'Nom_Mar';
    public const NOM      = 'Marque';
    public const PROTEGES = [];
}
