<?php
session_start();

require_once dirname(__DIR__) . "/DAO/DatabaseConnector.php";
require_once dirname(__DIR__) . "/DAO/BrandDAO.php";
require_once dirname(__DIR__) . "/DAO/CategoryDAO.php";
require_once dirname(__DIR__) . "/Controller/BrandController.php";
require_once dirname(__DIR__) . "/Controller/CategoryController.php";
require_once dirname(__DIR__) . "/utils/ErrorHandler.php";

use Src\Controller\BrandController;
use Src\Controller\CategoryController;
use Src\DAO\BrandDAO;
use Src\DAO\CategoryDAO;
use Src\DAO\DatabaseConnector;

$database = new DatabaseConnector();
$connection = $database->get_connection();

$brandDAO = new BrandDAO($connection);
$brandController = new BrandController($brandDAO);

$categoryDAO = new CategoryDAO($connection);
$categoryController = new CategoryController($categoryDAO);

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
    <title>Brands and Categories Management</title>

    <?php require_once dirname(__DIR__) . "/utils/tag-includes.php" ?>

    <link rel="stylesheet" href="./css/admin-layout.css">
    <link rel="stylesheet" href="./css/admin-general.css">
    <link rel="stylesheet" href="./css/categories.css">

    <script src="./js/admin-main.js" type="text/javascript" charset="UTF-8"></script>
</head>

