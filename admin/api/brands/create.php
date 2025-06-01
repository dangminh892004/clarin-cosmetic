<?php

require_once dirname(__DIR__, 3) . "/DAO/DatabaseConnector.php";
require_once dirname(__DIR__, 3) . "/DAO/BrandDAO.php";
require_once dirname(__DIR__, 3) . "/Controller/BrandController.php";
require_once dirname(__DIR__, 3) . "/utils/functions.php";

use Src\DAO\DatabaseConnector;
use Src\DAO\BrandDAO;
use Src\Controller\BrandController;

$database = new DatabaseConnector();
$connection = $database->get_connection();
$dao = new BrandDAO($connection);
$controller = new BrandController($dao);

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

$exists = $dao->getOne("name", $data['name']);
$decode = json_decode($exists, true);

if ($exists && (!isset($decode["code"]) || !$decode["code"] == 404)) {
    http_response_code(409);
    exit(setUnescapedAndPrettyJsonFlags([
        "code" => 409,
        "message" => "Brand with this name already exists."
    ]));
}

$id = $dao->create($data);
http_response_code(201);
echo setUnescapedAndPrettyJsonFlags([
    "message" => "Brand created successfully.",
    "id" => $id
]);