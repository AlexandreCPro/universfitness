<?php

<<<<<<< HEAD
/** Table `adherent` : une personne qui a une inscription à la salle. */
class Adherent extends Personne
{
    public const TABLE  = 'adherent';
    public const COL_ID = 'Num_Adh';   // = getIdPer() / getNumAdh()

    private string $dateInsAdh;     // format MySQL AAAA-MM-JJ
    private string $dateFinAdh;     // idem, '' si pas de fin
    private int $idStatutAdh;
    private string $libelleStatutAdh;
    private int $idTypeAbo;         // NOT NULL en base
    private string $libelleTypeAbo;
    private string $codeInsee;      // code INSEE de la commune, '' si aucune
    private string $libelleCommune; // ex. "Brive-la-Gaillarde (19100)"

    public function __construct(
        ?int $numAdh = null,
        string $emailPer = '',
        string $telPer = '',
        string $nomPer = '',
        string $prenomPer = '',
        string $mdpPersonne = '',
        string $dateInsAdh = '',
        string $dateFinAdh = '',
        int $idStatutAdh = 0,
        string $libelleStatutAdh = '',
        int $idTypeAbo = 0,
        string $libelleTypeAbo = '',
        string $codeInsee = '',
        string $libelleCommune = ''
    ) {
        parent::__construct($numAdh, $emailPer, $telPer, $nomPer, $prenomPer, $mdpPersonne);
        $this->dateInsAdh       = $dateInsAdh;
        $this->dateFinAdh       = $dateFinAdh;
        $this->idStatutAdh      = $idStatutAdh;
        $this->libelleStatutAdh = $libelleStatutAdh;
        $this->idTypeAbo        = $idTypeAbo;
        $this->libelleTypeAbo   = $libelleTypeAbo;
        $this->codeInsee        = $codeInsee;
        $this->libelleCommune   = $libelleCommune;
    }

    public function getNumAdh(): ?int
=======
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
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
    {
        return $this->idPer;
    }

<<<<<<< HEAD
=======
    public function getNumAdh(): int
    {
        return $this->numAdh;
    }

    public function setNumAdh(int $numAdh): void
    {
        $this->numAdh = $numAdh;
    }

>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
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

<<<<<<< HEAD
    // Dates au format d'affichage JJ-MM-AAAA
    public function getDateInsAdhFr(): string
    {
        return self::sqlVersFr($this->dateInsAdh);
    }

    public function getDateFinAdhFr(): string
    {
        return self::sqlVersFr($this->dateFinAdh);
    }

=======
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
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

<<<<<<< HEAD
    public function getIdTypeAbo(): int
    {
        return $this->idTypeAbo;
    }

    public function setIdTypeAbo(int $idTypeAbo): void
    {
        $this->idTypeAbo = $idTypeAbo;
    }

    public function getLibelleTypeAbo(): string
    {
        return $this->libelleTypeAbo;
    }

    public function getCodeInsee(): string
    {
        return $this->codeInsee;
    }

    public function getLibelleCommune(): string
    {
        return $this->libelleCommune;
    }

    // true si la date de fin d'abonnement est dépassée
    public function isExpire(): bool
    {
        return $this->dateFinAdh !== '' && $this->dateFinAdh < date('Y-m-d');
    }

    // adherent porte directement Id_StatutAdh et Id_TypeAbo (plus de table personne)
    protected static function select(): string
    {
        return 'SELECT adherent.*, s.Libelle_StatutAdh, t.Libelle_TypeAbo, c.libelle_commune, c.codepostal
                FROM adherent
                LEFT JOIN statut_adherent s ON s.Id_StatutAdh = adherent.Id_StatutAdh
                LEFT JOIN type_abonnement t ON t.Id_TypeAbo = adherent.Id_TypeAbo
                LEFT JOIN commune c ON c.insee = adherent.Code_Insee';
    }

    // Colonnes propres à adherent (les colonnes communes sont gérées par Personne)
    protected function champsSpecifiques(): array
    {
        return [
            'DateIns_Adh'  => $this->dateInsAdh,
            'DateFin_Adh'  => $this->dateFinAdh !== '' ? $this->dateFinAdh : null,
            'Id_StatutAdh' => $this->idStatutAdh,
            'Id_TypeAbo'   => $this->idTypeAbo,
            'Code_Insee'   => $this->codeInsee !== '' ? $this->codeInsee : null,
        ];
=======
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
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
    }

