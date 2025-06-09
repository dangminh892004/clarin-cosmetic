<?php

require_once dirname(__DIR__, 3) . "/DAO/DatabaseConnector.php";
require_once dirname(__DIR__, 3) . "/DAO/ProductDAO.php";
require_once dirname(__DIR__, 3) . "/Controller/ProductController.php";
require_once dirname(__DIR__, 3) . "/utils/functions.php";

use Src\Controller\ProductController;
use Src\DAO\DatabaseConnector;
use Src\DAO\ProductDAO;

$database = new DatabaseConnector();
$connection = $database->get_connection();
$dao = new ProductDAO($connection);
$controller = new ProductController($dao);

$id = $_GET['id'] ?? null;

if (!isset($id) || empty($id)) {
    http_response_code(400);
    echo setUnescapedAndPrettyJsonFlags([
        "code" => 400,
        "message" => "ID is required"
    ]);
    return;
}

if (!is_numeric($id)) {
    http_response_code(400);
    echo setUnescapedAndPrettyJsonFlags([
        "code" => 400,
        "message" => "Invalid ID format"
    ]);
    return;
}

$data = (array) json_decode(file_get_contents("php://input"), true);

$errors = $controller->get_validation_errors($data);
if (!empty($errors)) {
    http_response_code(422);
    exit(setUnescapedAndPrettyJsonFlags([
        "code" => 422,
        "code_message" => "Unprocessable Entity",
        "message" => "Validation errors",
        "errors" => $errors
    ]));
}

$product = json_decode($dao->getOne("id", $id), true);

$rows = $dao->patch($product, $data);

if ($rows == 0) {
    http_response_code(304);
    echo setUnescapedAndPrettyJsonFlags([
        "code" => 304,
        "message" => "No changes made to product with id $id."
    ]);
    return;
}

http_response_code(201);
echo setUnescapedAndPrettyJsonFlags([
    "message" => "Product updated successfully."
]);
