<?php
session_start();
include("include/db.php");

if (!isset($_SESSION['userID'])) {
    echo "error";
    exit;
}

if (isset($_POST['leave_apply_id']) && isset($_POST['leave_status'])) {
    $leave_apply_id = intval($_POST['leave_apply_id']);
    $leave_status = intval($_POST['leave_status']);

    $query = "UPDATE leave_form SET leave_status = ? WHERE leave_apply_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $leave_status, $leave_apply_id);

    if ($stmt->execute()) {
        // Log the action
        $user_id = $_SESSION['userID'];
        $action_type = 'leave_status_update';
        $details = "Leave application ID: {$leave_apply_id} status changed to {$leave_status}.";

        $logQuery = "INSERT INTO user_logs (user_id, action_type, inquiry_id, details) VALUES (?, ?, ?, ?)";
        $logStmt = $conn->prepare($logQuery);

        if ($logStmt) {
            $logStmt->bind_param("isis", $user_id, $action_type, $leave_apply_id, $details);
            $logStmt->execute();
            $logStmt->close();
        } else {
            error_log("Failed to prepare user log statement: " . $conn->error);
        }

        echo "success";
    } else {
        echo "error";
    }

    $stmt->close();
    $conn->close();
}
?>