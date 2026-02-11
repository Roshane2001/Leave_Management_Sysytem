<?php
include("include/db.php");

// Get the current year
$year = date("Y");

//Get users
$usersQuery = "SELECT user_id FROM users WHERE status = '1'";
$usersResult = mysqli_query($conn, $usersQuery);

//Get active leave types
$leaveTypesQuery = "SELECT leave_id, days FROM leave_type WHERE leave_type_status = 1";
$leaveTypesResult = mysqli_query($conn, $leaveTypesQuery);

$leaveTypes = [];
while ($row = mysqli_fetch_assoc($leaveTypesResult)) {
    $leaveTypes[] = $row;
}

//Insert leave counts for each user 
while ($user = mysqli_fetch_assoc($usersResult)) {
    $userId = $user['user_id'];

    foreach ($leaveTypes as $leaveType) {
        $leaveId = $leaveType['leave_id'];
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