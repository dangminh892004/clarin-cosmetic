<?php
require_once dirname(__DIR__, 3) . "/DAO/DatabaseConnector.php";
require_once dirname(__DIR__, 3) . "/DAO/ProductDAO.php";
require_once dirname(__DIR__, 3) . "/utils/functions.php";

use Src\DAO\DatabaseConnector;
use Src\DAO\ProductDAO;

$database = new DatabaseConnector();
$connection = $database->get_connection();
$dao = new ProductDAO($connection);

$products = $dao->getAll();
if (!$products) {
    http_response_code(404);
    echo setUnescapedAndPrettyJsonFlags([
        "code" => 404,
        "message" => "No product found."
    ]);
    return;
}

http_response_code(200);
header("Content-Type: application/json; charset=UTF-8");
echo setUnescapedAndPrettyJsonFlags([
    "code" => 200,
    "message" => "Products retrieved successfully.",
    "data" => $products
]);
