<?php
session_start();
$conn = new mysqli("localhost", "root", "", "clarins_cosmetics");
$conn->set_charset("utf8");

// Lấy tên danh mục từ URL, mặc định là 'face'
$category_slug = strtolower($_GET['category'] ?? 'face');

// Truy vấn category_id từ bảng categories
$category_id = 0;
$category_name = '';
$sql = "SELECT id, name FROM categories WHERE LOWER(name) = ? AND status = 1 LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $category_slug);
$stmt->execute();
$res = $stmt->get_result();
if ($row = $res->fetch_assoc()) {
    $category_id = (int)$row['id'];
    $category_name = $row['name'];
}
$stmt->close();

// Lấy sản phẩm thuộc category_id
$product_list = [];
if ($category_id > 0) {
    $sql = "SELECT * FROM products WHERE category_id = ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $product_list[] = $row;
    }
    $stmt->close();
}
$conn->close();

// Tính tổng sản phẩm trong giỏ
$total_quantity = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total_quantity += $item['quantity'];
    }
}
$is_logged_in = isset($_SESSION['id']);
$user_name = $_SESSION['name'] ?? '';
?>
