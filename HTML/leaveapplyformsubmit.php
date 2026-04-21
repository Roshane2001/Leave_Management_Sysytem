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
// If end_date is not provided (for short/half day), set to null for DB.
if (isset($_POST['end_date']) && !empty($_POST['end_date'])) {
    $end_date = $_POST['end_date'];
} else {
    $end_date = null;
}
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

// Fetch leave name to check for "Half" or "Short"
$query_name = "SELECT leave_name FROM leave_type WHERE leave_id = ?";
$stmt_name = $conn->prepare($query_name);
$stmt_name->bind_param("i", $leave_id);
$stmt_name->execute();
$res_name = $stmt_name->get_result();
$leave_name = "";
if ($row_name = $res_name->fetch_assoc()) {
    $leave_name = $row_name['leave_name'];
}
$stmt_name->close();

//calculate the days
$calc_end_date = $end_date ?? $start_date;

$start_dt = new DateTime($start_date);
$end_dt = new DateTime($calc_end_date);
$end_dt->modify('+1 day'); // Interval is exclusive of end date
$period = new DatePeriod($start_dt, new DateInterval('P1D'), $end_dt);
$days_requested = 0;
foreach ($period as $dt) {
    if ($dt->format('N') != 7) { // 7 = Sunday. If not Sunday, count the day.
        $days_requested++;
    }
}

$check_leave_id = $leave_id;
$bypass_balance_check = false;

if (stripos($leave_name, 'Half') !== false) {
    $days_requested = 0.5;
    // Half Day deducts from Annual Leave usually, so check Annual Leave balance
    $annual_query = "SELECT leave_id FROM leave_type WHERE leave_name LIKE '%Annual%' LIMIT 1";
    $annual_res = mysqli_query($conn, $annual_query);
    if ($annual_row = mysqli_fetch_assoc($annual_res)) {
        $check_leave_id = $annual_row['leave_id'];
    }
} elseif (stripos($leave_name, 'Short') !== false) {
    $days_requested = 0;
    $bypass_balance_check = true;
}

// check available leave days
$available_days = 0;
if (!$bypass_balance_check) {
    $query = "SELECT days FROM leave_count WHERE user_id=? AND leave_id=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $user_id, $check_leave_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $available_days = $row['days'];
    } else {
        echo "no_balance";
        exit;
    }
} else {
    $available_days = 999;
}

if ($days_requested <= $available_days) {
        $leave_apply_date = date("Y-m-d");
        // insert leave request
        $insert = "INSERT INTO leave_form (user_id, leave_id, reason, start_date, end_date, files, dep_id, leave_apply_date) 
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt2 = $conn->prepare($insert);
        $stmt2->bind_param("iissssis", $user_id, $leave_id, $reason, $start_date, $end_date, $filePath, $dep_id, $leave_apply_date);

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