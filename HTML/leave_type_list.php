<?php
session_start();
if (!isset($_SESSION['userID'])) {
    header('location: login.php');
    exit;
}
include("include/db.php");
?>
<!DOCTYPE html>
<html>

<head>
    <?php include('include/header.php'); ?>
    <title>Leave Types List</title>
</head>

<body>
    <!-- Content wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php include('include/side-nav.php'); ?>
            <div class="content-wrapper">
                <?php include("include/top-navbar.php"); ?>

                <!-- Content -->
                <div class="container-xxl flex-grow-1 container-p-y">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold">Leave Type List</h4>
                        <a href="leave_type_add.php" class="btn btn-primary">
                            <i class="bx bx-plus me-1"></i> Add New Leave Type
                        </a>
                    </div>

                    <div class="card">
                        <h5 class="card-header">Manage Leave Entitlements</h5>
                        <div class="table-responsive text-nowrap">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Leave Name</th>
                                        <th>Total Days</th>
                                        <th>Quota Type</th>
                                        <th>Q1 </th>
                                        <th>Q2 </th>
                                        <th>Q3 </th>
                                        <th>Q4 </th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    <?php
                                    $query = "SELECT * FROM leave_type ORDER BY leave_id DESC";
                                    $result = mysqli_query($conn, $query);
                                    if ($result && mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $is_pro_rated = (int)$row['is_pro_rated'];
                                            $status = (int)$row['leave_type_status'];
                                            ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($row['leave_name']); ?></strong></td>
                                        <td><span
                                                class="fw-semibold"><?php echo number_format($row['days'], 1); ?></span>
                                        </td>
                                        <td>
                                            <span
                                                class="badge <?php echo $is_pro_rated ? 'bg-label-info' : 'bg-label-secondary'; ?>">
                                                <?php echo $is_pro_rated ? 'Quarter Based' : 'Full Amount'; ?>
                                            </span>
                                        </td>
                                        <!-- Quarter Values -->
                                        <td><?php echo ($is_pro_rated) ? number_format($row['q1_days'] ?? 0, 1) : '-'; ?>
                                        </td>
                                        <td><?php echo ($is_pro_rated) ? number_format($row['q2_days'] ?? 0, 1) : '-'; ?>
                                        </td>
                                        <td><?php echo ($is_pro_rated) ? number_format($row['q3_days'] ?? 0, 1) : '-'; ?>
                                        </td>
                                        <td><?php echo ($is_pro_rated) ? number_format($row['q4_days'] ?? 0, 1) : '-'; ?>
                                        </td>
                                        <td>
                                            <span
                                                class="badge <?php echo $status == 1 ? 'bg-label-success' : 'bg-label-danger'; ?>">
                                                <?php echo $status == 1 ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown">
                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="leave_type_edit.php?id=<?php echo $row['leave_id']; ?>">
                                                        <i class="bx bx-edit-alt me-1"></i> Edit
                                                    </a>
                                                    <a class="dropdown-item text-danger"
                                                        href="leave_type_delet.php?id=<?php echo $row['leave_id']; ?>">
                                                        <i class="bx bx-trash me-1"></i> Delete
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='9' class='text-center'>No leave types found.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- / Content -->
                <?php include('include/footer.php'); ?>
            </div>
        </div>
    </div>
    <?php include('include/script.php'); ?>
</body>

</html>