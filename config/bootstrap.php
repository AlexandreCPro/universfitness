<?php

// --- Sécurité : cookie de session et en-têtes HTTP (exécuté avant tout session_start) ---
ini_set('session.cookie_httponly', '1');   // le cookie de session n'est pas lisible par du JavaScript (limite le vol via XSS)
ini_set('session.cookie_samesite', 'Lax'); // le cookie n'est pas envoyé par un autre site (limite le CSRF)
ini_set('session.use_strict_mode', '1');   // refuse un identifiant de session inventé par un attaquant
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    ini_set('session.cookie_secure', '1'); // en HTTPS, le cookie de session ne circule jamais en clair
}
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');     // la page ne peut pas être affichée dans l'iframe d'un autre site
header('Referrer-Policy: same-origin');

// Erreur non prévue : le visiteur voit un message neutre (jamais de détail technique), le détail va dans le journal du serveur.
// Pour voir le détail en développement : ajouter APP_DEBUG=true dans le fichier .env
set_exception_handler(function (Throwable $e): void {
    error_log((string)$e);
    http_response_code(500);
    if (filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
        echo '<pre>' . htmlspecialchars((string)$e, ENT_QUOTES, 'UTF-8') . '</pre>';
    } else {
        echo '<!DOCTYPE html><meta charset="UTF-8"><title>Erreur</title><body style="font-family:sans-serif;background:#0a0a0a;color:#fff;text-align:center;padding-top:80px"><h1>Erreur 500</h1><p>Une erreur est survenue. Réessaie dans un instant.</p>';
    }
});

define('BASE', str_replace('/public/index.php', '', $_SERVER['SCRIPT_NAME']));

define('VIEWS', ROOT . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR);
define('CORE', ROOT . DIRECTORY_SEPARATOR . 'core' . DIRECTORY_SEPARATOR);
define('MODELS', ROOT . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR);

// Chargement automatique : "new Adherent()" charge models/Adherent.php tout seul
spl_autoload_register(function (string $class): void {
    $file = MODELS . $class . '.php';
    if (is_file($file)) {
        include_once $file;
    }
});

include CORE . 'Router.php';
include ROOT . '/controller/index.php';

$router = new Router;

include ROOT . '/config/routes.php';
