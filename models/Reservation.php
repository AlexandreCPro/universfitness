<?php

/**
 * Une réservation = un adhérent (table `prevoit`) qui réserve une activité à une date et une heure,
 * dans une salle (table `creneau`). Les 3 tables sont modifiées ensemble dans une transaction.
 */
class Reservation
{
    use AccesBdd;

    public const STATUT_RESERVEE = 1;
    public const STATUT_ANNULEE  = 2;
    public const STATUT_ADH_ACTIF = 1;   // statut_adherent : Actif
    public const SALLE_OUVERTE    = 1;   // etat_salle : Ouverte

    public const DUREES = ['30 min', '45 min', '1 h', '1 h 30', '2 h'];
    private ?int $id;
    private int $idAdh;
    private int $idAct;
    private int $idSalle;
    private string $date;    // AAAA-MM-JJ
    private string $heure;   // HH:MM
    private string $duree;
    private int $idStatut;
    private array $libelles; // adherent, activite, salle, statut

    public function __construct(?int $id, int $idAdh, int $idAct, int $idSalle, string $date, string $heure, string $duree, int $idStatut, array $libelles = [])
    {
        $this->id       = $id;
        $this->idAdh    = $idAdh;
        $this->idAct    = $idAct;
        $this->idSalle  = $idSalle;
        $this->date     = $date;
        $this->heure    = $heure;
        $this->duree    = $duree;
        $this->idStatut = $idStatut;
        $this->libelles = $libelles;
    }

    public function getId(): ?int { return $this->id; }
    public function getIdAdh(): int { return $this->idAdh; }
    public function getIdAct(): int { return $this->idAct; }
    public function getIdSalle(): int { return $this->idSalle; }
    public function getDate(): string { return $this->date; }
    public function getHeure(): string { return $this->heure; }
    public function getDuree(): string { return $this->duree; }
    public function getIdStatut(): int { return $this->idStatut; }
    public function getAdherent(): string { return $this->libelles['adherent'] ?? ''; }
    public function getActivite(): string { return $this->libelles['activite'] ?? ''; }
    public function getSalle(): string { return $this->libelles['salle'] ?? ''; }
    public function getStatut(): string { return $this->libelles['statut'] ?? ''; }

    // ---- Setters ----
    public function setIdAdh(int $idAdh): void { $this->idAdh = $idAdh; }
    public function setIdAct(int $idAct): void { $this->idAct = $idAct; }
    public function setIdSalle(int $idSalle): void { $this->idSalle = $idSalle; }
    public function setDate(string $date): void { $this->date = $date; }
    public function setHeure(string $heure): void { $this->heure = $heure; }
    public function setDuree(string $duree): void { $this->duree = $duree; }
    public function setIdStatut(int $idStatut): void { $this->idStatut = $idStatut; }

    // ---- Aide : la réservation est-elle encore à venir ? ----

    /** Moment du début du cours (timestamp), pour comparer avec l'heure actuelle. */
    public function getDebut(): int
    {
        return strtotime($this->date . ' ' . $this->heure);
    }

    /** Réservée (pas annulée) et pas encore commencée : c'est la seule qu'on peut annuler. */
    public function estAVenir(): bool
    {
        return $this->idStatut === self::STATUT_RESERVEE && $this->getDebut() >= time();
    }

    // ---- Lecture ----

