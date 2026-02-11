<?php
session_start();
    
if(!$_SESSION['userID']){
    header('location: login.php');
   
}else{

include("include/db.php");

 $user_name_login = $_SESSION['Username'];

?>
<!-- Content -->
<?php
//include("include/db.php");

$sql = "SELECT logo FROM operation_table LIMIT 1";
$result = mysqli_query($conn, $sql);


if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $logoPath = $row['logo']; // This should be something like "uploads/logo.png"
} else {
    $logoPath = "assets/default-logo.png"; // fallback image
}

?>

<html>

<head>
    <?php include('include/header.php'); ?>
    <title>Department Add</title>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <!-- Content wrapper -->
        <div class="layout-container">
            <?php include('include/side-nav.php'); ?>
            <div class="content-wrapper">
                <?php include('include/top-navbar.php'); ?>

                <!-- Content -->
                <div class="container-xxl flex-grow-1 container-p-y">
                    <h3>Department Adding</h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-6">
                                <!--Form-->
                                <div class="card-body pt-4">
                                    <form name="formAccountSettings">
                                        <div class="row g-6">
                                            <div class="col-md-6">
                                                <label for="dep_name" class="form-label">Department Name</label>
                                                <input class="form-control" type="text" id="dep_name" name="dep_name"
                                                    autofocus />
                                                <small id="error-dep_name" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="departmentExtension" class="form-label">Department
                                                    Extension</label>
                                                <input class="form-control" type="text" name="dep_extension"
                                                    id="dep_extension" autofocus />
                                                <small id="error-dep_extension" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="dep_email" class="form-label">Department E-mail</label>
                                                <input class="form-control" type="dep_email" id="dep_email"
                                                    name="dep_email" autofocus />
                                                <small id="error-dep_email" class="text-danger"></small>
                                            </div>
                                            <div class=" col-md-6">
                                                <label class="form-label" for="dep_number">Department Phone
                                                    Number</label>

                                                <input type="text" class="form-control" id="dep_number"
                                                    name="dep_number" autofocus />
                                                <small id="error-dep_number" class="text-danger"></small>

                                            </div>

                                        </div>
                                        <div class="mt-6">
                                            <button type="button" id="submitBtn" class=" btn btn-primary me-3">Add New
                                                Department</button>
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

                // Clear previous errors
                $('small.text-danger').text("");

                // Get input values
                const dep_name = $('#dep_name').val().trim();
                const dep_extension = $('#dep_extension').val().trim();
                const dep_email = $('#dep_email').val().trim();
                const dep_number = $('#dep_number').val().trim();

                // First Name
                if (dep_name === "") {
                    $('#error-dep_name').text("First name is required.");
                    isValid = false;
                }

                // Last Name
                if (dep_extension === "") {
                    $('#error-dep_extension').text("Last name is required.");
                    isValid = false;
                }

                // dep_email
                if (dep_email === "") {
                    $('#error-dep_email').text("dep_email is required.");
                    isValid = false;
                } else if (!/^\S+@\S+\.\S+$/.test(dep_email)) {
                    $('#error-dep_email').text("Please enter a valid dep_email.");
                    isValid = false;
                }

                // Phone Number
                if (dep_number === "") {
                    $('#error-dep_number').text(
                        "Phone number is required.");
                    isValid = false;
                } else if (!/^\d{10}$/.test(
                        dep_number)) { // assuming 9 digits after +94
                    $('#error-dep_number').text(
                        "Enter a valid 9-digit number.");
                    isValid = false;
                }

                if ((dep_name !== "") && (dep_extension !== "") && (dep_email !==
                        "") && (dep_number !== "")) {
                    //e.preventDefault(); // Prevent form from submitting
                    $.post("department_add_submit.php", {
                            dep_name: dep_name,
                            dep_extension: dep_extension,
                            dep_email: dep_email,
                            dep_number: dep_number,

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