<?php
session_start();
include("include/db.php");

if (isset($_POST['leave_apply_id']) && isset($_POST['leave_status'])) {
    $leave_apply_id = $_POST['leave_apply_id'];
    $leave_status = $_POST['leave_status'];

    // Get leave details including leave_name
    $query = "SELECT lf.user_id, lf.leave_id, lf.start_date, lf.end_date, lt.leave_name
              FROM leave_form lf
              JOIN leave_type lt ON lf.leave_id = lt.leave_id
              WHERE lf.leave_apply_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $leave_apply_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $leave = $result->fetch_assoc();
    $stmt->close();

    if ($leave) {
        // Update leave status
        $update_query = "UPDATE leave_form SET leave_status = ? WHERE leave_apply_id = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("ii", $leave_status, $leave_apply_id);
        
        if ($stmt->execute()) {
            $stmt->close();

            // ✅ If approved (2), handle leave counts
            if ($leave_status == 2) {
                $user_id = $leave['user_id'];
                $leave_name = $leave['leave_name'];
                $year = date("Y");
                
                // Calculate duration in days
                $start = new DateTime($leave['start_date']);
                $end = new DateTime($leave['end_date']);
                
                $end_calc = clone $end;
                $end_calc->modify('+1 day'); // Interval is exclusive of end date
                $period = new DatePeriod($start, new DateInterval('P1D'), $end_calc);
                $days = 0;
                foreach ($period as $dt) {
                    if ($dt->format('N') != 7) { // 7 = Sunday
                        $days++;
                    }
                }

                if (stripos($leave_name, 'Annual') !== false || stripos($leave_name, 'Casual') !== false) {
                    // Reduce count for this specific leave type
                    $update_days = "UPDATE leave_count 
                                    SET days = days - ? 
                                    WHERE user_id = ? AND leave_id = ? AND year = ?";
                    $stmt2 = $conn->prepare($update_days);
                    $stmt2->bind_param("diii", $days, $user_id, $leave['leave_id'], $year);
                    $stmt2->execute();
                    $stmt2->close();
                } 
                elseif (stripos($leave_name, 'Half') !== false) {
                    // Reduce Annual Leave count by 0.5
                    $annual_query = "SELECT leave_id FROM leave_type WHERE leave_name LIKE '%Annual%' LIMIT 1";
                    $annual_res = mysqli_query($conn, $annual_query);
                    if ($annual_row = mysqli_fetch_assoc($annual_res)) {
                        $annual_leave_id = $annual_row['leave_id'];
                        $deduction = 0.5;

                        $update_annual = "UPDATE leave_count 
                                          SET days = days - ? 
                                          WHERE user_id = ? AND leave_id = ? AND year = ?";
                        $stmt3 = $conn->prepare($update_annual);
                        $stmt3->bind_param("diii", $deduction, $user_id, $annual_leave_id, $year);
                        $stmt3->execute();
                        $stmt3->close();
                    }
                }
                elseif (stripos($leave_name, 'Short') !== false) {
                    // Short leave check
                    $month = $start->format('m');
                    $short_leave_id = $leave['leave_id'];
                    
                    $count_query = "SELECT COUNT(*) as total_short 
                                    FROM leave_form 
                                    WHERE user_id = ? 
                                    AND leave_id = ? 
                                    AND leave_status = 2 
                                    AND MONTH(start_date) = ? 
                                    AND YEAR(start_date) = ?";
                    $stmt4 = $conn->prepare($count_query);
                    $stmt4->bind_param("iiis", $user_id, $short_leave_id, $month, $year);
                    $stmt4->execute();
                    $res4 = $stmt4->get_result();
                    $row4 = $res4->fetch_assoc();
                    $total_short = $row4['total_short'];
                    $stmt4->close();
                }
            }
            
            // Log the action
            if (isset($_SESSION['userID'])) {
                $manager_id = $_SESSION['userID'];
                $action_type = 'leave_manager_process';
                $details = "Leave ID {$leave_apply_id} status updated to {$leave_status}.";
                $logQuery = "INSERT INTO user_logs (user_id, action_type, inquiry_id, details) VALUES (?, ?, ?, ?)";
                $logStmt = $conn->prepare($logQuery);
                if ($logStmt) {
                    $logStmt->bind_param("isis", $manager_id, $action_type, $leave_apply_id, $details);
                    $logStmt->execute();
                    $logStmt->close();
                }
            }

            echo "success";
        } else {
            echo "Error updating record: " . $stmt->error;
        }
    } else {
        echo "Leave not found";
    }
}
?>