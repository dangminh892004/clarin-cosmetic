<?php

use Src\Utils\ErrorHandler;

include '../db.php';
require_once dirname(__DIR__) . "/utils/functions.php";

$connection = $con;

function get_all()
{
    global $connection; // Sử dụng biến toàn cục $connection
    $list = [];
    $sql = "SELECT * FROM `users`";

    try {
        $prepared_statement = mysqli_prepare($connection, $sql);
        $prepared_statement->execute();

        $result_set = $prepared_statement->get_result();

        $num = $result_set->num_rows;

        if ($num > 0) {
            while ($result = mysqli_fetch_array($result_set, MYSQLI_ASSOC)) {
                $user = [
                    'id' => $result["id"],
                    'name' => $result["name"],
                    'dob' => $result["dob"]->format('Y-m-d'),
                    'gender' => $result["gender"],
                    'email' => $result["email"],
                    'phone' => $result["phone"],
                    'role' => $result["role"],
                    'status' => $result["status"],
                    'password' => $result["password"],
                    'create_at' => $result["create_at"]->format('Y-m-d H:i:s'),
                    'update_at' => $result["update_at"]->format('Y-m-d H:i:s'),
                    'logged_in' => $result["logged_in"]->format('Y-m-d H:i:s'),
                ];
                array_push($list, $user);
            }
            return setUnescapedAndPrettyJsonFlags($list);
        } else {
            http_response_code(404);
            return setUnescapedAndPrettyJsonFlags([
                "code" => 404,
                "message" => "No users found."
            ]);
        }
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        ErrorHandler::handle_exception($e);
        exit();
    }
}

function get_one(string $crit, string|int $val)
{
    // Kiểm tra xem crit có phải là một trong các trường hợp hợp lệ không
    if (!in_array($crit, ['id', 'email', 'phone'])) {
        http_response_code(400);
        return setUnescapedAndPrettyJsonFlags([
            "code" => 400,
            "message" => "Invalid criteria."
        ]);
    }

    global $connection; // Sử dụng biến toàn cục $connection
    $sql = "SELECT * FROM `users` WHERE `{$crit}` = ? LIMIT 1";

    try {
        $prepared_statement = mysqli_prepare($connection, $sql);
        $prepared_statement->bind_param("s", $val);
        $prepared_statement->execute();

        $result_set = $prepared_statement->get_result();

        $num = $result_set->num_rows;

        if ($num > 0) {
            while ($result = mysqli_fetch_array($result_set, MYSQLI_ASSOC)) {
                $user = [
                    'id' => $result["id"],
                    'name' => $result["name"],
                    'dob' => $result["dob"]->format('Y-m-d'),
                    'gender' => $result["gender"],
                    'email' => $result["email"],
                    'phone' => $result["phone"],
                    'role' => $result["role"],
                    'status' => $result["status"],
                    'password' => $result["password"],
                    'create_at' => $result["create_at"]->format('Y-m-d H:i:s'),
                    'update_at' => $result["update_at"]->format('Y-m-d H:i:s'),
                    'logged_in' => $result["logged_in"]->format('Y-m-d H:i:s'),
                ];
            }
            return setUnescapedAndPrettyJsonFlags($user);
        } else {
            http_response_code(404);
            return setUnescapedAndPrettyJsonFlags([
                "code" => 404,
                "message" => "No users found."
            ]);
        }
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        ErrorHandler::handle_exception($e);
        exit();
    }
}

function create(array $user): bool|int|string
{
    global $connection; // Sử dụng biến toàn cục $connection
    $sql = "INSERT INTO `users` (`name`, `dob`, `gender`, `email`, `phone`, `role`, `status`, `password`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    try {
        $options = [
            // Increase the bcrypt cost from 12 to 13.
            'cost' => 13,
        ];

        $name = $user['name'];
        $dob = $user['dob'];
        $gender = $user['gender'] ?? 0;
        $email = $user['email'];
        $phone = $user['phone'];
        $role = $user['role'] ?? 1; // Default role to user (1)
        $status = $user['status'] ?? 2; // Default status to pending (2)
        $password = password_hash($user['password'], PASSWORD_BCRYPT, $options);

        $prepared_statement = mysqli_prepare($connection, $sql);
        $prepared_statement->bind_param("ssissiis", $name, $dob, $gender, $email, $phone, $role, $status, $password);
        $prepared_statement->execute();
        return mysqli_insert_id($connection);
        // return $id;
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        ErrorHandler::handle_exception($e);
        exit();
    }
}

