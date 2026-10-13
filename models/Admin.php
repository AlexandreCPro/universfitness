<?php

/** Table `administrateur` : une personne qui fait partie du staff (administrateur). */
class Admin extends Personne
{
    private int $numAdmin;        // généré par la base (AUTO_INCREMENT)
    private int $idRoleStaff;

    public function __construct(
        ?int $idPer = null,
        string $emailPer = '',
        string $telPer = '',
        string $nomPer = '',
        string $prenomPer = '',
        string $mdpPersonne = '',
        int $numAdmin = 0,
        int $idRoleStaff = 0
    ) {
        parent::__construct($idPer, $emailPer, $telPer, $nomPer, $prenomPer, $mdpPersonne);
        $this->numAdmin = $numAdmin;
        $this->idRoleStaff = $idRoleStaff;
    }

    public function getNumAdmin(): int
    {
        return $this->numAdmin;
    }

    public function getIdRoleStaff(): int
    {
        return $this->idRoleStaff;
    }

    public function setIdRoleStaff(int $idRoleStaff): void
    {
        $this->idRoleStaff = $idRoleStaff;
    }

    // La table administrateur est liée à personne par Id_Per
    private const SELECT_STAFF = 'SELECT p.*, s.Num_Admin, s.Id_RoleStaff
                                  FROM administrateur s
                                  INNER JOIN personne p ON p.Id_Per = s.Id_Per';

    public static function getAll(): array
    {
        $stmt = self::pdo()->query(self::SELECT_STAFF . ' ORDER BY s.Num_Admin DESC');
        return array_map(fn(array $row) => self::fromRowStaff($row), $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public static function getById(int $id): ?Admin
    {
        $stmt = self::pdo()->prepare(self::SELECT_STAFF . ' WHERE s.Id_Per = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? self::fromRowStaff($row) : null;
    }

    // Insère d'abord la personne (parent), puis la ligne administrateur avec le même Id_Per
    public function insert(): bool
    {
        try {
            $ok = self::transaction(function (): bool {
                if (!parent::insert()) {
                    return false;
                }

                $pdo  = self::pdo();
                $stmt = $pdo->prepare('INSERT INTO administrateur (Id_Per, Id_RoleStaff) VALUES (:id, :idRole)');
                $ok   = $stmt->execute(['id' => $this->idPer, 'idRole' => $this->idRoleStaff]);

                if ($ok) {
                    // Num_Admin est attribué par la base : on le relit
                    $stmt = $pdo->prepare('SELECT Num_Admin FROM administrateur WHERE Id_Per = :id');
                    $stmt->execute(['id' => $this->idPer]);
                    $this->numAdmin = (int)$stmt->fetchColumn();
                }
                return $ok;
            });
        } catch (Throwable $e) {
            $this->idPer = null;
            throw $e;
        }

        if (!$ok) {
            $this->idPer = null;
        }
        return $ok;
    }

    public function update(): bool
    {
        return self::transaction(function (): bool {
            if (!parent::update()) {
                return false;
            }

            $stmt = self::pdo()->prepare('UPDATE administrateur SET Id_RoleStaff = :idRole WHERE Id_Per = :id');
            return $stmt->execute(['idRole' => $this->idRoleStaff, 'id' => $this->idPer]);
        });
    }

    // Supprime la ligne administrateur, puis la personne
    public function delete(): bool
    {
        return self::transaction(function (): bool {
            $stmt = self::pdo()->prepare('DELETE FROM administrateur WHERE Id_Per = :id');
            return $stmt->execute(['id' => $this->idPer]) && parent::delete();
        });
    }

    /** Champs attendus : nom, prenom, email, tel, mdp, idRoleStaff. */
    public static function errors(array $data, ?int $id = null): array
    {
        $errors = parent::errors($data, $id);
        $idRole = (int)($data['idRoleStaff'] ?? 0);

        if ($idRole === 0) {
            $errors[] = 'Le rôle est obligatoire.';
        } elseif (!RoleStaff::exists($idRole)) {
            $errors[] = "Ce rôle n'existe pas.";
        }

        return $errors;
    }

    public static function fromForm(array $data, ?int $id = null): ?Admin
    {
        if (self::errors($data, $id) !== []) {
            return null;
        }

        return new Admin($id, ...self::champsPersonne($data, $id), ...[0, (int)$data['idRoleStaff']]);
    }

    private static function fromRowStaff(array $row): Admin
    {
        return new Admin(
            (int)$row['Id_Per'],
            $row['Email_Per'] ?? '',
            $row['Tel_Per'] ?? '',
            $row['Nom_Per'] ?? '',
            $row['Prenom_Per'] ?? '',
            $row['mdp_personne'] ?? '',
            (int)$row['Num_Admin'],
            (int)$row['Id_RoleStaff']
        );
    }
}
