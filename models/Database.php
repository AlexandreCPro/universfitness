<?php

class Database
{
    private static ?PDO $pdo = null;

    public static function getPdo(): PDO
    {
        if (is_null(self::$pdo)) {
            // On remonte d'un dossier (..) pour atteindre la racine où se trouvent vendor et .env
            require_once __DIR__ . '/../vendor/autoload.php';

            $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
            $dotenv->load();

            $host = $_ENV['DB_HOST'];
            $dbname = $_ENV['DB_NAME'];
            $username = $_ENV['DB_USER'];
            $password = $_ENV['DB_PASSWORD'];

            self::$pdo = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        }
        
        return self::$pdo;
    }
}