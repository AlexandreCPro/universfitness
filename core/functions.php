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

// ---- Authentification (session) ----

// Utilisateur connecté : ['id' => 3, 'role' => 'admin'|'employe'|'adherent', 'nom' => 'Jean Dupont'] ou null
function utilisateur(): ?array
{
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    return $_SESSION['user'] ?? null;
}

// Page d'accueil de chaque rôle (là où on est renvoyé après la connexion)
function accueilRole(string $role): string
{
    return match ($role) {
        'admin'    => '/admin',
        'employe'  => '/espace/employe',
        default    => '/espace/adherent',
    };
}

// À appeler en début d'action : bloque l'accès si l'utilisateur n'a pas un des rôles autorisés
function exigerRole(array $roles): void
{
    $user = utilisateur();
    if ($user === null) {
        flash('error', 'Connecte-toi pour accéder à cette page.');
        redirect('/connexion');
    }
    if (!in_array($user['role'], $roles, true)) {
        flash('error', "Tu n'as pas accès à cette page.");
        redirect(accueilRole($user['role']));
    }
}

// ---- Aides pour les contrôleurs (formulaires) ----

// Affiche les erreurs, garde la saisie et revient sur le formulaire
function refuser(array $errors, string $retour): never
{
    foreach ($errors as $message) {
        flash('error', $message);
    }
    flashOld($_POST);
    redirect($retour);
}

// Message lisible pour une erreur SQL (1062 = valeur déjà existante, 1451 = encore utilisé ailleurs)
function messageSql(PDOException $e): string
{
    return match ($e->errorInfo[1] ?? 0) {
        1062    => 'cette valeur existe déjà.',
        1451    => 'cet élément est encore utilisé ailleurs.',
        default => 'erreur de base de données.',
    };
}

// <option> pour une liste déroulante : $lignes = [['id'=>..,'libelle'=>..], ...], $courant = valeur sélectionnée
function options(array $lignes, $courant, string $vide = '-- Choisir --'): string
{
    $html = '<option value="">' . e($vide) . '</option>';
    foreach ($lignes as $l) {
        $sel   = (string)$courant === (string)$l['id'] ? ' selected' : '';
        $html .= '<option value="' . (int)$l['id'] . '"' . $sel . '>' . e($l['libelle']) . '</option>';
    }
    return $html;
}

// Date AAAA-MM-JJ => JJ-MM-AAAA (vide si pas de date)
function dateFr(?string $date): string
{
    return $date ? Adherent::sqlVersFr($date) : '';
}


/**
 * Champ avec autocomplétion (HTML) : un texte que l'on tape + un champ caché qui contient l'id choisi.
 * Réutilisé partout (communes, adhérents...). Le script public/js/autocomplete.js fait le reste.
 *  $nom         : name du champ texte (aussi son id)
 *  $nomCache    : name du champ caché qui reçoit l'id de l'élément choisi
 *  $url         : adresse qui renvoie le JSON [{id, libelle, detail}]
 *  $min         : nombre de lettres avant de lancer la recherche
 */
function champAutocomplete(string $nom, string $nomCache, string $url, string $texte = '', string $idChoisi = '', int $min = 3, string $placeholder = '', bool $requis = false): string
{
    $placeholder = $placeholder !== '' ? $placeholder : 'Tape au moins ' . $min . ' lettres';

    return '<div class="recherche-auto" data-url="' . e($url) . '" data-min="' . $min . '" data-cible="' . e($nomCache) . '" data-message="message-' . e($nom) . '">'
        . '<input type="text" id="' . e($nom) . '" name="' . e($nom) . '" value="' . e($texte) . '" class="form-control" maxlength="100" autocomplete="off"'
        . ' placeholder="' . e($placeholder) . '" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="resultats-' . e($nom) . '"' . ($requis ? ' required' : '') . '>'
        . '<div id="resultats-' . e($nom) . '" class="resultats" role="listbox" hidden></div>'
        . '</div>'
        . '<input type="hidden" id="' . e($nomCache) . '" name="' . e($nomCache) . '" value="' . e($idChoisi) . '">'
        . '<small id="message-' . e($nom) . '" class="muted" aria-live="polite"></small>';
}
