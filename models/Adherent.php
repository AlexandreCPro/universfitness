<?php

class Adherent
{
    private static ?PDO $pdo = null;

    private static function pdo(): PDO
    {
        return self::$pdo ??= Database::getPdo();
    }
    
    private ?int $idPer;
    private int $numAdh;
    private string $dateInsAdh;
    private string $dateFinAdh;
    private int $idStatutAdh;

    public function __construct(?int $idPer = null, int $numAdh = 0, string $dateInsAdh = '', string $dateFinAdh = '', int $idStatutAdh = 0)
    {
        $this->idPer       = $idPer;
        $this->numAdh      = $numAdh;
        $this->dateInsAdh  = $dateInsAdh;
        $this->dateFinAdh  = $dateFinAdh;
        $this->idStatutAdh = $idStatutAdh;
    }

    public function getIdPer(): ?int
    {
        return $this->idPer;
    }

    public function getNumAdh(): int
    {
        return $this->numAdh;
    }

    public function setNumAdh(int $numAdh): void
    {
        $this->numAdh = $numAdh;
    }

    public function getDateInsAdh(): string
    {
        return $this->dateInsAdh;
    }

    public function setDateInsAdh(string $dateInsAdh): void
    {
        $this->dateInsAdh = $dateInsAdh;
    }

    public function getDateFinAdh(): string
    {
        return $this->dateFinAdh;
    }

    public function setDateFinAdh(string $dateFinAdh): void
    {
        $this->dateFinAdh = $dateFinAdh;
    }

    public function getIdStatutAdh(): int
    {
        return $this->idStatutAdh;
    }

    public function setIdStatutAdh(int $idStatutAdh): void
    {
        $this->idStatutAdh = $idStatutAdh;
    }

    public static function getAll(): array
    {
        $stmt = self::pdo()->query('SELECT * FROM adherent ORDER BY Id_Per DESC');
        return array_map(fn(array $row) => self::fromRow($row), $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public static function getById(int $id): ?Adherent
    {
        $stmt = self::pdo()->prepare('SELECT * FROM adherent WHERE Id_Per = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? self::fromRow($row) : null;
    }

    public function insert(): bool
    {
        $pdo  = self::pdo();
        $stmt = $pdo->prepare('INSERT INTO adherent (Num_Adh, DateIns_Adh, DateFin_Adh, Id_StatutAdh) VALUES (:num, :dateIns, :dateFin, :idStatut)');
        $ok   = $stmt->execute([
            'num'      => $this->numAdh,
            'dateIns'  => $this->dateInsAdh,
            'dateFin'  => $this->dateFinAdh,
            'idStatut' => $this->idStatutAdh
        ]);
        if ($ok) {
            $this->idPer = (int)$pdo->lastInsertId();
        }
        return $ok;
    }

    public function update(): bool
    {
        $stmt = self::pdo()->prepare(
            'UPDATE adherent SET Num_Adh = :num, DateIns_Adh = :dateIns, DateFin_Adh = :dateFin, Id_StatutAdh = :idStatut WHERE Id_Per = :id'
        );
        return $stmt->execute([
            'num'      => $this->numAdh,
            'dateIns'  => $this->dateInsAdh,
            'dateFin'  => $this->dateFinAdh,
            'idStatut' => $this->idStatutAdh,
            'id'       => $this->idPer,
        ]);
    }

    public function delete(): bool
    {
        $stmt = self::pdo()->prepare('DELETE FROM adherent WHERE Id_Per = :id');
        return $stmt->execute(['id' => $this->idPer]);
    }

    public static function fromForm(array $data, ?int $id = null): ?Adherent
    {
        $num      = (int)($data['num'] ?? 0);
        $dateIns  = $data['dateIns'] ?? '';
        $dateFin  = $data['dateFin'] ?? '';
        $idStatut = (int)($data['idStatut'] ?? 0);

        if ($num === 0 || $dateIns === '' || $idStatut === 0) {
            return null;
        }

        return new Adherent($id, $num, $dateIns, $dateFin, $idStatut);
    }

    private static function fromRow(array $row): Adherent
    {
        return new Adherent((int)$row['Id_Per'], (int)$row['Num_Adh'], $row['DateIns_Adh'] ?? '', $row['DateFin_Adh'] ?? '', (int)$row['Id_StatutAdh']);
    }
}
