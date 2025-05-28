<?php

namespace Src\Controller;

use Src\DAO\ProductDAO;
use Src\Utils\JwtVerify;

class ProductController
{
    public function __construct(private ProductDAO $dao) {}

    public function getAll()
    {
        echo $this->dao->getAll();
    }

    public function getAllActive()
    {
        echo $this->dao->getAllActive();
    }

    public function getTopSelling()
    {
        echo $this->dao->getTopSelling();
    }

    public function getById($id)
    {
        echo $this->dao->getOne("id", $id);
    }

    public function getByCategory(int $categoryId)
    {
        if (!isset($categoryId)) {
            http_response_code(400);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 400,
                "message" => "Bad Request. Category ID is required."
            ]));
        }

        if (!is_numeric($categoryId)) {
            http_response_code(400);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 400,
                "message" => "Bad Request. Category ID must be a number."
            ]));
        }

        if ($categoryId < 0) {
            http_response_code(400);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 400,
                "message" => "Bad Request. Category ID must be a positive number."
            ]));
        }

        echo $this->dao->getByCategory($categoryId);
    }

    public function getByBrand(int $brandId)
    {
        if (!isset($brandId)) {
            http_response_code(400);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 400,
                "message" => "Bad Request. Brand ID is required."
            ]));
        }

        if (!is_numeric($brandId)) {
            http_response_code(400);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 400,
                "message" => "Bad Request. Brand ID must be a number."
            ]));
        }

        if ($brandId < 0) {
            http_response_code(400);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 400,
                "message" => "Bad Request. Brand ID must be a positive number."
            ]));
        }

        echo $this->dao->getByBrand($brandId);
    }


    // Chưa xử lý được trường hợp product đã tồn tại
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

        $id = $this->dao->create($data);

        http_response_code(201);
        echo setUnescapedAndPrettyJsonFlags([
            "message" => "Product created successfully.",
            "id" => $id
        ]);
    }

    public function update($pid)
    {
        if (!is_numeric($pid)) {
            http_response_code(400);
            echo setUnescapedAndPrettyJsonFlags([
                "code" => 400,
                "message" => "Invalid ID format"
            ]);
            return;
        }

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

        $product = json_decode($this->dao->getOne("id", $pid), true);

        $rows = $this->dao->patch($product, $data);

        if ($rows == 0) {
            http_response_code(304);
            echo setUnescapedAndPrettyJsonFlags([
                "code" => 304,
                "message" => "No changes made to product with id $pid."
            ]);
            return;
        }

        http_response_code(201);
        echo setUnescapedAndPrettyJsonFlags([
            "message" => "Product updated successfully."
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

        $rows = $this->dao->delete($id);
        if ($rows == 0) {
            echo setUnescapedAndPrettyJsonFlags([
                "code" => 404,
                "message" => "The product with id $id is not found."
            ]);
            http_response_code(404);
            return;
        }

        http_response_code(200);
        echo setUnescapedAndPrettyJsonFlags([
            "message" => "The product with id $id is deleted successfully.",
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
                    stripos($item['category'], $searchTerm) !== false ||
                    stripos($item['brand'], $searchTerm) !== false ||
                    stripos($item['price'], $searchTerm) !== false ||
                    stripos($item['stock_quantity'], $searchTerm) !== false ||
                    stripos($item['sold'], $searchTerm) !== false ||
                    stripos($item['create_at'], $searchTerm) !== false ||
                    stripos($item['update_at'], $searchTerm) !== false ||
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

    public function get_validation_errors(array $data): array
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Validate only for POST requests
            if (empty($data['name'])) {
                $errors[] = "Name is required.";
            }

            if (empty($data['price'])) {
                $errors[] = "Price is required.";
            } elseif (!is_numeric($data['price'])) {
                $errors[] = "Price must be a number.";
            }

            // if (empty($data['category'])) {
            //     $errors[] = "Category is required.";
            // }

            if (empty($data['category_id'])) {
                $errors[] = "Category is required.";
            } elseif (!is_numeric($data['category_id'])) {
                $errors[] = "Category ID must be a number.";
            }

            // if (empty($data['brand'])) {
            //     $errors[] = "Brand is required.";
            // }

            if (empty($data['brand_id'])) {
                $errors[] = "Brand is required.";
            } elseif (!is_numeric($data['brand_id'])) {
                $errors[] = "Brand ID must be a number.";
            }

            if (empty($data['stock_quantity'])) {
                $errors[] = "Stock is required.";
            } elseif (!is_numeric($data['stock_quantity'])) {
                $errors[] = "Stock must be a number.";
            }

            // if (empty($data['status'])) {
            //     $errors[] = "Status is required.";
            // } elseif (!is_numeric($data['status'])) {
            //     $errors[] = "Status must be a number.";
            // }
        }

        return $errors;
    }
}
