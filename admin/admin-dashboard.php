<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <?php require_once dirname(__DIR__) . "/utils/tag-includes.php" ?>

    <link rel="stylesheet" href="./css/admin-layout.css">
    <link rel="stylesheet" href="./css/admin-general.css">
    <link rel="stylesheet" href="./css/admin-dashboard.css">
</head>

<body>
    <div class="admin__layout">
        <?php include_once "./includes/sidebar.php"; ?>

        <div class="admin__content-container" style="width: calc(100% - 16rem)">
            <?php include_once "./includes/header.php"; ?>
            <main class="admin__content">
                <div class="admin-dashboard__container">
                    <div class="mb-3">
                        <h1 class="text-2xl font-bold">Dashboard</h1>
                        <p>Welcome to the admin dashboard!</p>
                    </div>

                    <div class="admin-dashboard__stats-cards">
                        <div class="card">
                            <div class="card-header" style="background-color: #090; color: #fff">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h2 class="text-lg font-bold m-0">Revenue</h2>
                                    <i class="fas fa-dollar"></i>
                                </div>
                            </div>
                            <div class="card-body">
                                <p class="text-2xl font-bold">$<span id="total_revenue"></span></p>
                                <div class="text-sm text-success">
                                    <span id="total_revenue_compare_to_previous"></span>
                                    <i class="fas fa-arrow-up-long"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" style="background-color: #ffc400; color: #fff">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h2 class="text-lg font-bold m-0">Products</h2>
                                    <i class="fas fa-boxes-stacked"></i>
                                </div>
                            </div>
                            <div class="card-body">
                                <p class="text-2xl font-bold"><span id="total_products"></span></p>
                                <div class="text-sm text-success">
                                    Compare to prev time: <span id="products_compare_to_previous"></span>
                                    <i class="fas fa-arrow-up-long"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" style="background-color: #1080db; color: #fff">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h2 class="text-lg font-bold m-0">Customers</h2>
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="card-body">
                                <p class="text-2xl font-bold"><span id="total_customers"></span></p>
                                <div class="text-sm text-success">
                                    <span>+3.8%</span>
                                    <i class="fas fa-arrow-up-long"></i>
                                    <span style="color: #6a9955;">// Sample data</span>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" style="background-color: #d00; color: #fff">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h2 class="text-lg font-bold m-0">Orders</h2>
                                    <i class="fas fa-file-lines"></i>
                                </div>
                            </div>
                            <div class="card-body">
                                <p class="text-2xl font-bold"><span id="order_length"></span></p>
                                <div class="text-sm text-success">
                                    <span id="orders_compare_to_previous"></span>
                                    <i class="fas fa-arrow-up-long"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="admin-dashboard__general-info-cards">
                        <h2 class="text-2xl font-bold">Recent Activity</h2>
                        <div class="admin-dashboard__general-info-cards-container">
                            <div class="admin-dashboard__recent-activities">
                                <div class="card">
                                    <div class="card-body">
                                        <h3 class="text-xl font-bold mb-2">Recent Orders</h3>
                                        <div class="overflow-x-auto">
                                            <table class="table table-bordered table-hover table-striped responsive">
                                                <thead>
                                                    <tr class="border-b">
                                                        <th class="py-2 text-left font-medium">Order ID</th>
                                                        <th class="py-2 text-left font-medium">Customer</th>
                                                        <th class="py-2 text-left font-medium">Status</th>
                                                        <th class="py-2 text-left font-medium">Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="admin-dashboard__general-statistics">
                                <div class="card">
                                    <div class="card-body">
                                        <h3 class="text-xl font-bold mb-2">Quick Stats (Sample stats)</h3>
                                        <div class="admin-dashboard__quick-stats">
                                            <div class="d-flex justify-content-between text-md">
                                                <span class="text-muted">New Sign-ups</span>
                                                <span class="font-bold">45</span>
                                            </div>
                                            <div class="d-flex justify-content-between text-md">
                                                <span class="text-muted">Pending Orders</span>
                                                <span class="font-bold">12</span>
                                            </div>
                                            <div class="d-flex justify-content-between text-md">
                                                <span class="text-muted">Bounce Rate</span>
                                                <span class="font-bold">42.8%</span>
                                            </div>
                                            <div class="d-flex justify-content-between text-md">
                                                <span class="text-muted">Active Promotions</span>
                                                <span class="font-bold">3</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>

<script src="./js/admin-main.js" type="text/javascript" charset="UTF-8"></script>
<script src="./js/admin-revenue.js" type="text/javascript" charset="UTF-8"></script>
<script src="./js/toastr.js" type="text/javascript" charset="UTF-8"></script>

