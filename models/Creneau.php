<?php

/**
 * Table `creneau` : un créneau = une activité, dans une salle, à une date et une heure.
 *
 * Deux sortes de lignes dans la table :
 *  - créneau LIÉ à une réservation (Id_Res rempli) : sa date et son heure sont celles de la réservation ;
 *  - créneau créé SEUL par l'employé (Id_Res NULL) : il porte lui-même Date_Cre, Heure_Cre, Duree_Cre. Personne n'est inscrit
 *    au départ ; les adhérents s'y inscrivent ensuite en réservant le même cours (même salle, activité, date et heure).
 * Le planning regroupe les deux : un cours = une ligne, avec le nombre d'inscrits.
 */
class Creneau
{
    use AccesBdd;

    private ?int $id;
    private int $idSalle;
    private int $idAct;
    private string $date;    // AAAA-MM-JJ
    private string $heure;   // HH:MM
    private string $duree;   // "1 h", "45 min"...

    public function __construct(?int $id = null, int $idSalle = 0, int $idAct = 0, string $date = '', string $heure = '', string $duree = '')
    {
        $this->id      = $id;
        $this->idSalle = $idSalle;
        $this->idAct   = $idAct;
        $this->date    = $date;
        $this->heure   = $heure;
        $this->duree   = $duree;
    }

    public function getId(): ?int { return $this->id; }
    public function getIdSalle(): int { return $this->idSalle; }
    public function getIdAct(): int { return $this->idAct; }
    public function getDate(): string { return $this->date; }
    public function getHeure(): string { return $this->heure; }
    public function getDuree(): string { return $this->duree; }

    public function setIdSalle(int $idSalle): void { $this->idSalle = $idSalle; }
    public function setIdAct(int $idAct): void { $this->idAct = $idAct; }
    public function setDate(string $date): void { $this->date = $date; }
    public function setHeure(string $heure): void { $this->heure = $heure; }
    public function setDuree(string $duree): void { $this->duree = $duree; }

    // ---- Lecture ----

    /** Un créneau créé seul (Id_Res NULL) ; null si l'id n'existe pas ou si le créneau est lié à une réservation. */
    public static function getById(int $id): ?Creneau
    {
        $stmt = self::pdo()->prepare(
            'SELECT Id_Cre, Id_Salle, Id_Act, Date_Cre, Heure_Cre, Duree_Cre
             FROM creneau WHERE Id_Cre = :id AND Id_Res IS NULL'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? new Creneau(
            (int)$row['Id_Cre'], (int)$row['Id_Salle'], (int)$row['Id_Act'],
            (string)$row['Date_Cre'], substr((string)$row['Heure_Cre'], 0, 5), (string)$row['Duree_Cre']
        ) : null;
    }

