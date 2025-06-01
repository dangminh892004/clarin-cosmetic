<?php

namespace Src\DAO;

require_once dirname(__DIR__) . "/Utils/functions.php";
require_once dirname(__DIR__) . "/Entity/Category.php";
require_once dirname(__DIR__) . "/Utils/ErrorHandler.php";

use mysqli;
use mysqli_result;
use mysqli_sql_exception;
use mysqli_stmt;
use Src\Entity\Category;
use Src\Utils\ErrorHandler;

class CategoryDAO
{
    private mysqli $connection;
    private mysqli_stmt $prepared_statement;
    private mysqli_result $result_set;

    public function __construct($database)
    {
        $this->connection = $database;
    }

    public function getAll()
    {
        $categories = [];
        $sql = <<<SQL
        SELECT * FROM categories c
        ORDER BY c.id;
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $category = new Category(
                        $result['id'],
                        $result['name'],
                        $result['status'],
                    );
                    array_push($categories, $category->jsonSerialize());
                }
                return setUnescapedAndPrettyJsonFlags($categories);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No category found."
                ]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function getAllActive()
    {
        $categories = [];
        $sql = <<<SQL
        SELECT * FROM categories c
        WHERE c.status = 1
        ORDER BY c.id
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $category = new Category(
                        $result['id'],
                        $result['name'],
                        $result['status'],
                    );
                    array_push($categories, $category->jsonSerialize());
                }
                return setUnescapedAndPrettyJsonFlags($categories);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No category found."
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
        $sql = <<<SQL
        SELECT * FROM categories c
        WHERE c.{$crit} = ?
        LIMIT 1;
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("s", $val);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $category = new Category(
                        $result['id'],
                        $result['name'],
                        $result['status'],
                    );
                }
                return setUnescapedAndPrettyJsonFlags($category->jsonSerialize());
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function create(array $category)
    {
        $sql = <<<SQL
        INSERT INTO categories (name)
        VALUES (?);
        SQL;

        $name = $category['name'];

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("s", $name);
            $this->prepared_statement->execute();

            return mysqli_insert_id($this->connection);
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function patch(array $current, array $new)
    {
        $sql = <<<SQL
        UPDATE categories 
        SET name = ?, status = ?
        WHERE id = ?
        SQL;

        $id = $current['id'];
        $name = $new['name'] ?? $current['name'];
        $status = $new['status'] ?? $current['status'];

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("sii", $name, $status, $id);
            $this->prepared_statement->execute();

            return $this->prepared_statement->affected_rows;
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function delete(int $id)
    {
        $sql = <<<SQL
        DELETE FROM categories
        WHERE id = ?;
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
}
