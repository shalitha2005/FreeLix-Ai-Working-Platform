<?php
session_start();
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: ../login.php");
    exit();
}
// include header (i use this another file)
require_once '../../app/views/header.php';
// same thins above header
require_once '../../app/views/sidebar.php';
?>

<!-- main content showing -->
<h2>Admin Control Panel</h2>
<p style="margin-top: 10px; color: #666;">Welcome back, <?php echo $_SESSION['full_name']; ?>. Here is your overview.</p>

<!-- sample card show type for Ai project -->
<div style="display: flex; gap: 20px; margin-top: 30px;">
    <div style="background:white; padding:20px; border-radius:8px; width:250px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
        <h3 style="color:#0056b3;">Total Users</h3>
        <p style="font-size:24px; font-weight:bold;">20</p>
    </div>
    <div style="background:white; padding:20px; border-radius:8px; width:250px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
        <h3 style="color:#28a745;">Active Projects</h3>
        <p style="font-size:24px; font-weight:bold;">6</p>
    </div>
</div>

<?php
// Footer including
require_once '../../app/views/footer.php';
?>