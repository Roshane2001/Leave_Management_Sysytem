<?php
session_start();
include("include/db.php");

if (!isset($_SESSION['userID'])) {
    // User not logged in, cannot perform this action.
    echo "no";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    echo "no";
    exit;
}

$f_name = $_POST['f_name'];
$l_name = $_POST['l_name'];
$email = $_POST['email'];
$phone_number = $_POST['phone_number'];
$address = $_POST['address'];
$role = $_POST['role'];
$password = $_POST['password'];
$dep = $_POST['dep'];
$registerdate = $_POST['registerdate'];
$emp_no = $_POST['emp_no'];

$register_year = date("Y", strtotime($registerdate));

try {
    // Insert into users table
    $insert_user = "INSERT INTO users (f_name, l_name, email, phone_number, address, role_id, password, dep_id, register_date, emp_no) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $insertStmt = $conn->prepare($insert_user);
    if (!$insertStmt) {
        throw new Exception("Database prepare error (users): " . $conn->error);
    }

    // Bind parameters
    $insertStmt->bind_param("sssssisiss", $f_name, $l_name, $email, $phone_number, $address, $role, $password, $dep, $registerdate, $emp_no);

    // Execute the query
    if ($insertStmt->execute()) {
        $new_user_id = $conn->insert_id;
        $insertStmt->close();

        // Log the action in user_logs table
        $admin_user_id = $_SESSION['userID']; // The user performing the action
        $action_type = 'user_create';
        $details = "New user created - ID: {$new_user_id}, Name: {$f_name} {$l_name}, Email: {$email}";

        $logQuery = "INSERT INTO user_logs (user_id, action_type, inquiry_id, details) VALUES (?, ?, ?, ?)";
        $logStmt = $conn->prepare($logQuery);

        if ($logStmt) {
            // user_id = admin, inquiry_id = new user's ID
            $logStmt->bind_param("isis", $admin_user_id, $action_type, $new_user_id, $details);
            $logStmt->execute();
            $logStmt->close();
        } else {
            // Optional: log error if logging fails, but don't stop the main process
            error_log("Failed to prepare user log statement: " . $conn->error);
        }

        // Fetch all active leave types
        $leave_type_sql = "SELECT leave_id, days FROM leave_type WHERE leave_type_status = 1";
        $leave_type_result = mysqli_query($conn, $leave_type_sql);

        if ($leave_type_result && mysqli_num_rows($leave_type_result) > 0) {
            while ($row = mysqli_fetch_assoc($leave_type_result)) {
                $leave_id = $row['leave_id'];
                $days = $row['days'];

                // Insert into leave_count (one row per leave type for this new user)
                $insert_leave_count = "INSERT INTO leave_count (user_id, leave_id, days, year) VALUES ('$new_user_id', '$leave_id', '$days', '$register_year')";
                mysqli_query($conn, $insert_leave_count);
            }
        }

        echo "yes"; // Success
    } else {
        throw new Exception("Database execution error (users): " . $insertStmt->error);
    }
} catch (Exception $e) {
    // Log error and respond
    error_log($e->getMessage());
    echo "no";
}
?>