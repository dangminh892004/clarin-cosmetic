<?php
session_start();
include '../db.php';

$is_logged_in = isset($_SESSION['user_id']);
$user_name = ($is_logged_in && isset($_SESSION['user_name'])) ? $_SESSION['user_name'] : '';
$total_quantity = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;

// Truy vấn các sản phẩm bán chạy
$sql = "SELECT * FROM products WHERE is_top_selling = 1";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Sản phẩm bán chạy - Clarins</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <!-- <h2 style="text-align: center; color: #b30059;">Sản phẩm bán chạy</h2>
    <div class="product-list" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; padding: 20px;">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="product-item" style="width: 250px; border: 1px solid #ddd; padding: 10px; text-align: center; border-radius: 8px;">
                    <img src="../images/<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" style="width: 100%; height: auto;">
                    <h3><?= htmlspecialchars($row['name']) ?></h3>
                    <p><?= number_format($row['price'], 0, ',', '.') ?> đ</p>
                    <a href="product_detail.php?id=<?= $row['product_id'] ?>" class="view-detail-btn">Xem chi tiết</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Không có sản phẩm bán chạy nào.</p>
        <?php endif; ?>
    </div> -->
    <header>
        <!-- Thanh điều hướng -->
        <nav class="navbar">
            <div class="container">
                <div class="header-navbar">
                    <div class="header-navbartop__search">
                        <img
                            src="../images/search_icon.svg"
                            alt="search"
                            class="header-navbartop__search--searchicon" />
                        <input
                            type="text"
                            placeholder="search"
                            id="searchInput"
                            class="header-navbartop__search--searchinput" />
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
                        <span class="user-greeting">
                            Xin chào, <?= $user_name ?>!
                        </span>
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
    <main>
        <section class="featured-products">
            <!-- Vòng lặp PHP có thể thay thế các sản phẩm cố định dưới đây -->

            <div class="product-item">
                <img src="../images/body1.jpg" alt="Sản phẩm 1" class="product-img">
                <p class="product-name">Sản phẩm 1</p>
                <p class="product-price">500,000 VNĐ</p>
                <a href="product_detail.php?id=1" class="view-detail-btn">Xem chi tiết</a>
                <form method="POST" action="cart.php">
                    <input type="hidden" name="id" value="1">
                    <input type="hidden" name="name" value="Sản phẩm 1">
                    <input type="hidden" name="price" value="500000">
                    <input type="hidden" name="image" value="../images/body1.jpg">
                    <button type="submit" name="add_to_cart" class="buy-now-btn">Mua ngay</button>
                </form>
            </div>

            <div class="product-item">
                <img src="../images/serum1.jpeg" alt="Sản phẩm 2" class="product-img">
                <p class="product-name">Sản phẩm 2</p>
                <p class="product-price">700,000 VNĐ</p>
                <a href="product_detail.php?id=2" class="view-detail-btn">Xem chi tiết</a>
                <form method="POST" action="cart.php">
                    <input type="hidden" name="id" value="2">
                    <input type="hidden" name="name" value="Sản phẩm 2">
                    <input type="hidden" name="price" value="700000">
                    <input type="hidden" name="image" value="../images/serum1.jpeg">
                    <button type="submit" name="add_to_cart" class="buy-now-btn">Mua ngay</button>
                </form>
            </div>
        </section>
    </main>
</body>

</html>