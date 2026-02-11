<?php
session_start();
include("include/db.php");

if (!isset($_SESSION['userID'])) {
    echo '<tr><td colspan="6" class="text-center">Unauthorized Access</td></tr>';
    exit;
}

// Helper function for formatting details
function formatLogDetails($details) {
    return nl2br(htmlspecialchars($details));
}

$search = $_POST['user_id'] ?? ''; // Can be log_id or user_id
$searchStart = $_POST['startdate'] ?? '';
$searchEnd = $_POST['enddate'] ?? '';
$searchEmail = $_POST['email'] ?? '';
$searchName = $_POST['name'] ?? '';
$searchActionType = $_POST['action_type'] ?? '';

$params = [];
$types = "";

$sql = "SELECT ul.id as log_id, ul.user_id, ul.action_type, ul.inquiry_id, 
               ul.details, ul.created_at,
               CONCAT(u.f_name, ' ', u.l_name) as username, u.email as user_email
        FROM user_logs ul 
        LEFT JOIN users u ON ul.user_id = u.user_id
        WHERE 1=1";

if (!empty($search)) {
    $sql .= " AND (ul.id = ? OR ul.user_id = ?)";
    $params[] = $search;
    $params[] = $search;
    $types .= "ii";
}
if (!empty($searchStart)) {
    $sql .= " AND DATE(ul.created_at) >= ?";
    $params[] = $searchStart;
    $types .= "s";
}
if (!empty($searchEnd)) {
    $sql .= " AND DATE(ul.created_at) <= ?";
    $params[] = $searchEnd;
    $types .= "s";
}
if (!empty($searchEmail)) {
    $sql .= " AND u.email LIKE ?";
    $params[] = "%" . $searchEmail . "%";
    $types .= "s";
}
if (!empty($searchName)) {
    $sql .= " AND CONCAT(u.f_name, ' ', u.l_name) LIKE ?";
    $params[] = "%" . $searchName . "%";
    $types .= "s";
}
if (!empty($searchActionType)) {
    $sql .= " AND ul.action_type = ?";
    $params[] = $searchActionType;
    $types .= "s";
}

$sql .= " ORDER BY ul.id DESC";

$stmt = $conn->prepare($sql);

if ($stmt) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();

    $output = '';
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $action = strtolower($row['action_type']);
            $badge_class = 'bg-label-info'; // Blue for other actions
            if (str_contains($action, 'create') || str_contains($action, 'add')) {
                $badge_class = 'bg-label-success'; // Green
            } elseif (str_contains($action, 'delete') || str_contains($action, 'remove') || str_contains($action, 'reject')) {
                $badge_class = 'bg-label-danger'; // Red
            } elseif (str_contains($action, 'update') || str_contains($action, 'edit') || str_contains($action, 'process')) {
                $badge_class = 'bg-label-warning'; // Orange
            }

            $details = $row['details'];
            $details_html = '';
            if (strlen($details) > 150) {
                $short_details = htmlspecialchars(substr($details, 0, 150)) . '...';
                $full_details = formatLogDetails($details);
                $details_html = '<div class="details-short">' . $short_details . '</div>' .
                                '<div class="details-full" style="display: none;">' . $full_details . '</div>' .
                                '<a href="#" class="toggle-details" style="color: #007bff; font-size: 12px; text-decoration: none;">Show More</a>';
            } else {
                $details_html = '<div>' . formatLogDetails($details) . '</div>';
            }

            $inquiry_id_html = !empty($row['inquiry_id']) 
                ? '<div style="font-weight: 500; color: #495057;">#' . htmlspecialchars($row['inquiry_id']) . '</div>'
                : '<span style="color: #6c757d; font-style: italic;">N/A</span>';

            $output .= '
            <tr>
                <td><div style="font-weight: 600; color: #007bff;">#' . htmlspecialchars($row['log_id']) . '</div></td>
                <td class="user-action-combined">
                    <div class="user-info-section">
                        <h6 style="margin: 0 0 2px 0; font-size: 14px; font-weight: 600; color: #333;">' . htmlspecialchars($row['username'] ?: 'Unknown User') . '</h6>
                        <small style="color: #6c757d; font-size: 12px; display: block;">ID: ' . htmlspecialchars($row['user_id']) . '</small>
                        ' . (!empty($row['user_email']) ? '<small style="color: #6c757d; font-size: 11px; display: block;">' . htmlspecialchars($row['user_email']) . '</small>' : '') . '
                    </div>
                    <div class="action-section" style="margin-top: 8px;">
                        <span class="badge ' . $badge_class . '">' . htmlspecialchars($row['action_type']) . '</span>
                    </div>
                </td>
                <td>' . $inquiry_id_html . '</td>
                <td><div class="details-container" style="max-width: 250px;">' . $details_html . '</div></td>
                <td>
                    <div style="font-size: 12px; line-height: 1.4;">
                        <div style="font-weight: 500;">' . date('M d, Y', strtotime($row['created_at'])) . '</div>
                        <div style="color: #6c757d;">' . date('h:i:s A', strtotime($row['created_at'])) . '</div>
                    </div>
                </td>
                <td class="actions">
                    <div class="action-buttons-group">
                        <button type="button" class="action-btn view-btn view-log-btn" data-log-id="' . $row['log_id'] . '" data-user-id="' . $row['user_id'] . '" data-username="' . htmlspecialchars($row['username'] ?: 'Unknown User') . '" data-user-email="' . htmlspecialchars($row['user_email'] ?: '') . '" data-action-type="' . htmlspecialchars($row['action_type']) . '" data-inquiry-id="' . htmlspecialchars($row['inquiry_id'] ?: '') . '" data-details="' . htmlspecialchars($row['details'] ?: '') . '" data-created-at="' . htmlspecialchars($row['created_at']) . '" title="View Log Details">
                            <i class="bx bx-show"></i>
                        </button>
                    </div>
                </td>
            </tr>';
        }
    } else {
        $output = '<tr><td colspan="6" class="text-center" style="padding: 40px; text-align: center; color: #666;"><i class="bx bx-info-circle" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>No activity logs found matching your criteria.</td></tr>';
    }
    $stmt->close();
    echo $output;
} else {
    echo '<tr><td colspan="6" class="text-center">Query preparation failed: ' . htmlspecialchars($conn->error) . '</td></tr>';
}
?>