<?php

/** Table `role_staff` : rôles proposés aux employés et administrateurs (Accueil, Coach...). */
class RoleStaff
{
    use AccesBdd;

    private ?int $id;
    private string $libelle;
    private ?int $idAct;          // activité encadrée (facultatif)
    private string $nomActivite;
    private int $nbPersonnes;

    public function __construct(?int $id = null, string $libelle = '', ?int $idAct = null, string $nomActivite = '', int $nbPersonnes = 0)
    {
        $this->id          = $id;
        $this->libelle     = $libelle;
        $this->idAct       = $idAct;
        $this->nomActivite = $nomActivite;
        $this->nbPersonnes = $nbPersonnes;
    }

    public function getId(): ?int { return $this->id; }
    public function getLibelle(): string { return $this->libelle; }
    public function getIdAct(): ?int { return $this->idAct; }
    public function getNomActivite(): string { return $this->nomActivite; }
    public function getNbPersonnes(): int { return $this->nbPersonnes; }

    // ---- Setters ----
    public function setLibelle(string $libelle): void { $this->libelle = $libelle; }
    public function setIdAct(?int $idAct): void { $this->idAct = $idAct; }

    // ---- Lecture ----

    /** Version "tableau" utilisée par les listes déroulantes des formulaires Employé / Admin. */
    public static function getAllLibelles(): array
    {
        return self::pdo()
            ->query('SELECT Id_RoleStaff, Libelle_Staff FROM role_staff ORDER BY Libelle_Staff')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    /** @return RoleStaff[] avec le nombre d'employés + administrateurs qui ont ce rôle */
    public static function getAll(): array
    {
        $rows = self::pdo()->query(
            'SELECT r.Id_RoleStaff, r.Libelle_Staff, r.Id_Act, a.Nom_Act,
                    (SELECT COUNT(*) FROM employe e WHERE e.Id_RoleStaff = r.Id_RoleStaff)
                  + (SELECT COUNT(*) FROM administrateur ad WHERE ad.Id_RoleStaff = r.Id_RoleStaff) AS nb
             FROM role_staff r LEFT JOIN activite a ON a.Id_Act = r.Id_Act
             ORDER BY r.Libelle_Staff'
        )->fetchAll();
        return array_map(fn(array $row) => self::fromRow($row), $rows);
    }

    public static function getById(int $id): ?RoleStaff
    {
        $stmt = self::pdo()->prepare(
            'SELECT r.Id_RoleStaff, r.Libelle_Staff, r.Id_Act, a.Nom_Act, 0 AS nb FROM role_staff r LEFT JOIN activite a ON a.Id_Act = r.Id_Act WHERE r.Id_RoleStaff = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    public static function exists(int $id): bool
    {
        $stmt = self::pdo()->prepare('SELECT 1 FROM role_staff WHERE Id_RoleStaff = :id');
        $stmt->execute(['id' => $id]);
        return (bool)$stmt->fetchColumn();
    }

    // ---- Écriture ----

    public function insert(): bool
    {
        $stmt = self::pdo()->prepare('INSERT INTO role_staff (Libelle_Staff, Id_Act) VALUES (:lib, :act)');
        $ok   = $stmt->execute(['lib' => $this->libelle, 'act' => $this->idAct]);
        if ($ok) {
            $this->id = (int)self::pdo()->lastInsertId();
        }
        return $ok;
    }

    public function update(): bool
    {
        $stmt = self::pdo()->prepare('UPDATE role_staff SET Libelle_Staff = :lib, Id_Act = :act WHERE Id_RoleStaff = :id');
        return $stmt->execute(['lib' => $this->libelle, 'act' => $this->idAct, 'id' => $this->id]);
    }

    public function delete(): bool
    {
        return self::pdo()->prepare('DELETE FROM role_staff WHERE Id_RoleStaff = :id')->execute(['id' => $this->id]);
    }

    // ---- Validation ----

    public static function errors(array $data, ?int $id = null): array
    {
        $errors  = [];
        $libelle = trim($data['libelle'] ?? '');
        $idAct   = (int)($data['idAct'] ?? 0);

        if ($libelle === '') {
            $errors[] = 'Le nom du rôle est obligatoire.';
        } elseif (mb_strlen($libelle) > 50) {
            $errors[] = 'Le nom ne doit pas dépasser 50 caractères.';
        } else {
            // $id = rôle en cours de modification (ignoré dans la recherche) ; 0 à la création
            $stmt = self::pdo()->prepare('SELECT 1 FROM role_staff WHERE LOWER(Libelle_Staff) = :lib AND Id_RoleStaff <> :id');
            $stmt->execute(['lib' => mb_strtolower($libelle), 'id' => $id ?? 0]);
            if ($stmt->fetchColumn() !== false) {
                $errors[] = 'Un rôle porte déjà ce nom.';
            }
        }

        if ($idAct !== 0 && Activite::getById($idAct) === null) {
            $errors[] = "Cette activité n'existe pas.";
        }

        return $errors;
    }

    public static function fromForm(array $data, ?int $id = null): ?RoleStaff
    {
        if (self::errors($data, $id) !== []) {
            return null;
        }
        $idAct = (int)($data['idAct'] ?? 0);
        return new RoleStaff($id, trim($data['libelle']), $idAct > 0 ? $idAct : null);
    }

    private static function fromRow(array $row): RoleStaff
    {
        return new RoleStaff(
            (int)$row['Id_RoleStaff'],
            $row['Libelle_Staff'] ?? '',
            isset($row['Id_Act']) ? (int)$row['Id_Act'] : null,
            (string)($row['Nom_Act'] ?? ''),
            (int)($row['nb'] ?? 0)
        );
    }
}
