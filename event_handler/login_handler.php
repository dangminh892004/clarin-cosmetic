<?php
session_start();
require_once("../db.php");

// Kiểm tra CSRF token
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("CSRF token không hợp lệ");
}

// Lấy dữ liệu từ form
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    die("Vui lòng nhập đầy đủ thông tin");
}

// Truy vấn DB để lấy thông tin người dùng
$stmt = $con->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if ($user['status'] != 1) {
        die("Tài khoản bị vô hiệu hóa");
    }

    // So sánh mật khẩu
    if ($user && password_verify($password, $user['password'])) {
        // Lưu session
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $user['id'],
            'role' => $user['role'],
            'name' => $user['name']
        ];


        if ($_SESSION['user_role'] = 0) { // 0 = admin
            header("Location: ../admin/admin_dashboard.php");
        } else {
            header("Location: ../public/index.php");
        }

        // Cập nhật trạng thái đăng nhập + thời gian cập nhật
        $updateSql = "UPDATE users SET logged_in = NOW(), update_at = NOW() WHERE id = ?";
        $updateStmt = $con->prepare($updateSql);
        $updateStmt->bind_param("i", $user['id']);
        $updateStmt->execute();
        // header("Location: ../public/index.php"); // <-- chuyển hướng sau đăng nhập
        exit;
    } else {
        die("Mật khẩu không đúng");
    }
} else {
    die("Email không tồn tại");
}
