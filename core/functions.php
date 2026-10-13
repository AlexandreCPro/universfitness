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
    return $_SERVER['SCRIPT_NAME'] . $path;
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
