<?php
namespace App\Models;

use PDO;

/** Accès à la table moto : tout le SQL est ici. */
class MotoModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM moto ORDER BY immatriculation')->fetchAll();
    }
    
    public function findByImmatriculation($condition):array
    {
        $st = $this->db->prepare('SELECT * FROM moto WHERE immatriculation = ?');
        $st->execute([$condition]);
        return $st->fetchAll();
    }
}
