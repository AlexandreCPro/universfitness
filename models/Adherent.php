<?php

/** Table `adherent` : une personne qui a une inscription à la salle. */
class Adherent extends Personne
{
    private int $numAdh;            // généré par la base (AUTO_INCREMENT)
    private string $dateInsAdh;     // format MySQL AAAA-MM-JJ
    private string $dateFinAdh;     // idem, '' si pas de fin
    private int $idStatutAdh;
    private string $libelleStatutAdh;
    private ?int $idTypeAbo;
    private string $libelleTypeAbo;

    public function __construct(
        ?int $idPer = null,
        string $emailPer = '',
        string $telPer = '',
        string $nomPer = '',
        string $prenomPer = '',
        string $mdpPersonne = '',
        int $numAdh = 0,
        string $dateInsAdh = '',
        string $dateFinAdh = '',
        int $idStatutAdh = 0,
        string $libelleStatutAdh = '',
        ?int $idTypeAbo = null,
        string $libelleTypeAbo = ''
    ) {
        parent::__construct($idPer, $emailPer, $telPer, $nomPer, $prenomPer, $mdpPersonne);
        $this->numAdh           = $numAdh;
        $this->dateInsAdh       = $dateInsAdh;
        $this->dateFinAdh       = $dateFinAdh;
        $this->idStatutAdh      = $idStatutAdh;
        $this->libelleStatutAdh = $libelleStatutAdh;
        $this->idTypeAbo        = $idTypeAbo;
        $this->libelleTypeAbo   = $libelleTypeAbo;
    }

