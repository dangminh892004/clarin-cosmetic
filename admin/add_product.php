<?php
include 'includes/header.php';
include 'includes/sidebar.php';

include '../db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy dữ liệu từ form
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $image_url = mysqli_real_escape_string($conn, $_POST['image_url']);
    $is_top_selling = isset($_POST['is_top_selling']) ? 1 : 0;

    // Thêm sản phẩm vào cơ sở dữ liệu
    $query = "INSERT INTO `products` (`name`, `brand`, `category`, `price`, `description`, `image_url`, `is_top_selling`) 
              VALUES ('$name', '$brand', '$category', '$price', '$description', '$image_url', '$is_top_selling')";

    try {
        $result = mysqli_query($conn, $query);

        if ($result) {
            echo "Sản phẩm đã được thêm thành công!";
        } else {
            echo "Lỗi: " . mysqli_error($conn);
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

<div class="main-content">
    <h2>Thêm sản phẩm</h2>
    <form action="" method="POST" enctype="multipart/form-data" class="admin-form">
        <label for="name">Tên sản phẩm:</label>
        <input type="text" name="name" id="name" required>

        <label for="brand">Thương hiệu:</label>
        <input type="text" name="brand" id="brand" required>

        <label for="brand">Danh mục:</label>
        <input type="text" name="category" id="category" required>

        <label for="price">Giá:</label>
        <input type="text" name="price" id="price" required>

        <label for="image_url">URL ảnh sẳn phẩm:</label>
        <input type="text" name="image_url" id="image_url" required>

        <label for="description">Mô tả:</label>
        <textarea name="description" id="description" rows="5"></textarea>

        <label for="is_top_selling">Bán chạy</label>
        <input type="checkbox" name="is_top_selling" id="is_top_selling" value="1">

        <button type="submit" class="btn-submit">Thêm</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
