<?php
namespace App\Controllers;

use App\Models\MotoModel;
use Flight;

class MotoController
{
    public function index(): void
    {
        $q = trim((String) Flight::request()->query->q);
        $model = new MotoModel(Flight::db());
        $moto = model->findAll()
        Flight::render('liste', ['motos' => $moto]);
    }
}
