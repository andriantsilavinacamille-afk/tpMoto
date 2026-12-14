<?php
namespace App\Models;

use PDO;

/** Authentification : les utilisateurs sont dans la table utilisateur. */
class UserModel
{
    public function __construct(private PDO $db) {}

    public function authenticate(string $login, string $password): bool
    {
        $st = $this->db->prepare('SELECT mot_de_passe FROM utilisateur WHERE login = ?');
        $st->execute([$login]);
        $hash = $st->fetchColumn();

        return $hash !== false && password_verify($password, $hash);
    }
}
