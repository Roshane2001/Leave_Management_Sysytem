<?php
include("include/db.php");

if (isset($_GET['dep_id'])) {
    $dep_id = (int) $_GET['dep_id'];
    $query = "SELECT * FROM department WHERE dep_id = $dep_id";
    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        if ($row['dep_status'] == 0) {
            echo json_encode(["status" => "inactive"]);
        } else {
            echo json_encode($row);
        }
    } else {
        echo json_encode(["status" => "not_found"]);
    }
}