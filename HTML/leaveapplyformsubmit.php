<?php
session_start();
include("include/db.php");

if (!isset($_SESSION['userID'])) {
    echo "error";
    exit;
}

$user_id    = $_SESSION['userID'];

// Get user's department ID
$dep_id = null;
$dep_query = "SELECT dep_id FROM users WHERE user_id = ? LIMIT 1";
$dep_stmt = $conn->prepare($dep_query);
if ($dep_stmt) {
    $dep_stmt->bind_param("i", $user_id);
    $dep_stmt->execute();
    $dep_result = $dep_stmt->get_result();
    if ($dep_row = $dep_result->fetch_assoc()) {
        $dep_id = $dep_row['dep_id'];
    }
    $dep_stmt->close();
}

// If dep_id is not found, we can't proceed.
if ($dep_id === null) {
    echo "error";
    exit;
}
$reason     = $_POST['reason'];
$start_date = $_POST['start_date'];
$end_date   = $_POST['end_date'];
$leave_id   = $_POST['leave_type'];
$filePath   = "";

// Handle file upload (optional)
if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $fileName = time() . "_" . basename($_FILES['file']['name']);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFile)) {
        $filePath = $targetFile; // Save path in DB
    }
}

//calculate the days
$days_requested = (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24) + 1;

// check available leave days
$query = "SELECT days FROM leave_count WHERE user_id=? AND leave_id=?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $user_id, $leave_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $available_days = $row['days'];

    if ($days_requested <= $available_days) {
        // insert leave request
        $insert = "INSERT INTO leave_form (user_id, leave_id, reason, start_date, end_date, files, dep_id) 
                   VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt2 = $conn->prepare($insert);
        $stmt2->bind_param("iissssi", $user_id, $leave_id, $reason, $start_date, $end_date, $filePath, $dep_id);

        if ($stmt2->execute()) {
            $new_leave_id = $conn->insert_id;
            $stmt2->close();

            // Log the action
            $action_type = 'leave_apply';
            $details = "New leave application submitted - ID: {$new_leave_id}, Leave Type ID: {$leave_id}, From: {$start_date} to {$end_date}";

            $logQuery = "INSERT INTO user_logs (user_id, action_type, inquiry_id, details) VALUES (?, ?, ?, ?)";
            $logStmt = $conn->prepare($logQuery);

            if ($logStmt) {
                $logStmt->bind_param("isis", $user_id, $action_type, $new_leave_id, $details);
                $logStmt->execute();
                $logStmt->close();
            }

            // update leave balance
            //$update = "UPDATE leave_count SET days = days - ? WHERE user_id=? AND leave_id=?";
            //$stmt3 = $conn->prepare($update);
            //$stmt3->bind_param("iii", $days_requested, $user_id, $leave_id);
            //$stmt3->execute();

            echo "yes";
        } else {
            echo "error";
        }
    } else {
        echo "no_balance"; // Not enough leave days
    }
} else {
    echo "no_balance"; // No record found in leave_count
}