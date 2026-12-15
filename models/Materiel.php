<?php

/** Table `materiel` : un équipement de la salle de sport (tapis, vélo, banc...). */
class Materiel
{
    use AccesBdd;

    private const LABELS = [
        'idSalle' => 'La salle', 'idEtat' => "L'état", 'idMod' => 'Le modèle', 'idCat' => 'La catégorie', 'idMar' => 'La marque',
    ];

    private ?int $id;
    private string $nom;
    private string $dateAchat;        // 'AAAA-MM-JJ' ou ''
    private ?string $prixAchat;       // '2500.00' ou null
    private string $dateMaintenance;  // 'AAAA-MM-JJ' ou ''
    private int $idSalle;
    private int $idEtat;
    private int $idMod;
    private int $idCat;
    private int $idMar;
    private array $libelles;          // salle, état, modèle, catégorie, marque (pour l'affichage)

    public function __construct(
        ?int $id, string $nom, string $dateAchat, ?string $prixAchat, string $dateMaintenance,
        int $idSalle, int $idEtat, int $idMod, int $idCat, int $idMar, array $libelles = []
    ) {
        $this->id              = $id;
        $this->nom             = $nom;
        $this->dateAchat       = $dateAchat;
        $this->prixAchat       = $prixAchat;
        $this->dateMaintenance = $dateMaintenance;
        $this->idSalle         = $idSalle;
        $this->idEtat          = $idEtat;
        $this->idMod           = $idMod;
        $this->idCat           = $idCat;
        $this->idMar           = $idMar;
        $this->libelles        = $libelles;
    }

    public function getId(): ?int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getDateAchat(): string { return $this->dateAchat; }
    public function getPrixAchat(): ?string { return $this->prixAchat; }
    public function getDateMaintenance(): string { return $this->dateMaintenance; }
    public function getIdSalle(): int { return $this->idSalle; }
    public function getIdEtat(): int { return $this->idEtat; }
    public function getIdMod(): int { return $this->idMod; }
    public function getIdCat(): int { return $this->idCat; }
    public function getIdMar(): int { return $this->idMar; }
    public function getSalle(): string { return $this->libelles['salle'] ?? ''; }
    public function getEtat(): string { return $this->libelles['etat'] ?? ''; }
    public function getModele(): string { return $this->libelles['modele'] ?? ''; }
    public function getCategorie(): string { return $this->libelles['categorie'] ?? ''; }
    public function getMarque(): string { return $this->libelles['marque'] ?? ''; }

    // ---- Setters ----
    public function setNom(string $nom): void { $this->nom = $nom; }
    public function setDateAchat(string $dateAchat): void { $this->dateAchat = $dateAchat; }
    public function setPrixAchat(?string $prixAchat): void { $this->prixAchat = $prixAchat; }
    public function setDateMaintenance(string $dateMaintenance): void { $this->dateMaintenance = $dateMaintenance; }
    public function setIdSalle(int $idSalle): void { $this->idSalle = $idSalle; }
    public function setIdEtat(int $idEtat): void { $this->idEtat = $idEtat; }
    public function setIdMod(int $idMod): void { $this->idMod = $idMod; }
    public function setIdCat(int $idCat): void { $this->idCat = $idCat; }
    public function setIdMar(int $idMar): void { $this->idMar = $idMar; }

    // ---- Lecture ----

    /** @return Materiel[]  Filtres facultatifs : id de salle et id d'état (0 = tous). */
    public static function getAll(int $idSalle = 0, int $idEtat = 0): array
    {
        $stmt = self::pdo()->prepare(
            'SELECT m.Num_Inventaire, m.Nom_Mat, m.DateAchat_Mat, m.PrixAchat_Mat, m.DateDerniereMaintenance_Mat,
                    m.Id_Salle, m.Id_EtatMat, m.Id_Mod, m.Id_Cat, m.Id_Mar,
                    s.Nom_Salle, e.Libelle_EtatMat, mo.Libelle_Mod, c.Libelle_Cat, ma.Nom_Mar
             FROM materiel m
             LEFT JOIN salle s ON s.Id_Salle = m.Id_Salle
             LEFT JOIN etat_materiel e ON e.Id_EtatMat = m.Id_EtatMat
             LEFT JOIN modele mo ON mo.Id_Mod = m.Id_Mod
             LEFT JOIN categorie c ON c.Id_Cat = m.Id_Cat
             LEFT JOIN marque ma ON ma.Id_Mar = m.Id_Mar
             WHERE (:salle = 0 OR m.Id_Salle = :salle2)
               AND (:etat = 0 OR m.Id_EtatMat = :etat2)
             ORDER BY m.Num_Inventaire'
        );
        // bindValue + PARAM_INT : les nombres restent des nombres (comparaison "= 0" fiable)
        $stmt->bindValue('salle', $idSalle, PDO::PARAM_INT);
        $stmt->bindValue('salle2', $idSalle, PDO::PARAM_INT);
        $stmt->bindValue('etat', $idEtat, PDO::PARAM_INT);
        $stmt->bindValue('etat2', $idEtat, PDO::PARAM_INT);
        $stmt->execute();
        return array_map(fn(array $row) => self::fromRow($row), $stmt->fetchAll());
    }

