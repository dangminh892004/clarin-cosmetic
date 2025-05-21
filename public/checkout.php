<?php
session_start();
require '../db.php';

if (empty($_SESSION['cart'])) {
    echo "<script>alert('Giỏ hàng của bạn đang trống!'); window.location.href='index.php';</script>";
    exit();
}
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Bạn cần đăng nhập để thanh toán!'); window.location.href='login.php';</script>";
    exit();
}

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
$user_id = $_SESSION['user_id'];
$status = 'pending';

// 1. Tạo đơn hàng mới
$stmt = $con->prepare("INSERT INTO orders (user_id, total, status) VALUES (?, ?, ?)");
$stmt->bind_param("ids", $user_id, $total, $status);
if ($stmt->execute()) {
    $order_id = $stmt->insert_id;

    // 2. Thêm từng sản phẩm vào order_products
    foreach ($_SESSION['cart'] as $item) {
        $product_id = $item['id'];
        $quantity = $item['quantity'];
        $price = $item['price'];
        $stmt2 = $con->prepare("INSERT INTO order_products (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("iiid", $order_id, $product_id, $quantity, $price);
        $stmt2->execute();
        $stmt2->close();
    }

    // 3. Tạo bản ghi thanh toán (payment) cho đơn hàng này
    $payment_method = "cod"; // hoặc lấy từ form người dùng
    $payment_status = "pending";
    $stmt3 = $con->prepare("INSERT INTO payments (order_id, payment_method, payment_status) VALUES (?, ?, ?)");
    $stmt3->bind_param("iss", $order_id, $payment_method, $payment_status);
    $stmt3->execute();
    $stmt3->close();

    unset($_SESSION['cart']);
    echo "<script>alert('Đặt hàng thành công!'); window.location.href='index.php';</script>";
} else {
    echo "<script>alert('Đặt hàng thất bại!'); window.location.href='index.php';</script>";
}
$stmt->close();
$con->close();
?>