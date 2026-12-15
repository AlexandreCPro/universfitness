<?php

/**
 * Tables `maintenance`, `statut_maintenance` et `priorite_maintenance` :
 * une demande d'intervention sur un équipement (panne, révision...). Une demande n'est jamais supprimée : c'est l'historique.
 * Cycle de vie : Ouverte -> Prise en charge -> (En attente de pièce) -> Terminée.
 */
class Maintenance
{
    use AccesBdd;

    // Numéros des statuts (table statut_maintenance) et des états du matériel (table etat_materiel)
    public const STATUT_OUVERTE   = 1;
    public const STATUT_TERMINEE  = 4;
    public const ETAT_DISPONIBLE  = 1;
    public const ETAT_MAINTENANCE = 2;
    public const ETAT_HORS_SERVICE = 3;

    private ?int $id;
    private string $probleme;
    private string $dateDemande;   // 'AAAA-MM-JJ'
    private string $dateFin;       // 'AAAA-MM-JJ' ou '' tant que l'intervention n'est pas terminée
    private int $idMat;
    private int $idStatut;
    private int $idPriorite;
    private array $libelles;       // matériel, salle, statut, priorité (pour l'affichage)

    public function __construct(
        ?int $id, string $probleme, string $dateDemande, string $dateFin,
        int $idMat, int $idStatut, int $idPriorite, array $libelles = []
    ) {
        $this->id          = $id;
        $this->probleme    = $probleme;
        $this->dateDemande = $dateDemande;
        $this->dateFin     = $dateFin;
        $this->idMat       = $idMat;
        $this->idStatut    = $idStatut;
        $this->idPriorite  = $idPriorite;
        $this->libelles    = $libelles;
    }

    // ---- Getters ----
    public function getId(): ?int { return $this->id; }
    public function getProbleme(): string { return $this->probleme; }
    public function getDateDemande(): string { return $this->dateDemande; }
    public function getDateFin(): string { return $this->dateFin; }
    public function getIdMat(): int { return $this->idMat; }
    public function getIdStatut(): int { return $this->idStatut; }
    public function getIdPriorite(): int { return $this->idPriorite; }
    public function getMateriel(): string { return $this->libelles['materiel'] ?? ''; }
    public function getSalle(): string { return $this->libelles['salle'] ?? ''; }
    public function getStatut(): string { return $this->libelles['statut'] ?? ''; }
    public function getPriorite(): string { return $this->libelles['priorite'] ?? ''; }
    public function estTerminee(): bool { return $this->idStatut === self::STATUT_TERMINEE; }

    // ---- Setters ----
    public function setProbleme(string $probleme): void { $this->probleme = $probleme; }
    public function setIdStatut(int $idStatut): void { $this->idStatut = $idStatut; }
    public function setIdPriorite(int $idPriorite): void { $this->idPriorite = $idPriorite; }
    public function setDateFin(string $dateFin): void { $this->dateFin = $dateFin; }

    // ---- Lecture ----

    private const SELECT = 'SELECT mt.Id_Maint, mt.Probleme_Maint, mt.DateDemande_Maint, mt.DateFin_Maint,
                                   mt.Num_Inventaire, mt.Id_StatutMaint, mt.Id_PrioriteMaint,
                                   m.Nom_Mat, s.Nom_Salle, st.Libelle_StatutMaint, p.Libelle_PrioriteMaint
                            FROM maintenance mt
                            INNER JOIN materiel m ON m.Num_Inventaire = mt.Num_Inventaire
                            LEFT JOIN salle s ON s.Id_Salle = m.Id_Salle
                            INNER JOIN statut_maintenance st ON st.Id_StatutMaint = mt.Id_StatutMaint
                            INNER JOIN priorite_maintenance p ON p.Id_PrioriteMaint = mt.Id_PrioriteMaint ';

