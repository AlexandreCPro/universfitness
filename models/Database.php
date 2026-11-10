<?php

<<<<<<< HEAD
use Dotenv\Dotenv;

=======
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
class Database
{
    private static ?PDO $pdo = null;

    public static function getPdo(): PDO
    {
<<<<<<< HEAD
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $root = dirname(__FILE__, 2);

        require_once $root . '/vendor/autoload.php';

        $dotenv = Dotenv::createImmutable($root);
        $dotenv->safeLoad();
        $dotenv->required(['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS']);

        self::$pdo = new PDO(
            'mysql:host=' . $_ENV['DB_HOST'] . ';dbname=' . $_ENV['DB_NAME'] . ';charset=utf8mb4',
            $_ENV['DB_USER'],
            $_ENV['DB_PASS'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        return self::$pdo;
    }
}
=======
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
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
