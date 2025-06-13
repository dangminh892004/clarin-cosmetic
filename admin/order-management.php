<?php

session_start();

require_once dirname(__DIR__) . "/DAO/DatabaseConnector.php";
require_once dirname(__DIR__) . "/DAO/OrderDAO.php";
require_once dirname(__DIR__) . "/Controller/OrderController.php";
require_once dirname(__DIR__) . "/utils/ErrorHandler.php";

use Src\DAO\DatabaseConnector;
use Src\DAO\OrderDAO;
use Src\Controller\OrderController;

$database = new DatabaseConnector();
$connection = $database->get_connection();
$dao = new OrderDAO($connection);
$controller = new OrderController($dao);

function setBadge($status)
{
    return match (strtolower($status)) {
        "pending"   => "<span class='badge bg-warning text-dark'>Pending</span>",
        "paid"      => "<span class='badge bg-info text-dark'>Paid</span>",
        "shipped"   => "<span class='badge bg-primary text-white'>Shipped</span>",
        "completed" => "<span class='badge bg-success text-white'>Completed</span>",
        "cancelled" => "<span class='badge bg-danger text-white'>Cancelled</span>",
        default     => "<span class='badge bg-secondary text-white'>Unknown</span>",
    };
}

function setSortBy($column)
{
    $currentSortBy = $_GET["sortBy"] ?? "id";
    $currentSortOrder = $_GET["sortOrder"] ?? "neu";

    if ($currentSortBy === $column) {
        return $currentSortOrder === "asc"
            ? '<i class="fas fa-arrow-up"></i>'
            : ($currentSortOrder === "desc"
                ? '<i class="fas fa-arrow-down"></i>'
                : "<i class='fas fa-minus'></i>");
    }

    return "<i class='fas fa-minus'></i>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management</title>

    <?php require_once dirname(__DIR__) . "/utils/tag-includes.php" ?>

    <link rel="stylesheet" href="./css/admin-layout.css">
    <link rel="stylesheet" href="./css/admin-general.css">
    <link rel="stylesheet" href="./css/order-management.css">

    <script src="./js/admin-main.js" type="text/javascript" charset="UTF-8"></script>
</head>

<body>
    <div class="admin__layout">
        <?php include_once "./includes/sidebar.php"; ?>

        <div class="admin__content-container" style="width: calc(100% - 16rem)">
            <?php include_once "./includes/header.php"; ?>
            <main class="admin__content">
                <div class="order-management__container">
                    <div class="d-flex gap-2">
                        <h2 class="text-2xl font-bold">Order Management</h2>
                    </div>

                    <div class="order-management__filter my-3">
                        <div class="order-management__filter-search">
                            <form onsubmit="searchOrder(event)" class="d-flex">
                                <div class="input-group">
                                    <input class="form-control" placeholder="Input keyword(s) or the ID of the record that you want to search"
                                        id="order-management__search" />
                                    <button class="btn btn-outline-secondary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="order-management__filter-limit">
                            <label for="records_limit" class="form-label m-0">Records per page</label>
                            <select id="records_limit" name="records_limit" class="form-select ms-2 w-50">
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                    </div>

                    <table class="table table-striped table-bordered table-hover table-responsive" id="order-management__table">
                        <thead>
                            <tr>
                                <th onclick="sortBy('id')">
                                    ID <?php echo setSortBy('id') ?>
                                </th>
                                <th onclick="sortBy('userName')">
                                    User Name <?php echo setSortBy('userName') ?>
                                </th>
                                <th onclick="sortBy('total')">
                                    Total <?php echo setSortBy('total') ?>
                                </th>
                                <th onclick="sortBy('status')">
                                    Status <?php echo setSortBy('status') ?>
                                </th>
                                <th onclick="sortBy('paymentMethod')">
                                    Payment Method <?php echo setSortBy('paymentMethod') ?>
                                </th>
                                <th onclick="sortBy('orderedDate')">
                                    Created At <?php echo setSortBy('orderedDate') ?>
                                </th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $orders = json_decode($dao->getAll(), true);
                            $id = $_GET['id'] ?? "";

                            // if (isset($orders["code"]) && $orders["code"] === 404) {
                            //     http_response_code(404);
                            //     echo "<tr><td colspan='7' class='text-center'>No order found</td></tr>";
                            // }

                            $searchTerm = $_GET["q"] ?? "";
                            $searchTerm = trim($searchTerm); // Trim whitespace
                            $searchTerm = htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8'); // Escape special characters

                            $criteria = ["id", "userName", "total", "status", "paymentMethod", "orderedDate"];

                            $sortBy = $_GET["sortBy"] ?? "id";
                            echo "<script>console.log('Sort By: $sortBy');</script>";
                            $sortBy = in_array($sortBy, $criteria) ? $sortBy : "id"; // Default to 'id' if invalid

                            $sortOrder = $_GET["sortOrder"] ?? "neu";
                            $sortOrder = strtolower($sortOrder) === "asc" ? "asc" : (strtolower($sortOrder) === "desc" ? "desc" : "neu");

                            if (isset($id) && !empty($id)) {
                                $order = json_decode($dao->getById($id), true);
                                $order ? $filteredSortedData = [$order] : $filteredSortedData = [];
                            } else {
                                $filteredSortedData = $controller->filterAndSortData(
                                    $orders,
                                    $searchTerm,
                                    $sortBy,
                                    $sortOrder,
                                    $criteria
                                );
                            }

                            $limit = $_GET["limit"] ?? 10; // Ensure limit is positive
                            $limit = $limit && (int)$limit > 0 ? $limit : 10; // Default to 10 if not set or invalid

                            $active = $_GET["page"] ?? 1; // Ensure active is an integer, default to 1
                            $active = $active && (int)$active > 0 ? $active : 1; // Ensure active is positive

                            $offset = ($active - 1) * $limit;

                            $total = count($filteredSortedData);
                            $totalPages = ceil($total / $limit);

                            if ($total === 0) {
                                $start = 0;
                                $end = 0;
                            } else {
                                $start = ($active - 1) * $limit;
                                $start = max($start, 0); // Ensure start is not negative

                                $end = min($start + $limit, $total);
                                $end = max($end, $start + 1); // Ensure end is positive
                            }

                            $sortedData = array_slice($filteredSortedData, $offset, $limit);

                            $i = 1;
                            if ($active > $totalPages) {
                                $active = $totalPages;
                            }

                            // Display the filtered and sorted data
                            if (empty($filteredSortedData) || (isset($sortedData[0]) && $sortedData[0] === 404)) {
                                echo "<tr><td colspan='7' class='text-center'>No records found</td></tr>";
                            } else {
                                foreach ($sortedData as $order) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($order["id"]) . "</td>";
                                    echo "<td>" . htmlspecialchars($order["userName"]) . "</td>";
                                    echo "<td>" . htmlspecialchars($order["total"]) . "</td>";
                                    echo "<td>" . setBadge(htmlspecialchars($order["status"])) . "</td>";

                                    $payments = json_decode($dao->getOrderPaymentMethods($order["id"]), true);
                                    if (empty($payments)) {
                                        $paymentMethod = "N/A";
                                    } else {
                                        foreach ($payments as $payment) {
                                            if ($payment["paymentStatus"] == "Success") {
                                                $paymentMethod = $payment["paymentMethod"];
                                                break;
                                            }
                                        }
                                    }

                                    echo "<td>" . htmlspecialchars($paymentMethod) . "</td>";
                                    echo "<td>" . htmlspecialchars($order["orderedDate"]) . "</td>";

                                    $id = htmlspecialchars($order["id"]);
                                    echo "<td>
                                            <button class='btn btn-outline-primary' data-bs-toggle='modal' data-bs-target='#order-details-modal' 
                                                onclick='getById({$id})'>
                                                <i class='fas fa-circle-info'></i>
                                            </button>
                                            <button class='btn btn-outline-danger' onclick='deleteOrder($id)'>
                                                <i class='fas fa-trash'></i>
                                            </button>
                                        </td>";
                                    echo "</tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-between user-select-none">
                        <nav aria-label="pagination">
                            <ul class="pagination" id="order-pagination">
                                <!-- Pagination items will be rendered by JS -->
                            </ul>
                        </nav>

                        <div>
                            Showing <?php echo $start + 1 ?> - <?php echo $end ?> of <?php echo $total ?> orders
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <div class="modal fade" id="order-details-modal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderDetailsModalLabel">Order #<span id="order-id"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="order-details__content">
                        <div class="order-details__info mb-3">
                            <h5>Order Information</h5>
                            <div class="mb-4">
                                <div class="row mb-2">
                                    <div class="col-md-4 font-weight-bold">User Name:</div>
                                    <div class="col-md-8">
                                        <span id="order-details__name"></span>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-4 font-weight-bold">Ordered Date:</div>
                                    <div class="col-md-8">
                                        <span id="order-details__ordered-date"></span>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-4 font-weight-bold">Total:</div>
                                    <div class="col-md-8">
                                        <span id="order-details__total"></span>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-4 font-weight-bold">Status:</div>
                                    <div class="col-md-8">
                                        <span id="order-details__status"></span>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-4 font-weight-bold">Payment Method:</div>
                                    <div class="col-md-8">
                                        <span id="order-details__payment-method"></span>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-4 font-weight-bold">Shipping Address:</div>
                                    <div class="col-md-8">
                                        <span id="order-details__shipping-address"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="order-details__items mb-3">
                            <h5>Order Items</h5>
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Product ID</th>
                                        <th>Product Name</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody id="order-items">
                                    <!-- Order items will be populated here -->
                                </tbody>
                            </table>
                        </div>

                        <div class="order-details__payments">
                            <h5>Payment History</h5>
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Method</th>
                                        <th>Status</th>
                                        <th>Paid At</th>
                                    </tr>
                                </thead>
                                <tbody id="order-payments">
                                    <!-- Payment history will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</body>

<script lang="javascript">
    $(document).ready(() => {
        createSidebarElements();
    });

    createPagination({
        totalPages: <?php echo (int)$totalPages ?>,
        currentPage: <?php echo (int)$active ?>,
        containerId: "#order-pagination",
        limit: <?php echo (int)$limit ?>
    });

    function searchOrder(event) {
        event.preventDefault();
        const searchValue = $("#order-management__search").val();
        const url = `./order-management.php?q=${searchValue}`;

        // Redirect to the search URL
        window.location.href = url;
    }

    function getById(id) {
        $.ajax({
            type: "GET",
            url: `./api/orders/get-by-id.php?id=${id}`,
            dataType: "json"
        }).done((response, textStatus, jqXHR) => {
            if (jqXHR.status === 200) {
                const order = response.order;
                console.log(order);
                $("#order-id").text(order.id || 0);
                $("#order-details__name").text(order.userName || "N/A");
                $("#order-details__ordered-date").text(order.orderedDate || "N/A");
                $("#order-details__total").text(order.total || "N/A");
                $("#order-details__status").html(order.status || "N/A");

                const successPayment = (order.payment || []).find(p => p.paymentStatus === "Success");
                $("#order-details__payment-method").text(successPayment ? successPayment.paymentMethod : "N/A");
                $("#order-details__shipping-address").text(order.shippingAddress || "N/A");

                // Populate order items
                const itemsBody = $("#order-items").empty();
                (order.products || []).forEach(item => {
                    itemsBody.append(`
                        <tr>
                            <td>${item.id ?? ""}</td>
                            <td>${item.name ?? ""}</td>
                            <td>${item.quantity ?? ""}</td>
                            <td>${item.price.toFixed(2) ?? ""}</td>
                        </tr>
                    `);
                });

                // Populate payment history
                const paymentsBody = $("#order-payments").empty();
                (order.payment || []).forEach(payment => {
                    paymentsBody.append(`
                        <tr>
                            <td>${payment.paymentMethod ?? ""}</td>
                            <td>${payment.paymentStatus ?? "Failed"}</td>
                            <td>${payment.paidAt ?? ""}</td>
                        </tr>
                    `);
                });
            }
        }).fail((e) => {
            const error = e.responseJSON || JSON.parse(e.responseText);

            if (e.status === 500) {
                toastr.error(error.error, "Error", toastrOptions);
                console.error("Internal Server Error:", error);
                return;
            }
            console.error(error.message);
            toastr.error(error.message, "Error");
        });
    }

    function deleteOrder(id) {
        Swal.fire({
            title: "Delete Order",
            text: "Are you sure want to delete this order?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "DELETE",
                    url: `./api/orders/delete.php?id=${id}`,
                    processData: false,
                    contentType: "application/json",
                    dataType: "json"
                }).done((response, textStatus, jqXHR) => {
                    if (jqXHR.status === 200) {
                        toastr.success(response.message, "Success");
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    }
                }).fail((e) => {
                    const error = e.responseJSON || JSON.parse(e.responseText);

                    if (e.status === 500) {
                        toastr.error(error.error.message, "Error 500", toastrOptions);
                        console.error("Internal Server Error:", error);
                        return;
                    }

                    console.error(error.message);
                    toastr.error(error.message, "Error");
                });
            }
        });
    }
</script>

</html>