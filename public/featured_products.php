<?php
session_start();
include '../db.php';

$is_logged_in = isset($_SESSION['user_id']);
$user_name = ($is_logged_in && isset($_SESSION['user_name'])) ? $_SESSION['user_name'] : '';
$total_quantity = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;

// Lấy danh sách sản phẩm bán chạy
$sql = "SELECT * FROM products ORDER BY sold DESC LIMIT 12";
$result = $conn->query($sql);

$product_list = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $product_list[] = $row;
    }
}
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
                        <li><a href="index.php">Home</a></li>
                        <li><a href="featured_products.php">Best Seller</a></li>
                    </ul>
                </div>

                <a href="index.php" class="logo">
                    <img src="../images/logo.png" alt="Clarins Logo" class="logo-img">
                </a>
                <div class="navbar-icons">
                <?php if ($is_logged_in): ?>
                    <span class="user-greeting">Hello, <?= htmlspecialchars($user_name) ?>!</span>
                    <a href="../logout.php" class="icon"><i class="fas fa-sign-out-alt"></i> Log Out</a>
                <?php else: ?>
                    <a href="javascript:void(0);" class="icon" onclick="openLoginPopup()">
                        <i class="fas fa-user"></i> Login
                    </a>
                    <a href="javascript:void(0);" class="icon" onclick="openRegisterPopup()">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                <?php endif; ?>
                <a href="javascript:void(0);" class="icon" onclick="openCartPopup()">
                    <i class="fas fa-shopping-cart"></i> Cart (<?= $total_quantity ?>)
                </a>
            </div>
            </div>
        </nav>
</header>

<main>
    <h2 class="section-title">Best Seller</h2>
    <section class="featured-products">
        <div class="product-list">
            <?php if (!empty($product_list)): ?>
                <?php foreach ($product_list as $row):
                    $id = (int)$row['id'];
                    $name = htmlspecialchars($row['name']);
                    $price = number_format((float)$row['price'], 0, ',', '.');

                    // Xử lý ảnh sản phẩm
                    $image_raw = $row['image_url'];
                    $image_array = json_decode($image_raw, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($image_array) && count($image_array) > 0) {
                        $imageSrc = $image_array[0];
                    } else {
                        $imageSrc = $image_raw;
                    }

                    // Phân biệt ảnh URL hay ảnh trong thư mục /images
                    $imageFullPath = (strpos($imageSrc, 'http') === 0) ? $imageSrc : '../images/' . $imageSrc;
                    ?>
                    <div class="product-item">
                        <img src="<?= htmlspecialchars($imageFullPath) ?>" alt="Ảnh sản phẩm <?= $name ?>" class="product-img">
                        <p class="product-name"><?= $name ?></p>
                        <p class="product-price"><?= $price ?> đ</p>
                        <a href="product_detail.php?id=<?= $id ?>" class="view-detail-btn">More Details</a>
                        <form method="POST" action="cart.php">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <input type="hidden" name="name" value="<?= $name ?>">
                            <input type="hidden" name="price" value="<?= (float)$row['price'] ?>">
                            <input type="hidden" name="image" value="<?= htmlspecialchars($imageSrc) ?>">
                            <button type="submit" name="add_to_cart" class="buy-now-btn">Buy Now</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>There are no best selling products.</p>
            <?php endif; ?>
        </div>
    </section>
</main>
</body>
</html>
