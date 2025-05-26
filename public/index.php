<?php
session_start();

if (isset($_POST['login_submit'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Kết nối DB 
    $conn = new mysqli("localhost", "root", "", "clarins_cosmetics");
    $conn->set_charset("utf8");

    if ($conn->connect_error) {
        die("Kết nối thất bại: " . $conn->connect_error);
    }

    // Truy vấn người dùng theo email
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['id'] = $id;
            $_SESSION['name'] = $name;
            header("Location: index.php");
            exit;
        } else {
            echo "<script>alert('Mật khẩu không đúng');</script>";
        }
    } else {
        echo "<script>alert('Email không tồn tại');</script>";
    }

    $stmt->close();
    $conn->close();
}

// Kiểm tra đăng nhập
$is_logged_in = isset($_SESSION['id']);
$user_name = $_SESSION['name'] ?? '';

// Tính tổng sản phẩm
$total_quantity = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total_quantity += $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Clarins Cosmetic</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>

    <!-- Thanh điều hướng -->
     <nav class="navbar">
            <div class="container">
                <ul class="navbar-links">
                    <li><a href="index.php">Trang Chủ</a></li>
                    <li><a href="featured_products.php">Sản phẩm bán chạy</a></li>

                </ul>
                <a href="index.php" class="logo">
                    <img src="../images/logo.jpeg" alt="Clarins Logo" class="logo-img">
                </a>
                <div class="navbar-icons">
                    <?php if ($is_logged_in): ?>
                       <span class="user-greeting">
                            Xin chào, <?= $user_name ?>!
                        </span>
                        <a href="../logout.php" class="icon"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a>
                    <?php else: ?>
                        <a href="javascript:void(0);" class="icon" onclick="openLoginPopup()">
                        <i class="fas fa-user"></i> Đăng nhập
                    </a>
                        <a href="../register.php" class="icon"><i class="fas fa-user-plus"></i> Đăng ký</a>
                    <?php endif; ?>
                    <a href="javascript:void(0);" class="icon" onclick="openCartPopup()">
                        <i class="fas fa-shopping-cart"></i> Giỏ hàng (<?= $total_quantity ?>)
                    </a>
                </div>
            </div>
        </nav>

    
    <main>
    
        <div class="banner-container">
            <img src="../images/main.jpeg" alt="Banner Clarins">
        </div>
        <section class="expertise-section">
            <h2 class="expertise-title">Your skin. Our expertise.</h2>
            <p class="expertise-desc">DISCOVER OUR PLANT-POWERED FORMULAS</p>
            <div class="expertise-categories">
                <div class="expertise-item">
                    <img src="../images/face.jpeg" alt="Face" class="expertise-img">
                    <div class="expertise-label">FACE</div>
                    <a href="#" class="expertise-link">SHOP NOW</a>
                </div>
                <div class="expertise-item">
                    <img src="../images/makeup.jpeg" alt="Makeup" class="expertise-img">
                    <div class="expertise-label">MAKEUP</div>
                    <a href="#" class="expertise-link">SHOP NOW</a>
                </div>
                <div class="expertise-item">
                    <img src="../images/body.jpeg" alt="Body" class="expertise-img">
                    <div class="expertise-label">BODY</div>
                    <a href="#" class="expertise-link">SHOP NOW</a>
                </div>
                <div class="expertise-item">
                    <img src="../images/men.jpeg" alt="Men" class="expertise-img">
                    <div class="expertise-label">MEN</div>
                    <a href="#" class="expertise-link">SHOP NOW</a>
                </div>
            </div>
        </section>

        <!-- Sản phẩm -->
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

            <div class="product-item">
                <img src="../images/uv.jpg" alt="Sản phẩm 3" class="product-img">
                <p class="product-name">Sản phẩm 3</p>
                <p class="product-price">700,000 VNĐ</p>
                <a href="product_detail.php?id=3" class="view-detail-btn">Xem chi tiết</a>
                <form method="POST" action="cart.php">
                    <input type="hidden" name="id" value="3">
                    <input type="hidden" name="name" value="Sản phẩm 3">
                    <input type="hidden" name="price" value="700000">
                    <input type="hidden" name="image" value="../images/uv.jpg">
                    <button type="submit" name="add_to_cart" class="buy-now-btn">Mua ngay</button>
                </form>
            </div>
        </section>

        <section class="why-earthly-section">
            <h2 class="why-earthly-title">Why Earthly?</h2>
            <div class="why-earthly-content">
                <div class="why-earthly-text">
                    <p>shop 6,000+ wholesome skincare, organic products and beauty product curated just for 22+ middle to high income background womens.</p>
                    <p>we offering beauty products and essential skincare items for women made from purely natural ingredients, taken from the earth’s crust.</p>
                    <p>we are provide their customers with products made out of 100% natural ingredients with no side effects unlike their competitors.</p>
                </div>
                <div class="why-earthly-image">
                    <img src="../images/good-skin-club.jpeg" alt="Good Skin Club">
                </div>
            </div>
        </section>

        <section class="instagram-section">
            <h2 class="instagram-title">Products and discounts on Instagram</h2>
            <div class="instagram-gallery">
                <img src="../images/insta1.jpg" alt="Instagram 1">
                <img src="../images/insta2.jpg" alt="Instagram 2">
                <img src="../images/insta3.jpg" alt="Instagram 3">
                <img src="../images/insta4.jpg" alt="Instagram 4">
                <img src="../images/insta5.jpg" alt="Instagram 5">
                <img src="../images/insta6.jpg" alt="Instagram 6">
            </div>
        </section>
    </main>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Footer -->                  
    <footer class="footer py-5">
        <div class="container">
            <div class="row">
                <!-- Customer Service -->
                <div class="col-md-3 mb-4">
                    <h6 class="fw-bold">Customer Service</h6>
                    <ul class="list-unstyled">
                        <li><a href="index.php">Our Story</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                        <li><a href="track_order.php">Track My Order</a></li>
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
        </div>
    </footer>

   

    <!-- Popup Cart -->
    <div id="cartPopup" class="popup" style="display:none;">
        <div class="popup-content" id="popupContent"></div>
        <span class="close" onclick="closeCartPopup()">&times;</span>
    </div>

    <!-- JS -->
    <script>
        // Mở popup
        function openCartPopup() {
            fetch('cart.php')
                .then(response => response.text())
                .then(html => {
                    document.getElementById('popupContent').innerHTML = html;
                    document.getElementById('cartPopup').style.display = 'flex';
                });
        }

        // Đóng popup
        function closeCartPopup() {
            document.getElementById('cartPopup').style.display = 'none';
        }

        // Nếu click ra ngoài popup-content thì đóng popup
        window.addEventListener('click', function(event) {
            var popup = document.getElementById('cartPopup');
            var popupContent = document.getElementById('popupContent');
            if (event.target === popup) {
                closeCartPopup();
            }
        });

        // Đăng nhập popup
        function openLoginPopup() {
            document.getElementById('loginPopup').style.display = 'flex';
        }

        function closeLoginPopup() {
            document.getElementById('loginPopup').style.display = 'none';
        }

        // Đóng khi click ngoài popup
        window.addEventListener('click', function(event) {
            const popup = document.getElementById('loginPopup');
            const content = document.querySelector('#loginPopup .popup-content');
            if (event.target === popup) {
                closeLoginPopup();
            }
        });
    </script>

    <!-- CSS Popup -->
    <style>
    .popup {
        position: fixed;
        top: 0; left: 0;
        width: 100vw; height: 100vh;
        background: rgba(0, 0, 0, 0.65);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        backdrop-filter: blur(5px); /* tạo hiệu ứng mờ nền */
        animation: fadeInPopup 0.3s ease forwards;
    }

    @keyframes fadeInPopup {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .popup-content {
        background: #fff;
        border-radius: 12px;
        padding: 30px 25px;
        width: 90%;
        max-width: 600px;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        position: relative;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
        transition: transform 0.3s ease;
        transform: translateY(0);
    }

    .popup-content::-webkit-scrollbar {
        width: 8px;
    }
    .popup-content::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    .popup-content::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }
    .popup-content::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    .close {
        position: absolute;
        top: 15px;
        right: 20px;
        font-size: 28px;
        font-weight: bold;
        color: #666;
        cursor: pointer;
        transition: color 0.2s ease;
        user-select: none;
    }

    .close:hover {
        color: #e74c3c;
    }
</style>


    <!-- Popup Đăng nhập -->
    <div id="loginPopup" class="popup" style="display:none;">
        <div class="popup-content">
            <span class="close" onclick="closeLoginPopup()">&times;</span>
            <h2>Đăng nhập</h2>
            <form method="POST" action="">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Mật khẩu" required>
                <button type="submit" name="login_submit">Đăng nhập</button>
                <p style="margin-top: 10px;">
                    <a href="forgot_password.php">Quên mật khẩu?</a>
                </p>
            </form>
        </div>
    </div>

</body>

</html>