<?php
include("include/db.php");

// Receive correct POST variables
$searchLeaveID = $_POST['leave_id'] ?? '';  // Leave ID input
$searchStart   = $_POST['startdate'] ?? '';
$searchEnd     = $_POST['enddate'] ?? '';
$searchUserID  = $_POST['userid'] ?? '';    // User ID input
$searchName    = $_POST['name'] ?? '';
$searchRole    = $_POST['role'] ?? '';      // Leave type
$searchDepId   = $_POST['dep_id'] ?? '';

// Base query for PROCESSING leaves
$query = "SELECT lf.leave_apply_id, lf.user_id, u.f_name, u.email, lt.leave_name, 
                 lf.reason, lf.start_date, lf.end_date, lf.files
          FROM leave_form AS lf
          JOIN users AS u ON lf.user_id = u.user_id
          JOIN leave_type AS lt ON lf.leave_id = lt.leave_id
          WHERE lf.leave_status = 1";

// Apply filters
if (!empty($searchLeaveID)) {
    $query .= " AND lf.leave_apply_id LIKE '%" . mysqli_real_escape_string($conn, $searchLeaveID) . "%'";
}
if (!empty($searchUserID)) {
    $query .= " AND lf.user_id LIKE '%" . mysqli_real_escape_string($conn, $searchUserID) . "%'";
}
if (!empty($searchStart)) {
    $query .= " AND lf.start_date >= '" . mysqli_real_escape_string($conn, $searchStart) . "'";
}
if (!empty($searchEnd)) {
    $query .= " AND lf.end_date <= '" . mysqli_real_escape_string($conn, $searchEnd) . "'";
}
if (!empty($searchName)) {
    $query .= " AND u.f_name LIKE '%" . mysqli_real_escape_string($conn, $searchName) . "%'";
}
if (!empty($searchRole)) {
    $query .= " AND lt.leave_id = '" . mysqli_real_escape_string($conn, $searchRole) . "'";
}
if (!empty($searchDepId)) {
    $query .= " AND lf.dep_id = '" . mysqli_real_escape_string($conn, $searchDepId) . "'";
}

$query .= " ORDER BY lf.leave_apply_id DESC";

// ✅ Execute query
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

// ✅ Generate table rows
$output = '';
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $output .= '
            <tr>
                <td>' . htmlspecialchars($row['leave_apply_id']) . '</td>
                <td>' . htmlspecialchars($row['f_name']) . ' (' . htmlspecialchars($row['user_id']) . ')</td>
                <td>' . htmlspecialchars($row['leave_name']) . '</td>
                <td>' . htmlspecialchars($row['reason']);

        // Show file link
        if (!empty($row['files'])) {
            $output .= '<br><a href="' . htmlspecialchars($row['files']) . '" target="_blank">View</a>';
        }

        $output .= '</td>
                <td>' . htmlspecialchars($row['start_date']) . '</td>
                <td>' . htmlspecialchars($row['end_date']) . '</td>
                <td><span class="badge bg-label-warning">Processing</span></td>
            </tr>';
    }
} else {
    $output = '<tr><td colspan="7" class="text-center">No results found</td></tr>';
}

echo $output;
?>