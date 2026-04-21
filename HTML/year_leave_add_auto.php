<?php
include("include/db.php");

// Basic security: Require a secret key to run the script
// Usage: php year_leave_add_auto.php my_secret_key
// Or via URL: year_leave_add_auto.php?token=my_secret_key
$secret_key = "my_secret_key"; 
$provided_token = $_GET['token'] ?? ($argv[1] ?? '');

if ($provided_token !== $secret_key) {
    die("Access Denied: Invalid Token");
}

// Get the current year
$year = date("Y");

//Get users
$usersQuery = "SELECT user_id, emp_status FROM users WHERE status = '1'";
$usersResult = mysqli_query($conn, $usersQuery);

//Get active leave types
$leaveTypesQuery = "SELECT leave_id, days, is_pro_rated FROM leave_type WHERE leave_type_status = 1";
$leaveTypesResult = mysqli_query($conn, $leaveTypesQuery);

$leaveTypes = [];
while ($row = mysqli_fetch_assoc($leaveTypesResult)) {
    $leaveTypes[] = $row;
}

//Insert leave counts for each user 
while ($user = mysqli_fetch_assoc($usersResult)) {
    $userId = $user['user_id'];
    $emp_status = (int)$user['emp_status'];

    foreach ($leaveTypes as $leaveType) {
        $leaveId = $leaveType['leave_id'];
        $is_pro_rated = (int)$leaveType['is_pro_rated'];

        // If user is on probation (0), only add "Full Amount" (non pro-rated) leaves
        if ($emp_status === 0 && $is_pro_rated === 1) {
            continue;
        }

        $days = $leaveType['days'];

        //Check if record already exists for this user + leave type + year
        $checkQuery = "SELECT * FROM leave_count 
                       WHERE user_id = $userId 
                       AND leave_id = $leaveId 
                       AND year = $year";
        $checkResult = mysqli_query($conn, $checkQuery);

        if (mysqli_num_rows($checkResult) == 0) {
            //Insert new leave count
            $insertQuery = "INSERT INTO leave_count (user_id, leave_id, days, year) 
                            VALUES ($userId, $leaveId, $days, $year)";
            mysqli_query($conn, $insertQuery);
        }
    }
}

echo "Leave counts updated successfully for year $year.";
?>