<?php

use Src\Utils\ErrorHandler;

include '../db.php';
require_once dirname(__DIR__) . "/utils/functions.php";

$connection = $con;

function get_all()
{
    global $connection; // Sử dụng biến toàn cục $connection
    $list = [];
    $sql = "SELECT * FROM `products`";

    try {
        $prepared_statement = mysqli_prepare($connection, $sql); // Sử dụng prepared statement để tránh SQL injection
        $prepared_statement->execute(); // Thực thi câu lệnh SQL

        $result_set = $prepared_statement->get_result(); // Lấy kết quả từ câu lệnh SQL và gán vào result set

        $num = $result_set->num_rows; // Đếm số lượng bản ghi trả về
        
        // Nếu có bản ghi nào được trả về
        if ($num > 0) {
            // Duyệt qua từng bản ghi trong result set
            while ($result = mysqli_fetch_array($result_set, MYSQLI_ASSOC)) {
                // Với mỗi bản ghi được trả về, tạo một object sản phẩm từ kết quả truy vấn 
                // và thêm vào danh sách sản phẩm
                $product = [
                    "id" => $result['id'],
                    "name" => $result['name'],
                    "brand_id" => $result['brand_id'],
                    "category_id" => $result['category_id'],
                    "price" => $result['price'],
                    "stock_quantity" => $result['stock_quantity'],
                    "description" => $result['description'],
                    "image_url" => $result['image_url'],
                    "created_at" => $result['created_at'],
                    "updated_at" => $result['updated_at']
                ];
                array_push($list, $product);
            }
            return setUnescapedAndPrettyJsonFlags($list); // Trả về danh sách sản phẩm dưới dạng JSON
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

function get_one(int $id)
{
    global $connection; // Sử dụng biến toàn cục $connection
    $sql = "SELECT * FROM `products` WHERE `id` = ? LIMIT 1";

    try {
        $prepared_statement = mysqli_prepare($connection, $sql);
        $prepared_statement->bind_param("i", $id);
        $prepared_statement->execute();

        $result_set = $prepared_statement->get_result();

        $num = $result_set->num_rows;

        if ($num > 0) {
            while ($result = mysqli_fetch_array($result_set, MYSQLI_ASSOC)) {
                $product = [
                    "id" => $result['id'],
                    "name" => $result['name'],
                    "brand_id" => $result['brand_id'],
                    "category_id" => $result['category_id'],
                    "price" => $result['price'],
                    "stock_quantity" => $result['stock_quantity'],
                    "description" => $result['description'],
                    "image_url" => $result['image_url'],
                    "created_at" => $result['created_at'],
                    "updated_at" => $result['updated_at']
                ];
            }
            return setUnescapedAndPrettyJsonFlags($product);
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

function create(array $product): bool|int|string
{
    global $connection; // Sử dụng biến toàn cục $connection
    $sql = "INSERT INTO `products` (`name`, `brand_id`, `category_id`, `price`, `stock_quantity`, `description`, `image_url`)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    try {
        $name = $product['name'] ?? "";
        $brand_id = $product['brand_id'] ?? 0;
        $category_id = $product['category_id'] ?? 0;
        $price = $product['price'] ?? 0;
        $stock_quantity = $product['stock_quantity'] ?? 0;
        $description = $product['description'] ?? "";
        $image_url = $product['image_url'] ?? "";

        $prepared_statement = mysqli_prepare($connection, $sql);
        $prepared_statement->bind_param("siiiiss", $name, $brand_id, $category_id, $price, $stock_quantity, $description, $image_url);
        $prepared_statement->execute();
        return mysqli_insert_id($connection);
        // return $id;
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        ErrorHandler::handle_exception($e);
        exit();
    }
}

function patch(array $current, array $new)
{
    global $connection; // Sử dụng biến toàn cục $connection
    $sql = "UPDATE `products` 
        SET `name` = ?, `brand_id` = ?, `category_id` = ?, `price` = ?, `stock_quantity` = ?, `description` = ?, `image_url` = ?, `update_at` = NOW() 
        WHERE `id` = ?";

    $id = $current['id'];
    $name = $new['name'] ?? $current['name'];
    $brand_id = $new['brand_id'] ?? $current['brand_id'];
    $category_id = $new['category_id'] ?? $current['category_id'];
    $price = $new['price'] ?? $current['price'];
    $stock_quantity = $new['stock_quantity'] ?? $current['stock_quantity'];
    $description = $new['description'] ?? $current['description'];
    $image_url = $new['image_url'] ?? $current['image_url'];

    try {
        $prepared_statement = mysqli_prepare($connection, $sql);
        $prepared_statement->bind_param("siiiissi", $name, $brand_id, $category_id, $price, $stock_quantity, $description, $image_url, $id);
        $prepared_statement->execute();

        return $prepared_statement->affected_rows;
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        ErrorHandler::handle_exception($e);
        exit();
    }
}

function delete(int $id): int|string
{
    global $connection; // Sử dụng biến toàn cục $connection
    $sql = "DELETE FROM `products` WHERE `id` = ?";

    try {
        $prepared_statement = mysqli_prepare($connection, $sql);
        $prepared_statement->bind_param("i", $id);
        $prepared_statement->execute();

        return $prepared_statement->affected_rows;
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        ErrorHandler::handle_exception($e);
        exit();
    }
}
