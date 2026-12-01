<?php
session_start();
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'client') {
    header("Location: ../login.php");
    exit();
}
require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>Client Dashboard</h2>
<p style="color: #666; margin-bottom: 20px;">Welcome back, <?php echo $_SESSION['full_name']; ?>. Manage your AI projects here.</p>

<div style="display: flex; gap: 20px; margin-top: 20px;">
    <div class="card" style="width: 300px;">
        <h3>Post New Project</h3>
        <p style="margin-bottom: 15px; font-size: 14px;">Have an AI idea? Post a project and find the right freelancer.</p>
        <a href="post_project.php" class="btn btn-primary" style="text-decoration: none; display:inline-block; text-align:center;">Post a Project</a>
    </div>
</div>

<?php require_once '../../app/views/footer.php'; ?>