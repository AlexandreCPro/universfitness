<?php

// Droits (matrice en lecture seule) et paramètres modifiables (administrateur)
class ParametreController
{
    public static function read(): void
    {
        exigerRole(['admin']);
        view('parametre/index', ['parametres' => Parametre::getAll(), 'roles' => Droits::ROLES, 'matrice' => Droits::MATRICE]);
    }

    public static function update(): void
    {
        exigerRole(['admin']);

        $errors = Parametre::errors($_POST);
        if ($errors) {
            refuser($errors, '/parametre');
        }

        $param = Parametre::fromForm($_POST);
        $avant = Parametre::valeur($param->getCle());
        try {
            $param->update();
        } catch (PDOException $e) {
            refuser(['Impossible de modifier : ' . messageSql($e)], '/parametre');
        }

        flash('success', 'Paramètre « ' . $param->getLibelle() . ' » : ' . $avant . ' → ' . $param->getValeur() . ' ' . $param->getUnite() . '.');
        redirect('/parametre');
    }
}
