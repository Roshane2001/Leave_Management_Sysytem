<?php

session_start();

if(!$_SESSION['userID']){
    header('location: login.php');
}else{

include("include/db.php");

$user_name_login = $_SESSION['Username'];

// Query to fetch roles
$query_select_user = "SELECT * FROM role_table";
$result_select_user = mysqli_query($conn, $query_select_user);

// Optional: Show error if query fails
if (!$result_select_user) {
    die("Query Failed: " . mysqli_error($conn));
}

?>
<html>

<head>
    <?php include('include/header.php'); ?>
    <title>Role Table</title>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php include('include/side-nav.php'); ?>
            <div class="layout-page">
                <?php include("include/top-navbar.php"); ?>
                <div class="content-wrapper">

                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h3>Role Table</h3>
                        <div class="card">
                            <div class="table-responsive text-nowrap">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Role Id</th>
                                            <th>Role Name</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">
                                        <?php if(mysqli_num_rows($result_select_user) > 0): ?>
                                        <?php while($row_select_user = mysqli_fetch_assoc($result_select_user)): ?>
                                        <tr>
                                            <td><?= $row_select_user['role_id']; ?></td>
                                            <td><?= $row_select_user['role_name']; ?></td>
                                            <td>
                                                <?php if($row_select_user['role_status'] == 1): ?>
                                                <button class="btn btn-sm btn-success status-toggle"
                                                    data-id="<?= $row_select_user['role_id']; ?>" data-status="0">
                                                    Active
                                                </button>
                                                <?php else: ?>
                                                <button class="btn btn-sm btn-danger status-toggle"
                                                    data-id="<?= $row_select_user['role_id']; ?>" data-status="1">
                                                    Inactive
                                                </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                        <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="text-center">There is no record</td>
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

        <script>
        document.addEventListener("DOMContentLoaded", function() {
            const statusButtons = document.querySelectorAll(".status-toggle");
            statusButtons.forEach(button => {
                button.addEventListener("click", function() {
                    const roleId = this.dataset.id;
                    const newStatus = this.dataset.status;
                    const statusText = newStatus == 1 ? "activate" : "deactivate";

                    Swal.fire({
                        title: `Are you sure?`,
                        text: `You are about to ${statusText} this role.`,
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Yes, confirm",
                        cancelButtonText: "Cancel",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href =
                                `role_active.php?role_id=${roleId}&role_status=${newStatus}`;
                        }
                    });
                });
            });
        });
        </script>

    </div>
</body>

</html>

<?php } ?>