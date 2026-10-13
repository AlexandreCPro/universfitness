<?php

include "Database.php";
{
    return new PDO (
        'mysql:host=localhost;dbname=univers_fitness;charset=utf8mb4',
        'root',
        '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}