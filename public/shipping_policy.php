<?php
session_start();
include '../db.php';
$is_logged_in = isset($_SESSION['user']);
$user_name = $is_logged_in ? $_SESSION['user']['name'] : '';
$total_quantity = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Shipping Policy - Clarins</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff;
            color: #222;
        }

        .container_m {
            max-width: 700px;
            margin: 40px auto;
            padding: 24px;
            background: #f9f9f9;
            border-radius: 10px;
        }

        h2 {
            color: #b30059;
            margin-bottom: 18px;
        }

        .shipping-policy {
            background: #ffe0e6;
            padding: 18px;
            border-radius: 8px;
        }

        ul {
            margin: 0 0 12px 18px;
        }
    </style>
</head>

<body>
    <!-- Thanh điều hướng -->
    <nav class="navbar">
        <div class="container">
            <div class="header-navbar">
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
                <!-- <div class="visitor-counter">
                    <?php include 'visitor_counter.php'; ?>
                </div> -->
            </div>
        </div>
    </nav>
    <div class="container_m">
        <h2>Shipping Policy</h2>
        <div class="shipping-policy">
            <ul>
                <li><strong>Delivery Area:</strong> Nationwide Delivery.</li>
                <li><strong>Delivery Time:</strong> 2-5 Working Days Depending on Area.</li>
                <li><strong>Shipping Fee:</strong> Free Shipping For Orders over 1,000,000 VND. Orders under this amount have a shipping fee of 30,000 VND.</li>
                <li><strong>Exchange/Return:</strong> Returns within 7 days if product is defective or delivered incorrectly.</li>
                <li><strong>Shipping partners:</strong> Fast delivery, Viettel Post, J&T Express.</li>
            </ul>
            <p>For any shipping inquiries <br> please contact us via <a href="contact_us.php" style="text-decoration:none;">Contact Form</a> or Hotline: <b>02432019085</b>.</p>
        </div>
    </div>
    <!-- Footer -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <footer class="footer py-5">
        <div class="container">
            <div class="row">
                <!-- Customer Service -->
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