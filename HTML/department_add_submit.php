<?php
session_start();
include("include/db.php");

if (!isset($_SESSION['userID'])) {
    echo "no";
    exit;
}

    $dep_name = $_POST['dep_name'];
    $dep_extension = $_POST['dep_extension'];
    $dep_email = $_POST['dep_email'];
    $dep_number = $_POST['dep_number'];
    

    $query = "INSERT INTO department(dep_name, dep_extension, dep_email, dep_number) VALUES (?, ?, ?, ?)";
    
    $insertStmt = $conn->prepare($query);
    $insertStmt->bind_param("ssss", $dep_name, $dep_extension, $dep_email, $dep_number);
    
    if($insertStmt->execute()){
        $new_dep_id = $conn->insert_id;
        $insertStmt->close();

        // Log the action
        $user_id = $_SESSION['userID'];
        $action_type = 'department_add';
        $details = "New department added - ID: {$new_dep_id}, Name: {$dep_name}";

        $logQuery = "INSERT INTO user_logs (user_id, action_type, inquiry_id, details) VALUES (?, ?, ?, ?)";
        $logStmt = $conn->prepare($logQuery);

        if ($logStmt) {
            $logStmt->bind_param("isis", $user_id, $action_type, $new_dep_id, $details);
            $logStmt->execute();
            $logStmt->close();
        }

        echo "yes";
    }
    else 
    {
        echo "no";
    }
?>