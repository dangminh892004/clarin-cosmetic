<?php

require_once dirname(__DIR__, 3) . "/DAO/DatabaseConnector.php";
require_once dirname(__DIR__, 3) . "/DAO/UserDAO.php";
require_once dirname(__DIR__, 3) . "/Controller/UserController.php";
require_once dirname(__DIR__, 3) . "/utils/functions.php";

use Src\Controller\UserController;
use Src\DAO\DatabaseConnector;
use Src\DAO\UserDAO;

$database = new DatabaseConnector();
$connection = $database->get_connection();
$dao = new UserDAO($connection);
$controller = new UserController($dao);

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

$product = json_decode($controller->getById($pid), true);

$rows = $dao->patch($product, $data);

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
