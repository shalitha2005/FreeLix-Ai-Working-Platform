<?php
session_start();
require_once '../../app/config/db_connect.php';

// only for admin
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// get freelancer summary by DB
$freelancerSql = "SELECT * FROM vw_FreelancerProjectSummary";
$freelancerStmt = sqlsrv_query($conn, $freelancerSql);

//show summary using databse
$paymentSql = "SELECT * FROM vw_ProjectPaymentSummary";
$paymentStmt = sqlsrv_query($conn, $paymentSql);

$statsSql = "SELECT 
    (SELECT COUNT(*) FROM Users WHERE UserRole = 'Freelancer') AS TotalFreelancers,
    (SELECT COUNT(*) FROM Users WHERE UserRole = 'Client') AS TotalClients,
    (SELECT COUNT(*) FROM Projects) AS TotalProjects,
    (SELECT COUNT(*) FROM Proposals) AS TotalProposals";
$statsStmt = sqlsrv_query($conn, $statsSql);
$stats = sqlsrv_fetch_array($statsStmt, SQLSRV_FETCH_ASSOC);

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>System Reports & Analytics</h2>
<p style="color: #666; margin-bottom: 20px;">Monitor platform activities, financial summaries, and project statuses.</p>

<!-- card style -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
    <div class="card" style="text-align: center;">
        <h4 style="color: #666;">Freelancers</h4>
        <h1 style="color: #0056b3; margin-top: 10px;"><?php echo $stats['TotalFreelancers']; ?></h1>
    </div>
    <div class="card" style="text-align: center;">
        <h4 style="color: #666;">Clients</h4>
        <h1 style="color: #28a745; margin-top: 10px;"><?php echo $stats['TotalClients']; ?></h1>
    </div>
    <div class="card" style="text-align: center;">
        <h4 style="color: #666;">Total Projects</h4>
        <h1 style="color: #ffc107; margin-top: 10px;"><?php echo $stats['TotalProjects']; ?></h1>
    </div>
    <div class="card" style="text-align: center;">
        <h4 style="color: #666;">Total Proposals</h4>
        <h1 style="color: #dc3545; margin-top: 10px;"><?php echo $stats['TotalProposals']; ?></h1>
    </div>
</div>

<!--show on payment summary -->
<div class="card" style="margin-bottom: 30px;">
    <h3>Financial Report: Project Payment Summary (View Usage)</h3>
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
            