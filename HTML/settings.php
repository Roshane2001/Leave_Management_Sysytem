<?php

session_start();
if(!$_SESSION['userID']){
    header('location: login.php');
   exit;
}else 

include("include/db.php");

$sql = "SELECT address, company_name,company_email, website_name, phone_no, logo, favicon, letter_head FROM operation_table LIMIT 1";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $comapnyname_db = $row['company_name'];
    $address_db = $row['address'];
    $email_db = $row['company_email'];
    $websitename_db = $row['website_name'];
    $phoneno_db = $row['phone_no'];
    $logo_db = $row['logo'];
    $favicon_db = $row['favicon'];
    $letter_head_db = $row['letter_head'];
} else {
    $address_db = $email_db = $websitename_db = $phoneno_db = $comapnyname_db = "";
    $logo_db = $favicon_db = $letterhead_db ="";
}


?>
<!-- Content -->
<html>

<head>
    <?php include('include/header.php'); ?>
    <title>Settings Page</title>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <!-- Content wrapper -->
        <div class="layout-container">
            <?php include('include/side-nav.php'); ?>
            <div class="content-wrapper">

                <?php include("include/top-navbar.php"); ?>
                <!-- Content -->
                <div class="container-xxl flex-grow-1 container-p-y">
                    <h3>Settings</h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-6">
                                <!-- Account -->
                                <form name="formOperationSettings" enctype="multipart/form-data">
                                    <!-- Logo -->
                                    <div class="card-body">

                                        <div class=" d-flex align-items-start align-items-sm-center gap-6 pb-4
                                    border-bottom">
                                            <img src="<?php echo htmlspecialchars($logo_db); ?>" alt="logo"
                                                class="d-block w-px-100 h-px-100 rounded" id="uploadedlogo" />
                                            <div class="button-wrapper">
                                                <label class="btn btn-primary me-3 mb-4" tabindex="0">
                                                    <span class="d-none d-sm-block">Upload Logo</span>

                                                    <input type="file" id="logo" name="logo" class="account-file-input"
                                                        hidden accept="image/png, image/jpeg" />
                                                </label>


                                                <div>Allowed JPG, GIF or PNG. Max size of 800K</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Fav-icon -->
                                    <div class="card-body">
                                        <div
                                            class="d-flex align-items-start align-items-sm-center gap-6 pb-4 border-bottom">
                                            <img src="<?php echo htmlspecialchars($favicon_db); ?>" alt="fav-icon"
                                                class="d-block w-px-100 h-px-100 rounded" id="uploadedfavicon" />
                                            <div class="button-wrapper">
                                                <label for="favicon" class="btn btn-primary me-3 mb-4" tabindex="0">
                                                    <span class="d-none d-sm-block">Upload Fav-icon</span>

                                                    <input type="file" id="favicon" name="favicon"
                                                        class="account-file-input" hidden
                                                        accept="image/png, image/jpeg" />
                                                </label>


                                                <div>Allowed JPG, GIF or PNG. Max size of 800K</div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- letter head -->
                                    <div class="card-body">
                                        <div
                                            class="d-flex align-items-start align-items-sm-center gap-6 pb-4 border-bottom">
                                            <img src="<?php echo htmlspecialchars($letter_head_db); ?>"
                                                alt="letter_head" class="d-block w-px-100 h-px-100 rounded"
                                                id="uploadedletter_head" />
                                            <div class="button-wrapper">
                                                <label for="letter_head" class="btn btn-primary me-3 mb-4" tabindex="0">
                                                    <span class="d-none d-sm-block">Upload Letter Head</span>

                                                    <input type="file" id="letter_head" name="letter_head"
                                                        class="account-file-input" hidden
                                                        accept="image/png, image/jpeg" />
                                                </label>
                                                <div>Allowed JPG, GIF or PNG. Max size of 800K</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body pt-4">
                                        <!--form name="formOperationSettings" -->
                                        <div class="row g-6">
                                            <div class="col-md-6">
                                                <label class="form-label" class="form-label">Company Name</label>
                                                <input class="form-control" type="text" name="company_name"
                                                    id="company_name"
                                                    value="<?php echo htmlspecialchars($comapnyname_db); ?>"
                                                    autofocus />
                                                <small id="error-company_name" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" class="form-label">Address</label>
                                                <input class="form-control" type="text" name="address" id="address"
                                                    value="<?php echo htmlspecialchars($address_db); ?>" autofocus />
                                                <small id="error-address" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="form-label" class="form-label">Email</label>
                                                <input class="form-control" type="text" name="company_email"
                                                    id="company_email"
                                                    value="<?php echo htmlspecialchars($email_db); ?>" autofocus />
                                                <small id="error-email" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="form-label" class="form-label">Website Name</label>
                                                <input class="form-control" type="text" id="websitename"
                                                    name="website_name"
                                                    value="<?php echo htmlspecialchars($websitename_db); ?>"
                                                    autofocus />
                                                <small id="error-websitename" class="text-danger"></small>
                                            </div>
                                            <div class=" col-md-6">
                                                <label class="form-label">Phone Number</label>
                                                <div class="input-group input-group-merge">
                                                    <input type="text" class="form-control" id="phoneno" name="phone_no"
                                                        value="<?php echo htmlspecialchars($phoneno_db); ?>"
                                                        autofocus />
                                                    <small id="error-phoneno" class="text-danger"></small>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="mt-6">
                                            <button type="button" id="updateBtn" class=" btn btn-primary me-3">Update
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
    $(document).ready(function() {



        $('#updateBtn').click(function(e) {
            e.preventDefault();

            // Clear previous errors
            $('small.text-danger').text("");
            let isValid = true;

            // Get input values
            const company_name = $('#company_name').val().trim();
            const address = $('#address').val().trim();
            const email = $('#company_email').val().trim();
            const phoneno = $('#phoneno').val().trim();
            const websitename = $('#websitename').val().trim();



            // company name
            if (company_name === "") {
                $('#error-company_name').text("company name is required.");
                isValid = false;
            }

            // Address
            if (address === "") {
                $('#error-address').text("address is required.");
                isValid = false;
            }

            // Website name
            if (websitename === "") {
                $('#error-websitename').text("website name is required.");
                isValid = false;
            }

            // Email
            if (email === "") {
                $('#error-email').text("Email is required.");
                isValid = false;
            } else if (!/^\S+@\S+\.\S+$/.test(email)) {
                $('#error-email').text("Please enter a valid email.");
                isValid = false;
            }

            // Phone Number
            if (phoneno === "") {
                $('#error-phoneno').text("Phone number is required.");
                isValid = false;
            } else if (!/^\d{9}$/.test(phoneno)) { // assuming 9 digits after +94
                $('#error-phoneno').text("Enter a valid 9-digit number.");
                isValid = false;
            }

            if (!isValid) return;

            let formData = new FormData();
            formData.append('company_name', company_name);
            formData.append('address', address);
            formData.append('company_email', email);
            formData.append('website_name', websitename);
            formData.append('phone_no', phoneno);

            // Append files if selected
            if ($('#logo')[0].files.length > 0) {
                formData.append('logo', $('#logo')[0].files[0]);
            }
            if ($('#favicon')[0].files.length > 0) {
                formData.append('favicon', $('#favicon')[0].files[0]);
            }
            if ($('#letter_head')[0].files.length > 0) {
                formData.append('letter_head', $('#letter_head')[0].files[0]);
            }

            // AJAX Request
            $.ajax({
                url: "settings_update.php",
                type: "POST",
                data: formData,
                processData: false, // Important for file uploads
                contentType: false, // Important for file uploads
                success: function(data) {
                    if (data.trim() === "yes") {
                        Swal.fire({
                            title: "UPDATED",
                            text: "Updated your data",
                            icon: "success"
                        }).then(() => location.reload());
                    } else {
                        Swal.fire({
                            title: "ERROR",
                            text: "Data not updated",
                            icon: "error"
                        });
                    }
                }
            });

        });
    });
    </script>


</body>

</html>