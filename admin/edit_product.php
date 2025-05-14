<?php
session_start();
include '../db.php';

// Kiểm tra quyền truy cập
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    // header("Location: ../login.php");
    // header("Location: " . dirname(__DIR__) . "/login.php"); // Làm thế này để tránh bị lỗi không tìm thấy file phải sửa đi sửa lại nhiều lần
    header("Location: " . dirname(__DIR__) . "/public/index.php"); // Còn em thì sẽ redirect tới thẳng index, chứ không cần thiết phải vào login
    exit;
}

// Kiểm tra và xử lý ID sản phẩm
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($product_id <= 0) {
    die("ID sản phẩm không hợp lệ");
}

// Truy vấn sản phẩm từ cơ sở dữ liệu
$product = $conn->query("SELECT * FROM products WHERE product_id = $product_id")->fetch_assoc();
if (!$product) {
    die("Không tìm thấy sản phẩm với ID này");
}

// Xử lý cập nhật sản phẩm
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $description = $_POST['description'] ?? '';
    $image_url = $_POST['image_url'] ?? '';
    $category = $_POST['category'] ?? '';
    $is_top_selling = isset($_POST['is_top_selling']) ? 1 : 0;

    // Kiểm tra và xử lý dữ liệu nhập vào (bảo mật)
    $name = $conn->real_escape_string($name);
    $price = floatval($price);
    $description = $conn->real_escape_string($description);
    $image_url = $conn->real_escape_string($image_url);
    $category = $conn->real_escape_string($category);

    $sql = "UPDATE products 
    SET name = '$name', price = '$price', description = '$description', image_url = '$image_url', category = '$category', is_top_selling = '$is_top_selling' 
    WHERE product_id = $product_id";

    // if ($conn->query($sql) === TRUE) {
    //     $_SESSION['message'] = "Sản phẩm đã được cập nhật!";
    //     header("Location: products.php");
    //     exit();
    // } else {
    //     $_SESSION['error'] = "Lỗi: " . $conn->error;
    // }

    // Thêm try-catch để xử lý lỗi
    // Bắt lỗi SQL
    try {
        if ($conn->query($sql) === TRUE) {
            $_SESSION['message'] = "Sản phẩm đã được cập nhật!";
            header("Location: products.php");
            exit();
        } else {
            $_SESSION['error'] = "Lỗi: " . $conn->error;
        }
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        exit(json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]));
    }
}
?>

<h2>Chỉnh sửa sản phẩm</h2>
<form method="POST" action="">
    Tên sản phẩm: <input type="text" name="name" value="<?= htmlspecialchars($product['name'] ?? '') ?>" required><br>
    Giá: <input type="number" name="price" value="<?= htmlspecialchars($product['price'] ?? '') ?>" required><br>
    Mô tả: <textarea name="description"><?= htmlspecialchars($product['description'] ?? '') ?></textarea><br>
    URL ảnh: <input type="text" name="image_url" value="<?= htmlspecialchars($product['image_url'] ?? '') ?>" required><br>
    Danh mục: <input type="text" name="category" value="<?= htmlspecialchars($product['category'] ?? '') ?>" required><br>
    Bán chạy: <input type="checkbox" name="is_top_selling" value="1" <?= isset($product['is_top_selling']) && $product['is_top_selling'] == 1 ? 'checked' : '' ?>><br>
    <button type="submit">Cập nhật</button>
</form>