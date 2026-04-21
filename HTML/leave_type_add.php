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
    <title>Add Leave Type</title>

</head>

<body>
    <!-- Content wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php include('include/side-nav.php'); ?>
            <div class="content-wrapper">
                <?php include("include/top-navbar.php"); ?>

                <!-- Content -->
                <div class="container-xxl flex-grow-1 container-p-y">
                    <h3>Add Leave Type</h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-6">
                                <!-- Account -->

                                <div class="card-body pt-4">
                                    <form name="formAccountSettings">
                                        <div class="row g-6">
                                            <div class="col-md-6">
                                                <label for="leave_name" class="form-label">Leave Name</label>
                                                <input class="form-control" type="text" id="leave_name"
                                                    name="leave_name" autofocus />
                                                <small id="error-leave_name" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="description" class="form-label">Leave Description</label>
                                                <input class="form-control" type="text" name="description"
                                                    id="description" autofocus />
                                                <small id="error-description" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="days" class="form-label">Leave Days Count</label>
                                                <input class="form-control" type="text" name="days" id="days"
                                                    autofocus />
                                                <small id="error-days" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="is_pro_rated" class="form-label">Quota Type</label>
                                                <select class="form-select" id="is_pro_rated" name="is_pro_rated">
                                                    <option value="1">Quarter Based (Pro-rated)</option>
                                                    <option value="0">Full Amount (Not Pro-rated)</option>
                                                </select>
                                                <small id="error-is_pro_rated" class="text-danger"></small>
                                            </div>
                                        </div>

                                        <!-- Quarter based preview inputs -->
                                        <div id="quarter_inputs_container" class="row g-6 mt-3" style="display: none;">
                                            <div class="col-md-3">
                                                <label for="q1_days" class="form-label">Q1 Joiner (100%)</label>
                                                <input class="form-control" type="text" id="q1_days" name="q1_days"
                                                    placeholder="Suggested" />
                                            </div>
                                            <div class="col-md-3">
                                                <label for="q2_days" class="form-label">Q2 Joiner (75%)</label>
                                                <input class="form-control" type="text" id="q2_days" name="q2_days"
                                                    placeholder="Suggested" />
                                            </div>
                                            <div class="col-md-3">
                                                <label for="q3_days" class="form-label">Q3 Joiner (50%)</label>
                                                <input class="form-control" type="text" id="q3_days" name="q3_days"
                                                    placeholder="Suggested" />
                                            </div>
                                            <div class="col-md-3">
                                                <label for="q4_days" class="form-label">Q4 Joiner (25%)</label>
                                                <input class="form-control" type="text" id="q4_days" name="q4_days"
                                                    placeholder="Suggested" />
                                            </div>
                                        </div>

                                        <div class="mt-6">
                                            <button type="button" id="submitBtn" class=" btn btn-primary me-3">Add New
                                                Leave Type
                                            </button>
                                            <button type="reset" class="btn btn-outline-secondary">Cancel</button>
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
        $(document).ready(function() {

            // Function to handle visibility and suggested calculation of quarter-based leave
            function handleQuotaType() {
                const isProRated = $('#is_pro_rated').val();
                const totalDays = parseFloat($('#days').val()) || 0;

                if (isProRated == "1") {
                    $('#quarter_inputs_container').fadeIn();
                    // Matching logic from quota_helper.php: round to nearest 0.5
                    $('#q1_days').val((Math.round((totalDays * 1.0) * 2) / 2).toFixed(1));
                    $('#q2_days').val((Math.round((totalDays * 0.75) * 2) / 2).toFixed(1));
                    $('#q3_days').val((Math.round((totalDays * 0.50) * 2) / 2).toFixed(1));
                    $('#q4_days').val((Math.round((totalDays * 0.25) * 2) / 2).toFixed(1));
                } else {
                    $('#quarter_inputs_container').hide();
                }
            }

            // Run initial check and bind input events
            handleQuotaType();
            $('#is_pro_rated, #days').on('input change', function() {
                handleQuotaType();
            });

            $('#submitBtn').click(function(e) {
                let isValid = true;

                // Clear previous errors
                $('small.text-danger').text("");

                // Get input values
                const leave_name = $('#leave_name').val().trim();
                const description = $('#description').val().trim();
                const days = $('#days').val().trim();
                const is_pro_rated = $('#is_pro_rated').val();
                const q1_days = $('#q1_days').val().trim();
                const q2_days = $('#q2_days').val().trim();
                const q3_days = $('#q3_days').val().trim();
                const q4_days = $('#q4_days').val().trim();



                // Leave Name
                if (leave_name === "") {
                    $('#error-leave_name').text("leave name is required.");
                    isValid = false;
                }

                // Description 
                if (description === "") {
                    $('#error-description').text("description is required.");
                    isValid = false;
                }
                //leave days count
                if (days === "") {
                    $('#error-days').text("Days is required.");
                    isValid = false;
                } else if (isNaN(days) || parseFloat(days) < 0) {
                    $('#error-days').text("Only numbers are allowed.");
                    isValid = false;
                }


                if ((leave_name !== "") && (description !== "") && (days !== "") && (is_pro_rated !==
                        "")) {
                    //e.preventDefault(); // Prevent form from submitting
                    $.post("leave_type_add_submit.php", {

                            leave_name: leave_name,
                            description: description,
                            days: days,
                            is_pro_rated: is_pro_rated,
                            q1_days: q1_days,
                            q2_days: q2_days,
                            q3_days: q3_days,
                            q4_days: q4_days

                        })
                        .done(function(data) {
                            //lert("Data Loaded: " + data);
                            if (data == "yes") {
                                //alert("yesa");
                                Swal.fire({
                                    title: "UPDATED",
                                    text: "Data save",
                                    icon: "success"
                                });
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
    </div>
</body>

</html>
<?php
}
?>