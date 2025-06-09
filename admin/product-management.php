<?php

session_start();

require_once dirname(__DIR__) . "/DAO/DatabaseConnector.php";
require_once dirname(__DIR__) . "/DAO/ProductDAO.php";
require_once dirname(__DIR__) . "/DAO/CategoryDAO.php";
require_once dirname(__DIR__) . "/DAO/BrandDAO.php";
require_once dirname(__DIR__) . "/Controller/ProductController.php";
require_once dirname(__DIR__) . "/utils/ErrorHandler.php";

use Src\Controller\ProductController;
use Src\DAO\DatabaseConnector;
use Src\DAO\ProductDAO;
use Src\DAO\BrandDAO;
use Src\DAO\CategoryDAO;

$database = new DatabaseConnector();
$connection = $database->get_connection();
$dao = new ProductDAO($connection);
$controller = new ProductController($dao);


function setBadge($status)
{
    switch (strtolower($status)) {
        case 'active':
            return '<span class="badge bg-success text-white">Active</span>';
        case 'inactive':
            return '<span class="badge bg-secondary text-white">Inactive</span>';
        default:
            return '<span class="badge bg-secondary text-white">Unknown</span>';
    }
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
    <title>Product Management</title>

    <?php require_once dirname(__DIR__) . "/utils/tag-includes.php" ?>

    <link rel="stylesheet" href="./css/admin-layout.css">
    <link rel="stylesheet" href="./css/admin-general.css">
    <link rel="stylesheet" href="./css/product-management.css">
    <script src="./js/admin-main.js" type="text/javascript" charset="UTF-8"></script>
</head>

<body>
    <div class="admin__layout">
        <?php include_once "./includes/sidebar.php"; ?>

        <div class="admin__content-container" style="width: calc(100% - 16rem)">
            <?php include_once "./includes/header.php"; ?>
            <main class="admin__content">
                <div class="products-management__container">
                    <div class="d-flex gap-2">
                        <h2 class="text-2xl font-bold">Products Management</h2>
                        <button class="btn btn-outline-success" onclick="showModifyProductModal('create')"
                            data-bs-toggle='modal' data-bs-target='#product-modify__modal'>
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>

                    <div class="products-management__filter my-3">
                        <div class="products-management__filter-search">
                            <form onsubmit="searchProduct(event)" class="d-flex">
                                <div class="input-group">
                                    <input class="form-control" placeholder="Input keyword(s) or the ID of the record that you want to search"
                                        id="product-management__search" />
                                    <button class="btn btn-outline-secondary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="products-management__filter-limit">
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

                    <table class="table table-striped table-bordered table-hover table-responsive" id="products-management__table">
                        <thead>
                            <tr>
                                <th>
                                    No.
                                </th>
                                <th onclick="sortBy('id')">
                                    ID <?php echo setSortBy('id'); ?>
                                </th>
                                <th onclick="sortBy('name')">
                                    Name <?php echo setSortBy('name'); ?>
                                </th>
                                <th onclick="sortBy('category')">
                                    Category <?php echo setSortBy('category'); ?>
                                </th>
                                <th onclick="sortBy('brand')">
                                    Brand <?php echo setSortBy('brand'); ?>
                                </th>
                                <th onclick="sortBy('price')">
                                    Price (US$) <?php echo setSortBy('price'); ?>
                                </th>
                                <th onclick="sortBy('stockQuantity')">
                                    Stock <?php echo setSortBy('stockQuantity'); ?>
                                </th>
                                <th onclick="sortBy('sold')">
                                    Sold <?php echo setSortBy('sold'); ?>
                                </th>
                                <th onclick="sortBy('status')">
                                    Status <?php echo setSortBy('status'); ?>
                                </th>
                                <th onclick="sortBy('createAt')">
                                    Created at <?php echo setSortBy('createAt'); ?>
                                </th>
                                <th onclick="sortBy('updateAt')">
                                    Updated at <?php echo setSortBy('updateAt'); ?>
                                </th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $products = json_decode($dao->getAll(), true);
                            $id = $_GET['id'] ?? "";

                            if (!$products) {
                                http_response_code(404);
                                echo "<tr><td colspan='12' class='text-center'>No product found</td></tr>";
                            }

                            $searchTerm = $_GET["q"] ?? "";
                            $searchTerm = trim($searchTerm); // Trim whitespace
                            $searchTerm = htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8'); // Escape special characters

                            $criteria = ["id", "name", "category", "brand", "price", "stockQuantity", "sold", "status", "createAt", "updateAt"];

                            $sortBy = $_GET["sortBy"] ?? "id";

                            $sortOrder = $_GET["sortOrder"] ?? "neu";
                            $sortOrder = strtolower($sortOrder) === "asc" ? "asc" : (strtolower($sortOrder) === "desc" ? "desc" : "neu");

                            if (isset($id) && !empty($id)) {
                                $product = json_decode($dao->getOne("id", $id), true);
                                $product ? $filteredSortedData = [$product] : $filteredSortedData = [];
                            } else {
                                $filteredSortedData = $controller->filterAndSortData(
                                    $products,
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
                            if (empty($filteredSortedData) || (isset($filteredSortedData[0]) && $filteredSortedData[0] === 404)) {
                                echo "<tr><td colspan='12' class='text-center'>No records found</td></tr>";
                            } else {
                                foreach ($sortedData as $product) {
                                    echo "<tr>";
                                    echo "<td>" . ($i++) . "</td>";
                                    echo "<td>" . htmlspecialchars($product['id']) . "</td>";
                                    echo "<td>" . htmlspecialchars($product['name']) . "</td>";
                                    echo "<td>" . htmlspecialchars($product['category']) . "</td>";
                                    echo "<td>" . htmlspecialchars($product['brand']) . "</td>";
                                    echo "<td>" . htmlspecialchars($product['price']) . "</td>";
                                    echo "<td>" . htmlspecialchars($product['stockQuantity']) . "</td>";
                                    echo "<td>" . htmlspecialchars($product['sold']) . "</td>";
                                    echo "<td>" . setBadge($product['status'] ? "Active" : "Inactive") . "</td>";
                                    echo "<td>" . htmlspecialchars($product['createAt']) . "</td>";
                                    echo "<td>" . htmlspecialchars($product['updateAt']) . "</td>";

                                    $id = htmlspecialchars($product['id']);
                                    echo "<td>
                                        <button class='btn btn-outline-primary' data-id='{$id}' data-bs-toggle='modal' data-bs-target='#product-modify__modal' 
                                            onclick='showModifyProductModal.call(this)'>
                                            <i class='fas fa-edit'></i>
                                        </button>
                                        <button class='btn btn-outline-danger' onclick='deleteProduct($id)'>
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
                            <ul class="pagination" id="product-pagination">
                                <!-- Pagination items will be rendered by JS -->
                            </ul>
                        </nav>

                        <div>
                            Showing <?php echo $start + 1 ?> - <?php echo $end ?> of <?php echo $total ?> products
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <div class="modal fade" id="product-modify__modal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="product-modify-form" onsubmit="onSubmitProductModifyForm(event)">
                        <input type="hidden" id="product-id" name="id" value="" />
                        <div class="mb-3">
                            <label for="product-name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="product-name" name="name" />
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="product-price" class="form-label">Price</label>
                                <input type="number" step="0.01" class="form-control" id="product-price" name="price" />
                            </div>
                            <div class="col-md-6">
                                <label for="product-stock" class="form-label">Stock</label>
                                <input type="number" class="form-control" id="product-stock" name="stock_quantity" />
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="product-category" class="form-label">Category</label>
                                <select class="form-select" id="product-category" name="category_id">
                                    <?php
                                    // Fetch categories from the database
                                    $categoryDAO = new CategoryDAO($connection);
                                    $categories = json_decode($categoryDAO->getAll(), true);

                                    foreach ($categories as $category) {
                                        echo "<option value='" . htmlspecialchars($category['id']) . "'>" . htmlspecialchars($category['name']) . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="product-brand" class="form-label">Brand</label>
                                <select class="form-select" id="product-brand" name="brand_id">
                                    <?php
                                    // Fetch brands from the database
                                    $brandDAO = new BrandDAO($connection);
                                    $brands = json_decode($brandDAO->getAll(), true);

                                    foreach ($brands as $brand) {
                                        echo "<option value='" . htmlspecialchars($brand['id']) . "'>" . htmlspecialchars($brand['name']) . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3" id="status-group">
                            <label for="product-status" class="form-label">Status</label>
                            <select class="form-select" id="product-status" name="status">
                                <option value="0">Inactive</option>
                                <option value="1">Active</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="product-image-url" class="form-label">Images (Paste img link here, one image per row)</label>
                            <textarea class="form-control" id="product-image-url" name="image_url" rows="4"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="product-description" class="form-label">Description</label>
                            <textarea class="form-control" id="product-description" name="description"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="product-modify__submit" form="product-modify-form">Save changes</button>
                </div>
            </div>
        </div>
    </div>
</body>

<script src="./js/toastr.js" type="text/javascript" charset="UTF-8"></script>

<script lang="javascript">
    $(document).ready(() => {
        createSidebarElements();
    });

    createPagination({
        totalPages: <?php echo (int)$totalPages ?>,
        currentPage: <?php echo (int)$active ?>,
        containerId: "#product-pagination",
        limit: <?php echo (int)$limit ?>
    });

    function searchProduct(event) {
        event.preventDefault();
        const searchValue = $('#product-management__search').val();
        const url = `./product-management.php?q=${searchValue}`;

        // Redirect to the search URL
        window.location.href = url;
    }

    function showModifyProductModal(mode) {
        if (mode === "create") {
            $("#product-modify__modal .modal-title").text("Create Product");
            $("#product-id").val("");
            $('#product-name').val("");
            $('#product-price').val("");
            $('#product-stock').val("");
            $('#product-category').val("");
            $('#product-brand').val("");
            $('#product-image-url').val("");
            $('#product-description').val("");
            $('#status-group').hide();
        } else {
            $("#product-modify__modal .modal-title").text("Update Product");
            const productId = $(this).data('id');
            console.log("Product ID:", productId);

            const product = <?php echo json_encode($products); ?>.find(product => product.id == productId);

            let img = JSON.parse(product.imageUrl || "[]")
                .map((img) => img.trim())
                .filter(Boolean) // Filter out empty strings
                .join("\n");
            product.imageUrl = img;

            if (product) {
                $('#product-id').val(product.id);
                $('#product-name').val(product.name);
                $('#product-price').val(product.price);
                $('#product-stock').val(product.stockQuantity);
                $('#product-category').val(product.categoryId);
                $('#product-brand').val(product.brandId);
                $('#product-image-url').val(product.imageUrl);
                $('#product-description').val(product.description);
                $('#product-status').val(product.status);
                $('#status-group').show();

                // Set other fields as needed
            } else {
                toastr.error("Product not found", "error");
            }
        }
    }

    function onSubmitProductModifyForm(e) {
        e.preventDefault();
        const formData = new FormData(document.getElementById('product-modify-form'));

        let img = formData.get('image_url');
        if (img !== "") {
            img = JSON.stringify(img.split("\n")
                .map((img) => img.trim())
                .filter(Boolean));
        }
        let data = Object.fromEntries(formData.entries());
        Object.keys(data).forEach(key => {
            if (Number.isNaN(Number(data[key]))) {
                data[key] = data[key].trim();
            } else {
                data[key] = Number(data[key]);
            }
        });
        data.image_url = img;

        console.log(data);

        // Validate the form data
        const productId = Number($('#product-id').val());
        const url = productId ? `./api/products/update.php?id=${productId}` : './api/products/create.php';

        console.log("Submitting data to:", url);

        $.ajax({
            type: productId ? 'PATCH' : 'POST',
            url: url,
            data: JSON.stringify(data),
            processData: false,
            contentType: "application/json",
            dataType: "json" // Đảm bảo parse response thành JSON
        }).done((response, textStatus, jqXHR) => {
            if (jqXHR.status === 201) {
                toastr.success(response.message, "Success", toastrOptions);
                $('#product-modify__modal').modal('hide');

                setTimeout(() => {
                    location.reload();
                }, 3000);
            } else {
                toastr.error("Unexpected response status: " + jqXHR.status, "Error", toastrOptions);
            }
        }).fail((e) => {
            const error = e.responseJSON || JSON.parse(e.responseText);

            if ([400, 401, 403, 405, 409].includes(e.status)) {
                toastr.error(error.message, "Error", toastrOptions);
                return;
            }

            if (e.status === 500) {
                toastr.error(error.error.message, "Error", toastrOptions);
                console.error("Internal Server Error:", error);
                return;
            }

            if (e.status === 422) {
                // toastr.error(error.errors.join(" ").toString(), "Error");
                const errors = error.errors || [error.message];
                console.error("Validation errors:", error);
                toastr.error(errors.join("<br>"), "Unprocessable Entity", toastrOptions);
                return;
            }
        });
    }

    function deleteProduct(id) {
        Swal.fire({
            title: 'Delete Product',
            text: "Are you sure want to delete this product?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'DELETE',
                    url: `./api/products/delete.php?id=${id}`,
                    processData: false,
                    contentType: "application/json",
                    dataType: "json"
                }).done((response, textStatus, jqXHR) => {
                    if (jqXHR.status === 200) {
                        toastr.success(response.message, "Success", toastrOptions);
                        setTimeout(() => {
                            location.reload();
                        }, 3000);
                    }
                }).fail((e) => {
                    const error = e.responseJSON || JSON.parse(e.responseText);
                    // const error = e.responseText;
                    console.error(error.message);
                    toastr.error(error.message, "Error");
                });
            }
        });
    }
</script>

</html>