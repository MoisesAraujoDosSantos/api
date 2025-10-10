<?php


namespace App\Http\Middleware;

use App\Http\JWT;
use App\Http\Request;
use App\Http\Response;
use App\Models\User;

class AdminMiddleware
{
    public static function handle($controller)
    {
        if($controller !== 'AdminController'){
            return;
        }
        $authorization = Request::authorization();

        $userFromJWT = JWT::verify($authorization);
        $admin = User::findAdmin($userFromJWT['id']);
        if($userFromJWT['is_admin'] === false || !$admin) {
            Response::json([
                'error' => true,
                'success' => false,
                'message' => 'Access denied. Admins only.'
            ],403);
            exit;
        }
        return;
    }
}
