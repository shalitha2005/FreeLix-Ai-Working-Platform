<?php
session_start();
// log only manager
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'manager') {
    header("Location: ../login.php");
    exit();
}
require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>Manager Dashboard</h2>
<p style="color: #666; margin-bottom: 20px;">Welcome back, <?php echo $_SESSION['full_name']; ?>. Here is your overview.</p>

<div style="display: flex; gap: 20px; margin-top: 20px;">
    <div class="card" style="width: 300px;">
        <h3>System Reports</h3>
        <p style="margin-bottom: 15px; font-size: 14px;">View platform statistics, payments, and project summaries.</p>
        <a href="reports.php" class="btn btn-primary" style="text-decoration: none; display:inline-block; text-align:center;">View Reports</a>
    </div>
</div>

<?php require_once '../../app/views/footer.php'; ?>