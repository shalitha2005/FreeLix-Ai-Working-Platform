<?php
session_start();
require_once '../../app/config/db_connect.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// --- Generate Statistics ---

// 1. Total Users
$userCountSql = "SELECT COUNT(*) as total FROM Users";
$userCountStmt = sqlsrv_query($conn, $userCountSql);
$userCount = sqlsrv_fetch_array($userCountStmt, SQLSRV_FETCH_ASSOC)['total'];

// 2. Total Projects
$projectCountSql = "SELECT COUNT(*) as total FROM Projects";
$projectCountStmt = sqlsrv_query($conn, $projectCountSql);
$projectCount = sqlsrv_fetch_array($projectCountStmt, SQLSRV_FETCH_ASSOC)['total'];

// 3. Total Revenue (Sum of completed payments)
$revenueSql = "SELECT SUM(Amount) as total FROM Payments WHERE Status = 'Completed'";
$revenueStmt = sqlsrv_query($conn, $revenueSql);
$revenue = sqlsrv_fetch_array($revenueStmt, SQLSRV_FETCH_ASSOC)['total'];
$revenue = $revenue ? $revenue : 0; // Handle null if no completed payments

// 4. Pending Projects
$pendingSql = "SELECT COUNT(*) as total FROM Projects WHERE Status = 'Open' OR Status = 'In Progress'";
$pendingStmt = sqlsrv_query($conn, $pendingSql);
$pendingProjects = sqlsrv_fetch_array($pendingStmt, SQLSRV_FETCH_ASSOC)['total'];

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>System Reports & Analytics</h2>
<p style="color: #666; margin-bottom: 20px;">Overview of platform statistics, financials, and activity.</p>

<div class="content-grid">
    <!-- Stat Cards -->
    <div class="card" style="background: #e3f2fd; border-left: 5px solid #1976d2;">
        <h3 style="color: #1565c0; margin-top: 0;">Total Users</h3>
        <h1 style="font-size: 3rem; margin: 10px 0;"><?php echo $userCount; ?></h1>
        <p>Registered clients, freelancers, and admins.</p>
    </div>

    <div class="card" style="background: #e8f5e9; border-left: 5px solid #2e7d32;">
        <h3 style="color: #2e7d32; margin-top: 0;">Total Projects</h3>
        <h1 style="font-size: 3rem; margin: 10px 0;"><?php echo $projectCount; ?></h1>
        <p>Projects created across the platform.</p>
    </div>

    <div class="card" style="background: #fff3e0; border-left: 5px solid #ef6c00;">
        <h3 style="color: #e65100; margin-top: 0;">Total Revenue</h3>
        <h1 style="font-size: 3rem; margin: 10px 0;">$<?php echo number_format($revenue, 2); ?></h1>
        <p>From successfully completed payments.</p>
    </div>

    <div class="card" style="background: #fce4ec; border-left: 5px solid #c2185b;">
        <h3 style="color: #c2185b; margin-top: 0;">Active/Pending Projects</h3>
        <h1 style="font-size: 3rem; margin: 10px 0;"><?php echo $pendingProjects; ?></h1>
        <p>Projects currently open or in progress.</p>
    </div>
</div>

<div class="content-grid" style="margin-top: 20px;">
    <div class="card" style="grid-column: 1 / -1;">
        <h3>Export Data</h3>
        <p>Download detailed platform reports for your records.</p>
        <button class="btn btn-primary" onclick="alert('Report generation feature is under development.');" style="margin-right: 10px;">Download Users Report (CSV)</button>
        <button class="btn btn-primary" onclick="alert('Report generation feature is under development.');">Download Financial Report (CSV)</button>
    </div>
</div>

<?php require_once '../../app/views/footer.php'; ?>
