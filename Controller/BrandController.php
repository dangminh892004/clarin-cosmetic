<?php

namespace Src\Controller;
require_once __DIR__ . "/Controller.php";

use Src\DAO\BrandDAO;

class BrandController extends Controller
{
    public function __construct(private BrandDAO $dao) {}

    public function get_validation_errors(array $data): array
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PATCH') { // Validate only for POST and PATCH requests
            if (empty($data['name'])) {
                $errors[] = "Brand name is required.";
            }
        }

        return $errors;
    }
}
