<?php
namespace App\Controllers;

use Flight;

class PageController
{
    //fonction pour afficher le formulaire
    public function formulaire(): void {
        $db = Flight::db();

        $motos   = $db->query("SELECT id, immatriculation, versement_minimum FROM moto ORDER BY immatriculation")->fetchAll();
        $livreurs = $db->query("SELECT id, nom FROM livreur ORDER BY nom")->fetchAll();
        $depots  = $db->query("SELECT id, nom FROM depot ORDER BY nom")->fetchAll();
        $zones   = $db->query("SELECT id, nom FROM zone_livraison ORDER BY nom")->fetchAll();

        Flight::render('formulaire', [
            'motos'    => $motos,
            'livreurs' => $livreurs,
            'depots'   => $depots,
            'zones'    => $zones,
        ]);
    }
}