    /**
     * @param string $filtre 'en_cours' (pas terminées), 'terminees' ou 'toutes'
     * @return Maintenance[]  Les plus urgentes d'abord pour les demandes en cours, les plus récentes d'abord sinon.
     */
    public static function getAll(string $filtre = 'en_cours'): array
    {
        $where = match ($filtre) {
            'terminees' => 'WHERE mt.Id_StatutMaint = ' . self::STATUT_TERMINEE,
            'toutes'    => '',
            default     => 'WHERE mt.Id_StatutMaint <> ' . self::STATUT_TERMINEE,
        };
        $ordre = $filtre === 'en_cours'
            ? 'ORDER BY mt.Id_PrioriteMaint DESC, mt.DateDemande_Maint, mt.Id_Maint'
            : 'ORDER BY mt.DateDemande_Maint DESC, mt.Id_Maint DESC';
        return array_map(fn(array $r) => self::fromRow($r), self::pdo()->query(self::SELECT . $where . ' ' . $ordre)->fetchAll());
    }

    public static function getById(int $id): ?Maintenance
    {
        $stmt = self::pdo()->prepare(self::SELECT . 'WHERE mt.Id_Maint = :id');
        $stmt->execute(['id' => $id]);
        $r = $stmt->fetch();
        return $r ? self::fromRow($r) : null;
    }

    /** @return Maintenance[]  Historique d'un équipement (collection chargée à la demande par Materiel::getMaintenances()). */
    public static function getByMateriel(int $idMat): array
    {
        $stmt = self::pdo()->prepare(self::SELECT . 'WHERE mt.Num_Inventaire = :mat ORDER BY mt.DateDemande_Maint DESC, mt.Id_Maint DESC');
        $stmt->execute(['mat' => $idMat]);
        return array_map(fn(array $r) => self::fromRow($r), $stmt->fetchAll());
    }

    /** Contenu des listes déroulantes : 'statut' ou 'priorite'. */
    public static function getListe(string $champ): array
    {
        $sql = match ($champ) {
            'statut'   => 'SELECT Id_StatutMaint AS id, Libelle_StatutMaint AS libelle FROM statut_maintenance ORDER BY Id_StatutMaint',
            'priorite' => 'SELECT Id_PrioriteMaint AS id, Libelle_PrioriteMaint AS libelle FROM priorite_maintenance ORDER BY Id_PrioriteMaint',
        };
        return self::pdo()->query($sql)->fetchAll();
    }

    private static function existe(string $champ, int $valeur): bool
    {
        $sql = match ($champ) {
            'statut'   => 'SELECT 1 FROM statut_maintenance WHERE Id_StatutMaint = :id',
            'priorite' => 'SELECT 1 FROM priorite_maintenance WHERE Id_PrioriteMaint = :id',
            'materiel' => 'SELECT 1 FROM materiel WHERE Num_Inventaire = :id',
        };
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute(['id' => $valeur]);
        return $stmt->fetchColumn() !== false;
    }

    /** Une demande est déjà en cours sur cet équipement ? ($sauf = demande à ignorer quand on la modifie) */
    private static function dejaEnCours(int $idMat, int $sauf = 0): bool
    {
        $stmt = self::pdo()->prepare(
            'SELECT 1 FROM maintenance WHERE Num_Inventaire = :mat AND Id_StatutMaint <> :fin AND Id_Maint <> :sauf LIMIT 1'
        );
        $stmt->execute(['mat' => $idMat, 'fin' => self::STATUT_TERMINEE, 'sauf' => $sauf]);
        return $stmt->fetchColumn() !== false;
    }

    // ---- Écriture ----
    // Chaque écriture modifie 2 tables (la demande ET l'état du matériel) : on utilise une TRANSACTION,
    // c'est tout ou rien (si la 2e requête échoue, la 1re est annulée).