    public static function getStatuts(): array
    {
        return self::pdo()
            ->query('SELECT Id_StatutAdh, Libelle_StatutAdh FROM statut_adherent ORDER BY Id_StatutAdh')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

<<<<<<< HEAD
    public static function getTypesAbo(): array
    {
        return self::pdo()
            ->query('SELECT Id_TypeAbo, Libelle_TypeAbo FROM type_abonnement ORDER BY Libelle_TypeAbo')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Erreurs de validation du formulaire adhérent (champs communs + champs adhérent).
     * Champs attendus : nom, prenom, email, tel, mdp, dateIns, dateFin, idStatut, idTypeAbo,
     * commune (texte affiché) et codeInsee (champ caché rempli par l'autocomplétion).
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

        // Id_TypeAbo est NOT NULL dans la table adherent : le type est donc obligatoire
        if ($idTypeAbo === 0) {
            $errors[] = "Le type d'abonnement est obligatoire.";
        } elseif (!in_array($idTypeAbo, array_map('intval', array_column(self::getTypesAbo(), 'Id_TypeAbo')), true)) {
            $errors[] = "Ce type d'abonnement n'existe pas.";
        }


        // La commune est facultative, mais si on a tapé du texte il faut l'avoir choisie dans la liste
        $communeTxt = trim($data['commune'] ?? '');
        $codeInsee  = trim($data['codeInsee'] ?? '');

        if ($communeTxt !== '' && $codeInsee === '') {
            $errors[] = 'Choisis la commune dans la liste proposée.';
        } elseif ($codeInsee !== '' && !Commune::existe($codeInsee)) {
            $errors[] = "Cette commune n'existe pas.";
        }

        return $errors;
=======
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
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
    }

    public static function fromForm(array $data, ?int $id = null): ?Adherent
    {
<<<<<<< HEAD
        if (self::errors($data, $id) !== []) {
            return null;
        }

        $dateFinTxt = trim($data['dateFin'] ?? '');

        return new Adherent(
            $id,
            ...self::champsPersonne($data, $id),
            ...[
                self::frVersSql(trim($data['dateIns'])),
                $dateFinTxt === '' ? '' : self::frVersSql($dateFinTxt),
                (int)$data['idStatut'],
                '',
                (int)$data['idTypeAbo'],
                '',
                trim($data['codeInsee'] ?? ''),
            ]
        );
=======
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
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
    }

    // "13-10-2026" (formulaire) => "2026-10-13" (MySQL), ou null si la date est invalide
    private static function frVersSql(string $date): ?string
    {
        $d = DateTime::createFromFormat('d-m-Y', $date);
        return ($d && $d->format('d-m-Y') === $date) ? $d->format('Y-m-d') : null;
    }

<<<<<<< HEAD
    // "2026-10-13" (MySQL) => "13-10-2026" (affichage), '' si vide
    public static function sqlVersFr(string $date): string
=======
    // "2026-10-13" (MySQL) => "13-10-2026" (affichage)
    private static function sqlVersFr(string $date): string
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d ? $d->format('d-m-Y') : '';
    }

<<<<<<< HEAD
    protected static function fromRow(array $row): Adherent
    {
        return new Adherent(
            (int)$row['Num_Adh'],
            $row['Email_Per'] ?? '',
            $row['Tel_Per'] ?? '',
            $row['Nom_Per'] ?? '',
            $row['Prenom_Per'] ?? '',
            $row['mdp_personne'] ?? '',
            $row['DateIns_Adh'] ?? '',
            $row['DateFin_Adh'] ?? '',
            (int)$row['Id_StatutAdh'],
            $row['Libelle_StatutAdh'] ?? '',
            (int)$row['Id_TypeAbo'],
            $row['Libelle_TypeAbo'] ?? '',
            $row['Code_Insee'] ?? '',
            isset($row['libelle_commune']) ? $row['libelle_commune'] . ' (' . $row['codepostal'] . ')' : ''
        );
    }
}
=======
    private static function fromRow(array $row): Adherent
    {
        return new Adherent((int)$row['Id_Per'], (int)$row['Num_Adh'], $row['DateIns_Adh'] ?? '', $row['DateFin_Adh'] ?? '', (int)$row['Id_StatutAdh'], $row['Nom_Adh'] ?? '', $row['Prenom_Adh'] ?? '', $row['Email_Adh'] ?? '', $row['Tel_Adh'] ?? '', $row['Libelle_StatutAdh'] ?? '');
    }
}
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
