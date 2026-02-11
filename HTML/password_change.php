<?php
session_start();

if(!isset($_SESSION['userID'])){
    header('location: login.php');
    exit();
}

include("include/db.php");

$user_id = $_SESSION['userID'];
$user_name_login = $_SESSION['Username'];

// Fetch logo (optional)
$sql = "SELECT logo FROM operation_table LIMIT 1";
$result = mysqli_query($conn, $sql);
$logoPath = ($result && mysqli_num_rows($result) > 0) ? mysqli_fetch_assoc($result)['logo'] : "assets/default-logo.png";

// Handle password change submission
$message = '';
if(isset($_POST['current_password'], $_POST['new_password'], $_POST['confirm_password'])){
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Fetch user's current password
    $sql = "SELECT password FROM users WHERE user_id = '$user_id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if($row){
        if($row['password'] != $current_password){
            $message = "Current password is incorrect!";
        } elseif($new_password !== $confirm_password){
            $message = "New password and confirm password do not match!";
        } else {
            // Update password
            $update = "UPDATE users SET password='$new_password' WHERE user_id='$user_id'";
            if(mysqli_query($conn, $update)){
                $message = "Password updated successfully!";
            } else {
                $message = "Failed to update password. Please try again.";
            }
        }
    } else {
        $message = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <?php include('include/header.php'); ?>
    <title>Change Password</title>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php include('include/side-nav.php'); ?>
            <div class="content-wrapper">
                <?php include("include/top-navbar.php"); ?>

                <div class="container-xxl flex-grow-1 container-p-y">
                    <h3>Change Password</h3>

                    <?php if($message != ''): ?>
                    <div class="alert alert-info"><?php echo $message; ?></div>
                    <?php endif; ?>

                    <div class="card mb-6">
                        <div class="card-body pt-4">
                            <form method="POST" id="changePasswordForm">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="current_password" class="form-label">Current Password</label>
                                        <input type="password" class="form-control" id="current_password"
                                            name="current_password" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="new_password" class="form-label">New Password</label>
                                        <input type="password" class="form-control" id="new_password"
                                            name="new_password" required>
                                    </div>
                                    <div class="col-md-6 mt-3">
                                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                                        <input type="password" class="form-control" id="confirm_password"
                                            name="confirm_password" required>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">Change Password</button>
                                    <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
                <?php include('include/footer.php'); ?>
            </div>

        </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    $(document).ready(function() {
        $('#changePasswordForm').on('submit', function(e) {
            // Optional: Add client-side validation
            const newPass = $('#new_password').val();
            const confirmPass = $('#confirm_password').val();
            if (newPass !== confirmPass) {
                e.preventDefault();
                Swal.fire('Error', 'New password and confirm password do not match', 'error');
            }
        });
    });
    </script>
</body>

</html>