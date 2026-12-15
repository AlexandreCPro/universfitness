<?php

/** Table `etat_materiel` : l'état d'un équipement. Les états 1 (Disponible), 2 (Maintenance) et 3 (Hors service) sont utilisés par le programme (liste de référence du matériel). */
class EtatMateriel
{
    use Referentiel;

    public const TABLE    = 'etat_materiel';
    public const COL_ID   = 'Id_EtatMat';
    public const COL_LIB  = 'Libelle_EtatMat';
    public const NOM      = 'État';
    public const PROTEGES = [1, 2, 3];
}
