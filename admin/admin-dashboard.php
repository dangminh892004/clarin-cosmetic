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
                                <p class="text-2xl font-bold">$12,345</p>
                                <div class="text-sm text-success">
                                    <span class="me-1">+2.5%</span>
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
                                <p class="text-2xl font-bold">456</p>
                                <div class="text-sm text-success">
                                    <span class="me-1">+12.5%</span>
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
                                <p class="text-2xl font-bold">800</p>
                                <div class="text-sm text-success">
                                    <span class="me-1">+3.8%</span>
                                    <i class="fas fa-arrow-up-long"></i>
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
                                <p class="text-2xl font-bold">2500</p>
                                <div class="text-sm text-danger">
                                    <span class="me-1">-0.5%</span>
                                    <i class="fas fa-arrow-down-long"></i>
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
                                        <h3 class="text-xl font-bold mb-2">Quick Stats</h3>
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

<script lang="javascript">
    $(document).ready(() => {
        createSidebarElements();
    });
</script>

</html>