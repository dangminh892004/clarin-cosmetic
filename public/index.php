<?php
session_start();
$conn = new mysqli("localhost", "root", "", "clarins_cosmetics");
$conn->set_charset("utf8");
require_once __DIR__ . '/../DAO/UserDAO.php';
use Src\DAO\UserDAO;

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Khởi tạo giỏ hàng nếu chưa có
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Xử lý thêm sản phẩm vào giỏ
if (isset($_POST['add_to_cart'])) {
    $id = intval($_POST['id']);
    $stmt = $conn->prepare("SELECT id, name, price, image_url, stock_quantity FROM products WHERE id = ? AND status = 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $product_id = $row['id'];
        $found = false;

        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product_id) {
                if ($item['quantity'] < $row['stock_quantity']) {
                    $item['quantity']++;
                }
                $found = true;
                break;
            }
        }
        unset($item); // rất quan trọng sau foreach dùng reference

        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'price' => $row['price'],
                'image' => $row['image_url'],
                'quantity' => 1
            ];
        }

        header("Location: index.php");
        exit();
    } else {
        echo "<script>alert('Sản phẩm không tồn tại hoặc ngừng kinh doanh!'); window.location.href='index.php';</script>";
        exit();
    }

    $stmt->close();
}

// Xoá sản phẩm khỏi giỏ
if (isset($_GET['remove'])) {
    $index = intval($_GET['remove']);
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex lại chỉ số
    }
    header("Location: index.php");
    exit();
}

// Cập nhật số lượng sản phẩm trong giỏ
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

    // Trả về HTML mới cho popup
    include 'cart_content.php';
    exit();
}

// Tính tổng tiền giỏ hàng
$total_price = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_price += $item['price'] * $item['quantity'];
}


// --- Xử lý đăng nhập ---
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
            echo "<script>alert('Mật khẩu không đúng');</script>";
        }
    } else {
        echo "<script>alert('Email không tồn tại');</script>";
    }
    $stmt->close();
}

// --- Xử lý đăng ký ---
if (isset($_POST['register_submit'])) {
    $name = trim($_POST['name'] ?? '');
    $dob = $_POST['dob'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm_password) {
        echo "<script>alert('Mật khẩu không khớp'); window.location.href='index.php';</script>";
        exit;
    }

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<script>alert('Email đã tồn tại'); window.location.href='index.php';</script>";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $insert = $conn->prepare(
            "INSERT INTO users (name, dob, gender, phone, email, password, role, status, create_at, update_at, logged_in)
            VALUES (?, ?, ?, ?, ?, ?, 1, 1, NOW(), NOW(), 0)"
        );
        $insert->bind_param("ssssss", $name, $dob, $gender, $phone, $email, $hashed_password);

        if ($insert->execute()) {
            echo "<script>alert('Đăng ký thành công!'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Lỗi đăng ký');</script>";
        }
        $insert->close();
    }
    $stmt->close();
}


// --- Lấy danh sách sản phẩm mới nhất ---
$product_list = [];
$sql = "SELECT * FROM products ORDER BY id DESC LIMIT 12";
if ($res = $conn->query($sql)) {
    while ($row = $res->fetch_assoc()) {
        $product_list[] = $row;
    }
    $res->free();
}
$conn->close();

// Trạng thái đăng nhập
$is_logged_in = isset($_SESSION['id']);
$user_name = $_SESSION['name'] ?? '';

