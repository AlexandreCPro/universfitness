<?php

/**
 * Classe mère abstraite de Adherent, Admin et Employe.
 * Il n'y a PLUS de table `personne` : chaque classe fille a sa propre table qui
 * contient directement les colonnes Email_Per, Tel_Per, Nom_Per, Prenom_Per, mdp_personne.
 *
 * Chaque classe fille doit définir :
 *  - const TABLE  / const COL_ID  (nom de la table et de sa clé primaire)
 *  - getAll / getById / getByEmail / getByLogin : requêtes SELECT préparées, avec la liste des colonnes
 *  - fromRow(array)         : construit l'objet à partir d'une ligne
 *  - champsSpecifiques()    : colonnes propres à la fille [colonne => valeur]
 */
abstract class Personne
{
    use AccesBdd;

    /** Valeur de la clé primaire de la table fille (Num_Adh, Num_Admin ou Num_Emp). */
    protected ?int $idPer;
    protected string $emailPer;
    protected string $telPer;
    protected string $nomPer;
    protected string $prenomPer;
    protected string $mdpPersonne; // hash du mot de passe (password_hash)
    protected string $loginPer = ''; // identifiant de connexion (ex : jdupont), généré automatiquement

    public function __construct(?int $idPer = null, string $emailPer = '', string $telPer = '', string $nomPer = '', string $prenomPer = '', string $mdpPersonne = '')
    {
        $this->idPer       = $idPer;
        $this->emailPer    = $emailPer;
        $this->telPer      = $telPer;
        $this->nomPer      = $nomPer;
        $this->prenomPer   = $prenomPer;
        $this->mdpPersonne = $mdpPersonne;
    }

    // ---- À fournir par les classes filles ----
    abstract protected static function fromRow(array $row): Personne;
    abstract protected function champsSpecifiques(): array;

    // ---- Getters / setters ----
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

    public function getLoginPer(): string
    {
        return $this->loginPer;
    }

