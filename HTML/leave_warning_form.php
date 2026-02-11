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
    <title>Leave Warning Form</title>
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
                    <h3>Leave warning Form</h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-6">
                                <!--Form-->
                                <div class="card-body pt-6">
                                    <form name="formAccountSettings" id="leaveForm" enctype="multipart/form-data"
                                        method="post">
                                        <div class="row g-6">
                                            <div class="row-md-6">
                                                <label for="empno" class="form-label">EMP No:</label>
                                                <input rows="" cols="" type="text" class="form-control" id="empno"
                                                    name="empno" placeholder="EMP No"></input>
                                                <small id="error-empno" class="text-danger"></small>
                                            </div>

                                            <!--satrt date-->
                                            <div class="col-md-6">
                                                <label for="startdate" class="form-label">Start Date</label>
                                                <div class="col-md-12">
                                                    <input class="form-control" type="date" id="startdate"
                                                        name="startdate" />
                                                </div>
                                                <small id="error-startdate" class="text-danger"></small>
                                            </div>
                                            <!--end date-->
                                            <div class="col-md-6">
                                                <label for="enddate" class="form-label">End Date</label>
                                                <div class="col-md-12">
                                                    <input class="form-control" type="date" id="enddate"
                                                        name="enddate" />
                                                </div>
                                                <small id="error-enddate" class="text-danger"></small>
                                            </div>
                                        </div>

                                        <div class="mt-6">
                                            <button type="button" id="submitBtn" class=" btn btn-primary me-3">Leave
                                                warning Submit
                                            </button>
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

            const empno = $('#empno').val().trim();
            const startdate = $('#startdate').val().trim();
            const enddate = $('#enddate').val().trim();

            let isValid = true;

            if (empno === "") {
                $('#error-empno').text("Emp no is required.");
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

            if (isValid) {
                // Use AJAX to log the action first
                $.post("leave_warning_log.php", {
                        empno: empno,
                        startdate: startdate,
                        enddate: enddate
                    })
                    .done(function(data) {
                        try {
                            const response = JSON.parse(data);
                            if (response.status === "success") {
                                // On success, open the PDF in a new tab
                                window.open(
                                    `leave_warning_pdf.php?empid=${empno}&datefrom=${startdate}&dateto=${enddate}`,
                                    '_blank'
                                );
                            } else {
                                // Show an error if logging failed or employee not found
                                Swal.fire({
                                    title: "Error",
                                    text: response.message ||
                                        "An error occurred while generating the warning.",
                                    icon: "error"
                                });
                            }
                        } catch (error) {
                            Swal.fire({
                                title: "Error",
                                text: "An unexpected error occurred.",
                                icon: "error"
                            });
                        }
                    }).fail(function() {
                        Swal.fire("Error!", "Could not connect to the server to log the action.", "error");
                    });
            }
        });
        </script>
    </div>


</body>

</html>
<?php } ?>