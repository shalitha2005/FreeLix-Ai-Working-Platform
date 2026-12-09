<?php
session_start();
require_once '../../app/config/db_connect.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = '';
$msg_type = '';

// Handle Payment Status Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $paymentId = (int)$_POST['payment_id'];
    $newStatus = trim($_POST['status']);

    if (!empty($paymentId) && !empty($newStatus)) {
        $updateSql = "UPDATE Payments SET Status = ? WHERE PaymentID = ?";
        $updateStmt = sqlsrv_query($conn, $updateSql, array($newStatus, $paymentId));
        
        if ($updateStmt) {
            $message = "Payment status updated successfully!";
            $msg_type = "success";
        } else {
            $message = "Error updating payment status.";
            $msg_type = "danger";
        }
    }
}

// Fetch all payments securely
$paymentsSql = "SELECT p.PaymentID, p.ProjectID, p.Amount, p.Status, p.PaymentDate, u.FullName AS ClientName 
                FROM Payments p 
                LEFT JOIN Users u ON p.ClientID = u.UserID 
                ORDER BY p.PaymentDate DESC";
$paymentsStmt = sqlsrv_query($conn, $paymentsSql);

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>Manage Payments</h2>
<p style="color: #666; margin-bottom: 20px;">View, monitor, and update all platform transactions.</p>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="content-grid">
    <div class="card" style="grid-column: 1 / -1;">
        <h3>Recent Payments</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Payment ID</th>
                    <th>Project ID</th>
                    <th>Client Name</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if($paymentsStmt): ?>
                    <?php while($row = sqlsrv_fetch_array($paymentsStmt, SQLSRV_FETCH_ASSOC)): ?>
                    <tr>
                        <td>#<?php echo $row['PaymentID']; ?></td>
                        <td><?php echo $row['ProjectID']; ?></td>
                        <td><?php echo htmlspecialchars($row['ClientName'] ?? 'Unknown Client'); ?></td>
                        <td>$<?php echo number_format($row['Amount'], 2); ?></td>
                        <td>
                            <?php 
                            if ($row['PaymentDate'] instanceof DateTime) {
                                echo $row['PaymentDate']->format('Y-m-d');
                            } else {
                                echo date('Y-m-d', strtotime($row['PaymentDate']));
                            }
                            ?>
                        </td>
                        <td>
                            <span class="badge badge-<?php echo strtolower($row['Status']); ?>">
                                <?php echo htmlspecialchars($row['Status']); ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="payment_id" value="<?php echo $row['PaymentID']; ?>">
                                <select name="status" onchange="this.form.submit()" style="padding: 4px; border-radius: 4px;">
                                    <option value="Pending" <?php echo $row['Status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="Completed" <?php echo $row['Status'] == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="Failed" <?php echo $row['Status'] == 'Failed' ? 'selected' : ''; ?>>Failed</option>
                                </select>
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7">No payments found or database error.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../app/views/footer.php'; ?>
