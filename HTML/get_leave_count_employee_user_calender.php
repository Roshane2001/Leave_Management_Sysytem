<?php
session_start();
include("include/db.php");

if(!$_SESSION['userID']){
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id_login = $_SESSION['userID'];
$year = intval($_GET['year']);
$month = intval($_GET['month']);

// Format month with leading zero
$month = str_pad($month, 2, "0", STR_PAD_LEFT);

// ✅ Select approved leaves for that month
$query = "
    SELECT start_date, end_date, reason
    FROM leave_form
    WHERE user_id = '$user_id_login'
      AND leave_status = 2
      AND (
          (YEAR(start_date) = '$year' AND MONTH(start_date) = '$month')
          OR
          (YEAR(end_date) = '$year' AND MONTH(end_date) = '$month')
      )
";

$result = mysqli_query($conn, $query);

$counts = [];

while ($row = mysqli_fetch_assoc($result)) {
    $start = new DateTime($row['start_date']);
    $end = new DateTime($row['end_date']);

    // Loop through each day of the leave
    while ($start <= $end) {
        $dateStr = $start->format("Y-m-d");

        // Count per date
        if (!isset($counts[$dateStr])) {
            $counts[$dateStr] = 0;
        }
        $counts[$dateStr]++;

        $start->modify("+1 day");
    }
}

echo json_encode(['success' => true, 'counts' => $counts]);
?>