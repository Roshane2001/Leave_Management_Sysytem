<?php
include("include/db.php");

$searchUserId = $_POST['user_id'] ?? '';
$searchStart  = $_POST['startdate'] ?? '';
$searchEnd    = $_POST['enddate'] ?? '';
$searchEmail  = $_POST['email'] ?? '';
$searchName   = $_POST['name'] ?? '';
$searchRole   = $_POST['role'] ?? ''; // leave type

// Base query for Processing leaves (leave_status = 1)
$query = "SELECT lf.leave_apply_id, lf.user_id, u.f_name, u.email, lt.leave_name, lf.reason, lf.start_date, lf.end_date, lf.files
          FROM leave_form AS lf
          JOIN users AS u ON lf.user_id = u.user_id
          JOIN leave_type AS lt ON lf.leave_id = lt.leave_id
          WHERE lf.leave_status = 1";

// Add filters dynamically
if (!empty($searchUserId)) {
    $query .= " AND lf.user_id LIKE '%" . mysqli_real_escape_string($conn, $searchUserId) . "%'";
}
if (!empty($searchStart)) {
    $query .= " AND lf.start_date >= '" . mysqli_real_escape_string($conn, $searchStart) . "'";
}
if (!empty($searchEnd)) {
    $query .= " AND lf.end_date <= '" . mysqli_real_escape_string($conn, $searchEnd) . "'";
}
if (!empty($searchEmail)) {
    $query .= " AND u.email LIKE '%" . mysqli_real_escape_string($conn, $searchEmail) . "%'";
}
if (!empty($searchName)) {
    $query .= " AND u.f_name LIKE '%" . mysqli_real_escape_string($conn, $searchName) . "%'";
}
if (!empty($searchRole)) {
    $query .= " AND lt.leave_id = '" . mysqli_real_escape_string($conn, $searchRole) . "'";
}

$query .= " ORDER BY lf.leave_apply_id DESC";

$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

// Generate table rows dynamically
$output = '';
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $output .= '
            <tr>
                <td>' . htmlspecialchars($row['user_id']) . '</td>
                <td>' . htmlspecialchars($row['f_name']) . ' (' . htmlspecialchars($row['user_id']) . ')</td>
                <td>' . htmlspecialchars($row['leave_name']) . '</td>
                <td>' . htmlspecialchars($row['reason']);

        // If file exists, show "View" link
        if (!empty($row['files'])) {
            $output .= '<br><a href="' . htmlspecialchars($row['files']) . '" target="_blank">View</a>';
        }

        $output .= '</td>
                <td>' . htmlspecialchars($row['start_date']) . '</td>
                <td>' . htmlspecialchars($row['end_date']) . '</td>
                <td>
                    <button class="btn btn-sm btn-danger status-toggle"
                        data-id="' . htmlspecialchars($row['leave_apply_id']) . '"
                        data-status="3">Reject</button>
                    <button class="btn btn-sm btn-warning status-toggle"
                        data-id="' . htmlspecialchars($row['leave_apply_id']) . '"
                        data-status="2">Processing</button>
                </td>
            </tr>';
    }
} else {
    $output = '<tr><td colspan="7" class="text-center">No results found</td></tr>';
}

echo $output;
?>