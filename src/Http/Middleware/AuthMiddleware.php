<?php

// verificar se o jwt é valido, deixando ou nao passar a requisição

namespace App\Http\Middleware;

use App\Http\JWT;
use App\Http\Response;
//depois ver como colocar o payload no request

class AuthMiddleware{
    private static array $actionsWithoutAuth = [
        'index',
        'login',
        'store'
    ];
    public static function handle (string $action)
    {
        if(!in_array($action,self::$actionsWithoutAuth)){
            $token = $_SERVER['HTTP_AUTHORIZATION'] ?? null;
            echo "deve fazer autenticação";

            if($token === null){
                Response::json([
                    'error' => true,
                    'success' => false,
                    'message' => 'Token not found'
                ],401);
                exit;
            }
            $token = str_replace('Bearer ','',$token);
            $userFromJWT = JWT::verify($token);
            if(!$userFromJWT){
                Response::json([
                    'error' => true,
                    'success' => false,
                    'message' => 'Token invalid or expired'
                ],401);
                exit;
            }
        
            
        }
        
        return;
    }
}