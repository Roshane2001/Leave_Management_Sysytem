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
                    <h3>Announcement Form</h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-6">
                                <!--Announcemet Form-->
                                <div class="card-body pt-6">
                                    <form name="formAccountSettings" id="leaveForm" enctype="multipart/form-data"
                                        method="post">
                                        <div class="row g-6">
                                            <div class="row-md-6">
                                                <label class="form-label" for="department">Department</label>
                                                <select id="department" name="department" class="select2 form-select"
                                                    required>
                                                    <!--option value="">Select Departments</option-->

                                                    <option value="all">All Select</option>
                                                    <?php
                                                            // Fetch department data
                                                            $dep_query = "SELECT dep_id, dep_name FROM department WHERE dep_status = '1'";
                                                            $dep_result = mysqli_query($conn, $dep_query);

                                                            if ($dep_result && mysqli_num_rows($dep_result) > 0) {
                                                                while ($dep = mysqli_fetch_assoc($dep_result)) {
                                                                    echo '<option value="' . $dep['dep_id'] . '">' . htmlspecialchars($dep['dep_name']) . '</option>';
                                                                }
                                                            } else {
                                                                echo '<option value="">No active departments found</option>';
                                                            }
                                                            ?>
                                                </select>
                                                <small id="error-department" class="text-danger"></small>

                                            </div>

                                            <div class="col-md-6">
                                                <label for="Annoustartdate" class="form-label">Announcement Start
                                                    Date</label>
                                                <div class="col-md-10">
                                                    <input class="form-control" type="date" id="Annoustartdate"
                                                        name="Annoustartdate" />
                                                </div>
                                                <small id="error-Annoustartdate" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="Annouenddate" class="form-label">Announcement End
                                                    Date</label>
                                                <div class="col-md-10">
                                                    <input class="form-control" type="date" id="Annouenddate"
                                                        name="Annouenddate" />
                                                </div>
                                                <small id="error-Annouenddate" class="text-danger"></small>
                                            </div>
                                            <div class="row-md-6">
                                                <label for="description" class="form-label">Description</label>
                                                <textarea rows="" cols="" type="text" class="form-control"
                                                    id="description" name="description"
                                                    placeholder="description"></textarea>
                                                <small id="error-description" class="text-danger"></small>
                                            </div>
                                            <div class="mb-4">
                                                <label for="formFile" class="form-label">File upload (if
                                                    applicable)</label>
                                                <input class="form-control" type="file" id="file" />
                                            </div>
                                        </div>
                                        <div class="mt-6">
                                            <button type="button" id="AnnsubmitBtn" Publish
                                                class=" btn btn-primary me-3">Announcement </button>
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
        $('#AnnsubmitBtn').click(function(e) {
            e.preventDefault();
            $('small.text-danger').text("");

            const description = $('#description').val().trim();
            const Annoustartdate = $('#Annoustartdate').val().trim();
            const Annouenddate = $('#Annouenddate').val().trim();
            const department = $('#department').val();
            const file = $('#file')[0].files[0];

            let isValid = true;

            if (department === "") {
                $('#error-department').text("Department is required.");
                isValid = false;
            }
            if (Annoustartdate === "") {
                $('#error-Annoustartdate').text("Start date is required.");
                isValid = false;
            }
            if (Annouenddate === "") {
                $('#error-Annouenddate').text("End date is required.");
                isValid = false;
            }
            if (description === "") {
                $('#error-description').text("Description is required.");
                isValid = false;
            }

            if (!isValid) return;

            Swal.fire({
                title: "Are you sure?",
                text: "You want to publish this announcement?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, publish it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    let formData = new FormData();
                    formData.append("description", description);
                    formData.append("Annoustartdate", Annoustartdate);
                    formData.append("Annouenddate", Annouenddate);
                    formData.append("department", department);
                    if (file) formData.append("file", file);

                    $.ajax({
                        url: "announcement_submit.php",
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(data) {
                            let response = JSON.parse(data);
                            if (response.status === "success") {
                                Swal.fire("Success!", response.message, "success");
                                $('#leaveForm')[0].reset();
                            } else {
                                Swal.fire("Error!", response.message, "error");
                            }
                        },
                        error: function() {
                            Swal.fire("Error!", "Something went wrong with the request.",
                                "error");
                        }
                    });
                }
            });
        });
        </script>

    </div>


</body>

</html>
<?php } ?>