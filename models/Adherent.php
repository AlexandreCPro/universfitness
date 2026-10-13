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
    private string $libelleStatutAdh;
    private string $nomAdh;
    private string $prenomAdh;
    private string $emailAdh;
    private string $telAdh;

    public function __construct(?int $idPer = null, int $numAdh = 0, string $dateInsAdh = '', string $dateFinAdh = '', int $idStatutAdh = 0, string $nomAdh = '', string $prenomAdh = '', string $emailAdh = '', string $telAdh = '', string $libelleStatutAdh = '')
    {
        $this->idPer       = $idPer;
        $this->numAdh      = $numAdh;
        $this->dateInsAdh  = $dateInsAdh;
        $this->dateFinAdh  = $dateFinAdh;
        $this->idStatutAdh = $idStatutAdh;
        $this->nomAdh      = $nomAdh;
        $this->prenomAdh   = $prenomAdh;
        $this->emailAdh    = $emailAdh;
        $this->telAdh      = $telAdh;
        $this->libelleStatutAdh = $libelleStatutAdh;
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

    public function getLibelleStatutAdh(): string
    {
        return $this->libelleStatutAdh;
    }

    public function getDateInsAdhFr(): string
    {
        return self::sqlVersFr($this->dateInsAdh);
    }

    public function getDateFinAdhFr(): string
    {
        return self::sqlVersFr($this->dateFinAdh);
    }

    public function getNomAdh(): string
    {
        return $this->nomAdh;
    }

    public function setNomAdh(string $nomAdh): void
    {
        $this->nomAdh = $nomAdh;
    }

    public function getPrenomAdh(): string
    {
        return $this->prenomAdh;
    }

    public function setPrenomAdh(string $prenomAdh): void
    {
        $this->prenomAdh = $prenomAdh;
    }

    public function getEmailAdh(): string
    {
        return $this->emailAdh;
    }

    public function setEmailAdh(string $emailAdh): void
    {
        $this->emailAdh = $emailAdh;
    }

    public function getTelAdh(): string
    {
        return $this->telAdh;
    }

    public function setTelAdh(string $telAdh): void
    {
        $this->telAdh = $telAdh;
    }

    private const SELECT = 'SELECT a.*, s.Libelle_StatutAdh
                            FROM adherent a
                            LEFT JOIN statut_adherent s ON s.Id_StatutAdh = a.Id_StatutAdh';

    public static function getAll(): array
    {
        $stmt = self::pdo()->query(self::SELECT . ' ORDER BY a.Id_Per DESC');
        return array_map(fn(array $row) => self::fromRow($row), $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public static function getById(int $id): ?Adherent
    {
        $stmt = self::pdo()->prepare(self::SELECT . ' WHERE a.Id_Per = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? self::fromRow($row) : null;
    }

    public static function getStatuts(): array
    {
        return self::pdo()
            ->query('SELECT Id_StatutAdh, Libelle_StatutAdh FROM statut_adherent ORDER BY Id_StatutAdh')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert(): bool
    {
        $pdo  = self::pdo();
        $stmt = $pdo->prepare('INSERT INTO adherent (Num_Adh, Nom_Adh, Prenom_Adh, Email_Adh, Tel_Adh, DateIns_Adh, DateFin_Adh, Id_StatutAdh) VALUES (:num, :nom, :prenom, :email, :tel, :dateIns, :dateFin, :idStatut)');
        $ok   = $stmt->execute([
            'num'      => $this->numAdh,
            'nom'      => $this->nomAdh,
            'prenom'   => $this->prenomAdh,
            'email'    => $this->emailAdh !== '' ? $this->emailAdh : null,
            'tel'      => $this->telAdh !== '' ? $this->telAdh : null,
            'dateIns'  => $this->dateInsAdh,
            'dateFin'  => $this->dateFinAdh !== '' ? $this->dateFinAdh : null,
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
            'UPDATE adherent SET Num_Adh = :num, Nom_Adh = :nom, Prenom_Adh = :prenom, Email_Adh = :email, Tel_Adh = :tel, DateIns_Adh = :dateIns, DateFin_Adh = :dateFin, Id_StatutAdh = :idStatut WHERE Id_Per = :id'
        );
        return $stmt->execute([
            'num'      => $this->numAdh,
            'nom'      => $this->nomAdh,
            'prenom'   => $this->prenomAdh,
            'email'    => $this->emailAdh !== '' ? $this->emailAdh : null,
            'tel'      => $this->telAdh !== '' ? $this->telAdh : null,
            'dateIns'  => $this->dateInsAdh,
            'dateFin'  => $this->dateFinAdh !== '' ? $this->dateFinAdh : null,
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
        $nom      = trim($data['nom'] ?? '');
        $prenom   = trim($data['prenom'] ?? '');
        $email    = trim($data['email'] ?? '');
        $tel      = trim($data['tel'] ?? '');
        $dateIns  = self::frVersSql(trim($data['dateIns'] ?? ''));
        $dateFin  = trim($data['dateFin'] ?? '') === '' ? '' : self::frVersSql(trim($data['dateFin']));
        $idStatut = (int)($data['idStatut'] ?? 0);

        if ($num === 0 || $nom === '' || $prenom === '' || $idStatut === 0) {
            return null;
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return null;
        }
        // dates invalides, ou fin d'abonnement avant l'inscription
        if ($dateIns === null || $dateFin === null || ($dateFin !== '' && $dateFin < $dateIns)) {
            return null;
        }
        // le statut doit exister dans la table statut_adherent
        if (!in_array($idStatut, array_map('intval', array_column(self::getStatuts(), 'Id_StatutAdh')), true)) {
            return null;
        }

        return new Adherent($id, $num, $dateIns, $dateFin, $idStatut, $nom, $prenom, $email, $tel);
    }

    // "13-10-2026" (formulaire) => "2026-10-13" (MySQL), ou null si la date est invalide
    private static function frVersSql(string $date): ?string
    {
        $d = DateTime::createFromFormat('d-m-Y', $date);
        return ($d && $d->format('d-m-Y') === $date) ? $d->format('Y-m-d') : null;
    }

    // "2026-10-13" (MySQL) => "13-10-2026" (affichage)
    private static function sqlVersFr(string $date): string
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d ? $d->format('d-m-Y') : '';
    }

    private static function fromRow(array $row): Adherent
    {
        return new Adherent((int)$row['Id_Per'], (int)$row['Num_Adh'], $row['DateIns_Adh'] ?? '', $row['DateFin_Adh'] ?? '', (int)$row['Id_StatutAdh'], $row['Nom_Adh'] ?? '', $row['Prenom_Adh'] ?? '', $row['Email_Adh'] ?? '', $row['Tel_Adh'] ?? '', $row['Libelle_StatutAdh'] ?? '');
    }
}
