<?php

namespace Src\Utils;

use Exception;
use Firebase\JWT\BeforeValidException;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\SignatureInvalidException;
use Src\Utils\ErrorHandler;
use Src\Utils\JwtHandler;

class JwtVerify
{
    public static function verify(): ?string
    {
        $token = self::getBearerToken();

        if (!$token) {
            http_response_code(401);
            echo setUnescapedAndPrettyJsonFlags(["message" => "Missing Authorization Token"]);
            exit;
        }

        try {
            $user = JwtHandler::validate_token($token);
            if (!$user) {
                throw new Exception("Invalid token.");
            }

            return setUnescapedAndPrettyJsonFlags($user); // Authenticated → trả về thông tin cần thiết của người dùng
        }
        // Catch các lỗi liên quan đến JWT
        catch (ExpiredException $e) {
            http_response_code(401);
            return setUnescapedAndPrettyJsonFlags(["message" => "Token expired."]);
        } catch (SignatureInvalidException $e) {
            http_response_code(401);
            return setUnescapedAndPrettyJsonFlags(["message" => "Invalid signature."]);
        } catch (BeforeValidException $e) {
            http_response_code(401);
            return setUnescapedAndPrettyJsonFlags(["message" => "The token is not valid yet."]);
        } catch (Exception $e) {
            http_response_code(401);
            $handler = new ErrorHandler();
            $handler->setLogPath("jwt-error.log");
            $handler->handle_exception($e);
            exit;
        }
    }

    private static function getBearerToken(): ?string
    {
        $headers = [];

        // Try apache_request_headers if available
        if (function_exists('apache_request_headers')) {
            $headers = apache_request_headers(); // Apache/Nginx
        } elseif (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $headers['Authorization'] = $_SERVER['HTTP_AUTHORIZATION'];
        }

        if (isset($headers['Authorization']) && preg_match('/Bearer\s(\S+)/', $headers['Authorization'], $matches)) {
            return $matches[1]; // JWT token here
        }

        return null;
    }
}
