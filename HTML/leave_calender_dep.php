<?php
session_start();

if(!$_SESSION['userID']){
    header('location: login.php');
    exit;
}

include("include/db.php");

$user_id_login = $_SESSION['userID'];
$user_name_login = $_SESSION['Username'];

// Get user's department ID
$dep_id = null;
$dep_query = "SELECT dep_id FROM users WHERE user_id = ? LIMIT 1";
$dep_stmt = $conn->prepare($dep_query);
if ($dep_stmt) {
    $dep_stmt->bind_param("i", $user_id_login);
    $dep_stmt->execute();
    $dep_result = $dep_stmt->get_result();
    if ($dep_row = $dep_result->fetch_assoc()) {
        $dep_id = $dep_row['dep_id'];
    }
    $dep_stmt->close();
}

if ($dep_id === null) {
    die("Error: Could not determine the user's department.");
}
?>
<html>

<head>
    <?php include('include/header.php'); ?>
    <title>Leave Calender</title>
    <style>
    #calendarTable {
        border-collapse: collapse;
        width: 100%;
        background-color: #fdfdfd;
    }

    #calendarTable thead th {
        background: #374662ff;
        color: white;
        padding: 10px;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 13px;
    }

    #calendarTable td {
        height: 80px;
        vertical-align: top;
        padding: 6px;
        font-size: 14px;
        border: 1px solid #dee2e6;
        transition: background 0.2s ease-in-out;
    }

    #calendarTable td:hover {
        background-color: #e9f5ff;
        cursor: pointer;
    }

    #calendarTable td.table-success {
        background-color: #ecf1f0ff !important;
        border-radius: 6px;
        font-weight: bold;
    }

    #calendarTable td:nth-child(1) {
        color: #dc3545;
        font-weight: 600;
    }

    #calendarTable td:nth-child(7) {
        color: #0d6efd;
        font-weight: 600;
    }

    .leave-badge {
        display: block;
        margin-top: 4px;
        padding: 2px 6px;
        font-size: 11px;
        font-weight: 600;
        color: #fff;
        background-color: #35dc54ff;
        border-radius: 12px;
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
                        <h3>Leave Calendar</h3>
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <button id="prevMonth" class="btn btn-outline-primary btn-sm">&lt;</button>
                                        <button id="nextMonth" class="btn btn-outline-primary btn-sm">&gt;</button>
                                    </div>
                                    <h6 id="monthYear" class="mb-0"></h6>
                                    <div>
                                        <button id="todayBtn" class="btn btn-primary btn-sm">Today</button>
                                    </div>
                                </div>

                                <table class="table table-bordered text-center mb-0" id="calendarTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Sun</th>
                                            <th>Mon</th>
                                            <th>Tue</th>
                                            <th>Wed</th>
                                            <th>Thu</th>
                                            <th>Fri</th>
                                            <th>Sat</th>
                                        </tr>
                                    </thead>
                                    <tbody id="calendarBody"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Leave Details Modal -->
                    <div class="modal fade" id="leaveModal" tabindex="-1" aria-labelledby="leaveModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="leaveModalLabel">Leave Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body" id="leaveModalContent">
                                    <em>Click a date to view leave details.</em>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary btn-sm"
                                        data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Calendar JS -->
                    <script>
                    (function() {
                        const monthYear = document.getElementById('monthYear');
                        const calendarBody = document.getElementById('calendarBody');
                        const prevBtn = document.getElementById('prevMonth');
                        const nextBtn = document.getElementById('nextMonth');
                        const todayBtn = document.getElementById('todayBtn');
                        const userDepId = <?php echo json_encode($dep_id); ?>;

                        let viewDate = new Date();

                        function renderCalendar(date) {
                            const year = date.getFullYear();
                            const month = date.getMonth();

                            monthYear.textContent = date.toLocaleString(undefined, {
                                month: 'long',
                                year: 'numeric'
                            });

                            const firstDay = new Date(year, month, 1);
                            const lastDay = new Date(year, month + 1, 0);
                            const startDay = firstDay.getDay();
                            const totalDays = lastDay.getDate();

                            calendarBody.innerHTML = '';

                            fetch(`get_leave_count_dep.php?year=${year}&month=${month + 1}&dep_id=${userDepId}`)
                                .then(res => res.json())
                                .then(data => {
                                    const counts = data.success ? data.counts : {};
                                    let row = document.createElement('tr');

                                    // empty cells before first day
                                    for (let i = 0; i < startDay; i++) {
                                        row.appendChild(document.createElement('td'));
                                    }

                                    for (let day = 1, cellIndex = startDay; day <= totalDays; day++,
                                        cellIndex++) {
                                        if (cellIndex % 7 === 0) {
                                            calendarBody.appendChild(row);
                                            row = document.createElement('tr');
                                        }

                                        const td = document.createElement('td');
                                        const dateStr =
                                            `${year}-${String(month + 1).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
                                        let leaveCount = counts[dateStr] ? counts[dateStr] : 0;

                                        td.innerHTML =
                                            `<div><strong>${day}</strong></div>
                                            ${leaveCount > 0 ? `<span class="leave-badge">${leaveCount} leave(s)</span>` : ''}`;

                                        // highlight today
                                        const today = new Date();
                                        if (day === today.getDate() && month === today.getMonth() && year ===
                                            today
                                            .getFullYear()) {
                                            td.classList.add('table-success');
                                        }

                                        td.dataset.date = dateStr;
                                        td.style.cursor = "pointer";
                                        td.addEventListener('click', () => fetchLeaveDetails(dateStr));

                                        row.appendChild(td);
                                    }

                                    // fill trailing empty cells
                                    while (row.children.length < 7) {
                                        row.appendChild(document.createElement('td'));
                                    }
                                    calendarBody.appendChild(row);
                                });
                        }

                        prevBtn.addEventListener('click', () => {
                            viewDate = new Date(viewDate.getFullYear(), viewDate.getMonth() - 1, 1);
                            renderCalendar(viewDate);
                        });
                        nextBtn.addEventListener('click', () => {
                            viewDate = new Date(viewDate.getFullYear(), viewDate.getMonth() + 1, 1);
                            renderCalendar(viewDate);
                        });
                        todayBtn.addEventListener('click', () => {
                            viewDate = new Date();
                            renderCalendar(viewDate);
                        });

                        renderCalendar(viewDate);

                        function fetchLeaveDetails(date) {
                            const leaveModal = new bootstrap.Modal(document.getElementById('leaveModal'));
                            const leaveModalContent = document.getElementById('leaveModalContent');

                            leaveModalContent.innerHTML = `<em>Loading...</em>`;
                            leaveModal.show();

                            fetch(`get_leave_details_dep.php?date=${date}&dep_id=${userDepId}`)
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        leaveModalContent.innerHTML = `
                                <strong>Date:</strong> ${date}<br>
                                <strong>Leave Count:</strong> ${data.count}<br>
                                <ul>
                                    ${data.details.map(item => `<li>${item.user} - ${item.reason}</li>`).join('')}
                                </ul>
                            `;
                                    } else {
                                        leaveModalContent.innerHTML = `<em>No leaves on ${date}</em>`;
                                    }
                                })
                                .catch(error => {
                                    console.error("Error fetching leave details:", error);
                                    leaveModalContent.innerHTML =
                                        `<span class="text-danger">Error loading data.</span>`;
                                });
                        }
                    })();
                    </script>

                    <?php include('include/script.php'); ?>
                    <?php include('include/footer.php'); ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>