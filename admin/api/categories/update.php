<?php

require_once dirname(__DIR__, 3) . "/DAO/DatabaseConnector.php";
require_once dirname(__DIR__, 3) . "/DAO/CategoryDAO.php";
require_once dirname(__DIR__, 3) . "/utils/functions.php";
require_once dirname(__DIR__, 3) . "/Controller/CategoryController.php";

use Src\DAO\DatabaseConnector;
use Src\DAO\CategoryDAO;
use Src\Controller\CategoryController;

$database = new DatabaseConnector();
$connection = $database->get_connection();
$dao = new CategoryDAO($connection);
$controller = new CategoryController($dao);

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

$category = json_decode($dao->getOne("id", $id), true);

$rows = $dao->patch($category, $data);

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
