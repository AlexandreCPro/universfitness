<?php

/** Table `employe` : une personne qui fait partie du staff (employé). */
class Employe extends Personne
{
    public const TABLE  = 'employe';
    public const COL_ID = 'Num_Emp';   // = getIdPer() / getNumEmp()

    private int $idRoleStaff;

    public function __construct(
        ?int $id = null,
        string $emailPer = '',
        string $telPer = '',
        string $nomPer = '',
        string $prenomPer = '',
        string $mdpPersonne = '',
        int $idRoleStaff = 0
    ) {
        parent::__construct($id, $emailPer, $telPer, $nomPer, $prenomPer, $mdpPersonne);
        $this->idRoleStaff = $idRoleStaff;
    }

    public function getNumEmp(): ?int
    {
        return $this->idPer;
    }

    public function getIdRoleStaff(): int
    {
        return $this->idRoleStaff;
    }

    public function setIdRoleStaff(int $idRoleStaff): void
    {
        $this->idRoleStaff = $idRoleStaff;
    }

    /** @return static[] */
    public static function getAll(): array
    {
        $stmt = self::pdo()->query('SELECT e.Num_Emp, e.Email_Per, e.Tel_Per, e.Nom_Per, e.Prenom_Per, e.Login_Per, e.mdp_personne, e.Id_RoleStaff FROM employe e ORDER BY e.Num_Emp DESC');
        return array_map(fn(array $row) => static::fromRow($row), $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public static function getById(int $id): ?static
    {
        $stmt = self::pdo()->prepare('SELECT e.Num_Emp, e.Email_Per, e.Tel_Per, e.Nom_Per, e.Prenom_Per, e.Login_Per, e.mdp_personne, e.Id_RoleStaff FROM employe e WHERE e.Num_Emp = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? static::fromRow($row) : null;
    }

    public static function getByEmail(string $email): ?static
    {
        $stmt = self::pdo()->prepare('SELECT e.Num_Emp, e.Email_Per, e.Tel_Per, e.Nom_Per, e.Prenom_Per, e.Login_Per, e.mdp_personne, e.Id_RoleStaff FROM employe e WHERE e.Email_Per = :email');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? static::fromRow($row) : null;
    }

    public static function getByLogin(string $login): ?static
    {
        $stmt = self::pdo()->prepare('SELECT e.Num_Emp, e.Email_Per, e.Tel_Per, e.Nom_Per, e.Prenom_Per, e.Login_Per, e.mdp_personne, e.Id_RoleStaff FROM employe e WHERE e.Login_Per = :login');
        $stmt->execute(['login' => mb_strtolower(trim($login))]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? static::fromRow($row) : null;
    }

    // Colonne propre à employe (les colonnes communes sont gérées par Personne)
    protected function champsSpecifiques(): array
    {
        return ['Id_RoleStaff' => $this->idRoleStaff];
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

        return new Employe($id, ...self::champsPersonne($data, $id), ...[(int)$data['idRoleStaff']]);
    }

    protected static function fromRow(array $row): Employe
    {
        $p = new Employe(
            (int)$row['Num_Emp'],
            $row['Email_Per'] ?? '',
            $row['Tel_Per'] ?? '',
            $row['Nom_Per'] ?? '',
            $row['Prenom_Per'] ?? '',
            $row['mdp_personne'] ?? '',
            (int)$row['Id_RoleStaff']
        );
        $p->setLoginPer((string)($row['Login_Per'] ?? ''));
        return $p;
    }
}