    /** @return Reservation[]  Filtres facultatifs : statut (0 = tous) et date exacte ('' = toutes). */
    public static function getAll(int $idStatut = 0, string $date = ''): array
    {
        $stmt = self::pdo()->prepare(
            'SELECT r.Id_Res, r.Date_Res, r.Heure_Res, r.Duree_Res, r.Id_StatutRes, r.Id_Act,
                    p.Num_Adh, ad.Nom_Per, ad.Prenom_Per, a.Nom_Act, c.Id_Salle, s.Nom_Salle, st.Libelle_StatutRes
             FROM reservation r
             LEFT JOIN prevoit p ON p.Id_Res = r.Id_Res
             LEFT JOIN adherent ad ON ad.Num_Adh = p.Num_Adh
             LEFT JOIN activite a ON a.Id_Act = r.Id_Act
             LEFT JOIN creneau c ON c.Id_Res = r.Id_Res
             LEFT JOIN salle s ON s.Id_Salle = c.Id_Salle
             LEFT JOIN statut_reservation st ON st.Id_StatutRes = r.Id_StatutRes
             WHERE (:statut = 0 OR r.Id_StatutRes = :statut2)
               AND (:date = \'\' OR r.Date_Res = :date2)
             ORDER BY r.Date_Res DESC, r.Heure_Res DESC, r.Id_Res DESC'
        );
        // bindValue + PARAM_INT : les nombres restent des nombres (comparaison "= 0" fiable)
        $stmt->bindValue('statut', $idStatut, PDO::PARAM_INT);
        $stmt->bindValue('statut2', $idStatut, PDO::PARAM_INT);
        $stmt->bindValue('date', $date);
        $stmt->bindValue('date2', $date);
        $stmt->execute();
        return array_map(fn(array $row) => self::fromRow($row), $stmt->fetchAll());
    }

    public static function getById(int $id): ?Reservation
    {
        $stmt = self::pdo()->prepare(
            'SELECT r.Id_Res, r.Date_Res, r.Heure_Res, r.Duree_Res, r.Id_StatutRes, r.Id_Act,
                    p.Num_Adh, ad.Nom_Per, ad.Prenom_Per, a.Nom_Act, c.Id_Salle, s.Nom_Salle, st.Libelle_StatutRes
             FROM reservation r
             LEFT JOIN prevoit p ON p.Id_Res = r.Id_Res
             LEFT JOIN adherent ad ON ad.Num_Adh = p.Num_Adh
             LEFT JOIN activite a ON a.Id_Act = r.Id_Act
             LEFT JOIN creneau c ON c.Id_Res = r.Id_Res
             LEFT JOIN salle s ON s.Id_Salle = c.Id_Salle
             LEFT JOIN statut_reservation st ON st.Id_StatutRes = r.Id_StatutRes
             WHERE r.Id_Res = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? self::fromRow($row) : null;
    }

    /** @return Reservation[]  Toutes les réservations d'un adhérent, les plus récentes d'abord. */
    public static function getByAdherent(int $numAdh): array
    {
        $stmt = self::pdo()->prepare(
            'SELECT r.Id_Res, r.Date_Res, r.Heure_Res, r.Duree_Res, r.Id_StatutRes, r.Id_Act,
                    p.Num_Adh, ad.Nom_Per, ad.Prenom_Per, a.Nom_Act, c.Id_Salle, s.Nom_Salle, st.Libelle_StatutRes
             FROM prevoit p
             JOIN reservation r ON r.Id_Res = p.Id_Res
             JOIN adherent ad ON ad.Num_Adh = p.Num_Adh
             LEFT JOIN activite a ON a.Id_Act = r.Id_Act
             LEFT JOIN creneau c ON c.Id_Res = r.Id_Res
             LEFT JOIN salle s ON s.Id_Salle = c.Id_Salle
             LEFT JOIN statut_reservation st ON st.Id_StatutRes = r.Id_StatutRes
             WHERE p.Num_Adh = :adh
             ORDER BY r.Date_Res DESC, r.Heure_Res DESC, r.Id_Res DESC'
        );
        $stmt->execute(['adh' => $numAdh]);
        return array_map(fn(array $row) => self::fromRow($row), $stmt->fetchAll());
    }

    /**
     * Nombre de cours (réservations non annulées) d'un adhérent dans le mois de $date.
     * $idResExclue : la réservation en cours de modification, qu'on ne doit pas compter deux fois (0 à la création).
     */
    public static function compterDuMois(int $idAdh, string $date, int $idResExclue = 0): int
    {
        $stmt = self::pdo()->prepare(
            'SELECT COUNT(*)
             FROM prevoit p
             JOIN reservation r ON r.Id_Res = p.Id_Res
             WHERE p.Num_Adh = :adh
               AND r.Date_Res BETWEEN :debut AND :fin
               AND r.Id_StatutRes <> :annulee
               AND r.Id_Res <> :exclue'
        );
        $stmt->bindValue('adh', $idAdh, PDO::PARAM_INT);
        $stmt->bindValue('debut', date('Y-m-01', strtotime($date)));
        $stmt->bindValue('fin', date('Y-m-t', strtotime($date)));
        $stmt->bindValue('annulee', self::STATUT_ANNULEE, PDO::PARAM_INT);
        $stmt->bindValue('exclue', $idResExclue, PDO::PARAM_INT);
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public static function getStatuts(): array
    {
        return self::pdo()->query('SELECT Id_StatutRes AS id, Libelle_StatutRes AS libelle FROM statut_reservation ORDER BY Id_StatutRes')->fetchAll();
    }

    /** Adhérents actifs (+ celui déjà enregistré, utile à la modification). */
    // ---- Écriture (3 tables => transaction) ----

    public function insert(): bool
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('INSERT INTO reservation (Date_Res, Heure_Res, Duree_Res, Id_StatutRes, Id_Act) VALUES (:d, :h, :duree, :statut, :act)')
                ->execute(['d' => $this->date, 'h' => $this->heure, 'duree' => $this->duree, 'statut' => $this->idStatut, 'act' => $this->idAct]);
            $this->id = (int)$pdo->lastInsertId();
            $this->ecrireLiens();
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
            $pdo->prepare('UPDATE reservation SET Date_Res = :d, Heure_Res = :h, Duree_Res = :duree, Id_StatutRes = :statut, Id_Act = :act WHERE Id_Res = :id')
                ->execute(['d' => $this->date, 'h' => $this->heure, 'duree' => $this->duree, 'statut' => $this->idStatut, 'act' => $this->idAct, 'id' => $this->id]);
            // On supprime puis on recrée les liens : plus simple qu'un UPDATE (et gère les anciennes lignes sans lien)
            $pdo->prepare('DELETE FROM prevoit WHERE Id_Res = :id')->execute(['id' => $this->id]);
            $pdo->prepare('DELETE FROM creneau WHERE Id_Res = :id')->execute(['id' => $this->id]);
            $this->ecrireLiens();
            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Annulation : on garde la ligne (historique), on change juste le statut. */
    public function annuler(): bool
    {
        $stmt = self::pdo()->prepare(
            'UPDATE reservation SET Id_StatutRes = :annulee WHERE Id_Res = :id AND Id_StatutRes = :reservee'
        );
        $stmt->bindValue('annulee', self::STATUT_ANNULEE, PDO::PARAM_INT);
        $stmt->bindValue('reservee', self::STATUT_RESERVEE, PDO::PARAM_INT);
        $stmt->bindValue('id', (int)$this->id, PDO::PARAM_INT);
        $stmt->execute();
        $this->idStatut = self::STATUT_ANNULEE;
        return $stmt->rowCount() === 1;
    }

    public function delete(): bool
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            // Les tables "enfants" d'abord, à cause des clés étrangères
            $pdo->prepare('DELETE FROM prevoit WHERE Id_Res = :id')->execute(['id' => $this->id]);
            $pdo->prepare('DELETE FROM creneau WHERE Id_Res = :id')->execute(['id' => $this->id]);
            $pdo->prepare('DELETE FROM reservation WHERE Id_Res = :id')->execute(['id' => $this->id]);
            $pdo->commit();
            return true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    // Lie la réservation à l'adhérent (prevoit) et à la salle (creneau)
    private function ecrireLiens(): void
    {
        $pdo = self::pdo();
        $pdo->prepare('INSERT INTO prevoit (Id_Res, Num_Adh) VALUES (:res, :adh)')
            ->execute(['res' => $this->id, 'adh' => $this->idAdh]);
        $pdo->prepare('INSERT INTO creneau (Id_Salle, Id_Act, Id_Res) VALUES (:salle, :act, :res)')
            ->execute(['salle' => $this->idSalle, 'act' => $this->idAct, 'res' => $this->id]);
    }

    // ---- Validation ----

    /** "1 h 30" => 90, "45 min" => 45, "2 h" => 120 */
    public static function dureeEnMinutes(string $duree): int
    {
        $minutes = 0;
        if (preg_match('/(\d+)\s*h/i', $duree, $m)) {
            $minutes += 60 * (int)$m[1];
        }
        if (preg_match('/(\d+)\s*(?:min)?$/i', trim(preg_replace('/^\d+\s*h/i', '', $duree)), $m)) {
            $minutes += (int)$m[1];
        }
        return $minutes;
    }

    /** "09:30" ou "09:30:00" => 570 */
    public static function heureEnMinutes(string $heure): int
    {
        return 60 * (int)substr($heure, 0, 2) + (int)substr($heure, 3, 2);
    }

    public static function dateValide(string $d): bool
    {
        $obj = DateTime::createFromFormat('Y-m-d', $d);
        return $obj && $obj->format('Y-m-d') === $d;
    }

    public static function heureValide(string $h): bool
    {
        $obj = DateTime::createFromFormat('H:i', $h);
        return $obj && $obj->format('H:i') === $h;
    }

    /**
     * Messages d'erreur en français (tableau vide = valide).
     * Champs : idAdh, idAct, idSalle, date, heure, duree, idStatut (idStatut ignoré à la création : "Réservée").
     */
    public static function errors(array $data, ?int $id = null): array
    {
        $errors  = [];
        $pdo     = self::pdo();
        $idAdh   = (int)($data['idAdh'] ?? 0);
        $idAct   = (int)($data['idAct'] ?? 0);
        $idSalle = (int)($data['idSalle'] ?? 0);
        $date    = trim($data['date'] ?? '');
        $heure   = trim($data['heure'] ?? '');
        $duree   = trim($data['duree'] ?? '');
        $statut  = $id === null ? self::STATUT_RESERVEE : (int)($data['idStatut'] ?? 0);

        // 1) Les champs eux-mêmes
        $stmt = $pdo->prepare('SELECT Id_StatutAdh, DateFin_Adh, Id_TypeAbo FROM adherent WHERE Num_Adh = :id');
        $stmt->execute(['id' => $idAdh]);
        $adh = $stmt->fetch();
        if (!$adh) {
            $errors[] = 'Choisis un adhérent.';
        }

        $stmt = $pdo->prepare(
            'SELECT a.Capacite_Act, a.Duree_Act, a.Id_Salle, s.Nom_Salle
             FROM activite a LEFT JOIN salle s ON s.Id_Salle = a.Id_Salle
             WHERE a.Id_Act = :id'
        );
        $stmt->execute(['id' => $idAct]);
        $act    = $stmt->fetch();
        $capAct = $act ? $act['Capacite_Act'] : false;
        if ($capAct === false) {
            $errors[] = 'Choisis une activité.';
        }

        $stmt = $pdo->prepare('SELECT Capacite_Salle, Id_EtatSalle FROM salle WHERE Id_Salle = :id');
        $stmt->execute(['id' => $idSalle]);
        $salle = $stmt->fetch();
        if (!$salle) {
            $errors[] = 'Choisis une salle.';
        }

        $stmt = $pdo->prepare('SELECT 1 FROM statut_reservation WHERE Id_StatutRes = :id');
        $stmt->execute(['id' => $statut]);
        if ($stmt->fetchColumn() === false) {
            $errors[] = 'Choisis un statut.';
        }

        if (!self::dateValide($date)) {
            $errors[] = "La date n'est pas valide.";
        }
        if (!self::heureValide($heure)) {
            $errors[] = "L'heure n'est pas valide.";
        }
        if (!in_array($duree, self::DUREES, true)) {
            $errors[] = 'Choisis une durée dans la liste.';
        }

        // Règles propres à l'activité : une durée fixe (sinon « Libre ») et une salle imposée (sinon n'importe laquelle)
        if ($act && $act['Duree_Act'] !== null && $duree !== $act['Duree_Act']) {
            $errors[] = 'Cette activité dure ' . $act['Duree_Act'] . ' (durée imposée).';
        }
        if ($act && $act['Id_Salle'] !== null && $idSalle !== (int)$act['Id_Salle']) {
            $errors[] = 'Cette activité a lieu en « ' . $act['Nom_Salle'] . ' » (salle imposée).';
        }

        if ($errors) {
            return $errors; // inutile de comparer avec les autres réservations si le formulaire est incomplet
        }

        // 2) Règles propres à la création
        if ($id === null) {
            if ($date < date('Y-m-d')) {
                $errors[] = 'Impossible de réserver dans le passé.';
            }
            if ((int)$adh['Id_StatutAdh'] !== self::STATUT_ADH_ACTIF) {
                $errors[] = "Cet adhérent n'est pas actif.";
            }
            if (!empty($adh['DateFin_Adh']) && $adh['DateFin_Adh'] < $date) {
                $errors[] = "L'abonnement de cet adhérent est terminé à cette date.";
            }
        }

        // Une réservation annulée ne bloque rien : pas besoin de vérifier salle / places
        if ($statut === self::STATUT_ANNULEE) {
            return $errors;
        }

        // 3) Quota de cours de la formule (Essentiel : aucun, Performance : 8 par mois, Illimité : sans limite)
        $quota = TypeAbonnement::coursParMoisDe((int)$adh['Id_TypeAbo']);
        if ($quota !== null && self::compterDuMois($idAdh, $date, $id ?? 0) >= $quota) {
            $errors[] = $quota === 0
                ? "La formule de cet adhérent ne comprend pas de cours collectifs : il doit passer à une formule supérieure."
                : "Quota atteint : la formule de cet adhérent comprend $quota cours par mois.";
            return $errors;
        }

        if ((int)$salle['Id_EtatSalle'] !== self::SALLE_OUVERTE) {
            $errors[] = "Cette salle n'est pas ouverte.";
        }

        // 3) Comparaison avec les autres réservations du même jour (non annulées)
        // $id = réservation en cours de modification (ignorée dans la comparaison) ; 0 à la création
        $stmt = $pdo->prepare(
            'SELECT r.Heure_Res, r.Duree_Res, r.Id_Act, c.Id_Salle, p.Num_Adh, a.Nom_Act, 0 AS seul
             FROM reservation r
             LEFT JOIN creneau c ON c.Id_Res = r.Id_Res
             LEFT JOIN prevoit p ON p.Id_Res = r.Id_Res
             LEFT JOIN activite a ON a.Id_Act = r.Id_Act
             WHERE r.Date_Res = :d AND r.Id_StatutRes <> :annulee AND r.Id_Res <> :id
             UNION ALL
             SELECT c2.Heure_Cre, c2.Duree_Cre, c2.Id_Act, c2.Id_Salle, NULL, a2.Nom_Act, 1 AS seul
             FROM creneau c2
             JOIN activite a2 ON a2.Id_Act = c2.Id_Act
             WHERE c2.Id_Res IS NULL AND c2.Date_Cre = :d2'
        );
        $stmt->execute(['d' => $date, 'annulee' => self::STATUT_ANNULEE, 'id' => $id ?? 0, 'd2' => $date]);

        $debut     = self::heureEnMinutes($heure);
        $fin       = $debut + self::dureeEnMinutes($duree);
        $inscrits  = 0;      // personnes déjà inscrites au même cours (même salle, activité et heure)
        $salleOk   = true;
        $adhOk     = true;

        foreach ($stmt->fetchAll() as $autre) {
            $autreDebut = self::heureEnMinutes($autre['Heure_Res']);
            $autreFin   = $autreDebut + self::dureeEnMinutes((string)$autre['Duree_Res']);
            $chevauche  = $debut < $autreFin && $autreDebut < $fin;
            if (!$chevauche) {
                continue;
            }

            $memeCours = (int)$autre['Id_Salle'] === $idSalle && (int)$autre['Id_Act'] === $idAct && $autreDebut === $debut;
            if ($memeCours) {
                if (!(int)$autre['seul']) {   // un créneau créé seul n'a aucun inscrit
                    $inscrits++;
                }
            } elseif ((int)$autre['Id_Salle'] === $idSalle && $salleOk) {
                $errors[] = 'La salle est déjà occupée à ' . substr($autre['Heure_Res'], 0, 5) . ' par « ' . $autre['Nom_Act'] . ' ».';
                $salleOk = false;
            }

            if ((int)$autre['Num_Adh'] === $idAdh && $adhOk) {
                $errors[] = 'Cet adhérent a déjà une réservation sur ce créneau horaire.';
                $adhOk = false;
            }
        }

        $places = min((int)$capAct, (int)$salle['Capacite_Salle']);
        if ($inscrits >= $places) {
            $errors[] = "Ce cours est complet ($inscrits/$places).";
        }

        return $errors;
    }

    public static function fromForm(array $data, ?int $id = null): ?Reservation
    {
        if (self::errors($data, $id) !== []) {
            return null;
        }
        return new Reservation(
            $id, (int)$data['idAdh'], (int)$data['idAct'], (int)$data['idSalle'],
            trim($data['date']), trim($data['heure']), trim($data['duree']),
            $id === null ? self::STATUT_RESERVEE : (int)$data['idStatut']
        );
    }

    private static function fromRow(array $row): Reservation
    {
        return new Reservation(
            (int)$row['Id_Res'],
            (int)($row['Num_Adh'] ?? 0),
            (int)$row['Id_Act'],
            (int)($row['Id_Salle'] ?? 0),
            (string)$row['Date_Res'],
            substr((string)$row['Heure_Res'], 0, 5),
            (string)$row['Duree_Res'],
            (int)$row['Id_StatutRes'],
            [
                'adherent' => isset($row['Num_Adh']) ? trim($row['Prenom_Per'] . ' ' . $row['Nom_Per']) : '',
                'activite' => (string)($row['Nom_Act'] ?? ''),
                'salle'    => (string)($row['Nom_Salle'] ?? ''),
                'statut'   => (string)($row['Libelle_StatutRes'] ?? ''),
            ]
        );
    }
}
