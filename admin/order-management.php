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
    switch (strtolower($status)) {
        case 'pending':
            return '<span class="badge bg-warning text-dark">Pending</span>';
        case 'paid':
            return '<span class="badge bg-info text-dark">Paid</span>';
        case 'shipped':
            return '<span class="badge bg-primary text-white">Shipped</span>';
        case 'completed':
            return '<span class="badge bg-success text-white">Completed</span>';
        case 'cancelled':
            return '<span class="badge bg-danger text-white">Cancelled</span>';
        default:
            return '<span class="badge bg-secondary text-white">Unknown</span>';
    }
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
                                <th>
                                    ID
                                </th>
                                <th>
                                    User Name
                                </th>
                                <th>
                                    Total
                                </th>
                                <th>
                                    Status
                                </th>
                                <th>
                                    Payment Method
                                </th>
                                <th>
                                    Created At
                                </th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $orders = json_decode($dao->getAll(), true);
                            $searchTerm = $_GET['q'] ?? "";
                            $sortBy = $_GET['sortBy'] ?? 'id';
                            $sortOrder = $_GET['sortOrder'] ?? 'asc';
                            $sortOrder = strtolower($sortOrder) === 'asc' ? 'asc' : 'desc';

                            $filteredSortedData = $controller->filterAndSortData($orders, $searchTerm, $sortBy, $sortOrder);

                            $limit = $_GET['limit'] ?? 10;
                            $total = count($filteredSortedData);
                            $totalPages = ceil($total / $limit);
                            $active = $_GET['page'] ?? 1;
                            $offset = ($active - 1) * $limit;
                            $start = ($active - 1) * $limit;
                            $end = min($start + $limit, $total);
                            $sortedData = array_slice($filteredSortedData, $offset, $limit);

                            $i = 1;
                            if ($active > $totalPages) {
                                $active = $totalPages;
                            }

                            // Display the filtered and sorted data
                            if (empty($filteredSortedData)) {
                                echo "<tr><td colspan='7' class='text-center'>No records found</td></tr>";
                            }
                            foreach ($sortedData as $order) {
                                echo "<tr>";
                                echo "<td>" . htmlspecialchars($order['id']) . "</td>";
                                echo "<td>" . htmlspecialchars($order['userName']) . "</td>";
                                echo "<td>" . htmlspecialchars($order['total']) . "</td>";
                                echo "<td>" . setBadge(htmlspecialchars($order['status'])) . "</td>";

                                $payments = json_decode($controller->getOrderPaymentMethods($order['id']), true);
                                if (empty($payments)) {
                                    $paymentMethod = "N/A";
                                } else {
                                    foreach ($payments as $payment) {
                                        if ($payment['paymentStatus'] == "Success") {
                                            $paymentMethod = $payment['paymentMethod'];
                                            break;
                                        }
                                    }
                                }

                                echo "<td>" . htmlspecialchars($paymentMethod) . "</td>";
                                echo "<td>" . htmlspecialchars($order['orderedDate']) . "</td>";

                                $id = htmlspecialchars($order['id']);
                                echo "<td>
                                        <button class='btn btn-outline-primary' data-id='{$id}' data-bs-toggle='modal' data-bs-target='#order-details-modal' 
                                            onclick='getById({$id})'>
                                            <i class='fas fa-circle-info'></i>
                                        </button>
                                        <button class='btn btn-outline-danger' onclick='deleteOrder($id)'>
                                            <i class='fas fa-trash'></i>
                                        </button>
                                    </td>";
                                echo "</tr>";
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

<script src="./js/admin-main.js" type="text/javascript" charset="UTF-8"></script>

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
        const searchValue = $('#order-management__search').val();
        const url = `./order-management.php?q=${searchValue}`;

        // Redirect to the search URL
        window.location.href = url;
    }

    function sortBy(column) {
        const currentUrl = new URL(window.location.href);
        const currentSortBy = currentUrl.searchParams.get('sortBy') || 'id';
        const currentSortOrder = currentUrl.searchParams.get('sortOrder') || 'asc';

        let newSortOrder = 'asc';
        if (currentSortBy === column && currentSortOrder === 'asc') {
            newSortOrder = 'desc';
        }

        currentUrl.searchParams.set('sortBy', column);
        currentUrl.searchParams.set('sortOrder', newSortOrder);
        window.location.href = currentUrl.toString();
    }

    function getById(id) {
        $.ajax({
            type: 'GET',
            url: `./api/orders/get-by-id.php?id=${id}`,
            dataType: "json"
        }).done((response, textStatus, jqXHR) => {
            if (jqXHR.status === 200) {
                const order = response.order;
                console.log(order);
                $('#order-id').text(order.id || 0);
                $('#order-details__name').text(order.userName || "N/A");
                $('#order-details__ordered-date').text(order.orderedDate || "N/A");
                $('#order-details__total').text(order.total || "N/A");
                $('#order-details__status').html(order.status || "N/A");

                const successPayment = (order.payment || []).find(p => p.paymentStatus === "Success");
                $('#order-details__payment-method').text(successPayment ? successPayment.paymentMethod : "N/A");
                $('#order-details__shipping-address').text(order.shippingAddress || "N/A");

                // Populate order items
                const itemsBody = $('#order-items').empty();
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
                const paymentsBody = $('#order-payments').empty();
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
            console.error(error.message);
            toastr.error(error.message, "Error");
        });
    }

    function deleteOrder(id) {
        Swal.fire({
            title: 'Delete Order',
            text: "Are you sure want to delete this order?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'DELETE',
                    url: `./api/orders/delete.php?id=${id}`,
                    processData: false,
                    contentType: "application/json",
                    dataType: "json"
                }).done((response, textStatus, jqXHR) => {
                    if (jqXHR.status === 200) {
                        toastr.success(response.message, "Success");
                        setTimeout(() => {
                            location.reload();
                        }, 3000);
                    }
                }).fail((e) => {
                    const error = e.responseJSON || JSON.parse(e.responseText);
                    console.error(error.message);
                    toastr.error(error.message, "Error");
                });
            }
        });
    }
</script>

</html>