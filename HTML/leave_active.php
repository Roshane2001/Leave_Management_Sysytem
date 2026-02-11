<?php
session_start();
include("include/db.php");

if (!isset($_SESSION['userID'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['leave_id'], $_GET['leave_type_status'])) {
    $leave_id = intval($_GET['leave_id']);
    $status = intval($_GET['leave_type_status']);

    $query = "UPDATE leave_type SET leave_type_status='$status' WHERE leave_id='$leave_id'";
    if (mysqli_query($conn, $query)) {
        // Log the action
        $user_id = $_SESSION['userID'];
        $action_type = 'leave_type_status_update';
        $status_text = ($status == 1) ? 'Active' : 'Inactive';
        $details = "Leave type ID: {$leave_id} status changed to {$status_text}.";

        $logQuery = "INSERT INTO user_logs (user_id, action_type, inquiry_id, details) VALUES (?, ?, ?, ?)";
        $logStmt = $conn->prepare($logQuery);

        if ($logStmt) {
            $logStmt->bind_param("isis", $user_id, $action_type, $leave_id, $details);
            $logStmt->execute();
            $logStmt->close();
        }

        header("Location: leave_type_list.php?msg=success");
        exit;
    } else {
        header("Location: leave_type_list.php?msg=error");
        exit;
    }
} else {
    header("Location: leave_type_list.php?msg=invalid");
    exit;
}
?>