function patch(array $current, array $new)
{
    global $connection; // Sử dụng biến toàn cục $connection
    $sql = "UPDATE `users` 
        SET `name` = ?, `dob` = ?, `gender` = ?, `email` = ?, `phone` = ?, `status` = ?, `password` = ?, `update_at` = NOW() 
        WHERE `id` = ?";

    $id = $current['id'];
    $name = $new['name'] ?? $current['name'];
    $dob = $new['dob'] ?? $current['dob'];
    $gender = $new['gender'] ?? $current['gender'];
    $email = $new['email'] ?? $current['email'];
    $phone = $new['phone'] ?? $current['phone'];
    $status = $new['status'] ?? $current['status'];
    $password = $new['password'] ?? $current['password'];

    if (isset($new['password']) && trim($new['password']) !== "") {
        $options = [
            // Increase the bcrypt cost from 12 to 13.
            'cost' => 13,
        ];
        $password = password_hash($new['password'], PASSWORD_BCRYPT, $options);
    }

    try {
        $prepared_statement = mysqli_prepare($connection, $sql);
        $prepared_statement->bind_param("ssissisi", $name, $dob, $gender, $email, $phone, $status, $password, $id);
        $prepared_statement->execute();

        return $prepared_statement->affected_rows;
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        ErrorHandler::handle_exception($e);
        exit();
    }
}

function delete(int $id): int|string
{
    global $connection; // Sử dụng biến toàn cục $connection
    $sql = "DELETE FROM `users` WHERE `id` = ?";

    try {
        $prepared_statement = mysqli_prepare($connection, $sql);
        $prepared_statement->bind_param("i", $id);
        $prepared_statement->execute();

        return $prepared_statement->affected_rows;
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        ErrorHandler::handle_exception($e);
        exit();
    }
}

function login(string $email, string $password)
{
    $exists = json_decode(get_one("email", $email), true);

    if (isset($exists["code"]) && $exists["code"] == 404) {
        http_response_code(404);
        echo setUnescapedAndPrettyJsonFlags([
            "code" => 404,
            "message" => "User is not exist."
        ]);
        exit();
    }

    $stored_hash = $exists['password'];
    if (!password_verify($password, $stored_hash)) {
        http_response_code(401);
        echo setUnescapedAndPrettyJsonFlags([
            "code" => 401,
            "message" => "Invalid password."
        ]);
        exit();
    }

    global $connection; // Sử dụng biến toàn cục $connection
    $sql = "SELECT * FROM `users` WHERE `email` = ? AND `password` = ?";

    try {
        $prepared_statement = mysqli_prepare($connection, $sql);
        $prepared_statement->bind_param("ss", $email, $stored_hash);
        $prepared_statement->execute();

        $result_set = $prepared_statement->get_result();

        if ($result_set->num_rows == 1) {
            self::updateLastLogin($exists['id']);
            return setUnescapedAndPrettyJsonFlags($result_set->fetch_assoc());
        } else {
            return false;
        }
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        ErrorHandler::handle_exception($e);
        exit();
    }
}

function updateLastLogin(int $id)
{
    global $connection; // Sử dụng biến toàn cục $connection
    $sql = "UPDATE `users` SET `logged_in` = NOW() WHERE `id` = ?";

    try {
        $prepared_statement = mysqli_prepare($connection, $sql);
        $prepared_statement->bind_param("i", $id);
        $prepared_statement->execute();
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        ErrorHandler::handle_exception($e);
        exit();
    }
}
