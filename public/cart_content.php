<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require '../db.php'; // hoặc include config/database nếu cần

// Tính tổng tiền
$total_price = 0;
foreach ($_SESSION['cart'] ?? [] as $item) {
    $total_price += $item['price'] * $item['quantity'];
}

// Nội dung popup giỏ hàng HTML
?>

<div class="cart-container">
    <h1>Giỏ hàng của bạn</h1>
    <?php if (empty($_SESSION['cart'])): ?>
        <p>Giỏ hàng của bạn đang trống.</p>
    <?php else: ?>
        <form method="POST" action="index.php">
            <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                <div class="cart-item">
                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="cart-item-img">
                    <div class="cart-item-info">
                        <p class="cart-item-name"><?= htmlspecialchars($item['name']) ?></p>
                        <p class="cart-item-price"><?= number_format($item['price'], 0, ',', '.') ?> VNĐ</p>
                        <label>Số lượng: </label>
                        <input type="number"
       name="quantity[<?= $index ?>]"
       value="<?= $item['quantity'] ?>"
       min="1"
       onchange="updateQuantity(<?= $index ?>, this.value)">
                        <a href="index.php?remove=<?= $index ?>" onclick="return confirm('Xóa sản phẩm?')">Xóa</a>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="cart-summary">
                <p><strong>Tổng cộng: <?= number_format($total_price, 0, ',', '.') ?> VNĐ</strong></p>
                
            </div>
        </form>
        <div class="cart-actions">
            <a href="checkout.php">Thanh toán</a>
        </div>
    <?php endif; ?>
</div>