// Tổng số lượng sản phẩm
$total_quantity = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_quantity += $item['quantity'];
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
                <div class="visitor-counter">
                    <?php include 'visitor_counter.php'; ?>
                </div>
            </div>
            </div>
        </nav>


    <main>

        <div class="banner-container">
            <img src="../images/main.png" alt="Banner Clarins">
        </div>
        <section class="expertise-section">
            <h2 class="expertise-title">Your skin. Our expertise.</h2>
            <p class="expertise-desc">DISCOVER OUR PLANT-POWERED FORMULAS</p>
            <div class="expertise-categories">
                <<div class="expertise-item">
                    <img src="../images/face.png" alt="Face" class="expertise-img">
                    <div class="expertise-label">FACE</div>
                    <a href="face_products.php" class="expertise-link">SHOP NOW</a>
                </div>
                <div class="expertise-item">
                    <img src="../images/makeup.png" alt="Makeup" class="expertise-img">
                    <div class="expertise-label">MAKEUP</div>
                    <a href="makeup_products.php" class="expertise-link">SHOP NOW</a>
                </div>
                <div class="expertise-item">
                    <img src="../images/body.png" alt="Body" class="expertise-img">
                    <div class="expertise-label">BODY</div>
                    <a href="body_products.php" class="expertise-link">SHOP NOW</a>
                </div>
                <div class="expertise-item">
                    <img src="../images/men.png" alt="Men" class="expertise-img">
                    <div class="expertise-label">MEN</div>
                    <a href="men_products.php" class="expertise-link">SHOP NOW</a>
                </div>
            </div>
        </section>
       <!-- Sản phẩm nổi bật -->
  <section class="featured-products">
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
        <a href="product_detail.php?id=<?= $id ?? 0 ?>" class="view-detail-btn">More Details</Details></a>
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
  </section> 
     
      

        <section class="why-earthly-section">
            <h2 class="why-earthly-title">Why Earthly?</h2>
            <div class="why-earthly-content">
                <div class="why-earthly-text">
                    <p>Shop 6,000+ wholesome skincare, organic products and beauty product curated just for 22+ middle to high income background womens.</p>
                    <p>We offering beauty products and essential skincare items for women made from purely natural ingredients, taken from the earth’s crust.</p>
                    <p>We are provide their customers with products made out of 100% natural ingredients with no side effects unlike their competitors.</p>
                </div>
                <div class="why-earthly-image">
                    <img src="../images/good-skin-club.png" alt="Good Skin Club">
                </div>
            </div>
        </section>

        <section class="instagram-section">
            <h2 class="instagram-title">Products and discounts on Instagram</h2>
            <div class="instagram-gallery">
                <img src="../images/ig1.png" alt="Instagram 1">
                <img src="../images/ig2.png" alt="Instagram 2">
                <img src="../images/ig3.png" alt="Instagram 3">
                <img src="../images/ig4.png" alt="Instagram 4">
                <img src="../images/ig5.png" alt="Instagram 5">
                <img src="../images/ig6.png" alt="Instagram 6">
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
            <?php include 'ticker.php'; ?>
        </div>
    </footer>



    <!-- Popup Cart -->
<div id="cartPopup" class="popup" style="display:none;">
    <div class="popup-content" id="popupContent"></div>
    <span class="close" onclick="closeCartPopup()">&times;</span>
</div>

<!-- JavaScript -->
<script>
    // Mở popup giỏ hàng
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
                console.error('Lỗi tải giỏ hàng:', error);
            });
    }

    // Đóng popup
    function closeCartPopup() {
        document.getElementById('cartPopup').style.display = 'none';
    }

    // Đóng khi click ra ngoài popup-content
    window.addEventListener('click', function(event) {
        const popup = document.getElementById('cartPopup');
        const popupContent = document.getElementById('popupContent');
        if (event.target === popup) {
            closeCartPopup();
        }
    });

    // Cập nhật số lượng sản phẩm trong giỏ qua Ajax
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
            console.error('Lỗi cập nhật giỏ hàng:', error);
        });
    }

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

        // Đăng ký popup
        function openRegisterPopup() {
            document.getElementById('registerPopup').style.display = 'flex';
        }

        function closeRegisterPopup() {
            document.getElementById('registerPopup').style.display = 'none';
        }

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

        /* Responsive (mobile chỉnh nhỏ hơn) */
        @media screen and (max-width: 480px) {
            .popup-content {
                padding: 25px 20px;
                max-width: 95%;
            }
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

    <!-- Popup Đăng ký -->
    <div id="registerPopup" class="popup" style="display:none;">
        <div class="popup-content">
            <span class="close" onclick="closeRegisterPopup()">&times;</span>
            <h2>Đăng ký tài khoản</h2>
            <form method="POST" action="">
                <input type="text" name="name" placeholder="Họ và tên" required><br>
                <input type="date" name="dob" placeholder="Ngày sinh" required><br>
                <select name="gender" required>
                    <option value="">Giới tính</option>
                    <option value="Male">Nam</option>
                    <option value="Female">Nữ</option>
                    <option value="Other">Khác</option>
                </select><br>
                <input type="text" name="phone" placeholder="Số điện thoại" required><br>
                <input type="email" name="email" placeholder="Email" required><br>
                <input type="password" name="password" placeholder="Mật khẩu" required><br>
                <input type="password" name="confirm_password" placeholder="Nhập lại mật khẩu" required><br>
                <button type="submit" name="register_submit">Đăng ký</button>
            </form>
        </div>

    </div>


</div>