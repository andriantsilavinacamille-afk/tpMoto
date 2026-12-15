<?php
namespace App\Models;

use PDO;

/** Accès à la table moto : tout le SQL est ici. */
class AffectationModel
{
    public function __construct(private PDO $db) {}

    public function insererAffectation($dateJour,$idMoto,$idLivreur): int
    {
        try {
            $st = $this->db->prepare("INSERT INTO affectation (date_jour,id_moto,id_livreur) VALUES (?,?,?)");
            $st->execute([$dateJour,$idMoto,$idLivreur]);
            $idAffectation = $this->db->lastInsertId();
            return $idAffectation;
        } catch (\Throwable $th) {
            //throw $th;
        }
        return 0;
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
