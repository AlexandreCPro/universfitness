<?php

/**
 * Connexion à la base de données : classe SINGLETON.
 * Il n'existe qu'UNE seule instance de Database (donc une seule connexion PDO) pour toute l'application.
 *  - le constructeur est privé : impossible de faire "new Database()" depuis l'extérieur ;
 *  - __clone est privé et __wakeup est interdit : impossible de dupliquer l'instance ;
 *  - on passe toujours par Database::getInstance().
 */
class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        // On remonte d'un dossier (..) pour atteindre la racine où se trouvent vendor et .env
        require_once __DIR__ . '/../vendor/autoload.php';

        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
        $dotenv->load();

        $host     = $_ENV['DB_HOST'];
        $dbname   = $_ENV['DB_NAME'];
        $username = $_ENV['DB_USER'];
        $password = $_ENV['DB_PASSWORD'];

        $this->pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }

    private function __clone()
    {
    }

    public function __wakeup(): void
    {
        throw new Exception('Un Singleton ne peut pas être désérialisé.');
    }

    /** Renvoie l'unique instance (elle est créée au premier appel). */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }

        return self::$instance;
    }

    /** La connexion PDO partagée par tous les modèles. */
    public function getConnection(): PDO
    {
        return $this->pdo;
    }
}
