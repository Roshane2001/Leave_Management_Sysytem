<?php
session_start();
include("include/db.php");

// 1. Security Check: Ensure the user is logged in
if (!isset($_SESSION['userID'])) {
    header("Location: login.php");
    exit;
}

// 2. Input Validation: Check if the ID is provided via GET
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $leave_id = intval($_GET['id']);

    // 3. Data Retrieval: Fetch name for the audit log before deletion
    $fetchQuery = "SELECT leave_name FROM leave_type WHERE leave_id = ?";
    $fetchStmt = $conn->prepare($fetchQuery);
    $fetchStmt->bind_param("i", $leave_id);
    $fetchStmt->execute();
    $result = $fetchStmt->get_result();
    $leave = $result->fetch_assoc();
    $fetchStmt->close();

    if ($leave) {
        $leavename = $leave['leave_name'];

        // 4. Execution: Delete the leave type
        $deleteQuery = "DELETE FROM leave_type WHERE leave_id = ?";
        $deleteStmt = $conn->prepare($deleteQuery);
        $deleteStmt->bind_param("i", $leave_id);

        if ($deleteStmt->execute()) {
            // 5. Audit Logging: Record the action
            $admin_user_id = $_SESSION['userID'];
            $action_type = 'leave_type_delete';
            $details = "Deleted leave type - ID: {$leave_id}, Name: {$leavename}";

            $logQuery = "INSERT INTO user_logs (user_id, action_type, inquiry_id, details) VALUES (?, ?, ?, ?)";
            $logStmt = $conn->prepare($logQuery);

            if ($logStmt) {
                $logStmt->bind_param("isis", $admin_user_id, $action_type, $leave_id, $details);
                $logStmt->execute();
                $logStmt->close();
            }

            $deleteStmt->close();
            // Redirect with success message
            header("Location: leave_type_list.php?status=deleted");
            exit;
        } else {
            // Common failure reason: Foreign Key constraints (referenced in leave_count or leave_form)
            header("Location: leave_type_list.php?status=error");
            exit;
        }
    } else {
        header("Location: leave_type_list.php?status=not_found");
        exit;
    }
} else {
    header("Location: leave_type_list.php?status=invalid");
    exit;
}