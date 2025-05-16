<?php

namespace Src\DAO;

use mysqli_sql_exception;
use Src\Utils\ErrorHandler;

class OrderDAO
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
        $list = [];
        $sql = <<<SQL
            SELECT o.id,
                u.name AS user_name,
                o.total,
                o.status,
                o.create_at
            FROM orders o
            JOIN users u ON o.user_id = u.id
            ORDER BY create_at DESC
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $order = [
                        'id' => $result['id'],
                        'user_name' => $result['user_name'],
                        'total' => $result['total'],
                        'status' => $result['status'],
                        'create_at' => $result['create_at']
                    ];
                    array_push($list, $order);
                }
                return setUnescapedAndPrettyJsonFlags($list);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No order found."
                ]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }
}
