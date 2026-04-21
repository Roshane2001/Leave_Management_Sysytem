<?php
include("include/db.php");

$searchUserId = $_POST['user_id'] ?? '';
$searchEmp = $_POST['emp_no'] ?? '';
$searchEmail = $_POST['email'] ?? '';
$searchPhone = $_POST['phone'] ?? '';
$searchName = $_POST['name'] ?? '';
$searchRole = $_POST['role'] ?? '';
$searchEmpStatus = $_POST['emp_status'] ?? '';
$searchDepId = $_POST['dep_id'] ?? '';

$query = "SELECT users.*, role_table.role_name 
          FROM users 
          LEFT JOIN role_table ON users.role_id = role_table.role_id 
          WHERE 1=1";

if (!empty($searchUserId)) {
    $query .= " AND users.user_id LIKE '%" . mysqli_real_escape_string($conn, $searchUserId) . "%'";
}
if (!empty($searchEmp)) {
    $query .= " AND users.emp_no LIKE '%" . mysqli_real_escape_string($conn, $searchEmp) . "%'";
}
if (!empty($searchEmail)) {
    $query .= " AND users.email LIKE '%" . mysqli_real_escape_string($conn, $searchEmail) . "%'";
}
if (!empty($searchPhone)) {
    $query .= " AND users.phone_number LIKE '%" . mysqli_real_escape_string($conn, $searchPhone) . "%'";
}
if (!empty($searchName)) {
    $query .= " AND users.f_name LIKE '%" . mysqli_real_escape_string($conn, $searchName) . "%'";
}
if (!empty($searchRole)) {
    $query .= " AND users.role_id = '" . mysqli_real_escape_string($conn, $searchRole) . "'";
}
if ($searchEmpStatus !== '') {
    $query .= " AND users.emp_status = '" . mysqli_real_escape_string($conn, $searchEmpStatus) . "'";
}
if (!empty($searchDepId)) {
    $query .= " AND users.dep_id = '" . mysqli_real_escape_string($conn, $searchDepId) . "'";
}

$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

$output = '';
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $statusLabel = $row['status'] == 1 
            ? '<span class="badge bg-label-success">Active</span>'
            : '<span class="badge bg-label-danger">Inactive</span>';
