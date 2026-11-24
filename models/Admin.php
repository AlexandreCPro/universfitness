<?php

/** Table `administrateur` : une personne qui fait partie du staff (administrateur). */
class Admin extends Personne
{
    public const TABLE  = 'administrateur';
    public const COL_ID = 'Num_Admin';   // = getIdPer() / getNumAdmin()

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

    public function getNumAdmin(): ?int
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
        $stmt = self::pdo()->query('SELECT a.Num_Admin, a.Email_Per, a.Tel_Per, a.Nom_Per, a.Prenom_Per, a.Login_Per, a.mdp_personne, a.Id_RoleStaff FROM administrateur a ORDER BY a.Num_Admin DESC');
        return array_map(fn(array $row) => static::fromRow($row), $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public static function getById(int $id): ?static
    {
        $stmt = self::pdo()->prepare('SELECT a.Num_Admin, a.Email_Per, a.Tel_Per, a.Nom_Per, a.Prenom_Per, a.Login_Per, a.mdp_personne, a.Id_RoleStaff FROM administrateur a WHERE a.Num_Admin = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? static::fromRow($row) : null;
    }

    public static function getByEmail(string $email): ?static
    {
        $stmt = self::pdo()->prepare('SELECT a.Num_Admin, a.Email_Per, a.Tel_Per, a.Nom_Per, a.Prenom_Per, a.Login_Per, a.mdp_personne, a.Id_RoleStaff FROM administrateur a WHERE a.Email_Per = :email');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? static::fromRow($row) : null;
    }

    public static function getByLogin(string $login): ?static
    {
        $stmt = self::pdo()->prepare('SELECT a.Num_Admin, a.Email_Per, a.Tel_Per, a.Nom_Per, a.Prenom_Per, a.Login_Per, a.mdp_personne, a.Id_RoleStaff FROM administrateur a WHERE a.Login_Per = :login');
        $stmt->execute(['login' => mb_strtolower(trim($login))]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? static::fromRow($row) : null;
    }

    // Colonne propre à administrateur (les colonnes communes sont gérées par Personne)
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

    public static function fromForm(array $data, ?int $id = null): ?Admin
    {
        if (self::errors($data, $id) !== []) {
            return null;
        }

        return new Admin($id, ...self::champsPersonne($data, $id), ...[(int)$data['idRoleStaff']]);
    }

    protected static function fromRow(array $row): Admin
    {
        $p = new Admin(
            (int)$row['Num_Admin'],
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