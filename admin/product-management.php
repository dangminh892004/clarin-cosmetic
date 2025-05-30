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
                                <th>
                                    ID
                                </th>
                                <th>
                                    Name
                                </th>
                                <th>
                                    Category
                                </th>
                                <th>
                                    Brand
                                </th>
                                <th>
                                    Price (US$)
                                </th>
                                <th>
                                    Stock
                                </th>
                                <th>
                                    Sold
                                </th>
                                <th>
                                    Status
                                </th>
                                <th>
                                    Created at
                                </th>
                                <th>
                                    Updated at
                                </th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $products = json_decode($dao->getAll(), true);
                            $searchTerm = $_GET['q'] ?? '';
                            $sortBy = $_GET['sortBy'] ?? 'id';
                            $sortOrder = $_GET['sortOrder'] ?? 'asc';
                            $sortOrder = strtolower($sortOrder) === 'asc' ? 'asc' : 'desc';

                            $filteredSortedData = $controller->filterAndSortData($products, $searchTerm, $sortBy, $sortOrder);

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
                                echo "<tr><td colspan='12' class='text-center'>No records found</td></tr>";
                            }
                            foreach ($sortedData as $product) {
                                echo "<tr>";
                                echo "<td>" . ($i++) . "</td>";
                                echo "<td>" . htmlspecialchars($product['id']) . "</td>";
                                echo "<td>" . htmlspecialchars($product['name']) . "</td>";
                                echo "<td>" . htmlspecialchars($product['category']) . "</td>";
                                echo "<td>" . htmlspecialchars($product['brand']) . "</td>";
                                echo "<td>" . htmlspecialchars($product['price']) . "</td>";
                                echo "<td>" . htmlspecialchars($product['stock_quantity']) . "</td>";
                                echo "<td>" . htmlspecialchars($product['sold']) . "</td>";
                                echo "<td>" . setBadge($product['status'] ? "Active" : "Inactive") . "</td>";
                                echo "<td>" . htmlspecialchars($product['create_at']) . "</td>";
                                echo "<td>" . htmlspecialchars($product['update_at']) . "</td>";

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

<script src="./js/admin-main.js" type="text/javascript" charset="UTF-8"></script>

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
            const product = <?php echo json_encode($products); ?>.find(product => product.id == productId);

            let img = JSON.parse(product.image_url || "[]")
                .map((img) => img.trim())
                .filter(Boolean) // Filter out empty strings
                .join("\n");
            product.image_url = img;

            console.log(product);

            if (product) {
                $('#product-id').val(product.id);
                $('#product-name').val(product.name);
                $('#product-price').val(product.price);
                $('#product-stock').val(product.stock_quantity);
                $('#product-category').val(product.category_id);
                $('#product-brand').val(product.brand_id);
                $('#product-image-url').val(product.image_url);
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
        const productid = Number($('#product-id').val());
        const url = productid ? `./api/products/update.php?id=${productid}` : './api/products/create.php';

        // $.ajax({
        //     type: userId ? 'PATCH' : 'POST',
        //     url: url,
        //     data: JSON.stringify(data),
        //     processData: false,
        //     contentType: "application/json",
        //     dataType: "json" // Đảm bảo parse response thành JSON
        // }).done((response, textStatus, jqXHR) => {

        // }).fail((e) => {
        //     const error = e.responseJSON || JSON.parse(e.responseText);
        //     console.error(error.message);

        //     if ([400, 401, 403, 405, 409].includes(e.status)) {
        //         toastr.error(error.message, "Error");
        //         return;
        //     }

        //     if (e.status === 422) {
        //         // toastr.error(error.errors.join(" ").toString(), "Error");
        //         const errors = error.errors || [error.message];
        //         toastr.error(errors.join("<br>"), "Unprocessable Entity");
        //         return;
        //     }
        // });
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