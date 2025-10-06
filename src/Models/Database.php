<?php

namespace App\Models;

class Database {

    public static function connection()
    {
        $pdo = new \Pdo("pgsql:host=localhost;port=5432;dbname=anime_database","postgres","@postgres");

        return $pdo;
    }
}