<?php
include('db.php'); // Make sure your db.php defines $conn

// Fetch operation table data
$query_operation_table = "SELECT * FROM operation_table LIMIT 1";
$result_operation_table = mysqli_query($conn, $query_operation_table);

// Check if query was successful
if($result_operation_table && mysqli_num_rows($result_operation_table) > 0){
    $operation = mysqli_fetch_assoc($result_operation_table);
} else {
    // Default values if table is empty or query fails
    $operation = [
        'phone_no' => 'N/A',
        'website_name' => '#',
        'address' => 'N/A',
        'company_email' => 'N/A'
    ];
}
?>

<!-- Footer -->
<footer class="content-footer footer bg-footer-theme">
    <div class="container-xxl py-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">

            <!-- Left: Company Info -->
            <div class="text-center text-md-start mb-2 mb-md-0">
                <span><strong>Company Name:</strong> <?php echo $operation['company_name']; ?></span> |
                <span><strong>Phone:</strong> <?php echo $operation['phone_no']; ?></span> |
                <span><strong>Website:</strong> <a href="https://<?php echo $operation['website_name']; ?>"
                        target="_blank"><?php echo $operation['website_name']; ?></a></span> |
                <span><strong>Address:</strong> <?php echo $operation['address']; ?></span> |
                <span><strong>Email:</strong> <?php echo $operation['company_email']; ?></span>
            </div>

            <!-- Right: Copyright >
            <div class="text-center text-md-end">
                &copy; <script>
                document.write(new Date().getFullYear());
                </script>, made with ❤️ by
                <a href="https://themeselection.com" target="_blank" class="footer-link">ThemeSelection</a>
            </div-->

        </div>
    </div>
</footer>