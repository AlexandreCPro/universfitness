<?php

function view(string $vue, array $parametres = []): void
{
    extract($parametres);
    ob_start();
    include VIEWS . $vue . '.php';
    $_content = ob_get_clean();
    include VIEWS . 'partials/layout.php';
}

function isActive(array $routes): string
{
    $current = $_SERVER['PATH_INFO'] ?? '/';
    return in_array($current, $routes) ? 'active' : '';
}

function e(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function truncate(string $text, int $length = 150): string
{
    if (mb_strlen($text) <= $length) return $text;
    return mb_substr($text, 0, $length) . '…';
}

function url(string $path = '/'): string
{
<<<<<<< HEAD
    return str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']) . $path;
=======
    return $_SERVER['SCRIPT_NAME'] . $path;
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
}

function asset(string $path): string
{
    return rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/' . ltrim($path, '/');
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function flash(string $type, string $message): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function pullFlash(): array
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}
<<<<<<< HEAD

// Mémorise la saisie du formulaire pour la réafficher après une erreur (jamais le mot de passe)
function flashOld(array $data): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    unset($data['mdp'], $data['_token'], $data['_method']);
    $_SESSION['old'] = $data;
}

// Valeur saisie avant l'erreur si elle existe, sinon la valeur par défaut
function old(string $key, string $default = ''): string
{
    static $old = null;
    if ($old === null) {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        $old = $_SESSION['old'] ?? [];
        unset($_SESSION['old']);
    }
    return array_key_exists($key, $old) ? (string)$old[$key] : $default;
}

function csrfToken(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
}

function csrfField(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrfToken()) . '">';
}

function csrfValide(): bool
{
    return hash_equals(csrfToken(), (string)($_POST['_token'] ?? ''));
}

// Classe CSS de la pastille de statut (Actif / Expiré / Suspendu...)
function badgeClass(string $libelle): string
{
    return match (mb_strtolower($libelle)) {
        'actif'    => 'badge-ok',
        'expiré', 'expire' => 'badge-off',
        'suspendu' => 'badge-warn',
        default    => 'badge-neutral',
    };
}
=======
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
