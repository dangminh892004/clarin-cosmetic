<?php
require_once dirname(__DIR__, 3) . "/DAO/DatabaseConnector.php";
require_once dirname(__DIR__, 3) . "/DAO/OrderDAO.php";
require_once dirname(__DIR__, 3) . "/utils/functions.php";

use Src\DAO\DatabaseConnector;
use Src\DAO\OrderDAO;

$database = new DatabaseConnector();
$connection = $database->get_connection();
$dao = new OrderDAO($connection);

$orders = $dao->getAll();
if (!$orders) {
    http_response_code(404);
    echo setUnescapedAndPrettyJsonFlags([
        "code" => 404,
        "message" => "No orders found."
    ]);
    return;
}

http_response_code(200);
header("Content-Type: application/json; charset=UTF-8");
echo setUnescapedAndPrettyJsonFlags([
    "code" => 200,
    "message" => "Orders retrieved successfully.",
    "data" => $orders
]);
