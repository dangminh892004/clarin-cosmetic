<?php

namespace Src\Utils;

require 'vendor/autoload.php';

use Dotenv\Dotenv;
use Firebase\JWT\ExpiredException;
use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;
use Firebase\JWT\SignatureInvalidException;
use RuntimeException;
use Exception;
use Src\Utils\ErrorHandler;

$dotenv = new DotEnv(dirname(__DIR__, 2));
$dotenv->load();

class JwtHandler
{
    private static $encr_algos = ["HS256", "HS384", "HS512", "RS256", "RS384", "RS512", "ES256", "ES384", "none"];

    private static function getSecretKey(): string
    {
        if (!isset($_ENV['JWT_SECRET_KEY'])) {
            throw new RuntimeException("JWT_SECRET_KEY missing in .env");
        }
        return $_ENV['JWT_SECRET_KEY'];
    }

    public static function generate_token(array $user, $expire_time = 3600)
    {
        $issuedAt = time();
        $expirationTime = $issuedAt + $expire_time; // jwt valid for 1 hour from the issued time

        $payload = [
            'iss' => $_SERVER['HTTP_HOST'], // Issuer of the token
            'sub' => $user["id"], // Subject of the token
            // 'aud' => $_SERVER['HTTP_HOST'], // Audience of the token
            'iat' => $issuedAt,
            'exp' => $expirationTime,
            "name" => $user["name"],
            "email" => $user["email"],
            "role" => $user["role"]
        ];

        return JWT::encode($payload, self::getSecretKey(), self::$encr_algos[0]);
    }

    public static function validate_token($token)
    {
        try {
            $decoded = JWT::decode($token, new Key(self::getSecretKey(), self::$encr_algos[0]));

            // if (
            //     // $decode->email &&
            //     isset($decoded->email) &&
            //     !empty($decoded->email)
            // ) {
            //     return $decoded->email;
            // } else {
            //     return null;
            // }
            return isset($decoded->sub, $decoded->email) && !empty($decoded->email)
                ? [
                    "id" => $decoded->sub,
                    "email" => $decoded->email,
                    "name" => $decoded->name,
                    "role" => $decoded->role
                ] : null;
        }
        // catch (SignatureInvalidException $e) {
        //     $handler = new ErrorHandler();
        //     $handler->setLogPath("jwt-error.log");
        //     $handler->handle_exception($e);
        // } catch (ExpiredException $e) {
        //     $handler = new ErrorHandler();
        //     $handler->setLogPath("jwt-error.log");
        //     $handler->handle_exception($e);
        // } 
        catch (Exception $e) {
            http_response_code(500);
            $handler = new ErrorHandler();
            $handler->setLogPath("jwt-error.log");
            $handler->handle_exception($e);
        }
    }
}
