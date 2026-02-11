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



            $('#submitBtn').click(function(e) {
                let isValid = true;

                // Clear previous errors
                $('small.text-danger').text("");

                // Get input values
                const leave_name = $('#leave_name').val().trim();
                const description = $('#description').val().trim();
                const days = $('#days').val().trim();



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
                } else if (!/^\d+$/.test(days)) { // ✅ Check if only digits
                    $('#error-days').text("Only numbers are allowed.");
                    isValid = false;
                }


                if ((leave_name !== "") && (description !== "") && (days !== "")) {
                    //e.preventDefault(); // Prevent form from submitting
                    $.post("leave_type_add_submit.php", {

                            leave_name: leave_name,
                            description: description,
                            days: days,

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