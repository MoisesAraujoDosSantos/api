<?php

namespace App\Services;

use App\Models\User;

class AdminService
{
    public static function listAllUsers()
    {
        $user = User::findAll();

        return $user;
    }
}
