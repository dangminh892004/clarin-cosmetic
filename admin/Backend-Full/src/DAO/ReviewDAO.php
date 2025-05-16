<?php

namespace Src\DAO;

use mysqli_sql_exception;
use Src\Utils\ErrorHandler;

class ReviewDAO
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
        $reviews = [];
        // $sql = <<<SQL
        // SELECT * FROM `reviews` r
        // JOIN `user` u ON r.user_id = u.id
        // JOIN `product` p ON r.product_id = p.id
        // SQL;

        $sql = <<<SQL
        SELECT 
            r.id,
            r.user_id,
            r.product_id,
            r.rating,
            r.comment,
            r.created_at,
            u.name AS user_name,
            p.name AS product_name 
        FROM reviews r
        JOIN users u ON r.user_id = u.id
        JOIN products p ON r.product_id = p.id
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $review = [
                        'id' => $result['id'],
                        'user_name' => $result['user_name'],
                        'product_name' => $result['product_name'],
                        'rating' => $result['rating'],
                        'comment' => $result['comment'],
                        'created_at' => $result['created_at']
                    ];
                    array_push($reviews, $review);
                }
                return setUnescapedAndPrettyJsonFlags($reviews);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No reviews found."
                ]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function getRatingOfAllProducts()
    {
        $reviews = [];
        $sql = <<<SQL
        SELECT r.product_id, ROUND(AVG(CAST(r.rating AS DECIMAL(5,2))), 2) AS average_rating, COUNT(r.id) AS total_reviews
        FROM reviews r
        JOIN products p ON r.product_id = p.id
        GROUP BY p.id
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    $review = [
                        'product_id' => $result['product_id'],
                        'average_rating' => $result['average_rating'],
                        'total_reviews' => $result['total_reviews']
                    ];
                    array_push($reviews, $review);
                }
                return setUnescapedAndPrettyJsonFlags($reviews);
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No review found."
                ]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }

    public function getRatingOfOneProduct(int $id)
    {
        $sql = <<<SQL
        SELECT ROUND(AVG(CAST(r.rating AS DECIMAL(5,2))), 2) AS average_rating, COUNT(r.id) AS total_reviews
        FROM reviews r
        JOIN products p ON r.product_id = p.id
        WHERE p.id = ?
        SQL;

        try {
            $this->prepared_statement = mysqli_prepare($this->connection, $sql);
            $this->prepared_statement->bind_param("i", $id);
            $this->prepared_statement->execute();

            $this->result_set = $this->prepared_statement->get_result();

            $num = $this->result_set->num_rows;

            if ($num > 0) {
                while ($result = mysqli_fetch_array($this->result_set, MYSQLI_ASSOC)) {
                    return setUnescapedAndPrettyJsonFlags($result);
                }
            } else {
                http_response_code(404);
                return setUnescapedAndPrettyJsonFlags([
                    "code" => 404,
                    "message" => "No review found."
                ]);
            }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            ErrorHandler::handle_exception($e);
            exit();
        }
    }
}
