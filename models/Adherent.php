<?php

/** Table `adherent` : une personne qui a une inscription à la salle. */
class Adherent extends Personne
{
    public const TABLE  = 'adherent';
    public const COL_ID = 'Num_Adh';   // = getIdPer() / getNumAdh()

    // Lignes de la table statut_adherent
    public const STATUT_ACTIF    = 1;
    public const STATUT_EXPIRE   = 2;
    public const STATUT_SUSPENDU = 3;

    // On ne peut pas payer plus de N mois d'avance : N est le paramètre « avance_max_mois » (3 par défaut, réglable par l'admin)
    public static function moisAvanceMax(): int
    {
        return Parametre::valeur('avance_max_mois');
    }

    private string $dateInsAdh;     // format MySQL AAAA-MM-JJ
    private string $dateFinAdh;     // idem, '' si pas de fin
    private int $idStatutAdh;
    private string $libelleStatutAdh;
    private int $idTypeAbo;         // NOT NULL en base
    private string $libelleTypeAbo;
    private string $codeInsee;      // code INSEE de la commune, '' si aucune
    private string $libelleCommune; // ex. "Brive-la-Gaillarde (19100)"
    private ?array $reservations = null; // collection de Reservation (chargée à la demande)

    public function __construct(
        ?int $numAdh = null,
        string $emailPer = '',
        string $telPer = '',
        string $nomPer = '',
        string $prenomPer = '',
        string $mdpPersonne = '',
        string $dateInsAdh = '',
        string $dateFinAdh = '',
        int $idStatutAdh = 0,
        string $libelleStatutAdh = '',
        int $idTypeAbo = 0,
        string $libelleTypeAbo = '',
        string $codeInsee = '',
        string $libelleCommune = ''
    ) {
        parent::__construct($numAdh, $emailPer, $telPer, $nomPer, $prenomPer, $mdpPersonne);
        $this->dateInsAdh       = $dateInsAdh;
        $this->dateFinAdh       = $dateFinAdh;
        $this->idStatutAdh      = $idStatutAdh;
        $this->libelleStatutAdh = $libelleStatutAdh;
        $this->idTypeAbo        = $idTypeAbo;
        $this->libelleTypeAbo   = $libelleTypeAbo;
        $this->codeInsee        = $codeInsee;
        $this->libelleCommune   = $libelleCommune;
    }

    public function getNumAdh(): ?int
    {
        return $this->idPer;
    }

    public function getDateInsAdh(): string
    {
        return $this->dateInsAdh;
    }

    public function setDateInsAdh(string $dateInsAdh): void
    {
        $this->dateInsAdh = $dateInsAdh;
    }

    public function getDateFinAdh(): string
    {
        return $this->dateFinAdh;
    }

    public function setDateFinAdh(string $dateFinAdh): void
    {
        $this->dateFinAdh = $dateFinAdh;
    }

    // Dates au format d'affichage JJ-MM-AAAA
    public function getDateInsAdhFr(): string
    {
        return self::sqlVersFr($this->dateInsAdh);
    }

    public function getDateFinAdhFr(): string
    {
        return self::sqlVersFr($this->dateFinAdh);
    }

    public function getIdStatutAdh(): int
    {
        return $this->idStatutAdh;
    }

    public function setIdStatutAdh(int $idStatutAdh): void
    {
        $this->idStatutAdh = $idStatutAdh;
    }

    public function getLibelleStatutAdh(): string
    {
        return $this->libelleStatutAdh;
    }

    public function getIdTypeAbo(): int
    {
        return $this->idTypeAbo;
    }

    public function setIdTypeAbo(int $idTypeAbo): void
    {
        $this->idTypeAbo = $idTypeAbo;
    }

    public function getLibelleTypeAbo(): string
    {
        return $this->libelleTypeAbo;
    }

    public function getCodeInsee(): string
    {
        return $this->codeInsee;
    }

    // ---- Collection : un adhérent possède une liste de réservations (relation N,N via `prevoit`) ----

