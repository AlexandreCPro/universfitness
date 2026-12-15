<?php

/** Table `salle` : une salle de la salle de sport (cardio, musculation, cours collectifs...). */
class Salle
{
    use AccesBdd;

    private ?int $id;
    private string $nom;
    private int $capacite;
    private string $superficie;
    private string $localisation;
    private int $idEtat;
    private string $libelleEtat;
    private int $nbMateriel;

    public function __construct(
        ?int $id = null,
        string $nom = '',
        int $capacite = 0,
        string $superficie = '',
        int $idEtat = 0,
        string $libelleEtat = '',
        int $nbMateriel = 0,
        string $localisation = ''
    ) {
        $this->id          = $id;
        $this->nom         = $nom;
        $this->capacite    = $capacite;
        $this->superficie  = $superficie;
        $this->idEtat      = $idEtat;
        $this->libelleEtat = $libelleEtat;
        $this->nbMateriel  = $nbMateriel;
        $this->localisation = $localisation;
    }

    public function getId(): ?int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getCapacite(): int { return $this->capacite; }
    public function getSuperficie(): string { return $this->superficie; }
    public function getIdEtat(): int { return $this->idEtat; }
    public function getLibelleEtat(): string { return $this->libelleEtat; }
    public function getNbMateriel(): int { return $this->nbMateriel; }
    public function getLocalisation(): string { return $this->localisation; }

    // ---- Setters ----
    public function setNom(string $nom): void { $this->nom = $nom; }
    public function setCapacite(int $capacite): void { $this->capacite = $capacite; }
    public function setSuperficie(string $superficie): void { $this->superficie = $superficie; }
    public function setIdEtat(int $idEtat): void { $this->idEtat = $idEtat; }
    public function setLocalisation(string $localisation): void { $this->localisation = $localisation; }

    // ---- Lecture ----

    /** @return Salle[] */
    public static function getAll(): array
    {
        $stmt = self::pdo()->query(
            'SELECT s.Id_Salle, s.Nom_Salle, s.Capacite_Salle, s.Superficie_Salle, s.Localisation_Salle, s.Id_EtatSalle, e.Libelle_EtatSalle, COUNT(m.Num_Inventaire) AS nb_materiel
             FROM salle s
             LEFT JOIN etat_salle e ON e.Id_EtatSalle = s.Id_EtatSalle
             LEFT JOIN materiel m ON m.Id_Salle = s.Id_Salle
             GROUP BY s.Id_Salle, s.Nom_Salle, s.Capacite_Salle, s.Superficie_Salle, s.Localisation_Salle, s.Id_EtatSalle, e.Libelle_EtatSalle
             ORDER BY s.Nom_Salle'
        );
        return array_map(fn(array $row) => self::fromRow($row), $stmt->fetchAll());
    }

