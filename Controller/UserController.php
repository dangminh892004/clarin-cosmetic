<?php

namespace Src\Controller;

use Src\DAO\UserDAO;
use Src\Utils\JwtVerify;

class UserController
{
    public function __construct(private UserDAO $dao) {}

    public function getAll()
    {
        return $this->dao->getAll();
    }

    public function getById(int $id)
    {
        if (!is_numeric($id)) {
            http_response_code(400);
            echo setUnescapedAndPrettyJsonFlags([
                "code" => 400,
                "message" => "Invalid ID format"
            ]);
            return;
        }
        $user = json_decode($this->dao->getOne("id", $id), true);
        return setUnescapedAndPrettyJsonFlags($user);
    }

    public function filterAndSortData(array $data, string $searchTerm, string $sortBy, string $sortOrder): array
    {
        // Filter data based on search term
        if (!empty($searchTerm)) {
            $data = array_filter(
                $data,
                fn($item) =>
                stripos($item['id'], $searchTerm) !== false ||
                    stripos($item['name'], $searchTerm) !== false ||
                    stripos($item['gender'], $searchTerm) !== false ||
                    stripos($item['dob'], $searchTerm) !== false ||
                    stripos($item['email'], $searchTerm) !== false ||
                    stripos($item['phone'], $searchTerm) !== false ||
                    stripos($item['role'] === 0 ? "Admin" : "User", $searchTerm) !== false ||
                    stripos($item['status'] === 0 ? "Inactive" : ($item['status'] === 2 ? "Pending" : "Active"), $searchTerm) !== false
            );
        }

        // Sort data based on sortBy and sortOrder
        usort($data, function ($a, $b) use ($sortBy, $sortOrder) {
            if ($sortOrder === 'asc') {
                return $a[$sortBy] <=> $b[$sortBy];
            } else {
                return $b[$sortBy] <=> $a[$sortBy];
            }
        });

        return array_values($data);
    }

    public function oldPasswordConfirmation()
    {
        $data = (array) json_decode(file_get_contents("php://input"), true);

        $verify = $this->dao->oldPasswordConfirmation($data);

        if (!$verify) {
            http_response_code(409);
            exit(setUnescapedAndPrettyJsonFlags([
                "message" => "Old password do not match. Please try again."
            ]));
        }

        http_response_code(200);
        echo setUnescapedAndPrettyJsonFlags([
            "message" => "Password confirmed successfully."
        ]);
    }

    public function getAllOrders(int $id)
    {
        if (!is_numeric($id)) {
            http_response_code(400);
            echo setUnescapedAndPrettyJsonFlags([
                "code" => 400,
                "message" => "Invalid ID format"
            ]);
            return;
        }

        echo $this->dao->getAllOrders($id);
    }

    public function get_validation_errors(array $data): array
    {
        $errors = [];

        // if (empty($data['id'])) {
        //     $errors[] = "ID is required.";
        // }

        // if (empty($data['dob'])) {
        //     $errors[] = "Date of Birth is required.";
        // } else
        if (array_key_exists("dob", $data)) {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['dob'])) {
                $errors[] = "Invalid date format. Use YYYY-MM-DD.";
            }
        }

        if (array_key_exists("dob", $data)) {
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Invalid email format.";
            }
        }

        // if (empty($data['phone'])) {
        //     $errors[] = "Phone number is required.";
        // } else
        if (array_key_exists("phone", $data)) {
            $regexPhone = "/^\d{10,15}$/"; // Phone number must be 10-15 digits

            // Adjust the regex pattern according to your requirements
            if (!preg_match($regexPhone, $data['phone'])) {
                $errors[] = "Invalid phone number format.";
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') { // Validate only for POST requests
            if (empty($data['name'])) {
                $errors[] = "Name is required.";
            }

            if (empty($data['email'])) {
                $errors[] = "Email is required.";
            }

            if (empty($data['password'])) {
                $errors[] = "Password is required.";
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === "PATCH") {
            if (count($data) === 1 && array_key_exists("password", $data) && empty($data['password'])) {
                $errors[] = "Password is required.";
            }

            if (count($data) === 0) {
                $errors[] = "At least one field is required.";
            }
        }

        return $errors;
    }
}
