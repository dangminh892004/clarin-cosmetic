<?php
session_start();
$conn = new mysqli("localhost", "root", "", "clarins_cosmetics");
$conn->set_charset("utf8");

$category_id = 0;
$sql = "SELECT id FROM categories WHERE LOWER(name) = 'face' AND status = 1 LIMIT 1";
if ($res = $conn->query($sql)) {
    if ($row = $res->fetch_assoc()) {
        $category_id = (int)$row['id'];
    }
    $res->free();
}

$product_list = [];
if ($category_id > 0) {
    $sql = "SELECT * FROM products WHERE category_id = $category_id ORDER BY id DESC";
    if ($res = $conn->query($sql)) {
        while ($row = $res->fetch_assoc()) {
            $product_list[] = $row;
        }
        $res->free();
    }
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
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Face Skincare Products - Clarins Cosmetic</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <nav class="navbar">
        <div class="container">
            <div class="header-navbar">
                <div class="header-navbartop__search">
                    <img src="../images/search_icon.svg" alt="search" class="header-navbartop__search--searchicon" />
                    <input type="text" placeholder="search" id="searchInput" class="header-navbartop__search--searchinput" />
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

    <main>
        <div class="banner-container">
            <img src="../images/faceface.png" alt="Banner Clarins">
        </div>
        <section class="product-list-section">
            <!-- <h2 class="expertise-title">Face Skincare Products</h2> -->
            <div class="product-list">
                <?php if (!empty($product_list)): ?>
                    <?php foreach ($product_list as $row):
                        $id = (int)$row['id'];
                        $name = htmlspecialchars($row['name']);
                        $priceRaw = (float)$row['price'];
                        $price = number_format($priceRaw, 0, ',', '.');
                        $image = $row['image_url'];
                        $imageArr = json_decode($image, true);
                    ?>
                        <div class="product-item">
                            <img src="<?= $imageArr[0] ?? "" ?>" alt="<?= $name ?>" class="product-img">
                            <p class="product-name"><?= $name ?? "" ?></p>
                            <p class="product-price"><?= $price ?? "0" ?> VNĐ</p>
                            <a href="product_detail.php?id=<?= $id ?? 0 ?>" class="view-detail-btn">More Details</a>
                            <form method="POST" action="index.php">
                                <input type="hidden" name="id" value="<?= $id ?? 0 ?>">
                                <input type="hidden" name="name" value="<?= $name ?? "" ?>">
                                <input type="hidden" name="price" value="<?= $priceRaw ?? 0 ?>">
                                <input type="hidden" name="image" value="<?= $image ?? "" ?>">
                                <button type="submit" name="add_to_cart" class="buy-now-btn">Buy Now</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-products">No Products Yet</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <!-- Footer -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <footer class="footer py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4">
                    <h6 class="fw-bold">Customer Service</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.php">Our Story</a></li>
                        <li><a href="contact_us.php">Contact Us</a></li>
                        <li><a href="shipping_policy.php">Shipping Policy</a></li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="text-center mb-3">
                <a href="https://www.visa.com/" target="_blank" rel="noopener">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/4/41/Visa_Logo.png" alt="Visa" width="40" class="mx-2">
                </a>
                <a href="https://www.mastercard.com/" target="_blank" rel="noopener">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Mastercard-logo.png" alt="Mastercard" width="40" class="mx-2">
                </a>
                <a href="https://www.americanexpress.com/" target="_blank" rel="noopener">
                    <img src="https://www.svgrepo.com/show/122382/american-express-logo.svg" alt="American Express" width="40" class="mx-2">
                </a>
                <a href="https://www.discover.com/" target="_blank" rel="noopener">
                    <img src="https://cdn.worldvectorlogo.com/logos/discover-card.svg" alt="Discover" width="40" class="mx-2">
                </a>
                <a href="https://www.paypal.com/" target="_blank" rel="noopener">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" alt="PayPal" width="40" class="mx-2">
                </a>
                <a href="https://www.apple.com/apple-pay/" target="_blank" rel="noopener">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg" alt="Apple Pay" width="40" class="mx-2">
                </a>
                <a href="https://www.afterpay.com/" target="_blank" rel="noopener">
                    <img src="https://cdn.worldvectorlogo.com/logos/afterpay.svg" alt="Afterpay" width="40" class="mx-2">
                </a>
            </div>
            <p class="text-center text-muted">&copy; 2025 Clarins USA. All rights reserved.</p>
            <?php include 'ticker.php'; ?>
        </div>
    </footer>

    
</body>
</html>