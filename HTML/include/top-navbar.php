<?php
if(!isset($_SESSION)){
  session_start();
}
if(!$_SESSION['userID']){
    header('location: login.php');
   
}else{

include("db.php");

 $user_name_login = $_SESSION['Username'];
 $user_id = $_SESSION['userID'];

 // Fetch role name
$query = "SELECT r.role_name 
          FROM users u 
          LEFT JOIN role_table r ON u.role_id = r.role_id 
          WHERE u.user_id = '$user_id'";

$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

$user_role = !empty($row['role_name']) ? $row['role_name'] : "User";
?>

<!-- <nav class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme"
    id="layout-navbar"> -->
<nav class="layout-navbar container-xxl navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
            <i class="icon-base bx bx-menu icon-md"></i>
        </a>

    </div>

    <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
        <!-- Search
            <div class="navbar-nav align-items-center me-auto">
            <div class="nav-item d-flex align-items-center">
                <span class="w-px-22 h-px-22"><i class="icon-base bx bx-search icon-md"></i></span>
                <input type="text" class="form-control border-0 shadow-none ps-1 ps-sm-2 d-md-block d-none"
                    placeholder="Search..." aria-label="Search..." />
            </div>
        </div>
        /Search -->

        <ul class="navbar-nav flex-row align-items-center ms-md-auto">

            <!-- Place this tag where you want the button to render. -->
            <li class="nav-item lh-1 me-4">
                <lable>
                    <?php echo $user_name_login; ?>
                    (<?php echo $_SESSION['userID']; ?>)
                </lable>
                <!--button type="button" class="btn btn-sm btn-primary" id="logoutBtn">Log Out</button-->
            </li>
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                        <img src="../HTML/uploads/user.png" alt class="w-px-40 h-auto rounded-circle" />
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="#">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-online">
                                        <img src="../HTML/uploads/user.png" alt class="w-px-40 h-auto rounded-circle" />
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0"><?php echo $user_name_login; ?></h6>
                                    <small class="text-body-secondary"><?php echo $user_role; ?></small>

                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <div class="dropdown-divider my-1"></div>
                    </li>

                    <li>
                        <a class="dropdown-item" href="password_change.php">
                            <span class="d-flex align-items-center align-middle">
                                <i class="flex-shrink-0 icon-base bx bx-lock icon-md me-3"></i><span
                                    class="flex-grow-1 align-middle">Change Password</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <div class="dropdown-divider my-1"></div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="logout.php">
                            <i class="icon-base bx bx-power-off icon-md me-3"></i><span>Log Out</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>

    </div>

</nav>

<?php 
}
?> <script>
document.getElementById("logoutBtn").addEventListener("click", function() {
    window.location.href = "logout.php";
});
</script><?php include('include/script.php'); ?><script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script><!-- Bootstrap 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>