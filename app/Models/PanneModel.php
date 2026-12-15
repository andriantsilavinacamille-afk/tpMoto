<?php
namespace App\Models;

use PDO;

/** Accès à la table moto : tout le SQL est ici. */
class PanneModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM panne')->fetchAll();
    }
    
    public function insererPanne($id,$debut,$fin): void
    {
        try {
            $st = $this->db->prepare("INSERT INTO panne (id_moto,date_debut,date_fin) values (?,?,?)");
            $st->execute([$id,$debut,$fin]);
        } catch (\Throwable $th) {
            
        }
    }

    public function get():?array
    {
        try {
            $requette = "SELECT m.immatriculation,DATE_FORMAT(p.date_debut, '%Y-%m') AS mois,ROUND(SUM(DATEDIFF(p.date_fin, p.date_debut) + 1) / 25 * 100, 2) AS taux_panne_pct FROM panne p JOIN moto m ON m.id = p.id_moto GROUP BY m.id, m.immatriculation, mois";
            $panne = $this->db->query($requette)->fetchAll();
            // Flight::render('listePanne',['lesPanne'=>$panne]);
            return $panne ;
        } catch (\Throwable $th) {
            //throw $th;
            return null;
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
