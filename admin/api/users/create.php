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

$exists = $dao->getOne("email", $data['email']);
$decode = json_decode($exists, true);

// Die if user is existed, the code is not set or not 404
if ($exists && (!isset($decode["code"]) || !$decode["code"] == 404)) {
    http_response_code(409);
    exit(setUnescapedAndPrettyJsonFlags([
        "code" => 409,
        "message" => "User with this email already exists."
    ]));
}

$id = $dao->create($data);

http_response_code(201);
echo setUnescapedAndPrettyJsonFlags([
    "message" => "User created successfully.",
    "id" => $id
]);