    /** Déclare une panne : crée la demande et passe le matériel à l'état « Maintenance ». */
    public function insert(): bool
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO maintenance (Probleme_Maint, DateDemande_Maint, DateFin_Maint, Num_Inventaire, Id_StatutMaint, Id_PrioriteMaint)
                 VALUES (:pb, :demande, NULL, :mat, :statut, :prio)'
            );
            $stmt->execute(['pb' => $this->probleme, 'demande' => $this->dateDemande, 'mat' => $this->idMat,
                            'statut' => $this->idStatut, 'prio' => $this->idPriorite]);
            $this->id = (int)$pdo->lastInsertId();
            $pdo->prepare('UPDATE materiel SET Id_EtatMat = :etat WHERE Num_Inventaire = :mat')
                ->execute(['etat' => self::ETAT_MAINTENANCE, 'mat' => $this->idMat]);
            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Enregistre les changements. Si la demande vient d'être terminée : on note la date de fin, on met à jour la date de
     * dernière maintenance du matériel et on lui donne son nouvel état ($etatApres : Disponible ou Hors service).
     */
    public function update(int $etatApres = self::ETAT_DISPONIBLE): bool
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $termine = $this->estTerminee();
            $fin     = $termine ? date('Y-m-d') : null;
            $pdo->prepare(
                'UPDATE maintenance SET Probleme_Maint = :pb, Id_StatutMaint = :statut, Id_PrioriteMaint = :prio, DateFin_Maint = :fin
                 WHERE Id_Maint = :id'
            )->execute(['pb' => $this->probleme, 'statut' => $this->idStatut, 'prio' => $this->idPriorite, 'fin' => $fin, 'id' => $this->id]);

            if ($termine) {
                $this->dateFin = $fin;
                $pdo->prepare(
                    'UPDATE materiel SET Id_EtatMat = :etat, DateDerniereMaintenance_Mat = :jour WHERE Num_Inventaire = :mat'
                )->execute(['etat' => $etatApres, 'jour' => $fin, 'mat' => $this->idMat]);
            }
            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    // ---- Validation ----

    /** @param Maintenance|null $existante demande en cours de modification (null = nouvelle demande) */
    public static function errors(array $data, ?Maintenance $existante = null): array
    {
        $errors   = [];
        $probleme = trim($data['probleme'] ?? '');

        if ($existante && $existante->estTerminee()) {
            return ['Une intervention terminée ne peut plus être modifiée (elle reste dans l\'historique).'];
        }

        if ($probleme === '') {
            $errors[] = 'La description du problème est obligatoire.';
        } elseif (mb_strlen($probleme) > 255) {
            $errors[] = 'La description ne doit pas dépasser 255 caractères.';
        }
        if (!self::existe('priorite', (int)($data['idPriorite'] ?? 0))) {
            $errors[] = 'La priorité est obligatoire.';
        }

        if ($existante === null) {
            $idMat = (int)($data['idMat'] ?? 0);
            if (!self::existe('materiel', $idMat)) {
                $errors[] = 'Choisis un équipement dans la liste proposée.';
            } elseif (self::dejaEnCours($idMat)) {
                $errors[] = 'Une intervention est déjà en cours sur cet équipement.';
            }
        } else {
            if (!self::existe('statut', (int)($data['idStatut'] ?? 0))) {
                $errors[] = 'Le statut est obligatoire.';
            }
            if ((int)($data['idStatut'] ?? 0) === self::STATUT_TERMINEE
                && !in_array((int)($data['etatApres'] ?? 0), [self::ETAT_DISPONIBLE, self::ETAT_HORS_SERVICE], true)) {
                $errors[] = "Indique l'état du matériel après l'intervention.";
            }
        }
        return $errors;
    }

    /** Nouvelle demande (insert) ou demande modifiée (update) à partir du formulaire. */
    public static function fromForm(array $data, ?Maintenance $existante = null): ?Maintenance
    {
        if (self::errors($data, $existante) !== []) {
            return null;
        }
        if ($existante === null) {
            return new Maintenance(null, trim($data['probleme']), date('Y-m-d'), '', (int)$data['idMat'], self::STATUT_OUVERTE, (int)$data['idPriorite']);
        }
        $existante->setProbleme(trim($data['probleme']));
        $existante->setIdPriorite((int)$data['idPriorite']);
        $existante->setIdStatut((int)$data['idStatut']);
        return $existante;
    }

    private static function fromRow(array $r): Maintenance
    {
        return new Maintenance(
            (int)$r['Id_Maint'], (string)$r['Probleme_Maint'], (string)$r['DateDemande_Maint'], (string)($r['DateFin_Maint'] ?? ''),
            (int)$r['Num_Inventaire'], (int)$r['Id_StatutMaint'], (int)$r['Id_PrioriteMaint'],
            [
                'materiel' => (string)$r['Nom_Mat'], 'salle' => (string)($r['Nom_Salle'] ?? ''),
                'statut'   => (string)$r['Libelle_StatutMaint'], 'priorite' => (string)$r['Libelle_PrioriteMaint'],
            ]
        );
    }
}
