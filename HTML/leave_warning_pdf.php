<?php
session_start();

if (!$_SESSION['userID']) {
    header('location: login.php');
    exit();
} else {

include("include/db.php");

$user_name_login = $_SESSION['Username'];
$employee_id = $_GET['empid'] ?? '';
$start_date = $_GET['datefrom'] ?? '';
$end_date = $_GET['dateto'] ?? '';
$user_id = $_SESSION['userID'];

if (empty($employee_id)) {
    echo "No employee selected!";
    exit();
}

$sql = "SELECT logo, company_name, company_email, address, letter_head FROM operation_table LIMIT 1";
$result_op = mysqli_query($conn, $sql);
$operation_data = mysqli_fetch_assoc($result_op);

$logoPath = $operation_data['logo'] ?? "assets/default-logo.png";

$employee_query = "SELECT u.user_id, u.emp_no, u.f_name, u.l_name, r.role_name, d.dep_name
                   FROM users u
                   LEFT JOIN role_table r ON u.role_id = r.role_id
                   LEFT JOIN department d ON u.dep_id = d.dep_id
                   WHERE u.emp_no = '$employee_id'
                   LIMIT 1";

$employee_result = mysqli_query($conn, $employee_query);
$employee_data = mysqli_fetch_assoc($employee_result);

if (!$employee_data) {
    echo "<p style='color:red; font-size:18px;'>⚠ Employee not found in system. Check Emp No.</p>";
    exit();
}


$leaveTypeQuery = "SELECT leave_id, leave_name, days FROM leave_type WHERE leave_type_status = 1";
$leaveTypeResult = mysqli_query($conn, $leaveTypeQuery);

$leaveTaken = [];

if (!empty($start_date) && !empty($end_date)) {
    $leaveTakenQuery = "SELECT lf.leave_id,
                       SUM(
                           DATEDIFF(
                               LEAST(lf.end_date, '$end_date'),
                               GREATEST(lf.start_date, '$start_date')
                           ) + 1
                       ) AS days_taken
                    FROM leave_form lf
                    WHERE lf.user_id = '{$employee_data['user_id']}'
                    AND lf.leave_status = 2
                    AND lf.start_date <= '$end_date'
                    AND lf.end_date >= '$start_date'
                    GROUP BY lf.leave_id";


    $resultTaken = mysqli_query($conn, $leaveTakenQuery);

    while ($row = mysqli_fetch_assoc($resultTaken)) {
        $leaveTaken[$row['leave_id']] = $row['days_taken'];
    }
}

$query_sender = "SELECT u.f_name, u.l_name, r.role_name 
                 FROM users u
                 LEFT JOIN role_table r ON u.role_id = r.role_id
                 WHERE u.user_id = '$user_id'
                 LIMIT 1";
$sender_data = mysqli_fetch_assoc(mysqli_query($conn, $query_sender));

$letter_headPathDB = $operation_data['letter_head'] ?? ''; // new line to store letter head
?>

<head>
    <title>Warning Letter</title>
    <style>
    body {
        font-family: Calibri, Arial;
        margin: 40px;
        line-height: 1.2;
        color: #000;

        /* Background Letter Head */
        background-image: url('<?php echo htmlspecialchars($letter_headPathDB); ?>');
        background-size: 100% auto;
        background-repeat: no-repeat;
        background-position: top center;
        /*background-attachment: fixed;*/

        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    p {
        font-size: 16px;
        margin: 5px 0;
    }

    table {
        width: 100%;
        border: 2px solid #000;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th,
    td {
        font-size: 16px;
        border: 2px solid #000;
        padding: 8px;
        text-align: center;
    }

    .subject {
        font-weight: bold;
        text-decoration: underline;
        margin-top: 15px;
    }

    /* ✅ PRINT MEDIA CSS FOR PDF + PRINT */
    @media print {

        @page {
            size: A4;
            Force A4 margin: 0;
            Remove white borders
        }

        body {
            margin: 25mm 15mm 20mm 15mm !important;
            background-image: url('<?php echo htmlspecialchars($letter_headPathDB); ?>') !important;
            background-size: 100% auto !important;
            background-repeat: no-repeat !important;
            background-position: top center !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        table {
            page-break-inside: avoid !important;
        }

        th,
        td {
            border: 2px solid #000 !important;
        }

        img {
            max-height: 80px !important;
            page-break-inside: avoid;
        }

        /* Hide elements not required in print */
        .no-print,
        button,
        a,
        header,
        footer {
            display: none !important;
        }
    }
    </style>
</head>

<body>
    <img src="<?php echo htmlspecialchars($logoPath); ?>" height="80">
    <p><strong><?php echo $operation_data['company_name']; ?></strong></p>
    <p><?php echo $operation_data['address']; ?></p>
    <p><?php echo date("d-m-Y"); ?></p>
    <br>
    <p>To: <strong><?php echo $employee_data['f_name']." ".$employee_data['l_name']; ?></strong></p>
    <p>Employee ID: <?php echo $employee_data['emp_no']; ?></p>
    <p>Designation: <?php echo $employee_data['role_name']; ?></p>
    <p>Department: <?php echo $employee_data['dep_name']; ?></p>

    <p class="subject">Subject: Warning Letter for Excessive / Unapproved Leave</p>

    <p>
        Based on our records, your leave usage from
        <strong><?php echo date("d-m-Y", strtotime($start_date)) . " to " . date("d-m-Y", strtotime($end_date)); ?></strong>
        is as follows:
    </p>

    <table>
        <thead>
            <tr>
                <th>Leave Type</th>
                <th>Leave Taken</th>
                <th>Allowed Leaves</th>
                <th>Balance / Excess</th>
            </tr>
        </thead>
        <tbody>
            <?php
$totalTaken = 0;
$totalAllowed = 0;

while ($leave = mysqli_fetch_assoc($leaveTypeResult)) {
    $taken = $leaveTaken[$leave['leave_id']] ?? 0;
    $balance = $leave['days'] - $taken;

    $totalTaken += $taken;
    $totalAllowed += $leave['days'];

    echo "<tr>
            <td>{$leave['leave_name']}</td>
            <td>{$taken}</td>
            <td>{$leave['days']}</td>
            <td>{$balance}</td>
          </tr>";
}
?>
            <tr>
                <td><strong>Total</strong></td>
                <td><?php echo $totalTaken; ?></td>
                <td><?php echo $totalAllowed; ?></td>
                <td><?php echo $totalAllowed - $totalTaken; ?></td>
            </tr>
        </tbody>
    </table>

    <br>

    <p style="text-align: justify;">It has been observed that you have exceeded your leave entitlement and/or taken
        leave without prior approval,
        which is against the company’s leave policy. Your repeated absence has affected work continuity and team
        performance. You are hereby issued a formal warning and are instructed to strictly follow the leave
        procedures going forward. Failure to improve or any further violations will result in disciplinary action,
        which may include suspension or termination of employment. Please submit your written explanation for the
        excess or unauthorized leave within <strong><?php echo $totalTaken;
    ?></strong> of receiving this letter. </p>

    <div style="margin-top:40px;">
        <p>__________________________</p>
        <p><strong><?php echo $employee_data['f_name']." ".$employee_data['l_name']; ?></strong></p>
        <p><?php echo $sender_data['role_name']; ?></p>
        <p><?php echo $operation_data['company_name']; ?></p>
    </div>

</body>

</html>
<?php } ?>