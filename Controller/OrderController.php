<?php


namespace Src\Controller;
require_once __DIR__ . "/Controller.php";

use Src\DAO\OrderDAO;

class OrderController extends Controller
{
    public function __construct(private OrderDAO $dao) {}

    public function get_validation_errors(array $data): array
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        }

        return $errors;
    }
}
