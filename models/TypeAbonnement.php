<?php

/**
 * Table `type_abonnement` : une FORMULE d'abonnement (Essentiel, Performance, Illimité).
 * Son prix est dans `prix_abonnement` (1 formule = 1 ligne de prix) et ses avantages dans `offre`.
 * Un abonnement dure 1 mois et se renouvelle à chaque paiement.
 */
class TypeAbonnement
{
    use AccesBdd;

    /**
     * Cours collectifs autorisés par mois, selon la numéro de la formule. null = illimité.
     * Essentiel (1) : aucun, Performance (2) : valeur du paramètre « cours_performance » (8 par défaut, réglable par l'admin), Illimité (3) : illimité.
     */
    public static function coursParMoisDe(int $idFormule): ?int
    {
        return match ($idFormule) {
            1       => 0,
            2       => Parametre::valeur('cours_performance'),
            default => null,
        };
    }

    private ?int $id;
    private string $libelle;
    private ?int $idPrix;
    private float $prix;
    private int $nbAdherents;       // adhérents ACTIFS qui ont cette formule
    private ?array $offres = null;  // collection d'Offre, chargée à la demande

    public function __construct(?int $id = null, string $libelle = '', ?int $idPrix = null, float $prix = 0.0, int $nbAdherents = 0)
    {
        $this->id          = $id;
        $this->libelle     = $libelle;
        $this->idPrix      = $idPrix;
        $this->prix        = $prix;
        $this->nbAdherents = $nbAdherents;
    }

    public function getId(): ?int { return $this->id; }
    public function getLibelle(): string { return $this->libelle; }
    public function getIdPrix(): ?int { return $this->idPrix; }
    public function getPrix(): float { return $this->prix; }
    public function getNbAdherents(): int { return $this->nbAdherents; }

    /** Prix affiché : 20 € (sans décimales si c'est un prix rond), 29,90 € sinon. */
    public function getPrixAffiche(): string
    {
        return ($this->prix == floor($this->prix) ? number_format($this->prix, 0, ',', ' ') : number_format($this->prix, 2, ',', ' ')) . ' €';
    }

    public function setLibelle(string $libelle): void { $this->libelle = $libelle; }
    public function setPrix(float $prix): void { $this->prix = $prix; }

    /** Nombre de cours collectifs par mois : null = illimité. */
    public function getCoursParMois(): ?int
    {
        return self::coursParMoisDe((int)$this->id);
    }

    // ---- Collection : une formule contient plusieurs offres (avantages) ----

    public function ajouterOffre(Offre $offre): void
    {
        $this->offres ??= [];
        $this->offres[] = $offre;
    }

    /** @return Offre[] */
    public function getOffres(): array
    {
        if ($this->offres === null) {
            $this->offres = [];
            foreach (Offre::getByType((int)$this->id) as $offre) {
                $this->ajouterOffre($offre);
            }
        }
        return $this->offres;
    }

    // ---- Lecture ----

    /** @return TypeAbonnement[]  Du moins cher au plus cher. */
    public static function getAll(): array
    {
        $stmt = self::pdo()->prepare(
            'SELECT t.Id_TypeAbo, t.Libelle_TypeAbo, t.Id_PrixAbo, p.Prix_Abo,
                    (SELECT COUNT(*) FROM adherent a WHERE a.Id_TypeAbo = t.Id_TypeAbo AND a.Id_StatutAdh = :actif) AS nb_adh
             FROM type_abonnement t
             JOIN prix_abonnement p ON p.Id_PrixAbo = t.Id_PrixAbo
             ORDER BY p.Prix_Abo, t.Id_TypeAbo'
        );
        $stmt->bindValue('actif', Adherent::STATUT_ACTIF, PDO::PARAM_INT);
        $stmt->execute();
        return array_map(fn(array $row) => self::fromRow($row), $stmt->fetchAll());
    }

