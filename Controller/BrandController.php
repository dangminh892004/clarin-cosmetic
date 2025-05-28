<?php

namespace Src\Controller;

use Src\DAO\BrandDAO;
use Src\Utils\JwtVerify;

class BrandController
{
    public function __construct(private BrandDAO $dao) {}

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

        echo $this->dao->create($data);
    }

    public function patch($id)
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

        echo $this->dao->patch($id, $data);
    }

    public function delete($id)
    {
        echo $this->dao->delete($id);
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
                $errors[] = "Brand name is required.";
            }
        }

        return $errors;
    }
}
