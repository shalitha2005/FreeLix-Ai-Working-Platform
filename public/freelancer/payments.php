<?php
session_start();
require_once '../../app/config/db_connect.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'freelancer') {
    header("Location: ../login.php");
    exit();
}

$freelancerID = $_SESSION['user_id'];

// get balance and payment
$sql = "SELECT pa.AssignmentID, p.Title AS ProjectTitle, u.FullName AS ClientName, 
               pr.BidAmount AS TotalContractValue,
               (SELECT ISNULL(SUM(Amount), 0) FROM Payments WHERE AssignmentID = pa.AssignmentID AND PaymentStatus = 'Completed') AS TotalReceived,
               dbo.fn_GetRemainingBalance(pa.AssignmentID) AS RemainingBalance,
               p.Status AS ProjectStatus
        FROM ProjectAssignments pa
        JOIN Projects p ON pa.ProjectID = p.ProjectID
        JOIN Users u ON p.ClientID = u.UserID
        JOIN Proposals pr ON pa.ProjectID = pr.ProjectID AND pa.FreelancerID = pr.FreelancerID
        WHERE pa.FreelancerID = ?
        ORDER BY pa.AssignedDate DESC";
$stmt = sqlsrv_query($conn, $sql, array($freelancerID));

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>My Earnings</h2>
<p style="color: #666; margin-bottom: 20px;">Track payments received from clients for your completed work.</p>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Project</th>
                <th>Client</th>
                <th>Contract Value</th>
                <th>Amount Received</th>
                <th>Pending Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $hasAssignments = false;
            while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): 
                $hasAssignments = true;
            ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($row['ProjectTitle']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['ClientName']); ?></td>
                <td>LKR <?php echo number_format($row['TotalContractValue'], 2); ?></td>
                <td style="color: #28a745; font-weight:bold;">LKR <?php echo number_format($row['TotalReceived'], 2); ?></td>
                <td style="color: <?php echo ($row['RemainingBalance'] > 0) ? '#dc3545' : '#28a745'; ?>; font-weight:bold;">
                    LKR <?php echo number_format($row['RemainingBalance'], 2); ?>
                </td>
                <td>
                    <span class="badge <?php echo ($row['ProjectStatus'] == 'Completed') ? 'badge-client' : 'badge-manager'; ?>">
                        <?php echo $row['ProjectStatus']; ?>
                    </span>
                </td>
            </tr>
            <?php endwhile; ?>

            <?php if (!$hasAssignments): ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #999;">No earnings yet. Once a client accepts your proposal, it will show here.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../../app/views/footer.php'; ?>