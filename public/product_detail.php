<?php
session_start();
include '../db.php';
include '../dao/UserDAO.php';

use Src\DAO\UserDAO;

// --- Login processing ---
if (isset($_POST['login_submit'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $hashed_password, $role);
        $stmt->fetch();
        if (password_verify($password, $hashed_password)) {
            $_SESSION['id'] = $id;
            $_SESSION['name'] = $name;
            $_SESSION['role'] = $role;

            if ($role == 0) {
                (new UserDAO($conn))->updateLastLogin($id);
                header("Location: ../admin/admin-dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            echo "<script>alert('Password is incorrect');</script>";
        }
    } else {
        echo "<script>alert('Email does not exist');</script>";
    }
    $stmt->close();
}

// --- Registration processing ---
if (isset($_POST['register_submit'])) {
    $name = trim($_POST['name'] ?? '');
    $dob = $_POST['dob'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match'); window.location.href='index.php';</script>";
        exit;
    }

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<script>alert('Email already exists'); window.location.href='index.php';</script>";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $insert = $conn->prepare(
            "INSERT INTO users (name, dob, gender, phone, email, password, role, status, create_at, update_at, logged_in)
            VALUES (?, ?, ?, ?, ?, ?, 1, 1, NOW(), NOW(), 0)"
        );
        $insert->bind_param("ssssss", $name, $dob, $gender, $phone, $email, $hashed_password);

        if ($insert->execute()) {
            echo "<script>alert('Registration successful!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Registration error');</script>";
        }
        $insert->close();
    }
    $stmt->close();
}

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'add_to_cart') {
    $id = (int)($_POST['id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 1);
    $purchase_type = $_POST['purchase_type'] ?? 'one_time';
    $ship_interval = $_POST['ship_interval'] ?? null;

    if ($id > 0 && $quantity > 0) {
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $productData = $result->fetch_assoc();

        if ($productData) {
            $item = [
                'id' => $productData['id'],
                'name' => $productData['name'],
                'price' => $productData['price'],
                'quantity' => $quantity,
                'purchase_type' => $purchase_type,
                'ship_interval' => $purchase_type === 'subscription' ? $ship_interval : null,
                'image' => $productData['image_url'],
            ];

            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [
                    'image' => json_encode(['image'])
                ];
            }

            $found = false;
            foreach ($_SESSION['cart'] as &$existing) {
                if ($existing['id'] === $item['id'] && $existing['purchase_type'] === $item['purchase_type']) {
                    $existing['qty'] += $item['qty'];
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $_SESSION['cart'][] = $item;
            }

            $_SESSION['added_to_cart'] = true;
            header("Location: " . $_SERVER['REQUEST_URI']);
            exit;
        }
    }
}

// Remove product from cart
if (isset($_GET['remove'])) {
    $index = intval($_GET['remove']);
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex the index
    }
    header("Location: index.php");
    exit();
}
// Update quantity of products in cart
if (isset($_POST['update_quantity'])) {
    $index = intval($_POST['index']);
    $quantity = max(1, intval($_POST['quantity']));

    if (isset($_SESSION['cart'][$index])) {
        $product_id = $_SESSION['cart'][$index]['id'];

        $stmt = $conn->prepare("SELECT stock_quantity FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $_SESSION['cart'][$index]['quantity'] = min($quantity, $row['stock_quantity']);
        }

        $stmt->close();
    }

    // Return new HTML for the popup
    include 'cart_content.php';
    exit();
}


// Calculate total cart price
$total_price = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_price += $item['price'] * $item['quantity'];
}

// User and cart data
$is_logged_in = isset($_SESSION['id']);
$user_name = $_SESSION['name'] ?? '';
$total_quantity = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;

// Get product ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) die("Product not found.");

// Fetch product info
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Database query error: " . $conn->error);
}
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
if (!$product) die("Product not found.");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> - Clarins</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
    </style>
</head>

