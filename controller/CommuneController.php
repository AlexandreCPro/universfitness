<?php

class CommuneController
{
    public static function recherche(): void
    {
        exigerRole(['admin', 'employe', 'adherent']); // l'adhérent choisit sa commune dans son profil
        header('Content-Type: application/json; charset=utf-8');

        $recherche = trim($_GET['q'] ?? '');

        if (mb_strlen($recherche) < 3) {
            echo json_encode([]);
            return;
        }

        echo json_encode(Commune::rechercher($recherche), JSON_UNESCAPED_UNICODE);
    }
}
