<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $dob = $_POST['dob'];
    $gender = (int)$_POST['gender'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Mật khẩu xác nhận không khớp!";
    } else {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $now = date('Y-m-d H:i:s');
            $role = 0;
            $status = 1;

            $sql = mysqli_query($con, "SELECT * FROM users WHERE email = '$email'");
            if (mysqli_num_rows($sql) > 0) {
                $_SESSION['error'] = "Email đã tồn tại!";
            } else {
                $stmt = $con->prepare("INSERT INTO users 
                    (name, dob, gender, phone, email, password, role, status, create_at, update_at, logged_in)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

          
                if (!$stmt) {
                    die("Prepare failed: (" . $con->errno . ") " . $con->error);
                }

                $stmt->bind_param("ssisssiiiss", 
                    $name, $dob, $gender, $phone, $email, $hashedPassword, 
                    $role, $status, $now, $now, $now
                );

                if ($stmt->execute()) {
                    $_SESSION['success'] = "Đăng ký thành công! ";
                    header("Location: ../duan/public/index.php");
                    exit();
                } else {
                    $_SESSION['error'] = "Lỗi khi đăng ký: " . $stmt->error;
                }
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo "Lỗi: " . $e->getMessage();
        }
    }
}
?>




<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đăng ký - Clarins Cosmetic</title>
    <link rel="stylesheet" href="style.css"> <!-- Link tới CSS -->
</head>

<body>

    <div class="login-container">
        <h2>Tạo tài khoản mới</h2>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="error-message">
                <?php
                echo $_SESSION['error'];
                unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Tên:</label>
                <input type="text" id="name" name="name" required placeholder="Nhập tên của bạn">
            </div>
            <div class="form-group">
            <label for="dob">Ngày sinh:</label>
            <input type="date" id="dob" name="dob" required>
            </div>

            <div class="form-group">
            <label for="gender">Giới tính:</label>
            <select name="gender" id="gender" required>
            <option value="0">Nam</option>
            <option value="1">Nữ</option>
            </select>
            </div>

            <div class="form-group">
            <label for="phone">Số điện thoại:</label>
            <input type="text" id="phone" name="phone" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required placeholder="Nhập email">
            </div>

            <div class="form-group">
                <label for="password">Mật khẩu:</label>
                <input type="password" id="password" name="password" required placeholder="Nhập mật khẩu">
            </div>

            <div class="form-group">
                <label for="password">Mật khẩu:</label>
                <input type="password" name="confirm_password" required placeholder="Nhập lại mật khẩu">
            </div>

            <button type="submit" class="btn-login">Đăng ký</button>
        </form>
    </div>

</body>

</html>