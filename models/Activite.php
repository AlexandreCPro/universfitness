<?php

/** Table `activite` : une activité proposée par la salle (Yoga, Zumba...). */
class Activite
{
    use AccesBdd;

    private ?int $id;
    private string $nom;
    private int $capacite;
    private int $nbReservations;

    public function __construct(?int $id = null, string $nom = '', int $capacite = 0, int $nbReservations = 0)
    {
        $this->id             = $id;
        $this->nom            = $nom;
        $this->capacite       = $capacite;
        $this->nbReservations = $nbReservations;
    }

    public function getId(): ?int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getCapacite(): int { return $this->capacite; }
    public function getNbReservations(): int { return $this->nbReservations; }

    // ---- Setters ----
    public function setNom(string $nom): void { $this->nom = $nom; }
    public function setCapacite(int $capacite): void { $this->capacite = $capacite; }

    // ---- Lecture ----

    /** @return Activite[] */
    public static function getAll(): array
    {
        $stmt = self::pdo()->query(
            'SELECT a.Id_Act, a.Nom_Act, a.Capacite_Act, COUNT(r.Id_Res) AS nb_resa
             FROM activite a
             LEFT JOIN reservation r ON r.Id_Act = a.Id_Act
             GROUP BY a.Id_Act, a.Nom_Act, a.Capacite_Act
             ORDER BY a.Nom_Act'
        );
        return array_map(fn(array $row) => self::fromRow($row), $stmt->fetchAll());
    }

    public static function getById(int $id): ?Activite
    {
        $stmt = self::pdo()->prepare('SELECT Id_Act, Nom_Act, Capacite_Act FROM activite WHERE Id_Act = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    // ---- Écriture ----

    public function insert(): bool
    {
        $stmt = self::pdo()->prepare('INSERT INTO activite (Nom_Act, Capacite_Act) VALUES (:nom, :capacite)');
        $ok   = $stmt->execute(['nom' => $this->nom, 'capacite' => $this->capacite]);
        if ($ok) {
            $this->id = (int)self::pdo()->lastInsertId();
        }
        return $ok;
    }

    public function update(): bool
    {
        $stmt = self::pdo()->prepare('UPDATE activite SET Nom_Act = :nom, Capacite_Act = :capacite WHERE Id_Act = :id');
        return $stmt->execute(['nom' => $this->nom, 'capacite' => $this->capacite, 'id' => $this->id]);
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
        return new Activite($id, trim($data['nom']), (int)$data['capacite']);
    }

    private static function fromRow(array $row): Activite
    {
        return new Activite(
            (int)$row['Id_Act'],
            $row['Nom_Act'] ?? '',
            (int)($row['Capacite_Act'] ?? 0),
            (int)($row['nb_resa'] ?? 0)
        );
    }
}
