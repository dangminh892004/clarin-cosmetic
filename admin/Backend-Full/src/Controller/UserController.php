<?php

namespace Src\Controller;

use Src\DAO\UserDAO;
use Src\Utils\JwtVerify;

class UserController
{
    public function __construct(private UserDAO $dao) {}

    public function getAll()
    {
        $user = JwtVerify::verify();

        if (!$user) {
            http_response_code(401);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 401,
                "message" => "Unauthorized. Invalid token."
            ]));
        }

        $user = json_decode($user, true);
        if ($user['role'] !== 0) {
            http_response_code(403);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 403,
                "message" => "Forbidden. Only admin can access this resource."
            ]));
        }
        echo $this->dao->getAll();
    }

    public function getById(int $id)
    {
        if (!is_numeric($id)) {
            http_response_code(400);
            echo setUnescapedAndPrettyJsonFlags([
                "code" => 400,
                "message" => "Invalid ID format"
            ]);
            return;
        }

        $user = JwtVerify::verify();

        if (!$user) {
            http_response_code(401);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 401,
                "message" => "Unauthorized. Invalid token."
            ]));
        }

        $user = json_decode($this->dao->getOne("id", $id), true);
        if ($user['id'] !== $id && $user['role'] !== 0) {
            http_response_code(403);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 403,
                "message" => "Forbidden. You can only access your own profile."
            ]));
        }

        echo setUnescapedAndPrettyJsonFlags($user);
    }

    public function create()
    {
        $data = (array) json_decode(file_get_contents("php://input"), true);

        $user = JwtVerify::verify();

        if (!$user) {
            http_response_code(401);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 401,
                "message" => "Unauthorized. Invalid token."
            ]));
        }

        $user = json_decode($user, true);
        if ($user['role'] !== 0) {
            http_response_code(403);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 403,
                "message" => "Forbidden. Only admin can do this action."
            ]));
        }

        $errors = $this->get_validation_errors($data);
        if (!empty($errors)) {
            http_response_code(422);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 422,
                "code_message" => "Unprocessable Entity",
                "message" => "Validation errors",
                "errors" => $errors
            ]));
        }

        $exists = $this->dao->getOne("email", $data['email']);
        $decode = json_decode($exists, true);

        // Die if user is existed, the code is not set or not 404
        if ($exists && (!isset($decode["code"]) || !$decode["code"] == 404)) {
            http_response_code(409);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 409,
                "message" => "User with this email already exists."
            ]));
        }

        $id = $this->dao->create($data);

        http_response_code(201);
        echo setUnescapedAndPrettyJsonFlags([
            "message" => "User created successfully.",
            "id" => $id
        ]);
    }

    public function patch(int $id)
    {
        if (!is_numeric($id)) {
            http_response_code(400);
            echo setUnescapedAndPrettyJsonFlags([
                "code" => 400,
                "message" => "Invalid ID format"
            ]);
            return;
        }

        $data = (array) json_decode(file_get_contents("php://input"), true);

        // Validate the input data
        $errors = $this->get_validation_errors($data);
        if (!empty($errors)) {
            http_response_code(422);
            echo setUnescapedAndPrettyJsonFlags([
                "code" => 422,
                "code_message" => "Unprocessable Entity",
                "message" => "Validation errors",
                "errors" => $errors
            ]);
            exit;
        }

        $user = json_decode($this->dao->getOne("id", $id), true);
        $userVerify = JwtVerify::verify();

        if (!$userVerify) {
            http_response_code(401);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 401,
                "message" => "Unauthorized. Invalid token."
            ]));
        }

        $userVerify = json_decode($userVerify, true);
        if ($userVerify['id'] !== $id && $userVerify['role'] !== 0) {
            // Check if the user is trying to update their own profile
            http_response_code(403);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 403,
                "message" => "Forbidden. You can only update your own profile."
            ]));
        }

        $rows = $this->dao->patch($user, $data);

        if ($rows == 0) {
            http_response_code(304);
            echo setUnescapedAndPrettyJsonFlags([
                "code" => 304,
                "message" => "No changes made to user with id $id."
            ]);
            return;
        }

        http_response_code(201);

        $responseMessage = isset($data['password']) && count($data) === 1
            ? "Password updated successfully."
            : "User with id $id updated successfully.";

        echo setUnescapedAndPrettyJsonFlags([
            "message" => $responseMessage,
            "rows" => $rows
        ]);
    }

    public function delete(int $id)
    {
        if (!is_numeric($id)) {
            http_response_code(400);
            echo setUnescapedAndPrettyJsonFlags([
                "code" => 400,
                "message" => "Invalid ID format"
            ]);
            return;
        }

        $user = JwtVerify::verify();

        if (!$user) {
            http_response_code(401);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 401,
                "message" => "Unauthorized. Invalid token."
            ]));
        }

        $user = json_decode($user, true);
        if ($user['role'] !== 0) {
            http_response_code(403);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 403,
                "message" => "Forbidden. Only admin can do this action."
            ]));
        }

        $rows = $this->dao->delete($id);
        if ($rows == 0) {
            echo setUnescapedAndPrettyJsonFlags([
                "code" => 404,
                "message" => "The user with id $id not found."
            ]);
            http_response_code(404);
            return;
        }

        http_response_code(200);
        echo setUnescapedAndPrettyJsonFlags([
            "message" => "The user with id $id deleted successfully.",
            "rows" => $rows
        ]);
    }

    public function oldPasswordConfirmation()
    {
        $data = (array) json_decode(file_get_contents("php://input"), true);

        $verify = $this->dao->oldPasswordConfirmation($data);

        if (!$verify) {
            http_response_code(409);
            exit(setUnescapedAndPrettyJsonFlags([
                "message" => "Old password do not match. Please try again."
            ]));
        }

        http_response_code(200);
        echo setUnescapedAndPrettyJsonFlags([
            "message" => "Password confirmed successfully."
        ]);
    }

    private function get_validation_errors(array $data): array
    {
        $errors = [];

        // if (empty($data['id'])) {
        //     $errors[] = "ID is required.";
        // }

        // if (empty($data['dob'])) {
        //     $errors[] = "Date of Birth is required.";
        // } else
        if (array_key_exists("dob", $data)) {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['dob'])) {
                $errors[] = "Invalid date format. Use YYYY-MM-DD.";
            }
        }

        if (array_key_exists("dob", $data)) {
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Invalid email format.";
            }
        }

        // if (empty($data['phone'])) {
        //     $errors[] = "Phone number is required.";
        // } else
        if (array_key_exists("phone", $data)) {
            $regexPhone = "/^\d{10,15}$/"; // Phone number must be 10-15 digits

            // Adjust the regex pattern according to your requirements
            if (!preg_match($regexPhone, $data['phone'])) {
                $errors[] = "Invalid phone number format.";
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Validate only for POST requests
            if (empty($data['name'])) {
                $errors[] = "Name is required.";
            }

            if (empty($data['email'])) {
                $errors[] = "Email is required.";
            }

            if (empty($data['password'])) {
                $errors[] = "Password is required.";
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === "PATCH") {
            if (count($data) === 1 && array_key_exists("password", $data) && empty($data['password'])) {
                $errors[] = "Password is required.";
            }
        }

        return $errors;
    }
}
