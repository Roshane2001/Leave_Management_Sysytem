<?php
session_start();
if (!$_SESSION['userID']) {
    header('location: login.php');
    exit;
}
include("include/db.php");

if (!isset($_GET['id'])) {
    header('location: leave_type_list.php');
    exit;
}

$leave_id = (int)$_GET['id'];
$query = "SELECT * FROM leave_type WHERE leave_id = $leave_id";
$result = mysqli_query($conn, $query);
$leave = mysqli_fetch_assoc($result);

if (!$leave) {
    header('location: leave_type_list.php');
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <?php include('include/header.php'); ?>
    <title>Edit Leave Type</title>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <?php include('include/side-nav.php'); ?>
            <div class="content-wrapper">
                <?php include("include/top-navbar.php"); ?>

                <div class="container-xxl flex-grow-1 container-p-y">
                    <h3>Edit Leave Type</h3>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-6">
                                <div class="card-body pt-4">
                                    <form id="editLeaveTypeForm">
                                        <input type="hidden" name="leaveid" id="leaveid"
                                            value="<?php echo $leave['leave_id']; ?>">
                                        <div class="row g-6">
                                            <div class="col-md-6">
                                                <label for="leave_name" class="form-label">Leave Name</label>
                                                <input class="form-control" type="text" id="leave_name"
                                                    name="leave_name"
                                                    value="<?php echo htmlspecialchars($leave['leave_name']); ?>" />
                                                <small id="error-leave_name" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="description" class="form-label">Leave Description</label>
                                                <input class="form-control" type="text" name="description"
                                                    id="description"
                                                    value="<?php echo htmlspecialchars($leave['description']); ?>" />
                                                <small id="error-description" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="days" class="form-label">Leave Days Count</label>
                                                <input class="form-control" type="text" name="days" id="days"
                                                    value="<?php echo $leave['days']; ?>" />
                                                <small id="error-days" class="text-danger"></small>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="is_pro_rated" class="form-label">Quota Type</label>
                                                <select class="form-select" id="is_pro_rated" name="is_pro_rated">
                                                    <option value="1"
                                                        <?php echo $leave['is_pro_rated'] == 1 ? 'selected' : ''; ?>>
                                                        Quarter Based (Pro-rated)</option>
                                                    <option value="0"
                                                        <?php echo $leave['is_pro_rated'] == 0 ? 'selected' : ''; ?>>
                                                        Full Amount (Not Pro-rated)</option>
                                                </select>
                                                <small id="error-is_pro_rated" class="text-danger"></small>
                                            </div>
                                        </div>

                                        <!-- Quarter based inputs -->
                                        <div id="quarter_inputs_container" class="row g-6 mt-3"
                                            <?php echo $leave['is_pro_rated'] == 0 ? 'style="display: none;"' : ''; ?>>
                                            <div class="col-md-3">
                                                <label for="q1_days" class="form-label">Q1 Joiner (100%)</label>
                                                <input class="form-control" type="text" id="q1_days" name="q1_days"
                                                    value="<?php echo number_format($leave['q1_days'] ?? 0, 1); ?>" />
                                            </div>
                                            <div class="col-md-3">
                                                <label for="q2_days" class="form-label">Q2 Joiner (75%)</label>
                                                <input class="form-control" type="text" id="q2_days" name="q2_days"
                                                    value="<?php echo number_format($leave['q2_days'] ?? 0, 1); ?>" />
                                            </div>
                                            <div class="col-md-3">
                                                <label for="q3_days" class="form-label">Q3 Joiner (50%)</label>
                                                <input class="form-control" type="text" id="q3_days" name="q3_days"
                                                    value="<?php echo number_format($leave['q3_days'] ?? 0, 1); ?>" />
                                            </div>
                                            <div class="col-md-3">
                                                <label for="q4_days" class="form-label">Q4 Joiner (25%)</label>
                                                <input class="form-control" type="text" id="q4_days" name="q4_days"
                                                    value="<?php echo number_format($leave['q4_days'] ?? 0, 1); ?>" />
                                            </div>
                                        </div>

                                        <div class="mt-6">
                                            <button type="button" id="updateBtn" class="btn btn-primary me-3">Update
                                                Leave Type</button>
                                            <a href="leave_type_list.php" class="btn btn-outline-secondary">Cancel</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php include('include/footer.php'); ?>
            </div>
        </div>
    </div>

    <?php include('include/script.php'); ?>
    <script>
    $(document).ready(function() {
        // Handle visibility of quarter inputs
        $('#is_pro_rated').on('change', function() {
            if ($(this).val() == "1") {
                $('#quarter_inputs_container').fadeIn();
            } else {
                $('#quarter_inputs_container').hide();
            }
        });

        // Auto-calculate suggested values if total days changes
        $('#days').on('input', function() {
            const totalDays = parseFloat($(this).val()) || 0;
            if ($('#is_pro_rated').val() == "1") {
                $('#q1_days').val((Math.round((totalDays * 1.0) * 2) / 2).toFixed(1));
                $('#q2_days').val((Math.round((totalDays * 0.75) * 2) / 2).toFixed(1));
                $('#q3_days').val((Math.round((totalDays * 0.50) * 2) / 2).toFixed(1));
                $('#q4_days').val((Math.round((totalDays * 0.25) * 2) / 2).toFixed(1));
            }
        });

        $('#updateBtn').click(function() {
            let isValid = true;
            $('small.text-danger').text("");

            const leave_name = $('#leave_name').val().trim();
            const description = $('#description').val().trim();
            const days = $('#days').val().trim();

            if (leave_name === "") {
                $('#error-leave_name').text("Leave name is required.");
                isValid = false;
            }
            if (description === "") {
                $('#error-description').text("Description is required.");
                isValid = false;
            }
            if (days === "" || isNaN(days) || parseFloat(days) < 0) {
                $('#error-days').text("A valid number of days is required.");
                isValid = false;
            }

            if (isValid) {
                $.post("leave_type_list_update.php", {
                        leaveid: $('#leaveid').val(),
                        leave_name: leave_name,
                        description: description,
                        days: days,
                        is_pro_rated: $('#is_pro_rated').val(),
                        q1_days: $('#q1_days').val(),
                        q2_days: $('#q2_days').val(),
                        q3_days: $('#q3_days').val(),
                        q4_days: $('#q4_days').val()
                    })
                    .done(function(data) {
                        if (data.trim() == "yes") {
                            Swal.fire({
                                title: "Updated",
                                text: "Leave type has been updated successfully",
                                icon: "success"
                            }).then(() => {
                                window.location.href = 'leave_type_list.php';
                            });
                        } else {
                            Swal.fire({
                                title: "Error",
                                text: "Failed to update data: " + data,
                                icon: "error"
                            });
                        }
                    });
            }
        });
    });
    </script>
</body>

</html>