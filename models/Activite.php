<?php

/**
 * Table `activite` : une activité proposée par la salle (Yoga, Zumba...).
 * Elle a une durée (« Libre » = choisie à chaque réservation, sinon 45 min, 1 h...), peut avoir une salle (où elle a lieu)
 * et des coachs (employés dont le rôle est lié à l'activité : role_staff.Id_Act).
 */
class Activite
{
    use AccesBdd;

    private ?int $id;
    private string $nom;
    private int $capacite;
    private int $nbReservations;
    private ?string $duree;       // null = durée libre
    private ?int $idSalle;        // null = pas de salle imposée
    private string $nomSalle;

    public function __construct(?int $id = null, string $nom = '', int $capacite = 0, int $nbReservations = 0, ?string $duree = null, ?int $idSalle = null, string $nomSalle = '')
    {
        $this->id             = $id;
        $this->nom            = $nom;
        $this->capacite       = $capacite;
        $this->nbReservations = $nbReservations;
        $this->duree          = $duree;
        $this->idSalle        = $idSalle;
        $this->nomSalle       = $nomSalle;
    }

    public function getId(): ?int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getCapacite(): int { return $this->capacite; }
    public function getNbReservations(): int { return $this->nbReservations; }
    public function getDuree(): ?string { return $this->duree; }
    public function getDureeAffichee(): string { return $this->duree ?? 'Libre'; }
    public function getIdSalle(): ?int { return $this->idSalle; }
    public function getNomSalle(): string { return $this->nomSalle; }

    // ---- Setters ----
    public function setNom(string $nom): void { $this->nom = $nom; }
    public function setCapacite(int $capacite): void { $this->capacite = $capacite; }
    public function setDuree(?string $duree): void { $this->duree = $duree; }
    public function setIdSalle(?int $idSalle): void { $this->idSalle = $idSalle; }

    // ---- Lecture ----

    /** @return Activite[] */
    public static function getAll(): array
    {
        $stmt = self::pdo()->query(
            'SELECT a.Id_Act, a.Nom_Act, a.Capacite_Act, a.Duree_Act, a.Id_Salle, s.Nom_Salle, COUNT(r.Id_Res) AS nb_resa
             FROM activite a
             LEFT JOIN salle s ON s.Id_Salle = a.Id_Salle
             LEFT JOIN reservation r ON r.Id_Act = a.Id_Act
             GROUP BY a.Id_Act, a.Nom_Act, a.Capacite_Act, a.Duree_Act, a.Id_Salle, s.Nom_Salle
             ORDER BY a.Nom_Act'
        );
        return array_map(fn(array $row) => self::fromRow($row), $stmt->fetchAll());
    }

