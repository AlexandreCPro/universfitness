<?php

/**
 * Table `offre` : un avantage inclus dans une formule d'abonnement (ex. « Accès 7j/7 »).
 * Une formule (TypeAbonnement) contient donc une COLLECTION d'Offre (relation 1,N).
 * Num_Admin = l'administrateur qui a créé l'offre.
 */
class Offre
{
    use AccesBdd;

    private ?int $id;
    private string $libelle;
    private int $idTypeAbo;
    private int $numAdmin;

    public function __construct(?int $id = null, string $libelle = '', int $idTypeAbo = 0, int $numAdmin = 0)
    {
        $this->id        = $id;
        $this->libelle   = $libelle;
        $this->idTypeAbo = $idTypeAbo;
        $this->numAdmin  = $numAdmin;
    }

    public function getId(): ?int { return $this->id; }
    public function getLibelle(): string { return $this->libelle; }
    public function getIdTypeAbo(): int { return $this->idTypeAbo; }
    public function getNumAdmin(): int { return $this->numAdmin; }

    public function setLibelle(string $libelle): void { $this->libelle = $libelle; }
    public function setIdTypeAbo(int $idTypeAbo): void { $this->idTypeAbo = $idTypeAbo; }
    public function setNumAdmin(int $numAdmin): void { $this->numAdmin = $numAdmin; }

    // ---- Lecture ----

    /** @return Offre[]  Les avantages d'une formule, dans l'ordre où ils ont été créés. */
    public static function getByType(int $idTypeAbo): array
    {
        $stmt = self::pdo()->prepare(
            'SELECT Id_Offre, Lib_Offre, Id_TypeAbo, Num_Admin FROM offre WHERE Id_TypeAbo = :type ORDER BY Id_Offre'
        );
        $stmt->execute(['type' => $idTypeAbo]);
        return array_map(fn(array $row) => self::fromRow($row), $stmt->fetchAll());
    }

    public static function getById(int $id): ?Offre
    {
        $stmt = self::pdo()->prepare('SELECT Id_Offre, Lib_Offre, Id_TypeAbo, Num_Admin FROM offre WHERE Id_Offre = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    // ---- Écriture ----

    public function insert(): bool
    {
        $stmt = self::pdo()->prepare(
            'INSERT INTO offre (Lib_Offre, Id_TypeAbo, Num_Admin) VALUES (:libelle, :type, :admin)'
        );
        $ok = $stmt->execute(['libelle' => $this->libelle, 'type' => $this->idTypeAbo, 'admin' => $this->numAdmin]);
        if ($ok) {
            $this->id = (int)self::pdo()->lastInsertId();
        }
        return $ok;
    }

    public function delete(): bool
    {
        return self::pdo()->prepare('DELETE FROM offre WHERE Id_Offre = :id')->execute(['id' => $this->id]);
    }

    // ---- Validation ----

    public static function errors(array $data): array
    {
        $errors  = [];
        $libelle = trim($data['libelle'] ?? '');

        if ($libelle === '') {
            $errors[] = "Écris l'avantage à ajouter.";
        } elseif (mb_strlen($libelle) > 50) {
            $errors[] = "L'avantage est trop long (50 caractères maximum).";
        }
        if (!TypeAbonnement::getById((int)($data['idTypeAbo'] ?? 0))) {
            $errors[] = 'Formule introuvable.';
        }
        return $errors;
    }

    private static function fromRow(array $row): Offre
    {
        return new Offre((int)$row['Id_Offre'], $row['Lib_Offre'] ?? '', (int)$row['Id_TypeAbo'], (int)$row['Num_Admin']);
    }
}
