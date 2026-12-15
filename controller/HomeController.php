<?php

class HomeController
{
    public static function index(): void
    {   
        // Les formules viennent de la base : l'administrateur peut les modifier sans toucher au code
        $formules     = TypeAbonnement::getAll();
        $plusChoisie  = TypeAbonnement::getIdPlusChoisie($formules);

        include VIEWS . '/partials/header.php';
        include VIEWS . 'home.php';
    }
}
