<?php

/**
 * Espace de l'adhérent (rôle "adherent") : accueil, planning, réservations, activités, abonnement.
 * Tout passe par la session : l'adhérent ne peut agir que sur SON compte, jamais sur celui d'un autre.
 */
class EspaceController
{
    private const JOURS_PLANNING = 14;   // le planning montre les 14 prochains jours

    // Pages où l'on peut revenir après une action (liste blanche : on ne redirige jamais vers une adresse reçue telle quelle)
    private const RETOURS = [
        'accueil'      => '/espace/adherent',
        'planning'     => '/espace/planning',
        'reservations' => '/espace/reservations',
    ];

    // ---------- Aides communes ----------

    /** L'adhérent connecté (ses statuts sont mis à jour avant de s'en servir). */
    private static function adherentConnecte(): Adherent
    {
        exigerRole(['adherent']);
        Adherent::expirerAbonnements();

        $adh = Adherent::getById((int)utilisateur()['id']);
        if ($adh === null) {
            flash('error', 'Compte introuvable.');
            redirect('/connexion');
        }
        return $adh;
    }

    /** Formule, quota de cours et raison éventuelle qui empêche de réserver. */
    private static function infosAbonnement(Adherent $adh): array
    {
        $formule   = TypeAbonnement::getById($adh->getIdTypeAbo());
        $quota     = $formule ? $formule->getCoursParMois() : null;   // null = illimité
        $coursMois = Reservation::compterDuMois((int)$adh->getNumAdh(), date('Y-m-d'));

        $blocage = '';
        if ($adh->getIdStatutAdh() !== Adherent::STATUT_ACTIF) {
            $blocage = "Ton abonnement n'est pas actif : renouvelle-le pour pouvoir réserver.";
        } elseif ($quota === 0) {
            $blocage = "Ta formule ne comprend pas de cours collectifs : passe à une formule supérieure pour réserver.";
        }

        return compact('formule', 'quota', 'coursMois', 'blocage');
    }

    /** Cours des prochains jours qui ont déjà au moins un inscrit (un cours vide n'existe plus). */
    private static function coursAVenir(int $idAct = 0): array
    {
        $limite = date('Y-m-d', strtotime('+' . self::JOURS_PLANNING . ' days'));
        $cours  = [];
        foreach (Creneau::getPlanning(date('Y-m-d')) as $c) {
            $c['Heure_Res'] = substr($c['Heure_Res'], 0, 5);
            if ($c['inscrits'] < 1 || $c['Date_Res'] > $limite) {
                continue;
            }
            if (strtotime($c['Date_Res'] . ' ' . $c['Heure_Res']) < time()) {
                continue;
            }
            if ($idAct > 0 && (int)$c['Id_Act'] !== $idAct) {
                continue;
            }
            $cours[] = $c;
        }
        return $cours;
    }

    /** Réservations à venir de l'adhérent, la plus proche d'abord. */
    private static function reservationsAVenir(Adherent $adh): array
    {
        $aVenir = array_filter($adh->getReservations(), fn(Reservation $r) => $r->estAVenir());
        usort($aVenir, fn(Reservation $a, Reservation $b) => $a->getDebut() <=> $b->getDebut());
        return $aVenir;
    }

    private static function retour(): string
    {
        return self::RETOURS[$_POST['retour'] ?? ''] ?? self::RETOURS['accueil'];
    }

    // ---------- Pages ----------

    public static function adherent(): void
    {
        $adh    = self::adherentConnecte();
        $aVenir = self::reservationsAVenir($adh);
        view('espace/adherent', [
            'adh'     => $adh,
            'prochain' => $aVenir[0] ?? null,
            'aVenir'  => array_slice($aVenir, 0, 3),
            'nbAVenir' => count($aVenir),
        ] + self::infosAbonnement($adh));
    }

    public static function planning(): void
    {
        $adh   = self::adherentConnecte();
        $idAct = (int)($_GET['activite'] ?? 0);

        // Cours déjà réservés par l'adhérent : on pourra afficher "Réservé" au lieu du bouton
        $reserves = [];
        foreach (self::reservationsAVenir($adh) as $r) {
            $reserves[$r->getDate() . '|' . $r->getHeure() . '|' . $r->getIdSalle() . '|' . $r->getIdAct()] = $r->getId();
        }

        view('espace/planning', [
            'adh'       => $adh,
            'cours'     => self::coursAVenir($idAct),
            'reserves'  => $reserves,
            'idAct'     => $idAct,
            'activites' => Activite::getAll(),
            'salles'    => array_filter(Salle::getAll(), fn(Salle $s) => $s->getIdEtat() === Reservation::SALLE_OUVERTE),
            'durees'    => Reservation::DUREES,
        ] + self::infosAbonnement($adh));
    }

    public static function reservations(): void
    {
        $adh    = self::adherentConnecte();
        $aVenir = self::reservationsAVenir($adh);
        $passees = array_filter($adh->getReservations(), fn(Reservation $r) => !$r->estAVenir());   // déjà triées : récentes d'abord
        view('espace/reservations', compact('adh', 'aVenir', 'passees'));
    }

    public static function activites(): void
    {
        $adh = self::adherentConnecte();

        // Prochain cours de chaque activité (les cours sont déjà triés par date)
        $prochains = [];
        foreach (self::coursAVenir() as $c) {
            $prochains[(int)$c['Id_Act']] ??= $c;
        }
        view('espace/activites', [
            'activites' => Activite::getAll(),
            'prochains' => $prochains,
        ]);
    }

    public static function abonnement(): void
    {
        $adh = self::adherentConnecte();
        view('espace/abonnement', ['adh' => $adh] + self::infosAbonnement($adh));
    }

    // ---------- Actions (POST) ----------

    /** Réserver un cours : l'adhérent vient de la session, jamais du formulaire. */
    public static function reserver(): void
    {
        $adh = self::adherentConnecte();

        $data = [
            'idAdh'   => (int)$adh->getNumAdh(),
            'idAct'   => $_POST['idAct']   ?? '',
            'idSalle' => $_POST['idSalle'] ?? '',
            'date'    => $_POST['date']    ?? '',
            'heure'   => $_POST['heure']   ?? '',
            'duree'   => $_POST['duree']   ?? '',
        ];

        $errors = Reservation::errors($data);
        if ($errors) {
            refuser($errors, self::retour());
        }

        try {
            Reservation::fromForm($data)->insert();
        } catch (PDOException $e) {
            refuser(["Impossible de réserver : " . messageSql($e)], self::retour());
        }

        flash('success', 'C\'est réservé ! Tu retrouves ce cours dans « Mes réservations ».');
        redirect(self::retour());
    }

    /** Annuler : seulement SA réservation, et seulement tant que le cours n'a pas commencé. */
    public static function annuler(): void
    {
        $adh = self::adherentConnecte();
        $res = Reservation::getById((int)($_POST['id'] ?? 0));

        if ($res === null || $res->getIdAdh() !== (int)$adh->getNumAdh()) {
            flash('error', 'Réservation introuvable.');
            redirect(self::retour());
        }
        if (!$res->estAVenir()) {
            flash('error', 'Ce cours est déjà commencé ou déjà annulé : impossible de l\'annuler.');
            redirect(self::retour());
        }

        $res->annuler();
        flash('success', 'Réservation annulée.');
        redirect(self::retour());
    }
}
