<?php
session_start();
include '../db.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    die("Sản phẩm không tồn tại.");
}

$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
}

$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("Sản phẩm không tồn tại.");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Chi tiết sản phẩm - Clarins</title>
    <link rel="stylesheet" href="../style.css" />
    <style>
        /* Popup background */
        .popup-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        /* Popup container */
        .popup-content {
            background: #fff;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            padding: 20px;
            position: relative;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
            overflow-y: auto;
            max-height: 80vh;
        }

        /* Close button */
        .popup-close {
            position: absolute;
            top: 10px; right: 15px;
            font-size: 25px;
            font-weight: bold;
            color: #b30059;
            cursor: pointer;
            border: none;
            background: none;
        }

        .popup-content img {
            width: 100%;
            max-width: 300px;
            display: block;
            margin: 0 auto 15px;
        }

        .popup-content h3 {
            color: #b30059;
            text-align: center;
        }

        .popup-content p {
            font-size: 16px;
            line-height: 1.4;
            margin-bottom: 10px;
        }

        .popup-content a.btn-add-to-cart {
            display: inline-block;
            background-color: #d63384;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin: 10px auto 0;
            text-align: center;
            width: 100%;
            max-width: 200px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<!-- Popup Overlay -->
<div class="popup-overlay" id="productPopup">
    <div class="popup-content">
        <button class="popup-close" id="popupCloseBtn">&times;</button>
        <h3><?= htmlspecialchars($product['name']) ?></h3>
        <img src="../images/<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
        <p><strong>Mô tả:</strong> <?= nl2br(htmlspecialchars($product['description'])) ?></p>
        <p><strong>Giá:</strong> <?= number_format($product['price'], 0, ',', '.') ?> đ</p>
        <a href="cart.php?action=add&id=<?= $product['id'] ?>" class="btn-add-to-cart">Thêm vào giỏ hàng</a>
    </div>
</div>

<script>
    // Đóng popup khi click nút đóng
    document.getElementById('popupCloseBtn').addEventListener('click', function() {
        document.getElementById('productPopup').style.display = 'none';
        // Nếu muốn, có thể chuyển hướng về trang trước hoặc trang khác:
        // window.history.back();
    });

    // Đóng popup khi click ngoài popup-content
    document.getElementById('productPopup').addEventListener('click', function(e) {
        if (e.target === this) {
            this.style.display = 'none';
        }
    });
</script>

</body>
</html>
