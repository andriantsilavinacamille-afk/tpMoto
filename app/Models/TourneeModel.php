<?php
namespace App\Models;

use PDO;

/** Accès à la table moto : tout le SQL est ici. */
class TourneeModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM tournee')->fetchAll();
    }
    
     public function insererTournee($idAffectation,$idDepot,$idZone,$debut,$fin,$recette,$carburant): void
    {
        try {
            $st = $this->db->prepare("INSERT INTO tournee
                    (id_affectation, id_depot, id_zone, date_heure_debut, date_heure_fin, recette, carburant)
                 VALUES (?, ?, ?, ?, ?, ?, ?)");
            $st->execute([$idAffectation,$idDepot,$idZone,$debut,$fin,$recette,$carburant]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    // public function findById($id): ?array
    // {
    //     $st = $this->db->prepare('SELECT * FROM moto WHERE id = ?');
    //     $st->execute([$id]);
    //     $moto = $st->fetch();
    //     return $moto ?:null;
    // }

    // public function findByImmatriculation($condition):array
    // {
    //     $st = $this->db->prepare('SELECT * FROM moto WHERE immatriculation = ?');
    //     $st->execute([$condition]);
    //     return $st->fetchAll();
    // }

    // public function findDisponibles($date):array
    // {
    //     $st = $this->db->prepare('SELECT * FROM moto m WHERE NOT EXISTS (SELECT 1 FROM panne p WHERE p.id_moto = m.id AND ? BETWEEN p.date_debut AND p.date_fin) ORDER BY m.immatriculation');
    //     $st->execute([$date]);
    //     return $st->fetchAll();
    // }

}
