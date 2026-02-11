<?php

session_start();
    
if(!$_SESSION['userID']){
    header('location: login.php');
   
}else{

include("include/db.php");

 $user_name_login = $_SESSION['Username'];

// Fetch pending/process leaves for HR Leave Receive Table
$query_receive = "SELECT lf.leave_apply_id, lf.user_id, lf.reason, lf.start_date, lf.end_date, lf.leave_status,
                  lt.leave_name
                  FROM leave_form AS lf
                  JOIN leave_type AS lt ON lf.leave_id = lt.leave_id
                  WHERE lf.leave_status = 0"; // Pending
$result_receive = mysqli_query($conn, $query_receive);
if (!$result_receive) { die("Query Failed: " . mysqli_error($conn)); }

// Fetch approved leaves for HR Leave Approve Table
$query_approve = "SELECT lf.leave_apply_id, lf.user_id, lf.reason, lf.start_date, lf.end_date, lf.leave_status,
                   lt.leave_name
                   FROM leave_form AS lf
                   JOIN leave_type AS lt ON lf.leave_id = lt.leave_id
                   WHERE lf.leave_status = 1"; // Process
$result_approve = mysqli_query($conn, $query_approve);
if (!$result_approve) { die("Query Failed: " . mysqli_error($conn)); }
                                    
?>
<html>

<head>
    <?php   include('include/header.php');  ?>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php include('include/side-nav.php'); ?>
            <div class="layout-page">
                <?php include("include/top-navbar.php"); ?>
                <div class="content-wrapper">

                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h3>HR Leave Receive Table</h3>
                        <!-- Basic Bootstrap Table/ content-wrapper-->
                        <div class="card">
                            <!--h5 class="card-header">HR Leave Receive Table</h5-->
                            <div class="table-responsive text-nowrap">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Employee Id</th>
                                            <th>Leave Type</th>
                                            <th>Reason</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Status</th>

                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">

                                        <?php while($row = mysqli_fetch_assoc($result_receive)): ?>
                                        <tr>
                                            <td><?= $row['user_id']; ?></td>
                                            <td><?= $row['leave_name']; ?></td>
                                            <td><?= $row['reason']; ?></td>
                                            <td><?= $row['start_date']; ?></td>
                                            <td><?= $row['end_date']; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-danger status-toggle"
                                                    data-id="<?= $row['leave_apply_id']; ?>"
                                                    data-status="1">Pending</button>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>



                                    </tbody>
                                </table>
                                <!-- Edit User data -->


                            </div>
                        </div>
                        <!--/ Basic Bootstrap Table -->


                    </div>

                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h3>HR Leave Approve</h3>
                        <!-- Basic Bootstrap Table/ content-wrapper-->
                        <div class="card">
                            <!--h5 class="card-header">HR Leave Receive Table</h5-->
                            <div class="table-responsive text-nowrap">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Employee Id</th>
                                            <th>Leave Type</th>
                                            <th>Reason</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Status</th>

                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">

                                        <?php while($row = mysqli_fetch_assoc($result_approve)): ?>
                                        <tr>
                                            <td><?= $row['user_id']; ?></td>
                                            <td><?= $row['leave_name']; ?></td>
                                            <td><?= $row['reason']; ?></td>
                                            <td><?= $row['start_date']; ?></td>
                                            <td><?= $row['end_date']; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-warning">Process</button>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>



                                    </tbody>
                                </table>
                                <!-- Edit User data -->


                            </div>
                        </div>
                        <!--/ Basic Bootstrap Table -->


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

        <!--div class="modal fade" id="editModal">
        <div id="userLoad">

        </div-->
    </div>
    <?php } ?>
</body>

</html>