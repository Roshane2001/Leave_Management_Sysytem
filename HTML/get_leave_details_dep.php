<?php
session_start();
header('Content-Type: application/json');
include("include/db.php");

if (!isset($_SESSION['userID'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if (!isset($_GET['date']) || !isset($_GET['dep_id'])) {
    echo json_encode(['success' => false, 'message' => 'No date or department provided']);
    exit;
}

$date = $_GET['date'];
$dep_id = intval($_GET['dep_id']);

// Query approved leaves for that date for the specific department
$sql = "
    SELECT lf.leave_apply_id, u.f_name, u.l_name, lf.reason
    FROM leave_form lf
    JOIN users u ON lf.user_id = u.user_id
    WHERE lf.leave_status = '2'
      AND u.dep_id = ?
      AND ? BETWEEN lf.start_date AND lf.end_date
";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    error_log("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit;
}

mysqli_stmt_bind_param($stmt, 'is', $dep_id, $date);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$details = [];
while ($row = mysqli_fetch_assoc($result)) {
    $details[] = [
        'user' => trim($row['f_name'] . ' ' . $row['l_name']),
        'reason' => $row['reason']
    ];
}
mysqli_stmt_close($stmt);

echo count($details) > 0
    ? json_encode(['success' => true, 'count' => count($details), 'details' => $details])
    : json_encode(['success' => false, 'count' => 0, 'message' => 'No approved leaves']);
?>