<?php

class HomeController
{
    public static function index(): void
    {   
        include VIEWS . '/partials/header.php';
        include VIEWS . 'home.php';
    }
}
