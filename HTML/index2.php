<?php
session_start();
if(!$_SESSION['userID']){
    header('location: login.php');
   exit;
}else{

include("include/db.php");

 $user_name_login = $_SESSION['Username'];
 $user_id_login = $_SESSION['userID'];

 /// Get the logged-in user's department
$userDepQuery = "SELECT dep_id FROM users WHERE user_id = ?";
$dep_stmt = $conn->prepare($userDepQuery);
$dep_stmt->bind_param("i", $user_id_login);
$dep_stmt->execute();
$userDepResult = $dep_stmt->get_result();
$userDepRow = $userDepResult->fetch_assoc();
$user_dep_id = $userDepRow['dep_id'];
$dep_stmt->close();

 $sql = "SELECT favicon FROM operation_table LIMIT 1";
 $result = $conn->query($sql);
 
 if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $faviconPath = $row['favicon']; // Example: uploads/favicon.ico
} else {
    $faviconPath = "assets/default-favicon.ico"; // fallback
}

// Helper function for counts
function get_count($conn, $sql, $params = [], $types = "") {
    $stmt = $conn->prepare($sql);
    if (!$stmt) { return 0; }
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    return $row ? (int)$row['total'] : 0;
}

// Dynamic counts
$userCount = get_count($conn, "SELECT COUNT(*) as total FROM users WHERE dep_id = ?", [$user_dep_id], "i");

//leave type
$leaveCount = get_count($conn, "SELECT COUNT(*) as total FROM leave_type");

//departments (in here we exclude 1 which is 'all departments')
$departmentCount = get_count($conn, "SELECT COUNT(*) as total FROM department WHERE dep_id != 1");

//leave counts by status for the user's department
$requestLeaveCount = get_count($conn, "SELECT COUNT(*) as total FROM leave_form WHERE leave_status = 0 AND dep_id = ?", [$user_dep_id], "i");
$pendingLeaveCount = get_count($conn, "SELECT COUNT(*) as total FROM leave_form WHERE leave_status = 1 AND dep_id = ?", [$user_dep_id], "i");
$approvedLeaveCount = get_count($conn, "SELECT COUNT(*) as total FROM leave_form WHERE leave_status = 2 AND dep_id = ?", [$user_dep_id], "i");
$rejectedLeaveCount = get_count($conn, "SELECT COUNT(*) as total FROM leave_form WHERE leave_status = 3 AND dep_id = ?", [$user_dep_id], "i");

// Fetch announcements for user's department or shared with all users (dep_id = 1)
$query_day_announcement = "SELECT announcement.description, announcement.start_date, announcement.end_date,announcement.files,department.dep_name
    FROM announcement
    LEFT JOIN department ON announcement.dep_id = department.dep_id
    WHERE 
        announcement.ann_status = 1
        AND (announcement.dep_id = ? OR announcement.dep_id = 1)
        AND CURDATE() BETWEEN announcement.start_date AND announcement.end_date
    ORDER BY announcement.start_date DESC
    LIMIT 5
";


$ann_stmt = $conn->prepare($query_day_announcement);
$ann_stmt->bind_param("i", $user_dep_id);
$ann_stmt->execute();
$result_day_announcement = $ann_stmt->get_result();

if (!$result_day_announcement) {
    die('Query Failed: ' . mysqli_error($conn));
}

?>

<head>
    <?php include("include/header.php")?>
    <link rel="icon" type="image/x-icon" href="<?php echo htmlspecialchars($faviconPath); ?>">

    <title>Department Head Dashboard</title>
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
                        <!--//Announcements -->

                        <?php if (mysqli_num_rows($result_day_announcement) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result_day_announcement)): ?>
                        <div class="alert alert-warning">
                            <div class="card-body">
                                <h5 class="card-title mb-1">Today Announcements</h5>
                                <p class="card-text">
                                    <?php echo nl2br(($row['description'])); ?>
                                </p>
                                <?php if (!empty($row['files'])): ?>
                                <a href="<?php echo htmlspecialchars($row['files']); ?>" target="_blank"
                                    class="btn btn-sm btn-outline-primary">View</a>
                                <?php else: ?>

                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <?php else: ?>

                        <?php endif; ?>




                        <!--//Announcements End -->

                        <div class="row">
                            <div class="col-3">
                                <a href="pending_leave_hr.php" style="text-decoration: none; color: inherit;">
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
                                <a href="approved_leave_dep.php" style="text-decoration: none; color: inherit;">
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
                                                <div>Rejected Leave</div>
                                                <h4 class="card-title mt-2"><?php echo $rejectedLeaveCount; ?></h4>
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




                    </div>
                    <?php   include("include/footer.php"); ?>
                    <!-- / Content -->


                </div>
            </div>
            <!-- / Content -->



            <div class="content-backdrop fade"></div>

            <!-- Content wrapper -->

        </div>

        <!-- Footer -->


    </div>

    <!-- / Footer -->

    </div>..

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