    public static function getById(int $id): ?Activite
    {
        $stmt = self::pdo()->prepare(
            'SELECT a.Id_Act, a.Nom_Act, a.Capacite_Act, a.Duree_Act, a.Id_Salle, s.Nom_Salle
             FROM activite a LEFT JOIN salle s ON s.Id_Salle = a.Id_Salle
             WHERE a.Id_Act = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    /**
     * Collection (relation 1,N) : les coachs de l'activité, chargés seulement quand on les demande.
     * Un coach est un employé dont le rôle (role_staff) est lié à l'activité : « Coach Zumba » -> Zumba.
     * @return string[]  noms « Prénom Nom »
     */
    public function getCoachs(): array
    {
        $stmt = self::pdo()->prepare(
            'SELECT e.Prenom_Per, e.Nom_Per
             FROM employe e INNER JOIN role_staff r ON r.Id_RoleStaff = e.Id_RoleStaff
             WHERE r.Id_Act = :id
             ORDER BY e.Nom_Per, e.Prenom_Per'
        );
        $stmt->execute(['id' => $this->id]);
        return array_map(fn(array $r) => trim($r['Prenom_Per'] . ' ' . $r['Nom_Per']), $stmt->fetchAll());
    }

    // ---- Écriture ----

    public function insert(): bool
    {
        $stmt = self::pdo()->prepare('INSERT INTO activite (Nom_Act, Capacite_Act, Duree_Act, Id_Salle) VALUES (:nom, :capacite, :duree, :salle)');
        $ok   = $stmt->execute(['nom' => $this->nom, 'capacite' => $this->capacite, 'duree' => $this->duree, 'salle' => $this->idSalle]);
        if ($ok) {
            $this->id = (int)self::pdo()->lastInsertId();
        }
        return $ok;
    }

    public function update(): bool
    {
        $stmt = self::pdo()->prepare('UPDATE activite SET Nom_Act = :nom, Capacite_Act = :capacite, Duree_Act = :duree, Id_Salle = :salle WHERE Id_Act = :id');
        return $stmt->execute(['nom' => $this->nom, 'capacite' => $this->capacite, 'duree' => $this->duree, 'salle' => $this->idSalle, 'id' => $this->id]);
    }

    public function delete(): bool
    {
        return self::pdo()->prepare('DELETE FROM activite WHERE Id_Act = :id')->execute(['id' => $this->id]);
    }

    // ---- Validation ----

    /** Messages d'erreur en français (tableau vide = formulaire valide). */
    public static function errors(array $data, ?int $id = null): array
    {
        $errors   = [];
        $nom      = trim($data['nom'] ?? '');
        $capacite = trim((string)($data['capacite'] ?? ''));

        if ($nom === '') {
            $errors[] = "Le nom de l'activité est obligatoire.";
        } elseif (mb_strlen($nom) > 50) {
            $errors[] = "Le nom ne doit pas dépasser 50 caractères.";
        } elseif (self::nomPris($nom, $id)) {
            $errors[] = 'Une activité porte déjà ce nom.';
        }

        if ($capacite === '' || !ctype_digit($capacite) || (int)$capacite < 1 || (int)$capacite > 500) {
            $errors[] = 'La capacité doit être un nombre entier entre 1 et 500.';
        }

        // Durée : « Libre » (vide) ou une des durées connues (liste fermée, on ne fait pas confiance au formulaire)
        $duree = trim((string)($data['duree'] ?? ''));
        if ($duree !== '' && !in_array($duree, Reservation::DUREES, true)) {
            $errors[] = 'Choisis une durée dans la liste.';
        }

        // Salle : aucune, ou une salle qui existe
        $brut    = trim((string)($data['idSalle'] ?? ''));
        $idSalle = ctype_digit($brut) ? (int)$brut : 0;
        $salle   = $idSalle !== 0 ? Salle::getById($idSalle) : null;
        if ($brut !== '' && ($idSalle === 0 || $salle === null)) {
            $errors[] = 'Cette salle n\'existe pas.';
        } elseif ($salle !== null && ctype_digit($capacite) && (int)$capacite > $salle->getCapacite()) {
            $errors[] = 'La capacité (' . (int)$capacite . ') dépasse celle de la salle « ' . $salle->getNom() . ' » (' . $salle->getCapacite() . ' places).';
        }

        return $errors;
    }

    // $id = activité en cours de modification (ignorée dans la recherche) ; 0 à la création
    private static function nomPris(string $nom, ?int $id): bool
    {
        $stmt = self::pdo()->prepare('SELECT 1 FROM activite WHERE LOWER(Nom_Act) = :nom AND Id_Act <> :id LIMIT 1');
        $stmt->execute(['nom' => mb_strtolower($nom), 'id' => $id ?? 0]);
        return $stmt->fetchColumn() !== false;
    }

    public static function fromForm(array $data, ?int $id = null): ?Activite
    {
        if (self::errors($data, $id) !== []) {
            return null;
        }
        $duree   = trim((string)($data['duree'] ?? ''));
        $idSalle = (int)($data['idSalle'] ?? 0);
        return new Activite($id, trim($data['nom']), (int)$data['capacite'], 0, $duree !== '' ? $duree : null, $idSalle > 0 ? $idSalle : null);
    }

    private static function fromRow(array $row): Activite
    {
        return new Activite(
            (int)$row['Id_Act'],
            $row['Nom_Act'] ?? '',
            (int)($row['Capacite_Act'] ?? 0),
            (int)($row['nb_resa'] ?? 0),
            isset($row['Duree_Act']) ? (string)$row['Duree_Act'] : null,
            isset($row['Id_Salle']) ? (int)$row['Id_Salle'] : null,
            (string)($row['Nom_Salle'] ?? '')
        );
    }
}
