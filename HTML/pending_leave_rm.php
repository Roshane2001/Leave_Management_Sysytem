<?php

session_start();
    
if(!$_SESSION['userID']){
    header('location: login.php');
   
}else{

include("include/db.php");

 $user_name_login = $_SESSION['Username'];
 $user_id = $_SESSION['userID'];

 // Get user's department
 $user_dep_query = "SELECT dep_id FROM users WHERE user_id = '$user_id'";
 $user_dep_result = mysqli_query($conn, $user_dep_query);
 $user_dep_row = mysqli_fetch_assoc($user_dep_result);
 $user_dep_id = $user_dep_row['dep_id'];

     //PAGINATION SETUP 
$limit = 10; // Number of records per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Count total pending leaves for pagination
$count_query = "SELECT COUNT(*) as total 
                FROM leave_form 
                WHERE leave_status = 0 AND dep_id = '$user_dep_id'";  // pending
                
$count_result = mysqli_query($conn, $count_query);
$count_row = mysqli_fetch_assoc($count_result);
$total_records = $count_row['total'];
$total_pages = ceil($total_records / $limit);

// Fetch pending/process leaves for RM Leave Receive Table
$query_receive = "SELECT lf.leave_apply_id, lf.user_id, u.f_name AS f_name, lf.reason, lf.start_date, lf.end_date, lf.leave_status,
                  lt.leave_name, lf.files, lf.dep_id
                  FROM leave_form AS lf
                  JOIN leave_type AS lt ON lf.leave_id = lt.leave_id
                  JOIN users AS u ON lf.user_id = u.user_id
                  WHERE lf.leave_status = 0 AND lf.dep_id = '$user_dep_id'
                  ORDER BY lf.leave_apply_id DESC
                  LIMIT $limit OFFSET $offset";
// Pending
$result_receive = mysqli_query($conn, $query_receive);
if (!$result_receive) { die("Query Failed: " . mysqli_error($conn)); }

// Fetch approved leaves for HR Leave Approve Table
// $query_approve = "SELECT lf.leave_apply_id, lf.user_id, u.f_name,lf.reason, lf.start_date, lf.end_date, lf.leave_status,
//                    lt.leave_name
//                    FROM leave_form AS lf
//                    JOIN leave_type AS lt ON lf.leave_id = lt.leave_id
//                    JOIN users AS u ON lf.user_id = u.user_id
//                    WHERE lf.leave_status = 1"; // Process
// $result_approve = mysqli_query($conn, $query_approve);
// if (!$result_approve) { die("Query Failed: " . mysqli_error($conn)); }
                                    
?>
<html>

<head>
    <?php   include('include/header.php');  ?>
    <title>Pending Leaves</title>
    <style>
    /* 🔹 Top Search Bar Container */
    #navbar-collapse {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        padding: 15px 20px;
        background-color: #fff;
        border-radius: 5px;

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
                        <h3>Pending Leave</h3>
                        <!-- Basic Bootstrap Table/ content-wrapper-->
                        <div class="card">
                            <!--h5 class="card-header">HR Leave Receive Table</h5-->
                            <div class="table-responsive text-nowrap">
                                <table class="table">
                                    <thead>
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
                                                            <input type="text"
                                                                class="form-control border-start-0 shadow-sm"
                                                                id="UserSearch" placeholder="Leave ID">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Start date -->
                                                <div class="mb-1">
                                                    <div class="d-flex justify-content-center mb-1">
                                                        <div class="input-group w-70">
                                                            <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                            <input type="date"
                                                                class="form-control border-start-0 shadow-sm"
                                                                id="StartDate" placeholder="Start Date">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- End date -->
                                                <div class="mb-1">
                                                    <div class="d-flex justify-content-center mb-1">
                                                        <div class="input-group w-70">
                                                            <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                            <input type="date"
                                                                class="form-control border-start-0 shadow-sm"
                                                                id="EndDate" placeholder="End Date">
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Email -->
                                                <div class="mb-1">
                                                    <div class="d-flex justify-content-center mb-1">
                                                        <div class="input-group w-70">
                                                            <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                            <input type="text"
                                                                class="form-control border-start-0 shadow-sm"
                                                                id="UserID" placeholder="User Id">
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Name -->
                                                <div class="mb-1">
                                                    <div class="d-flex justify-content-center mb-1">
                                                        <div class="input-group w-70">
                                                            <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                            <input type="text"
                                                                class="form-control border-start-0 shadow-sm"
                                                                id="NameSearch" placeholder="Name">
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
                                                                <option value="">Leave type</option>
                                                                <?php
                                                $role_query = "SELECT leave_id, leave_name FROM leave_type WHERE leave_type_status = '1' ";
                                                $role_result = mysqli_query($conn, $role_query);

                                                if($role_result && mysqli_num_rows($role_result) > 0) {
                                                    while ($role = mysqli_fetch_assoc($role_result)) {
                                                        echo '<option value="' . $role['leave_id'] . '">' . $role['leave_name'] . '</option>';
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
                                        <tr>
                                            <th>Leave Id</th>
                                            <th>Employee Name</th>
                                            <th>Leave Type</th>
                                            <th>Reason</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Status</th>

                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">
                                        <?php if (mysqli_num_rows($result_receive) > 0): ?>
                                        <?php while($row = mysqli_fetch_assoc($result_receive)): ?>
                                        <tr>
                                            <td><?= $row['leave_apply_id']; ?></td>
                                            <td><?= $row['f_name']; ?> (<?= $row['user_id']; ?>)</td>
                                            <td><?= $row['leave_name']; ?></td>
                                            <td>
                                                <?= htmlspecialchars($row['reason']); ?>
                                                <?php if (!empty($row['files'])): ?>
                                                <br>
                                                <a href="<?= $row['files']; ?>" target="_blank">View</a>
                                                <?php endif; ?>
                                            </td>

                                            <td><?= $row['start_date']; ?></td>
                                            <td><?= $row['end_date']; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-danger status-toggle"
                                                    data-id="<?= $row['leave_apply_id']; ?>"
                                                    data-status="1">Processing</button>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                        <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">There is no record</td>
                                        </tr>
                                        <?php endif; ?>


                                    </tbody>
                                </table>
                                <!-- Edit User data -->


                            </div>
                        </div>
                        <!--/ Basic Bootstrap Table -->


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

            // Status toggle button with SweetAlert
            const statusButtons = document.querySelectorAll(".status-toggle");
            statusButtons.forEach(button => {
                button.addEventListener("click", function() {
                    const leave_apply_id = this.dataset.id;
                    const newStatus = this.dataset.status;
                    const statusText = newStatus == 1 ? "Pending" : "Process";

                    Swal.fire({
                        title: `Are you sure?`,
                        text: `You are about to ${statusText} this user.`,
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Yes, confirm",
                        cancelButtonText: "Cancel",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.post("leaveapprovehrpass.php", {
                                leave_apply_id: leave_apply_id,
                                leave_status: newStatus
                            }, function(data) {
                                Swal.fire({
                                    title: "Success",
                                    text: "User status updated successfully.",
                                    icon: "success"
                                }).then(() => {
                                    location.reload();
                                    // Reload the page to reflect changes
                                });
                            }).fail(function(data) {
                                Swal.fire({
                                    title: "Error",
                                    text: "An error occurred while updating status.",
                                    icon: "error"
                                });
                            });
                        }
                    });
                });
            });
        });
        </script>
        <script>
        $(document).ready(function() {
            function searchUsers() {
                $.ajax({
                    url: "user_search_pendingleave_hr.php",
                    type: "POST",
                    data: {
                        leave_id: $("#UserSearch").val(),
                        startdate: $("#StartDate").val(),
                        enddate: $("#EndDate").val(),
                        userid: $("#UserID").val(),
                        name: $("#NameSearch").val(),
                        role: $("#role").val(),
                        dep_id: '<?php echo $user_dep_id; ?>'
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

        <!--div class="modal fade" id="editModal">
        <div id="userLoad">

        </div-->
    </div>
    <?php } ?>
</body>

</html>