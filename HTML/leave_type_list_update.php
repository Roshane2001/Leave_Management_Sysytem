<?php
session_start();
include("include/db.php");

if (!isset($_SESSION['userID'])) {
    echo "no";
    exit;
}

// Check if data is actually posted to avoid "Undefined array key" warnings
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "no";
    exit;
}

    $leave_id = isset($_POST['leaveid']) ? (int)$_POST['leaveid'] : 0;
    $leavename = $_POST['leave_name'] ?? '';
    $description = $_POST['description'] ?? '';
    $days = isset($_POST['days']) ? (float)$_POST['days'] : 0.0;
    $is_pro_rated = isset($_POST['is_pro_rated']) ? (int)$_POST['is_pro_rated'] : 0;

    // Quarter based days (New columns added to support custom pro-rating)
    $q1_days = isset($_POST['q1_days']) && $_POST['q1_days'] !== '' ? (float)$_POST['q1_days'] : null;
    $q2_days = isset($_POST['q2_days']) && $_POST['q2_days'] !== '' ? (float)$_POST['q2_days'] : null;
    $q3_days = isset($_POST['q3_days']) && $_POST['q3_days'] !== '' ? (float)$_POST['q3_days'] : null;
    $q4_days = isset($_POST['q4_days']) && $_POST['q4_days'] !== '' ? (float)$_POST['q4_days'] : null;

    $query = "UPDATE leave_type SET leave_name=?, description=?, days=?, is_pro_rated=?, q1_days=?, q2_days=?, q3_days=?, q4_days=? WHERE leave_id=?";
    $stmt = $conn->prepare($query);
    // s = string, d = double (float), i = integer
    $stmt->bind_param("ssdiddddi", $leavename, $description, $days, $is_pro_rated, $q1_days, $q2_days, $q3_days, $q4_days, $leave_id);

    if($stmt->execute()) {
        
        // Log the action
        $user_id = $_SESSION['userID'];
        $action_type = 'leave_type_update';
        $details = "Leave type ID: {$leave_id} updated. Name: {$leavename}, Days: {$days}, Pro-rated: {$is_pro_rated}, Q1: {$q1_days}, Q2: {$q2_days}, Q3: {$q3_days}, Q4: {$q4_days}";

        $logQuery = "INSERT INTO user_logs (user_id, action_type, inquiry_id, details) VALUES (?, ?, ?, ?)";
        $logStmt = $conn->prepare($logQuery);

        if ($logStmt) {
            $logStmt->bind_param("isis", $user_id, $action_type, $leave_id, $details);
            $logStmt->execute();
            $logStmt->close();
        }

        $stmt->close();
        echo "yes";
        
    } else {
        
        echo "no";
    }
//}
?>