    public static function getById(int $id): ?Salle
    {
        $stmt = self::pdo()->prepare(
            'SELECT s.Id_Salle, s.Nom_Salle, s.Capacite_Salle, s.Superficie_Salle, s.Localisation_Salle, s.Id_EtatSalle, e.Libelle_EtatSalle, COUNT(m.Num_Inventaire) AS nb_materiel
             FROM salle s
             LEFT JOIN etat_salle e ON e.Id_EtatSalle = s.Id_EtatSalle
             LEFT JOIN materiel m ON m.Id_Salle = s.Id_Salle
             WHERE s.Id_Salle = :id
             GROUP BY s.Id_Salle, s.Nom_Salle, s.Capacite_Salle, s.Superficie_Salle, s.Localisation_Salle, s.Id_EtatSalle, e.Libelle_EtatSalle'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    /** États possibles d'une salle, pour la liste déroulante. */
    public static function getEtats(): array
    {
        return self::pdo()
            ->query('SELECT Id_EtatSalle, Libelle_EtatSalle FROM etat_salle ORDER BY Id_EtatSalle')
            ->fetchAll();
    }

    /** Matériel installé dans la salle (affiché sur la fiche). */
    public static function getMateriel(int $idSalle): array
    {
        $stmt = self::pdo()->prepare(
            'SELECT m.Num_Inventaire, m.Nom_Mat, e.Libelle_EtatMat
             FROM materiel m
             LEFT JOIN etat_materiel e ON e.Id_EtatMat = m.Id_EtatMat
             WHERE m.Id_Salle = :id
             ORDER BY m.Num_Inventaire'
        );
        $stmt->execute(['id' => $idSalle]);
        return $stmt->fetchAll();
    }

    /**
     * Équipements de la salle regroupés par type (= modèle) : « 8 vélos elliptiques, 6 tapis de course... ».
     * États comptés : 1 disponible, 2 en maintenance, 3 hors service (les 3 états protégés des référentiels).
     * @return array[]  chaque ligne : Libelle_Mod, total, disponibles, maintenance, hors_service
     */
    public static function getEquipements(int $idSalle): array
    {
        $stmt = self::pdo()->prepare(
            'SELECT mo.Libelle_Mod,
                    COUNT(*) AS total,
                    SUM(CASE WHEN m.Id_EtatMat = 1 THEN 1 ELSE 0 END) AS disponibles,
                    SUM(CASE WHEN m.Id_EtatMat = 2 THEN 1 ELSE 0 END) AS maintenance,
                    SUM(CASE WHEN m.Id_EtatMat = 3 THEN 1 ELSE 0 END) AS hors_service
             FROM materiel m
             JOIN modele mo ON mo.Id_Mod = m.Id_Mod
             WHERE m.Id_Salle = :id
             GROUP BY mo.Id_Mod, mo.Libelle_Mod
             ORDER BY total DESC, mo.Libelle_Mod'
        );
        $stmt->execute(['id' => $idSalle]);
        return $stmt->fetchAll();
    }

    // ---- Écriture ----

    public function insert(): bool
    {
        $stmt = self::pdo()->prepare(
            'INSERT INTO salle (Nom_Salle, Capacite_Salle, Superficie_Salle, Localisation_Salle, Id_EtatSalle)
             VALUES (:nom, :capacite, :superficie, :localisation, :etat)'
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
            'UPDATE salle SET Nom_Salle = :nom, Capacite_Salle = :capacite, Superficie_Salle = :superficie, Localisation_Salle = :localisation, Id_EtatSalle = :etat
             WHERE Id_Salle = :id'
        );
        return $stmt->execute($this->colonnes() + ['id' => $this->id]);
    }

    public function delete(): bool
    {
        return self::pdo()->prepare('DELETE FROM salle WHERE Id_Salle = :id')->execute(['id' => $this->id]);
    }

    private function colonnes(): array
    {
        return [
            'nom'        => $this->nom,
            'capacite'   => $this->capacite,
            'superficie' => $this->superficie !== '' ? $this->superficie : null,
            'localisation' => $this->localisation !== '' ? $this->localisation : null,
            'etat'       => $this->idEtat,
        ];
    }

    // ---- Validation ----

    public static function errors(array $data, ?int $id = null): array
    {
        $errors     = [];
        $nom        = trim($data['nom'] ?? '');
        $capacite   = trim((string)($data['capacite'] ?? ''));
        $superficie = trim($data['superficie'] ?? '');
        $idEtat     = (int)($data['idEtat'] ?? 0);
        $localisation = trim((string)($data['localisation'] ?? ''));

        if ($nom === '') {
            $errors[] = 'Le nom de la salle est obligatoire.';
        } elseif (mb_strlen($nom) > 50) {
            $errors[] = 'Le nom ne doit pas dépasser 50 caractères.';
        } elseif (self::nomPris($nom, $id)) {
            $errors[] = 'Une salle porte déjà ce nom.';
        }

        if ($capacite === '' || !ctype_digit($capacite) || (int)$capacite < 1 || (int)$capacite > 1000) {
            $errors[] = 'La capacité doit être un nombre entier entre 1 et 1000.';
        }

        if (mb_strlen($superficie) > 50) {
            $errors[] = 'La superficie ne doit pas dépasser 50 caractères.';
        }

        if (mb_strlen($localisation) > 100) {
            $errors[] = 'La localisation ne doit pas dépasser 100 caractères.';
        }

        if ($idEtat === 0) {
            $errors[] = "L'état de la salle est obligatoire.";
        } elseif (!in_array($idEtat, array_map('intval', array_column(self::getEtats(), 'Id_EtatSalle')), true)) {
            $errors[] = "Cet état n'existe pas.";
        }

        return $errors;
    }

    // $id = salle en cours de modification (ignorée dans la recherche) ; 0 à la création
    private static function nomPris(string $nom, ?int $id): bool
    {
        $stmt = self::pdo()->prepare('SELECT 1 FROM salle WHERE LOWER(Nom_Salle) = :nom AND Id_Salle <> :id LIMIT 1');
        $stmt->execute(['nom' => mb_strtolower($nom), 'id' => $id ?? 0]);
        return $stmt->fetchColumn() !== false;
    }

    public static function fromForm(array $data, ?int $id = null): ?Salle
    {
        if (self::errors($data, $id) !== []) {
            return null;
        }
        return new Salle($id, trim($data['nom']), (int)$data['capacite'], trim($data['superficie'] ?? ''), (int)$data['idEtat'], '', 0, trim((string)($data['localisation'] ?? '')));
    }

    private static function fromRow(array $row): Salle
    {
        return new Salle(
            (int)$row['Id_Salle'],
            $row['Nom_Salle'] ?? '',
            (int)($row['Capacite_Salle'] ?? 0),
            $row['Superficie_Salle'] ?? '',
            (int)$row['Id_EtatSalle'],
            $row['Libelle_EtatSalle'] ?? '',
            (int)($row['nb_materiel'] ?? 0),
            (string)($row['Localisation_Salle'] ?? '')
        );
    }
}
