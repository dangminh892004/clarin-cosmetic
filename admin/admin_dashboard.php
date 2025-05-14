<?php
session_start();
include('includes/header.php');
include('includes/sidebar.php');

// Kết nối cơ sở dữ liệu
include('../db.php');

// Hàm lấy tổng số sản phẩm
function getTotalProducts($conn)
{
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
    
    try {
        $data = mysqli_fetch_assoc($result);
        return $data['total'];
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);
        
        // Trả về lỗi ở dạng JSON
        header('Content-Type: application/json');
        exit(json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]));
    }
}

// Hàm lấy tổng số đơn hàng
function getTotalOrders($conn)
{
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
    try {
        $data = mysqli_fetch_assoc($result);
        return $data['total'];
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);

        // Trả về lỗi ở dạng JSON
        header('Content-Type: application/json');
        exit(json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]));
    }
}

// Hàm lấy tổng doanh thu
function getTotalRevenue($conn)
{
    $result = mysqli_query($conn, "SELECT SUM(total_amount) AS revenue FROM orders");
    
    try {
        $data = mysqli_fetch_assoc($result);
        return $data['revenue'] ?? 0;
    } catch (mysqli_sql_exception $e) {
        http_response_code(500);

        // Trả về lỗi ở dạng JSON
        header('Content-Type: application/json');
        exit(json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]));
    }
}
?>

<!-- Giao diện chính của Dashboard -->
<link rel="stylesheet" href="css/admin-style.css">
<script src="js/admin-script.js"></script>

<?php include(dirname(__DIR__) . "/utils/tag-includes.php"); ?>

<div class="main-content">
    <h1>Trang Quản Trị - Thống Kê</h1>
    <div class="dashboard-stats">
        <div class="card">
            <h2>Tổng sản phẩm</h2>
            <p><?php echo getTotalProducts($conn); ?></p>
        </div>
        <div class="card">
            <h2>Tổng đơn hàng</h2>
            <p><?php echo getTotalOrders($conn); ?></p>
        </div>
        <div class="card">
            <h2>Tổng doanh thu</h2>
            <p><?php echo number_format(getTotalRevenue($conn), 0, ',', '.') . ' VNĐ'; ?></p>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>