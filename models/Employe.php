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

    protected static function select(): string
    {
        return 'SELECT employe.* FROM employe';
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
        return new Employe(
            (int)$row['Num_Emp'],
            $row['Email_Per'] ?? '',
            $row['Tel_Per'] ?? '',
            $row['Nom_Per'] ?? '',
            $row['Prenom_Per'] ?? '',
            $row['mdp_personne'] ?? '',
            (int)$row['Id_RoleStaff']
        );
    }
}