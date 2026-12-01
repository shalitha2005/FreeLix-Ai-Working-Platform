<?php
session_start();
require_once '../../app/config/db_connect.php';

// only log in client
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'client') {
    header("Location: ../login.php");
    exit();
}

$message = '';
$msg_type = '';
$clientID = $_SESSION['user_id'];

// i use this add new payment 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['make_payment'])) {
    $assignmentID = (int)$_POST['assignmentID'];
    $amount = trim($_POST['amount']);

    if ($amount <= 0) {
        $message = "Invalid payment amount.";
        $msg_type = "danger";
    } else {
        // inserting a payment
        $sql = "INSERT INTO Payments (AssignmentID, Amount, PaymentStatus) VALUES (?, ?, 'Completed')";
        $stmt = sqlsrv_query($conn, $sql, array($assignmentID, $amount));

        if ($stmt) {
            $message = "Payment of LKR " . number_format($amount, 2) . " successful! (System automatically checks if project is fully paid)";
            $msg_type = "success";
        } else {
            $message = "Error processing payment.";
            $msg_type = "danger";
        }
    }
}

// show payment details in 
$sql = "SELECT pa.AssignmentID, p.ProjectID, p.Title AS ProjectTitle, 
               u.FullName AS FreelancerName, pr.BidAmount AS TotalContractValue,
               (SELECT ISNULL(SUM(Amount), 0) FROM Payments WHERE AssignmentID = pa.AssignmentID AND PaymentStatus = 'Completed') AS TotalPaid,
               dbo.fn_GetRemainingBalance(pa.AssignmentID) AS RemainingBalance,
               p.Status AS ProjectStatus
        FROM ProjectAssignments pa
        JOIN Projects p ON pa.ProjectID = p.ProjectID
        JOIN Users u ON pa.FreelancerID = u.UserID
        JOIN Proposals pr ON pa.ProjectID = pr.ProjectID AND pa.FreelancerID = pr.FreelancerID
        WHERE p.ClientID = ? AND p.Status != 'Cancelled'
        ORDER BY pa.AssignedDate DESC";
        
$stmt = sqlsrv_query($conn, $sql, array($clientID));

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>Payment Management</h2>
<p style="color: #666; margin-bottom: 20px;">Manage payments for your assigned projects and track outstanding balances.</p>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card">
    <h3>Project Payments Overview</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>Project</th>
                <th>Freelancer</th>
                <th>Contract Value</th>
                <th>Total Paid</th>
                <th>Remaining</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $hasAssignments = false;
            while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): 
                $hasAssignments = true;
                $remaining = $row['RemainingBalance'];
            ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($row['ProjectTitle']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['FreelancerName']); ?></td>
                <td>LKR <?php echo number_format($row['TotalContractValue'], 2); ?></td>
                <td style="color: #28a745; font-weight:bold;">LKR <?php echo number_format($row['TotalPaid'], 2); ?></td>
                <td style="color: <?php echo ($remaining > 0) ? '#dc3545' : '#28a745'; ?>; font-weight:bold;">
                    LKR <?php echo number_format($remaining, 2); ?>
                </td>
                <td>
                    <span class="badge <?php echo ($row['ProjectStatus'] == 'Completed') ? 'badge-client' : 'badge-manager'; ?>">
                        <?php echo $row['ProjectStatus']; ?>
                    </span>
                </td>
                <td>
                    <?php if ($remaining > 0): ?>
                        <!-- form -->
                        <form method="POST" action="" style="display:flex; gap:5px; align-items:center;">
                            <input type="hidden" name="assignmentID" value="<?php echo $row['AssignmentID']; ?>">
                            <input type="number" name="amount" step="0.01" max="<?php echo $remaining; ?>" placeholder="Amount" required style="width: 100px; padding: 5px;">
                            <button type="submit" name="make_payment" class="btn btn-primary btn-sm">Pay</button>
                        </form>
                    <?php else: ?>
                        <span style="color:#28a745; font-size:12px; font-weight:bold;">Fully Paid</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>

            <?php if (!$hasAssignments): ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: #999;">No assigned projects found. Accept a proposal first!</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../../app/views/footer.php'; ?>