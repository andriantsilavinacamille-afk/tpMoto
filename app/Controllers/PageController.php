<?php
namespace App\Controllers;

use Flight;
use App\Models\MotoModel;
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
                $st = $db->prepare("INSERT INTO affectation (date_jour,id_moto,id_livreur) VALUES (?,?,?)");
                $st->execute([$dateJour,$idMoto,$idLivreur]);
                $idAffectation = $db->lastInsertId();
                $st = $db->prepare("INSERT INTO tournee
                    (id_affectation, id_depot, id_zone, date_heure_debut, date_heure_fin, recette, carburant)
                 VALUES (?, ?, ?, ?, ?, ?, ?)");
                $st->execute([$idAffectation,$idDepot,$idZone,$debut,$fin,$recette,$carburant]);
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
            try {
                $st = $db->prepare("INSERT INTO panne (id_moto,date_debut,date_fin) values (?,?,?)");
                $st->execute([$id,$debut,$fin]);
                Flight::redirect('/infoMoto?message=' . urlencode('inserer avec succes') . '&id=' . $id);
            } catch (\Throwable $th) {
                
            }
        }
    }

    public function showPanne(): void
    {
        $db = Flight::db();
        try {
            $requette = "SELECT m.immatriculation,DATE_FORMAT(p.date_debut, '%Y-%m') AS mois,ROUND(SUM(DATEDIFF(p.date_fin, p.date_debut) + 1) / 25 * 100, 2) AS taux_panne_pct FROM panne p JOIN moto m ON m.id = p.id_moto GROUP BY m.id, m.immatriculation, mois";
            $panne = $db->query($requette);
            Flight::render('listePanne',['lesPanne'=>$panne]);
            return;
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
