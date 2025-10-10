<?php

namespace App\Http;

class JWT
{
    private static string $secret;

    public static function init()
    {
        self::$secret =  getenv("JWT_SECRET");
        return self::$secret;
    }
    
    public static function generate(array $data = [], int $expirationSeconds = 3600)
    {   
        $data['initiate_at'] = time();

        $data['expire_at'] = time() + $expirationSeconds;
        $header = json_encode(['type' => 'JWT', 'alg' => 'HS256']);
        $payload = json_encode($data);

        $base64UrlHeader = self::base64url_encode($header);
        $base64UrlPayload = self::base64url_encode($payload);


        $signature = self::signature($base64UrlHeader, $base64UrlPayload);

        $jwt = $base64UrlHeader . "." . $base64UrlPayload . "." . $signature;
        return $jwt;
    }

    public static function verify(string $jwt)
    {
        $tokenPartials = explode(".", $jwt);
        if (count($tokenPartials) != 3)
            return false;

        [$header, $payload, $signature] = $tokenPartials;


        if (hash_equals($signature, self::signature($header, $payload)) === false)
            return false;

        $payloadData = self::base64url_decode($payload);
   
        if (isset($payloadData['expire_at']) && time() > $payloadData['expire_at']) {
            return false;
        }

        return $payloadData;
    }


    public static function signature(string $header, string $payload)
    {
        $secret = self::init();
        $signature = hash_hmac('sha256', $header . "." . $payload, $secret, true);
        return self::base64url_encode($signature);
    }

    public static function base64url_encode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    public static function base64url_decode($data)
    {
        $padding = (strlen($data) % 4);

        $padding !== 0 && $data .= str_repeat('=', 4 - $padding);

        $data = strtr($data, '-_', '+/');

        return json_decode(base64_decode($data), true);
    }
}
