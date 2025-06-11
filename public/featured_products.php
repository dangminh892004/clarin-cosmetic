<?php
session_start();
include '../db.php';

$is_logged_in = isset($_SESSION['user_id']);
$user_name = ($is_logged_in && isset($_SESSION['user_name'])) ? $_SESSION['user_name'] : '';
$total_quantity = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;

// Lấy danh sách sản phẩm bán chạy
$sql = "SELECT * FROM products ORDER BY sold DESC LIMIT 12";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sản phẩm bán chạy - Clarins</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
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

    <main>
        <section class="featured-products">
            <h2 class="section-title">Sản phẩm bán chạy</h2>
            <div class="product-list">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="product-item">
                            <img src="../images/<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" class="product-img">
                            <p class="product-name"><?= htmlspecialchars($row['name']) ?></p>
                            <p class="product-price"><?= number_format($row['price'], 0, ',', '.') ?> đ</p>
                            <a href="product_detail.php?id=<?= $row['id'] ?>" class="view-detail-btn">Xem chi tiết</a>
                            <form method="POST" action="cart.php">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <input type="hidden" name="name" value="<?= htmlspecialchars($row['name']) ?>">
                                <input type="hidden" name="price" value="<?= $row['price'] ?>">
                                <input type="hidden" name="image" value="<?= htmlspecialchars($row['image_url']) ?>">
                                <button type="submit" name="add_to_cart" class="buy-now-btn">Mua ngay</button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>Không có sản phẩm bán chạy nào.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>
