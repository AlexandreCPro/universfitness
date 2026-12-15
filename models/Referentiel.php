<?php

/**
 * Trait commun aux 4 listes de référence du matériel : Marque, Modele, Categorie, EtatMateriel.
 * Ces 4 tables ont la même forme (un identifiant + un libellé) : on écrit le code UNE fois ici,
 * et chaque classe (1 classe = 1 table) l'inclut avec `use Referentiel;`.
 *
 * La classe qui l'utilise doit définir 4 constantes :
 *   TABLE (nom de la table), COL_ID, COL_LIB (noms des colonnes), NOM (nom affiché, ex. « Marque »)
 * et peut définir PROTEGES : les numéros que le programme utilise et qu'on ne doit ni renommer ni supprimer.
 * La colonne COL_ID porte le même nom dans la table `materiel` (clé étrangère).
 */
trait Referentiel
{
    use AccesBdd;

    private ?int $id;
    private string $libelle;
    private int $nbMateriel;   // nombre d'équipements qui utilisent cet élément

    public function __construct(?int $id = null, string $libelle = '', int $nbMateriel = 0)
    {
        $this->id         = $id;
        $this->libelle    = $libelle;
        $this->nbMateriel = $nbMateriel;
    }

    // ---- Getters / setters ----
    public function getId(): ?int { return $this->id; }
    public function getLibelle(): string { return $this->libelle; }
    public function setLibelle(string $libelle): void { $this->libelle = $libelle; }
    public function getNbMateriel(): int { return $this->nbMateriel; }

    /** Élément utilisé par le programme (ex. l'état « Maintenance ») : on ne le renomme pas, on ne le supprime pas. */
    public function estProtege(): bool
    {
        return in_array($this->id, static::PROTEGES, true);
    }

    // ---- Lecture ----

    /** @return static[]  Tous les éléments, avec le nombre d'équipements qui les utilisent. */
    public static function getAll(): array
    {
        $sql = 'SELECT t.' . static::COL_ID . ' AS id, t.' . static::COL_LIB . ' AS libelle, COUNT(m.Num_Inventaire) AS nb
                FROM ' . static::TABLE . ' t
                LEFT JOIN materiel m ON m.' . static::COL_ID . ' = t.' . static::COL_ID . '
                GROUP BY t.' . static::COL_ID . ', t.' . static::COL_LIB . '
                ORDER BY t.' . static::COL_LIB;
        return array_map(fn(array $r) => new static((int)$r['id'], (string)$r['libelle'], (int)$r['nb']), self::pdo()->query($sql)->fetchAll());
    }

    public static function getById(int $id): ?static
    {
        $sql = 'SELECT t.' . static::COL_ID . ' AS id, t.' . static::COL_LIB . ' AS libelle, COUNT(m.Num_Inventaire) AS nb
                FROM ' . static::TABLE . ' t
                LEFT JOIN materiel m ON m.' . static::COL_ID . ' = t.' . static::COL_ID . '
                WHERE t.' . static::COL_ID . ' = :id
                GROUP BY t.' . static::COL_ID . ', t.' . static::COL_LIB;
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute(['id' => $id]);
        $r = $stmt->fetch();
        return $r ? new static((int)$r['id'], (string)$r['libelle'], (int)$r['nb']) : null;
    }

    // ---- Écriture ----

    public function insert(): bool
    {
        $stmt = self::pdo()->prepare('INSERT INTO ' . static::TABLE . ' (' . static::COL_LIB . ') VALUES (:lib)');
        $ok = $stmt->execute(['lib' => $this->libelle]);
        $this->id = (int)self::pdo()->lastInsertId();
        return $ok;
    }

    public function update(): bool
    {
        $stmt = self::pdo()->prepare('UPDATE ' . static::TABLE . ' SET ' . static::COL_LIB . ' = :lib WHERE ' . static::COL_ID . ' = :id');
        return $stmt->execute(['lib' => $this->libelle, 'id' => $this->id]);
    }

    public function delete(): bool
    {
        $stmt = self::pdo()->prepare('DELETE FROM ' . static::TABLE . ' WHERE ' . static::COL_ID . ' = :id');
        return $stmt->execute(['id' => $this->id]);
    }

    // ---- Validation ----

    /** Messages d'erreur en français (tableau vide = valide). $id = élément en cours de modification. */
    public static function errors(array $data, ?int $id = null): array
    {
        $errors  = [];
        $libelle = trim($data['libelle'] ?? '');

        if ($id !== null && in_array($id, static::PROTEGES, true)) {
            return ['Cet élément est utilisé par le programme : il ne peut pas être modifié.'];
        }
        if ($libelle === '') {
            $errors[] = 'Le libellé est obligatoire.';
        } elseif (mb_strlen($libelle) > 50) {
            $errors[] = 'Le libellé ne doit pas dépasser 50 caractères.';
        } elseif (self::libellePris($libelle, $id)) {
            $errors[] = static::NOM . ' « ' . $libelle . ' » existe déjà.';
        }
        return $errors;
    }

    private static function libellePris(string $libelle, ?int $id): bool
    {
        $stmt = self::pdo()->prepare(
            'SELECT 1 FROM ' . static::TABLE . ' WHERE LOWER(' . static::COL_LIB . ') = :lib AND ' . static::COL_ID . ' <> :id LIMIT 1'
        );
        $stmt->execute(['lib' => mb_strtolower($libelle), 'id' => $id ?? 0]);
        return $stmt->fetchColumn() !== false;
    }

    public static function fromForm(array $data, ?int $id = null): ?static
    {
        if (static::errors($data, $id) !== []) {
            return null;
        }
        return new static($id, trim($data['libelle']));
    }
}