<body>
    <div class="admin__layout">
        <?php include_once "./includes/sidebar.php"; ?>

        <div class="admin__content-container" style="width: calc(100% - 16rem)">
            <?php include_once "./includes/header.php"; ?>
            <main class="admin__content">
                <div class="brand-category-management__container">
                    <div class="d-flex gap-2">
                        <h2 class="text-2xl font-bold">Brands and Categories Management</h2>
                        <button class="btn btn-outline-success" onclick="showModifyModal('create')"
                            data-bs-toggle='modal' data-bs-target='#brand-category-modify__modal'>
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>

                    <div class="brand-category-management__filter my-3">
                        <div class="brand-category-management__filter-search">
                            <form id="brand-category-management__search-form" onsubmit="searchItem(event); return false;">
                                <div class="input-group">
                                    <input class="form-control" placeholder="Input keyword(s) or the ID of the record that you want to search"
                                        id="brand-category-management__search" />
                                    <button class="btn btn-outline-secondary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="brand-category-management__filter-limit">
                            <label for="records_limit" class="form-label m-0">Records per page</label>
                            <select id="records_limit" name="limit" class="form-select ms-3 w-50">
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

                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-striped table-bordered table-hover responsive" id="brand-management__table">
                                <thead>
                                    <tr>
                                        <th onclick="sortBy('id')">
                                            ID <?php echo setSortBy("id") ?>
                                        </th>
                                        <th onclick="sortBy('name')">
                                            Name <?php echo setSortBy("name") ?>
                                        </th>
                                        <th onclick="sortBy('status')">
                                            Status <?php echo setSortBy("status") ?>
                                        </th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="brand-management__table-body">
                                    <?php
                                    $brands = json_decode($brandDAO->getAll(), true);
                                    $id = $_GET['id'] ?? "";

                                    if (!$brands) {
                                        http_response_code(404);
                                        echo "<tr><td colspan='4' class='text-center'>No brand found</td></tr>";
                                        return;
                                    }

                                    $brandSearchTerm = $_GET['q'] ?? "";
                                    $brandSearchTerm = trim($brandSearchTerm); // Trim whitespace
                                    $brandSearchTerm = htmlspecialchars($brandSearchTerm, ENT_QUOTES, 'UTF-8'); // Escape special characters

                                    $criteria = ['id', 'name', 'status'];

                                    $brandSortBy = $_GET['sortBy'] ?? 'id';
                                    $brandSortBy = in_array(strtolower($brandSortBy), $criteria) ? strtolower($brandSortBy) : "id"; // Default to 'id' if invalid

                                    $brandSortOrder = $_GET['sortOrder'] ?? 'neu';
                                    $brandSortOrder = strtolower($brandSortOrder) === 'asc'
                                        ? 'asc'
                                        : (strtolower($brandSortOrder) === 'desc'
                                            ? 'desc'
                                            : 'neu'); // Default to neutral if invalid

                                    if (isset($id) && !empty($id)) {
                                        $brand = json_decode($brandDAO->getOne("id", $id), true);
                                        $filteredSortedBrands = $brand ? [$brand] : [];
                                    } else {
                                        $filteredSortedBrands = $brandController->filterAndSortData(
                                            $brands,
                                            $brandSearchTerm,
                                            $brandSortBy,
                                            $brandSortOrder,
                                            $criteria
                                        );
                                    }

                                    $brandLimit = $_GET['limit'] ?? 10; // Ensure limit is positive
                                    $brandLimit = $brandLimit && (int)$brandLimit > 0 ? $brandLimit : 10; // Default to 10 if not set or invalid

                                    $brandTotal = count($filteredSortedBrands);
                                    $brandTotalPages = ceil($brandTotal / $brandLimit);

                                    $brandActive = $_GET['page'] ?? 1;
                                    $brandActive = $brandActive && (int)$brandActive > 0 ? $brandActive : 1; // Default to 1 if not set or invalid

                                    $brandOffset = ($brandActive - 1) * $brandLimit;

                                    if ($brandTotal === 0) {
                                        $brandStart = 0;
                                        $brandEnd = 0;
                                    } else {
                                        $brandStart = ($brandActive - 1) * $brandLimit;
                                        $brandStart = max($brandStart, 0); // Ensure start is not negative
                                        $brandEnd = min($brandStart + $brandLimit, $brandTotal);
                                        $brandEnd = max($brandEnd, $brandStart + 1); // Ensure end is at least one more than start
                                    }

                                    $sortedBrands = array_slice($filteredSortedBrands, $brandOffset, $brandLimit);

                                    $i = 1;
                                    if ($brandActive > $brandTotalPages) {
                                        $brandActive = $brandTotalPages;
                                    }

                                    // Display the filtered and sorted data
                                    if (empty($filteredSortedBrands) || (isset($filteredSortedData[0]) && $filteredSortedData[0] === 404)) {
                                        echo "<tr><td colspan='4' class='text-center'>No records found</td></tr>";
                                    } else {
                                        foreach ($sortedBrands as $brand) {
                                            echo "<tr>";
                                            echo "<td>" . htmlspecialchars($brand['id']) . "</td>";
                                            echo "<td>" . htmlspecialchars($brand['name']) . "</td>";
                                            echo "<td>" . setBadge($brand['status'] == 1 ? "Active" : "Inactive") . "</td>";
                                            echo "<td>
                                                <button class='btn btn-outline-primary' 
                                                    onclick='showModifyModal(\"update\", \"brand\", " . $brand["id"] . ")' 
                                                    data-bs-toggle='modal' data-bs-target='#brand-category-modify__modal'>
                                                    <i class='fas fa-edit'></i>
                                                </button>
                                                <button class='btn btn-outline-danger' onclick='deleteItem(\"brand\", " . htmlspecialchars($brand['id']) . ")'>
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
                                    <ul class="pagination" id="brand-pagination">
                                        <!-- Pagination items will be rendered by JS -->
                                    </ul>
                                </nav>

                                <div>
                                    Showing <span id="brand-management__brand-from"><?php echo $brandStart + 1 ?></span> - <span id="brand-management__ubrand-to"><?php echo $brandEnd ?></span>
                                    of <span id="brand-management__brand-count"><?php echo $brandTotal ?></span> brands
                                </div>
                            </div>
                        </div>


                        <div class="col-md-6">
                            <table class="table table-striped table-bordered table-hover responsive" id="category-management__table">
                                <thead>
                                    <tr>
                                        <th onclick="sortBy('id')">
                                            ID <?php echo setSortBy("id") ?>
                                        </th>
                                        <th onclick="sortBy('name')">
                                            Name <?php echo setSortBy("name") ?>
                                        </th>
                                        <th onclick="sortBy('status')">
                                            Status <?php echo setSortBy("status") ?>
                                        </th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="category-management__table-body">
                                    <?php
                                    $categories = json_decode($categoryDAO->getAll(), true);
                                    if (!$categories) {
                                        http_response_code(404);
                                        echo "<tr><td colspan='4' class='text-center'>No category found</td></tr>";
                                        return;
                                    }

                                    $id = $_GET['id'] ?? "";

                                    $categorySearchTerm = $_GET['q'] ?? "";
                                    $categorySearchTerm = trim($categorySearchTerm); // Trim whitespace
                                    $categorySearchTerm = htmlspecialchars($categorySearchTerm, ENT_QUOTES, 'UTF-8'); // Escape special characters

                                    $criteria = ['id', 'name', 'status'];

                                    $categorySortBy = $_GET['sortBy'] ?? 'id';
                                    $categorySortBy = in_array(strtolower($categorySortBy), $criteria) ? strtolower($categorySortBy) : 'id'; // Default to 'id' if invalid

                                    $categorySortOrder = $_GET['sortOrder'] ?? 'neu';
                                    $categorySortOrder = strtolower($categorySortOrder) === 'asc'
                                        ? 'asc'
                                        : (strtolower($categorySortOrder) === 'desc'
                                            ? 'desc'
                                            : 'neu'); // Default to neutral if invalid

                                    if (isset($id) && !empty($id)) {
                                        $category = json_decode($categoryDAO->getOne("id", $id), true);
                                        $filteredSortedCategory = $category ? [$category] : [];
                                    } else {
                                        $filteredSortedCategory = $categoryController->filterAndSortData(
                                            $categories,
                                            $categorySearchTerm,
                                            $categorySortBy,
                                            $categorySortOrder,
                                            $criteria
                                        );
                                    }

                                    $categoryLimit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
                                    $categoryLimit = $categoryLimit && $categoryLimit > 0 ? $categoryLimit : 10; // Default to 10 if not set or invalid

                                    $categoryActive = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                                    $categoryActive = $categoryActive && $categoryActive > 0 ? $categoryActive : 1; // Default to 1 if not set or invalid

                                    $categoryOffset = ($categoryActive - 1) * $categoryLimit;

                                    $categoryTotal = count($filteredSortedCategory);
                                    $categoryTotalPages = ceil($categoryTotal / $categoryLimit);

                                    if ($categoryTotal === 0) {
                                        $categoryStart = 0;
                                        $categoryEnd = 0;
                                    } else {
                                        $categoryStart = ($categoryActive - 1) * $categoryLimit;
                                        $categoryStart = max($categoryStart, 0); // Ensure start is not negative
                                        $categoryEnd = min($categoryStart + $categoryLimit, $categoryTotal);
                                        $categoryEnd = max($categoryEnd, $categoryStart + 1); // Ensure end is at least one more than start
                                    }

                                    $sortedCategory = array_slice($filteredSortedCategory, $categoryOffset, $categoryLimit);
                                    $i = 1;
                                    if ($categoryActive > $categoryTotalPages) {
                                        $categoryActive = $categoryTotalPages;
                                    }

                                    // Display the filtered and sorted data
                                    if (empty($filteredSortedCategory) || (isset($filteredSortedData[0]) && $filteredSortedData[0] === 404)) {
                                        echo "<tr><td colspan='11' class='text-center'>No records found</td></tr>";
                                    } else {
                                        foreach ($sortedCategory as $category) {
                                            echo "<tr>";
                                            echo "<td>" . htmlspecialchars($category['id']) . "</td>";
                                            echo "<td>" . htmlspecialchars($category['name']) . "</td>";
                                            echo "<td>" . setBadge($category['status'] == 1 ? "Active" : "Inactive") . "</td>";
                                            echo "<td>
                                                <button class='btn btn-outline-primary' 
                                                    onclick='showModifyModal(\"update\", \"category\", " . $category["id"] . ")' 
                                                    data-bs-toggle='modal' data-bs-target='#brand-category-modify__modal'>
                                                    <i class='fas fa-edit'></i>
                                                </button>
                                                <button class='btn btn-outline-danger' onclick='deleteItem(\"category\", " . htmlspecialchars($category['id']) . ")'>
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
                                    <ul class="pagination" id="category-pagination">
                                        <!-- Pagination items will be rendered by JS -->
                                    </ul>
                                </nav>

                                <div>
                                    Showing <span id="category-management__category-from"><?php echo $categoryStart + 1 ?></span> - <span id="category-management__category-to"><?php echo $categoryEnd ?></span>
                                    of <span id="category-management__category-count"><?php echo $categoryTotal ?></span> categories
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <div class="modal fade" id="brand-category-modify__modal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="brand-category-modify-form" onsubmit="onSubmitModifyForm(event)">
                        <input type="hidden" id="item-id" name="id" value="" />
                        <div class="mb-3">
                            <label for="item-name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="item-name" name="name" value="" />
                        </div>
                        <div class="mb-3" id="type-group" style="display: none;">
                            <label for="item-type" class="form-label">Type</label>
                            <select class="form-select" id="item-type" name="type">
                                <option value="brand">Brand</option>
                                <option value="category">Category</option>
                            </select>
                        </div>
                        <div class="mb-3" id="status-group">
                            <label for="item-status" class="form-label">Status</label>
                            <select class="form-select" id="item-status" name="status">
                                <option value="0">Inactive</option>
                                <option value="1">Active</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="brand-category-modify__submit" form="brand-category-modify-form">Save changes</button>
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

    // Pagination logic
    createPagination({
        totalPages: <?php echo (int)$brandTotalPages ?>,
        currentPage: <?php echo (int)$brandActive ?>,
        containerId: "#brand-pagination",
        limit: <?php echo (int)$brandLimit ?>
    });
    createPagination({
        totalPages: <?php echo (int)$categoryTotalPages ?>,
        currentPage: <?php echo (int)$categoryActive ?>,
        containerId: "#category-pagination",
        limit: <?php echo (int)$categoryLimit ?>
    });

    function showModifyModal(mode, type = "", id) {
        if (mode === "create") {
            $("#brand-category-modify__modal .modal-title").text("Create Item");
            $("#brand-category-modify__modal .modal-body").append("<i>Status will be automatically set as \"Active\"</i>")
            $("#type-group").show();
            $("#status-group").hide();
        } else {
            if (type === "brand") {
                $("#brand-category-modify__modal .modal-title").text(`Update Brand #${id}`);
            } else {
                $("#brand-category-modify__modal .modal-title").text(`Update Category #${id}`);
            }
            $("#type-group").hide();
            $("#status-group").show();
            getById(type, id);
        }
    }

    function getById(type, id) {
        console.warn(type, id);
        if (!type || (id === undefined || id === null || id === "")) {
            console.error("Type and ID are required to fetch item by ID.");
            return;
        }
        type = type === "brand" ? "brands" : "categories";

        $.ajax({
            type: "GET",
            url: `./api/${type}/get-by-id.php?id=${id}`,
            dataType: "json"
        }).done((response, textStatus, jqXHR) => {
            if (jqXHR.status === 200) {
                const data = response.data;
                console.log("Response:", data);
                $("#item-id").val(data.id);
                $("#item-name").val(data.name);
                $("#item-status").val(Number(data.status));
            }
        }).fail((e) => {
            const error = e.responseJSON || JSON.parse(e.responseText);
            console.error(error.message);
            toastr.error(error.message, "Error");
        });
    }

    function searchItem(event) {
        event.preventDefault();
        const searchValue = $('#brand-category-management__search').val();
        const url = `./categories.php?q=${searchValue}`;

        // Redirect to the search URL
        window.location.href = url;
    }

    function onSubmitModifyForm(e) {
        e.preventDefault();
        const formData = new FormData(document.getElementById('brand-category-modify-form'));
        let data = Object.fromEntries(formData.entries());

        // Validate the form data
        const itemId = Number($('#item-id').val());

        const itemType = (() => {
            if (itemId && itemId !== "") {
                return $("#brand-category-modify__modal .modal-title").text().includes("Brand") ? "brand" : "category";
            }
            return $("#item-type").val();
        })();

        const url = itemId && itemId !== "" ? `./api/${itemType === "brand" ?
            "brands" : "categories"}/update.php?id=${itemId}` :
            `./api/${itemType === "brand" ? "brands" : "categories"}/create.php`;

        $.ajax({
            type: itemId ? 'PATCH' : 'POST',
            url: url,
            data: JSON.stringify(data),
            processData: false,
            contentType: "application/json",
            dataType: "json" // Đảm bảo parse response thành JSON
        }).done((response, textStatus, jqXHR) => {
            console.log("Status:", jqXHR.status);
            console.log("Response:", response);

            if (jqXHR.status === 201) {
                toastr.success(response.message, "Success", toastrOptions);
                $('#brand-category-modify__modal').modal('hide');

                setTimeout(() => {
                    location.reload();
                }, 3000);
            } else if (jqXHR.status === 304) {
                toastr.info("No changes have been made to this item.", "Info");
            }
        }).fail((e) => {
            const error = e.responseJSON || JSON.parse(e.responseText);
            console.error(error);

            if ([400, 401, 403, 405, 409].includes(e.status)) {
                toastr.error(error.message, "Error");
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
                toastr.error(errors.join("<br>"), "Unprocessable Entity");
                return;
            }
        });
    }

    function deleteItem(type, id) {
        Swal.fire({
            title: "Delete item",
            text: `Are you sure want to delete this ${type}?`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'DELETE',
                    url: `./api/${type === "brand" ? "brands": "categories"}/delete.php?id=${id}`,
                    dataType: "json"
                }).done((response, textStatus, jqXHR) => {
                    console.log("Status:", jqXHR.status);
                    console.log("Response:", response);

                    if (jqXHR.status === 200) {
                        toastr.success(response.message, "Success");
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    }
                }).fail((e) => {
                    const error = e.responseJSON || JSON.parse(e.responseText);
                    console.error(error.message);

                    if ([400, 401, 403, 405, 409].includes(e.status)) {
                        toastr.error(error.message, "Error");
                        return;
                    }
                });
            }
        });
    }
</script>

</html>