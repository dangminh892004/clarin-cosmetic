<?php

namespace Src\Controller;

use Src\DAO\ContactUsDAO;
use Src\Utils\JwtVerify;

class ContactUsController
{
    public function __construct(private ContactUsDAO $dao) {}

    public function getAll()
    {
        $user = JwtVerify::verify();

        if ($user) {
            $user = json_decode($user, true);
            if ($user['role'] !== 0) {
                http_response_code(403);
                echo setUnescapedAndPrettyJsonFlags([
                    "code" => 403,
                    "message" => "Forbidden. Only admin can access this resource."
                ]);
                return;
            }
        }

        echo $this->dao->get_all();
    }

    public function create()
    {
        $data = (array) json_decode(file_get_contents("php://input"), true);
        $errors = $this->get_validation_errors($data);
        if (count($errors) > 0) {
            http_response_code(422);
            echo setUnescapedAndPrettyJsonFlags([
                "code" => 422,
                "message" => "Validation errors.",
                "errors" => $errors
            ]);
            return;
        }

        $id = $this->dao->create($data);

        http_response_code(201);
        echo setUnescapedAndPrettyJsonFlags([
            "message" => "Message created successfully.",
            "id" => $id
        ]);
    }

    private function get_validation_errors(array $data): array
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($data['name'])) {
                $errors[] = "Name is required.";
            }

            if (empty($data['email'])) {
                $errors[] = "Email is required.";
            }

            if (empty($data['subject'])) {
                $errors[] = "Subject is required.";
            }

            if (empty($data['message'])) {
                $errors[] = "Message is required.";
            }
        }

        return $errors;
    }
}
