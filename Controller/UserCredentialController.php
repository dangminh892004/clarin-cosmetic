<?php

namespace Src\Controller;

use Firebase\JWT\JWT;
use Src\DAO\UserDAO;
use Src\Utils\JwtHandler;

require_once dirname(__DIR__) . "/Utils/functions.php";

class UserCredentialController
{
    public function __construct(private UserDAO $dao) {}

    // This function is used to process requests to a specific resource (e.g., /api/users/1)
    public function login($criteria = "login")
    {
        $data = (array) json_decode(file_get_contents("php://input"), true);

        // Check if the request body contains only email and password
        if (!hasOnlyEmailAndPassword((object) $data)) {
            http_response_code(403);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 403,
                "message" => "Invalid request body. Only email and password are allowed."
            ]));
        }

        // Validate the input data
        $errors = $this->get_validation_errors($data, $criteria);
        if (!empty($errors)) {
            http_response_code(422);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 422,
                "message" => "Validation errors",
                "errors" => $errors
            ]));
        }

        $email = $data['email'] ?? null;
        $password = $data['password'] ?? null;
        $remember_me = $data['remember_me'] ?? null;

        $rows = $this->dao->login($email, $password);

        if ($rows) {
            $user = json_decode($rows, true);

            if ($user["status"] === 0) {
                http_response_code(403);
                echo setUnescapedAndPrettyJsonFlags([
                    "code" => 403,
                    "message" => "Your account has been deactivated. Please contact the administrator."
                ]);
                return "";
            } else if ($user["status"] === 2) {
                http_response_code(403);
                echo setUnescapedAndPrettyJsonFlags([
                    "code" => 403,
                    "message" => "Your account has not been resolved yet. Please contact the administrator."
                ]);
                return "";
            }

            // Check if the user is logged in

            http_response_code(200);
            $user = json_decode($rows, true);

            echo setUnescapedAndPrettyJsonFlags([
                "message" => "Logged in successfully.",
                "role" => $user["role"]
            ]);

            return "";
        }
    }

    public function register($criteria = "register")
    {
        $data = (array) json_decode(file_get_contents("php://input"), true);

        // Validate the input data
        $errors = $this->get_validation_errors($data, $criteria);
        if (!empty($errors)) {
            http_response_code(422);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 422,
                "message" => "Validation errors",
                "errors" => $errors
            ]));
        }

        $name = $data['name'] ?? null;
        $dob = $data['dob'] ?? "";
        $email = $data['email'];
        $phone = $data['phone'];
        $gender = $data['gender'] ?? 0;
        $password = $data['password'];

        $user = [
            "name" => $name,
            "dob" => $dob,
            "email" => $email,
            "phone" => $phone,
            "gender" => $gender,
            "password" => $password,
        ];

        $userExists = json_decode($this->dao->getOne("email", $email), true);

        // If user already exists, return an error
        if ($userExists && (!isset($userExists["code"]) || !$userExists["code"] == 404)) {
            http_response_code(409);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 409,
                "message" => "User with this email already exists."
            ]));
        }

        // Create the user
        $id = $this->dao->create($user);
        if (!$id) {
            http_response_code(500);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 500,
                "message" => "Failed to register user. Please try again later."
            ]));
        }

        http_response_code(200);
        echo setUnescapedAndPrettyJsonFlags([
            "message" => "Registered successfully. Please login before using the system.",
        ]);

        return "";
    }

    public function forgotPassword() {}

    private function get_validation_errors(array $data, string $criteria): array
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($data['email'])) {
                $errors[] = "Email is required.";
            }

            if (empty($data['password'])) {
                $errors[] = "Password is required.";
            } else if (isset($data['password']) && strlen($data['password']) < 8) {
                $errors[] = "Password must be at least 8 characters long.";
            }
            // if (isset($data['password']) && !preg_match('/[A-Z]/', $data['password'])) {
            //     $errors[] = "Password must contain at least one uppercase letter.";
            // }

            // if ($criteria === "login") {

            // } else 
            if ($criteria === "register") {
                if (empty($data["name"])) {
                    $errors[] = "Full name is required.";
                }
                if (empty($data["phone"])) {
                    $errors[] = "Phone number is required.";
                } else if (!preg_match('/^\d{10,15}$/', $data["phone"])) {
                    $errors[] = "Phone number must be between 10 and 15 digits.";
                }
                if (empty($data['password_confirm'])) {
                    $errors[] = "Password confirmation is required.";
                } else if ($data['password'] !== $data['password_confirm']) {
                    $errors[] = "Password and password confirmation do not match.";
                }
            }
        }

        return $errors;
    }
}
