<?php

/**
 * Table `parametre` : les réglages de l'application que l'administrateur peut modifier (clé -> nombre entier).
 * Les libellés, valeurs par défaut et bornes sont dans le code (REGLAGES) : on ne fait jamais confiance à la base
 * ni au formulaire pour les limites. Si la table n'existe pas encore (migration pas importée), les valeurs par défaut s'appliquent.
 */
class Parametre
{
    use AccesBdd;

    // clé => [libellé, valeur par défaut, minimum, maximum, unité, où c'est utilisé]
    public const REGLAGES = [
        'cours_performance'      => ['Cours par mois (formule Performance)', 8, 1, 31, 'cours', 'Quota de réservations de la formule Performance'],
        'avance_max_mois'        => ["Mois d'avance maximum", 3, 1, 12, 'mois', "Un adhérent ne peut pas payer plus loin que ce délai"],
        'delai_maintenance_mois' => ['Délai avant « maintenance à prévoir »', 6, 1, 24, 'mois', 'Signalement sur la liste du matériel et les tableaux de bord'],
        'inactivite_minutes'     => ["Déconnexion après inactivité", 120, 5, 480, 'minutes', 'Un poste laissé ouvert se déconnecte tout seul'],
    ];

    private string $cle;
    private int $valeur;

    public function __construct(string $cle, int $valeur)
    {
        $this->cle    = $cle;
        $this->valeur = $valeur;
    }

    public function getCle(): string { return $this->cle; }
    public function getValeur(): int { return $this->valeur; }
    public function setValeur(int $valeur): void { $this->valeur = $valeur; }
    public function getLibelle(): string { return self::REGLAGES[$this->cle][0]; }
    public function getDefaut(): int { return self::REGLAGES[$this->cle][1]; }
    public function getMin(): int { return self::REGLAGES[$this->cle][2]; }
    public function getMax(): int { return self::REGLAGES[$this->cle][3]; }
    public function getUnite(): string { return self::REGLAGES[$this->cle][4]; }
    public function getUsage(): string { return self::REGLAGES[$this->cle][5]; }

    // ---- Lecture ----

    /** [clé => valeur] lues en base, une seule fois par requête (le reste du site appelle valeur() souvent). */
    private static function enBase(): array
    {
        static $cache = null;
        if ($cache === null) {
            try {
                $cache = [];
                foreach (self::pdo()->query('SELECT Cle_Param, Valeur_Param FROM parametre')->fetchAll() as $r) {
                    $cache[$r['Cle_Param']] = (int)$r['Valeur_Param'];
                }
            } catch (Throwable $e) {
                $cache = [];   // table absente ou base injoignable : valeurs par défaut
            }
        }
        return $cache;
    }

    /** Valeur d'un réglage (celle de la base si elle est dans les bornes, sinon la valeur par défaut). */
    public static function valeur(string $cle): int
    {
        [, $defaut, $min, $max] = self::REGLAGES[$cle];
        $v = self::enBase()[$cle] ?? $defaut;
        return $v >= $min && $v <= $max ? $v : $defaut;
    }

    /** @return Parametre[]  Tous les réglages, dans l'ordre de REGLAGES. */
    public static function getAll(): array
    {
        return array_map(fn(string $cle) => new Parametre($cle, self::valeur($cle)), array_keys(self::REGLAGES));
    }

    public static function getByCle(string $cle): ?Parametre
    {
        return array_key_exists($cle, self::REGLAGES) ? new Parametre($cle, self::valeur($cle)) : null;
    }

    // ---- Écriture ----

    public function update(): bool
    {
        $pdo = self::pdo();
        $existe = $pdo->prepare('SELECT 1 FROM parametre WHERE Cle_Param = :cle');
        $existe->execute(['cle' => $this->cle]);
        $sql = $existe->fetchColumn() !== false
            ? 'UPDATE parametre SET Valeur_Param = :valeur WHERE Cle_Param = :cle'
            : 'INSERT INTO parametre (Cle_Param, Valeur_Param) VALUES (:cle, :valeur)';
        return $pdo->prepare($sql)->execute(['cle' => $this->cle, 'valeur' => $this->valeur]);
    }

    // ---- Validation ----

    /** @return string[] */
    public static function errors(array $data): array
    {
        $cle = (string)($data['cle'] ?? '');
        if (!array_key_exists($cle, self::REGLAGES)) {
            return ['Réglage inconnu.'];
        }
        $brut = trim((string)($data['valeur'] ?? ''));
        [$libelle, , $min, $max, $unite] = self::REGLAGES[$cle];
        if (!preg_match('/^\d{1,4}$/', $brut) || (int)$brut < $min || (int)$brut > $max) {
            return ["« $libelle » doit être un nombre entier entre $min et $max ($unite)."];
        }
        return [];
    }

    public static function fromForm(array $data): ?Parametre
    {
        return self::errors($data) === [] ? new Parametre((string)$data['cle'], (int)trim((string)$data['valeur'])) : null;
    }
}
