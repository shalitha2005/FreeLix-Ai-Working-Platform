<?php
session_start();
require_once '../../app/config/db_connect.php';

// log only for manager
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'manager') {
    header("Location: ../login.php");
    exit();
}


$freelancerSql = "SELECT * FROM vw_FreelancerProjectSummary";
$freelancerStmt = sqlsrv_query($conn, $freelancerSql);

$paymentSql = "SELECT * FROM vw_ProjectPaymentSummary";
$paymentStmt = sqlsrv_query($conn, $paymentSql);

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>Manager Reports</h2>
<p style="color: #666; margin-bottom: 20px;">View platform reports and statistics.</p>

<!-- Payment Summary -->
<div class="card" style="margin-bottom: 30px;">
    <h3>Financial Report: Project Payment Summary</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>Project</th>
                <th>Client</th>
                <th>Freelancer</th>
                <th>Total Paid</th>
                <th>Remaining</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = sqlsrv_fetch_array($paymentStmt, SQLSRV_FETCH_ASSOC)): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($row['ProjectTitle']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['ClientName']); ?></td>
                <td><?php echo htmlspecialchars($row['FreelancerName']); ?></td>
                <td style="color:#28a745; font-weight:bold;">LKR <?php echo number_format($row['TotalPaid'], 2); ?></td>
                <td style="color:<?php echo ($row['RemainingBalance'] > 0) ? '#dc3545' : '#28a745'; ?>; font-weight:bold;">
                    LKR <?php echo number_format($row['RemainingBalance'], 2); ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Freelancer Summary -->
<div class="card">
    <h3>Operational Report: Freelancer Project Summary</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>Freelancer Name</th>
                <th>Project Title</th>
                <th>Project Status</th>
                <th>Assigned Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = sqlsrv_fetch_array($freelancerStmt, SQLSRV_FETCH_ASSOC)): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($row['FreelancerName']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['ProjectTitle']); ?></td>
                <td>
                    <span class="badge <?php echo ($row['ProjectStatus'] == 'Completed') ? 'badge-client' : 'badge-manager'; ?>">
                        <?php echo $row['ProjectStatus']; ?>
                    </span>
                </td>
                <td><?php echo $row['AssignedDate']->format('Y-m-d'); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../../app/views/footer.php'; ?>
