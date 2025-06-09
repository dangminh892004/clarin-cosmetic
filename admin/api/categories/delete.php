<?php

require_once dirname(__DIR__, 3) . "/DAO/DatabaseConnector.php";
require_once dirname(__DIR__, 3) . "/DAO/CategoryDAO.php";
require_once dirname(__DIR__, 3) . "/utils/functions.php";

use Src\DAO\DatabaseConnector;
use Src\DAO\CategoryDAO;

$database = new DatabaseConnector();
$connection = $database->get_connection();
$dao = new CategoryDAO($connection);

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
    http_response_code(404);
    echo setUnescapedAndPrettyJsonFlags([
        "code" => 404,
        "message" => "The category with id $id not found."
    ]);
    return;
}

http_response_code(200);
echo setUnescapedAndPrettyJsonFlags([
    "message" => "The category with id $id deleted successfully.",
    "rows" => $rows
]);
