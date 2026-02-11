<?php
session_start();
    
if(!$_SESSION['userID']){
    header('location: login.php');
   
}else{

include("include/db.php");

 $user_name_login = $_SESSION['Username'];


?>
<!-- Content -->
<html>

<head>
    <?php include('include/header.php'); ?>
    <title>Leave Apply Form</title>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <!-- Content wrapper -->
        <div class="layout-container">
            <?php include('include/side-nav.php'); ?>
            <div class="content-wrapper">
                <!--top_nav-->
                <?php include("include/top-navbar.php"); ?>
                <!-- Content -->
                <div class="container-xxl flex-grow-1 container-p-y">
                    <h3>Leave Form</h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-6">
                                <!--Form-->
                                <div class="card-body pt-6">
                                    <form name="formAccountSettings" id="leaveForm" enctype="multipart/form-data"
                                        method="post">
                                        <div class="row g-6">



                                            <div class="row-md-6">
                                                <label class="form-label" for="country">Leave Type</label>
                                                <select id="leavetype" name="leavetype" class="select2 form-select">
                                                    <option value="">Select</option>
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
                                                <small id="error-leavetype" class="text-danger"></small>
                                            </div>

                                            <div class="col-md-2">
                                                <label for="startdate" class="form-label">Leave Date Satrt</label>
                                                <div class="col-md-10">
                                                    <input class="form-control" type="date" id="startdate"
                                                        name="startdate" />
                                                </div>
                                                <small id="error-startdate" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="starttime" class="form-label">Leave Start Time</label>
                                                <div class="col-md-10">
                                                    <input class="form-control" type="time" id="starttime"
                                                        name="starttime" />
                                                </div>
                                                <small id="error-starttime" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="enddate" class="form-label">Leave End Date</label>
                                                <div class="col-md-10">
                                                    <input class="form-control" type="date" id="enddate"
                                                        name="enddate" />
                                                </div>
                                                <small id="error-enddate" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-2">
                                                <label for="endtime" class="form-label">Leave End Time</label>
                                                <div class="col-md-10">
                                                    <input class="form-control" type="time" id="endtime"
                                                        name="endtime" />
                                                </div>
                                                <small id="error-endtime" class="text-danger"></small>
                                            </div>
                                            <div class="row-md-6">
                                                <label for="reason" class="form-label">Reason</label>
                                                <textarea rows="" cols="" type="text" class="form-control" id="reason"
                                                    name="reason" placeholder="reason"></textarea>
                                                <small id="error-reason" class="text-danger"></small>
                                            </div>
                                            <div class="mb-4">
                                                <label for="formFile" class="form-label">File upload (if
                                                    applicable)</label>
                                                <input class="form-control" type="file" id="file" />
                                            </div>
                                        </div>
                                        <div class="mt-6">
                                            <button type="button" id="submitBtn" class=" btn btn-primary me-3">Leave
                                                Request</button>
                                        </div>
                                    </form>
                                </div>
                                <!-- /Account -->
                            </div>

                        </div>
                    </div>
                    <!-- / Content -->



                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
                <!-- Content wrapper -->
                <!-- / Content -->
                <?php include('include/script.php'); ?>
                <?php include('include/footer.php'); ?>


            </div>
        </div>



        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>
        $('#submitBtn').click(function(e) {
            e.preventDefault();

            $('small.text-danger').text("");

            const reason = $('#reason').val().trim();
            const startdate = $('#startdate').val().trim();
            const enddate = $('#enddate').val().trim();
            const starttime = $('#starttime').val().trim();
            const endtime = $('#endtime').val().trim();
            const leavetype = $('#leavetype').val();
            const file = $('#file')[0].files[0]; // file object

            let isValid = true;

            if (reason === "") {
                $('#error-reason').text("Reason is required.");
                isValid = false;
            }
            if (startdate === "") {
                $('#error-startdate').text("Start date is required.");
                isValid = false;
            }
            if (enddate === "") {
                $('#error-enddate').text("End date is required.");
                isValid = false;
            }
            if (starttime === "") {
                $('#error-starttime').text("Start time is required.");
                isValid = false;
            }
            if (endtime === "") {
                $('#error-endtime').text("End time is required.");
                isValid = false;
            }
            if (leavetype === "") {
                $('#error-leavetype').text("Leave type is required.");
                isValid = false;
            }

            if (isValid) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "You want to confirm the leave",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, submit it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        let formData = new FormData();
                        formData.append("reason", reason);
                        formData.append("start_date", startdate);
                        formData.append("end_date", enddate);
                        formData.append("start_time", starttime);
                        formData.append("end_time", endtime);
                        formData.append("leave_type", leavetype);
                        if (file) formData.append("file", file);

                        $.ajax({
                            url: "leaveapplyformsubmit.php",
                            type: "POST",
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(data) {
                                if (data == "yes") {
                                    Swal.fire("Submitted!",
                                        "Your leave request has been saved.", "success");
                                } else if (data == "no_balance") {
                                    Swal.fire("Not Enough Days!",
                                        "You don’t have enough available leave days.",
                                        "warning");
                                } else {
                                    Swal.fire("Error!", "Data not saved.", "error");
                                }
                            }
                        });
                    }
                });
            }
        });
        </script>
    </div>


</body>

</html>
<?php } ?>