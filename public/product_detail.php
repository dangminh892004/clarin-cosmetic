<?php
session_start();
include '../db.php';

// Kiểm tra trạng thái đăng nhập
$is_logged_in = isset($_SESSION['user_id']);
$user_name = ($is_logged_in && isset($_SESSION['user_name'])) ? $_SESSION['user_name'] : '';
$total_quantity = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;

// Lấy ID sản phẩm
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die("Sản phẩm không tồn tại.");

// Lấy thông tin sản phẩm
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Lỗi truy vấn CSDL: " . $conn->error);
}
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
if (!$product) die("Sản phẩm không tồn tại.");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> - Clarins</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff;
            color: #222;
        }

        .product-detail-container {
            display: flex;
            gap: 40px;
            max-width: 900px;
            margin: 40px auto;
            align-items: flex-start;
        }

        .product-image {
            flex: 1;
            text-align: center;
        }

        .product-image img {
            width: 100%;
            max-width: 320px;
            border-radius: 10px;
        }

        .product-info {
            flex: 2;
        }

        .product-title {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .product-rating {
            color: #b30059;
            margin-bottom: 10px;
        }

        .product-description {
            margin-bottom: 20px;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .purchase-options {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .purchase-options label {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            cursor: pointer;
        }

        .purchase-options input[type="radio"] {
            margin-right: 10px;
        }

        .subscription-benefits {
            font-size: 0.95rem;
            color: #555;
            margin-left: 28px;
            margin-bottom: 8px;
        }

        .save-badge {
            background: #e6e6e6;
            color: #b30059;
            font-size: 0.9em;
            padding: 2px 8px;
            border-radius: 6px;
            margin-left: 10px;
        }

        .qty-select {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .qty-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #ccc;
            background: #fff;
            font-size: 1.2rem;
            cursor: pointer;
        }

        .qty-input {
            width: 40px;
            text-align: center;
            border: 1px solid #ccc;
            margin: 0 8px;
            border-radius: 4px;
        }

        .add-to-cart-btn {
            background: #b30059;
            color: #fff;
            border: none;
            padding: 14px 40px;
            border-radius: 6px;
            font-size: 1.1rem;
            cursor: pointer;
        }

        .add-to-cart-btn:hover {
            background: #d63384;
        }

        .best-seller {
            background: #e6e6e6;
            color: #b30059;
            font-size: 0.9em;
            padding: 4px 10px;
            border-radius: 6px;
            display: inline-block;
            margin-bottom: 12px;
        }

        @media (max-width: 800px) {
            .product-detail-container {
                flex-direction: column;
                align-items: center;
            }

            .product-image,
            .product-info {
                width: 100%;
            }
        }
         .buy-now-btn {
            background: #b30059;
            color: #fff;
            border: none;
            padding: 14px 40px;
            border-radius: 6px;
            font-size: 1.1rem;
            cursor: pointer;
        }

        .buy-now-btn:hover {
            background: #d63384;}
    </style>
</head> <!-- ✅ FIX thiếu thẻ đóng <head> -->
<body>
    <header>
        <nav class="navbar">
            <div class="container">
                <div class="header-navbar">
                    <div class="header-navbartop__search">
                        <img src="../images/search_icon.svg" alt="search" class="header-navbartop__search--searchicon" />
                        <input type="text" placeholder="search" id="searchInput" class="header-navbartop__search--searchinput" />
                    </div>
                    <ul class="navbar-links">
                        <li><a href="index.php">Trang Chủ</a></li>
                        <li><a href="featured_products.php">Sản phẩm bán chạy</a></li>
                    </ul>
                </div>
                <a href="index.php" class="logo">
                    <img src="../images/logo.png" alt="Clarins Logo" class="logo-img">
                </a>
                <div class="navbar-icons">
                    <?php if ($is_logged_in): ?>
                        <span class="user-greeting">Xin chào, <?= htmlspecialchars($user_name) ?>!</span>
                        <a href="../logout.php" class="icon"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
                    <?php else: ?>
                        <a href="../login.php" class="icon"><i class="fas fa-user"></i> Đăng nhập</a>
                        <a href="../register.php" class="icon"><i class="fas fa-user-plus"></i> Đăng ký</a>
                    <?php endif; ?>
                    <a href="javascript:void(0);" class="icon" onclick="openCartPopup()">
                        <i class="fas fa-shopping-cart"></i> Giỏ hàng (<?= $total_quantity ?>)
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <div class="product-detail-container">
        <div class="product-image">
            <span class="best-seller">BEST SELLER</span>
           <?php
// Xử lý ảnh sản phẩm
$image_raw = $product['image_url'];
$image_array = json_decode($image_raw, true);
if (json_last_error() === JSON_ERROR_NONE && is_array($image_array) && count($image_array) > 0) {
    $imageSrc = $image_array[0];
} else {
    $imageSrc = $image_raw;
}

// Phân biệt ảnh URL hay ảnh trong thư mục /images
$imageFullPath = (strpos($imageSrc, 'http') === 0) ? $imageSrc : '../images/' . $imageSrc;
?>
<img src="<?= htmlspecialchars($imageFullPath) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        </div>

        <div class="product-info">
            <div class="product-title"><?= htmlspecialchars($product['name']) ?></div>
            <div class="product-rating">
                ★★★★☆ <a href="#" style="color:#b30059;text-decoration:underline;">5513 REVIEWS</a>
            </div>
            <div class="product-description"><?= nl2br(htmlspecialchars($product['description'])) ?></div>
            <div class="product-price"><?= number_format($product['price'], 0, ',', '.') ?> đ</div>
            <div style="margin-bottom: 10px; color: #555;">0.5 Oz.</div>
            <form action="cart.php" method="get">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="id" value="<?= $product['id'] ?>">
                <div class="purchase-options">
                    <label>
                        <input type="radio" name="purchase_type" value="one_time" checked>
                        Mua 1 lần
                        <span style="margin-left:auto;"><?= number_format($product['price'], 0, ',', '.') ?> đ</span>
                    </label>
                    <label>
                        <input type="radio" name="purchase_type" value="subscription">
                        Đăng ký (Subscription)
                        <span style="margin-left:auto;">
                            <?= number_format($product['price'] * 0.9, 0, ',', '.') ?> đ
                            <span class="save-badge">Tiết kiệm 10%</span>
                        </span>
                    </label>
                    <div class="subscription-benefits">
                        • 10% off + miễn phí vận chuyển + 3 mẫu thử<br>
                        • 100 điểm Club Clarins khi đăng ký<br>
                        • Có thể chỉnh sửa, tạm dừng, hủy bất cứ lúc nào
                    </div>
                    <div style="margin-top:10px;">
                        <label for="ship_interval">Giao hàng mỗi:</label>
                        <select id="ship_interval" name="ship_interval" style="margin-left:10px;">
                            <option value="1">1 tháng</option>
                            <option value="2">2 tháng</option>
                            <option value="3" selected>3 tháng (khuyên dùng)</option>
                        </select>
                    </div>
                </div>
                <div class="qty-select">
                    <button type="button" class="qty-btn" onclick="changeQty(-1)">-</button>
                    <input type="number" name="qty" id="qty" class="qty-input" value="1" min="1">
                    <button type="button" class="qty-btn" onclick="changeQty(1)">+</button>
                </div>
                <button type="submit" class="buy-now-btn">Thêm vào giỏ hàng</button>
            </form>
        </div>
    </div>

    <script>
        function changeQty(delta) {
            const qtyInput = document.getElementById('qty');
            let qty = parseInt(qtyInput.value) || 1;
            qty = Math.max(1, qty + delta);
            qtyInput.value = qty;
        }

        // Dummy function for cart popup
        function openCartPopup() {
            alert("Chức năng giỏ hàng sẽ hiển thị ở đây!");
        }
    </script>
</body>
</html>