    public function setLoginPer(string $loginPer): void
    {
        $this->loginPer = $loginPer;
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

    // ---- Lecture : chaque classe fille écrit ses propres requêtes préparées (colonnes listées, pas de SELECT *) ----

    /** @return static[] */
    abstract public static function getAll(): array;

    abstract public static function getById(int $id): ?static;

    abstract public static function getByEmail(string $email): ?static;

    /** Recherche par identifiant de connexion (le login est toujours stocké en minuscules). */
    abstract public static function getByLogin(string $login): ?static;

    // ---- Écriture ----

    /** Colonnes communes + colonnes propres à la fille, prêtes pour INSERT / UPDATE. */
    private function colonnes(): array
    {
        return [
            'Email_Per'    => $this->emailPer !== '' ? $this->emailPer : null,
            'Tel_Per'      => $this->telPer !== '' ? $this->telPer : null,
            'Nom_Per'      => $this->nomPer,
            'Prenom_Per'   => $this->prenomPer,
            'Login_Per'    => $this->loginPer !== '' ? $this->loginPer : null,
            'mdp_personne' => $this->mdpPersonne,
        ] + $this->champsSpecifiques();
    }

    // Une seule table => une seule requête, donc pas besoin de transaction
    public function insert(): bool
    {
        if ($this->loginPer === '') {
            $this->loginPer = self::genererLogin($this->prenomPer, $this->nomPer);
        }
        $cols = $this->colonnes();
        $sql  = 'INSERT INTO ' . static::TABLE
              . ' (' . implode(', ', array_keys($cols)) . ')'
              . ' VALUES (:' . implode(', :', array_keys($cols)) . ')';

        $pdo = self::pdo();
        $ok  = $pdo->prepare($sql)->execute($cols);
        if ($ok) {
            $this->idPer = (int)$pdo->lastInsertId(); // Num_Adh / Num_Admin / Num_Emp
        }
        return $ok;
    }

    public function update(): bool
    {
        // Le formulaire ne contient pas le login : on garde celui qui est déjà en base
        if ($this->loginPer === '') {
            $actuel = static::getById((int)$this->idPer);
            $this->loginPer = ($actuel !== null && $actuel->loginPer !== '')
                ? $actuel->loginPer
                : self::genererLogin($this->prenomPer, $this->nomPer);
        }
        $cols = $this->colonnes();
        $set  = implode(', ', array_map(fn(string $c) => "$c = :$c", array_keys($cols)));
        $sql  = 'UPDATE ' . static::TABLE . " SET $set WHERE " . static::COL_ID . ' = :idPer';

        return self::pdo()->prepare($sql)->execute($cols + ['idPer' => $this->idPer]);
    }

    public function delete(): bool
    {
        $sql = 'DELETE FROM ' . static::TABLE . ' WHERE ' . static::COL_ID . ' = :id';
        return self::pdo()->prepare($sql)->execute(['id' => $this->idPer]);
    }

    // ---- Validation ----

    /**
     * L'email doit être unique sur les 3 tables (adherent, administrateur, employe),
     * en ignorant la ligne en cours de modification dans la table de la classe appelante.
     */
    private static function valeurPrise(string $colonne, string $valeur, ?int $id): bool
    {
        // Une requête par table. La ligne en cours de modification n'est ignorée que dans la table
        // de la classe appelante (id 0 = aucune ligne ignorée).
        $requetes = match ($colonne) {
            'Email_Per' => [
                'adherent'       => 'SELECT 1 FROM adherent WHERE Email_Per = :valeur AND Num_Adh <> :id LIMIT 1',
                'administrateur' => 'SELECT 1 FROM administrateur WHERE Email_Per = :valeur AND Num_Admin <> :id LIMIT 1',
                'employe'        => 'SELECT 1 FROM employe WHERE Email_Per = :valeur AND Num_Emp <> :id LIMIT 1',
            ],
            'Login_Per' => [
                'adherent'       => 'SELECT 1 FROM adherent WHERE Login_Per = :valeur AND Num_Adh <> :id LIMIT 1',
                'administrateur' => 'SELECT 1 FROM administrateur WHERE Login_Per = :valeur AND Num_Admin <> :id LIMIT 1',
                'employe'        => 'SELECT 1 FROM employe WHERE Login_Per = :valeur AND Num_Emp <> :id LIMIT 1',
            ],
        };

        foreach ($requetes as $table => $sql) {
            $stmt = self::pdo()->prepare($sql);
            $stmt->execute(['valeur' => $valeur, 'id' => ($table === static::TABLE) ? ($id ?? 0) : 0]);
            if ($stmt->fetchColumn() !== false) {
                return true;
            }
        }
        return false;
    }

    protected static function emailPris(string $email, ?int $id): bool
    {
        return self::valeurPrise('Email_Per', $email, $id);
    }

    /** L'identifiant de connexion doit lui aussi être unique sur les 3 tables. */
    protected static function loginPris(string $login, ?int $id): bool
    {
        return self::valeurPrise('Login_Per', $login, $id);
    }

    /**
     * Identifiant de connexion automatique : initiale du prénom + nom, en minuscules, sans accents
     * ni espaces ("Jean Dupont" => "jdupont"). S'il existe déjà (dans l'une des 3 tables) : jdupont2, jdupont3...
     */
    protected static function genererLogin(string $prenom, string $nom): string
    {
        $nettoyer = fn(string $t) => str_replace('-', '', Commune::normaliser($t));
        $base = substr($nettoyer(mb_substr($prenom, 0, 1)) . $nettoyer($nom), 0, 25);
        if ($base === '') {
            $base = 'user';
        }

        $login = $base;
        for ($n = 2; self::valeurPrise('Login_Per', $login, null); $n++) {
            $login = $base . $n;
        }
        return $login;
    }

    /**
     * Liste des erreurs de validation (messages en français) pour les champs communs.
     * Tableau vide = formulaire valide.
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
            } elseif (static::emailPris($email, $id)) {
                $errors[] = 'Cet email est déjà utilisé par une autre personne.';
            }
        }

        if ($tel !== '' && !preg_match('/^[0-9+().\s-]{6,15}$/', $tel)) {
            $errors[] = 'Le téléphone n\'est pas valide (6 à 15 chiffres, espaces, + . - autorisés).';
        }

        if ($mdp === '' && $id === null) {
            $errors[] = 'Le mot de passe est obligatoire.';
        } elseif ($mdp !== '' && mb_strlen($mdp) < 8) {
            $errors[] = 'Le mot de passe doit faire au moins 8 caractères.';
        }

        return $errors;
    }

    /**
     * Valeurs communes nettoyées, dans l'ordre du constructeur après l'id :
     * [email, tel, nom, prenom, hash]. À n'appeler qu'après errors() === [].
     */
    protected static function champsPersonne(array $data, ?int $id): array
    {
        $mdp = (string)($data['mdp'] ?? '');

        if ($mdp !== '') {
            $hash = password_hash($mdp, PASSWORD_DEFAULT);
        } else {
            $hash = $id !== null ? (static::getById($id)?->getMdpPersonne() ?? '') : '';
        }

        return [
            trim($data['email'] ?? ''),
            trim($data['tel'] ?? ''),
            trim($data['nom'] ?? ''),
            trim($data['prenom'] ?? ''),
            $hash,
        ];
    }
}