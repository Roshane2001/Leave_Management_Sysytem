<?php
session_start();

if(!$_SESSION['userID']){
    header('location: login.php');
    exit;
}

include("include/db.php");

$user_id_login = $_SESSION['userID'];
$user_name_login = $_SESSION['Username'];

// Helper function for formatting details
function formatLogDetails($details) {
    return nl2br(htmlspecialchars($details));
}

// Main query - joining user_logs with users table
$sql = "SELECT ul.id as log_id, ul.user_id, ul.action_type, ul.inquiry_id, 
               ul.details, ul.created_at,
               CONCAT(u.f_name, ' ', u.l_name) as username, u.email as user_email
        FROM user_logs ul 
        LEFT JOIN users u ON ul.user_id = u.user_id
        ORDER BY ul.id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();
?>

<html>

<head>
    <?php include('include/header.php'); ?>
    <title>User Log</title>
    <style>
    /* 🔹 Top Search Bar Container */
    #navbar-collapse {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        padding: 15px 20px;
        background-color: #fff;
        border-radius: 5px;

    }

    /* 🔹 Form controls (inputs + selects) */
    #navbar-collapse input.form-control,
    #navbar-collapse select.form-select {
        width: 180px;
        min-width: 160px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 8px 10px;
        transition: 0.25s;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
        background-color: #f9fafb;
    }

    #navbar-collapse input.form-control:focus,
    #navbar-collapse select.form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        background-color: #fff;
    }

    /* 🔹 Search button */
    #navbar-collapse button {
        background-color: #2563eb;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 9px 15px;
        font-size: 15px;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #navbar-collapse button:hover {
        background-color: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 3px 6px rgba(37, 99, 235, 0.2);
    }

    /* 🔹 Inputs on smaller screens */
    @media (max-width: 992px) {
        #navbar-collapse {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }

        #navbar-collapse input.form-control,
        #navbar-collapse select.form-select,
        #navbar-collapse button {
            width: 100%;
        }
    }
    </style>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php include('include/side-nav.php'); ?>
            <div class="layout-page">
                <?php include("include/top-navbar.php"); ?>
                <div class="content-wrapper">

                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h3>User Log</h3>
                        <div class="card">
                            <div class="table-responsive text-nowrap">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <!--Table top bar-->
                                            <!--div
                                            class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
                                            <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
                                            <i class="icon-base bx bx-menu icon-md"></i>
                                            </a>
                                            </div-->

                                            <div class=" d-flex align-items-center justify-content-end"
                                                id="navbar-collapse">

                                                <!-- UserId -->
                                                <div class="mb-1">
                                                    <div class="d-flex justify-content-center mb-1">
                                                        <div class="input-group w-70">
                                                            <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                            <input type="text"
                                                                class="form-control border-start-0 shadow-sm"
                                                                id="UserSearch" placeholder="User ID / Log ID">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Start date -->
                                                <div class="mb-1">
                                                    <div class="d-flex justify-content-center mb-1">
                                                        <div class="input-group w-70">
                                                            <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                            <input type="date"
                                                                class="form-control border-start-0 shadow-sm"
                                                                id="StartDate" placeholder="Start Date">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- End date -->
                                                <div class="mb-1">
                                                    <div class="d-flex justify-content-center mb-1">
                                                        <div class="input-group w-70">
                                                            <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                            <input type="date"
                                                                class="form-control border-start-0 shadow-sm"
                                                                id="EndDate" placeholder="End Date">
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Email -->
                                                <div class="mb-1">
                                                    <div class="d-flex justify-content-center mb-1">
                                                        <div class="input-group w-70">
                                                            <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                            <input type="text"
                                                                class="form-control border-start-0 shadow-sm"
                                                                id="EmailSearch" placeholder="Email">
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Name -->
                                                <div class="mb-1">
                                                    <div class="d-flex justify-content-center mb-1">
                                                        <div class="input-group w-70">
                                                            <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                            <input type="text"
                                                                class="form-control border-start-0 shadow-sm"
                                                                id="NameSearch" placeholder="Name">
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Role -->
                                                <div class="mb-1">
                                                    <div class="d-flex justify-content-center mb-1">
                                                        <div class="input-group w-70">
                                                            <select id="action_type" name="action_type"
                                                                class="select2 form-select">
                                                                <option value="">Action Type</option>
                                                                <?php
                                                $action_query = "SELECT DISTINCT action_type FROM user_logs ORDER BY action_type";
                                                $action_result = mysqli_query($conn, $action_query);

                                                if($action_result && mysqli_num_rows($action_result) > 0) {
                                                    while ($action = mysqli_fetch_assoc($action_result)) {
                                                        $action_name = htmlspecialchars($action['action_type']);
                                                        $formatted_name = ucwords(str_replace('_', ' ', $action_name));
                                                        echo '<option value="' . $action_name . '">' . $formatted_name . '</option>';
                                                    }
                                                }
                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mb-1">
                                                    <div class="d-flex justify-content-center mb-1">
                                                        <button id="searchBtn" class="btn btn-primary">
                                                            <i class="bx bx-search"></i>
                                                        </button>

                                                    </div>
                                                </div>
                                                <!--button><i class="bx bx-search"></i></button-->
                                                <!-- Search Icon 
                                                <div class="mb-1">
                                                    <div class="d-flex justify-content-center mb-1">
                                                        <div class="input-group w-100">
                                                            <button class="input-group-text bg-white border-end-1"><i
                                                                    class="bx bx-search"></i></button>

                                                        </div>
                                                    </div>
                                                    </div-->
                                            </div>
                                        </tr>
                                        <tr>
                                            <th>Log ID</th>
                                            <th>User Info & Action</th>
                                            <th>Inquiry ID</th>
                                            <th>Details</th>
                                            <th>Date & Time</th>
                                            <th>Actions</th>
                                        </tr>

                                    </thead>
                                    <tbody id="userLogsTableBody">
                                        <?php if ($result && $result->num_rows > 0): ?>
                                        <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <!-- Log ID -->
                                            <td>
                                                <div style="font-weight: 600; color: #007bff;">
                                                    #<?php echo htmlspecialchars($row['log_id']); ?>
                                                </div>
                                            </td>

                                            <!-- Combined User Info & Action -->
                                            <td class="user-action-combined">
                                                <div class="user-info-section">
                                                    <h6
                                                        style="margin: 0 0 2px 0; font-size: 14px; font-weight: 600; color: #333;">
                                                        <?php echo htmlspecialchars($row['username'] ?: 'Unknown User'); ?>
                                                    </h6>
                                                    <small style="color: #6c757d; font-size: 12px; display: block;">
                                                        ID: <?php echo htmlspecialchars($row['user_id']); ?>
                                                    </small>
                                                    <?php if (!empty($row['user_email'])): ?>
                                                    <small style="color: #6c757d; font-size: 11px; display: block;">
                                                        <?php echo htmlspecialchars($row['user_email']); ?>
                                                    </small>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="action-section" style="margin-top: 8px;">
                                                    <span class="badge <?php 
                                                    $action = strtolower($row['action_type']);
                                                    if (str_contains($action, 'create') || str_contains($action, 'add')) {
                                                        echo 'bg-label-success'; // Green for create/add actions
                                                    } elseif (str_contains($action, 'delete') || str_contains($action, 'remove') || str_contains($action, 'reject')) {
                                                        echo 'bg-label-danger'; // Red for delete/remove actions
                                                    } elseif (str_contains($action, 'update') || str_contains($action, 'edit') || str_contains($action, 'process')) {
                                                        echo 'bg-label-warning'; // Orange for update/edit actions
                                                    } else {
                                                        echo 'bg-label-info'; // Blue for other actions
                                                    }
                                                ?>">
                                                        <?php echo htmlspecialchars($row['action_type']); ?>
                                                    </span>
                                                </div>
                                            </td>

                                            <!-- Inquiry ID -->
                                            <td>
                                                <?php if (!empty($row['inquiry_id'])): ?>
                                                <div style="font-weight: 500; color: #495057;">
                                                    #<?php echo htmlspecialchars($row['inquiry_id']); ?>
                                                </div>
                                                <?php else: ?>
                                                <span style="color: #6c757d; font-style: italic;">N/A</span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Details -->
                                            <td>
                                                <div class="details-container" style="max-width: 250px;">
                                                    <?php 
                                                $details = $row['details'];
                                                if (strlen($details) > 150) {
                                                    $short_details = htmlspecialchars(substr($details, 0, 150)) . '...';
                                                    echo '<div class="details-short">' . $short_details . '</div>';
                                                    echo '<div class="details-full" style="display: none;">' . formatLogDetails($details) . '</div>';
                                                    echo '<a href="#" class="toggle-details" style="color: #007bff; font-size: 12px; text-decoration: none;">Show More</a>';
                                                } else {
                                                    echo '<div>' . formatLogDetails($details) . '</div>';
                                                }
                                                ?>
                                                </div>
                                            </td>

                                            <!-- Date & Time -->
                                            <td>
                                                <div style="font-size: 12px; line-height: 1.4;">
                                                    <div style="font-weight: 500;">
                                                        <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                                                    </div>
                                                    <div style="color: #6c757d;">
                                                        <?php echo date('h:i:s A', strtotime($row['created_at'])); ?>
                                                    </div>
                                                </div>
                                            </td>

                                            <!-- Action Buttons -->
                                            <td class="actions">
                                                <div class="action-buttons-group">
                                                    <button type="button" class="action-btn view-btn view-log-btn"
                                                        data-log-id="<?= $row['log_id'] ?>"
                                                        data-user-id="<?= $row['user_id'] ?>"
                                                        data-username="<?= htmlspecialchars($row['username'] ?: 'Unknown User') ?>"
                                                        data-user-email="<?= htmlspecialchars($row['user_email'] ?: '') ?>"
                                                        data-action-type="<?= htmlspecialchars($row['action_type']) ?>"
                                                        data-inquiry-id="<?= htmlspecialchars($row['inquiry_id'] ?: '') ?>"
                                                        data-details="<?= htmlspecialchars($row['details'] ?: '') ?>"
                                                        data-created-at="<?= htmlspecialchars($row['created_at']) ?>"
                                                        title="View Log Details">
                                                        <i class="bx bx-show"></i>
                                                    </button>


                                                </div>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                        <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center"
                                                style="padding: 40px; text-align: center; color: #666;">
                                                <i class="fas fa-history"
                                                    style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                                                No activity logs found
                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>

                    <?php include('include/script.php'); ?>
                    <?php include('include/footer.php'); ?>

                </div>
            </div>
        </div>
    </div>
    <script>
    $(document).ready(function() {

        function searchUsers() {
            $.ajax({
                url: "user_search_logs.php",
                type: "POST",
                data: {
                    user_id: $("#UserSearch").val(),
                    startdate: $("#StartDate").val(),
                    enddate: $("#EndDate").val(),
                    email: $("#EmailSearch").val(),
                    name: $("#NameSearch").val(),
                    action_type: $("#action_type").val()
                },
                success: function(data) {
                    $("#userLogsTableBody").html(data);
                }
            });
        }

        $("#searchBtn").click(function(e) {
            e.preventDefault();
            searchUsers();
        });

        // Live search: Update results automatically when typing or changing filters
        $("#UserSearch, #StartDate, #EndDate, #EmailSearch, #NameSearch, #action_type").on('keyup change input',
            function() {
                searchUsers();
            });

        // Toggle for long details
        $(document).on('click', '.toggle-details', function(e) {
            e.preventDefault();
            const container = $(this).closest('.details-container');
            const shortDiv = container.find('.details-short');
            const fullDiv = container.find('.details-full');

            if (fullDiv.is(':visible')) {
                fullDiv.hide();
                shortDiv.show();
                $(this).text('Show More');
            } else {
                fullDiv.show();
                shortDiv.hide();
                $(this).text('Show Less');
            }
        });

        // View log details in a modal
        $(document).on('click', '.view-log-btn', function() {
            const logId = $(this).data('log-id');
            const username = $(this).data('username');
            const userEmail = $(this).data('user-email');
            const actionType = $(this).data('action-type');
            const inquiryId = $(this).data('inquiry-id');
            const details = $(this).data('details');
            const createdAt = $(this).data('created-at');

            const formattedDate = new Date(createdAt).toLocaleString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });

            const htmlContent = `
        <div style="text-align: left; padding: 10px;">
            <h5 style="border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px;">Log Details #${logId}
            </h5>
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="width: 120px;">User</th>
                        <td>${username} (${userEmail || 'N/A'})</td>
                    </tr>
                    <tr>
                        <th>Action</th>
                        <td>${actionType}</td>
                    </tr>
                    <tr>
                        <th>Inquiry ID</th>
                        <td>${inquiryId ? '#' + inquiryId : 'N/A'}</td>
                    </tr>
                    <tr>
                        <th>Date</th>
                        <td>${formattedDate}</td>
                    </tr>
                    <tr>
                        <th>Details</th>
                        <td>
                            <pre
                                style="white-space: pre-wrap; word-wrap: break-word; background-color: #f8f9fa; padding: 10px; border-radius: 4px; margin: 0;">${details}</pre>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        `;

            Swal.fire({
                title: '',
                html: htmlContent,
                showCloseButton: true,
                showConfirmButton: false,
                width: '600px',
                customClass: {
                    popup: 'log-details-modal'
                }
            });
        });

    });
    </script>
</body>

</html>