    public function getNumAdh(): int
    {
        return $this->numAdh;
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

    // Dates au format d'affichage JJ-MM-AAAA
    public function getDateInsAdhFr(): string
    {
        return self::sqlVersFr($this->dateInsAdh);
    }

    public function getDateFinAdhFr(): string
    {
        return self::sqlVersFr($this->dateFinAdh);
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

    public function getIdTypeAbo(): ?int
    {
        return $this->idTypeAbo;
    }

    public function setIdTypeAbo(?int $idTypeAbo): void
    {
        $this->idTypeAbo = $idTypeAbo;
    }

    public function getLibelleTypeAbo(): string
    {
        return $this->libelleTypeAbo;
    }

    // true si la date de fin d'abonnement est dépassée
    public function isExpire(): bool
    {
        return $this->dateFinAdh !== '' && $this->dateFinAdh < date('Y-m-d');
    }

    // La table adherent est liée à personne par Id_Per
    private const SELECT_ADH = 'SELECT p.*, a.Num_Adh, a.DateIns_Adh, a.DateFin_Adh, a.Id_StatutAdh,
                                       s.Libelle_StatutAdh, t.Id_TypeAbo, t.Libelle_TypeAbo
                                FROM adherent a
                                INNER JOIN personne p ON p.Id_Per = a.Id_Per
                                LEFT JOIN statut_adherent s ON s.Id_StatutAdh = a.Id_StatutAdh
                                LEFT JOIN type_abonnement t ON t.Id_Per = a.Id_Per';

    public static function getAll(): array
    {
        $stmt = self::pdo()->query(self::SELECT_ADH . ' ORDER BY a.Num_Adh DESC');
        return array_map(fn(array $row) => self::fromRowAdh($row), $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public static function getById(int $id): ?Adherent
    {
        $stmt = self::pdo()->prepare(self::SELECT_ADH . ' WHERE a.Id_Per = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? self::fromRowAdh($row) : null;
    }

    public static function getStatuts(): array
    {
        return self::pdo()
            ->query('SELECT Id_StatutAdh, Libelle_StatutAdh FROM statut_adherent ORDER BY Id_StatutAdh')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getTypesAbo(): array
    {
        return self::pdo()
            ->query('SELECT Id_TypeAbo, Libelle_TypeAbo FROM type_abonnement ORDER BY Libelle_TypeAbo')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    // Insère d'abord la personne (parent), puis la ligne adherent avec le même Id_Per
    public function insert(): bool
    {
        try {
            $ok = self::transaction(function (): bool {
                if (!parent::insert()) {
                    return false;
                }

                $pdo  = self::pdo();
                $stmt = $pdo->prepare('INSERT INTO adherent (Id_Per, DateIns_Adh, DateFin_Adh, Id_StatutAdh, Id_TypeAbo) VALUES (:id, :dateIns, :dateFin, :idStatut, :idTypeAbo)');
                $ok   = $stmt->execute([
                    'id'        => $this->idPer,
                    'dateIns'   => $this->dateInsAdh,
                    'dateFin'   => $this->dateFinAdh !== '' ? $this->dateFinAdh : null,
                    'idStatut'  => $this->idStatutAdh,
                    'idTypeAbo' => $this->idTypeAbo,
                ]);

                if ($ok) {
                    // Num_Adh est attribué par la base : on le relit
                    $stmt = $pdo->prepare('SELECT Num_Adh FROM adherent WHERE Id_Per = :id');
                    $stmt->execute(['id' => $this->idPer]);
                    $this->numAdh = (int)$stmt->fetchColumn();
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

            $stmt = self::pdo()->prepare('UPDATE adherent SET DateIns_Adh = :dateIns, DateFin_Adh = :dateFin, Id_StatutAdh = :idStatut, Id_TypeAbo = :idTypeAbo WHERE Id_Per = :id');
            return $stmt->execute([
                'dateIns'   => $this->dateInsAdh,
                'dateFin'   => $this->dateFinAdh !== '' ? $this->dateFinAdh : null,
                'idStatut'  => $this->idStatutAdh,
                'idTypeAbo' => $this->idTypeAbo,
                'id'        => $this->idPer,
            ]);
        });
    }

    // Supprime la ligne adherent, puis la personne
    public function delete(): bool
    {
        return self::transaction(function (): bool {
            $stmt = self::pdo()->prepare('DELETE FROM adherent WHERE Id_Per = :id');
            return $stmt->execute(['id' => $this->idPer]) && parent::delete();
        });
    }

    /**
     * Erreurs de validation du formulaire adhérent (champs personne + champs adhérent).
     * Champs attendus : nom, prenom, email, tel, mdp, dateIns, dateFin, idStatut, idTypeAbo.
     */
    public static function errors(array $data, ?int $id = null): array
    {
        $errors = parent::errors($data, $id);

        $dateInsTxt = trim($data['dateIns'] ?? '');
        $dateFinTxt = trim($data['dateFin'] ?? '');
        $dateIns    = self::frVersSql($dateInsTxt);
        $dateFin    = $dateFinTxt === '' ? '' : self::frVersSql($dateFinTxt);
        $idStatut   = (int)($data['idStatut'] ?? 0);
        $idTypeAbo  = (int)($data['idTypeAbo'] ?? 0);

        if ($dateIns === null) {
            $errors[] = "La date d'inscription est obligatoire (format JJ-MM-AAAA).";
        }
        if ($dateFin === null) {
            $errors[] = "La date de fin d'abonnement n'est pas valide (format JJ-MM-AAAA).";
        }
        if ($dateIns !== null && $dateFin !== null && $dateFin !== '' && $dateFin < $dateIns) {
            $errors[] = "La date de fin ne peut pas être avant la date d'inscription.";
        }

        if ($idStatut === 0) {
            $errors[] = 'Le statut est obligatoire.';
        } elseif (!in_array($idStatut, array_map('intval', array_column(self::getStatuts(), 'Id_StatutAdh')), true)) {
            $errors[] = "Ce statut n'existe pas.";
        }

        if ($idTypeAbo !== 0 && !in_array($idTypeAbo, array_map('intval', array_column(self::getTypesAbo(), 'Id_TypeAbo')), true)) {
            $errors[] = "Ce type d'abonnement n'existe pas.";
        }

        return $errors;
    }

    public static function fromForm(array $data, ?int $id = null): ?Adherent
    {
        if (self::errors($data, $id) !== []) {
            return null;
        }

        $dateFinTxt = trim($data['dateFin'] ?? '');
        $idTypeAbo  = (int)($data['idTypeAbo'] ?? 0);

        return new Adherent(
            $id,
            ...self::champsPersonne($data, $id),
            ...[
                0,                                                   // Num_Adh : attribué par la base
                self::frVersSql(trim($data['dateIns'])),
                $dateFinTxt === '' ? '' : self::frVersSql($dateFinTxt),
                (int)$data['idStatut'],
                '',
                $idTypeAbo !== 0 ? $idTypeAbo : null,
            ]
        );
    }

    // "13-10-2026" (formulaire) => "2026-10-13" (MySQL), ou null si la date est invalide
    private static function frVersSql(string $date): ?string
    {
        $d = DateTime::createFromFormat('d-m-Y', $date);
        return ($d && $d->format('d-m-Y') === $date) ? $d->format('Y-m-d') : null;
    }

    // "2026-10-13" (MySQL) => "13-10-2026" (affichage), '' si vide
    public static function sqlVersFr(string $date): string
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d ? $d->format('d-m-Y') : '';
    }

    private static function fromRowAdh(array $row): Adherent
    {
        return new Adherent(
            (int)$row['Id_Per'],
            $row['Email_Per'] ?? '',
            $row['Tel_Per'] ?? '',
            $row['Nom_Per'] ?? '',
            $row['Prenom_Per'] ?? '',
            $row['mdp_personne'] ?? '',
            (int)$row['Num_Adh'],
            $row['DateIns_Adh'] ?? '',
            $row['DateFin_Adh'] ?? '',
            (int)$row['Id_StatutAdh'],
            $row['Libelle_StatutAdh'] ?? '',
            $row['Id_TypeAbo'] !== null ? (int)$row['Id_TypeAbo'] : null,
            $row['Libelle_TypeAbo'] ?? ''
        );
    }
}
