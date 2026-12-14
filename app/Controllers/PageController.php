<?php
namespace App\Controllers;

use Flight;

class PageController
{
    //fonction pour afficher le formulaire
    public function formulaire(): void {
        Flight::render('formulaire');   
    }

}
