<?php

class ConnexionController
{
    public static function index(): void
    {
        include VIEWS . '/partials/header.php';
        include VIEWS . 'connexion.php';
    }
}
