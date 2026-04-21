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
                                                        $disabled = "";
                                                        $extra_text = "";

                                                        // Check if it is Short Leave
                                                        if (stripos($role['leave_name'], 'Short') !== false) {
                                                            $user_id = $_SESSION['userID'];
                                                            $current_month = date('m');
                                                            $current_year = date('Y');
                                                            $leave_id = $role['leave_id'];

                                                            // Count non-rejected short leaves for this month
                                                            $sl_check_query = "SELECT COUNT(*) as cnt FROM leave_form WHERE user_id = '$user_id' AND leave_id = '$leave_id' AND leave_status != 3 AND MONTH(start_date) = '$current_month' AND YEAR(start_date) = '$current_year'";
                                                            $sl_check_result = mysqli_query($conn, $sl_check_query);
                                                            $sl_count = 0;
                                                            if ($sl_check_result) {
                                                                $sl_row = mysqli_fetch_assoc($sl_check_result);
                                                                $sl_count = $sl_row['cnt'];
                                                            }
                                                            if ($sl_count >= 2) {
                                                                $disabled = "disabled";
                                                                $extra_text = " (Limit Reached)";
                                                            }
                                                        }
                                                        echo '<option value="' . $role['leave_id'] . '" ' . $disabled . '>' . $role['leave_name'] . $extra_text . '</option>';
                                                    }
                                                }
                                                
                                                ?>


                                                </select>
                                                <small id="error-leavetype" class="text-danger"></small>
                                            </div>

                                            <div class="col-12 mt-3" id="nextBtnContainer">
                                                <button type="button" id="nextBtn" class="btn btn-primary">Next</button>
                                            </div>

                                            <div id="leaveDetails" style="display: none; width: 100%;">

                                            </div>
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
        $('#nextBtn').click(function(e) {
            e.preventDefault();
            const leavetype = $('#leavetype').val();
            if (leavetype === "") {
                $('#error-leavetype').text("Leave type is required.");
            } else {
                $('#error-leavetype').text("");

                $.ajax({
                    url: "get_leave_form.php",
                    type: "POST",
                    data: {
                        leavetype: leavetype
                    },
                    success: function(data) {
                        $('#leaveDetails').html(data).show();
                        $('#nextBtnContainer').hide();
                    }
                });
            }
        });

        $(document).on('click', '#submitBtn', function(e) {
            e.preventDefault();

            $('small.text-danger').text("");

            const reason = $('#reason').val().trim();
            const startdate = $('#startdate').val().trim();

            const enddateInput = $('#enddate');
            const sessionInput = $('#session');
            const session = sessionInput.length > 0 ? sessionInput.val() : "";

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
            if (enddateInput.length > 0 && enddateInput.val().trim() === "") {
                $('#error-enddate').text("End date is required.");
                isValid = false;
            }
            if (sessionInput.length > 0 && session === "") {
                $('#error-session').text("Session is required.");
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

                        let finalReason = reason;
                        if (session !== "") {
                            finalReason += " (" + session + ")";
                        }

                        formData.append("reason", finalReason);
                        formData.append("start_date", startdate);
                        if (enddateInput.length > 0) {
                            formData.append("end_date", enddateInput.val().trim());
                        }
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