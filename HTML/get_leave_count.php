<?php
// get_leave_count.php
session_start();
include("include/db.php");

if (!isset($_GET['year']) || !isset($_GET['month'])) {
    echo json_encode(["success" => false, "message" => "Missing params"]);
    exit;
}

$year = intval($_GET['year']);
$month = intval($_GET['month']); // 1–12

$startDate = "$year-" . str_pad($month, 2, "0", STR_PAD_LEFT) . "-01";
$endDate = date("Y-m-t", strtotime($startDate));

// Get all approved leaves overlapping this month
$sql = "
    SELECT start_date, end_date
    FROM leave_form
    WHERE leave_status = '2'
      AND (
          (start_date BETWEEN '$startDate' AND '$endDate') OR
          (end_date BETWEEN '$startDate' AND '$endDate') OR
          ('$startDate' BETWEEN start_date AND end_date)
      )
";

$result = mysqli_query($conn, $sql);
$counts = [];

// Count each day
while ($row = mysqli_fetch_assoc($result)) {
    $leaveStart = new DateTime($row['start_date']);
    $leaveEnd = new DateTime($row['end_date']);

    // clamp to month
    $periodStart = max(new DateTime($startDate), $leaveStart);
    $periodEnd = min(new DateTime($endDate), $leaveEnd);

    for ($d = clone $periodStart; $d <= $periodEnd; $d->modify('+1 day')) {
        $day = $d->format('Y-m-d');
        if (!isset($counts[$day])) $counts[$day] = 0;
        $counts[$day]++;
    }
}

echo json_encode(["success" => true, "counts" => $counts]);