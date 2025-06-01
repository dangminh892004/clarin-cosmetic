<?php

namespace Src\DAO;

use DateTime;
use mysqli_sql_exception;
use Src\Entity\Brand;
use Src\Entity\Category;
use Src\Entity\Product;
use Src\Utils\ErrorHandler;

require_once dirname(__DIR__) . "/Entity/Product.php";
require_once dirname(__DIR__) . "/Utils/functions.php";
require_once dirname(__DIR__) . "/Utils/ErrorHandler.php";


class ProductDAO
{
    private $connection;
    private $prepared_statement = null;
    private $result_set = null;

    public function __construct($database)
    {
        $this->connection = $database;
    }

    public function getAll()
    {
        $products = [];
        $sql = <<<SQL
        SELECT 
            p.id, 
            p.name,
            c.id AS category_id,
            b.id AS brand_id,
            c.name AS category_name, 
            b.name AS brand_name, 
            p.price, 
            p.stock_quantity, 
            p.description, 
            p.image_url, 
            p.sold, 
            p.status,
            p.create_at,
            p.update_at
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN brands b ON p.brand_id = b.id
        ORDER BY p.id;
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $products[] = [
                        'id' => $result['id'],
                        'name' => $result['name'],
                        'categoryId' => $result['category_id'],
                        'brandId' => $result['brand_id'],
                        'category' => $result['category_name'],
                        'brand' => $result['brand_name'],
                        'price' => $result['price'],
                        'stockQuantity' => $result['stock_quantity'],
                        'description' => $result['description'],
                        'imageUrl' => $result['image_url'],
                        'sold' => $result['sold'],
                        'status' => $result['status'],
                        'createAt' => $result["create_at"],
                        'updateAt' => $result["update_at"],
                    ];
                }
                return setUnescapedAndPrettyJsonFlags($products);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No product found."
                ]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function getAllActive()
    {
        $products = [];
        $sql = <<<SQL
        SELECT 
            p.id, 
            p.name,
            c.name AS category_name, 
            b.name AS brand_name, 
            p.price, 
            p.stock_quantity, 
            p.description, 
            p.image_url, 
            p.sold, 
            p.status,
            p.create_at,
            p.update_at
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN brands b ON p.brand_id = b.id
        WHERE c.status = 1 AND b.status = 1 AND p.status = 1
        ORDER BY p.id
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $products[] = [
                        'id' => $result['id'],
                        'name' => $result['name'],
                        'category' => $result['category_name'],
                        'brand' => $result['brand_name'],
                        'price' => $result['price'],
                        'stock_quantity' => $result['stock_quantity'],
                        'description' => $result['description'],
                        'image_url' => $result['image_url'],
                        'sold' => $result['sold'],
                        'status' => $result['status'],
                        'create_at' => $result["create_at"],
                        'update_at' => $result["update_at"],
                    ];
                }
                return setUnescapedAndPrettyJsonFlags($products);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No product found."
                ]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function getTopSelling()
    {
        $products = [];
        $sql = <<<SQL
        SELECT 
            p.id, 
            p.name,
            c.name AS category_name, 
            b.name AS brand_name, 
            p.price, 
            p.stock_quantity, 
            p.description, 
            p.image_url, 
            p.sold, 
            p.status,
            p.create_at,
            p.update_at
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN brands b ON p.brand_id = b.id
        WHERE c.status = 1 AND b.status = 1 AND p.status = 1
        ORDER BY p.sold DESC
        LIMIT 5
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $products[] = [
                        'id' => $result['id'],
                        'name' => $result['name'],
                        'category' => $result['category_name'],
                        'brand' => $result['brand_name'],
                        'price' => $result['price'],
                        'stock_quantity' => $result['stock_quantity'],
                        'description' => $result['description'],
                        'image_url' => $result['image_url'],
                        'sold' => $result['sold'],
                        'status' => $result['status'],
                        'create_at' => $result["create_at"],
                        'update_at' => $result["update_at"],
                    ];
                }
                return setUnescapedAndPrettyJsonFlags($products);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No product found."
                ]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function getOne(string $crit, string|int $val)
    {
        // Kiểm tra xem crit có hợp lệ không
        $valid_criteria = ['id', 'name', 'category_id', 'brand_id'];
        if (!in_array($crit, $valid_criteria)) {
            http_response_code(400);
            return setUnescapedAndPrettyJsonFlags([
                "code" => 400,
                "message" => "Invalid criteria: $crit. Valid criteria are: " . implode(", ", $valid_criteria)
            ]);
        }

        $sql = <<<SQL
        SELECT *
        FROM products p
        WHERE p.{crit} = ?
        LIMIT 1
        SQL;

        $sql = str_replace("{crit}", $crit, $sql);


        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("s", $val);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $product = new Product(
                        $result['id'],
                        $result['name'],
                        $result['category_id'], // Chỉ lấy category_id, không cần category name
                        $result['brand_id'],
                        $result['price'],
                        $result['stock_quantity'],
                        $result['description'] ?? "",
                        $result['image_url'] ?? "",
                        $result['sold'],
                        $result['status'],
                        !empty($result["create_at"]) ? new DateTime($result["create_at"]) : new DateTime(),
                        !empty($result["update_at"]) ? new DateTime($result["update_at"]) : new DateTime()
                    );
                }
                return setUnescapedAndPrettyJsonFlags($product->jsonSerialize());
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No product found."
                ]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function getByCategory(int $categoryId)
    {
        /** 
         * @var Product[]
         */
        $products = [];
        $sql = <<<SQL
        SELECT *
        FROM products p
        -- LEFT JOIN category c ON p.category_id = c.id
        WHERE p.category_id = ?
        ORDER BY p.id;
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("i", $categoryId);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    // echo json_encode($result);

                    $dao = new CategoryDAO($this->connection);
                    $category = new Category(
                        $categoryId,
                        json_decode($dao->getOne("id", $categoryId), true)['name']
                    );

                    $product = new Product(
                        $result['id'],
                        $result['name'],
                        $result['category_id'], // Chỉ lấy category_id, không cần category name
                        $result['brand_id'],
                        $result['price'],
                        $result['stock_quantity'],
                        $result['description'],
                        $result['image_url'],
                        $result['sold'],
                        $result['status'],
                        !empty($result["create_at"]) ? new DateTime($result["create_at"]) : new DateTime(),
                        !empty($result["update_at"]) ? new DateTime($result["update_at"]) : new DateTime()
                    );
                    array_push($products, $product->jsonSerialize());
                }

                // Trả về dạng array để tránh circular reference
                return setUnescapedAndPrettyJsonFlags([
                    'category' => [
                        'id' => $category->getId(),
                        'name' => $category->getName(),
                        'status' => $category->getStatus()
                    ],
                    'products' => $products
                ]);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No product found."
                ]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function getByBrand(int $brandId)
    {
        /** 
         * @var Product[]
         */
        $products = [];
        $sql = <<<SQL
        SELECT *
        FROM products p
        WHERE p.brand_id = ?
        ORDER BY p.id;
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("i", $brandId);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    // echo json_encode($result);

                    $dao = new BrandDAO($this->connection);
                    $brand = new Brand(
                        $brandId,
                        json_decode($dao->getOne("id", $brandId), true)["name"]
                    );

                    $product = new Product(
                        $result['id'],
                        $result['name'],
                        $result['category_id'],
                        $result['brand_id'], // Chỉ lấy brand_id, không cần brand name
                        $result['price'],
                        $result['stock_quantity'],
                        $result['description'],
                        $result['image_url'],
                        $result['sold'],
                        $result['status'],
                        !empty($result["create_at"]) ? new DateTime($result["create_at"]) : new DateTime(),
                        !empty($result["update_at"]) ? new DateTime($result["update_at"]) : new DateTime()
                    );
                    array_push($products, $product->jsonSerialize());
                }

                // Trả về dạng array để tránh circular reference
                return setUnescapedAndPrettyJsonFlags([
                    'brand' => [
                        'id' => $brand->getId(),
                        'name' => $brand->getName()
                    ],
                    'products' => $products
                ]);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No products found."
                ]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function create(array $product)
    {
        $sql = <<<SQL
        INSERT INTO products (name, category_id, brand_id, price, stock_quantity, description, image_url)
        VALUES (?, ?, ?, ?, ?, ?, ?);
        SQL;

        $data = [
            'name' => $product['name'],
            'category_id' => $product['category_id'],
            'brand_id' => $product['brand_id'],
            'price' => $product['price'],
            'stock_quantity' => $product['stock_quantity'],
            'description' => $product['description'],
            'image_url' => $product['image_url']
        ];

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param(
                "siidiss",
                $data['name'],
                $data['category_id'],
                $data['brand_id'],
                $data['price'],
                $data['stock_quantity'],
                $data['description'],
                $data['image_url']
            );
            $this->prepared_statement->execute();

            return mysqli_insert_id($this->connection);
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function patch(array $current, array $new)
    {
        $sql = <<<SQL
        UPDATE products 
        SET name = ?, category_id = ?, brand_id = ?, price = ?, stock_quantity = ?, description = ?, image_url = ?, status = ?, update_at = NOW()
        WHERE id = ?;
        SQL;

        $id = $current['id'];
        $data = [
            'name' => $new['name'] ?? $current['name'],
            'category_id' => $new['category_id'] ?? $current['category_id'],
            'brand_id' => $new['brand_id'] ?? $current['brand_id'],
            'price' => $new['price'] ?? $current['price'],
            'stock_quantity' => $new['stock_quantity'] ?? $current['stock_quantity'],
            'description' => $new['description'] ?? $current['description'],
            'image_url' => $new['image_url'] ?? $current['image_url'],
            'status' => $new['status'] ?? $current['status'],
        ];

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param(
                "siidissii",
                $data['name'],
                $data['category_id'],
                $data['brand_id'],
                $data['price'],
                $data['stock_quantity'],
                $data['description'],
                $data['image_url'],
                $data['status'],
                $id
            );
            $this->prepared_statement->execute();

            return $this->prepared_statement->affected_rows;
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function delete(int $id): int|string
    {
        $sql = <<<SQL
        DELETE FROM products 
        WHERE id = ?;
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("i", $id);
            $this->prepared_statement->execute();

            return $this->prepared_statement->affected_rows;
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }
}
