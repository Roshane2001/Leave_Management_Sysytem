<?php
session_start();
include("include/db.php");

if (!isset($_SESSION['userID'])) {
    echo "no";
    exit;
}

$leavename = $_POST['leave_name'];
$description = $_POST['description'];
$days = (int)$_POST['days']; // Ensure days is an integer

// Use prepared statements to prevent SQL injection
$query = "INSERT INTO leave_type(leave_name, description, days) VALUES (?, ?, ?)";
$stmt = $conn->prepare($query);

if (!$stmt) {
    // It's better to log errors than to echo them.
    // This helps in debugging without exposing server details.
    error_log("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    echo "no";
    exit;
}

// 's' for string, 'i' for integer.
$stmt->bind_param("ssi", $leavename, $description, $days);

if ($stmt->execute()) {
    $new_leave_type_id = $conn->insert_id;
    $stmt->close();

    // Log the action
    $user_id = $_SESSION['userID'];
    $action_type = 'leave_type_add';
    $details = "New leave type added - ID: {$new_leave_type_id}, Name: {$leavename}";

    $logQuery = "INSERT INTO user_logs (user_id, action_type, inquiry_id, details) VALUES (?, ?, ?, ?)";
    $logStmt = $conn->prepare($logQuery);

    if ($logStmt) {
        $logStmt->bind_param("isis", $user_id, $action_type, $new_leave_type_id, $details);
        $logStmt->execute();
        $logStmt->close();
    } else {
        // Optional: log error if logging fails, but don't stop the main process
        error_log("Failed to prepare user log statement for leave_type_add: " . $conn->error);
    }

    echo "yes";
} else {
    // It's better to log errors than to echo them.
    error_log("Execute failed: (" . $stmt->errno . ") " . $stmt->error);
    echo "no";
}
?>