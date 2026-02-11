<?php
include("include/db.php");

if (isset($_POST['dep_id'], $_POST['dep_name'], $_POST['dep_email'], $_POST['dep_number'], $_POST['dep_extension'])) {
    $dep_id = (int) $_POST['dep_id'];
    $dep_name = mysqli_real_escape_string($conn, $_POST['dep_name']);
    $dep_email = mysqli_real_escape_string($conn, $_POST['dep_email']);
    $dep_number = mysqli_real_escape_string($conn, $_POST['dep_number']);
    $dep_extension = mysqli_real_escape_string($conn, $_POST['dep_extension']);

    // 🔹 Check if the user is active before updating
    $statusCheck = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT dep_status FROM department WHERE dep_id = $dep_id")
    );

    if (!$statusCheck) {
        echo "no"; // User not found
        exit;
    }

    if ($statusCheck['dep_status'] == 0) {
        // Inactive → Block update
        echo "inactive";
        exit;
    }

    // 🔹 Proceed with update if active
    $query = "UPDATE department 
              SET dep_name='$dep_name', dep_email='$dep_email', dep_number='$dep_number', dep_extension='$dep_extension'
              WHERE dep_id=$dep_id";

    if (mysqli_query($conn, $query)) {
        echo "yes";
    } else {
        echo "no";
    }
} else {
    echo "no";
}
?>