<?php
include("include/db.php");

$dep_id = $_GET['dep_id'];
$status = $_GET['dep_status'];

$query = "UPDATE department SET dep_status = $status WHERE dep_id = $dep_id";
mysqli_query($conn, $query);

header("Location: department_table.php");
exit();
?>