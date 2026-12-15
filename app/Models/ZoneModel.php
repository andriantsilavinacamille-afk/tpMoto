<?php
namespace App\Models;

use PDO;

/** Accès à la table moto : tout le SQL est ici. */
class ZoneModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM zone_livraison')->fetchAll();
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
