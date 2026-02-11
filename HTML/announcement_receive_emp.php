<?php
session_start();

if(!$_SESSION['userID']){
    header('location: login.php');
    exit;
} else {

include("include/db.php");

$user_name_login = $_SESSION['Username'];
$user_id_login = $_SESSION['userID'];

//logged-in user department ID
$user_dep_query = "SELECT dep_id FROM users WHERE user_id = '$user_id_login' LIMIT 1";
$user_dep_result = mysqli_query($conn, $user_dep_query);
$user_dep_row = mysqli_fetch_assoc($user_dep_result);
$user_dep_id = $user_dep_row['dep_id'] ?? null; // fallback if not found

if (!$user_dep_id) {
    echo "<script>alert('Department not found for this user.'); window.location='logout.php';</script>";
    exit;
}

//PAGINATION SETUP 
$limit = 7;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

//Count total records for user department + global (dep_id = 1)
$count_query = "SELECT COUNT(*) as total 
                FROM announcement 
                WHERE ann_status = 1 
                AND (dep_id = '$user_dep_id' OR dep_id = 1)";
$count_result = mysqli_query($conn, $count_query);
$count_row = mysqli_fetch_assoc($count_result);
$total_records = $count_row['total'];
$total_pages = ceil($total_records / $limit);

//Get announcement details for user department + global (dep_id = 1)
$query_select_user = "SELECT announcement.ann_id,
                             department.dep_name,
                             announcement.start_date,
                             announcement.end_date,
                             announcement.description,
                             announcement.ann_status,
                             announcement.files
                      FROM announcement
                      INNER JOIN department ON announcement.dep_id = department.dep_id
                      WHERE announcement.ann_status = 1 
                      AND (announcement.dep_id = '$user_dep_id' OR announcement.dep_id = 1)
                      ORDER BY announcement.ann_id DESC
                      LIMIT $limit OFFSET $offset";

$result_select_user = mysqli_query($conn, $query_select_user);

if (!$result_select_user) {
    die('Query Failed: ' . mysqli_error($conn));
}
?>

<head>
    <?php include('include/header.php'); ?>
    <title>Announcement Table</title>
    <style>
    /* 🔹 Top Search Bar Container */
    #navbar-collapse {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        align-items: center;
        gap: 30px;
        padding: 15px 20px;
        background-color: #fff;
        border-radius: 5px;

    }

    /* 🔹 Form controls (inputs + selects) */
    #navbar-collapse input.form-control,
    #navbar-collapse select.form-select {
        width: 350px;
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
                        <h3>Announcement Table</h3>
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
                                                        <div class="input-group w-80">
                                                            <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                            <input type="text"
                                                                class="form-control border-start-0 shadow-sm"
                                                                id="AnnoSearch" placeholder="Announcement ID">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Start date -->
                                                <div class="mb-1">
                                                    <div class="d-flex justify-content-center mb-1">
                                                        <div class="input-group w-80">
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
                                                        <div class="input-group w-80">
                                                            <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                            <input type="date"
                                                                class="form-control border-start-0 shadow-sm"
                                                                id="EndDate" placeholder="End Date">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Role >
                                                <div class="mb-1">
                                                    <div class="d-flex justify-content-center mb-1">
                                                        <div class="input-group w-70">
                                                            <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                <!--select id="role" name="role" class="select2 form-select">
                                                    <option value="">Department</option>
                                                    <php
        $dep_query = "SELECT dep_id, dep_name FROM department WHERE dep_status = 1";
        $dep_result = mysqli_query($conn, $dep_query);

        if($dep_result && mysqli_num_rows($dep_result) > 0) {
            while ($dep = mysqli_fetch_assoc($dep_result)) {
                echo '<option value="' . $dep['dep_id'] . '">' . $dep['dep_name'] . '</option>';
            }
        }
    ?>
                                                    </select-->


                                                <!-- /div>
                                            </div>
                                            </div-->
                                                <div class="mb-1">
                                                    <div class="d-flex justify-content-center mb-1">
                                                        <button id="searchBtn" class="btn btn-primary">
                                                            <i class="bx bx-search"></i>
                                                        </button>

                                                    </div>
                                                </div>
                                                <!--button><i class="bx bx-search"></i></button-->
                                                <!-- Search Icon >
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
                                            <th>Announcement ID</th>
                                            <th>Department Name</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Description</th>
                                            <th>Attachments</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">
                                        <?php if(mysqli_num_rows($result_select_user) > 0): ?>
                                        <?php while($row = mysqli_fetch_assoc($result_select_user)): ?>
                                        <tr>
                                            <td><?= $row['ann_id']; ?></td>
                                            <td><?= $row['dep_name']; ?></td>
                                            <td><?= $row['start_date']; ?></td>
                                            <td><?= $row['end_date']; ?></td>
                                            <td><?= $row['description']; ?></td>
                                            <td>
                                                <?php if (!empty($row['files'])): ?>
                                                <a href="<?= htmlspecialchars($row['files']); ?>" target="_blank"
                                                    class="btn btn-sm btn-outline-primary">View</a>
                                                <?php else: ?>
                                                <span class="text-muted">No file</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                        <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No announcements found for your
                                                department</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- ✅ PAGINATION -->
                    <div class="d-flex justify-content-center my-3">
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm">
                                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $page-1 ?>"><i
                                            class="bx bx-chevrons-left"></i></a>
                                </li>

                                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                </li>
                                <?php endfor; ?>

                                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $page+1 ?>"><i
                                            class="bx bx-chevrons-right"></i></a>
                                </li>
                            </ul>
                        </nav>
                    </div>

                    <?php include('include/script.php'); ?>
                    <?php include('include/footer.php'); ?>
                </div>
            </div>
        </div>
    </div>
    <script>
    $(document).ready(function() {
        // When search button is clicked
        $('#searchBtn').on('click', function(e) {
            e.preventDefault();

            // Get input values
            var ann_id = $('#AnnoSearch').val();
            var startdate = $('#StartDate').val();
            var enddate = $('#EndDate').val();

            // Send AJAX request to announcement_receive_emp_search.php
            $.ajax({
                url: 'announcement_receive_emp_search.php',
                type: 'POST',
                data: {
                    ann_id: ann_id,
                    startdate: startdate,
                    enddate: enddate
                },
                success: function(response) {
                    // Replace table body with search results
                    $('tbody').html(response);
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    alert('Something went wrong while fetching results.');
                }
            });
        });

        // Optional: Allow Enter key to trigger search
        $('#AnnoSearch, #StartDate, #EndDate').on('keypress', function(e) {
            if (e.which === 13) {
                $('#searchBtn').click();
            }
        });
    });
    </script>

</body>
<?php
}
?>