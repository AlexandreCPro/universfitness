<?php

// Espaces des employés et des adhérents : pour l'instant de simples pages d'accueil,
// à compléter dans les prochaines étapes du projet.
class EspaceController
{
    public static function employe(): void
    {
        exigerRole(['employe']);
        view('espace/employe');
    }

    public static function adherent(): void
    {
        exigerRole(['adherent']);
        view('espace/adherent');
    }
}
