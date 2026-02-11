<?php
session_start();
include("include/db.php");

if (!isset($_SESSION['userID'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit;
}

if (!isset($_GET['year']) || !isset($_GET['month']) || !isset($_GET['dep_id'])) {
    echo json_encode(["success" => false, "message" => "Missing params"]);
    exit;
}

$year = intval($_GET['year']);
$month = intval($_GET['month']);
$dep_id = intval($_GET['dep_id']);

$startDate = "$year-" . str_pad($month, 2, "0", STR_PAD_LEFT) . "-01";
$endDate = date("Y-m-t", strtotime($startDate));

// Get all approved leaves for the specific department overlapping this month
$sql = "
    SELECT lf.start_date, lf.end_date
    FROM leave_form lf
    JOIN users u ON lf.user_id = u.user_id
    WHERE lf.leave_status = '2'
      AND u.dep_id = ?
      AND (
          (lf.start_date BETWEEN ? AND ?) OR
          (lf.end_date BETWEEN ? AND ?) OR
          (? BETWEEN lf.start_date AND lf.end_date)
      )
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    error_log("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    echo json_encode(["success" => false, "message" => "Database error"]);
    exit;
}

$stmt->bind_param("isssss", $dep_id, $startDate, $endDate, $startDate, $endDate, $startDate);
$stmt->execute();
$result = $stmt->get_result();

$counts = [];

// Count each day
while ($row = $result->fetch_assoc()) {
    $leaveStart = new DateTime($row['start_date']);
    $leaveEnd = new DateTime($row['end_date']);

    $periodStart = max(new DateTime($startDate), $leaveStart);
    $periodEnd = min(new DateTime($endDate), $leaveEnd);

    for ($d = clone $periodStart; $d <= $periodEnd; $d->modify('+1 day')) {
        $day = $d->format('Y-m-d');
        if (!isset($counts[$day])) $counts[$day] = 0;
        $counts[$day]++;
    }
}
$stmt->close();

echo json_encode(["success" => true, "counts" => $counts]);
?>