<?php

namespace Src\DAO;

use DateTime;
use mysqli_sql_exception;
use Src\Entity\User;
use Src\Utils\ErrorHandler;

include_once dirname(__DIR__) . "/Utils/functions.php";
include_once dirname(__DIR__) . "/Entity/User.php";
include_once dirname(__DIR__) . "/Utils/ErrorHandler.php";

class UserDAO
{
    private $connection;
    private $prepared_statement = null;
    private $result_set = null;

    public function __construct($database)
    {
        $this->connection = $database;
    }

    public function getAll()
    {
        $users = [];
        $sql = "SELECT * FROM `users`";

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $user = new User(
                        $result["id"],
                        $result["name"],
                        new DateTime($result["dob"]),
                        $result["gender"],
                        $result["email"],
                        $result["phone"],
                        $result["role"],
                        $result["status"],
                        $result["password"],
                        $result["create_at"] !== "" ? new DateTime($result["create_at"]) : new DateTime(),
                        $result["update_at"] !== "" ? new DateTime($result["update_at"]) : new DateTime(),
                        $result["logged_in"] !== "" ? new DateTime($result["logged_in"]) : new DateTime()
                    );
                    array_push($users, $user->jsonSerialize());
                }
                return setUnescapedAndPrettyJsonFlags($users);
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

    public function getOne(string $crit, string|int $val)
    {
        // Kiểm tra xem crit có phải là một trong các trường hợp hợp lệ không
        if (!in_array($crit, ['id', 'email', 'phone'])) {
            http_response_code(400);
            return setUnescapedAndPrettyJsonFlags([
                "code" => 400,
                "message" => "Invalid criteria."
            ]);
        }

        $sql = "SELECT * FROM `users` WHERE `{$crit}` = ? LIMIT 1";

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("s", $val);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $user = new User(
                        $result["id"],
                        $result["name"],
                        new DateTime($result["dob"]),
                        $result["gender"],
                        $result["email"],
                        $result["phone"],
                        $result["role"],
                        $result["status"],
                        $result["password"],
                        $result["create_at"] !== "" ? new DateTime($result["create_at"]) : new DateTime(),
                        $result["update_at"] !== "" ? new DateTime($result["update_at"]) : new DateTime(),
                        $result["logged_in"] !== "" ? new DateTime($result["logged_in"]) : new DateTime()
                    );
                    // array_push($list, $user->json_serialize());
                }
                return setUnescapedAndPrettyJsonFlags($user->jsonSerialize());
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

    public function create(array $user): bool|int|string
    {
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
            $status = $user['role'] === 1 ? 2 : 0; // If role = 1 (user), set status to 2 (pending), else status = 0 (inactive)
            $password = password_hash($user['password'], PASSWORD_BCRYPT, $options);

            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("ssissiis", $name, $dob, $gender, $email, $phone, $role, $status, $password);
            $this->prepared_statement->execute();
            return mysqli_insert_id($this->connection);
            // return $id;
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function patch(array $current, array $new)
    {
        $sql = <<<SQL
        UPDATE users 
        SET name = ?, dob = ?, gender = ?, email = ?, phone = ?, role = ?, status = ?, password = ?, update_at = NOW() 
        WHERE id = ?
        SQL;

        $id = $current['id'];
        $name = $new['name'] ?? $current['name'];
        $dob = $new['dob'] ?? $current['dob'];
        $gender = $new['gender'] ?? $current['gender'];
        $email = $new['email'] ?? $current['email'];
        $phone = $new['phone'] ?? $current['phone'];
        $role = $new['role'] ?? $current['role'];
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
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("ssissiisi", $name, $dob, $gender, $email, $phone, $role, $status, $password, $id);
            $this->prepared_statement->execute();

            return $this->prepared_statement->affected_rows;
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function delete(int $id): int|string
    {
        $sql = <<<SQL
        DELETE FROM users WHERE id = ?
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("i", $id);
            $this->prepared_statement->execute();

            return $this->prepared_statement->affected_rows;
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function login(string $email, string $password)
    {
        $exists = json_decode($this->getOne("email", $email), true);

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

        $sql = <<<SQL
        SELECT * FROM `users` WHERE `email` = ? AND `password` = ?
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("ss", $email, $stored_hash);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            if ($this->result_set->num_rows == 1) {
                self::updateLastLogin($exists['id']);
                return setUnescapedAndPrettyJsonFlags($this->result_set->fetch_assoc());
            } else {
                return false;
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function updateLastLogin(int $id)
    {
        $sql = "UPDATE `users` SET `logged_in` = NOW() WHERE `id` = ?";

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("i", $id);
            $this->prepared_statement->execute();
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function oldPasswordConfirmation(array $user)
    {
        $userDb = json_decode($this->getOne("id", $user["id"]), true);
        $password = $userDb["password"];

        try {
            if (password_verify($user["password"], $password)) return true;
            return false;
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function changePassword(string $email, string $password)
    {
        $sql = <<<SQL
            UPDATE `users` 
            SET `password` = ?, `update_at` = NOW() 
            WHERE `email` = ?
        SQL;

        try {
            $options = [
                // Increase the bcrypt cost from 12 to 13.
                'cost' => 13,
            ];
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT, $options);

            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("ss", $hashedPassword, $email);
            $this->prepared_statement->execute();

            return $this->prepared_statement->affected_rows;
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function getAllOrders(int $userId)
    {
        $orders = [];
        $sql = <<<SQL
            SELECT o.id,
            u.name AS user_name,
            o.total,
            o.status,
            o.create_at
            FROM orders o
            JOIN users u ON o.user_id = u.id
            WHERE u.id = ?
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("i", $userId);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $order = [
                        'id' => $result['id'],
                        'userName' => $result['user_name'],
                        'total' => $result['total'],
                        'status' => $result['status'],
                        'orderedDate' => $result['create_at']
                    ];
                    array_push($orders, $order);
                }
                return setUnescapedAndPrettyJsonFlags($orders);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No order found."
                ]);
            }
        } catch (mysqli_sql_exception $e) {
        }
    }
}
