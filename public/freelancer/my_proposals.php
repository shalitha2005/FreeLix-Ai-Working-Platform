<?php
session_start();
require_once '../../app/config/db_connect.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'freelancer') {
    header("Location: ../login.php");
    exit();
}

$freelancerID = $_SESSION['user_id'];

$sql = "SELECT pr.ProposalID, pr.BidAmount, pr.CoverLetter, pr.Status AS ProposalStatus, pr.SubmittedDate,
               p.ProjectID, p.Title AS ProjectTitle, p.Budget AS ProjectBudget, p.Status AS ProjectStatus,
               u.FullName AS ClientName
        FROM Proposals pr
        JOIN Projects p ON pr.ProjectID = p.ProjectID
        JOIN Users u ON p.ClientID = u.UserID
        WHERE pr.FreelancerID = ?
        ORDER BY pr.SubmittedDate DESC";
$stmt = sqlsrv_query($conn, $sql, array($freelancerID));

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>My Proposals</h2>
<p style="color: #666; margin-bottom: 20px;">Track the status of the proposals you have submitted to clients.</p>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Project Title</th>
                <th>Client</th>
                <th>My Bid</th>
                <th>Project Budget</th>
                <th>Status</th>
                <th>Submitted Date</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $hasProposals = false;
            while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): 
                $hasProposals = true;
            ?>
            <tr>
                <td>
                    <strong><?php echo htmlspecialchars($row['ProjectTitle']); ?></strong><br>
                    <small style="color:#666;">Project Status: <?php echo $row['ProjectStatus']; ?></small>
                </td>
                <td><?php echo htmlspecialchars($row['ClientName']); ?></td>
                <td style="font-weight:bold; color:#0056b3;">LKR <?php echo number_format($row['BidAmount'], 2); ?></td>
                <td>LKR <?php echo number_format($row['ProjectBudget'], 2); ?></td>
                <td>
                    <?php 
                        $badgeClass = 'badge-admin'; // Pending (Yellow)
                        if ($row['ProposalStatus'] == 'Accepted') $badgeClass = 'badge-client'; 
                        if ($row['ProposalStatus'] == 'Rejected') $badgeClass = 'badge-freelancer'; 
                    ?>
                    <span class="badge <?php echo $badgeClass; ?>"><?php echo $row['ProposalStatus']; ?></span>
                </td>
                <td><?php echo $row['SubmittedDate']->format('Y-m-d'); ?></td>
            </tr>
            <?php endwhile; ?>

            <?php if (!$hasProposals): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #999;">You haven't submitted any proposals yet. <a href="browse_projects.php" style="color:#0056b3;">Find Projects</a></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../../app/views/footer.php'; ?>