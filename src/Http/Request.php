<?php

namespace App\Http;

class Request {

    public static function method(){
        return $_SERVER["REQUEST_METHOD"];

    }
    public static function body(){
        $json = json_decode(file_get_contents("php://input"),true) ?? [];
        $data = match (self::method()){
            'GET' => $_GET,
            'POST', 'PUT', 'DELETE' => $json
        };
        
        return $data;
    }
    public static function authorization(){
    
        $headers = array_change_key_case(getallheaders(), CASE_LOWER);
        
        if (isset($headers['authorization'])) {
            $authorizationPartials = explode(' ', $headers['authorization']);

            if (count($authorizationPartials) !== 2) {
                return ['error' => 'Please, provide a valid authorization header'];
            }

            return $authorizationPartials[1] ?? '';
        }

       
        // if (isset($_COOKIE['my-cookie2']) && !empty($_COOKIE['my-cookie2'])) {
        //     return $_COOKIE['my-cookie2'];
        // }
        // var_dump($_COOKIE['my-cookie2']);

        return ['error' => 'Sorry, no authorization header provided'];
    }
}
