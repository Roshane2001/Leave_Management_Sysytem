<?php

session_start();

if(!$_SESSION['userID']){
    header('location: login.php');
} else {

include("include/db.php");

$user_name_login = $_SESSION['Username'];

// Correct SQL query
$query_select_user = "SELECT * FROM department";
$result_select_user = mysqli_query($conn, $query_select_user);

// Optional: Show error if query fails
if (!$result_select_user) {
    die("Query Failed: " . mysqli_error($conn));
}

?>

<head>
    <?php include('include/header.php'); ?>
    <title>Department Table</title>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php include('include/side-nav.php'); ?>
            <div class="layout-page">


                <?php include("include/top-navbar.php"); ?>
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h3>Department Table</h3>
                        <div class="card">
                            <div class="table-responsive text-nowrap">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Name</th>
                                            <th>E-mail</th>
                                            <th>Phone Number</th>
                                            <th>Extension</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">

                                        <?php if(mysqli_num_rows($result_select_user) > 0): ?>
                                        <?php while($row_select_user = mysqli_fetch_assoc($result_select_user)): ?>
                                        <tr>
                                            <td><?= $row_select_user['dep_id']; ?></td>
                                            <td><?= $row_select_user['dep_name']; ?></td>
                                            <td><?= $row_select_user['dep_email']; ?></td>
                                            <td><?= $row_select_user['dep_number']; ?></td>
                                            <td><?= $row_select_user['dep_extension']; ?></td>
                                            <td>
                                                <?php if($row_select_user['dep_status'] == 1): ?>
                                                <span class="badge bg-label-success">Active</span>
                                                <?php else: ?>
                                                <span class="badge bg-label-danger">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if($row_select_user['dep_status'] == 1): ?>
                                                <button class="btn btn-sm btn-danger dep_status-toggle"
                                                    data-id="<?= $row_select_user['dep_id']; ?>" data-dep_status="0">
                                                    Inactive
                                                </button>
                                                <?php else: ?>
                                                <button class="btn btn-sm btn-success dep_status-toggle"
                                                    data-id="<?= $row_select_user['dep_id']; ?>" data-dep_status="1">
                                                    Active
                                                </button>
                                                <?php endif; ?>
                                                <button class="btn btn-sm btn-primary editBtn"
                                                    data-id="<?= $row_select_user['dep_id']; ?>">
                                                    Edit
                                                </button>

                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                        <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">There is no record</td>
                                        </tr>
                                        <?php endif; ?>

                                    </tbody>
                                </table>
                                <!-- Department Edit Modal -->
                                <div class="modal fade" id="editDepModal" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form id="editDepForm">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Department</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="dep_id" id="edit_dep_id">

                                                    <div class="mb-3">
                                                        <label for="edit_dep_name" class="form-label">Department
                                                            Name</label>
                                                        <input type="text" class="form-control" name="dep_name"
                                                            id="edit_dep_name" required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="edit_dep_email" class="form-label">Department
                                                            Email</label>
                                                        <input type="email" class="form-control" name="dep_email"
                                                            id="edit_dep_email" required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="edit_dep_number" class="form-label">Phone
                                                            Number</label>
                                                        <input type="text" class="form-control" name="dep_number"
                                                            id="edit_dep_number" required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="edit_dep_extension"
                                                            class="form-label">Extension</label>
                                                        <input type="text" class="form-control" name="dep_extension"
                                                            id="edit_dep_extension">
                                                    </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">Update</button>
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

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

            // ✅ Handle Active/Inactive toggle
            const dep_statusButtons = document.querySelectorAll(".dep_status-toggle");
            dep_statusButtons.forEach(button => {
                button.addEventListener("click", function() {
                    const userId = this.dataset.id;
                    const newdep_status = this.dataset.dep_status;
                    const dep_statusText = newdep_status == 1 ? "activate" : "deactivate";

                    Swal.fire({
                        title: `Are you sure?`,
                        text: `You are about to ${dep_statusText} this department.`,
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Yes, confirm",
                        cancelButtonText: "Cancel",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href =
                                `department_active.php?dep_id=${userId}&dep_status=${newdep_status}`;
                        }
                    });
                });
            });

            // ✅ Handle Edit button
            const editButtons = document.querySelectorAll(".editBtn");
            editButtons.forEach(button => {
                button.addEventListener("click", function() {
                    const depId = this.dataset.id;

                    // Load department data via AJAX
                    fetch(`get_department.php?dep_id=${depId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === "inactive") {
                                Swal.fire("Blocked",
                                    "Inactive department cannot be edited.", "error");
                            } else {
                                // Fill form fields
                                document.getElementById("edit_dep_id").value = data.dep_id;
                                document.getElementById("edit_dep_name").value = data
                                    .dep_name;
                                document.getElementById("edit_dep_email").value = data
                                    .dep_email;
                                document.getElementById("edit_dep_number").value = data
                                    .dep_number;
                                document.getElementById("edit_dep_extension").value = data
                                    .dep_extension;

                                // Show modal
                                new bootstrap.Modal(document.getElementById("editDepModal"))
                                    .show();
                            }
                        });
                });
            });

            // ✅ Handle Update Submit
            document.getElementById("editDepForm").addEventListener("submit", function(e) {
                e.preventDefault();

                const formData = new FormData(this);

                fetch("department_update.php", {
                        method: "POST",
                        body: formData
                    })
                    .then(response => response.text())
                    .then(result => {
                        // Get modal instance
                        const editModal = bootstrap.Modal.getInstance(document.getElementById(
                            "editDepModal"));

                        if (result.trim() === "yes") {
                            // ✅ Close modal
                            if (editModal) {
                                editModal.hide();
                            }

                            // ✅ Show success alert and reload
                            Swal.fire("Updated!", "Department updated successfully.", "success")
                                .then(() => location.reload());

                        } else if (result.trim() === "inactive") {
                            if (editModal) {
                                editModal.hide();
                            }
                            Swal.fire("Blocked", "Inactive department cannot be updated.", "error");

                        } else {
                            Swal.fire("Error", "Update failed. Try again.", "error");
                        }
                    })
                    .catch(() => {
                        Swal.fire("Error", "Something went wrong. Please try again.", "error");
                    });
            });

        });
        </script>

    </div>

</body>

<?php
}
?>