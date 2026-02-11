<?php
//session_start();
    
if(!$_SESSION['userID']){
    header('location: login.php');
   
}else{

include("include/db.php");

// log user id
 $userID = $_SESSION['userID'];


 
 
 $user_role = $_SESSION['role_id'];  //userRole
 
}
?>
<?php
//include("include/db.php");

$sql = "SELECT logo FROM operation_table LIMIT 1";
$result = mysqli_query($conn, $sql);


if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $logoPath = $row['logo']; // This should be something like "uploads/logo.png"
} else {
    $logoPath = "assets/default-logo.png"; // fallback image
}

?>
<!-- Menu -->



<head>

    <style>
    /* All Boxicons in sidebar */
    #layout-menu i.bx {
        color: blue;
        /* replace with your desired color */
    }
    </style>
</head>


<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <!--Company LOGO-->
        <img src="<?php echo htmlspecialchars($logoPath); ?>" alt="logo" class="d-block w-px-100 h-px-100 rounded"
            id="uploadedlogo" />

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="bx bx-chevron-left d-block d-xl-none align-middle"></i>
        </a>
    </div>

    <div class="menu-divider mt-0">
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboards -->



        <!-- Layouts -->
        <?php if($user_role == 1){?>

        <!-- Dashboards -->
        <li class="menu-item ">
            <!--active open-->
            <a href="index.php" class="menu-link ">
                <i class="menu-icon tf-icons bx bx-home-smile"></i>
                <div class=" text-truncate" data-i18n="Dashboards">Dashboards</div>

            </a>

        </li>
        <!-- Leave apply  -->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-clipboard"></i>

                <!--i class="icon-base bx bx-cog icon-26px text-heading"></i-->
                <div class="text-truncate" data-i18n="Layouts">Leave Apply</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leaveapplyform.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Form</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_list.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Calender</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="employee_pending_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Pending Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="employee_processing_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Processing Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="employee_approved_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Approved Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="employee_rejected_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Rejected Leave</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Leave Data -->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-calendar"></i>
                <!--i class="icon-base bx bx-cog icon-26px text-heading">
                    </i-->
                <div class="text-truncate" data-i18n="Layouts">Leave Management</div>
            </a>
            <!--<ul class="menu-sub">
                <li class="menu-item">
                    <a href="pending_leave_hr.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Pending Leave</div>
                    </a>
                </li>
            </ul>-->
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="processing_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Processing Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="rejected_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Rejected Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="approved_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Approved Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_type_add.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Add Leave Type</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_type_list.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Type</div>
                    </a>
                </li>
            </ul>
            <!--<ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_approve_manager.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Approveal</div>
                    </a>
                </li>
            </ul>-->
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_calender.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Calendar</div>
                    </a>
                </li>
            </ul>
        </li>


        <!--Department-->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-building"></i>
                <div class="text-truncate" data-i18n="Layouts">Department</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="department_add.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Department Add</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="department_table.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Department Table</div>
                    </a>
                </li>
            </ul>
        </li>

        <!--user-->
        <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-user"></i>
                <!--menu-icon bass-icons bx bx-user-->
                <div class="text-truncate" data-i18n="Layouts">User</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="user_add.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Create Account</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="userlist_copy2.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">User list</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="role.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Role Table</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Announcement -->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-bell"></i>
                <div class="text-truncate" data-i18n="Layouts">Announcement</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="announcement_send.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Announcements</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="announcment_send_list.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Announcements Send List</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- warning Letter -->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-error-circle"></i>
                <div class="text-truncate" data-i18n="Layouts">warning Letter</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_warning_form.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Letter Form</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Setting -->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-cog"></i>
                <div class="text-truncate" data-i18n="Layouts">Setting</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="settings.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Settings</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- User log -->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-cog"></i>
                <div class="text-truncate" data-i18n="Layouts">User Log</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="user_logs.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">User log</div>
                    </a>
                </li>
            </ul>
        </li>

        <?php } elseif($user_role == 2) { ?>

        <!-- Dashboards -->
        <li class="menu-item ">
            <!--active open-->
            <a href="index2.php" class="menu-link ">
                <i class="menu-icon tf-icons bx bx-home-smile"></i>
                <div class="text-truncate" data-i18n="Dashboards">Dashboards</div>
            </a>
        </li>
        <!-- Leave Data -->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-calendar"></i>
                <!--i class="icon-base bx bx-cog icon-26px text-heading">
                    </i-->
                <div class="text-truncate" data-i18n="Layouts">Leave Management</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="pending_leave_hr.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Pending Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="processing_leave_hr.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Processing Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="approved_leave_dep.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Approved Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="rejected_leave_dep.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Rejected Leave</div>
                    </a>
                </li>
            </ul>
            <!--<ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_type_add.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Add Leave Type</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_type_list.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Type</div>
                    </a>
                </li>
            </ul>-->
            <!--<ul class="menu-sub">
                <li class="menu-item">
                    <a href="leaveapprovehr.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Process</div>
                    </a>
                </li>
            </ul>-->
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_calender_dep.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Calendar</div>
                    </a>
                </li>
            </ul>
        </li>


        <!--Department-->
        <!--<li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-building"></i>
                <div class="text-truncate" data-i18n="Layouts">Department</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="department_add.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Department Add</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="department_table.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Department Table</div>
                    </a>
                </li>
            </ul>
        </li>-->


        <!-- Leave apply  -->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-clipboard"></i>

                <!--i class="icon-base bx bx-cog icon-26px text-heading"></i-->
                <div class="text-truncate" data-i18n="Layouts">Leave Apply</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leaveapplyform.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Form</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_list.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Calender</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="employee_pending_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Pending Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="employee_processing_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Processing Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="employee_approved_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Approved Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="employee_rejected_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Rejected Leave</div>
                    </a>
                </li>
            </ul>
        </li>
        <!--user-->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-user"></i>
                <div class="text-truncate" data-i18n="Layouts">User</div>
            </a>
            <ul class="menu-sub">

                <li class="menu-item">
                    <a href="user_add.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Create Account</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="userlist_copy2_dep.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">User list</div>
                    </a>
                </li>


                <!--<li class="menu-item">
                    <a href="role.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Role Table</div>
                    </a>
        </li>-->
            </ul>
        </li>

        <!-- Announcement -->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-bell"></i>
                <div class="text-truncate" data-i18n="Layouts">Announcement</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="announcement_send.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Announcements</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="announcment_send_list_dep.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Announcements List</div>
                    </a>
                </li>
            </ul>
            <!--ul class="menu-sub">
        <li class="menu-item">
            <a href="announcement_receive_emp.php" class=" menu-link">
                <div class="text-truncate" data-i18n="Blank">Announcements Receive</div>
            </a>
        </li>
        </ul-->
        </li>

        <!-- warning Letter -->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-error-circle"></i>
                <div class="text-truncate" data-i18n="Layouts">warning Letter</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_warning_form.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Letter Form</div>
                    </a>
                </li>
            </ul>
        </li>

        <?php } elseif($user_role == 3){ ?>

        <!-- Dashboards -->
        <li class="menu-item ">
            <!--active open-->
            <a href="index3.php" class="menu-link ">
                <i class="menu-icon tf-icons bx bx-home-smile"></i>
                <div class="text-truncate" data-i18n="Dashboards">Dashboards</div>

            </a>

        </li>

        <!-- Leave aplly  -->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-clipboard"></i>

                <!--i class="icon-base bx bx-cog icon-26px text-heading"></i-->
                <div class="text-truncate" data-i18n="Layouts">Leave Apply</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leaveapplyform.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Form</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_list.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Calender</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="employee_pending_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Pending Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="employee_processing_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Processing Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="employee_approved_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Approved Leave</div>
                    </a>
                </li>
            </ul>

            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="employee_rejected_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Rejected Leave</div>
                    </a>
                </li>
            </ul>
        </li>
        <!-- Announcement -->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-bell"></i>
                <div class="text-truncate" data-i18n="Layouts">Announcement</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="announcement_receive_emp.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Announcement</div>
                    </a>
                </li>
            </ul>
        </li>

        <?php } elseif($user_role == 4) { ?>

        <!-- Dashboards -->
        <li class="menu-item ">
            <!--active open-->
            <a href="index2.php" class="menu-link ">
                <i class="menu-icon tf-icons bx bx-home-smile"></i>
                <div class="text-truncate" data-i18n="Dashboards">Dashboards</div>
            </a>
        </li>
        <!-- Leave Data -->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-calendar"></i>
                <!--i class="icon-base bx bx-cog icon-26px text-heading">
                    </i-->
                <div class="text-truncate" data-i18n="Layouts">Leave Management</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="pending_leave_rm.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Pending Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="processing_leave_hr.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Processing Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="approved_leave_dep.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Approved Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="rejected_leave_dep.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Rejected Leave</div>
                    </a>
                </li>
            </ul>
            <!--<ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_type_add.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Add Leave Type</div>
                    </a>
                </li>
            </ul>-->
            <!--<ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_type_list.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Type</div>
                    </a>
                </li>
            </ul>-->
            <!--<ul class="menu-sub">
                <li class="menu-item">
                    <a href="leaveapprovehr.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Process</div>
                    </a>
                </li>
            </ul>-->
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_calender_dep.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Calendar</div>
                    </a>
                </li>
            </ul>
        </li>


        <!--Department-->
        <!--<li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-building"></i>
                <div class="text-truncate" data-i18n="Layouts">Department</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="department_add.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Department Add</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="department_table.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Department Table</div>
                    </a>
                </li>
            </ul>
        </li>-->


        <!-- Leave apply  -->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-clipboard"></i>

                <!--i class="icon-base bx bx-cog icon-26px text-heading"></i-->
                <div class="text-truncate" data-i18n="Layouts">Leave Apply</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leaveapplyform.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Form</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_list.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Leave Calender</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="employee_pending_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Pending Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="employee_processing_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Processing Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="employee_approved_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Approved Leave</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="employee_rejected_leave.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Rejected Leave</div>
                    </a>
                </li>
            </ul>
        </li>
        <!--user-->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-user"></i>
                <div class="text-truncate" data-i18n="Layouts">User</div>
            </a>
            <ul class="menu-sub">

                <li class="menu-item">
                    <a href="user_add.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Create Account</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="userlist_copy2_dep.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">User list</div>
                    </a>
                </li>


                <!--<li class="menu-item">
                    <a href="role.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Role Table</div>
                    </a>
                </li>-->
            </ul>
        </li>

        <!-- Announcement -->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-bell"></i>
                <div class="text-truncate" data-i18n="Layouts">Announcement</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="announcement_send.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Announcements</div>
                    </a>
                </li>
            </ul>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="announcment_send_list_dep.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Announcements List</div>
                    </a>
                </li>
            </ul>
            <!--ul class="menu-sub">
        <li class="menu-item">
            <a href="announcement_receive_emp.php" class=" menu-link">
                <div class="text-truncate" data-i18n="Blank">Announcements Receive</div>
            </a>
        </li>
        </ul-->
        </li>

        <!-- warning Letter -->
        <li class="menu-item ">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon bass-icons bx bx-error-circle"></i>
                <div class="text-truncate" data-i18n="Layouts">warning Letter</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item">
                    <a href="leave_warning_form.php" class=" menu-link">
                        <div class="text-truncate" data-i18n="Blank">Letter Form</div>
                    </a>
                </li>
            </ul>
        </li>
        <?php } ?>

        <!-- Pages -->
    </ul>
</aside>

<!-- / Menu -->