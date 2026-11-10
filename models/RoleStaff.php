<?php

/** Table `role_staff` : rôles proposés aux employés et administrateurs. */
class RoleStaff
{
    public static function getAll(): array
    {
        return Database::getPdo()
            ->query('SELECT Id_RoleStaff, Libelle_Staff FROM role_staff ORDER BY Libelle_Staff')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function exists(int $id): bool
    {
        $stmt = Database::getPdo()->prepare('SELECT 1 FROM role_staff WHERE Id_RoleStaff = :id');
        $stmt->execute(['id' => $id]);
        return (bool)$stmt->fetchColumn();
    }
}
