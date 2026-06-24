<?php
session_start();
require '../db.php';

// Check cart
if (empty($_SESSION['cart'])) {
    echo "<script>alert('Your cart is empty!'); window.location.href='index.php';</script>";
    exit();
}

// Check login
if (!isset($_SESSION['id'])) {
    echo "<script>alert('You need to log in to proceed with payment!'); window.location.href='index.php';</script>";
    exit();
}

// If form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shipping_address = trim($_POST['shipping_address'] ?? '');
    if (empty($shipping_address)) {
        echo "<script>alert('Please enter the shipping address!'); window.history.back();</script>";
        exit();
    }

    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    $user_id = $_SESSION['id'];
    $status = 'pending';

    // 1. Create order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total, status, create_at, shipping_address) VALUES (?, ?, ?, NOW(), ?)");
    $stmt->bind_param("idss", $user_id, $total, $status, $shipping_address);
    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;

        // 2. Insert each product into order_products
        foreach ($_SESSION['cart'] as $item) {
            $product_id = $item['id'];
            $quantity = $item['quantity'];
            $price = $item['price'];
            $stmt2 = $conn->prepare("INSERT INTO order_products (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("iiid", $order_id, $product_id, $quantity, $price);
            $stmt2->execute();
            $stmt2->close();
        }
        // 3. Insert payment info
        $payment_method = "COD";
        $payment_status = "pending";
        $stmt3 = $conn->prepare("INSERT INTO payments (order_id, payment_method, status) VALUES (?, ?, ?)");
        $stmt3->bind_param("iss", $order_id, $payment_method, $payment_status);
        $stmt3->execute();
        $stmt3->close();
        
        // Clear previous payment info for this order anh dùng cái này để xóa các payment không có order_id 
        $stmt = $conn->prepare("DELETE FROM payments WHERE order_id IS NULL");
        $stmt->execute();
        $stmt->close();

        // 4. Clear cart
        unset($_SESSION['cart']);
        echo "<script>alert('Order placed successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Order failed!'); window.location.href='index.php';</script>";
    }
    $stmt->close();
    $conn->close();
    exit();
}
?>

<!-- Shipping Form -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .checkout-form { max-width: 500px; margin: auto; }
        textarea { width: 100%; height: 100px; padding: 10px; }
        button { padding: 10px 20px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="checkout-form">
        <h2>Shipping Information</h2>
        <form method="POST">
            <label>Shipping Address:</label><br>
            <textarea name="shipping_address" required></textarea><br>
            <button type="submit">Confirm Order</button>
        </form>
    </div>
</body>
</html>
