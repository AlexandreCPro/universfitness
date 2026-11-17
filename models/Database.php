<?php

class Database
{
    private static ?PDO $pdo = null;

    public static function getPdo(): PDO
    {
        if (is_null(self::$pdo)) {
            self::$pdo = new PDO(
                'mysql:host=localhost;dbname=univers_fitness;charset=utf8mb4',
                'root',
                '',
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        }
        return self::$pdo;
    }
}
