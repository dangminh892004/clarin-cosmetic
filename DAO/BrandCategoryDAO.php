<?php

namespace Src\DAO;

require_once dirname(__DIR__) . "/Utils/functions.php";
require_once dirname(__DIR__) . "/Utils/ErrorHandler.php";

use mysqli;
use mysqli_result;
use mysqli_stmt;

abstract class BrandCategoryDAO
{
    protected mysqli $connection;
    protected mysqli_stmt $prepared_statement;
    protected mysqli_result $result_set;

    public function __construct($database)
    {
        $this->connection = $database;
    }

    abstract public function getAll();
    abstract public function getAllActive();
    abstract public function getOne(string $crit, string|int $val);
    abstract public function create(array $brand);
    abstract public function patch(array $current, array $new);
    abstract public function delete(int $id);
}
