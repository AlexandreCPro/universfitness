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
    // Un formulaire POST vient de réussir : on le note dans le journal d'activité (un seul point d'accrochage pour tout le site)
    Journal::enregistrerSucces($_SERVER['PATH_INFO'] ?? '/');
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

    // Sans aucune action pendant N minutes (paramètre « inactivite_minutes », 120 par défaut), on déconnecte :
    // un poste laissé ouvert ne reste pas connecté indéfiniment
    if (isset($_SESSION['user'])) {
        $limite = Parametre::valeur('inactivite_minutes') * 60;
        if (time() - ($_SESSION['activite'] ?? time()) > $limite) {
            unset($_SESSION['user'], $_SESSION['activite']);
            flash('info', 'Tu as été déconnecté après ' . Parametre::valeur('inactivite_minutes') . ' minutes d\'inactivité.');
            return null;
        }
        $_SESSION['activite'] = time();
    }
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
        Journal::ecrire('Accès refusé', '', $_SERVER['PATH_INFO'] ?? '');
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
        1644    => (string)($e->errorInfo[2] ?? 'donnée refusée par la base.'),   // message écrit dans un trigger (SIGNAL)
        default => 'erreur de base de données.',
    };
}

// Durée et salle propres à chaque activité, pour pré-remplir les formulaires de réservation (voir js/activite-defauts.js)
// => {"4": {"duree": "1 h", "salle": 3}, ...} (seules les activités qui ont au moins une des deux)
function defautsActivites(array $activites): string
{
    $defauts = [];
    foreach ($activites as $a) {
        if ($a->getDuree() !== null || $a->getIdSalle() !== null) {
            $defauts[$a->getId()] = ['duree' => $a->getDuree(), 'salle' => $a->getIdSalle()];
        }
    }
    return e(json_encode($defauts, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT));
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


// Date AAAA-MM-JJ => "Lundi 14 décembre" (pour le planning)
function jourLong(string $date): string
{
    $jours = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
    $mois  = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $t     = strtotime($date);
    return $jours[(int)date('w', $t)] . ' ' . (int)date('j', $t) . ' ' . $mois[(int)date('n', $t) - 1];
}

// "Aujourd'hui", "Demain" ou "Lundi 14 décembre"
function jourRelatif(string $date): string
{
    if ($date === date('Y-m-d'))                          return "Aujourd'hui";
    if ($date === date('Y-m-d', strtotime('+1 day')))     return 'Demain';
    return jourLong($date);
}

// ---- Aides pour les tableaux de bord (admin et employé) ----

// Largeur d'une barre en % par rapport à la plus grande valeur de la série
function pourcent(int $valeur, array $serie): int
{
    $max = max($serie ?: [0]);
    return $max > 0 ? (int)round($valeur * 100 / $max) : 0;
}

// Couleur de la barre selon l'état du matériel : 'ok' (vert), 'warn' (orange) ou 'off' (rouge)
function classeEtat(string $libelle): string
{
    $l = mb_strtolower($libelle);
    if (str_contains($l, 'dispo'))   return 'ok';
    if (str_contains($l, 'mainten')) return 'warn';
    return 'off';
}

// Couleur du badge selon la priorité d'une maintenance (1 Basse, 2 Normale, 3 Haute, 4 Urgente)
function classePriorite(int $idPriorite): string
{
    return match (true) {
        $idPriorite >= 4 => 'badge-off',
        $idPriorite === 3 => 'badge-warn',
        $idPriorite === 2 => 'badge-ok',
        default => 'badge-neutral',
    };
}

// ['Disponible' => 12, 'Maintenance' => 2, ...] => ['dispo' => 12, 'maint' => 2, 'hs' => 0]
function totauxMateriel(array $materiel): array
{
    $t = ['dispo' => 0, 'maint' => 0, 'hs' => 0];
    foreach ($materiel as $libelle => $nb) {
        $classe = classeEtat((string)$libelle);
        $t[$classe === 'ok' ? 'dispo' : ($classe === 'warn' ? 'maint' : 'hs')] += $nb;
    }
    return $t;
}

// Date AAAA-MM-JJ => "Lun", "Mar"...
function jourCourt(string $date): string
{
    return ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'][(int)date('w', strtotime($date))];
}

// Lien "Réserver" vers le formulaire de réservation, déjà rempli avec un cours du planning (employé / admin)
function lienReserver(array $c): string
{
    return url('/reservation/new') . '?' . http_build_query([
        'idAct' => $c['Id_Act'], 'idSalle' => $c['Id_Salle'], 'date' => $c['Date_Res'],
        'heure' => substr($c['Heure_Res'], 0, 5), 'duree' => $c['Duree_Res'],
    ]);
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
