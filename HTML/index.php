<?php
session_start();
if(!$_SESSION['userID']){
    header('location: login.php');
   exit;
}else{

include("include/db.php");

 $user_name_login = $_SESSION['Username'];

 $sql = "SELECT favicon FROM operation_table LIMIT 1";
 $result = mysqli_query($conn, $sql);
 
 if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $faviconPath = $row['favicon']; // Example: uploads/favicon.ico
} else {
    $faviconPath = "assets/default-favicon.ico"; // fallback
}
// Dynamic counts
    $userCountQuery = "SELECT COUNT(*) as total_users FROM users";
    $userCountResult = mysqli_query($conn, $userCountQuery);
    $userCount = mysqli_fetch_assoc($userCountResult)['total_users'];
    //leave type
    $leaveCountQuery = "SELECT COUNT(*) as total_leavetypes FROM leave_type";
    $leaveCountResult = mysqli_query($conn, $leaveCountQuery);
    $leaveCount = mysqli_fetch_assoc($leaveCountResult)['total_leavetypes'];

    $departmentCountQuery = "SELECT COUNT(*) as total_departments FROM department";
    $departmentCountResult = mysqli_query($conn, $departmentCountQuery);
    $departmentCount = mysqli_fetch_assoc($departmentCountResult)['total_departments'] ;

    $requestLeaveQuery = "SELECT COUNT(*) as total_request_leave FROM leave_form WHERE leave_status = 0";
    $requestLeaveResult = mysqli_query($conn, $requestLeaveQuery);
    $requestLeaveCount = mysqli_fetch_assoc($requestLeaveResult)['total_request_leave'];

    $pendingLeaveQuery = "SELECT COUNT(*) as total_pending_leave FROM leave_form WHERE leave_status = 1";
    $pendingLeaveResult = mysqli_query($conn, $pendingLeaveQuery);
    $pendingLeaveCount = mysqli_fetch_assoc($pendingLeaveResult)['total_pending_leave'];

    $approvedLeaveQuery = "SELECT COUNT(*) as total_approved_leave FROM leave_form WHERE leave_status = 2";
    $approvedLeaveResult = mysqli_query($conn, $approvedLeaveQuery);
    $approvedLeaveCount = mysqli_fetch_assoc($approvedLeaveResult)['total_approved_leave'];

    $rejectLeaveQuery = "SELECT COUNT(*) as total_reject_leave FROM leave_form WHERE leave_status = 3";
    $rejectLeaveResult = mysqli_query($conn, $rejectLeaveQuery);
    $rejectLeaveCount = mysqli_fetch_assoc($rejectLeaveResult)['total_reject_leave'];
 
?>



<head>
    <?php include("include/header.php")?>
    <link rel="icon" type="image/x-icon" href="<?php echo htmlspecialchars($faviconPath); ?>">
    <title>H R Manager Dashboard</title>
    <style>
    /* All card icons */
    .card .bx {
        color: blue;
        /* change to your preferred color */

    }
    </style>
</head>