    /** Ajoute une réservation à la collection de cet adhérent. */
    public function ajouterReservation(Reservation $reservation): void
    {
        $this->reservations ??= [];
        $this->reservations[] = $reservation;
    }

    /** @return Reservation[]  Chargées une seule fois, la première fois qu'on les demande. */
    public function getReservations(): array
    {
        if ($this->reservations === null) {
            $this->reservations = [];
            foreach (Reservation::getByAdherent((int)$this->getNumAdh()) as $reservation) {
                $this->ajouterReservation($reservation);
            }
        }

        return $this->reservations;
    }

    public function getNbReservations(): int
    {
        return count($this->getReservations());
    }

    public function getLibelleCommune(): string
    {
        return $this->libelleCommune;
    }

    // true si la date de fin d'abonnement est dépassée
    public function isExpire(): bool
    {
        return $this->dateFinAdh !== '' && $this->dateFinAdh < date('Y-m-d');
    }

    // ---- Abonnement : souscrire / renouveler (1 paiement = 1 mois de plus) ----

    /**
     * Date de fin d'abonnement après un nouveau paiement :
     * on repart de la fin actuelle si elle n'est pas dépassée (le mois s'ajoute), sinon d'aujourd'hui.
     */
    public function prochaineFin(): string
    {
        $aujourdhui = date('Y-m-d');
        $debut      = ($this->dateFinAdh > $aujourdhui) ? $this->dateFinAdh : $aujourdhui;

        // +1 mois "calendaire" : le 31 janvier + 1 mois = 28 février (et pas 3 mars)
        $d    = new DateTime($debut);
        $jour = (int)$d->format('j');
        $d->modify('first day of next month');
        $d->setDate((int)$d->format('Y'), (int)$d->format('n'), min($jour, (int)$d->format('t')));
        return $d->format('Y-m-d');
    }

    /** Raisons pour lesquelles ce paiement est refusé (tableau vide = paiement possible). */
    public function erreursSouscription(int $idTypeAbo): array
    {
        $errors = [];

        if (!TypeAbonnement::getById($idTypeAbo)) {
            $errors[] = 'Formule introuvable.';
        }
        if ($this->idStatutAdh === self::STATUT_SUSPENDU) {
            $errors[] = "Ce compte est suspendu : il faut passer à l'accueil.";
        }
        if ($this->prochaineFin() > date('Y-m-d', strtotime('+' . self::moisAvanceMax() . ' months'))) {
            $errors[] = "L'abonnement est déjà payé jusqu'au " . $this->getDateFinAdhFr() . " (" . self::moisAvanceMax() . " mois d'avance maximum).";
        }
        return $errors;
    }

    /**
     * Enregistre le paiement : nouvelle formule, abonnement actif, fin repoussée d'un mois.
     * À appeler seulement si erreursSouscription() est vide. Renvoie la nouvelle date de fin.
     */
    public function souscrire(int $idTypeAbo): string
    {
        $this->setIdTypeAbo($idTypeAbo);
        $this->setDateFinAdh($this->prochaineFin());
        $this->setIdStatutAdh(self::STATUT_ACTIF);

        $stmt = self::pdo()->prepare(
            'UPDATE adherent SET Id_TypeAbo = :type, DateFin_Adh = :fin, Id_StatutAdh = :statut WHERE Num_Adh = :id'
        );
        $stmt->bindValue('type', $this->idTypeAbo, PDO::PARAM_INT);
        $stmt->bindValue('fin', $this->dateFinAdh);
        $stmt->bindValue('statut', $this->idStatutAdh, PDO::PARAM_INT);
        $stmt->bindValue('id', (int)$this->idPer, PDO::PARAM_INT);
        $stmt->execute();

        return $this->dateFinAdh;
    }

