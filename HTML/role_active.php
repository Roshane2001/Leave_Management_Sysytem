<?php
include("include/db.php");

$role_id = $_GET['role_id'];
$role_status = $_GET['role_status'];

$query = "UPDATE role_table SET role_status = $role_status WHERE role_id = $role_id";
mysqli_query($conn, $query);

if(mysqli_query($conn, $query)){
header("Location: role.php");
exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>