<script lang="javascript">
    const currentYear = new Date().getFullYear();
    const currentMonth = new Date().getMonth();

    $(document).ready(() => {
        createSidebarElements();
        fetchAllProducts();
        fetchAllOrders();
    });

    function fetchAllProducts() {
        $.ajax({
            url: "./api/products/get-all.php",
            method: "GET",
            dataType: "json"
        }).done((response, textStatus, jqXHR) => {
            if (jqXHR.status === 200) {
                const data = JSON.parse(response.data);

                if (data.code && data.code !== 200) {
                    console.error("Error fetching products:", data.message);
                    toastr.error(data.message, "Error", toastrOptions);
                    return;
                }

                $("#total_products").text(data.length || 0);

                const thisMonthProducts = data.filter(product => {
                    return new Date(product.createAt).getMonth() === currentMonth &&
                        new Date(product.createAt).getFullYear() === currentYear;
                }).length;

                const percentageChange = thisMonthProducts / (data.length - thisMonthProducts) * 100;
                if (percentageChange >= 0) {
                    $("#products_compare_to_previous")
                        .parent()
                        .removeClass("text-danger")
                        .addClass("text-success");
                    $("#products_compare_to_previous")
                        .siblings("i")
                        .removeClass("fa-arrow-down-long")
                        .addClass("fa-arrow-up-long");
                } else {
                    $("#products_compare_to_previous")
                        .parent()
                        .removeClass("text-success")
                        .addClass("text-danger");
                    $("#products_compare_to_previous")
                        .siblings("i")
                        .removeClass("fa-arrow-up-long")
                        .addClass("fa-arrow-down-long");
                }

                $("#products_compare_to_previous").text(percentageChange.toFixed(2) || 0 + "%");
            } else {
                console.error("Error fetching products:", response.message);
            }
        }).fail((xhr, status, error) => {
            console.error("AJAX Error:", status, error);
        });
    }

    function fetchAllOrders() {
        $.ajax({
            url: "./api/orders/get-all.php",
            method: "GET",
            dataType: "json"
        }).done((response, textStatus, jqXHR) => {
            if (jqXHR.status === 200) {
                const data = JSON.parse(response.data);

                if (data.code && data.code !== 200) {
                    console.error("Error fetching orders:", data.message);
                    toastr.error(data.message, "Error", toastrOptions);
                    return;
                }

                getThisMonthRevenue(data);
                getRevenueByDate(data);
                getRevenueByMonth(data);
                var totalRevenue = data.reduce((acc, order) => acc + order.total, 0);
                var orderLength = data.length;

                getTotalCustomers(data);

                if (thisMonthRevenue === 0) {
                    $("#total_revenue_compare_to_previous").text("0%");
                    $("#total_revenue_compare_to_previous")
                        .parent()
                        .removeClass("text-success")
                        .addClass("text-danger")
                        .find("i")
                        .remove("i");
                } else {
                    $("#total_revenue_compare_to_previous")
                        .parent()
                        .removeClass("text-danger")
                        .addClass("text-success");
                    $("#total_revenue_compare_to_previous")
                        .siblings("i")
                        .removeClass("fa-arrow-down-long")
                        .addClass("fa-arrow-up-long");
                    $("#total_revenue_compare_to_previous").text(((thisMonthRevenue / totalRevenue) * 100).toFixed(2) + "%");
                }
                $("#total_revenue").text(totalRevenue.toLocaleString("en-US", {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }) || 0);

                var ordersThisMonth = data.filter(order => {
                    return new Date(order.orderedDate).getMonth() === new Date().getMonth() &&
                        new Date(order.orderedDate).getFullYear() === new Date().getFullYear()
                }).length;

                if (ordersThisMonth === 0) {
                    $("#orders_compare_to_previous").text("0%");
                    $("#orders_compare_to_previous")
                        .parent()
                        .removeClass("text-success")
                        .addClass("text-danger")
                        .find("i")
                        .remove("i");
                } else {
                    $("#orders_compare_to_previous")
                        .parent()
                        .removeClass("text-danger")
                        .addClass("text-success");
                    $("#orders_compare_to_previous")
                        .siblings("i")
                        .removeClass("fa-arrow-down-long")
                        .addClass("fa-arrow-up-long");
                }
                $("#orders_compare_to_previous").text(((ordersThisMonth / (orderLength - ordersThisMonth)) * 100).toFixed(2) + "%");
                $("#order_length").text(orderLength || 0);

                $("#total_customers").text(totalCustomers || 0);
            } else {
                console.error("Error fetching orders:", data.message);
            }
        }).fail((xhr, status, error) => {

            if (status === 500) {
                toastr.error(error.error.message, "Error", toastrOptions);
                console.error("Internal Server Error:", error);
                return;
            }
            console.error("AJAX Error:", status, error);
        });
    }
</script>

</html>