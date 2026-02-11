<?php
session_start();
include("include/db.php");

if (!isset($_SESSION['userID'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized access."]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $dep_id = $_POST['department'];
    $start_date = $_POST['Annoustartdate'];
    $end_date = $_POST['Annouenddate'];
    $description = $_POST['description'];

    // Handle file upload
    $filePath = "";
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $uploadDir = "uploads/";
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $fileName = time() . "_" . basename($_FILES['file']['name']);
        $targetFile = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFile)) {
            $filePath = $targetFile;
        }
    }

    $sql = "INSERT INTO announcement (dep_id, start_date, end_date, description, files) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "Database prepare error: " . $conn->error]);
        exit;
    }

    $dep_id_to_insert = ($dep_id === 'all') ? 1 : (int)$dep_id;

    $stmt->bind_param("issss", $dep_id_to_insert, $start_date, $end_date, $description, $filePath);

    if ($stmt->execute()) {
        $new_ann_id = $conn->insert_id;
        $stmt->close();

        // Log the action
        $user_id = $_SESSION['userID'];
        $action_type = 'announcement_add';
        $details = "New announcement added - ID: {$new_ann_id}, For Department ID: " . ($dep_id_to_insert ?? 'All');

        $logQuery = "INSERT INTO user_logs (user_id, action_type, inquiry_id, details) VALUES (?, ?, ?, ?)";
        $logStmt = $conn->prepare($logQuery);

        if ($logStmt) {
            $logStmt->bind_param("isis", $user_id, $action_type, $new_ann_id, $details);
            $logStmt->execute();
            $logStmt->close();
        } else {
            error_log("Failed to prepare user log statement for announcement: " . $conn->error);
        }

        echo json_encode(["status" => "success", "message" => "Announcement added successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $stmt->error]);
    }
}
?>