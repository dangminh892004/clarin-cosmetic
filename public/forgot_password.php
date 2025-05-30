<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Lấy dữ liệu từ form input name="email"
    $email = $_POST['email'] ?? '';

    // Kết nối DB
    $conn = new mysqli("localhost", "root", "", "clarins_cosmetics");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->set_charset("utf8");

    // Chuẩn bị câu truy vấn
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    if (!$stmt) {
        die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }
    
    // Gán tham số
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Email tồn tại, có thể gửi email hướng dẫn reset hoặc hiện form đổi mật khẩu
        echo "<script>alert('Chúng tôi đã gửi hướng dẫn đổi mật khẩu vào email của bạn (demo).'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Email không tồn tại');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quên mật khẩu</title>
</head>
<body>
    <h2>Quên mật khẩu</h2>
    <form method="POST" action="">
        <label for="email">Email:</label>
        <input type="text" id="email" name="email" required>
        <button type="submit">Gửi yêu cầu</button>
    </form>
</body>
</html>