    public static function getById(int $id): ?TypeAbonnement
    {
        $stmt = self::pdo()->prepare(
            'SELECT t.Id_TypeAbo, t.Libelle_TypeAbo, t.Id_PrixAbo, p.Prix_Abo,
                    (SELECT COUNT(*) FROM adherent a WHERE a.Id_TypeAbo = t.Id_TypeAbo AND a.Id_StatutAdh = :actif) AS nb_adh
             FROM type_abonnement t
             JOIN prix_abonnement p ON p.Id_PrixAbo = t.Id_PrixAbo
             WHERE t.Id_TypeAbo = :id'
        );
        $stmt->bindValue('actif', Adherent::STATUT_ACTIF, PDO::PARAM_INT);
        $stmt->bindValue('id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    /** La formule qui a le plus d'adhérents actifs (« Le plus choisi »), ou null si personne n'est abonné. */
    public static function getIdPlusChoisie(array $formules): ?int
    {
        $meilleure = null;
        foreach ($formules as $f) {
            if ($f->getNbAdherents() > 0 && ($meilleure === null || $f->getNbAdherents() > $meilleure->getNbAdherents())) {
                $meilleure = $f;
            }
        }
        return $meilleure?->getId();
    }

    // ---- Écriture (2 tables : prix_abonnement puis type_abonnement => une transaction) ----

    public function insert(): bool
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('INSERT INTO prix_abonnement (Prix_Abo) VALUES (:prix)')->execute(['prix' => $this->prix]);
            $this->idPrix = (int)$pdo->lastInsertId();

            $pdo->prepare('INSERT INTO type_abonnement (Libelle_TypeAbo, Id_PrixAbo) VALUES (:libelle, :prix)')
                ->execute(['libelle' => $this->libelle, 'prix' => $this->idPrix]);
            $this->id = (int)$pdo->lastInsertId();

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public function update(): bool
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('UPDATE type_abonnement SET Libelle_TypeAbo = :libelle WHERE Id_TypeAbo = :id')
                ->execute(['libelle' => $this->libelle, 'id' => $this->id]);
            $pdo->prepare('UPDATE prix_abonnement SET Prix_Abo = :prix WHERE Id_PrixAbo = :idPrix')
                ->execute(['prix' => $this->prix, 'idPrix' => $this->idPrix]);

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Supprime la formule, ses offres et son prix. Refusé si des adhérents l'ont (clé étrangère). */
    public function delete(): bool
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('DELETE FROM offre WHERE Id_TypeAbo = :id')->execute(['id' => $this->id]);
            $pdo->prepare('DELETE FROM type_abonnement WHERE Id_TypeAbo = :id')->execute(['id' => $this->id]);
            $pdo->prepare('DELETE FROM prix_abonnement WHERE Id_PrixAbo = :idPrix')->execute(['idPrix' => $this->idPrix]);

            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Nombre d'adhérents (tous statuts) qui ont cette formule : sert à refuser la suppression. */
    public function compterAdherents(): int
    {
        $stmt = self::pdo()->prepare('SELECT COUNT(*) FROM adherent WHERE Id_TypeAbo = :id');
        $stmt->execute(['id' => $this->id]);
        return (int)$stmt->fetchColumn();
    }

    // ---- Validation ----

    /** Champs attendus : libelle, prix. $id = formule en cours de modification (0 à la création). */
    public static function errors(array $data, int $id = 0): array
    {
        $errors  = [];
        $libelle = trim($data['libelle'] ?? '');
        $prix    = str_replace(',', '.', trim($data['prix'] ?? ''));

        if ($libelle === '') {
            $errors[] = 'Le nom de la formule est obligatoire.';
        } elseif (mb_strlen($libelle) > 50) {
            $errors[] = 'Le nom de la formule est trop long (50 caractères maximum).';
        } elseif (self::libelleExiste($libelle, $id)) {
            $errors[] = 'Une formule porte déjà ce nom.';
        }

        if (!is_numeric($prix) || (float)$prix <= 0 || (float)$prix > 999) {
            $errors[] = 'Le prix par mois doit être un nombre compris entre 0,01 et 999 €.';
        }
        return $errors;
    }

    public static function fromForm(array $data, ?int $id = null): TypeAbonnement
    {
        $formule = new TypeAbonnement($id, trim($data['libelle'] ?? ''), null, round((float)str_replace(',', '.', $data['prix'] ?? '0'), 2));
        if ($id !== null) {
            $formule->idPrix = self::getById($id)?->getIdPrix();   // la ligne de prix existe déjà
        }
        return $formule;
    }

    private static function libelleExiste(string $libelle, int $id): bool
    {
        $stmt = self::pdo()->prepare('SELECT 1 FROM type_abonnement WHERE Libelle_TypeAbo = :libelle AND Id_TypeAbo <> :id LIMIT 1');
        $stmt->execute(['libelle' => $libelle, 'id' => $id]);
        return $stmt->fetchColumn() !== false;
    }

    private static function fromRow(array $row): TypeAbonnement
    {
        return new TypeAbonnement(
            (int)$row['Id_TypeAbo'],
            $row['Libelle_TypeAbo'] ?? '',
            (int)$row['Id_PrixAbo'],
            (float)$row['Prix_Abo'],
            (int)$row['nb_adh']
        );
    }
}
