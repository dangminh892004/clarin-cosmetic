<?php

// use \PDO, \PDOException;

namespace Src\DAO;

use mysqli, mysqli_sql_exception;
use Src\Utils\ErrorHandler;

class DatabaseConnector
{
    private mysqli|bool|null $db_connection = null;

    public function __construct()
    {
        // $host = getenv('DB_HOST');
        // $port = getenv('DB_PORT');
        // $db = getenv('DB_DATABASE');
        // $user = getenv('DB_USERNAME');
        // $pass = getenv('DB_PASSWORD');
        $host = "localhost";
        $port = 3306;
        $db = "clarins_cosmetics";
        $user = "root";
        $pass = "18772747";

        // echo "Host: $host, Port: $port, DB: $db, User: $user, Pass: $pass\n";

        // $env = parse_ini_file('.env');

        // $host = $env["DB_HOST"];
        // $port = $env["DB_PORT"];
        // $db = $env["DB_DATABASE"];
        // $user = $env["DB_USERNAME"];
        // $pass = $env["DB_PASSWORD"];


        // try {
        //     $this->dbConnection = new PDO(
        //         "mysql:host=$host;port=$port;charset=utf8mb4;dbname=$db",
        //         $user,
        //         $pass
        //     );
        //     $this->dbConnection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        //     $this->dbConnection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        //     echo "Connected to database.";
        // } catch (PDOException $e) {
        //     exit($e->getMessage());
        // }

        try {
            $this->db_connection = mysqli_connect($host, $user, $pass, $db, $port);
            mysqli_set_charset($this->db_connection, "utf8");

            // if ($connection->ping()) {
            //     return $connection;
            // } else {
            //     echo "Error: {$connection->error}";
            // }
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            $handler = new ErrorHandler();
            $handler->setLogPath("database-connection-error.log");
            $handler->handle_exception($e);
            die("Failed to connect to MySQL: " . mysqli_connect_error());
        }

        // return $connection;
    }

    public function get_connection()
    {
        return $this->db_connection;
    }
}
