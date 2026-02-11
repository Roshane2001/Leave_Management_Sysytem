<?php

session_start();
    
if(!$_SESSION['userID']){
    header('location: login.php');
   
}else{

include("include/db.php");

 $user_name_login = $_SESSION['Username'];

// Define the query properly //SELECT * FROM leaveapply //ll=leave list, la=leaveapply
$query_select_leave = "SELECT lf.leave_apply_id, lf.user_id, lf.reason, lf.start_date, lf.end_date, lf.leave_status,
           lt.leave_name
    FROM leave_form AS lf
    JOIN leave_type AS lt ON lf.leave_id = lt.leave_id
    WHERE lf.leave_status = 1";
$result_select_leave = mysqli_query($conn, $query_select_leave);

// Optional: Show error if query fails
if (!$result_select_leave) {
    die("Query Failed: " . mysqli_error($conn));
}

// Approved leaves
    $query_approved_leave = "SELECT lf.leave_apply_id, lf.user_id, lf.reason, lf.start_date, lf.end_date, lf.leave_status,
               lt.leave_name
        FROM leave_form AS lf
        JOIN leave_type AS lt ON lf.leave_id = lt.leave_id
        WHERE lf.leave_status = 2";
    $result_approved_leave = mysqli_query($conn, $query_approved_leave);

    if (!$result_approved_leave) {
        die("Query Failed: " . mysqli_error($conn));
    }
                     
// Rejected leaves
$query_rejected_leave = "SELECT lf.leave_apply_id, lf.user_id, lf.reason, lf.start_date, lf.end_date, lf.leave_status,
               lt.leave_name
    FROM leave_form AS lf
    JOIN leave_type AS lt ON lf.leave_id = lt.leave_id
    WHERE lf.leave_status = 3";
$result_rejected_leave = mysqli_query($conn, $query_rejected_leave);

if (!$result_rejected_leave) {
    die("Query Failed: " . mysqli_error($conn));
}

?>
<html>

<head>
    <?php   include('include/header.php');  ?>

    <title>manger page</title>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php include('include/side-nav.php'); ?>
            <div class="layout-page">
                <?php include("include/top-navbar.php"); ?>
                <div class="content-wrapper">

                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h3>Manager Leave Receive Table</h3>
                        <!-- Basic Bootstrap Table/ content-wrapper-->
                        <div class="card">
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

                                        <?php 
                                      while($row_select_leave  = mysqli_fetch_assoc($result_select_leave)){
                                        if($row_select_leave['leave_status'] != 1 && $row_select_leave['leave_status'] != 2){ 
                                            continue; 
                                        }
                                    ?>
                                        <tr>
                                            <td><?php echo $row_select_leave['user_id']; ?></td>
                                            <td><?php echo $row_select_leave['leave_name']; ?></td>
                                            <td><?php echo $row_select_leave['reason']; ?></td>
                                            <td><?php echo $row_select_leave['start_date']; ?></td>
                                            <td><?php echo $row_select_leave['end_date']; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-danger status-toggle"
                                                    data-id="<?php echo $row_select_leave['leave_apply_id']; ?>"
                                                    data-status="3">
                                                    Reject
                                                </button>
                                                <button class="btn btn-sm btn-warning status-toggle"
                                                    data-id="<?php echo $row_select_leave['leave_apply_id']; ?>"
                                                    data-status="2">
                                                    Processing
                                                </button>
                                            </td>
                                        </tr>

                                        <!-- <script>
                                    $(" #editModalbtn<?php //echo $row_select_user['leaveid']; ?>").click(function() { // open
                                                modL // modal eka athulata ara page eka load krnwa }); </script> -->

                                        <!--div class="modal fade" id="editModal ?php echo $row_select_leave['id']; ?>">
                                        <div class=" modal-dialog" -->







                                        <?php  }?>

                                    </tbody>
                                </table>
                                <!-- Edit User data -->


                            </div>
                        </div>
                        <!--/ Basic Bootstrap Table -->


                    </div>

                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h3>Manager Approved Leaves</h3>
                        <div class="card">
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
                                        <?php while($row_approved = mysqli_fetch_assoc($result_approved_leave)) { ?>
                                        <tr>
                                            <td><?php echo $row_approved['user_id']; ?></td>
                                            <td><?php echo $row_approved['leave_name']; ?></td>
                                            <td><?php echo $row_approved['reason']; ?></td>
                                            <td><?php echo $row_approved['start_date']; ?></td>
                                            <td><?php echo $row_approved['end_date']; ?></td>
                                            <td>
                                                <span class="badge bg-success">Approved</span>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h3>Manager Rejected Leaves</h3>
                        <div class="card">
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
                                        <?php while($row_rejected = mysqli_fetch_assoc($result_rejected_leave)) { ?>
                                        <tr>
                                            <td><?php echo $row_rejected['user_id']; ?></td>
                                            <td><?php echo $row_rejected['leave_name']; ?></td>
                                            <td><?php echo $row_rejected['reason']; ?></td>
                                            <td><?php echo $row_rejected['start_date']; ?></td>
                                            <td><?php echo $row_rejected['end_date']; ?></td>
                                            <td>
                                                <span class="badge bg-danger">Rejected</span>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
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

                    let statusText = "";
                    let confirmButtonColor = "";
                    let swalIcon = "";

                    if (newStatus == 2) {
                        statusText = "approve this leave";
                        confirmButtonColor = "#28a745"; // green
                        swalIcon = "warning";
                    } else if (newStatus == 3) {
                        statusText = "reject this leave";
                        confirmButtonColor = "#d33"; // red
                        swalIcon = "error";
                    } else {
                        statusText = "process this leave";
                        confirmButtonColor = "#ffc107"; // yellow
                        swalIcon = "info";
                    }

                    Swal.fire({
                        title: "Are you sure?",
                        text: `You are about to ${statusText}.`,
                        icon: swalIcon,
                        showCancelButton: true,
                        confirmButtonColor: confirmButtonColor,
                        confirmButtonText: "Yes, confirm",
                        cancelButtonText: "Cancel",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.post("leaveapprove_manager_pass.php", {
                                leave_apply_id: leave_apply_id,
                                leave_status: newStatus
                            }, function(data) {
                                Swal.fire({
                                    title: "Success",
                                    text: "Leave status updated successfully.",
                                    icon: "success"
                                }).then(() => {
                                    location
                                        .reload(); // Reload the page to reflect changes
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

        </div>
        </div-->
    </div>
</body>

</html>

<?php } ?>