<?php
include("include/db.php");
session_start();

if (!isset($_SESSION['userID'])) {
    echo '<tr><td colspan="7" class="text-center">Unauthorized Access</td></tr>';
    exit;
}

$searchAnnId   = $_POST['ann_id'] ?? '';    // Announcement ID
$searchStart   = $_POST['startdate'] ?? '';
$searchEnd     = $_POST['enddate'] ?? '';
$searchRole    = $_POST['department'] ?? '';       // Leave type or department id

// ✅ Base query for announcements
$query = "SELECT a.ann_id, d.dep_name, a.start_date, a.end_date, a.description, a.ann_status
          FROM announcement AS a
          INNER JOIN department AS d ON a.dep_id = d.dep_id
          WHERE 1=1";

// ✅ Apply filters dynamically
if (!empty($searchAnnId)) {
    $query .= " AND a.ann_id LIKE '%" . mysqli_real_escape_string($conn, $searchAnnId) . "%'";
}
if (!empty($searchStart)) {
    $query .= " AND a.start_date >= '" . mysqli_real_escape_string($conn, $searchStart) . "'";
}
if (!empty($searchEnd)) {
    $query .= " AND a.end_date <= '" . mysqli_real_escape_string($conn, $searchEnd) . "'";
}
if (!empty($searchRole)) {
    $query .= " AND a.dep_id = '" . mysqli_real_escape_string($conn, $searchRole) . "'";
}

$query .= " ORDER BY a.ann_id DESC";

$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

// ✅ Generate table rows dynamically
$output = '';
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $statusBadge = $row['ann_status'] == 1 
            ? '<span class="badge bg-label-success">Active</span>' 
            : '<span class="badge bg-label-danger">Inactive</span>';

        $actionBtn = $row['ann_status'] == 1
            ? '<button class="btn btn-sm btn-danger dep_status-toggle" data-id="' . $row['ann_id'] . '" data-dep_status="0">Inactive</button>'
            : '<button class="btn btn-sm btn-success dep_status-toggle" data-id="' . $row['ann_id'] . '" data-dep_status="1">Active</button>';

        $output .= '
            <tr>
                <td>' . htmlspecialchars($row['ann_id']) . '</td>
                <td>' . htmlspecialchars($row['dep_name']) . '</td>
                <td>' . htmlspecialchars($row['start_date']) . '</td>
                <td>' . htmlspecialchars($row['end_date']) . '</td>
                <td>' . htmlspecialchars($row['description']) . '</td>
                <td>' . $statusBadge . '</td>
                <td>' . $actionBtn . '</td>
            </tr>';
    }
} else {
    $output = '<tr><td colspan="7" class="text-center">No results found</td></tr>';
}

echo $output;
?>