    /**
     * Créneaux à partir d'une date, avec le nombre d'inscrits (réservations non annulées).
     * @return array[]  chaque ligne : Date_Res, Heure_Res, Duree_Res, Id_Salle, Nom_Salle, Id_Act, Nom_Act, places, inscrits,
     *                  Id_Cre (id du créneau créé seul, sinon 0 : sert au bouton Supprimer)
     */
    public static function getPlanning(string $depuis, int $idSalle = 0): array
    {
        $pdo = self::pdo();

        // 1) Les cours qui ont au moins une réservation (regroupées)
        $stmt = $pdo->prepare(
            'SELECT r.Date_Res, r.Heure_Res, r.Duree_Res, s.Id_Salle, s.Nom_Salle, s.Capacite_Salle, a.Id_Act, a.Nom_Act, a.Capacite_Act,
                    SUM(CASE WHEN p.Num_Adh IS NOT NULL AND r.Id_StatutRes <> :annulee THEN 1 ELSE 0 END) AS inscrits
             FROM creneau c
             JOIN reservation r ON r.Id_Res = c.Id_Res
             JOIN salle s ON s.Id_Salle = c.Id_Salle
             JOIN activite a ON a.Id_Act = c.Id_Act
             LEFT JOIN prevoit p ON p.Id_Res = r.Id_Res
             WHERE r.Date_Res >= :depuis AND (:salle = 0 OR s.Id_Salle = :salle2)
             GROUP BY r.Date_Res, r.Heure_Res, r.Duree_Res, s.Id_Salle, s.Nom_Salle, s.Capacite_Salle, a.Id_Act, a.Nom_Act, a.Capacite_Act
             ORDER BY r.Date_Res, r.Heure_Res, s.Nom_Salle'
        );
        $stmt->bindValue('annulee', Reservation::STATUT_ANNULEE, PDO::PARAM_INT);
        $stmt->bindValue('depuis', $depuis);
        $stmt->bindValue('salle', $idSalle, PDO::PARAM_INT);   // PARAM_INT : comparaison "= 0" fiable
        $stmt->bindValue('salle2', $idSalle, PDO::PARAM_INT);
        $stmt->execute();

        $planning = [];
        foreach ($stmt->fetchAll() as $l) {
            $l['Id_Cre']   = 0;
            $l['places']   = min((int)$l['Capacite_Act'], (int)$l['Capacite_Salle']);
            $l['inscrits'] = (int)$l['inscrits'];
            $planning[self::cle($l['Date_Res'], $l['Heure_Res'], (int)$l['Id_Salle'], (int)$l['Id_Act'])] = $l;
        }

        // 2) Les créneaux créés seuls par l'employé : ils s'ajoutent, ou se fondent dans le cours déjà réservé
        $stmt = $pdo->prepare(
            'SELECT c.Id_Cre, c.Date_Cre AS Date_Res, c.Heure_Cre AS Heure_Res, c.Duree_Cre AS Duree_Res,
                    s.Id_Salle, s.Nom_Salle, s.Capacite_Salle, a.Id_Act, a.Nom_Act, a.Capacite_Act
             FROM creneau c
             JOIN salle s ON s.Id_Salle = c.Id_Salle
             JOIN activite a ON a.Id_Act = c.Id_Act
             WHERE c.Id_Res IS NULL AND c.Date_Cre >= :depuis AND (:salle = 0 OR s.Id_Salle = :salle2)'
        );
        $stmt->bindValue('depuis', $depuis);
        $stmt->bindValue('salle', $idSalle, PDO::PARAM_INT);
        $stmt->bindValue('salle2', $idSalle, PDO::PARAM_INT);
        $stmt->execute();

        foreach ($stmt->fetchAll() as $l) {
            $cle = self::cle($l['Date_Res'], $l['Heure_Res'], (int)$l['Id_Salle'], (int)$l['Id_Act']);
            if (isset($planning[$cle])) {
                $planning[$cle]['Id_Cre'] = (int)$l['Id_Cre'];
                continue;
            }
            $l['Id_Cre']   = (int)$l['Id_Cre'];
            $l['places']   = min((int)$l['Capacite_Act'], (int)$l['Capacite_Salle']);
            $l['inscrits'] = 0;
            $planning[$cle] = $l;
        }

        $lignes = array_values($planning);
        usort($lignes, fn($a, $b) => [$a['Date_Res'], substr($a['Heure_Res'], 0, 5), $a['Nom_Salle']] <=> [$b['Date_Res'], substr($b['Heure_Res'], 0, 5), $b['Nom_Salle']]);
        return $lignes;
    }

    // Identifie un cours : même date, même heure, même salle, même activité
    private static function cle(string $date, string $heure, int $idSalle, int $idAct): string
    {
        return $date . '|' . substr($heure, 0, 5) . '|' . $idSalle . '|' . $idAct;
    }

    /** Personnes inscrites (réservations non annulées) au cours de ce créneau. */
    public function getNbInscrits(): int
    {
        $stmt = self::pdo()->prepare(
            'SELECT COUNT(*)
             FROM reservation r
             JOIN creneau c ON c.Id_Res = r.Id_Res
             JOIN prevoit p ON p.Id_Res = r.Id_Res
             WHERE c.Id_Salle = :salle AND c.Id_Act = :act AND r.Date_Res = :d
               AND SUBSTR(r.Heure_Res, 1, 5) = :h AND r.Id_StatutRes <> :annulee'
        );
        $stmt->execute(['salle' => $this->idSalle, 'act' => $this->idAct, 'd' => $this->date, 'h' => $this->heure, 'annulee' => Reservation::STATUT_ANNULEE]);
        return (int)$stmt->fetchColumn();
    }

    // ---- Écriture ----

    public function insert(): bool
    {
        $stmt = self::pdo()->prepare(
            'INSERT INTO creneau (Id_Salle, Id_Act, Id_Res, Date_Cre, Heure_Cre, Duree_Cre)
             VALUES (:salle, :act, NULL, :d, :h, :duree)'
        );
        $ok = $stmt->execute(['salle' => $this->idSalle, 'act' => $this->idAct, 'd' => $this->date, 'h' => $this->heure, 'duree' => $this->duree]);
        $this->id = (int)self::pdo()->lastInsertId();
        return $ok;
    }

    public function delete(): bool
    {
        $stmt = self::pdo()->prepare('DELETE FROM creneau WHERE Id_Cre = :id AND Id_Res IS NULL');
        return $stmt->execute(['id' => $this->id]);
    }

