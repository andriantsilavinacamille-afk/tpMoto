<?php
namespace App\Controllers;

use App\Models\MotoModel;
use Flight;

class MotoController
{
    public function index(): void {
        $q = trim((String) Flight::request()->query->q);
        $model = new MotoModel(Flight::db());
        $moto = $q === '' ? $model->findAll() : $model->findByImmatriculation($q);
        Flight::render('liste', ['motos' => $moto]);
    }

    //fonction pour afficher le formulaire
    public function formulaire(): void {
        Flight::render('formulaire');   
        
    }

}
