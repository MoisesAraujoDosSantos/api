<?php

namespace App\Controllers;

use AdminService;
use App\Http\Response;

class AdminController
{
    public static function listUsers()
    {
        $users = AdminService::listAllUsers();

        $safeUserInfo = array_filter($users, function ($key) {
            return $key !== 'password';
        }, ARRAY_FILTER_USE_KEY);

        Response::json([
            'error' => false,
            'success' => true,
            'user_info' => $safeUserInfo
        ], 200);
        return;
    }
}
