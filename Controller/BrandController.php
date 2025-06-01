<?php

namespace Src\Controller;
require_once __DIR__ . "/Controller.php";

use Src\DAO\BrandDAO;

class BrandController extends Controller
{
    public function __construct(private BrandDAO $dao) {}

    public function getAll()
    {
        echo $this->dao->getAll();
    }

    public function getAllActive()
    {
        echo $this->dao->getAllActive();
    }

    public function create()
    {
        $data = (array) json_decode(file_get_contents("php://input"), true);

        $errors = $this->get_validation_errors($data);
        if (!empty($errors)) {
            http_response_code(422);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 422,
                "code_message" => "Unprocessable Entity",
                "message" => "Validation errors",
                "errors" => $errors
            ]));
        }

        echo $this->dao->create($data);
    }

    public function patch($id)
    {
        $data = (array) json_decode(file_get_contents("php://input"), true);

        $errors = $this->get_validation_errors($data);
        if (!empty($errors)) {
            http_response_code(422);
            exit(setUnescapedAndPrettyJsonFlags([
                "code" => 422,
                "code_message" => "Unprocessable Entity",
                "message" => "Validation errors",
                "errors" => $errors
            ]));
        }

        echo $this->dao->patch($id, $data);
    }

    public function delete($id)
    {
        echo $this->dao->delete($id);
    }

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
