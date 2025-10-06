<?php

namespace App\Controllers;

use App\Http\Request;
use App\Http\Response;
use App\Services\UserService;

class UserController
{

    public function store(Request $request, Response $response)
    {
        $body = $request::body();

        $userService = UserService::create($body);
        
        if (isset($userService['error'])) {
            return $response::json([
                'store error' => true,
                'success' => false,
                'message' => $userService
            ], 400);
        }
        $response::json([
            'error' => false,
            'success' => true,
            'data' => $userService
        ], 201);
    }

    public function login(Request $request, Response $response)
    {
        $body = $request::body();

        $userService = UserService::auth($body);
        

        if (isset($userService['error']) || $userService === null) {
            return $response::json([
                'error' => true,
                'success' => false,
                'message' => $userService ?? "jwt invalido"
            ], 400);
        }
        

        // enviar o cookie com o jwt
        // setcookie(
        //     'my-cookie2',
        //     $userService,
        //     [

        //         'expires' => strtotime('+1 day'),
        //         'path' => '/',
        //         'domain' => '',
        //         'secure' => false,
        //         'httponly' => true,
        //         'samesite' => 'Lax'
        //     ]
        // );
        //olhar por que o jwt esta errado, naverdade ta certo mas nao ta em base64
        $response::json([
            'error' => false,
            'success' => true,
            'jwt' => $userService //cookie
        ], 200);

        return;
    }
    public function fetch(Request $request, Response $response)
    {
        //pegar a info do jwt pelo cookie

        $authorization = $request::authorization();

        $userService = UserService::fetch($authorization);

        if (isset($userService['unauthorized'])) {

            return $response::json([
                'error' => true,
                'success' => false,
                'message' => $userService['unauthorized']
            ], 401);
        }

        if (isset($userService['error'])) {
            return $response::json([
                'error' => true,
                'success' => false,
                'message' => $userService['error']
            ], 400);
        }

        $safeUserInfo = array_filter($userService, function ($key) {
            return $key !== 'password';
        }, ARRAY_FILTER_USE_KEY);

        $response::json([
            'error' => false,
            'success' => true,
            'jwt' => $safeUserInfo
        ], 200);
        return;
    }

    public function update(Request $request, Response $response)
    {

        $authorization = $request::authorization();

        $body = $request::body();

        $userService = UserService::update($authorization, $body);

        if (isset($userService['error'])) {

            return $response::json([
                'error' => true,
                'success' => false,
                'message' => $userService['error']
            ], 400);
        }
        $response::json([
            'error' => false,
            'success' => true,
            'message' => $userService
        ], 200);
        return;
    }
    public function remove(Request $request, Response $response)
    {
        //pensar em como pegar o id do jwt

        $authorization = $request::authorization();

        $userService = UserService::delete($authorization /*,id do jwt */);

        if (isset($userService['error'])) {
            return $response::json([
                'error' => true,
                'success' => false,
                'message' => $userService['error']
            ], 400);
        }
        $response::json([
            'error' => false,
            'success' => true,
            'message' => $userService
        ], 200);
        return;
    }
}
