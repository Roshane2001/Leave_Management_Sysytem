<?php
session_start();
include("include/db.php");

if (!isset($_SESSION['userID'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $admin_user_id = $_SESSION['userID'];
    $emp_no = $_POST['empno'];
    $start_date = $_POST['startdate'];
    $end_date = $_POST['enddate'];

    // Find the user_id for the given emp_no
    $user_id_for_warning = null;
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE emp_no = ?");
    if ($stmt) {
        $stmt->bind_param("s", $emp_no);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $user_id_for_warning = $row['user_id'];
        }
        $stmt->close();
    }

    if ($user_id_for_warning) {
        // Log the action
        $action_type = 'leave_warning_generate';
        $details = "Leave warning generated for employee #{$emp_no} for period {$start_date} to {$end_date}.";

        $logQuery = "INSERT INTO user_logs (user_id, action_type, inquiry_id, details) VALUES (?, ?, ?, ?)";
        $logStmt = $conn->prepare($logQuery);

        if ($logStmt) {
            $logStmt->bind_param("isis", $admin_user_id, $action_type, $user_id_for_warning, $details);
            $logStmt->execute();
            $logStmt->close();
            echo json_encode(["status" => "success"]);
        } else {
            error_log("Failed to prepare user log statement for leave_warning_generate: " . $conn->error);
            echo json_encode(["status" => "error", "message" => "Failed to create log entry."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Employee with EMP No '{$emp_no}' not found."]);
    }
}
?>