    /** Passe en « Expiré » les adhérents actifs dont la date de fin est dépassée. Renvoie le nombre de lignes changées. */
    public static function expirerAbonnements(): int
    {
        $stmt = self::pdo()->prepare(
            'UPDATE adherent SET Id_StatutAdh = :expire WHERE Id_StatutAdh = :actif AND DateFin_Adh < :jour'
        );
        $stmt->bindValue('expire', self::STATUT_EXPIRE, PDO::PARAM_INT);
        $stmt->bindValue('actif', self::STATUT_ACTIF, PDO::PARAM_INT);
        $stmt->bindValue('jour', date('Y-m-d'));
        $stmt->execute();
        return $stmt->rowCount();
    }

    /** Jours restants avant la fin de l'abonnement (négatif si dépassé, null si pas de date de fin). */
    public function getJoursRestants(): ?int
    {
        if ($this->dateFinAdh === '') {
            return null;
        }
        return (int)(new DateTime(date('Y-m-d')))->diff(new DateTime($this->dateFinAdh))->format('%r%a');
    }

    // adherent porte directement Id_StatutAdh et Id_TypeAbo (plus de table personne)

    /** @return static[] */
    public static function getAll(): array
    {
        $stmt = self::pdo()->query(
            'SELECT a.Num_Adh, a.Email_Per, a.Tel_Per, a.Nom_Per, a.Prenom_Per, a.Login_Per, a.mdp_personne,
                       a.DateIns_Adh, a.DateFin_Adh, a.Id_StatutAdh, a.Id_TypeAbo, a.Code_Insee,
                       s.Libelle_StatutAdh, t.Libelle_TypeAbo, c.Nom_Com, c.CodePostal_Com
                FROM adherent a
                LEFT JOIN statut_adherent s ON s.Id_StatutAdh = a.Id_StatutAdh
                LEFT JOIN type_abonnement t ON t.Id_TypeAbo = a.Id_TypeAbo
                LEFT JOIN commune c ON c.Code_Insee = a.Code_Insee
                ORDER BY a.Num_Adh DESC'
        );
        return array_map(fn(array $row) => static::fromRow($row), $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public static function getById(int $id): ?static
    {
        $stmt = self::pdo()->prepare(
            'SELECT a.Num_Adh, a.Email_Per, a.Tel_Per, a.Nom_Per, a.Prenom_Per, a.Login_Per, a.mdp_personne,
                       a.DateIns_Adh, a.DateFin_Adh, a.Id_StatutAdh, a.Id_TypeAbo, a.Code_Insee,
                       s.Libelle_StatutAdh, t.Libelle_TypeAbo, c.Nom_Com, c.CodePostal_Com
                FROM adherent a
                LEFT JOIN statut_adherent s ON s.Id_StatutAdh = a.Id_StatutAdh
                LEFT JOIN type_abonnement t ON t.Id_TypeAbo = a.Id_TypeAbo
                LEFT JOIN commune c ON c.Code_Insee = a.Code_Insee
                WHERE a.Num_Adh = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? static::fromRow($row) : null;
    }

    public static function getByEmail(string $email): ?static
    {
        $stmt = self::pdo()->prepare(
            'SELECT a.Num_Adh, a.Email_Per, a.Tel_Per, a.Nom_Per, a.Prenom_Per, a.Login_Per, a.mdp_personne,
                       a.DateIns_Adh, a.DateFin_Adh, a.Id_StatutAdh, a.Id_TypeAbo, a.Code_Insee,
                       s.Libelle_StatutAdh, t.Libelle_TypeAbo, c.Nom_Com, c.CodePostal_Com
                FROM adherent a
                LEFT JOIN statut_adherent s ON s.Id_StatutAdh = a.Id_StatutAdh
                LEFT JOIN type_abonnement t ON t.Id_TypeAbo = a.Id_TypeAbo
                LEFT JOIN commune c ON c.Code_Insee = a.Code_Insee
                WHERE a.Email_Per = :email'
        );
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? static::fromRow($row) : null;
    }

    public static function getByLogin(string $login): ?static
    {
        $stmt = self::pdo()->prepare(
            'SELECT a.Num_Adh, a.Email_Per, a.Tel_Per, a.Nom_Per, a.Prenom_Per, a.Login_Per, a.mdp_personne,
                       a.DateIns_Adh, a.DateFin_Adh, a.Id_StatutAdh, a.Id_TypeAbo, a.Code_Insee,
                       s.Libelle_StatutAdh, t.Libelle_TypeAbo, c.Nom_Com, c.CodePostal_Com
                FROM adherent a
                LEFT JOIN statut_adherent s ON s.Id_StatutAdh = a.Id_StatutAdh
                LEFT JOIN type_abonnement t ON t.Id_TypeAbo = a.Id_TypeAbo
                LEFT JOIN commune c ON c.Code_Insee = a.Code_Insee
                WHERE a.Login_Per = :login'
        );
        $stmt->execute(['login' => mb_strtolower(trim($login))]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? static::fromRow($row) : null;
    }

    // Colonnes propres à adherent (les colonnes communes sont gérées par Personne)
    protected function champsSpecifiques(): array
    {
        return [
            'DateIns_Adh'  => $this->dateInsAdh,
            'DateFin_Adh'  => $this->dateFinAdh !== '' ? $this->dateFinAdh : null,
            'Id_StatutAdh' => $this->idStatutAdh,
            'Id_TypeAbo'   => $this->idTypeAbo,
            'Code_Insee'   => $this->codeInsee !== '' ? $this->codeInsee : null,
        ];
    }

    public static function getStatuts(): array
    {
        return self::pdo()
            ->query('SELECT Id_StatutAdh, Libelle_StatutAdh FROM statut_adherent ORDER BY Id_StatutAdh')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getTypesAbo(): array
    {
        return self::pdo()
            ->query('SELECT Id_TypeAbo, Libelle_TypeAbo FROM type_abonnement ORDER BY Libelle_TypeAbo')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Erreurs de validation du formulaire adhérent (champs communs + champs adhérent).
     * Champs attendus : nom, prenom, email, tel, mdp, dateIns, dateFin, idStatut, idTypeAbo,
     * commune (texte affiché) et codeInsee (champ caché rempli par l'autocomplétion).
     */
    public static function errors(array $data, ?int $id = null): array
    {
        $errors = parent::errors($data, $id);

        $dateInsTxt = trim($data['dateIns'] ?? '');
        $dateFinTxt = trim($data['dateFin'] ?? '');
        $dateIns    = self::frVersSql($dateInsTxt);
        $dateFin    = $dateFinTxt === '' ? '' : self::frVersSql($dateFinTxt);
        $idStatut   = (int)($data['idStatut'] ?? 0);
        $idTypeAbo  = (int)($data['idTypeAbo'] ?? 0);

        if ($dateIns === null) {
            $errors[] = "La date d'inscription est obligatoire (format JJ-MM-AAAA).";
        }
        if ($dateFin === null) {
            $errors[] = "La date de fin d'abonnement n'est pas valide (format JJ-MM-AAAA).";
        }
        if ($dateIns !== null && $dateFin !== null && $dateFin !== '' && $dateFin < $dateIns) {
            $errors[] = "La date de fin ne peut pas être avant la date d'inscription.";
        }

        if ($idStatut === 0) {
            $errors[] = 'Le statut est obligatoire.';
        } elseif (!in_array($idStatut, array_map('intval', array_column(self::getStatuts(), 'Id_StatutAdh')), true)) {
            $errors[] = "Ce statut n'existe pas.";
        }

        // Id_TypeAbo est NOT NULL dans la table adherent : le type est donc obligatoire
        if ($idTypeAbo === 0) {
            $errors[] = "Le type d'abonnement est obligatoire.";
        } elseif (!in_array($idTypeAbo, array_map('intval', array_column(self::getTypesAbo(), 'Id_TypeAbo')), true)) {
            $errors[] = "Ce type d'abonnement n'existe pas.";
        }


        // La commune est facultative, mais si on a tapé du texte il faut l'avoir choisie dans la liste
        $communeTxt = trim($data['commune'] ?? '');
        $codeInsee  = trim($data['codeInsee'] ?? '');

        if ($communeTxt !== '' && $codeInsee === '') {
            $errors[] = 'Choisis la commune dans la liste proposée.';
        } elseif ($codeInsee !== '' && !Commune::existe($codeInsee)) {
            $errors[] = "Cette commune n'existe pas.";
        }

        return $errors;
    }

    public static function fromForm(array $data, ?int $id = null): ?Adherent
    {
        if (self::errors($data, $id) !== []) {
            return null;
        }

        $dateFinTxt = trim($data['dateFin'] ?? '');

        return new Adherent(
            $id,
            ...self::champsPersonne($data, $id),
            ...[
                self::frVersSql(trim($data['dateIns'])),
                $dateFinTxt === '' ? '' : self::frVersSql($dateFinTxt),
                (int)$data['idStatut'],
                '',
                (int)$data['idTypeAbo'],
                '',
                trim($data['codeInsee'] ?? ''),
            ]
        );
    }

    // ---------- Profil modifiable par l'adhérent lui-même ----------
    // Seules ces colonnes sont modifiables depuis l'espace adhérent : nom, prénom, email, téléphone,
    // commune et identifiant. Le statut, l'abonnement et les dates restent réservés à l'équipe.

    /** Erreurs du formulaire « Mes informations » (tableau vide = valide). $id = l'adhérent connecté. */
    public static function erreursProfil(array $data, int $id): array
    {
        $data['mdp'] = '';                          // le mot de passe a son propre formulaire
        $errors = parent::errors($data, $id);        // nom, prénom, email (unique), téléphone

        $login = trim($data['login'] ?? '');
        if (!preg_match('/^[a-z0-9._-]{3,30}$/', $login)) {
            $errors[] = "L'identifiant doit faire 3 à 30 caractères : minuscules, chiffres, point, tiret ou underscore.";
        } elseif (static::loginPris($login, $id)) {
            $errors[] = 'Cet identifiant est déjà pris, choisis-en un autre.';
        }

        $communeTxt = trim($data['commune'] ?? '');
        $codeInsee  = trim($data['codeInsee'] ?? '');
        if ($communeTxt !== '' && $codeInsee === '') {
            $errors[] = 'Choisis la commune dans la liste proposée.';
        } elseif ($codeInsee !== '' && !Commune::existe($codeInsee)) {
            $errors[] = "Cette commune n'existe pas.";
        }

        return $errors;
    }

    /** Enregistre le profil : UPDATE limité aux colonnes personnelles (jamais statut, abonnement ni dates). */
    public static function modifierProfil(array $data, int $id): bool
    {
        $stmt = self::pdo()->prepare(
            'UPDATE adherent
             SET Nom_Per = :nom, Prenom_Per = :prenom, Email_Per = :email, Tel_Per = :tel,
                 Login_Per = :login, Code_Insee = :insee
             WHERE Num_Adh = :id'
        );
        $email = trim($data['email'] ?? '');
        $tel   = trim($data['tel'] ?? '');
        $insee = trim($data['codeInsee'] ?? '');
        return $stmt->execute([
            'nom'    => trim($data['nom']),
            'prenom' => trim($data['prenom']),
            'email'  => $email !== '' ? $email : null,
            'tel'    => $tel !== '' ? $tel : null,
            'login'  => trim($data['login']),
            'insee'  => $insee !== '' ? $insee : null,
            'id'     => $id,
        ]);
    }

    /** Erreurs du changement de mot de passe : l'ancien est exigé (au cas où quelqu'un utiliserait une session ouverte). */
    public function erreursMotDePasse(array $data): array
    {
        $errors  = [];
        $actuel  = (string)($data['mdp_actuel'] ?? '');
        $nouveau = (string)($data['mdp_nouveau'] ?? '');
        $confirm = (string)($data['mdp_confirm'] ?? '');

        if (!$this->verifierMotDePasse($actuel)) {
            $errors[] = 'Le mot de passe actuel est incorrect.';
        }
        if (mb_strlen($nouveau) < 8) {
            $errors[] = 'Le nouveau mot de passe doit faire au moins 8 caractères.';
        } elseif ($nouveau !== $confirm) {
            $errors[] = 'La confirmation ne correspond pas au nouveau mot de passe.';
        } elseif ($nouveau === $actuel) {
            $errors[] = "Le nouveau mot de passe doit être différent de l'ancien.";
        }
        return $errors;
    }

    public function changerMotDePasse(string $nouveau): bool
    {
        $stmt = self::pdo()->prepare('UPDATE adherent SET mdp_personne = :hash WHERE Num_Adh = :id');
        return $stmt->execute(['hash' => password_hash($nouveau, PASSWORD_DEFAULT), 'id' => $this->idPer]);
    }

    // "13-10-2026" (formulaire) => "2026-10-13" (MySQL), ou null si la date est invalide
    private static function frVersSql(string $date): ?string
    {
        $d = DateTime::createFromFormat('d-m-Y', $date);
        return ($d && $d->format('d-m-Y') === $date) ? $d->format('Y-m-d') : null;
    }

    // "2026-10-13" (MySQL) => "13-10-2026" (affichage), '' si vide
    public static function sqlVersFr(string $date): string
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d ? $d->format('d-m-Y') : '';
    }

    protected static function fromRow(array $row): Adherent
    {
        $p = new Adherent(
            (int)$row['Num_Adh'],
            $row['Email_Per'] ?? '',
            $row['Tel_Per'] ?? '',
            $row['Nom_Per'] ?? '',
            $row['Prenom_Per'] ?? '',
            $row['mdp_personne'] ?? '',
            $row['DateIns_Adh'] ?? '',
            $row['DateFin_Adh'] ?? '',
            (int)$row['Id_StatutAdh'],
            $row['Libelle_StatutAdh'] ?? '',
            (int)$row['Id_TypeAbo'],
            $row['Libelle_TypeAbo'] ?? '',
            $row['Code_Insee'] ?? '',
            isset($row['Nom_Com']) ? $row['Nom_Com'] . ' (' . $row['CodePostal_Com'] . ')' : ''
        );
        $p->setLoginPer((string)($row['Login_Per'] ?? ''));
        return $p;
    }

    /**
     * Autocomplétion : adhérents ACTIFS dont le nom, le prénom ou l'identifiant commence par $texte.
     * Même format que Commune::rechercher (id, libelle, detail).
     */
    public static function rechercher(string $texte, int $limite = 10): array
    {
        $texte = trim(preg_replace('/[%_\\\\]/', '', $texte)); // % et _ sont des jokers du LIKE : on les retire
        if ($texte === '') {
            return [];
        }

        $stmt = self::pdo()->prepare(
            'SELECT Num_Adh, Nom_Per, Prenom_Per, Login_Per
             FROM adherent
             WHERE Id_StatutAdh = :actif
               AND (Nom_Per LIKE :nom OR Prenom_Per LIKE :prenom OR Login_Per LIKE :login)
             ORDER BY Nom_Per, Prenom_Per
             LIMIT ' . $limite
        );
        $stmt->bindValue('actif', Reservation::STATUT_ADH_ACTIF, PDO::PARAM_INT);
        $stmt->bindValue('nom', $texte . '%');
        $stmt->bindValue('prenom', $texte . '%');
        $stmt->bindValue('login', $texte . '%');
        $stmt->execute();

        return array_map(fn(array $a) => [
            'id'      => (int)$a['Num_Adh'],
            'libelle' => $a['Prenom_Per'] . ' ' . $a['Nom_Per'],
            'detail'  => 'Adhérent n°' . $a['Num_Adh'] . ' · ' . $a['Login_Per'],
        ], $stmt->fetchAll());
    }
}
