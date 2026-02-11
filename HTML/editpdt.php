<?php

session_start();
    
if(!$_SESSION['userID']){
    header('location: login.php');
   exit();
}else{

include("include/db.php");

$user_name_login = $_SESSION['Username'];

$employee_id = isset($_GET['empid']) ? $_GET['empid']?? '';
$start_date = isset($_GET['datefrom']) ? $_GET['datefrom']?? '';
$end_date = isset($_GET['dateto']) ? $_GET['dateto']??'';
$user_id = $_SESSION['userID'];

// If no employee ID - stop page
if (empty($employee_id)) {
    echo "No employee selected!";
    exit;
}

$sql = "SELECT logo FROM operation_table LIMIT 1";
$result = mysqli_query($conn, $sql);


if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $logoPath = $row['logo']; // This should be something like "uploads/logo.png"
} else {
    $logoPath = "assets/default-logo.png"; // fallback image
}

// ✅ Fetch Company Email & Address
$operation_sql = "SELECT company_email, company_name, address FROM operation_table LIMIT 1";
$result_op = mysqli_query($conn, $operation_sql);

if ($result_op && mysqli_num_rows($result_op) > 0) {
    $operation_data = mysqli_fetch_assoc($result_op);
} else {
    $operation_data = [
        'company_email' => 'N/A',
        'address' => 'N/A'
    ];
}

//employee data
$employee_query = "SELECT u.user_id, u.f_name, u.l_name, r.role_name, d.dep_name
                   FROM users u
                   LEFT JOIN role_table r ON u.role_id = r.role_id
                   LEFT JOIN department d ON u.dep_id = d.dep_id
                   WHERE u.user_id = '$employee_id'
                   LIMIT 1";
$employee_result = mysqli_query($conn, $employee_query);

if ($employee_result) {
    $employee_data = mysqli_fetch_assoc($employee_result);
} else {
    echo "Employee not found!";
    exit;
}
                     
// Fetch all leave types
$leaveTypeQuery = "SELECT leave_id, leave_name, days FROM leave_type WHERE leave_type_status = 1";
$leaveTypeResult = mysqli_query($conn, $leaveTypeQuery);

//Fetch approved leave days for this employee within the date range
$leaveTaken = [];

if (!empty($start_date) && !empty($end_date)) {
    $leaveTakenQuery = "SELECT lf.leave_id, SUM(DATEDIFF(LEAST(lf.end_date, '$end_date'), GREATEST(lf.start_date, '$start_date')) + 1) AS days_taken
        FROM leave_form lf
        WHERE lf.user_id = '$employee_id'
          AND lf.leave_status = 2
          AND lf.end_date >= '$start_date'
          AND lf.start_date <= '$end_date'
        GROUP BY lf.leave_id
    ";
    $resultTaken = mysqli_query($conn, $leaveTakenQuery);

    if ($resultTaken && mysqli_num_rows($resultTaken) > 0) {
        while ($row = mysqli_fetch_assoc($resultTaken)) {
            $leaveTaken[$row['leave_id']] = $row['days_taken'];
        }
    }
}

// Fetch sender (logged-in user) details
$query_sender = "SELECT u.f_name, u.l_name, r.role_name 
                 FROM users u
                 LEFT JOIN role_table r ON u.role_id = r.role_id
                 WHERE u.user_id = '$user_id'
                 LIMIT 1";

$result_sender = mysqli_query($conn, $query_sender);
$sender_data = mysqli_fetch_assoc($result_sender);


?>


<head>
    <title>Warning Letter</title>

    <style>
    body {
        font-family: "Calibri", Arial, sans-serif;
        margin: 40px;
        line-height: 1.0;
        color: #000;
    }

    p {
        margin: 6px 0;
        font-size: 16px;
    }

    .letter-header {
        text-align: left;
        margin-bottom: 20px;
    }

    .subject {
        font-weight: bold;
        text-decoration: underline;
        margin: 15px 0;
        font-size: 16px;
    }

    table {
        width: 100%;
        border: 2px solid #000;
        border-collapse: collapse;
        margin: 20px 0;
    }

    th,
    td {
        border: 2px solid #000;
        padding: 10px;
        font-size: 18px;
        text-align: justify;
    }

    th {
        font-weight: bold;
        text-align: center;
    }

    .footer-note {
        margin-top: 30px;
        font-size: 16px;
    }

    .sign-section {
        margin-top: 50px;
        font-size: 16px;
    }

    /*.app-brand {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        border-bottom: 2px solid #000;
        padding-bottom: 10px;
    }*/

    .app-brand img {
        height: 80px;
        /* Adjust logo height */
        width: auto;
        /* Keeps original proportions */
        border-radius: 5px;
        /* Slightly rounded corners */
        object-fit: contain;
        /* Ensures image fits nicely */
    }

    .app-brand .menu-link {
        display: none;
        /* Hide menu toggle if not needed for the letter */
    }

    .letter-header {
        margin-top: 10px;
    }
    </style>
