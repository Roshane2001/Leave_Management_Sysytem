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
$emp_status = $_POST['emp_status'];

$register_year = date("Y", strtotime($registerdate));

try {
    // Insert into users table
    $insert_user = "INSERT INTO users (f_name, l_name, email, phone_number, address, role_id, password, dep_id, register_date, emp_no, emp_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $insertStmt = $conn->prepare($insert_user);
    if (!$insertStmt) {
        throw new Exception("Database prepare error (users): " . $conn->error);
    }

    // Bind parameters
    $insertStmt->bind_param("sssssisissi", $f_name, $l_name, $email, $phone_number, $address, $role, $password, $dep, $registerdate, $emp_no, $emp_status);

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
            //log error if logging fails, but don't stop the main process
            error_log("Failed to prepare user log statement: " . $conn->error);
        }

        // Initialize Leave Quota for the new user based on registration date
        $refTime = strtotime($registerdate);
        $regMonth = (int)date('n', $refTime);
        $regYear = (int)date('Y', $refTime);

        // Fetch all active leave types
        $ltQuery = "SELECT * FROM leave_type WHERE leave_type_status = 1";
        $ltResult = $conn->query($ltQuery);

        if ($ltResult && $ltResult->num_rows > 0) {
            $insertQuota = "INSERT INTO leave_count (user_id, leave_id, days, year) VALUES (?, ?, ?, ?)";
            $qStmt = $conn->prepare($insertQuota);

            while ($row = $ltResult->fetch_assoc()) {
                // If user is on probation (0), only add "Full Amount" (non pro-rated) leaves
                if ((int)$emp_status === 0 && (int)$row['is_pro_rated'] === 1) {
                    continue;
                }

                $allocated_days = (float)$row['days'];

                // If pro-rated, determine which quarter value to use
                if ((int)$row['is_pro_rated'] === 1) {
                    if ($regMonth <= 3) $qVal = $row['q1_days'];
                    elseif ($regMonth <= 6) $qVal = $row['q2_days'];
                    elseif ($regMonth <= 9) $qVal = $row['q3_days'];
                    else $qVal = $row['q4_days'];

                    // Use the specific quarter value if it exists in the database
                    if ($qVal !== null) {
                        $allocated_days = (float)$qVal;
                    } else {
                        // Fallback calculation if custom quarter values are NULL
                        $multiplier = ($regMonth <= 3) ? 1.0 : (($regMonth <= 6) ? 0.75 : (($regMonth <= 9) ? 0.50 : 0.25));
                        $allocated_days = round(($allocated_days * $multiplier) * 2) / 2;
                    }
                }

                $qStmt->bind_param("iidi", $new_user_id, $row['leave_id'], $allocated_days, $regYear);
                $qStmt->execute();
            }
            $qStmt->close();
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