<?php

namespace App\Controllers;

use App\Services\AdminService;
use App\Http\Response;

class AdminController
{
    public static function listUsers()
    {
        $users = AdminService::listAllUsers();
        
        $safeUserInfo = array_map(function($user) {
            unset($user['hash_password']);
            return $user;
        }, $users);

        Response::json([
            'error' => false,
            'success' => true,
            'user_info' => $safeUserInfo
        ], 200);
        return;
    }
}
