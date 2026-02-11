<?php
session_start();
include("include/db.php");

if (!isset($_SESSION['userID'])) {
    echo "Unauthorized";
    exit;
}

if (isset($_POST['leave_apply_id'], $_POST['leave_status'])) {
    $leave_apply_id = (int) $_POST['leave_apply_id'];
    $newStatus = (int) $_POST['leave_status'];

    $stmt = $conn->prepare("UPDATE leave_form SET leave_status = ? WHERE leave_apply_id = ?");
    $stmt->bind_param("ii", $newStatus, $leave_apply_id);

    if ($stmt->execute()) {
        // Log the action
        $hr_user_id = $_SESSION['userID'];
        $action_type = 'leave_hr_process';
        $details = "Leave application ID: {$leave_apply_id} status changed to 'Processing'.";

        $logQuery = "INSERT INTO user_logs (user_id, action_type, inquiry_id, details) VALUES (?, ?, ?, ?)";
        $logStmt = $conn->prepare($logQuery);

        if ($logStmt) {
            $logStmt->bind_param("isis", $hr_user_id, $action_type, $leave_apply_id, $details);
            $logStmt->execute();
            $logStmt->close();
        } else {
            error_log("Failed to prepare user log statement for leave_hr_process: " . $conn->error);
        }

        echo "success"; 
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid request";
}
?>