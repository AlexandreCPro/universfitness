<?php

/** Table `employe` : une personne qui fait partie du staff (employé). */
class Employe extends Personne
{
    private int $numEmp;        // généré par la base (AUTO_INCREMENT)
    private int $idRoleStaff;

    public function __construct(
        ?int $idPer = null,
        string $emailPer = '',
        string $telPer = '',
        string $nomPer = '',
        string $prenomPer = '',
        string $mdpPersonne = '',
        int $numEmp = 0,
        int $idRoleStaff = 0
    ) {
        parent::__construct($idPer, $emailPer, $telPer, $nomPer, $prenomPer, $mdpPersonne);
        $this->numEmp = $numEmp;
        $this->idRoleStaff = $idRoleStaff;
    }

    public function getNumEmp(): int
    {
        return $this->numEmp;
    }

    public function getIdRoleStaff(): int
    {
        return $this->idRoleStaff;
    }

    public function setIdRoleStaff(int $idRoleStaff): void
    {
        $this->idRoleStaff = $idRoleStaff;
    }

    // La table employe est liée à personne par Id_Per
    private const SELECT_STAFF = 'SELECT p.*, s.Num_Emp, s.Id_RoleStaff
                                  FROM employe s
                                  INNER JOIN personne p ON p.Id_Per = s.Id_Per';

    public static function getAll(): array
    {
        $stmt = self::pdo()->query(self::SELECT_STAFF . ' ORDER BY s.Num_Emp DESC');
        return array_map(fn(array $row) => self::fromRowStaff($row), $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public static function getById(int $id): ?Employe
    {
        $stmt = self::pdo()->prepare(self::SELECT_STAFF . ' WHERE s.Id_Per = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? self::fromRowStaff($row) : null;
    }

    // Insère d'abord la personne (parent), puis la ligne employe avec le même Id_Per
    public function insert(): bool
    {
        try {
            $ok = self::transaction(function (): bool {
                if (!parent::insert()) {
                    return false;
                }

                $pdo  = self::pdo();
                $stmt = $pdo->prepare('INSERT INTO employe (Id_Per, Id_RoleStaff) VALUES (:id, :idRole)');
                $ok   = $stmt->execute(['id' => $this->idPer, 'idRole' => $this->idRoleStaff]);

                if ($ok) {
                    // Num_Emp est attribué par la base : on le relit
                    $stmt = $pdo->prepare('SELECT Num_Emp FROM employe WHERE Id_Per = :id');
                    $stmt->execute(['id' => $this->idPer]);
                    $this->numEmp = (int)$stmt->fetchColumn();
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

            $stmt = self::pdo()->prepare('UPDATE employe SET Id_RoleStaff = :idRole WHERE Id_Per = :id');
            return $stmt->execute(['idRole' => $this->idRoleStaff, 'id' => $this->idPer]);
        });
    }

    // Supprime la ligne employe, puis la personne
    public function delete(): bool
    {
        return self::transaction(function (): bool {
            $stmt = self::pdo()->prepare('DELETE FROM employe WHERE Id_Per = :id');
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

    public static function fromForm(array $data, ?int $id = null): ?Employe
    {
        if (self::errors($data, $id) !== []) {
            return null;
        }

        return new Employe($id, ...self::champsPersonne($data, $id), ...[0, (int)$data['idRoleStaff']]);
    }

    private static function fromRowStaff(array $row): Employe
    {
        return new Employe(
            (int)$row['Id_Per'],
            $row['Email_Per'] ?? '',
            $row['Tel_Per'] ?? '',
            $row['Nom_Per'] ?? '',
            $row['Prenom_Per'] ?? '',
            $row['mdp_personne'] ?? '',
            (int)$row['Num_Emp'],
            (int)$row['Id_RoleStaff']
        );
    }
}
