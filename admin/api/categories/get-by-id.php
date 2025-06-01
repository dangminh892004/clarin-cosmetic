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
if (!isset($id) || empty($id) || $id == "undefined" || $id == null) {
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

$category = $dao->getOne("id", $id);
if (!$category) {
    http_response_code(404);
    echo setUnescapedAndPrettyJsonFlags([
        "code" => 404,
        "message" => "Category not found"
    ]);
    return;
}

http_response_code(200);
echo setUnescapedAndPrettyJsonFlags([
    "message" => "Category retrieved successfully",
    "data" => json_decode($category, true)
]);
