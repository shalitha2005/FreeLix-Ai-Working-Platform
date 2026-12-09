<?php
session_start();
require_once '../../app/config/db_connect.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT p.PaymentID, p.Amount, p.PaymentStatus, p.PaymentDate, 
               pr.Title AS ProjectTitle, uf.FullName AS FreelancerName, uc.FullName AS ClientName
        FROM Payments p
        JOIN ProjectAssignments pa ON p.AssignmentID = pa.AssignmentID
        JOIN Projects pr ON pa.ProjectID = pr.ProjectID
        JOIN Users uf ON pa.FreelancerID = uf.UserID
        JOIN Users uc ON pr.ClientID = uc.UserID
        ORDER BY p.PaymentDate DESC";
$stmt = sqlsrv_query($conn, $sql);

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>Manage Payments</h2>
<p style="color: #666; margin-bottom: 20px;">View all financial transactions on the platform.</p>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Payment ID</th>
                <th>Project</th>
                <th>Client</th>
                <th>Freelancer</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
            <tr>
                <td>#<?php echo $row['PaymentID']; ?></td>
                <td><strong><?php echo htmlspecialchars($row['ProjectTitle']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['ClientName']); ?></td>
                <td><?php echo htmlspecialchars($row['FreelancerName']); ?></td>
                <td style="color:#28a745; font-weight:bold;">LKR <?php echo number_format($row['Amount'], 2); ?></td>
                <td>
                    <span class="badge <?php echo ($row['PaymentStatus'] == 'Completed' ? 'badge-client' : 'badge-admin'); ?>">
                        <?php echo $row['PaymentStatus']; ?>
                    </span>
                </td>
                <td><?php echo $row['PaymentDate']->format('Y-m-d H:i'); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../../app/views/footer.php'; ?>
