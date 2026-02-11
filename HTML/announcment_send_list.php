<?php
session_start();

if(!$_SESSION['userID']){
    header('location: login.php');
} else {

include("include/db.php");

$user_name_login = $_SESSION['Username'];
$user_role = $_SESSION['role_id'];

// Auto-update expired announcements
mysqli_query($conn, "UPDATE announcement SET ann_status = 2 WHERE end_date < CURDATE() AND ann_status != 2");

// Optional: Show error if query fails
//if (!$result_select_leave) {
//    die("Query Failed: " . mysqli_error($conn));
//}

//PAGINATION SETUP 
$limit = 7; // Number of records per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Count total records for pagination (status = 1 = Processing)
$count_query = "SELECT COUNT(*) as total FROM announcement WHERE ann_status = 1";
$count_result = mysqli_query($conn, $count_query);
$count_row = mysqli_fetch_assoc($count_result);
$total_records = $count_row['total'];
$total_pages = ceil($total_records / $limit);

// ✅ Get announcement details + department name only
$query_select_user = "SELECT announcement.ann_id,department.dep_name,announcement.start_date,announcement.end_date,announcement.description,announcement.files,announcement.ann_status
    FROM announcement
    INNER JOIN department ON announcement.dep_id = department.dep_id
    ORDER BY ann_id DESC";

$result_select_user = mysqli_query($conn, $query_select_user);

if (!$result_select_user) {
    die("Query Failed: " . mysqli_error($conn));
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
        width: 250px;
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
                        <h3>Announcement List</h3>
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
                                                                id="AnnoSearch" placeholder="Announcement ID">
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

                                                <!-- Role -->
                                                <?php if ($user_role == 1): ?>
                                                <div class="mb-1">
                                                    <div class="d-flex justify-content-center mb-1">
                                                        <div class="input-group w-70">
                                                            <!--span class="input-group-text bg-white border-end-0"><i
                                                                class="bx bx-search"></i></span-->
                                                            <select id="role" name="role" class="select2 form-select">
                                                                <option value="">Department</option>
                                                                <?php
                                                                        $dep_query = "SELECT dep_id, dep_name FROM department WHERE dep_status = 1";
                                                                        $dep_result = mysqli_query($conn, $dep_query);

                                                                        if($dep_result && mysqli_num_rows($dep_result) > 0) {
                                                                            while ($dep = mysqli_fetch_assoc($dep_result)) {
                                                                                echo '<option value="' . $dep['dep_id'] . '">' . $dep['dep_name'] . '</option>';
                                                                            }
                                                                        }
                                                                    ?>
                                                            </select>


                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endif; ?>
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
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">
                                        <?php if(mysqli_num_rows($result_select_user) > 0): ?>
                                        <?php while($row = mysqli_fetch_assoc($result_select_user)): ?>
                                        <tr>
                                            <td>
                                                <?php echo $row['ann_id']; ?>
                                            </td>
                                            <td><?php echo $row['dep_name']; ?></td>
                                            <td>
                                                <?php echo $row['start_date']; ?>
                                            </td>
                                            <td>
                                                <?php echo $row['end_date']; ?>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($row['description']); ?>
                                                <?php if (!empty($row['files'])): ?>
                                                <br>
                                                <a href="<?php echo $row['files']; ?>" target="_blank">
                                                    View
                                                </a>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php
                                                        if ($row['ann_status'] == 1) {
                                                            echo '<span class="badge bg-label-success">Active</span>';
                                                        } elseif ($row['ann_status'] == 0) {
                                                            echo '<span class="badge bg-label-danger">Inactive</span>';
                                                        } elseif ($row['ann_status'] == 2) {
                                                            echo '<span class="badge bg-label-secondary">Expired</span>';
                                                        }
                                                        ?>
                                            </td>
                                            <td>
                                                <?php
                                                    if ($row['ann_status'] == 2) {
                                                        echo '<span class="badge bg-label-secondary">Expired</span>';
                                                    } elseif ($row['ann_status'] == 1) {
                                                        echo '<button class="btn btn-sm btn-danger dep_status-toggle"
                                                                data-id="'.$row['ann_id'].'" data-dep_status="0">Inactive</button>';
                                                    } else {
                                                        echo '<button class="btn btn-sm btn-success dep_status-toggle"
                                                                data-id="'.$row['ann_id'].'" data-dep_status="1">Active</button>';
                                                    }
                                                    ?>
                                            </td>

                                        </tr>
                                        <?php endwhile; ?>
                                        <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No records found</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- DYNAMIC PAGINATION START -->
                    <div class="d-flex justify-content-center my-3">
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm">
                                <!-- Previous Button -->
                                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                                    <a class="page-link" href="?page=<?= $page-1 ?>"><i
                                            class="bx bx-chevrons-left"></i></a>
                                </li>

                                <!-- Page Numbers -->
                                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                </li>
                                <?php endfor; ?>

                                <!-- Next Button -->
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

        <script>
        document.addEventListener("DOMContentLoaded", function() {
            const dep_statusButtons = document.querySelectorAll(".dep_status-toggle");
            dep_statusButtons.forEach(button => {
                button.addEventListener("click", function() {
                    const userId = this.dataset.id;
                    const newdep_status = this.dataset.dep_status;
                    const dep_statusText = newdep_status == 1 ? "activate" : "deactivate";

                    Swal.fire({
                        title: `Are you sure?`,
                        text: `You are about to ${dep_statusText} this announcement.`,
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Yes, confirm",
                        cancelButtonText: "Cancel",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href =
                                `announcement_active.php?ann_id=${userId}&dep_status=${newdep_status}`;
                        }
                    });
                });
            });
        });
        </script>


        <script>
        $(document).ready(function() {
            function searchAnnouncements() {
                $.ajax({
                    url: "announcement_search.php",
                    type: "POST",
                    data: {
                        ann_id: $("#AnnoSearch").val(),
                        startdate: $("#StartDate").val(),
                        enddate: $("#EndDate").val(),
                        department: $("#role").val()
                    },
                    success: function(data) {
                        $("tbody.table-border-bottom-0").html(data);

                        // Reattach SweetAlert for status buttons
                        $(".dep_status-toggle").off("click").on("click", function() {
                            const userId = $(this).data("id");
                            const newdep_status = $(this).data("dep_status");
                            const dep_statusText = newdep_status == 1 ? "activate" :
                                "deactivate";

                            Swal.fire({
                                title: `Are you sure?`,
                                text: `You are about to ${dep_statusText} this announcement.`,
                                icon: "warning",
                                showCancelButton: true,
                                confirmButtonText: "Yes, confirm",
                                cancelButtonText: "Cancel",
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href =
                                        `announcement_active.php?ann_id=${userId}&dep_status=${newdep_status}`;
                                }
                            });
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error:", error);
                    }
                });
            }

            // Trigger search on button click
            $("#searchBtn").click(function(e) {
                e.preventDefault();
                searchAnnouncements();
            });

            // Optional: trigger search on Enter key for Announcement ID
            //$("#AnnoSearch").keypress(function(e) {
            //if (e.which == 13) {
            s //earchAnnouncements();
            //}
            //});
        });
        </script>


    </div>
</body>

<?php
}
?>