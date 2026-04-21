<?php
session_start();
if(!isset($_SESSION['userID'])){
    exit;
}
include("include/db.php");

$leave_id = $_POST['leavetype'];
$query = "SELECT leave_name FROM leave_type WHERE leave_id = '$leave_id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$leave_name = $row['leave_name'];
?>

<?php if (stripos($leave_name, 'Short') !== false || stripos($leave_name, 'Half') !== false): ?>
<div class="row g-6">
    <div class="col-md-6">
        <label for="startdate" class="form-label">Leave Date</label>
        <input class="form-control" type="date" id="startdate" name="startdate" />
        <small id="error-startdate" class="text-danger"></small>
    </div>
    <div class="col-md-6">
        <label for="session" class="form-label">Session</label>
        <select class="form-select" id="session" name="session">
            <option value="">Select Session</option>
            <?php if (stripos($leave_name, 'Short') !== false): ?>
            <option value="Morning">Morning (8.30 - 10.30 AM)</option>
            <option value="Evening">Evening (3.30 - 5.30 PM)</option>
            <?php else: ?>
            <option value="Morning">Morning (8.30 AM - 1.30 PM)</option>
            <option value="Evening">Evening (12.30 - 5.30 PM)</option>
            <?php endif; ?>
        </select>
        <small id="error-session" class="text-danger"></small>
    </div>
</div>
<?php else: ?>
<div class="row g-6">
    <div class="col-md-6">
        <label for="startdate" class="form-label">Leave Date Start</label>
        <input class="form-control" type="date" id="startdate" name="startdate" />
        <small id="error-startdate" class="text-danger"></small>
    </div>
    <div class="col-md-6">
        <label for="enddate" class="form-label">Leave End Date</label>
        <input class="form-control" type="date" id="enddate" name="enddate" />
        <small id="error-enddate" class="text-danger"></small>
    </div>
</div>
<?php endif; ?>

<div class="row g-6 mt-2">
    <div class="col-md-12">
        <label for="reason" class="form-label">Reason</label>
        <textarea rows="3" class="form-control" id="reason" name="reason" placeholder="Reason"></textarea>
        <small id="error-reason" class="text-danger"></small>
    </div>
    <div class="col-md-12 mt-3">
        <label for="formFile" class="form-label">File upload (if applicable)</label>
        <input class="form-control" type="file" id="file" name="file" />
    </div>
</div>

<div class="mt-6">
    <button type="button" id="submitBtn" class=" btn btn-primary me-3">Leave Request</button>
</div>