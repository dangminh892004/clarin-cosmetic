<?php
session_start();

require_once dirname(__DIR__) . "/DAO/DatabaseConnector.php";
require_once dirname(__DIR__) . "/DAO/UserDAO.php";
require_once dirname(__DIR__) . "/Controller/UserController.php";
require_once dirname(__DIR__) . "/utils/ErrorHandler.php";

use Src\Controller\UserController;
use Src\DAO\DatabaseConnector;
use Src\DAO\UserDAO;

$database = new DatabaseConnector();
$connection = $database->get_connection();
$dao = new UserDAO($connection);
$controller = new UserController($dao);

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
    <title>User Management</title>

    <?php require_once dirname(__DIR__) . "/utils/tag-includes.php" ?>

    <link rel="stylesheet" href="./css/admin-layout.css">
    <link rel="stylesheet" href="./css/admin-general.css">
    <link rel="stylesheet" href="./css/user-management.css">

    <script src="./js/admin-main.js" type="text/javascript" charset="UTF-8"></script>
</head>

<body>
    <div class="admin__layout">
        <?php include_once "./includes/sidebar.php"; ?>

        <div class="admin__content-container" style="width: calc(100% - 16rem)">
            <?php include_once "./includes/header.php"; ?>
            <main class="admin__content">
                <div class="user-management__container">
                    <div class="d-flex gap-2">
                        <h2 class="text-2xl font-bold">User Management</h2>
                        <button class="btn btn-outline-success" onclick="showModifyUserModal('create')"
                            data-bs-toggle='modal' data-bs-target='#user-modify__modal'>
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>

                    <div class="user-management__filter my-3">
                        <div class="user-management__filter-search">
                            <form id="user-management__search-form" onsubmit="searchUser(event); return false;">
                                <div class="input-group">
                                    <input class="form-control" placeholder="Input keyword(s) or the ID of the record that you want to search"
                                        id="user-management__search" />
                                    <button class="btn btn-outline-secondary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                        <div class="user-management__filter-limit">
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

                    <table class="table table-striped table-bordered table-hover responsive" id="user-management__table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th onclick="sortBy('id')">
                                    ID <?php echo setSortBy('id'); ?>
                                </th>
                                <th onclick="sortBy('name')">
                                    Full name <?php echo setSortBy('name'); ?>
                                </th>
                                <th onclick="sortBy('gender')">
                                    Gender <?php echo setSortBy('gender'); ?>
                                </th>
                                <th onclick="sortBy('email')">
                                    Email <?php echo setSortBy('email'); ?>
                                </th>
                                <th onclick="sortBy('phone')">
                                    Phone <?php echo setSortBy('phone'); ?>
                                </th>
                                <th onclick="sortBy('role')">
                                    Role <?php echo setSortBy('role'); ?>
                                </th>
                                <th onclick="sortBy('status')">
                                    Status <?php echo setSortBy('status'); ?>
                                </th>
                                <th onclick="sortBy('create_at')">
                                    Registered date <?php echo setSortBy('create_at'); ?>
                                </th>
                                <th onclick="sortBy('logged_in')">
                                    Last login <?php echo setSortBy('logged_in'); ?>
                                </th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody class="user-management__table-body">
                            <?php
                            $users = json_decode($dao->getAll(), true);
                            $id = $_GET['id'] ?? "";

                            if (!$users) {
                                http_response_code(404);
                                echo "<tr><td colspan='11' class='text-center'>No user found</td></tr>";
                            }

                            $searchTerm = $_GET["q"] ?? "";
                            $searchTerm = trim($searchTerm); // Trim whitespace
                            $searchTerm = htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8'); // Escape special characters

                            $criteria = ["id", "name", "gender", "email", "phone", "role", "status", "create_at", "logged_in"];

                            $sortBy = $_GET["sortBy"] ?? "id";

                            $sortOrder = $_GET["sortOrder"] ?? "neu";
                            $sortOrder = strtolower($sortOrder) === "asc" ? "asc" : (strtolower($sortOrder) === "desc" ? "desc" : "neu");

                            if (isset($id) && !empty($id)) {
                                $user = json_decode($dao->getOne("id", $id), true);
                                $user ? $filteredSortedData = [$user] : $filteredSortedData = [];
                            } else {
                                $filteredSortedData = $controller->filterAndSortData(
                                    $users,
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
                                echo "<tr><td colspan='11' class='text-center'>No records found</td></tr>";
                            }

                            foreach ($sortedData as $user) {
                                echo "<tr>";
                                echo "<td>" . ($i++) . "</td>";
                                echo "<td>{$user['id']}</td>";
                                echo "<td>{$user['name']}</td>";

                                // Gender display
                                $gender = isset($user['gender']) ? ((int)$user['gender'] === 0 ? 'Male' : ((int)$user['gender'] === 1 ? 'Female' : 'Other')) : 'N/A';
                                echo "<td>{$gender}</td>";

                                echo "<td>{$user['email']}</td>";
                                echo "<td>{$user['phone']}</td>";

                                // Role badge
                                $roleClass = ($user['role'] == 1) ? "success" : "danger";
                                $roleText = ($user['role'] == 1) ? "User" : "Admin";
                                echo "<td><div class='badge text-bg-{$roleClass}'>{$roleText}</div></td>";

                                // Status badge
                                $statusMap = [
                                    1 => ["success", "Active"],
                                    2 => ["warning", "Pending"],
                                    0 => ["danger", "Inactive"]
                                ];
                                $status = $statusMap[$user['status']] ?? ["secondary", "Unknown"];
                                echo "<td><div class='badge text-bg-{$status[0]}'>{$status[1]}</div></td>";

                                echo "<td>{$user['create_at']}</td>";
                                echo "<td>{$user['logged_in']}</td>";

                                // Actions
                                $id = htmlspecialchars($user['id']);
                                echo "<td>
                                    <button class='btn btn-outline-primary' data-id='{$id}' data-bs-toggle='modal' data-bs-target='#user-modify__modal'
                                        onclick='showModifyUserModal.call(this)'>
                                        <i class='fas fa-edit'></i>
                                    </button>
                                    <button class='btn btn-outline-danger'>
                                        <i class='fas fa-trash' onclick='deleteUser($id)'></i>
                                    </button>
                                </td>";
                                echo "</tr>";
                            }

                            ?>
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-between user-select-none">
                        <nav aria-label="pagination">
                            <ul class="pagination" id="user-pagination">
                                <!-- Pagination items will be rendered by JS -->
                            </ul>
                        </nav>

                        <div>
                            Showing <span id="user-management__user-from"><?php echo $start + 1 ?></span> - <span id="user-management__user-to"><?php echo $end ?></span>
                            of <span id="user-management__user-count"><?php echo $total ?></span> users
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <div class="modal fade" id="user-modify__modal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="user-modify-form" onsubmit="onSubmitUserModifyForm(event)">
                        <input type="hidden" id="user-id" name="id" value="" />
                        <div class="mb-3">
                            <label for="user-name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="user-name" name="name" value="" />
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="user-dob" class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" id="user-dob" name="dob" value="" />
                            </div>
                            <div class="col-md-6">
                                <label for="user-gender" class="form-label">Gender</label>
                                <select class="form-select" id="user-gender" name="gender">
                                    <option value="-1">Choose gender</option>
                                    <option value="0">Male</option>
                                    <option value="1">Female</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="user-email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="user-email" name="email" value="" />
                            </div>
                            <div class="col-md-6">
                                <label for="user-phone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="user-phone" name="phone" value="" />
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="user-role" class="form-label">Role</label>
                            <select class="form-select" id="user-role" name="role">
                                <option value="0">Admin</option>
                                <option value="1">User</option>
                            </select>
                        </div>
                        <div class="mb-3" id="status-group">
                            <label for="user-status" class="form-label">Status</label>
                            <select class="form-select" id="user-status" name="status">
                                <option value="0">Inactive</option>
                                <option value="1">Active</option>
                                <option value="2">Pending</option>
                            </select>
                        </div>
                        <div class="mb-3" id="password-group">
                            <label for="user-password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="user-password" name="password" placeholder="Password" />
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="user-modify__submit" form="user-modify-form">Save changes</button>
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
        totalPages: <?php echo (int)$totalPages ?>,
        currentPage: <?php echo (int)$active ?>,
        containerId: "#user-pagination",
        limit: <?php echo (int)$limit ?>
    });

    function showModifyUserModal(mode) {
        if (mode === "create") {
            $("#user-modify__modal .modal-title").text("Create User");
            $("#user-id").val("");
            $("#user-name").val("");
            $('#user-dob').val("");
            $('#user-gender').val(-1);
            $("#user-email").val("");
            $("#user-phone").val("");
            $('#user-role').val(0);
            $("#user-password").val("");
            $('#status-group').hide();
            $('#password-group').show();
        } else {
            const userId = $(this).data('id');
            $("#user-modify__modal .modal-title").text(`Update User #${userId}`);
            const user = <?php echo json_encode($users); ?>.find(user => user.id == userId);
            console.log(user);
            if (user) {
                $('#user-id').val(user.id);
                $('#user-name').val(user.name);
                $('#user-dob').val(user.dob);
                $('#user-gender').val(user.gender ? 1 : 0);
                $('#user-email').val(user.email);
                $('#user-phone').val(user.phone);
                $('#user-role').val(user.role);
                $('#user-status').val(user.status);
                $('#status-group').show();
                $('#password-group').hide();

                // Set other fields as needed
            } else {
                toastr.error("User not found", "error");
            }
        }
    }

    function searchUser(event) {
        event.preventDefault();
        const searchValue = $('#user-management__search').val();
        const url = `./user-management.php?q=${searchValue}`;

        // Redirect to the search URL
        window.location.href = url;
    }

    function onSubmitUserModifyForm(e) {
        e.preventDefault();
        const formData = new FormData(document.getElementById('user-modify-form'));
        let data = Object.fromEntries(formData.entries());
        data.gender = Number(data.gender);
        data.role = Number(data.role);
        data.status = Number(data.status);

        // Validate the form data
        const userId = Number($('#user-id').val());
        const url = userId ? `./api/users/update.php?id=${userId}` : './api/users/create.php';

        $.ajax({
            type: userId ? 'PATCH' : 'POST',
            url: url,
            data: JSON.stringify(data),
            processData: false,
            contentType: "application/json",
            dataType: "json" // Đảm bảo parse response thành JSON
        }).done((response, textStatus, jqXHR) => {
            console.log("Status:", jqXHR.status);
            console.log("Response:", response);

            if (jqXHR.status === 201) {
                toastr.success(response.message, "Success");
                $('#user-modify__modal').modal('hide');

                setTimeout(() => {
                    location.reload();
                }, 3000);
            } else if (response.status === 304) {
                toastrInfo("Info", "No changes have been made to this user.");
            }
        }).fail((e) => {
            const error = e.responseJSON || JSON.parse(e.responseText);
            console.error(error.message);

            if ([400, 401, 403, 405, 409].includes(e.status)) {
                toastr.error(error.message, "Error");
                return;
            }

            if (e.status === 500) {
                toastr.error(error.error.message, "Error 500", toastrOptions);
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

    function deleteUser(id) {
        Swal.fire({
            title: 'Delete User',
            text: "Are you sure want to delete this user?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: 'DELETE',
                    url: `./api/users/delete.php?id=${id}`,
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
                    console.error(error.message);
                    toastr.error(error.message, "Error");
                });
            }
        });
    }
</script>

</html>