<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require '../db.php'; // hoặc file config khác nếu cần

// Tính tổng tiền
$total_price = 0;
foreach ($_SESSION['cart'] ?? [] as $item) {
    $total_price += $item['price'] * $item['quantity'];
}
?>

<div class="cart-container" style="max-height: 90vh; display: flex; flex-direction: column;">
    <h1>Giỏ hàng của bạn</h1>
    <?php if (empty($_SESSION['cart'])): ?>
        <p>Giỏ hàng của bạn đang trống.</p>
    <?php else: ?>
        <form method="POST" action="index.php" style="display: flex; flex-direction: column; height: 100%;">
            
            <!-- Danh sách sản phẩm cuộn -->
            <div style="overflow-y: auto; flex-grow: 1; max-height: 60vh; margin-bottom: 15px;">
                <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                    <?php
                        $imageArr = json_decode($item['image'], true);
                        $first_image = (is_array($imageArr) && count($imageArr) > 0) ? $imageArr[0] : 'images/no-image.jpg';
                    ?>
                    <div class="cart-item">
                        <img src="<?= htmlspecialchars($first_image) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="cart-item-img">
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
            </div>

            <!-- Tổng cộng -->
            <div class="cart-summary">
                <p><strong>Tổng cộng: <?= number_format($total_price, 0, ',', '.') ?> VNĐ</strong></p>
            </div>

            <!-- Nút thanh toán cố định -->
            <div class="cart-actions" style="margin-top: 10px; text-align: center;">
                <a href="checkout.php" class="checkout-btn" style="padding: 10px 20px; background: #d10024; color: #fff; text-decoration: none; border-radius: 6px;">Thanh toán</a>
            </div>
        </form>
    <?php endif; ?>
</div>


