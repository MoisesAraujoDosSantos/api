<?php

namespace App\Models;

class Database
{

    public static function connection()
    {
        $connectionString = getenv("DB_DSN");
        $username = getenv("DB_USERNAME");
        $password = getenv("DB_PASSWORD");
        $pdo = new \Pdo($connectionString, $username, $password);

        return $pdo;
    }
}
