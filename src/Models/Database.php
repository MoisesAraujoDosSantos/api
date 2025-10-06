<?php

namespace App\Models;

class Database {

    public function connection()
    {
        $pdo = new \Pdo('conexao');

        return $pdo;
    }
}