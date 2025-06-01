<?php

namespace Src\DAO;

use mysqli_result;

require_once dirname(__DIR__) . "/Utils/functions.php";
require_once dirname(__DIR__) . "/Entity/Brand.php";
require_once dirname(__DIR__) . "/Utils/ErrorHandler.php";
require_once __DIR__ . "/BrandCategoryDAO.php";

use mysqli;
use mysqli_sql_exception;
use mysqli_stmt;
use Src\Entity\Brand;
use Src\Utils\ErrorHandler;

class BrandDAO extends BrandCategoryDAO
{
    public function __construct($database)
    {
        parent::__construct($database);
    }

    public function getAll()
    {
        $brands = [];
        $sql = <<<SQL
        SELECT * FROM brands b
        ORDER BY b.id;
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $brand = [
                        'id' => $result['id'],
                        'name' => $result['name'],
                        'status' => $result['status'],
                    ];
                    array_push($brands, $brand);
                }
                return setUnescapedAndPrettyJsonFlags($brands);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No brand found."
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
        $brands = [];
        $sql = <<<SQL
        SELECT * FROM brands b
        WHERE b.status = 1
        ORDER BY b.id
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $brand = [
                        'id' => $result['id'],
                        'name' => $result['name'],
                        'status' => $result['status'],
                    ];
                    array_push($brands, $brand);
                }
                return setUnescapedAndPrettyJsonFlags($brands);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No brand found."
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
        SELECT * FROM brands b
        WHERE b.{$crit} = ?
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("s", $val);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $brand = new Brand(
                        $result['id'],
                        $result['name'],
                        $result['status'],
                    );
                }
                return setUnescapedAndPrettyJsonFlags($brand->jsonSerialize());
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function create(array $brand)
    {
        $sql = <<<SQL
        INSERT INTO brands (name)
        VALUES (?);
        SQL;

        $name = $brand['name'];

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
        UPDATE brands 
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
        DELETE FROM brands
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
