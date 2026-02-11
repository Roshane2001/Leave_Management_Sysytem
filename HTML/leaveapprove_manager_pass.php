<?php
include("include/db.php");

if (isset($_POST['leave_apply_id']) && isset($_POST['leave_status'])) {
    $leave_apply_id = $_POST['leave_apply_id'];
    $leave_status = $_POST['leave_status'];

    // Get leave details
    $query = "SELECT user_id, leave_id, DATEDIFF(end_date, start_date) + 1 AS leave_days
              FROM leave_form WHERE leave_apply_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $leave_apply_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $leave = $result->fetch_assoc();

    // Update leave status
    $update_query = "UPDATE leave_form SET leave_status = ? WHERE leave_apply_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("ii", $leave_status, $leave_apply_id);
    $stmt->execute();

    // ✅ If approved (2), reduce leave count
    if ($leave_status == 2 && $leave) {
        $user_id = $leave['user_id'];
        $leave_id = $leave['leave_id'];
        $days = $leave['leave_days'];
        $year = date("Y");

        $update_days = "UPDATE leave_count 
                        SET days = days - ? 
                        WHERE user_id = ? AND leave_id = ? AND year = ?";
        $stmt2 = $conn->prepare($update_days);
        $stmt2->bind_param("iiii", $days, $user_id, $leave_id, $year);
        $stmt2->execute();
    }

    echo "success";
}
?>