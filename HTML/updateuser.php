<?php
include("include/db.php");

if (isset($_POST['edit_id'], $_POST['f_name'], $_POST['email'], $_POST['phone_number'], $_POST['address'], $_POST['emp_no'])) {
    $edit_id = (int) $_POST['edit_id'];
    $firstName = trim($_POST['f_name']);
    $email = trim($_POST['email']);
    $phoneNumber = trim($_POST['phone_number']);
    $address = trim($_POST['address']);
    $emp_no = trim($_POST['emp_no']);
    $password = trim($_POST['password']); // New password (may be empty)
    $emp_status = isset($_POST['emp_status']) ? (int)$_POST['emp_status'] : 0;

    // Check if user exists and get current status and registration date
    $stmt = $conn->prepare("SELECT status, emp_status, register_date FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $statusCheck = $result->fetch_assoc();
    $stmt->close();

    if (!$statusCheck) {
        echo "no"; // User not found
        exit;
    }

    if ($statusCheck['status'] == 0) {
        echo "inactive"; // Block inactive users
        exit;
    }

    $old_emp_status = (int)$statusCheck['emp_status'];
    $register_date = $statusCheck['register_date'];

    //Update user details
    if ($password !== "") {
        // Update password directly (NO HASHING)
        $stmt = $conn->prepare("
            UPDATE users 
            SET f_name = ?, email = ?, phone_number = ?, address = ?, emp_no = ?, password = ?, emp_status = ?
            WHERE user_id = ?
        ");
        $stmt->bind_param("ssssssii", $firstName, $email, $phoneNumber, $address, $emp_no, $password, $emp_status, $edit_id);
    } else {
        // Update without changing password
        $stmt = $conn->prepare("
            UPDATE users 
            SET f_name = ?, email = ?, phone_number = ?, address = ?, emp_no = ?, emp_status = ?
            WHERE user_id = ?
        ");
        $stmt->bind_param("sssssii", $firstName, $email, $phoneNumber, $address, $emp_no, $emp_status, $edit_id);
    }

    if ($stmt->execute()) {
        // Handle leave quota if status changed from Probation (0) to Permanent (1)
        if ($old_emp_status === 0 && $emp_status === 1) {
            $refTime = strtotime($register_date);
            $regMonth = (int)date('n', $refTime);
            $regYear = (int)date('Y', $refTime);
            $currentYear = (int)date('Y');

            // Fetch all active pro-rated leave types
            $ltQuery = "SELECT * FROM leave_type WHERE leave_type_status = 1 AND is_pro_rated = 1";
            $ltResult = $conn->query($ltQuery);

            if ($ltResult && $ltResult->num_rows > 0) {
                while ($row = $ltResult->fetch_assoc()) {
                    $leave_id = $row['leave_id'];
                    
                    // Check if quota already exists for the current year
                    $checkQuota = "SELECT 1 FROM leave_count WHERE user_id = ? AND leave_id = ? AND year = ?";
                    $cqStmt = $conn->prepare($checkQuota);
                    $cqStmt->bind_param("iii", $edit_id, $leave_id, $currentYear);
                    $cqStmt->execute();
                    
                    if ($cqStmt->get_result()->num_rows == 0) {
                        $allocated_days = (float)$row['days'];
                        
                        // Apply pro-rating only if they joined in the current year. 
                        // If they joined in a previous year, they are entitled to the full amount for this year.
                        if ($regYear === $currentYear) {
                            if ($regMonth <= 3) $qVal = $row['q1_days'];
                            elseif ($regMonth <= 6) $qVal = $row['q2_days'];
                            elseif ($regMonth <= 9) $qVal = $row['q3_days'];
                            else $qVal = $row['q4_days'];

                            if ($qVal !== null) {
                                $allocated_days = (float)$qVal;
                            } else {
                                $multiplier = ($regMonth <= 3) ? 1.0 : (($regMonth <= 6) ? 0.75 : (($regMonth <= 9) ? 0.50 : 0.25));
                                $allocated_days = round(($allocated_days * $multiplier) * 2) / 2;
                            }
                        }

                        $insertQuota = "INSERT INTO leave_count (user_id, leave_id, days, year) VALUES (?, ?, ?, ?)";
                        $iqStmt = $conn->prepare($insertQuota);
                        $iqStmt->bind_param("iidi", $edit_id, $leave_id, $allocated_days, $currentYear);
                        $iqStmt->execute();
                        $iqStmt->close();
                    }
                    $cqStmt->close();
                }
            }
        }
        echo "yes";
    } else {
        echo "error"; // SQL error
    }

    $stmt->close();
} else {
    echo "no"; // Missing required fields
}
?>