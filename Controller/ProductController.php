<?php

namespace Src\Controller;

require_once __DIR__ . "/Controller.php";

use Src\DAO\ProductDAO;
use Src\Utils\JwtVerify;

class ProductController extends Controller
{
    public function __construct(private ProductDAO $dao) {}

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
