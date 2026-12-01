<?php
session_start();
require_once '../../app/config/db_connect.php';

// only for freelancer
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'freelancer') {
    header("Location: ../login.php");
    exit();
}

// get open project in database
$sql = "SELECT p.ProjectID, p.Title, p.Description, p.Budget, p.PostedDate, u.FullName AS ClientName 
        FROM Projects p 
        JOIN Users u ON p.ClientID = u.UserID 
        WHERE p.Status = 'Open' 
        ORDER BY p.PostedDate DESC";
$stmt = sqlsrv_query($conn, $sql);

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<style>
    .projects-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 25px; margin-top: 20px; }
    .project-card { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; transition: all 0.3s ease; display: flex; flex-direction: column; }
    .project-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); border-color: #cbd5e1; }
    .project-card h3 { color: #1e293b; font-size: 18px; margin-bottom: 10px; line-height: 1.4; }
    .project-card .client { color: #64748b; font-size: 13px; margin-bottom: 15px; }
    .project-card .desc { color: #475569; font-size: 14px; margin-bottom: 20px; flex-grow: 1; }
    .project-card .footer { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 15px; }
    .project-card .budget { color: #059669; font-weight: 700; font-size: 16px; }
    .project-card .btn-view { background: #2563eb; color: white; text-decoration: none; padding: 8px 15px; border-radius: 6px; font-size: 13px; font-weight: 600; transition: 0.3s; }
    .project-card .btn-view:hover { background: #1d4ed8; }
</style>

<h2>Browse Available Projects</h2>
<p style="color: #666; margin-bottom: 20px;">Find AI projects that match your skills and submit a proposal.</p>

<div class="projects-grid">
    <?php 
    $hasProjects = false;
    while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): 
        $hasProjects = true;
    ?>
    <div class="project-card">
        <h3><?php echo htmlspecialchars($row['Title']); ?></h3>
        <p class="client">Posted by: <strong><?php echo htmlspecialchars($row['ClientName']); ?></strong></p>
        <p class="desc"><?php echo substr(htmlspecialchars($row['Description']), 0, 100) . '...'; ?></p>
        <div class="footer">
            <span class="budget">LKR <?php echo number_format($row['Budget'], 2); ?></span>
            <!-- project Id assignt to proposal -->
            <a href="submit_proposal.php?id=<?php echo $row['ProjectID']; ?>" class="btn-view">Submit Proposal</a>
        </div>
    </div>
    <?php endwhile; ?>

    <?php if (!$hasProjects): ?>
        <div style="grid-column: 1 / -1; background: white; padding: 40px; text-align: center; border-radius: 12px; border: 1px dashed #cbd5e1;">
            <h3 style="color: #64748b; margin-bottom: 10px;">No open projects available at the moment.</h3>
            <p style="color: #94a3b8; font-size: 14px;">Please check back later for new opportunities.</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../../app/views/footer.php'; ?>