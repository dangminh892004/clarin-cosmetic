<?php

namespace Src\Controller;

use Src\DAO\CategoryDAO;
use Src\Utils\JwtVerify;

require_once dirname(__DIR__) . "/Utils/functions.php";

class CategoryController
{
    public function __construct(private CategoryDAO $dao) {}

    public function getAll()
    {
        echo $this->dao->getAll();
    }

    public function getAllActive()
    {
        echo $this->dao->getAllActive();
    }

    public function getById($id)
    {
        echo $this->dao->getOne("id", $id);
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
                "message" => "Forbidden. Only admin can access this resource."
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

        $exists = $this->dao->getOne("name", $data['name']);
        $decode = json_decode($exists, true);

        // Die if user is existed, the code is not set or not 404
        if ($exists && (!isset($decode["code"]) || !$decode["code"] == 404)) {
            http_response_code(409);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 409,
                "message" => "This category is already exists."
            ]));
        }

        $id = $this->dao->create($data);

        http_response_code(201);
        echo setUnescapedAndPrettyJsonFlags([
            "message" => "Category created successfully.",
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

        $category = json_decode($this->dao->getOne("id", $id), true);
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
            // Check if the user is trying to update their own profile
            http_response_code(403);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 403,
                "message" => "Forbidden. Only admin can do this action."
            ]));
        }

        $rows = $this->dao->patch($category, $data);

        if ($rows == 0) {
            http_response_code(304);
            echo setUnescapedAndPrettyJsonFlags([
                "code" => 304,
                "message" => "No changes made to category with id $id."
            ]);
            return;
        }

        http_response_code(201);
        echo setUnescapedAndPrettyJsonFlags([
            "message" => "Category updated successfully."
        ]);
    }

    public function delete($id)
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

        $rows = $this->dao->delete($id);
        if ($rows == 0) {
            echo setUnescapedAndPrettyJsonFlags([
                "code" => 404,
                "message" => "The category with id $id not found."
            ]);
            http_response_code(404);
            return;
        }

        http_response_code(200);
        echo setUnescapedAndPrettyJsonFlags([
            "message" => "The category with id $id deleted successfully.",
            "rows" => $rows
        ]);
    }

    private function get_validation_errors(array $data): array
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Validate only for POST requests
            if (empty($data['name'])) {
                $errors[] = "Name is required.";
            }
        }

        return $errors;
    }
}
