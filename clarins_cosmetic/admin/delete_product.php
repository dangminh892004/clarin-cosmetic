<?php
session_start();
include '../db.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
}

$product_id = $_GET['id'];

$sql = "DELETE FROM products WHERE product_id = $product_id";
if ($conn->query($sql) === TRUE) {
    $_SESSION['message'] = "Sản phẩm đã được xóa!";
    header("Location: products.php");
} else {
    $_SESSION['error'] = "Lỗi: " . $conn->error;
    header("Location: products.php");
}
?>

