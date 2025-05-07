<?php
// include 'includes/header.php';
// include 'includes/sidebar.php';
session_start();
include '../db.php'; // Kết nối cơ sở dữ liệu
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 10px; text-align: left; }
        .action-buttons { margin-bottom: 20px; }
        .action-buttons button { margin-right: 10px; }
    </style>
</head>
<body>
    <h2>Danh sách sản phẩm</h2>

    <!-- Hiển thị thông báo -->
    <?php if (isset($_SESSION['message'])): ?>
        <p style="color: green;"><?= $_SESSION['message']; unset($_SESSION['message']); ?></p>
    <?php endif; ?>



    <!-- Nút hành động -->
    <div class="action-buttons">
        <button onclick="window.location.href='admin_dashboard.php'">Về trang chủ</button>
        <button onclick="window.location.href='add_product.php'">Thêm sản phẩm</button>
    </div>

    <!-- Hiển thị danh sách sản phẩm -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên sản phẩm</th>
                <th>Thương hiệu</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Mô tả</th>
                <th>URL ảnh</th>
                <th>Bán chạy</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = $conn->query("SELECT * FROM products");
            while ($row = $result->fetch_assoc()):
            ?>
                <tr>
                    <td><?= $row['product_id']; ?></td>
                    <td><?= htmlspecialchars($row['name']); ?></td>
                    <td><?= htmlspecialchars($row['brand']); ?></td>
                    <td><?= htmlspecialchars($row['category']); ?></td>
                    <td><?= number_format($row['price'], 2); ?> VND</td>
                    <td><?= htmlspecialchars($row['description']); ?></td>
                    <td><a href="<?= htmlspecialchars($row['image_url']); ?>" target="_blank">Xem ảnh</a></td>
                    <td><?= $row['is_top_selling'] ? 'Có' : 'Không'; ?></td>
                    <td>
                        <button onclick="window.location.href='edit_product.php?id=<?= $row['product_id']; ?>'">Sửa</button>
                        <button onclick="window.location.href='delete_product.php?id=<?= $row['product_id']; ?>'">Xoá</button>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
<?php include 'includes/footer.php'; ?>
