<?php

/** Avantages (table offre) d'une formule d'abonnement. Gérés depuis la page « Modifier la formule ». */
class OffreController
{
    public static function create(): void
    {
        exigerRole(['admin']);

        $idType = (int)($_POST['idTypeAbo'] ?? 0);
        $errors = Offre::errors($_POST);
        if ($errors) {
            refuser($errors, '/abonnement/edit?id=' . $idType);
        }

        // Num_Admin = l'administrateur connecté (numéro lu dans la session)
        $offre = new Offre(null, trim($_POST['libelle']), $idType, (int)utilisateur()['id']);
        try {
            $offre->insert();
        } catch (PDOException $e) {
            refuser(["Impossible d'ajouter l'avantage : " . messageSql($e)], '/abonnement/edit?id=' . $idType);
        }

        flash('success', 'Avantage ajouté.');
        redirect('/abonnement/edit?id=' . $idType);
    }

    public static function delete(): void
    {
        exigerRole(['admin']);

        $offre = Offre::getById((int)($_POST['id'] ?? 0));
        if (!$offre) {
            flash('error', 'Avantage introuvable.');
            redirect('/abonnement');
        }

        $offre->delete();
        flash('success', 'Avantage supprimé.');
        redirect('/abonnement/edit?id=' . $offre->getIdTypeAbo());
    }
}
