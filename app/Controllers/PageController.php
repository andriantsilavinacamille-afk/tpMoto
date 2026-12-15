<?php
namespace App\Controllers;

use App\Models\AffectationModel;
use App\Models\DepotModel;
use App\Models\LivreurModel;
use App\Models\MotoModel;
use App\Models\PanneModel;
use App\Models\TourneeModel;
use App\Models\ZoneModel;
use Flight;

class PageController
{
    //fonction pour afficher le formulaire
    public function formulaire(): void {
        $db = Flight::db();

        $motosModel   = new MotoModel($db);
        $motos = $motosModel->findAll();
        $livreursModel = new LivreurModel($db);
        $livreurs = $livreursModel->findAll();
        $depotsModel  = new DepotModel($db);
        $depots= $depotsModel->findAll();
        $zonesModel   = new ZoneModel($db);
        $zones = $zonesModel->findAll();

        Flight::render('formulaire', [
            'motos'    => $motos,
            'livreurs' => $livreurs,
            'depots'   => $depots,
            'zones'    => $zones,
        ]);
    }

    public function insertTournee(): void
    {
        $db = Flight::db();
        $data = Flight::request()->data;
        $dateJour  = $data->date_jour ?? '';
        $idMoto    = (int) ($data->id_moto ?? 0);
        $idLivreur = (int) ($data->id_livreur ?? 0);
        $idDepot   = (int) ($data->id_depot ?? 0);
        $idZone    = (int) ($data->id_zone ?? 0);
        $recette   = (float) ($data->recette ?? 0);
        $carburant = (float) ($data->carburant ?? 0);
        $debut     = $data->dateDebut ?? '';
        $fin     = $data->dateFin ?? '';

        $erreur = null;
        if (!$idMoto || !$idLivreur || !$idDepot || !$idZone || $dateJour === '' || $debut === '' || $fin === '') {
            $erreur = "Tous les champs sont obligatoires.";
        } elseif (strtotime($fin) <= strtotime($debut)) {
            $erreur = "La date de fin doit être après la date de début.";
        }
        if($erreur === null){
            try {
                $affectation = new AffectationModel($db);
                $idAffec = $affectation->insererAffectation($dateJour,$idMoto,$idLivreur);
                $tournee = new TourneeModel($db);
                $tournee->insererTournee($idAffec,$idDepot,$idZone,$debut,$fin,$recette,$carburant);
                Flight::redirect('/formulaire');
            } catch (\Throwable $th) {
                //throw $th;
            }
        }
    }

    public function showInfo(): void
    {
        $id = Flight::request()->query->id;
        $message = Flight::request()->query->message ?? null;
        $model = new MotoModel(Flight::db());
        $moto = $model->findById($id);
        Flight::render('info',['motos' => $moto,'message' => $message]);
    }

    public function insertPanne(): void 
    {
        $db = Flight::db();
        $data = Flight::request()->data;
        $id =(int) $data->idMoto ?? 0;
        $debut = $data->date_debut ?? '';
        $fin = $data->date_fin ?? '';

        $erreur = null;
        if (!$id || $debut === '' || $fin === '') {
            $erreur = "Tous les champs sont obligatoires.";
        } elseif (strtotime($fin) <= strtotime($debut)) {
            $erreur = "La date de fin doit être après la date de début.";
        }
        if($erreur === null){
            $panne = new PanneModel($db);
            $panne->insererPanne($id,$debut,$fin);
            Flight::redirect('/infoMoto?message=' . urlencode('inserer avec succes') . '&id=' . $id);
        }
    }

    public function showPanne(): void
    {
        $db = Flight::db();
        $objPanne = new PanneModel($db);
        $panne = $objPanne->get();
        Flight::render('listePanne',['lesPanne'=>$panne]);
    }
}