<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <!-- -->
            <?php include("include/side-nav.php"); ?>
            <!-- Menu -->

            <div class="layout-page">
                <!-- / Navbar -->
                <!--div class="content-wrapper"-->
                <?php include("include/top-navbar.php"); ?>

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-3">
                                <a href="pending_leave.php" style="text-decoration: none; color: inherit;">
                                    <div class="card text-center" style="cursor: pointer;">
                                        <div class="card-body d-flex align-items-center justify-content-between">
                                            <!-- Left side: Icon -->
                                            <div class="d-flex align-items-center">
                                                <i class="bx bx-time mb-0" style="font-size: 2rem; color: #696cff;"></i>
                                            </div>

                                            <!-- Horizontal line -->
                                            <div style="width:1px; background-color:#ccc; height:40px;"></div>

                                            <!-- Right side: Text and count -->
                                            <div class="text-start ms-3 d-flex flex-column justify-content-center">
                                                <div>Pending Leave</div>
                                                <h4 class="card-title mt-2"><?php echo $requestLeaveCount; ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-3">
                                <a href="processing_leave.php" style="text-decoration: none; color: inherit;">
                                    <div class="card text-center" style="cursor: pointer;">
                                        <div class="card-body d-flex align-items-center justify-content-between">
                                            <!-- Left side: Icon -->
                                            <div class="d-flex align-items-center">
                                                <i class="bx bx-loader-circle mb-0"
                                                    style="font-size: 2rem; color: orange;"></i>
                                            </div>

                                            <!-- Horizontal line -->
                                            <div style="width:1px; background-color:#ccc; height:40px;"></div>

                                            <!-- Right side: Text and count -->
                                            <div class="text-start ms-3 d-flex flex-column justify-content-center">
                                                <div>Processing Leave</div>
                                                <h4 class="card-title mt-2"><?php echo $pendingLeaveCount; ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-3">
                                <a href="approved_leave.php" style="text-decoration: none; color: inherit;">
                                    <div class="card text-center" style="cursor: pointer;">
                                        <div class="card-body d-flex align-items-center justify-content-between">
                                            <!-- Left side: Icon -->
                                            <div class="d-flex align-items-center">
                                                <i class="bx bx-check-circle mb-0"
                                                    style="font-size: 2rem; color: green;"></i>
                                            </div>

                                            <!-- Horizontal line -->
                                            <div style="width:1px; background-color:#ccc; height:40px;"></div>

                                            <!-- Right side: Text and count -->
                                            <div class="text-start ms-3 d-flex flex-column justify-content-center">
                                                <div>Approved Leave</div>
                                                <h4 class="card-title mt-2"><?php echo $approvedLeaveCount; ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-3">
                                <a href="rejected_leave.php" style="text-decoration: none; color: inherit;">
                                    <div class="card text-center" style="cursor: pointer;">
                                        <div class="card-body d-flex align-items-center justify-content-between">
                                            <!-- Left side: Icon -->
                                            <div class="d-flex align-items-center">
                                                <i class="bx bx-x-circle mb-0" style="font-size: 2rem; color: red;"></i>
                                            </div>

                                            <!-- Horizontal line -->
                                            <div style="width:1px; background-color:#ccc; height:40px;"></div>

                                            <!-- Right side: Text and count -->
                                            <div class="text-start ms-3 d-flex flex-column justify-content-center">
                                                <div>Rejected Leaves</div>
                                                <h4 class="card-title mt-2"><?php echo $rejectLeaveCount; ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>


                        </div>
                        <br>
                        <div class="row">
                            <div class="col-3">
                                <a href="userlist_copy2.php" style="text-decoration: none; color: inherit;">
                                    <div class="card text-center" style="cursor: pointer;">
                                        <div class="card-body d-flex align-items-center justify-content-between">
                                            <!-- Left side: Icon -->
                                            <div class="d-flex align-items-center">
                                                <i class="bx bx-user mb-0" style="font-size: 2rem; color: orange;"></i>
                                            </div>

                                            <!-- Horizontal line -->
                                            <div style="width:1px; background-color:#ccc; height:40px;"></div>

                                            <!-- Right side: Text and count -->
                                            <div class="text-start ms-3 d-flex flex-column justify-content-center">
                                                <div>Users</div>
                                                <h4 class="card-title mt-2"><?php echo $userCount; ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-3">
                                <a href="department_table.php" style="text-decoration: none; color: inherit;">
                                    <div class="card text-center" style="cursor: pointer;">
                                        <div class="card-body d-flex align-items-center justify-content-between">
                                            <!-- Left side: Icon -->
                                            <div class="d-flex align-items-center">
                                                <i class="bx bx-buildings mb-0"
                                                    style="font-size: 2rem; color: orange;"></i>
                                            </div>

                                            <!-- Horizontal line -->
                                            <div style="width:1px; background-color:#ccc; height:40px;"></div>

                                            <!-- Right side: Text and count -->
                                            <div class="text-start ms-3 d-flex flex-column justify-content-center">
                                                <div>Departments</div>
                                                <h4 class="card-title mt-2"><?php echo $departmentCount; ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-3">
                                <a href="leave_type_list.php" style="text-decoration: none; color: inherit;">
                                    <div class="card text-center" style="cursor: pointer;">
                                        <div class="card-body d-flex align-items-center justify-content-between">
                                            <!-- Left side: Icon -->
                                            <div class="d-flex align-items-center">
                                                <i class="bx bx-buildings mb-0"
                                                    style="font-size: 2rem; color: orange;"></i>
                                            </div>

                                            <!-- Horizontal line -->
                                            <div style="width:1px; background-color:#ccc; height:40px;"></div>

                                            <!-- Right side: Text and count -->
                                            <div class="text-start ms-3 d-flex flex-column justify-content-center">
                                                <div>Leave Type</div>
                                                <h4 class="card-title mt-2"><?php echo $leaveCount; ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>

                        </div>




                        <!-- / Content -->


                    </div>
                    <?php   include("include/footer.php"); ?>
                </div>
                <!-- / Content -->



                <div class="content-backdrop fade"></div>

                <!-- Content wrapper -->

            </div>

            <!-- Footer -->


        </div>

        <!-- / Footer -->

    </div>

    <!-- Content wrapper -->
    </div>


    <!-- / Layout page -->

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle">
    </div>

    <!-- Layout wrapper -->

    <!-- Core JS -->
    <?php include('include/script.php'); ?>
</body>

</html>
<?php
}
?>