<?php

/**
 * Classe mère de tous les modèles.
 * Elle fournit la connexion à la base : les modèles n'ont plus à la recréer chacun de leur côté
 * (le code est écrit une seule fois et réutilisé par toutes les classes filles).
 */
abstract class Model
{
    protected static function pdo(): PDO
    {
        return Database::getInstance()->getConnection();
    }
}
