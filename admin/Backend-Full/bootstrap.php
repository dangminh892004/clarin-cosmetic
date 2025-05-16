<?php
require 'vendor/autoload.php';

use Dotenv\Dotenv;
use Src\DAO\DatabaseConnector;

$dotenv = new DotEnv(__DIR__);
$dotenv->load();

$db = new DatabaseConnector();
$db_connection = $db->get_connection();
