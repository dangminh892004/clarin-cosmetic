<?php
// Thông tin kết nối
define('DB_SERVER', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'clarins_cosmetics');

// Kết nối đến cơ sở dữ liệu
$conn = new mysqli(DB_SERVER, DB_USER, DB_PASS, DB_NAME);

// Thiết lập bộ ký tự UTF-8
$conn->set_charset("utf8mb4");

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>
