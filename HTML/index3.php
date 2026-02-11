<?php
session_start();
if(!$_SESSION['userID']){
    header('location: login.php');
   exit;
}else{

include("include/db.php");

 $user_name_login = $_SESSION['Username'];
 $userID = $_SESSION['userID'];

 $sql = "SELECT favicon FROM operation_table LIMIT 1";
 $result = mysqli_query($conn, $sql);
 
 if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $faviconPath = $row['favicon']; // Example: uploads/favicon.ico
} else {
    $faviconPath = "assets/default-favicon.ico"; // fallback
}
//logged-in user only


$pendingLeaveQuery = "SELECT COUNT(*) as total_pending_leave 
                      FROM leave_form 
                      WHERE leave_status = 0 AND user_id = '$userID'";
$pendingLeaveResult = mysqli_query($conn, $pendingLeaveQuery);
$pendingLeaveCount = mysqli_fetch_assoc($pendingLeaveResult)['total_pending_leave'];

$processingLeaveQuery = "SELECT COUNT(*) as total_processing_leave 
                      FROM leave_form 
                      WHERE leave_status = 1 AND user_id = '$userID'";
$processingLeaveResult = mysqli_query($conn, $processingLeaveQuery);
$processingLeaveCount = mysqli_fetch_assoc($processingLeaveResult)['total_processing_leave'];


$approvedLeaveQuery = "SELECT COUNT(*) as total_approved_leave 
                       FROM leave_form 
                       WHERE leave_status = 2 AND user_id = '$userID'";
$approvedLeaveResult = mysqli_query($conn, $approvedLeaveQuery);
$approvedLeaveCount = mysqli_fetch_assoc($approvedLeaveResult)['total_approved_leave'];

$rejectedLeaveQuery = "SELECT COUNT(*) as total_rejected_leave 
                       FROM leave_form 
                       WHERE leave_status = 3 AND user_id = '$userID'";
$rejectedLeaveResult = mysqli_query($conn, $rejectedLeaveQuery);
$rejectedLeaveCount = mysqli_fetch_assoc($rejectedLeaveResult)['total_rejected_leave'];

    /// Get the logged-in user's department
$userDepQuery = "SELECT dep_id FROM users WHERE user_id = '$userID' LIMIT 1";
$userDepResult = mysqli_query($conn, $userDepQuery);
$userDepRow = mysqli_fetch_assoc($userDepResult);
$user_dep_id = $userDepRow ? $userDepRow['dep_id'] : null; // prevent null error



/// Fetch announcements for that department or shared with all (dep_id = 0 means 'All Departments')
$query_day_announcement = "SELECT announcement.description, announcement.start_date, announcement.end_date,announcement.files,department.dep_name
    FROM announcement
    LEFT JOIN department ON announcement.dep_id = department.dep_id
    WHERE 
        announcement.ann_status = 1
        AND (announcement.dep_id = '$user_dep_id' OR announcement.dep_id = 1)
        AND CURDATE() BETWEEN announcement.start_date AND announcement.end_date
    ORDER BY announcement.start_date DESC
    LIMIT 5
";

$result_day_announcement = mysqli_query($conn, $query_day_announcement);

if (!$result_day_announcement) {
    die('Query Failed: ' . mysqli_error($conn));
}
 
?>

<head>
    <?php include("include/header.php")?>
    <link rel="icon" type="image/x-icon" href="<?php echo htmlspecialchars($faviconPath); ?>">
    <title>Employee Dashboard</title>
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
                                <a href="<?= htmlspecialchars($row['files']); ?>" target="_blank"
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
                                <a href="employee_pending_leave.php" style="text-decoration: none; color: inherit;">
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
                                                <h4 class="card-title mt-2"><?php echo $pendingLeaveCount; ?></h4>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-3">
                                <a href="employee_processing_leave.php" style="text-decoration: none; color: inherit;">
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
                                                <h4 class="card-title mt-2"><?php echo $processingLeaveCount; ?>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-3">
                                <a href="employee_approved_leave.php" style="text-decoration: none; color: inherit;">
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
                                <a href="employee_rejected_leave.php" style="text-decoration: none; color: inherit;">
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