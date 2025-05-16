<?php

namespace Src\DAO;

use DateTime;
use mysqli_sql_exception;
use Src\Entity\ContactUs;
use Src\Utils\ErrorHandler;

class ContactUsDAO
{
    private $connection;
    private $prepared_statement = null;
    private $result_set = null;

    public function __construct($database)
    {
        $this->connection = $database;
    }

    public function get_all()
    {
        $list = [];
        $sql = "SELECT * FROM `contact_us` ORDER BY `create_at` DESC";

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $contact = new ContactUs(
                        $result["id"],
                        $result["name"],
                        $result["email"],
                        $result["subject"],
                        $result["message"],
                        $result["create_at"] !== "" ? new DateTime($result["create_at"]) : new DateTime()
                    );
                    array_push($list, $contact->json_serialize());
                }
                return setUnescapedAndPrettyJsonFlags($list);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No record found."
                ]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function get_by_criteria(string $crit, string|int $val)
    {
        // Kiểm tra xem crit có phải là một trong các trường hợp hợp lệ không
        if (!in_array($crit, ['id', 'name', 'email'])) {
            http_response_code(400);
            return setUnescapedAndPrettyJsonFlags([
                "code" => 400,
                "message" => "Invalid criteria."
            ]);
        }

        $list = [];
        $sql = "SELECT * FROM `contact_us` WHERE `{$crit}` = ? ORDER BY `create_at` DESC";

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("s", $val);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $contact = new ContactUs(
                        $result["id"],
                        $result["name"],
                        $result["email"],
                        $result["subject"],
                        $result["message"],
                        $result["create_at"] !== "" ? new DateTime($result["create_at"]) : new DateTime()
                    );
                    array_push($list, $contact->json_serialize());
                }
                return setUnescapedAndPrettyJsonFlags($list);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No record found."
                ]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function create(array $contact): bool|int|string
    {
        $sql = "INSERT INTO `contact_us` (`name`, `email`, `subject`, `message`) VALUES (?, ?, ?, ?)";

        try {
            $name = $contact['name'];
            $email = $contact['email'];
            $subject = $contact['subject'];
            $message = $contact['message'];

            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("ssss", $name, $email, $subject, $message);
            $this->prepared_statement->execute();
            return mysqli_insert_id($this->connection);
            // return $id;
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }
}
