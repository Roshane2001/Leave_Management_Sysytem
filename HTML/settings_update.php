<?php
include("include/db.php");

$company_name   = $_POST['company_name'] ?? '';
$address = $_POST['address'] ?? '';
$email = $_POST['company_email'] ?? '';
$websitename = $_POST['website_name'] ?? '';
$phoneno = $_POST['phone_no'] ?? '';

$logoPathDB = "";
$faviconPathDB = "";
$letter_headPathDB = "";

// Ensure uploads folder exists
$uploadDir = __DIR__ . "/uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Handle logo upload
if (!empty($_FILES['logo']['name']) && $_FILES['logo']['error'] === 0) {
    $logoName = time() . "_" . basename($_FILES['logo']['name']);
    $logoFullPath = $uploadDir . $logoName; // full server path
    if (move_uploaded_file($_FILES['logo']['tmp_name'], $logoFullPath)) {
        $logoPathDB = "uploads/" . $logoName; // path for DB (relative)
    }
}

// Handle favicon upload
if (!empty($_FILES['favicon']['name']) && $_FILES['favicon']['error'] === 0) {
    $faviconName = time() . "_" . basename($_FILES['favicon']['name']);
    $faviconFullPath = $uploadDir . $faviconName; // full server path
    if (move_uploaded_file($_FILES['favicon']['tmp_name'], $faviconFullPath)) {
        $faviconPathDB = "uploads/" . $faviconName; // path for DB (relative)
    }
}

// Handle letter head upload
if (!empty($_FILES['letter_head']['name']) && $_FILES['letter_head']['error'] === 0) {
    $letter_headName = time() . "_" . basename($_FILES['letter_head']['name']);
    $letter_headFullPath = $uploadDir . $letter_headName; // full server path
    if (move_uploaded_file($_FILES['letter_head']['tmp_name'], $letter_headFullPath)) {
        $letter_headPathDB = "uploads/" . $letter_headName; // path for DB (relative)
    }
}

// Build query
$query = "UPDATE operation_table SET 
    address = '$address',
    company_name = '$company_name',
    company_email = '$email',
    website_name = '$websitename',
    phone_no = '$phoneno'";

if (!empty($logoPathDB)) {
    $query .= ", logo = '$logoPathDB'";
}
if (!empty($faviconPathDB)) {
    $query .= ", favicon = '$faviconPathDB'";
}
if (!empty($letter_headPathDB)) {
    $query .= ", letter_head = '$letter_headPathDB'";
}

$query .= " WHERE id = 1";

if (mysqli_query($conn, $query)) {
    echo "yes";
} else {
    echo "no: " . mysqli_error($conn);
}
?>