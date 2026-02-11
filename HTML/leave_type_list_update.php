<?php
session_start();
include("include/db.php");

if (!isset($_SESSION['userID'])) {
    echo "no";
    exit;
}

//if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $leave_id = $_POST['leaveid'];
    //$leavename = $_POST['leavename'];
    $description = $_POST['description'];
    $days = $_POST['days'];



    
    $query = "UPDATE leave_type SET description='$description', days='$days' WHERE leave_id='$leave_id'";
    if(mysqli_query($conn, $query)) {
        
        // Log the action
        $user_id = $_SESSION['userID'];
        $action_type = 'leave_type_update';
        $details = "Leave type ID: {$leave_id} updated. Description: {$description}, Days: {$days}";

        $logQuery = "INSERT INTO user_logs (user_id, action_type, inquiry_id, details) VALUES (?, ?, ?, ?)";
        $logStmt = $conn->prepare($logQuery);

        if ($logStmt) {
            $logStmt->bind_param("isis", $user_id, $action_type, $leave_id, $details);
            $logStmt->execute();
            $logStmt->close();
        }

        echo "yes";
        
    } else {
        
        echo "no";
    }
//}
?>