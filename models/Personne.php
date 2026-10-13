<?php

/**
 * Table `personne` : classe mère de Adherent, Admin et Employe.
 * Les classes filles partagent la même clé Id_Per.
 */
class Personne
{
    private static ?PDO $pdo = null;

    protected static function pdo(): PDO
    {
        return self::$pdo ??= Database::getPdo();
    }

    /**
     * Exécute $work dans une transaction : validée si $work renvoie true,
     * annulée s'il renvoie false ou lève une exception (relancée ensuite).
     * Si une transaction est déjà ouverte, on s'y greffe sans la fermer.
     */
    protected static function transaction(callable $work): bool
    {
        $pdo   = self::pdo();
        $owner = !$pdo->inTransaction();

        if ($owner) {
            $pdo->beginTransaction();
        }
        try {
            $ok = (bool)$work();
        } catch (Throwable $e) {
            if ($owner && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
        if ($owner) {
            $ok ? $pdo->commit() : $pdo->rollBack();
        }
        return $ok;
    }

    protected ?int $idPer;
    protected string $emailPer;
    protected string $telPer;
    protected string $nomPer;
    protected string $prenomPer;
    protected string $mdpPersonne; // hash du mot de passe (password_hash)

    public function __construct(?int $idPer = null, string $emailPer = '', string $telPer = '', string $nomPer = '', string $prenomPer = '', string $mdpPersonne = '')
    {
        $this->idPer       = $idPer;
        $this->emailPer    = $emailPer;
        $this->telPer      = $telPer;
        $this->nomPer      = $nomPer;
        $this->prenomPer   = $prenomPer;
        $this->mdpPersonne = $mdpPersonne;
    }

    public function getIdPer(): ?int
    {
        return $this->idPer;
    }

    public function getEmailPer(): string
    {
        return $this->emailPer;
    }

    public function setEmailPer(string $emailPer): void
    {
        $this->emailPer = $emailPer;
    }

    public function getTelPer(): string
    {
        return $this->telPer;
    }

    public function setTelPer(string $telPer): void
    {
        $this->telPer = $telPer;
    }

    public function getNomPer(): string
    {
        return $this->nomPer;
    }

    public function setNomPer(string $nomPer): void
    {
        $this->nomPer = $nomPer;
    }

    public function getPrenomPer(): string
    {
        return $this->prenomPer;
    }

    public function setPrenomPer(string $prenomPer): void
    {
        $this->prenomPer = $prenomPer;
    }

    public function getNomComplet(): string
    {
        return trim($this->prenomPer . ' ' . $this->nomPer);
    }

    public function getMdpPersonne(): string
    {
        return $this->mdpPersonne;
    }

    // Reçoit un mot de passe en clair et stocke son hash
    public function setMotDePasse(string $motDePasseClair): void
    {
        $this->mdpPersonne = password_hash($motDePasseClair, PASSWORD_DEFAULT);
    }

    public function verifierMotDePasse(string $motDePasseClair): bool
    {
        return password_verify($motDePasseClair, $this->mdpPersonne);
    }

    private const SELECT = 'SELECT Id_Per, Email_Per, Tel_Per, Nom_Per, Prenom_Per, mdp_personne FROM personne';

    public static function getAll(): array
    {
        $stmt = self::pdo()->query(self::SELECT . ' ORDER BY Id_Per DESC');
        return array_map(fn(array $row) => self::fromRow($row), $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public static function getById(int $id): ?Personne
    {
        $stmt = self::pdo()->prepare(self::SELECT . ' WHERE Id_Per = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? self::fromRow($row) : null;
    }

    public static function getByEmail(string $email): ?Personne
    {
        $stmt = self::pdo()->prepare(self::SELECT . ' WHERE Email_Per = :email');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? self::fromRow($row) : null;
    }

    public function insert(): bool
    {
        $pdo  = self::pdo();
        $stmt = $pdo->prepare('INSERT INTO personne (Email_Per, Tel_Per, Nom_Per, Prenom_Per, mdp_personne) VALUES (:email, :tel, :nom, :prenom, :mdp)');
        $ok   = $stmt->execute([
            'email'  => $this->emailPer !== '' ? $this->emailPer : null,
            'tel'    => $this->telPer !== '' ? $this->telPer : null,
            'nom'    => $this->nomPer,
            'prenom' => $this->prenomPer,
            'mdp'    => $this->mdpPersonne,
        ]);
        if ($ok) {
            $this->idPer = (int)$pdo->lastInsertId();
        }
        return $ok;
    }

    public function update(): bool
    {
        $stmt = self::pdo()->prepare(
            'UPDATE personne SET Email_Per = :email, Tel_Per = :tel, Nom_Per = :nom, Prenom_Per = :prenom, mdp_personne = :mdp WHERE Id_Per = :id'
        );
        return $stmt->execute([
            'email'  => $this->emailPer !== '' ? $this->emailPer : null,
            'tel'    => $this->telPer !== '' ? $this->telPer : null,
            'nom'    => $this->nomPer,
            'prenom' => $this->prenomPer,
            'mdp'    => $this->mdpPersonne,
            'id'     => $this->idPer,
        ]);
    }

    public function delete(): bool
    {
        $stmt = self::pdo()->prepare('DELETE FROM personne WHERE Id_Per = :id');
        return $stmt->execute(['id' => $this->idPer]);
    }

    /**
     * Liste des erreurs de validation (messages en français) pour les champs
     * "personne". Tableau vide = formulaire valide.
     * - Création ($id === null) : le mot de passe est obligatoire.
     * - Modification : un mot de passe vide conserve l'ancien.
     */
    public static function errors(array $data, ?int $id = null): array
    {
        $errors = [];
        $nom    = trim($data['nom'] ?? '');
        $prenom = trim($data['prenom'] ?? '');
        $email  = trim($data['email'] ?? '');
        $tel    = trim($data['tel'] ?? '');
        $mdp    = (string)($data['mdp'] ?? '');

        if ($nom === '') {
            $errors[] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($nom) > 50) {
            $errors[] = 'Le nom ne doit pas dépasser 50 caractères.';
        }

        if ($prenom === '') {
            $errors[] = 'Le prénom est obligatoire.';
        } elseif (mb_strlen($prenom) > 50) {
            $errors[] = 'Le prénom ne doit pas dépasser 50 caractères.';
        }

        if ($email !== '') {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 50) {
                $errors[] = "L'email n'est pas valide (50 caractères maximum).";
            } else {
                $existant = self::getByEmail($email);
                if ($existant !== null && $existant->getIdPer() !== $id) {
                    $errors[] = 'Cet email est déjà utilisé par une autre personne.';
                }
            }
        }

        if ($tel !== '' && !preg_match('/^[0-9+().\s-]{6,15}$/', $tel)) {
            $errors[] = 'Le téléphone n\'est pas valide (6 à 15 chiffres, espaces, + . - autorisés).';
        }

        if ($mdp === '' && $id === null) {
            $errors[] = 'Le mot de passe est obligatoire.';
        } elseif ($mdp !== '' && mb_strlen($mdp) < 6) {
            $errors[] = 'Le mot de passe doit faire au moins 6 caractères.';
        }

        return $errors;
    }

    /**
     * Valeurs "personne" nettoyées, dans l'ordre du constructeur après l'id :
     * [email, tel, nom, prenom, hash]. À n'appeler qu'après errors() === [].
     */
    protected static function champsPersonne(array $data, ?int $id): array
    {
        $mdp = (string)($data['mdp'] ?? '');

        if ($mdp !== '') {
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
        } else {
            $hash = $id !== null ? (self::getById($id)?->getMdpPersonne() ?? '') : '';
        }

        return [
            trim($data['email'] ?? ''),
            trim($data['tel'] ?? ''),
            trim($data['nom'] ?? ''),
            trim($data['prenom'] ?? ''),
            $hash,
        ];
    }

    public static function fromForm(array $data, ?int $id = null): ?Personne
    {
        if (self::errors($data, $id) !== []) {
            return null;
        }
        return new Personne($id, ...self::champsPersonne($data, $id));
    }

    private static function fromRow(array $row): Personne
    {
        return new Personne(
            (int)$row['Id_Per'],
            $row['Email_Per'] ?? '',
            $row['Tel_Per'] ?? '',
            $row['Nom_Per'] ?? '',
            $row['Prenom_Per'] ?? '',
            $row['mdp_personne'] ?? ''
        );
    }
}
