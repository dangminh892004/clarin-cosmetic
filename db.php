<?php
// $host = "localhost";
// $db_name = "quanlysanpham";
// $username = "root";
// $password = "";

// $conn = new mysqli($host, $username, $password, $db_name);

// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }


// Kết nối đến cơ sở dữ liệu
define('DB_SERVER', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'clarins_cosmetics');
// session_start();

$con = mysqli_connect(DB_SERVER, DB_USER, DB_PASS, DB_NAME);
mysqli_set_charset($con, "utf8mb4");

// if ($con->connect_error) {
//     die("Connection failed: " . $con->connect_error);
// }

// Check connection
if (mysqli_connect_errno()) {
    exit("Failed to connect to MySQL: " . mysqli_connect_error());
}
