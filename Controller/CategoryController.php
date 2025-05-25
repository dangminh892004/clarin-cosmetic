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

    public function filterAndSortData(array $data, string $searchTerm, string $sortBy, string $sortOrder): array
    {
        // Filter data based on search term
        if (!empty($searchTerm)) {
            $data = array_filter(
                $data,
                fn($item) =>    
                stripos($item['id'], $searchTerm) !== false ||
                    stripos($item['name'], $searchTerm) !== false ||
                    stripos($item['status'] === 0 ? "Inactive" : "Active", $searchTerm) !== false
            );
        }

        // Sort data based on sortBy and sortOrder
        usort($data, function ($a, $b) use ($sortBy, $sortOrder) {
            if ($sortOrder === 'asc') {
                return $a[$sortBy] <=> $b[$sortBy];
            } else {
                return $b[$sortBy] <=> $a[$sortBy];
            }
        });

        return array_values($data);
    }

    private function get_validation_errors(array $data): array
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PATCH') { // Validate only for POST and PATCH requests
            if (empty($data['name'])) {
                $errors[] = "Category name is required.";
            }
        }

        return $errors;
    }
}
