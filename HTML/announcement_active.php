<?php
include("include/db.php");

// Get values from URL safely
$ann_id = isset($_GET['ann_id']) ? (int)$_GET['ann_id'] : 0;
$ann_status = isset($_GET['dep_status']) ? (int)$_GET['dep_status'] : 0;

if ($ann_id > 0) {
    $query = "UPDATE announcement SET ann_status = ? WHERE ann_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $ann_status, $ann_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Redirect back to the list
header("Location: announcment_send_list.php");
exit();
?>