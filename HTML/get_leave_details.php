<?php
session_start();
header('Content-Type: application/json');
include("include/db.php");

if (!isset($_GET['date'])) {
    echo json_encode(['success' => false, 'message' => 'No date provided']);
    exit;
}

$date = $_GET['date'];

// Query approved leaves for that date
$sql = "
    SELECT lf.leave_apply_id, u.f_name, u.l_name, lf.reason
    FROM leave_form lf
    JOIN users u ON lf.user_id = u.user_id
    WHERE lf.leave_status = '2'
      AND ? BETWEEN lf.start_date AND lf.end_date
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $date);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$details = [];
while ($row = mysqli_fetch_assoc($result)) {
    $details[] = [
        'user' => trim($row['f_name'] . ' ' . $row['l_name']),
        'reason' => $row['reason']
    ];
}

echo count($details) > 0
    ? json_encode(['success' => true, 'count' => count($details), 'details' => $details])
    : json_encode(['success' => false, 'count' => 0, 'message' => 'No approved leaves']); ?>