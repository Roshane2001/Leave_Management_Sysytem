<?php
include("include/db.php");

$sql = "SELECT favicon FROM operation_table LIMIT 1";
 $result = mysqli_query($conn, $sql);
 
 if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $faviconPath = $row['favicon']; // Example: uploads/favicon.ico
} else {
    $faviconPath = "assets/default-favicon.ico"; // fallback
}
?>
<html>




<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Log IN</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo htmlspecialchars($faviconPath); ?>">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css" />

    <!-- Core CSS -->
    <!-- build:css assets/vendor/css/theme.css  -->

    <link rel="stylesheet" href="../assets/vendor/css/core.css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />

    <!-- Vendors CSS -->

    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- endbuild -->

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="../assets/vendor/css/pages/page-auth.css" />

    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->

    <script src="../assets/js/config.js"></script>
</head>

<body>
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
                <!-- Register -->
                <div class="card px-sm-6 px-0">
                    <div class="card-body">
                        <!-- Logo -->

                        <!-- /Logo -->
                        <h4 class="mb-1">Welcome</h4>
                        <p class="mb-6">Please sign-in to your account and start the adventure</p>

                        <form id="formAuthentication" class="mb-6" method="POST">
                            <div class="mb-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="text" class="form-control" id="email" name="email-username"
                                    placeholder="Enter your email or username" autofocus />
                            </div>
                            <div class="mb-6 form-password-toggle">
                                <label class="form-label" for="password">Password</label>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="password" class="form-control" name="password"
                                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                        aria-describedby="password" />
                                    <span class="input-group-text cursor-pointer"><i
                                            class="icon-base bx bx-hide"></i></span>
                                </div>
                            </div>
                            <div class="mb-8">
                                <!--div class="d-flex justify-content-between">
                                    <a href="auth-forgot-password-basic.html">
                                        <span>Change Password?</span>
                                    </a>
                            </div-->
                            </div>
                            <div class="mb-6">
                                <button class="btn btn-primary d-grid w-100" type="button"
                                    id="submitButton">Login</button>
                            </div>
                        </form>


                    </div>
                </div>
                <!-- /Register -->
            </div>
        </div>
    </div>

    <?php include('include/script.php'); ?>
    <script>
    $(document).ready(function() {
        $('#submitButton').click(function() {

            const email = $('#email').val().trim();
            const password = $('#password').val().trim();

            if ((email !== "") && (password !== "")) {
                //e.preventDefault(); // Prevent form from submitting
                $.post("loginsubmit.php", {

                        email: email,
                        password: password,

                    })
                    .done(function(data) {
                        //lert("Data Loaded: " + data);
                        if (data == "1") {
                            window.location.replace('index.php');
                        } else if (data == "2") {
                            window.location.replace('index2.php');
                        } else if (data == "3") {
                            window.location.replace('index3.php');
                        } else if (data == "4") {
                            window.location.replace('index2.php');


                        } else {
                            Swal.fire({
                                title: "ERROR",
                                text: "Login unsuccesfull",
                                icon: "error"
                            });

                        }
                    });

            }

        })
    })
    </script>
</body>


</html>