$EMPstatusLabel = $row['emp_status'] == 0 
            ? '<span class="badge bg-label-warning">Probation</span>'
            : '<span class="badge bg-label-info">Permanent</span>';
        
        $userId = $row['user_id'];

        $output .= '
            <tr>
                <td>' . $userId . '</td>
                <td>' . $row['emp_no'] . '</td>
                <td>' . $row['f_name'] . '</td>
                <td>' . $row['email'] . '</td>
                <td>' . $row['phone_number'] . '</td>
                <td>' . $row['address'] . '</td>
                <td>' . $row['role_name'] . '</td>
                <td>' . $EMPstatusLabel . '</td>
                <td>' . $statusLabel . '</td>
                <td>
                    ' . ($row['status'] == 1 
                        ? '<button class="btn btn-sm btn-success status-toggle" data-id="' . $userId . '" data-status="0">Active</button>' 
                        : '<button class="btn btn-sm btn-danger status-toggle" data-id="' . $userId . '" data-status="1">Inactive</button>') . '
                    <button class="btn btn-sm btn-primary editBtn" id="editModalBtn' . $userId . '">Edit</button>
                </td>
            </tr>

            <!-- Edit Modal -->
            <div class="modal fade" id="editModal' . $userId . '">
                <div class="modal-dialog">
                    <form id="editUserForm' . $userId . '">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit User - ' . $userId . '</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="id" id="edit_id' . $userId . '" value="' . $userId . '">
                                <div class="mb-3">
                                    <label for="emp_no' . $userId . '" class="form-label">EMP NO:</label>
                                    <input type="text" name="emp_no" id="emp_no' . $userId . '" class="form-control" value="' . $row['emp_no'] . '">
                                    <small class="text-danger" id="error-emp_no' . $userId . '"></small>
                                </div>
                                <div class="mb-3">
                                    <label for="f_name' . $userId . '" class="form-label">Full Name</label>
                                    <input type="text" name="f_name" id="f_name' . $userId . '" class="form-control" value="' . $row['f_name'] . '">
                                    <small class="text-danger" id="error-f_name' . $userId . '"></small>
                                </div>
                                <div class="mb-3">
                                    <label for="email' . $userId . '" class="form-label">Email</label>
                                    <input type="email" name="email" id="email' . $userId . '" class="form-control" value="' . $row['email'] . '">
                                    <small class="text-danger" id="error-email' . $userId . '"></small>
                                </div>
                                <div class="mb-3">
                                    <label for="phone_number' . $userId . '" class="form-label">Phone Number</label>
                                    <input type="text" name="phone_number" id="phone_number' . $userId . '" class="form-control" value="' . $row['phone_number'] . '">
                                    <small class="text-danger" id="error-phone_number' . $userId . '"></small>
                                </div>
                                <div class="mb-3">
                                    <label for="address' . $userId . '" class="form-label">Address</label>
                                    <input type="text" name="address" id="address' . $userId . '" class="form-control" value="' . $row['address'] . '">
                                    <small class="text-danger" id="error-address' . $userId . '"></small>
                                </div>
                                <div class="mb-3">
                                    <label for="emp_status' . $userId . '" class="form-label">Employee Status</label>
                                    <select name="emp_status" id="emp_status' . $userId . '" class="form-select">
                                        <option value="0" ' . ($row['emp_status'] == 0 ? 'selected' : '') . '>Probation</option>
                                        <option value="1" ' . ($row['emp_status'] == 1 ? 'selected' : '') . '>Permanent</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="password' . $userId . '" class="form-label">Password</label>
                                    <input type="text" name="password" id="password' . $userId . '" class="form-control" value="' . $row['password'] . '">
                                    <small class="text-danger" id="error-password' . $userId . '"></small>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" id="submitBtn' . $userId . '">Update</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <script>
            $(document).ready(function() {
                $("#editModalBtn' . $userId . '").click(function() {
                    $("#password' . $userId . '").val(""); 
                    $("#editModal' . $userId . '").modal("show");
                });

                $("#submitBtn' . $userId . '").click(function() {
                    $("small.text-danger").text("");

                    var edit_id = $("#edit_id' . $userId . '").val().trim();
                    var emp_no = $("#emp_no' . $userId . '").val().trim();
                    var f_name = $("#f_name' . $userId . '").val().trim();
                    var email = $("#email' . $userId . '").val().trim();
                    var phone_number = $("#phone_number' . $userId . '").val().trim();
                    var address = $("#address' . $userId . '").val().trim();
                    var emp_status = $("#emp_status' . $userId . '").val();
                    var password = $("#password' . $userId . '").val().trim();

                    let isValid = true;

                    if (emp_no === "") { $("#error-emp_no' . $userId . '").text("EMP No is required"); isValid = false; }
                    if (f_name === "") { $("#error-f_name' . $userId . '").text("Full name is required"); isValid = false; }
                    if (email === "") { $("#error-email' . $userId . '").text("Email is required"); isValid = false; }
                    else if (!/^\S+@\S+\.\S+$/.test(email)) { $("#error-email' . $userId . '").text("Invalid email format"); isValid = false; }
                    if (phone_number === "") { $("#error-phone_number' . $userId . '").text("Phone number is required"); isValid = false; }
                    else if (!/^\d{9}$/.test(phone_number)) { $("#error-phone_number' . $userId . '").text("Enter valid 10-digit number"); isValid = false; }
                    if (address === "") { $("#error-address' . $userId . '").text("Address is required"); isValid = false; }
                    if (password !== "" && password.length < 6) { $("#error-password' . $userId . '").text("Password must be at least 6 characters"); isValid = false; }

                    if (isValid) {
                        $.post("updateuser.php", {
                            edit_id: edit_id,
                            emp_no: emp_no,
                            f_name: f_name,
                            email: email,
                            phone_number: phone_number,
                            address: address,
                            password: password,
                            emp_status: emp_status
                        }).done(function(data) {
                            if (data == "yes") {
                                $("#editModal' . $userId . '").modal("hide");
                                Swal.fire("UPDATED", "Data saved", "success").then(() => location.reload());
                            } else {
                                Swal.fire("ERROR", "Data not saved", "error");
                            }
                        });
                    }
                });
            });
            </script>
        ';
    }
} else {
    $output = '<tr><td colspan="9" class="text-center">No results found</td></tr>';
}

echo $output;