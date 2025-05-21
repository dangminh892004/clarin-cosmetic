<?php

require_once dirname(__DIR__, 5) . "/DAO/DatabaseConnector.php";
require_once dirname(__DIR__, 5) . "/DAO/UserDAO.php";
require_once dirname(__DIR__, 5) . "/Controller/UserController.php";

use Src\Controller\UserController;
use Src\DAO\DatabaseConnector;
use Src\DAO\UserDAO;

$database = new DatabaseConnector();
$connection = $database->get_connection();
$dao = new UserDAO($connection);
$controller = new UserController($dao);

$id = $_GET['id'] ?? null;

if (!isset($id) || empty($id) || $id == "undefined") {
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

$rows = $dao->delete($id);
if ($rows == 0) {
    echo setUnescapedAndPrettyJsonFlags([
        "code" => 404,
        "message" => "The user with id $id not found."
    ]);
    http_response_code(404);
    return;
}

http_response_code(200);
echo setUnescapedAndPrettyJsonFlags([
    "message" => "The user with id $id deleted successfully.",
    "rows" => $rows
]);
