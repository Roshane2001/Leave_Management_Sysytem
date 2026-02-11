<?php
include("include/db.php");

$searchUserId = $_POST['user_id'] ?? '';
$searchEmp = $_POST['emp_no'] ?? '';
$searchEmail = $_POST['email'] ?? '';
$searchPhone = $_POST['phone'] ?? '';
$searchName = $_POST['name'] ?? '';
$searchRole = $_POST['role'] ?? '';
$searchDepId = $_POST['dep_id'] ?? '';

$query = "SELECT users.*, role_table.role_name 
          FROM users 
          LEFT JOIN role_table ON users.role_id = role_table.role_id 
          WHERE 1=1";

if (!empty($searchUserId)) {
    $query .= " AND users.user_id LIKE '%" . mysqli_real_escape_string($conn, $searchUserId) . "%'";
}
if (!empty($searchEmp)) {
    $query .= " AND users.emp_no LIKE '%" . mysqli_real_escape_string($conn, $searchEmp) . "%'";
}
if (!empty($searchEmail)) {
    $query .= " AND users.email LIKE '%" . mysqli_real_escape_string($conn, $searchEmail) . "%'";
}
if (!empty($searchPhone)) {
    $query .= " AND users.phone_number LIKE '%" . mysqli_real_escape_string($conn, $searchPhone) . "%'";
}
if (!empty($searchName)) {
    $query .= " AND users.f_name LIKE '%" . mysqli_real_escape_string($conn, $searchName) . "%'";
}
if (!empty($searchRole)) {
    $query .= " AND users.role_id = '" . mysqli_real_escape_string($conn, $searchRole) . "'";
}
if (!empty($searchDepId)) {
    $query .= " AND users.dep_id = '" . mysqli_real_escape_string($conn, $searchDepId) . "'";
}

$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

$output = '';
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $statusLabel = $row['status'] == 1 
            ? '<span class="badge bg-label-success">Active</span>'
            : '<span class="badge bg-label-danger">Inactive</span>';

        $output .= '
            <tr>
                <td>' . $row['user_id'] . '</td>
                <td>' . $row['emp_no'] . '</td>
                <td>' . $row['f_name'] . '</td>
                <td>' . $row['email'] . '</td>
                <td>' . $row['phone_number'] . '</td>
                <td>' . $row['address'] . '</td>
                <td>' . $row['role_name'] . '</td>
                <td>' . $statusLabel . '</td>
                <td>
                    <button class="btn btn-sm btn-primary">Edit</button>
                </td>
            </tr>
        ';
    }
} else {
    $output = '<tr><td colspan="9" class="text-center">No results found</td></tr>';
}

echo $output;