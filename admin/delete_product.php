<?php
session_start();
include '../db.php';

// if ($_SESSION['role'] != 'admin') {
//     header("Location: ../login.php");
// }

// Kiểm tra quyền truy cập
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    // header("Location: ../login.php");
    // header("Location: " . dirname(__DIR__) . "/login.php"); // Làm thế này để tránh bị lỗi không tìm thấy file phải sửa đi sửa lại nhiều lần
    header("Location: " . dirname(__DIR__) . "/public/index.php"); // Còn em thì sẽ redirect tới thẳng index, chứ không cần thiết phải vào login
    exit;
}

$product_id = $_GET['id'];

$sql = "DELETE FROM products WHERE product_id = $product_id";
// if ($conn->query($sql) === TRUE) {
//     $_SESSION['message'] = "Sản phẩm đã được xóa!";
//     header("Location: products.php");
// } else {
//     $_SESSION['error'] = "Lỗi: " . $conn->error;
//     header("Location: products.php");
// }

try {
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "Sản phẩm đã được xóa!";
        header("Location: products.php");
    } else {
        $_SESSION['error'] = "Lỗi: " . $conn->error;
        header("Location: products.php");
    }
} catch (mysqli_sql_exception $e) {
    http_response_code(500);

    // Trả về lỗi ở dạng JSON
    header('Content-Type: application/json');
    exit(json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]));

    // Hoặc có thể xử lý lỗi theo cách khác
    // $_SESSION['error'] = "Lỗi: " . $conn->error;
}