</head>

<body>
    <div class="app-brand demo">
        <!--Company LOGO--><img src="<?php echo htmlspecialchars($logoPath); ?>" alt="logo"
            class="d-block w-px-10 h-px-10 rounded" id="uploadedlogo" />
    </div>
    <div class="letter-header">
        <p><?php echo htmlspecialchars($operation_data['company_name']); ?>,</p>
        <p><?php echo htmlspecialchars($operation_data['address']); ?>,</p>
        <p><?php echo date("d-m-Y"); ?></p>
    </div>
    <p>To: <?php echo htmlspecialchars($employee_data['f_name'] . " ". $employee_data['l_name']);
    ?></p>
    <p>Employee ID: <?php echo htmlspecialchars($employee_data['user_id']);
    ?></p>
    <p>Designation: <?php echo htmlspecialchars($employee_data['role_name']);
    ?></p>
    <p>Department: <?php echo htmlspecialchars($employee_data['dep_name']);
    ?></p>
    <p class="subject">Subject: Warning Letter for Excessive / Unapproved Leave</p>
    <p>Dear <?php echo htmlspecialchars($employee_data['f_name']);
    ?>,
    </p>
    <p>According to our records,
        your leave details for the period <?php echo ( !empty($start_date) && !empty($end_date)) ? date("d-m-Y", strtotime($start_date)) . " to ". date("d-m-Y", strtotime($end_date)) : "[Period Not Specified]";

    ?>are as follows:</p><br>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th scope="col">Leave Type</th>
                <th scope="col">Leave Taken</th>
                <th scope="col">Allowed Leaves</th>
                <th scope="col">Balance/Excess</th>
            </tr>
        </thead>
        <tbody><?php if (mysqli_num_rows($leaveTypeResult) > 0) {
        $totalTaken=0;
        $totalAllowed=0;

        while ($leave=mysqli_fetch_assoc($leaveTypeResult)) {
            $taken=isset($leaveTaken[$leave['leave_id']]) ? $leaveTaken[$leave['leave_id']]: 0;
            $allowed=$leave['days'];
            $balance=$allowed - $taken;

            $totalTaken+=$taken;
            $totalAllowed+=$allowed;
            ?><tr>
                <td><?php echo htmlspecialchars($leave['leave_name']);
            ?></td>
                <td style="text-align: center;"><?php echo $taken;
            ?></td>
                <td style="text-align: center;"><?php echo $allowed;
            ?></td>
                <td style="text-align: center;"><?php echo $balance;
            ?></td>
            </tr><?php
        }

        ?><tr>
                <td style="text-align: center;"><strong>Total</strong></td>
                <td style="text-align: center;"><?php echo $totalTaken;
        ?></td>
                <td style="text-align: center;"><?php echo $totalAllowed;
        ?></td>
                <td style="text-align: center;"><?php echo $totalAllowed - $totalTaken;
        ?></td>
            </tr><?php
    }

    else {
        ?><tr>
                <td colspan="4" style="text-align:center;">No leave types found</td>
            </tr><?php
    }

    ?></tbody>
    </table><br>
    <div class="d-flex justify-content-center">
        <p style="text-align: justify;">It has been observed that you have exceeded your leave entitlement and/or taken
            leave without prior approval,
            which is against the company’s leave policy. Your repeated absence has affected work continuity and team
            performance. You are hereby issued a formal warning and are instructed to strictly follow the leave
            procedures going forward. Failure to improve or any further violations will result in disciplinary action,
            which may include suspension or termination of employment. Please submit your written explanation for the
            excess or unauthorized leave within <strong><?php echo $totalTaken;
    ?></strong> of receiving this letter. </p>
    </div>
    <div class="sign-section">
        <p>__________________________</p>
        <p><strong><?php echo htmlspecialchars($sender_data['f_name'] . " ". $sender_data['l_name']);
    ?></strong></p>
        <p><?php echo htmlspecialchars($sender_data['role_name']);
    ?></p>
        <p><?php echo htmlspecialchars($operation_data['company_name']);
    ?></p>
    </div>
</body>
<?php } ?>