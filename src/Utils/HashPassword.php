<?php

namespace App\Utils;

class HashPassword {

    public static function createHash(string $password)
    {
        return password_hash($password, PASSWORD_ARGON2ID, [
            'memory_cost' => 1 << 16, // posso mudar depois
            'time_cost' => 4,
            'threads' => 2
        ]);
    }

    public static function verifyHash(string $password, string $hashPassword)
    {
        return password_verify($password, $hashPassword);
    }
}