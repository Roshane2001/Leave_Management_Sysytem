<?php

session_start();
    
if(!$_SESSION['userID']){
    header('location: login.php');
   
}else{

include("include/db.php");

$user_id_login = $_SESSION['userID'];
$user_name_login = $_SESSION['Username'];

$query_select_leave = "SELECT * FROM leave_form WHERE user_id = '$user_id_login'";
$result_select_leave = mysqli_query($conn, $query_select_leave);
$num_row = mysqli_num_rows($result_select_leave);

if (!$result_select_leave) {
    die("Query Failed: " . mysqli_error($conn));
}
                                    
?>
<html>

<head>
    <?php   include('include/header.php');  ?>
    <link rel="icon" type="image/x-icon" href="<?php echo htmlspecialchars($faviconPath); ?>">
    <title>Employee Leave Calender</title>

</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php include('include/side-nav.php'); ?>
            <div class="layout-page">
                <?php include("include/top-navbar.php"); ?>
                <div class="content-wrapper">


                    <?php include('employee_user_calender.php'); ?>
                    <?php include('include/script.php'); ?>
                    <?php include('include/footer.php'); ?>
                </div>

            </div>
        </div>
    </div>

    <?php
// Reset pointer and fetch again OR build array while looping
mysqli_data_seek($result_select_leave, 0);

$events = [];
while($row = mysqli_fetch_assoc($result_select_leave)){
    $events[] = [
        'title' => $row['reason'],   // Show reason as event title
        'start' => $row['start_date'],
        'end'   => date('Y-m-d', strtotime($row['end_date'] . ' +1 day')), // FullCalendar needs +1 day for inclusive end
        'color' => ($row['leave_status'] == 2 ? 'green' : ($row['leave_status'] == 3 ? 'red' : 'orange'))
    ];
}
?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('leaveCalendar');

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 500,
            events: <?php echo json_encode($events); ?>, // PHP → JS
        });

        calendar.render();
    });
    </script>



</body>

</html>

<?php
}
?>