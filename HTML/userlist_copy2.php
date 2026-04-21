<?php

session_start();

if(!$_SESSION['userID']){
    header('location: login.php');
}else{

include("include/db.php");

$user_name_login = $_SESSION['Username'];

//PAGINATION SETUP 
$limit = 10; // Number of records per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Count total users for pagination
$count_query = "SELECT COUNT(*) as total FROM users";
$count_result = mysqli_query($conn, $count_query);
$count_row = mysqli_fetch_assoc($count_result);
$total_records = $count_row['total'];

// Calculate total pages
$total_pages = ceil($total_records / $limit);

// Query to fetch users with roles with LIMIT for pagination
$query_select_user = "SELECT users.*, role_table.role_name 
                      FROM users 
                      LEFT JOIN role_table ON users.role_id = role_table.role_id
                      LIMIT $limit OFFSET $offset";
$result_select_user = mysqli_query($conn, $query_select_user);

// Optional: Show error if query fails
if (!$result_select_user) {
    die("Query Failed: " . mysqli_error($conn));
}

?>


<head>
    <?php include('include/header.php'); ?>
    <title>User List</title>
    <style>
    /* 🔹 Top Search Bar Container */
    #navbar-collapse {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding: 15px 20px;
        /*background-color: #fff;
        border-radius: 5px;
        */
    }

    /* 🔹 Form controls (inputs + selects) */
    #navbar-collapse input.form-control,
    #navbar-collapse select.form-select {
        width: 180px;
        min-width: 160px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 8px 10px;
        transition: 0.25s;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
        background-color: #f9fafb;
    }

    #navbar-collapse input.form-control:focus,
    #navbar-collapse select.form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        background-color: #fff;
    }

    /* 🔹 Search button */
    #navbar-collapse button {
        background-color: #2563eb;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 9px 15px;
        font-size: 15px;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #navbar-collapse button:hover {
        background-color: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 3px 6px rgba(37, 99, 235, 0.2);
    }

    /* 🔹 Inputs on smaller screens */
    @media (max-width: 992px) {
        #navbar-collapse {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }

        #navbar-collapse input.form-control,
        #navbar-collapse select.form-select,
        #navbar-collapse button {
            width: 100%;
        }
    }
    </style>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php include('include/side-nav.php'); ?>
            <div class="layout-page">
                <?php include("include/top-navbar.php"); ?>

                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h3>User List</h3>
                        <div class="card">
                            <div class="table-responsive text-nowrap">
                                <table class="table">
                                    <tr>
                                        <!--Table top bar-->
                                        <!--div
                                        class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
                                        <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
                                            <i class="icon-base bx bx-menu icon-md"></i>
                                        </a>
                                        </div-->

                                        <div class=" d-flex align-items-center justify-content-end"
                                            id="navbar-collapse">

                                            <!-- UserId -->
                                            <div class="mb-1">
                                                <div class="d-flex justify-content-center mb-1">
                                                    <div class="input-group w-70">
                                                        <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                        <input type="text" class="form-control border-start-0 shadow-sm"
                                                            id="UserSearch" placeholder="User ID">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- UserId -->
                                            <div class="mb-1">
                                                <div class="d-flex justify-content-center mb-1">
                                                    <div class="input-group w-70">
                                                        <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                        <input type="text" class="form-control border-start-0 shadow-sm"
                                                            id="PhoneSearch" placeholder="Phone">
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Emp no -->
                                            <div class="mb-1">
                                                <div class="d-flex justify-content-center mb-1">
                                                    <div class="input-group w-70">
                                                        <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                        <input type="text" class="form-control border-start-0 shadow-sm"
                                                            id="EmpSearch" placeholder="EMP NO">
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Email -->
                                            <div class="mb-1">
                                                <div class="d-flex justify-content-center mb-1">
                                                    <div class="input-group w-70">
                                                        <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                        <input type="text" class="form-control border-start-0 shadow-sm"
                                                            id="EmailSearch" placeholder="Email">
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Name -->
                                            <div class="mb-1">
                                                <div class="d-flex justify-content-center mb-1">
                                                    <div class="input-group w-70">
                                                        <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                        <input type="text" class="form-control border-start-0 shadow-sm"
                                                            id="NameSearch" placeholder="Name">
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Emp Status -->
                                            <div class="mb-1">
                                                <div class="d-flex justify-content-center mb-1">
                                                    <div class="input-group w-70">
                                                        <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                        <select id="emp_status" name="emp_status"
                                                            class="select2 form-select">
                                                            <option value="">EMP Status</option>
                                                            <option value="0">Probation</option>
                                                            <option value="1">Permanent</option>
                                                        </select>

                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Role -->
                                            <div class="mb-1">
                                                <div class="d-flex justify-content-center mb-1">
                                                    <div class="input-group w-70">
                                                        <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                        <select id="role" name="role" class="select2 form-select">
                                                            <option value="">Role</option>
                                                            <?php
                                                $role_query = "SELECT role_id, role_name FROM role_table WHERE role_status = '1' ";
                                                $role_result = mysqli_query($conn, $role_query);

                                                if($role_result && mysqli_num_rows($role_result) > 0) {
                                                    while ($role = mysqli_fetch_assoc($role_result)) {
                                                        echo '<option value="' . $role['role_id'] . '">' . $role['role_name'] . '</option>';
                                                    }
                                                }
                                                
                                                ?>


                                                        </select>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-1">
                                                <div class="d-flex justify-content-center mb-1">
                                                    <button id="searchBtn" class="btn btn-primary">
                                                        <i class="bx bx-search"></i>
                                                    </button>

                                                </div>
                                            </div>
                                            <!--button><i class="bx bx-search"></i></button-->
                                            <!-- Search Icon >
                                            <div class="mb-1">
                                                <div class="d-flex justify-content-center mb-1">
                                                    <div class="input-group w-100">
                                                        <button class="input-group-text bg-white border-end-1"><i
                                                                class="bx bx-search"></i></button>

                                                    </div>
                                                </div>
                                            </div-->
                                        </div>
                                    </tr>
                                    <!--Top bar in table-->
                                    <thead>

                                        <tr>
                                            <th>User Id</th>
                                            <th>EMP NO</th>
                                            <th>First Name</th>
                                            <th>E-mail</th>
                                            <th>Phone Number</th>
                                            <th>Address</th>
                                            <th>Role</th>
                                            <th>EMP Status</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">
                                        <?php if(mysqli_num_rows($result_select_user) > 0): ?>
                                        <?php while($row_select_user = mysqli_fetch_assoc($result_select_user)): ?>
                                        <tr>
                                            <td><?= $row_select_user['user_id']; ?></td>
                                            <td><?= $row_select_user['emp_no']; ?></td>
                                            <td><?= $row_select_user['f_name']; ?></td>
                                            <td><?= $row_select_user['email']; ?></td>
                                            <td><?= $row_select_user['phone_number']; ?></td>
                                            <td><?= $row_select_user['address']; ?></td>
                                            <td><?= $row_select_user['role_name']; ?></td>
                                            <td>
                                                <?php if ($row_select_user['emp_status'] == 0) { ?>
                                                <span class="badge bg-label-warning ">Probation</span>
                                                <?php } else {?>
                                                <span class="badge bg-label-info ">Permanent</span>
                                                <?php } ?>

                                            </td>
                                            <td>
                                                <?php if ($row_select_user['status'] == 1) { ?>
                                                <span class="badge bg-label-success ">Active</span>
                                                <?php } else {?>
                                                <span class="badge bg-label-danger ">Inactive</span>
                                                <?php } ?>

                                            </td>
                                            <td>
                                                <?php if($row_select_user['status'] == 1): ?>
                                                <button class="btn btn-sm btn-success status-toggle"
                                                    data-id="<?= $row_select_user['user_id']; ?>"
                                                    data-status="0">Active</button>
                                                <?php else: ?>
                                                <button class="btn btn-sm btn-danger status-toggle"
                                                    data-id="<?= $row_select_user['user_id']; ?>"
                                                    data-status="1">Inactive</button>
                                                <?php endif; ?>

                                                <button class="btn btn-sm btn-primary editBtn"
                                                    id="editModalBtn<?= $row_select_user['user_id']; ?>">Edit</button>
                                            </td>
                                        </tr>

                                        <!-- Edit Modal -->
                                        <div class="modal fade" id="editModal<?= $row_select_user['user_id']; ?>">
                                            <div class="modal-dialog">
                                                <form id="editUserForm">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit User -
                                                                <?= $row_select_user['user_id']; ?></h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <input type="hidden" name="id"
                                                                id="edit_id<?= $row_select_user['user_id']; ?>"
                                                                value="<?= $row_select_user['user_id']; ?>">
                                                            <div class="mb-3">
                                                                <label for="emp_no<?= $row_select_user['user_id']; ?>"
                                                                    class="form-label">EMP NO:</label>
                                                                <input type="text" name="emp_no"
                                                                    id="emp_no<?= $row_select_user['user_id']; ?>"
                                                                    class="form-control"
                                                                    value="<?= $row_select_user['emp_no']; ?>">
                                                                <small class="text-danger"
                                                                    id="error-emp_no<?= $row_select_user['user_id']; ?>"></small>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="f_name<?= $row_select_user['user_id']; ?>"
                                                                    class="form-label">Full Name</label>
                                                                <input type="text" name="f_name"
                                                                    id="f_name<?= $row_select_user['user_id']; ?>"
                                                                    class="form-control"
                                                                    value="<?= $row_select_user['f_name']; ?>">
                                                                <small class="text-danger"
                                                                    id="error-f_name<?= $row_select_user['user_id']; ?>"></small>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="email<?= $row_select_user['user_id']; ?>"
                                                                    class="form-label">Email</label>
                                                                <input type="email" name="email"
                                                                    id="email<?= $row_select_user['user_id']; ?>"
                                                                    class="form-control"
                                                                    value="<?= $row_select_user['email']; ?>">
                                                                <small class="text-danger"
                                                                    id="error-email<?= $row_select_user['user_id']; ?>"></small>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label
                                                                    for="phone_number<?= $row_select_user['user_id']; ?>"
                                                                    class="form-label">Phone Number</label>
                                                                <input type="text" name="phone_number"
                                                                    id="phone_number<?= $row_select_user['user_id']; ?>"
                                                                    class="form-control"
                                                                    value="<?= $row_select_user['phone_number']; ?>">
                                                                <small class="text-danger"
                                                                    id="error-phone_number<?= $row_select_user['user_id']; ?>"></small>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="address<?= $row_select_user['user_id']; ?>"
                                                                    class="form-label">Address</label>
                                                                <input type="text" name="address"
                                                                    id="address<?= $row_select_user['user_id']; ?>"
                                                                    class="form-control"
                                                                    value="<?= $row_select_user['address']; ?>">
                                                                <small class="text-danger"
                                                                    id="error-address<?= $row_select_user['user_id']; ?>"></small>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label
                                                                    for="emp_status<?= $row_select_user['user_id']; ?>"
                                                                    class="form-label">Employee Status</label>
                                                                <select name="emp_status"
                                                                    id="emp_status<?= $row_select_user['user_id']; ?>"
                                                                    class="form-select">
                                                                    <option value="0"
                                                                        <?= $row_select_user['emp_status'] == 0 ? 'selected' : '' ?>>
                                                                        Probation</option>
                                                                    <option value="1"
                                                                        <?= $row_select_user['emp_status'] == 1 ? 'selected' : '' ?>>
                                                                        Permanent</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="password<?= $row_select_user['user_id']; ?>"
                                                                    class="form-label">Password</label>
                                                                <input type="text" name="password"
                                                                    id="password<?= $row_select_user['user_id']; ?>"
                                                                    class="form-control"
                                                                    value="<?= $row_select_user['password']; ?>">

                                                                <small class="text-danger"
                                                                    id="error-password<?= $row_select_user['user_id']; ?>"></small>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-primary"
                                                                id="submitBtn<?= $row_select_user['user_id']; ?>">Update</button>
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <script>
                                        $(document).ready(function() {
                                            $('#editModalBtn<?= $row_select_user['user_id']; ?>').click(
                                                function() {
                                                    $('#password<?= $row_select_user['user_id']; ?>')
                                                        .val(
                                                            ""); // clear field
                                                    $('#editModal<?= $row_select_user['user_id']; ?>')
                                                        .modal('show');
                                                });

                                            $('#submitBtn<?= $row_select_user['user_id']; ?>').click(
                                                function() {
                                                    // Clear previous errors
                                                    $('small.text-danger').text('');

                                                    var edit_id = $(
                                                            '#edit_id<?= $row_select_user['user_id']; ?>'
                                                        )
                                                        .val().trim();
                                                    var emp_no = $(
                                                            '#emp_no<?= $row_select_user['user_id']; ?>'
                                                        )
                                                        .val().trim();
                                                    var f_name = $(
                                                            '#f_name<?= $row_select_user['user_id']; ?>'
                                                        )
                                                        .val().trim();
                                                    var email = $(
                                                            '#email<?= $row_select_user['user_id']; ?>'
                                                        )
                                                        .val().trim();
                                                    var phone_number = $(
                                                        '#phone_number<?= $row_select_user['user_id']; ?>'
                                                    ).val().trim();
                                                    var address = $(
                                                            '#address<?= $row_select_user['user_id']; ?>'
                                                        )
                                                        .val().trim();
                                                    var emp_status = $(
                                                        '#emp_status<?= $row_select_user['user_id']; ?>'
                                                    ).val();
                                                    var password = $(
                                                            '#password<?= $row_select_user['user_id']; ?>'
                                                        )
                                                        .val().trim();

                                                    let isValid = true;

                                                    if (emp_no === "") {
                                                        $('#error-emp_no<?= $row_select_user['user_id']; ?>')
                                                            .text("EMP No is required");
                                                        isValid = false;
                                                    }
                                                    if (f_name === "") {
                                                        $('#error-f_name<?= $row_select_user['user_id']; ?>')
                                                            .text("Full name is required");
                                                        isValid = false;
                                                    }
                                                    if (email === "") {
                                                        $('#error-email<?= $row_select_user['user_id']; ?>')
                                                            .text("Email is required");
                                                        isValid = false;
                                                    } else if (!/^\S+@\S+\.\S+$/.test(email)) {
                                                        $('#error-email<?= $row_select_user['user_id']; ?>')
                                                            .text("Invalid email format");
                                                        isValid = false;
                                                    }
                                                    if (phone_number === "") {
                                                        $('#error-phone_number<?= $row_select_user['user_id']; ?>')
                                                            .text("Phone number is required");
                                                        isValid = false;
                                                    } else if (!/^\d{9}$/.test(phone_number)) {
                                                        $('#error-phone_number<?= $row_select_user['user_id']; ?>')
                                                            .text("Enter valid 10-digit number");
                                                        isValid = false;
                                                    }
                                                    if (address === "") {
                                                        $('#error-address<?= $row_select_user['user_id']; ?>')
                                                            .text("Address is required");
                                                        isValid = false;
                                                    }

                                                    // Password (only check if entered)
                                                    if (password !== "" && password.length < 6) {
                                                        $('#error-password<?= $row_select_user['user_id']; ?>')
                                                            .text(
                                                                "Password must be at least 6 characters"
                                                            );
                                                        isValid = false;
                                                    }

                                                    if (isValid) {
                                                        $.post("updateuser.php", {
                                                            edit_id: edit_id,
                                                            emp_no: emp_no,
                                                            f_name: f_name,
                                                            email: email,
                                                            phone_number: phone_number,
                                                            address: address,
                                                            password: password, // send password (may be empty)
                                                            emp_status: emp_status
                                                        }).done(function(data) {
                                                            if (data == "yes") {
                                                                $('#editModal<?= $row_select_user['user_id']; ?>')
                                                                    .modal('hide');
                                                                Swal.fire("UPDATED",
                                                                    "Data saved",
                                                                    "success").then(
                                                                    () =>
                                                                    location.reload());
                                                            } else {
                                                                Swal.fire("ERROR",
                                                                    "Data not saved",
                                                                    "error");
                                                            }
                                                        });
                                                    }
                                                });



                                        });
                                        </script>

                                        <?php endwhile; ?>
                                        <?php else: ?>
                                        <tr>
                                            <td colspan="9" class="text-center">There is no record</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center my-3">
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm">
                                <!-- Previous Button -->
                                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $page-1 ?>"><i
                                            class="bx bx-chevrons-left"></i></a>
                                </li>

                                <!-- Page Numbers -->
                                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                </li>
                                <?php endfor; ?>

                                <!-- Next Button -->
                                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $page+1 ?>"><i
                                            class="bx bx-chevrons-right"></i></a>
                                </li>
                            </ul>
                        </nav>
                    </div>

                    <?php include('include/script.php'); ?>
                    <?php include('include/footer.php'); ?>
                </div>
            </div>
        </div>

        <script>
        document.addEventListener("DOMContentLoaded", function() {
            const statusButtons = document.querySelectorAll(".status-toggle");
            statusButtons.forEach(button => {
                button.addEventListener("click", function() {
                    const userId = this.dataset.id;
                    const newStatus = this.dataset.status;
                    const statusText = newStatus == 1 ? "activate" : "deactivate";

                    Swal.fire({
                        title: `Are you sure?`,
                        text: `You are about to ${statusText} this user.`,
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Yes, confirm",
                        cancelButtonText: "Cancel",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href =
                                `active.php?id=${userId}&status=${newStatus}`;
                        }
                    });
                });
            });
        });
        </script>


        <!--User search -->
        <script>
        $(document).ready(function() {

            function searchUsers() {
                $.ajax({
                    url: "user_search_userlist.php",
                    type: "POST",
                    data: {
                        user_id: $("#UserSearch").val(),
                        emp_no: $("#EmpSearch").val(),
                        email: $("#EmailSearch").val(),
                        phone: $("#PhoneSearch").val(),
                        name: $("#NameSearch").val(),
                        role: $("#role").val(),
                        emp_status: $("#emp_status").val()
                    },
                    success: function(data) {
                        $("tbody.table-border-bottom-0").html(data);
                    }
                });
            }

            $("#searchBtn").click(function(e) {
                e.preventDefault();
                searchUsers();
            });

        });
        </script>


    </div>
</body>



<?php } ?>