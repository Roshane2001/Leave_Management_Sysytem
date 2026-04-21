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
    <title>Uer Add</title>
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
                    <h3>User Add</h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-6">
                                <!--Form-->
                                <div class="card-body pt-4">
                                    <form name="formAccountSettings">
                                        <div class="row g-6">
                                            <div class="col-md-6">
                                                <label for="firstName" class="form-label">First Name</label>
                                                <input class="form-control" type="text" id="f_name" name="f_name"
                                                    autofocus />
                                                <small id="error-f_name" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="lastName" class="form-label">Last Name</label>
                                                <input class="form-control" type="text" name="l_name" id="l_name"
                                                    autofocus />
                                                <small id="error-l_name" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="email" class="form-label">E-mail</label>
                                                <input class="form-control" type="email" id="email" name="email"
                                                    autofocus />
                                                <small id="error-email" class="text-danger"></small>
                                            </div>
                                            <div class=" col-md-6">
                                                <label class="form-label" for="phone_number">Phone Number</label>
                                                <!--div class="input-group input-group-merge" -->
                                                <input type="text" class="form-control" id="phone_number"
                                                    name="phone_number" autofocus />
                                                <small id="error-phone_number" class="text-danger"></small>
                                                <!--/div-->
                                            </div>
                                            <div class="col-md-6">
                                                <label for="address" class="form-label">Address</label>
                                                <input type="text" class="form-control" id="address" name="address"
                                                    placeholder="Address" autofocus />
                                                <small id="error-address" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="emp_no" class="form-label">EMP no:</label>
                                                <input type="text" class="form-control" id="emp_no" name="emp_no"
                                                    placeholder="emp_no" autofocus />
                                                <small id="error-emp_no" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="password" class="form-label">Password</label>
                                                <input type="password" class="form-control" id="password"
                                                    name="password" placeholder="password" autofocus />
                                                <small id="error-password" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="country">Role</label>
                                                <select id="role" name="role" class="select2 form-select">
                                                    <option value="">Select</option>
                                                    <?php
                                                $role_query = "SELECT role_id, role_name FROM role_table WHERE role_status = '1' ";
                                                $role_result = mysqli_query($conn, $role_query);

                                                if($role_result && mysqli_num_rows($role_result) > 0) {
                                                    while ($role = mysqli_fetch_assoc($role_result)) {
                                                        echo '<option value="' . $role['role_id'] . '">' . $role['role_name'] . '</option>';
                                                    }
                                                }
                                                
                                                ?>


                                                </select>
                                                <small id="error-role" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="country">Department</label>
                                                <select id="dep" name="dep" class="select2 form-select">
                                                    <option value="">Select</option>
                                                    <?php
                                                $role_query = "SELECT dep_id, dep_name FROM department WHERE dep_status = '1' ";
                                                $role_result = mysqli_query($conn, $role_query);

                                                if($role_result && mysqli_num_rows($role_result) > 0) {
                                                    while ($role = mysqli_fetch_assoc($role_result)) {
                                                        echo '<option value="' . $role['dep_id'] . '">' . $role['dep_name'] . '</option>';
                                                    }
                                                }
                                                
                                                ?>


                                                </select>
                                                <small id="error-dep" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="registerdate" class="form-label">Register Date</label>
                                                <div class="col-md-10">
                                                </div>
                                                <input class="form-control" type="date" id="registerdate"
                                                    name="registerdate" />
                                                <small id="error-registerdate" class="text-danger"></small>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="emp_status" class="form-label">Employee Status</label>
                                                <select id="emp_status" name="emp_status" class="select2 form-select">
                                                    <option value="0">Probation</option>
                                                    <option value="1">Permanent</option>
                                                </select>
                                                <small id="error-emp_status" class="text-danger"></small>
                                            </div>
                                        </div>

                                        <div class="mt-6">
                                            <button type="button" id="submitBtn" class=" btn btn-primary me-3">Add
                                                New User
                                            </button>
                                            <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <!-- /Account -->

                        </div>
                    </div>
                </div>
                <!-- / Content -->



                <div class="content-backdrop fade"></div>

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
            const today = new Date();
            const formattedDate = today.toISOString().split('T')[0]; // YYYY-MM-DD format
            $('#registerdate').val(formattedDate);
        });

        $('#submitBtn').click(function(e) {

            // Clear previous errors
            $('small.text-danger').text("");

            // Initialize validation flag
            let isValid = true;

            // Get input values
            const f_name = $('#f_name').val().trim();
            const l_name = $('#l_name').val().trim();
            const email = $('#email').val().trim();
            const phone_number = $('#phone_number').val().trim();
            const address = $('#address').val().trim();
            const role = $('#role').val().trim();
            const password = $('#password').val().trim();
            const dep = $('#dep').val().trim();
            const registerdate = $('#registerdate').val().trim();
            const emp_no = $('#emp_no').val().trim();
            const emp_status = $('#emp_status').val().trim();

            // EMP no
            if (emp_no === "") {
                $('#error-emp_no').text("EMP no is required.");
                isValid = false;
            }

            // Register Date
            if (registerdate === "") {
                $('#error-registerdate').text("Register date is required.");
                isValid = false;
            }

            // Password
            if (password === "") {
                $('#error-password').text("Password is required.");
                isValid = false;
            }

            // Role
            if (role === "") {
                $('#error-role').text("Role is required.");
                isValid = false;
            }

            // First Name
            if (f_name === "") {
                $('#error-f_name').text("First name is required.");
                isValid = false;
            }

            // Last Name
            if (l_name === "") {
                $('#error-l_name').text("Last name is required.");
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
            if (phone_number === "") {
                $('#error-phone_number').text("Phone number is required.");
                isValid = false;
            } else if (!/^(0\d{9})$/.test(phone_number)) {
                // Example: Sri Lanka numbers (10 digits, starting with 0)
                $('#error-phone_number').text("Enter a valid 10-digit number starting with 0.");
                isValid = false;
            }

            // Address
            if (address === "") {
                $('#error-address').text("Address is required.");
                isValid = false;
            }

            // Department
            if (dep === "") {
                $('#error-dep').text("Department is required.");
                isValid = false;
            }

            // Employee Status
            if (emp_status === "") {
                $('#error-emp_status').text("Employee status is required.");
                isValid = false;
            }

            //Submit only if all validations passed
            if (isValid) {
                $.post("user_add_submit.php", {
                        f_name: f_name,
                        l_name: l_name,
                        email: email,
                        phone_number: phone_number,
                        address: address,
                        role: role,
                        password: password,
                        dep: dep,
                        registerdate: registerdate,
                        emp_no: emp_no,
                        emp_status: emp_status
                    })
                    .done(function(data) {
                        if (data == "yes") {
                            Swal.fire({
                                title: "SUCCESS",
                                text: "Data saved",
                                icon: "success"
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: "ERROR",
                                text: "Data not saved",
                                icon: "error"
                            });
                        }
                    });
            }
        });
        </script>
    </div>

</body>

</html>
<?php
}
?>