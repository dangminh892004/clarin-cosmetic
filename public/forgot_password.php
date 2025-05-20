<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'] ?? '';

    // Kết nối DB
    $conn = new mysqli("localhost", "root", "", "quanlysanpham");
    $conn->set_charset("utf8");

    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Ở đây bạn có thể gửi email chứa link reset, hoặc hiển thị form đổi mật khẩu luôn
        echo "<script>alert('Chúng tôi đã gửi hướng dẫn đổi mật khẩu vào email của bạn (demo).'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Tên đăng nhập không tồn tại');</script>";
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
        <input type="text" name="email" required>
        <button type="submit">Gửi yêu cầu</button>
    </form>
</body>
</html>
