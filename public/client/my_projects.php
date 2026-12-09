<?php
session_start();
require_once '../../app/config/db_connect.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'client') {
    header("Location: ../login.php");
    exit();
}

$clientID = $_SESSION['user_id'];

$sql = "SELECT p.ProjectID, p.Title, p.Budget, p.Status, p.PostedDate,
               (SELECT COUNT(*) FROM Proposals WHERE ProjectID = p.ProjectID) AS ProposalCount
        FROM Projects p
        WHERE p.ClientID = ?
        ORDER BY p.PostedDate DESC";
$stmt = sqlsrv_query($conn, $sql, array($clientID));

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>My Projects</h2>
<p style="color: #666; margin-bottom: 20px;">View all the projects you have posted and their current status.</p>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Project Title</th>
                <th>Budget</th>
                <th>Posted Date</th>
                <th>Proposals</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $hasProjects = false;
            while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): 
                $hasProjects = true;
            ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($row['Title']); ?></strong></td>
                <td>LKR <?php echo number_format($row['Budget'], 2); ?></td>
                <td><?php echo $row['PostedDate']->format('Y-m-d'); ?></td>
                <td>
                    <?php if ($row['Status'] == 'Open'): ?>
                        <span class="badge badge-manager"><?php echo $row['ProposalCount']; ?> Received</span>
                    <?php else: ?>
                        <span class="badge badge-admin"><?php echo $row['ProposalCount']; ?> Received</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php 
                        $badgeClass = 'badge-admin';
                        if ($row['Status'] == 'In Progress') $badgeClass = 'badge-manager'; 
                        if ($row['Status'] == 'Completed') $badgeClass = 'badge-client'; 
                        if ($row['Status'] == 'Cancelled') $badgeClass = 'badge-freelancer'; 
                    ?>
                    <span class="badge <?php echo $badgeClass; ?>"><?php echo $row['Status']; ?></span>
                </td>
                <td>
                    <?php if ($row['Status'] == 'Open'): ?>
                        <a href="view_proposals.php" class="btn btn-primary btn-sm" style="text-decoration:none;">View Proposals</a>
                    <?php else: ?>
                        <span style="color:#999; font-size:12px;">-</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>

            <?php if (!$hasProjects): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #999;">You haven't posted any projects yet. <a href="post_project.php" style="color:#0056b3;">Post a Project</a></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../../app/views/footer.php'; ?>
