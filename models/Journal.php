<?php

/**
 * Table `journal_activite` : la trace de ce qui se passe sur le site (qui, quoi, quand, d'où).
 * Le journal est en AJOUT SEULEMENT : le site ne modifie ni ne supprime jamais une ligne.
 *
 * Écriture : Journal::ecrire() est appelée à 3 endroits seulement (pas dans chaque contrôleur) :
 *   - redirect() (core/functions.php) : après chaque formulaire POST réussi (création, modification, suppression, paiement...) ;
 *   - ConnexionController : échec de connexion et déconnexion ;
 *   - exigerRole() : accès refusé.
 */
class Journal
{
    use AccesBdd;

    public const PAR_PAGE = 30;

    // Verbe affiché selon le dernier morceau de l'adresse (/materiel/store => « Création »)
    private const ACTIONS = [
        'store' => 'Création', 'update' => 'Modification', 'destroy' => 'Suppression',
        'souscrire' => 'Paiement', 'reserver' => 'Réservation', 'annuler' => 'Annulation',
        'connexion' => 'Connexion',
    ];

    private ?int $id;
    private string $dateHeure;
    private ?int $idPer;
    private string $nom;
    private string $role;
    private string $action;
    private string $objet;
    private string $detail;
    private string $ip;

    public function __construct(?int $id, string $dateHeure, ?int $idPer, string $nom, string $role, string $action, string $objet, string $detail, string $ip)
    {
        $this->id = $id;
        $this->dateHeure = $dateHeure;
        $this->idPer = $idPer;
        $this->nom = $nom;
        $this->role = $role;
        $this->action = $action;
        $this->objet = $objet;
        $this->detail = $detail;
        $this->ip = $ip;
    }

    public function getId(): ?int { return $this->id; }
    public function getDateHeure(): string { return $this->dateHeure; }
    public function getIdPer(): ?int { return $this->idPer; }
    public function getNom(): string { return $this->nom; }
    public function getRole(): string { return $this->role; }
    public function getAction(): string { return $this->action; }
    public function getObjet(): string { return $this->objet; }
    public function getDetail(): string { return $this->detail; }
    public function getIp(): string { return $this->ip; }

    // ---- Écriture ----

    /** Ajoute une ligne. Ne fait JAMAIS planter le site : si l'écriture échoue, on le note dans le journal du serveur. */
    public static function ecrire(string $action, string $objet = '', string $detail = '', ?array $user = null): void
    {
        try {
            $user ??= $_SESSION['user'] ?? null;
            $stmt = self::pdo()->prepare(
                'INSERT INTO journal_activite (DateHeure_Journal, IdPer_Journal, Nom_Journal, Role_Journal, Action_Journal, Objet_Journal, Detail_Journal, Ip_Journal)
                 VALUES (:date, :idper, :nom, :role, :action, :objet, :detail, :ip)'
            );
            $stmt->execute([
                'date'   => date('Y-m-d H:i:s'),
                'idper'  => isset($user['id']) ? (int)$user['id'] : null,
                'nom'    => isset($user['nom']) ? mb_substr((string)$user['nom'], 0, 100) : null,
                'role'   => isset($user['role']) ? mb_substr((string)$user['role'], 0, 20) : null,
                'action' => mb_substr($action, 0, 40),
                'objet'  => $objet !== '' ? mb_substr($objet, 0, 40) : null,
                'detail' => $detail !== '' ? mb_substr($detail, 0, 255) : null,
                'ip'     => mb_substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
            ]);
        } catch (Throwable $e) {
            error_log('Journal : écriture impossible : ' . $e->getMessage());
        }
    }