<body>
    <header>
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
                    <div class="visitor-counter">
                        <?php include 'visitor_counter.php'; ?>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <?php if (!empty($_SESSION['added_to_cart'])): ?>
        <script>
            const toast = document.createElement('div');
            toast.innerText = "Product added to cart successfully!";
            toast.style = "position:fixed;bottom:20px;right:20px;background:#b30059;color:#fff;padding:10px 20px;border-radius:6px;z-index:9999;";
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        </script>
        <?php unset($_SESSION['added_to_cart']); ?>
    <?php endif; ?>

    <div class="product-detail-container">
        <div class="product-image">
            <span class="best-seller">BEST SELLER</span>
            <?php
            $image_raw = $product['image_url'];
            $image_array = json_decode($image_raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($image_array) && count($image_array) > 0) {
                $imageSrc = $image_array[0];
            } else {
                $imageSrc = $image_raw;
            }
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
            <form action="" method="post">
                <input type="hidden" name="action" value="add_to_cart">
                <input type="hidden" name="id" value="<?= $product['id'] ?>">     
                <div class="quantity-select">
                    <button type="button" class="quantity-btn" onclick="changeQuantity(-1)"></button>
                    <input type="number" name="quantity" id="quantity" class="quantity-input" value="1" min="1">
                    <button type="button" class="quantity-btn" onclick="changeQuantity(1)"></button>
                </div>
                <button type="submit" class="buy-now-btn">Add to Cart</button>
            </form>
        </div>
    </div>

    <!-- Cart Popup -->
    <div id="cartPopup" class="popup" style="display:none;">
        <div class="popup-content" id="popupContent"></div>
        <span class="close" onclick="closeCartPopup()">&times;</span>
    </div>

    <!-- Login Popup -->
    <div id="loginPopup" class="popup" style="display:none;">
        <div class="popup-content">
            <span class="close" onclick="closeLoginPopup()">&times;</span>
            <h2>Login</h2>
            <form method="POST" action="">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Mật khẩu" required>
                <button type="submit" name="login_submit">Login</button>
                <p style="margin-top: 10px;">
                    <a href="forgot_password.php">Forgot Password?</a>
                </p>
            </form>
        </div>
    </div>

    <!-- Sign Up Popup -->
    <div id="registerPopup" class="popup" style="display:none;">
        <div class="popup-content">
            <span class="close" onclick="closeRegisterPopup()">&times;</span>
            <h2>Register an account</h2>
            <form method="POST" action="">
                <input type="text" name="name" placeholder="Full name" required><br>
                <input type="date" name="dob" placeholder="Date of birth" required><br>
                <select name="gender" required>
                    <option value="">Sex</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select><br>
                <input type="text" name="phone" placeholder="Phone Number" required><br>
                <input type="email" name="email" placeholder="Email" required><br>
                <input type="password" name="password" placeholder="Password" required><br>
                <input type="password" name="confirm_password" placeholder="Re-enter the password" required><br>
                <button type="submit" name="register_submit">Register</button>
            </form>
        </div>

    </div>

    <script>
        // Open shopping cart popup
        function openCartPopup() {
            fetch('cart_content.php')
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.text();
                })
                .then(html => {
                    document.getElementById('popupContent').innerHTML = html;
                    document.getElementById('cartPopup').style.display = 'flex';
                })
                .catch(error => {
                    console.error('Error updating cart:', error);
                });
        }

        // Close shopping cart popup
        function closeCartPopup() {
            document.getElementById('cartPopup').style.display = 'none';
        }

        // Close when clicking out of popup-content
        window.addEventListener('click', function(event) {
            const popup = document.getElementById('cartPopup');
            const popupContent = document.getElementById('popupContent');
            if (event.target === popup) {
                closeCartPopup();
            }
        });

        // Update quantity of products in cart via Ajax
        function updateQuantity(index, quantity) {
            fetch('index.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `update_quantity=1&index=${index}&quantity=${quantity}`
                })
                .then(response => response.text())
                .then(html => {
                    document.getElementById('popupContent').innerHTML = html;
                })
                .catch(error => {
                    console.error('Error updating cart:', error);
                });
        }

        // Login popup
        function openLoginPopup() {
            document.getElementById('loginPopup').style.display = 'flex';
        }

        // Close Login popup
        function closeLoginPopup() {
            document.getElementById('loginPopup').style.display = 'none';
        }

        // Close when clicked outside popup
        window.addEventListener('click', function(event) {
            const popup = document.getElementById('loginPopup');
            const content = document.querySelector('#loginPopup .popup-content');
            if (event.target === popup) {
                closeLoginPopup();
            }
        });

        // Register popup
        function openRegisterPopup() {
            document.getElementById('registerPopup').style.display = 'flex';
        }

        // Close Register popup
        function closeRegisterPopup() {
            document.getElementById('registerPopup').style.display = 'none';
        }

        // Close when clicked outside popup
        window.addEventListener('click', function(event) {
            const popup = document.getElementById('registerPopup');
            const content = document.querySelector('#registerPopup .popup-content');
            if (event.target === popup) {
                closeRegisterPopup();
            }
        });
    </script>

    <!-- CSS Popup -->
    <style>
        .popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            backdrop-filter: blur(4px);
            animation: fadeInPopup 0.3s ease forwards;
        }

        @keyframes fadeInPopup {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .popup-content {
            background: #fff0f4;
            border-radius: 16px;
            padding: 30px 35px;
            width: 95%;
            max-width: 450px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            position: relative;
            font-family: 'Segoe UI', sans-serif;
            color: #444;
            transition: all 0.3s ease;
            animation: slideUp 0.4s ease-out;
        }

        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .popup-content h2 {
            margin-top: 0;
            font-size: 24px;
            color: #cc3366;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .popup-content input,
        .popup-content select {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #fff;
            font-size: 15px;
            transition: 0.3s;
        }

        .popup-content input:focus,
        .popup-content select:focus {
            border-color: #cc3366;
            outline: none;
            box-shadow: 0 0 5px rgba(204, 51, 102, 0.3);
        }

        .popup-content button {
            width: 100%;
            padding: 12px;
            background: #cc3366;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .popup-content button:hover {
            background: #b32a59;
        }

        .popup-content a {
            display: block;
            text-align: center;
            margin-top: 10px;
            color: #777;
            font-size: 14px;
            text-decoration: none;
        }

        .popup-content a:hover {
            color: #cc3366;
            text-decoration: underline;
        }

        .close {
            position: absolute;
            top: 12px;
            right: 18px;
            font-size: 22px;
            color: #999;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .close:hover {
            color: #cc3366;
        }

        /* Responsive (mobile adjust smaller) */
        @media screen and (max-width: 480px) {
            .popup-content {
                padding: 25px 20px;
                max-width: 95%;
            }
        }
    </style>

</body>

</html>