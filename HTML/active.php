<?php
include("include/db.php");

$id = $_GET['id'];
$status = $_GET['status'];

$query = "UPDATE users SET status = $status WHERE user_id = $id";
mysqli_query($conn, $query);

header("Location: userlist_copy2.php");
exit();
?>