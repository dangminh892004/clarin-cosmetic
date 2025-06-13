<?php

namespace Src\Controller;
require_once __DIR__ . "/Controller.php";

use Src\DAO\CategoryDAO;

require_once dirname(__DIR__) . "/Utils/functions.php";

class CategoryController extends Controller
{
    public function __construct(private CategoryDAO $dao) {}

    public function get_validation_errors(array $data): array
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PATCH') { // Validate only for POST and PATCH requests
            if (empty($data['name'])) {
                $errors[] = "Category name is required.";
            }
        }

        return $errors;
    }
}
