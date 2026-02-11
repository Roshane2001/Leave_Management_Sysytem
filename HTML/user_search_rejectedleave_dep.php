<?php
include("include/db.php");

// 🔹 Collect inputs safely
$searchLeaveId = $_POST['leave_id'] ?? '';
$searchStart   = $_POST['startdate'] ?? '';
$searchEnd     = $_POST['enddate'] ?? '';
$searchUserId  = $_POST['userid'] ?? '';
$searchName    = $_POST['name'] ?? '';
$searchRole    = $_POST['role'] ?? '';
$searchDepId   = $_POST['dep_id'] ?? '';

// 🔹 Base query for REJECTED leaves
$query = "SELECT lf.leave_apply_id, lf.user_id, u.f_name, u.email, lt.leave_name, 
                 lf.reason, lf.start_date, lf.end_date, lf.files
          FROM leave_form AS lf
          JOIN users AS u ON lf.user_id = u.user_id
          JOIN leave_type AS lt ON lf.leave_id = lt.leave_id
          WHERE lf.leave_status = 3";

// 🔹 Apply filters properly
if (!empty($searchDepId)) {
    $query .= " AND lf.dep_id = '" . mysqli_real_escape_string($conn, $searchDepId) . "'";
}
if (!empty($searchLeaveId)) {
    $query .= " AND lf.leave_apply_id LIKE '%" . mysqli_real_escape_string($conn, $searchLeaveId) . "%'";
}
if (!empty($searchStart)) {
    $query .= " AND lf.start_date >= '" . mysqli_real_escape_string($conn, $searchStart) . "'";
}
if (!empty($searchEnd)) {
    $query .= " AND lf.end_date <= '" . mysqli_real_escape_string($conn, $searchEnd) . "'";
}
if (!empty($searchUserId)) {
    $query .= " AND lf.user_id LIKE '%" . mysqli_real_escape_string($conn, $searchUserId) . "%'";
}
if (!empty($searchName)) {
    $query .= " AND u.f_name LIKE '%" . mysqli_real_escape_string($conn, $searchName) . "%'";
}
if (!empty($searchRole)) {
    $query .= " AND lt.leave_id = '" . mysqli_real_escape_string($conn, $searchRole) . "'";
}

$query .= " ORDER BY lf.leave_apply_id DESC";

// 🔹 Run query
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

// 🔹 Output table rows
$output = '';
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $output .= '
        <tr>
            <td>' . htmlspecialchars($row['leave_apply_id']) . '</td>
            <td>' . htmlspecialchars($row['f_name']) . ' (' . htmlspecialchars($row['user_id']) . ')</td>
            <td>' . htmlspecialchars($row['leave_name']) . '</td>
            <td>' . htmlspecialchars($row['reason']);

        // If file attached, show link
        if (!empty($row['files'])) {
            $output .= '<br><a href="' . htmlspecialchars($row['files']) . '" target="_blank">View</a>';
        }

        $output .= '</td>
            <td>' . htmlspecialchars($row['start_date']) . '</td>
            <td>' . htmlspecialchars($row['end_date']) . '</td>
            <td><span class="badge bg-label-danger">Rejected</span></td>
        </tr>';
    }
} else {
    $output = '<tr><td colspan="7" class="text-center">No results found</td></tr>';
}

echo $output;
?>