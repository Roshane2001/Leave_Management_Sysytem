<?php
include("include/db.php");

if (isset($_POST['edit_id'], $_POST['f_name'], $_POST['email'], $_POST['phone_number'], $_POST['address'], $_POST['emp_no'])) {
    $edit_id = (int) $_POST['edit_id'];
    $firstName = trim($_POST['f_name']);
    $email = trim($_POST['email']);
    $phoneNumber = trim($_POST['phone_number']);
    $address = trim($_POST['address']);
    $emp_no = trim($_POST['emp_no']);
    $password = trim($_POST['password']); // New password (may be empty)

    // 🔹 Step 1: Check if user exists and get status
    $stmt = $conn->prepare("SELECT status FROM users WHERE user_id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $statusCheck = $result->fetch_assoc();
    $stmt->close();

    if (!$statusCheck) {
        echo "no"; // User not found
        exit;
    }

    if ($statusCheck['status'] == 0) {
        echo "inactive"; // Block inactive users
        exit;
    }

    // 🔹 Step 2: Update user details
    if ($password !== "") {
        // Update password directly (NO HASHING)
        $stmt = $conn->prepare("
            UPDATE users 
            SET f_name = ?, email = ?, phone_number = ?, address = ?, emp_no = ?, password = ?
            WHERE user_id = ?
        ");
        $stmt->bind_param("ssssssi", $firstName, $email, $phoneNumber, $address, $emp_no, $password, $edit_id);
    } else {
        // Update without changing password
        $stmt = $conn->prepare("
            UPDATE users 
            SET f_name = ?, email = ?, phone_number = ?, address = ?, emp_no = ?
            WHERE user_id = ?
        ");
        $stmt->bind_param("sssssi", $firstName, $email, $phoneNumber, $address, $emp_no, $edit_id);
    }

    if ($stmt->execute()) {
        echo "yes";
    } else {
        echo "error"; // SQL error
    }

    $stmt->close();
} else {
    echo "no"; // Missing required fields
}
?>