    // ---- Validation ----

    /** Messages d'erreur en français (tableau vide = valide). Champs du formulaire : idAct, idSalle, date, heure, duree. */
    public static function errors(array $data): array
    {
        $errors  = [];
        $pdo     = self::pdo();
        $idAct   = (int)($data['idAct'] ?? 0);
        $idSalle = (int)($data['idSalle'] ?? 0);
        $date    = trim((string)($data['date'] ?? ''));
        $heure   = trim((string)($data['heure'] ?? ''));
        $duree   = trim((string)($data['duree'] ?? ''));

        $stmt = $pdo->prepare('SELECT a.Duree_Act, a.Id_Salle, s.Nom_Salle FROM activite a LEFT JOIN salle s ON s.Id_Salle = a.Id_Salle WHERE a.Id_Act = :id');
        $stmt->execute(['id' => $idAct]);
        $act = $stmt->fetch();
        if (!$act) {
            $errors[] = 'Choisis une activité.';
        }

        $stmt = $pdo->prepare('SELECT Id_EtatSalle FROM salle WHERE Id_Salle = :id');
        $stmt->execute(['id' => $idSalle]);
        $salle = $stmt->fetch();
        if (!$salle) {
            $errors[] = 'Choisis une salle.';
        } elseif ((int)$salle['Id_EtatSalle'] !== Reservation::SALLE_OUVERTE) {
            $errors[] = "Cette salle n'est pas ouverte.";
        }

        if (!Reservation::dateValide($date)) {
            $errors[] = "La date n'est pas valide.";
        } elseif ($date < date('Y-m-d')) {
            $errors[] = 'Impossible de créer un créneau dans le passé.';
        }
        if (!Reservation::heureValide($heure)) {
            $errors[] = "L'heure n'est pas valide.";
        }
        if (!in_array($duree, Reservation::DUREES, true)) {
            $errors[] = 'Choisis une durée dans la liste.';
        }

        // Règles de l'activité (mêmes que pour une réservation)
        if ($act && $act['Duree_Act'] !== null && $duree !== $act['Duree_Act']) {
            $errors[] = 'Cette activité dure ' . $act['Duree_Act'] . ' (durée imposée).';
        }
        if ($act && $act['Id_Salle'] !== null && $idSalle !== (int)$act['Id_Salle']) {
            $errors[] = 'Cette activité a lieu en « ' . $act['Nom_Salle'] . ' » (salle imposée).';
        }
        if ($errors) {
            return $errors;
        }

        // La salle doit être libre : on compare avec les réservations non annulées et les autres créneaux du jour
        $stmt = $pdo->prepare(
            'SELECT r.Heure_Res AS heure, r.Duree_Res AS duree, r.Id_Act, c.Id_Salle, a.Nom_Act
             FROM reservation r
             JOIN creneau c ON c.Id_Res = r.Id_Res
             JOIN activite a ON a.Id_Act = r.Id_Act
             WHERE r.Date_Res = :d AND r.Id_StatutRes <> :annulee
             UNION ALL
             SELECT c2.Heure_Cre, c2.Duree_Cre, c2.Id_Act, c2.Id_Salle, a2.Nom_Act
             FROM creneau c2
             JOIN activite a2 ON a2.Id_Act = c2.Id_Act
             WHERE c2.Id_Res IS NULL AND c2.Date_Cre = :d2'
        );
        $stmt->execute(['d' => $date, 'annulee' => Reservation::STATUT_ANNULEE, 'd2' => $date]);

        $debut = Reservation::heureEnMinutes($heure);
        $fin   = $debut + Reservation::dureeEnMinutes($duree);
        foreach ($stmt->fetchAll() as $autre) {
            if ((int)$autre['Id_Salle'] !== $idSalle) {
                continue;
            }
            $autreDebut = Reservation::heureEnMinutes($autre['heure']);
            $autreFin   = $autreDebut + Reservation::dureeEnMinutes((string)$autre['duree']);
            if (!($debut < $autreFin && $autreDebut < $fin)) {
                continue;
            }
            $errors[] = ((int)$autre['Id_Act'] === $idAct && $autreDebut === $debut)
                ? 'Ce cours existe déjà dans le planning.'
                : 'La salle est déjà occupée à ' . substr($autre['heure'], 0, 5) . ' par « ' . $autre['Nom_Act'] . ' ».';
            break;
        }
        return $errors;
    }

    public static function fromForm(array $data): Creneau
    {
        return new Creneau(null, (int)$data['idSalle'], (int)$data['idAct'], trim($data['date']), trim($data['heure']), trim($data['duree']));
    }
}
