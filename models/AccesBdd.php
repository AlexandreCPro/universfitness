<?php

/**
 * Trait : morceau de code réutilisable que l'on "inclut" dans une classe avec `use AccesBdd;`.
 * Une classe PHP ne peut hériter (extends) que d'UNE seule classe, mais elle peut utiliser plusieurs traits.
 * Ici : la connexion à la base, écrite une seule fois et partagée par tous les modèles.
 */
trait AccesBdd
{
    protected static function pdo(): PDO
    {
        return Database::getInstance()->getConnection();
    }
}
