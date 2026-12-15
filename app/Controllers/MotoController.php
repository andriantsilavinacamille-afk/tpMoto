<?php
namespace App\Controllers;

use App\Models\MotoModel;
use Flight;

class MotoController
{
    public function index(): void {
        $q = trim((String) Flight::request()->query->q);
        $date = trim((String) Flight::request()->query->date);
        $model = new MotoModel(Flight::db());
        if ($date !== '') {
            $moto = $model->findDisponibles($date);
        } else {
            $moto = $q === '' ? $model->findAll() : $model->findByImmatriculation($q);
        }
        Flight::render('liste', ['motos' => $moto, 'date' => $date]);
    }

}