    /**
     * Appelée par redirect() : si un formulaire POST vient de réussir (message « success » en session),
     * on l'écrit dans le journal. $chemin = adresse de la requête, ex. '/materiel/destroy'.
     */
    public static function enregistrerSucces(string $chemin): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !isset($_SESSION['user'])) {
            return;
        }
        $message = '';
        foreach (array_reverse($_SESSION['flash'] ?? []) as $f) {
            if (($f['type'] ?? '') === 'success') {
                $message = (string)$f['message'];
                break;
            }
        }
        if ($message === '') {
            return;
        }
        $morceaux = explode('/', trim($chemin, '/'));
        $dernier  = end($morceaux);
        $action   = self::ACTIONS[$dernier] ?? ucfirst($dernier);
        $objet    = count($morceaux) > 1 ? $morceaux[0] : ($dernier === 'connexion' ? 'session' : '');
        self::ecrire($action, $objet, $message);
    }

    // ---- Lecture (page administrateur) ----

    /** Conditions communes au comptage et à la lecture : chaque filtre vide est ignoré (:x = '' OR ...). */
    private const WHERE = 'WHERE (:action = \'\' OR Action_Journal = :action2)
                             AND (:role = \'\' OR Role_Journal = :role2)
                             AND (:nom = \'\' OR Nom_Journal LIKE :nom2)
                             AND (:debut = \'\' OR DateHeure_Journal >= :debut2)
                             AND (:fin = \'\' OR DateHeure_Journal < :fin2)';

    /** @param array{action:string,role:string,nom:string,debut:string,fin:string} $f filtres déjà nettoyés (voir filtres()) */
    private static function lier(PDOStatement $stmt, array $f): void
    {
        $stmt->bindValue('action', $f['action']);
        $stmt->bindValue('action2', $f['action']);
        $stmt->bindValue('role', $f['role']);
        $stmt->bindValue('role2', $f['role']);
        $stmt->bindValue('nom', $f['nom']);
        $stmt->bindValue('nom2', '%' . $f['nom'] . '%');
        $stmt->bindValue('debut', $f['debut']);
        $stmt->bindValue('debut2', $f['debut'] !== '' ? $f['debut'] . ' 00:00:00' : '1000-01-01 00:00:00'); // valeur neutre si pas de filtre
        // « fin » est incluse : on compare avec le lendemain à minuit
        $finExclue = $f['fin'] !== '' ? date('Y-m-d', strtotime($f['fin'] . ' +1 day')) . ' 00:00:00' : '9999-12-31 00:00:00';
        $stmt->bindValue('fin', $f['fin']);
        $stmt->bindValue('fin2', $finExclue);
    }

    /** Nettoie les filtres reçus dans l'adresse (valeurs inconnues = filtre ignoré). */
    public static function filtres(array $get): array
    {
        $date = function (string $d): string {
            $o = DateTime::createFromFormat('Y-m-d', $d);
            return $o && $o->format('Y-m-d') === $d ? $d : '';
        };
        $role = (string)($get['role'] ?? '');
        $nom  = trim(str_replace(['%', '_'], '', (string)($get['nom'] ?? '')));
        return [
            'action' => mb_substr(trim((string)($get['action'] ?? '')), 0, 40),
            'role'   => in_array($role, ['admin', 'employe', 'adherent'], true) ? $role : '',
            'nom'    => mb_substr($nom, 0, 100),
            'debut'  => $date((string)($get['debut'] ?? '')),
            'fin'    => $date((string)($get['fin'] ?? '')),
        ];
    }

    public static function compter(array $f): int
    {
        $stmt = self::pdo()->prepare('SELECT COUNT(*) FROM journal_activite ' . self::WHERE);
        self::lier($stmt, $f);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    /** @return Journal[]  Une page de lignes, les plus récentes d'abord. */
    public static function getPage(array $f, int $page): array
    {
        $stmt = self::pdo()->prepare(
            'SELECT Id_Journal, DateHeure_Journal, IdPer_Journal, Nom_Journal, Role_Journal, Action_Journal, Objet_Journal, Detail_Journal, Ip_Journal
             FROM journal_activite ' . self::WHERE . '
             ORDER BY DateHeure_Journal DESC, Id_Journal DESC
             LIMIT ' . self::PAR_PAGE . ' OFFSET ' . (max(1, $page) - 1) * self::PAR_PAGE
        );
        self::lier($stmt, $f);
        $stmt->execute();
        return array_map(fn(array $r) => new Journal(
            (int)$r['Id_Journal'], (string)$r['DateHeure_Journal'], isset($r['IdPer_Journal']) ? (int)$r['IdPer_Journal'] : null,
            (string)($r['Nom_Journal'] ?? ''), (string)($r['Role_Journal'] ?? ''), (string)$r['Action_Journal'],
            (string)($r['Objet_Journal'] ?? ''), (string)($r['Detail_Journal'] ?? ''), (string)($r['Ip_Journal'] ?? '')
        ), $stmt->fetchAll());
    }

    /** Actions déjà présentes dans le journal (pour la liste déroulante du filtre). */
    public static function getActions(): array
    {
        return array_column(self::pdo()->query('SELECT DISTINCT Action_Journal FROM journal_activite ORDER BY Action_Journal')->fetchAll(), 'Action_Journal');
    }
}
