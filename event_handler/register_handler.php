<?php
session_start();

// Tạo CSRF token nếu chưa có
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_submit'])) {
    // Lấy dữ liệu và làm sạch
    $name     = trim($_POST['name'] ?? '');
    $dob      = $_POST['dob'] ?? '';
    $gender   = $_POST['gender'] ?? '';
    $phone    = trim($_POST['phone'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';

    // Kiểm tra CSRF token
    if (!hash_equals($_SESSION['csrf_token'], $csrf_token)) {
        $_SESSION['register_error'] = "Yêu cầu không hợp lệ (CSRF)";
        header("Location: /clarin-cosmetic/public/index.php");
        exit;
    }

    // Kiểm tra dữ liệu đầu vào
    if ($password !== $confirm_password) {
        $_SESSION['register_error'] = "Mật khẩu không khớp.";
        header("Location: /clarin-cosmetic/public/index.php");
        exit;
    }

    if (strlen($password) < 6) {
        $_SESSION['register_error'] = "Mật khẩu phải có ít nhất 6 ký tự.";
        header("Location: /clarin-cosmetic/public/index.php");
        exit;
    }

    // Kết nối DB
    $conn = new mysqli("localhost", "root", "", "clarins_cosmetics");
    $conn->set_charset("utf8");

    if ($conn->connect_error) {
        die("Kết nối thất bại: " . $conn->connect_error);
    }

    // Kiểm tra trùng email
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $_SESSION['register_error'] = "Email đã được sử dụng.";
        $stmt->close();
        $conn->close();
        header("Location: /clarin-cosmetic/public/index.php");
        exit;
    }
    $stmt->close();

    // Hash mật khẩu
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Các giá trị mặc định khác
    $role = 'user';
    $status = '1'; // 1 = active
    $logged_in = 0;
    $created_at = date("Y-m-d H:i:s");
    $updated_at = $created_at;

    // Thêm vào DB
    $stmt = $conn->prepare("INSERT INTO users (name, dob, gender, phone, email, role, status, password, create_at, update_at, logged_in) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssssi", $name, $dob, $gender, $phone, $email, $role, $status, $hashed_password, $created_at, $updated_at, $logged_in);

    if ($stmt->execute()) {
        $_SESSION['user_id'] = $stmt->insert_id;
        $stmt->close();
        $conn->close();
        header("Location: /clarin-cosmetic/public/index.php");
        exit;
    } else {
        $_SESSION['register_error'] = "Lỗi khi đăng ký: " . $stmt->error;
        $stmt->close();
        $conn->close();
        header("Location: /clarin-cosmetic/public/index.php");
        exit;
    }
} else {
    header("Location: /clarin-cosmetic/public/index.php");
    exit;
}