    public static function getById(int $id): ?Materiel
    {
        $stmt = self::pdo()->prepare(
            'SELECT m.Num_Inventaire, m.Nom_Mat, m.DateAchat_Mat, m.PrixAchat_Mat, m.DateDerniereMaintenance_Mat,
                    m.Id_Salle, m.Id_EtatMat, m.Id_Mod, m.Id_Cat, m.Id_Mar,
                    s.Nom_Salle, e.Libelle_EtatMat, mo.Libelle_Mod, c.Libelle_Cat, ma.Nom_Mar
             FROM materiel m
             LEFT JOIN salle s ON s.Id_Salle = m.Id_Salle
             LEFT JOIN etat_materiel e ON e.Id_EtatMat = m.Id_EtatMat
             LEFT JOIN modele mo ON mo.Id_Mod = m.Id_Mod
             LEFT JOIN categorie c ON c.Id_Cat = m.Id_Cat
             LEFT JOIN marque ma ON ma.Id_Mar = m.Id_Mar
             WHERE m.Num_Inventaire = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    /** Collection (relation 1,N) : l'historique de maintenance de cet équipement, chargé seulement quand on le demande. */
    public function getMaintenances(): array
    {
        return Maintenance::getByMateriel((int)$this->id);
    }

    /**
     * Recherche pour l'autocomplétion (liste trop longue pour un menu déroulant) : équipements dont le nom commence par $texte.
     * Format commun à toutes les autocomplétions : id, libelle, detail.
     */
    public static function rechercher(string $texte, int $limite = 10): array
    {
        $texte = trim(str_replace(['%', '_'], '', $texte)); // jokers LIKE retirés
        if ($texte === '') {
            return [];
        }
        $stmt = self::pdo()->prepare(
            'SELECT m.Num_Inventaire, m.Nom_Mat, s.Nom_Salle, c.Libelle_Cat, e.Libelle_EtatMat
             FROM materiel m
             LEFT JOIN salle s ON s.Id_Salle = m.Id_Salle
             LEFT JOIN categorie c ON c.Id_Cat = m.Id_Cat
             LEFT JOIN etat_materiel e ON e.Id_EtatMat = m.Id_EtatMat
             WHERE m.Nom_Mat LIKE :texte
             ORDER BY m.Nom_Mat
             LIMIT ' . $limite
        );
        $stmt->execute(['texte' => $texte . '%']);
        return array_map(fn(array $r) => [
            'id'      => (int)$r['Num_Inventaire'],
            'libelle' => (string)$r['Nom_Mat'],
            'detail'  => trim(($r['Nom_Salle'] ?? '') . ' · ' . ($r['Libelle_Cat'] ?? '') . ' · ' . ($r['Libelle_EtatMat'] ?? ''), ' ·'),
        ], $stmt->fetchAll());
    }

    /** Contenu d'une liste déroulante : champ = 'idSalle', 'idEtat', 'idMod', 'idCat' ou 'idMar'. */
    public static function getListe(string $champ): array
    {
        $sql = match ($champ) {
            'idSalle' => 'SELECT Id_Salle AS id, Nom_Salle AS libelle FROM salle ORDER BY Nom_Salle',
            'idEtat'  => 'SELECT Id_EtatMat AS id, Libelle_EtatMat AS libelle FROM etat_materiel ORDER BY Libelle_EtatMat',
            'idMod'   => 'SELECT Id_Mod AS id, Libelle_Mod AS libelle FROM modele ORDER BY Libelle_Mod',
            'idCat'   => 'SELECT Id_Cat AS id, Libelle_Cat AS libelle FROM categorie ORDER BY Libelle_Cat',
            'idMar'   => 'SELECT Id_Mar AS id, Nom_Mar AS libelle FROM marque ORDER BY Nom_Mar',
        };
        return self::pdo()->query($sql)->fetchAll();
    }

    /** Vérifie qu'une valeur choisie dans une liste déroulante existe vraiment en base. */
    private static function existe(string $champ, int $valeur): bool
    {
        $sql = match ($champ) {
            'idSalle' => 'SELECT 1 FROM salle WHERE Id_Salle = :id',
            'idEtat'  => 'SELECT 1 FROM etat_materiel WHERE Id_EtatMat = :id',
            'idMod'   => 'SELECT 1 FROM modele WHERE Id_Mod = :id',
            'idCat'   => 'SELECT 1 FROM categorie WHERE Id_Cat = :id',
            'idMar'   => 'SELECT 1 FROM marque WHERE Id_Mar = :id',
        };
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute(['id' => $valeur]);
        return $stmt->fetchColumn() !== false;
    }

    // ---- Écriture ----

    private function colonnes(): array
    {
        return [
            'nom'      => $this->nom,
            'achat'    => $this->dateAchat !== '' ? $this->dateAchat : null,
            'prix'     => $this->prixAchat,
            'maint'    => $this->dateMaintenance !== '' ? $this->dateMaintenance : null,
            'salle'    => $this->idSalle,
            'etat'     => $this->idEtat,
            'modele'   => $this->idMod,
            'cat'      => $this->idCat,
            'marque'   => $this->idMar,
        ];
    }

    public function insert(): bool
    {
        $stmt = self::pdo()->prepare(
            'INSERT INTO materiel (Nom_Mat, DateAchat_Mat, PrixAchat_Mat, DateDerniereMaintenance_Mat, Id_Salle, Id_EtatMat, Id_Mod, Id_Cat, Id_Mar)
             VALUES (:nom, :achat, :prix, :maint, :salle, :etat, :modele, :cat, :marque)'
        );
        $ok = $stmt->execute($this->colonnes());
        if ($ok) {
            $this->id = (int)self::pdo()->lastInsertId();
        }
        return $ok;
    }

    public function update(): bool
    {
        $stmt = self::pdo()->prepare(
            'UPDATE materiel SET Nom_Mat = :nom, DateAchat_Mat = :achat, PrixAchat_Mat = :prix, DateDerniereMaintenance_Mat = :maint,
                    Id_Salle = :salle, Id_EtatMat = :etat, Id_Mod = :modele, Id_Cat = :cat, Id_Mar = :marque
             WHERE Num_Inventaire = :id'
        );
        return $stmt->execute($this->colonnes() + ['id' => $this->id]);
    }

    public function delete(): bool
    {
        return self::pdo()->prepare('DELETE FROM materiel WHERE Num_Inventaire = :id')->execute(['id' => $this->id]);
    }

    // ---- Validation ----

    private static function dateValide(string $d): bool
    {
        $obj = DateTime::createFromFormat('Y-m-d', $d);
        return $obj && $obj->format('Y-m-d') === $d;
    }

    public static function errors(array $data): array
    {
        $errors = [];
        $nom    = trim($data['nom'] ?? '');
        $achat  = trim($data['dateAchat'] ?? '');
        $prix   = trim(str_replace(',', '.', $data['prixAchat'] ?? ''));
        $maint  = trim($data['dateMaintenance'] ?? '');

        if ($nom === '') {
            $errors[] = "Le nom du matériel est obligatoire.";
        } elseif (mb_strlen($nom) > 50) {
            $errors[] = 'Le nom ne doit pas dépasser 50 caractères.';
        }

        if ($achat !== '' && !self::dateValide($achat)) {
            $errors[] = "La date d'achat n'est pas valide.";
        }
        if ($maint !== '' && !self::dateValide($maint)) {
            $errors[] = 'La date de dernière maintenance n\'est pas valide.';
        }
        if (self::dateValide($achat) && self::dateValide($maint) && $maint < $achat) {
            $errors[] = "La maintenance ne peut pas être avant la date d'achat.";
        }

        if ($prix !== '' && (!is_numeric($prix) || (float)$prix < 0 || (float)$prix > 999999)) {
            $errors[] = "Le prix d'achat doit être un nombre positif.";
        }

        // Chaque liste déroulante doit contenir une valeur qui existe vraiment en base
        foreach (self::LABELS as $champ => $label) {
            if (!self::existe($champ, (int)($data[$champ] ?? 0))) {
                $errors[] = $label . ' est obligatoire.';
            }
        }

        return $errors;
    }

    public static function fromForm(array $data, ?int $id = null): ?Materiel
    {
        if (self::errors($data) !== []) {
            return null;
        }
        $prix = trim(str_replace(',', '.', $data['prixAchat'] ?? ''));
        return new Materiel(
            $id,
            trim($data['nom']),
            trim($data['dateAchat'] ?? ''),
            $prix !== '' ? number_format((float)$prix, 2, '.', '') : null,
            trim($data['dateMaintenance'] ?? ''),
            (int)$data['idSalle'], (int)$data['idEtat'], (int)$data['idMod'], (int)$data['idCat'], (int)$data['idMar']
        );
    }

    private static function fromRow(array $row): Materiel
    {
        return new Materiel(
            (int)$row['Num_Inventaire'],
            $row['Nom_Mat'] ?? '',
            (string)($row['DateAchat_Mat'] ?? ''),
            isset($row['PrixAchat_Mat']) ? number_format((float)$row['PrixAchat_Mat'], 2, '.', '') : null,
            (string)($row['DateDerniereMaintenance_Mat'] ?? ''),
            (int)$row['Id_Salle'], (int)$row['Id_EtatMat'], (int)$row['Id_Mod'], (int)$row['Id_Cat'], (int)$row['Id_Mar'],
            [
                'salle'     => (string)($row['Nom_Salle'] ?? ''),
                'etat'      => (string)($row['Libelle_EtatMat'] ?? ''),
                'modele'    => (string)($row['Libelle_Mod'] ?? ''),
                'categorie' => (string)($row['Libelle_Cat'] ?? ''),
                'marque'    => (string)($row['Nom_Mar'] ?? ''),
            ]
        );
    }
}
