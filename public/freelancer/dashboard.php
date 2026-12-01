<?php
session_start();
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'freelancer') {
    header("Location: ../login.php");
    exit();
}
require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>Freelancer Dashboard</h2>
<p style="color: #666; margin-bottom: 20px;">Welcome back, <?php echo $_SESSION['full_name']; ?>. Let's find your next project.</p>

<div style="display: flex; gap: 20px; margin-top: 20px;">
    <div class="card" style="width: 300px;">
        <h3>Find Projects</h3>
        <p style="margin-bottom: 15px; font-size: 14px;">Browse open AI projects and submit proposals.</p>
        <a href="browse_projects.php" class="btn btn-primary" style="text-decoration: none; display:inline-block; text-align:center;">Browse Projects</a>
    </div>
    <div class="card" style="width: 300px;">
        <h3>My Proposals</h3>
        <p style="margin-bottom: 15px; font-size: 14px;">Check the status of your submitted proposals.</p>
        <a href="my_proposals.php" class="btn btn-primary" style="text-decoration: none; display:inline-block; text-align:center;">View Proposals</a>
    </div>
</div>

<?php require_once '../../app/views/footer.php'; ?>