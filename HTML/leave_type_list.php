<?php

session_start();
    
if(!$_SESSION['userID']){
    header('location: login.php');
   
}else{

include("include/db.php");

 $user_name_login = $_SESSION['Username'];

// ✅ Define the query properly
$query_select_leave = "SELECT * FROM leave_type";
$result_select_leave = mysqli_query($conn, $query_select_leave);

// ✅ Optional: Show error if query fails
if (!$result_select_leave) {
    die("Query Failed: " . mysqli_error($conn));
}
                                    
?>
<html>

<head>
    <?php   include('include/header.php');  ?>
    <title>Leave Type</title>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php include('include/side-nav.php'); ?>
            <div class="layout-page">
                <?php include("include/top-navbar.php"); ?>
                <div class="content-wrapper">


                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h3>Leave Type</h3>
                        <!-- Basic Bootstrap Table/ content-wrapper-->
                        <div class="card">
                            <!--h5 class="card-header">Leave Table</h5-->
                            <div class="table-responsive text-nowrap">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Leave Id</th>
                                            <th>Leave Name</th>
                                            <th>Number of Days</th>
                                            <th>Description</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">

                                        <?php 
                                      while($row_select_leave  = mysqli_fetch_assoc($result_select_leave)){ 
                                    ?>
                                        <tr>
                                            <td><?php echo $row_select_leave['leave_id']; ?></td>
                                            <td><?php echo $row_select_leave['leave_name']; ?></td>
                                            <td><?php echo $row_select_leave['days']; ?></td>
                                            <td><?php echo $row_select_leave['description']; ?></td>
                                            <td>
                                                <?php if ($row_select_leave['leave_type_status'] == 1) { ?>
                                                <span class="badge bg-label-success">Active</span>
                                                <?php } else {?>
                                                <span class="badge bg-label-danger">Inactive</span>
                                                <?php } ?>

                                            </td>


                                            <td>
                                                <?php if($row_select_leave['leave_type_status'] == 0): ?>
                                                <button class="btn btn-sm btn-success status-toggle"
                                                    data-id="<?php echo $row_select_leave['leave_id']; ?>"
                                                    data-status="1">
                                                    Active
                                                </button>
                                                <?php else: ?>
                                                <button class="btn btn-sm btn-danger status-toggle"
                                                    data-id="<?php echo $row_select_leave['leave_id']; ?>"
                                                    data-status="0">
                                                    Inactive
                                                </button>
                                                <?php endif; ?>

                                                <?php if ($row_select_leave['leave_type_status'] == 0): ?>
                                                <button class="btn btn-sm btn-secondary" disabled>Edit</button>
                                                <?php else: ?>
                                                <button class="btn btn-sm btn-primary editBtn"
                                                    id="editModalBtn<?php echo $row_select_leave['leave_id']; ?>">Edit</button>
                                                <?php endif; ?>
                                            </td>

                                        </tr>

                                        <!-- <script>
                                    $(" #editModalbtn<?php //echo $row_select_user['leaveid']; ?>").click(function() { // open
                                                modL // modal eka athulata ara page eka load krnwa }); </script> -->

                                        <div class="modal fade"
                                            id="editModal<?php echo $row_select_leave['leave_id']; ?>">
                                            <div class=" modal-dialog">

                                                <form id="editUserForm">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="editModalLabel">Leave Name -
                                                                <?php echo $row_select_leave['leave_name']; ?>
                                                            </h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <input type="hidden" name="id"
                                                                id="leaveid<?php echo $row_select_leave['leave_id']; ?>"
                                                                value="<?php echo $row_select_leave['leave_id']; ?>">
                                                            <div class="mb-3">
                                                                <label for="edit-days" class="form-label">Days</label>
                                                                <input type="days" name="days"
                                                                    id="days<?php echo $row_select_leave['leave_id']; ?>"
                                                                    class="form-control"
                                                                    value="<?php echo $row_select_leave['days']; ?>"
                                                                    autofocus>
                                                                <small
                                                                    id="error-days<?php echo $row_select_leave['leave_id']; ?>"
                                                                    class="text-danger"></small>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="edit-description"
                                                                    class="form-label">Description</label>
                                                                <input type="text" name="description"
                                                                    id="description<?php echo $row_select_leave['leave_id']; ?>"
                                                                    class="form-control"
                                                                    value="<?php echo $row_select_leave['description']; ?>"
                                                                    autofocus>
                                                                <small
                                                                    id="error-description<?php echo $row_select_leave['leave_id']; ?>"
                                                                    class="text-danger"></small>

                                                            </div>

                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class=" btn btn-primary"
                                                                id="submitBtn<?php echo $row_select_leave['leave_id']; ?>">Update</button>
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                        </div>
                                                    </div>
                                                </form>




                                                <script>
                                                //submit button
                                                $(document).ready(function() {

                                                    $('#editModalBtn<?php echo $row_select_leave ['leave_id']; ?>')
                                                        .click(
                                                            function() {
                                                                $("#editModal<?php echo $row_select_leave['leave_id']; ?>")
                                                                    .modal('show');
                                                            });

                                                    $('#submitBtn<?php echo $row_select_leave['leave_id']; ?>')
                                                        .click(function(
                                                            e) {

                                                            // Clear previous errors
                                                            $('small.text-danger').text("");

                                                            // Get input values
                                                            var edit_id = $(
                                                                    '#leaveid<?php echo $row_select_leave['leave_id']; ?>'
                                                                )
                                                                .val();

                                                            var days = $(
                                                                    '#days<?php echo $row_select_leave['leave_id']; ?>'
                                                                )
                                                                .val();
                                                            var description = $(
                                                                '#description<?php echo $row_select_leave['leave_id']; ?>'
                                                            ).val();




                                                            // Number of days
                                                            if (days === "") {
                                                                $('#error-days<?php echo $row_select_leave['leave_id']; ?>')
                                                                    .text(
                                                                        "days is required.");
                                                                isValid = false;
                                                            }

                                                            // description
                                                            if (description === "") {
                                                                $('#error-description<?php echo $row_select_leave['leave_id']; ?>')
                                                                    .text(
                                                                        "description is required.");
                                                                isValid = false;
                                                            }
                                                            ////////
                                                            if (days !== "" && description !== "") {
                                                                //e.preventDefault(); // Prevent form from submitting
                                                                $.post("leave_type_list_update.php", {
                                                                        leaveid: edit_id,
                                                                        //leavename: leavename,
                                                                        days: days,
                                                                        description: description,

                                                                    })
                                                                    .done(function(data) {
                                                                        //lert("Data Loaded: " + data);
                                                                        if (data == "yes") {

                                                                            $("#editModal<?php echo $row_select_leave['leave_id']; ?>")
                                                                                .modal('hide');

                                                                            //alert("yesa");
                                                                            Swal.fire({
                                                                                title: "UPDATED",
                                                                                text: "Data save",
                                                                                icon: "success"
                                                                            });

                                                                            //window.location.replace( "userlist_copy2.php");
                                                                        } else {
                                                                            Swal.fire({
                                                                                title: "ERROR",
                                                                                text: "Data not save",
                                                                                icon: "error"
                                                                            });
                                                                            //alert("no");
                                                                        }
                                                                    });
                                                            }

                                                        });



                                                });
                                                </script>
                                                <?php  }?>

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
                    const userId = this.dataset.id;
                    const newStatus = this.dataset.status;
                    const statusText = newStatus == 1 ? "activate" : "deactivate";

                    Swal.fire({
                        title: `Are you sure?`,
                        text: `You are about to ${statusText} this Leave Type.`,
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Yes, confirm",
                        cancelButtonText: "Cancel",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Redirect to the update status PHP script
                            window.location.href =
                                `leave_active.php?leave_id=${userId}&leave_type_status=${newStatus}`;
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

</body>

</html>

<?php
}
?>