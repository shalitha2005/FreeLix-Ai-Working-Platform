<?php
session_start();
require_once '../../app/config/db_connect.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = '';
$msg_type = '';

// cancel that project
if (isset($_GET['cancel_id'])) {
    $projectID = (int)$_GET['cancel_id'];
    $sql = "UPDATE Projects SET Status = 'Cancelled' WHERE ProjectID = ?";
    $stmt = sqlsrv_query($conn, $sql, array($projectID));
    if ($stmt) {
        $message = "Project cancelled successfully.";
        $msg_type = "success";
    }
}

// use for get all project
$sql = "SELECT p.*, u.FullName AS ClientName FROM Projects p JOIN Users u ON p.ClientID = u.UserID ORDER BY p.PostedDate DESC";
$stmt = sqlsrv_query($conn, $sql);

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>Monitor Projects</h2>
<p style="color: #666; margin-bottom: 20px;">Oversee all projects posted on the platform.</p>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Project Title</th>
                <th>Client</th>
                <th>Budget</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
            <tr>
                <td><?php echo $row['ProjectID']; ?></td>
                <td><strong><?php echo htmlspecialchars($row['Title']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['ClientName']); ?></td>
                <td>LKR <?php echo number_format($row['Budget'], 2); ?></td>
                <td>
                    <span class="badge <?php echo ($row['Status'] == 'Open' ? 'badge-admin' : ($row['Status'] == 'In Progress' ? 'badge-manager' : 'badge-client')); ?>">
                        <?php echo $row['Status']; ?>
                    </span>
                </td>
                <td>
                    <?php if ($row['Status'] == 'Open' || $row['Status'] == 'In Progress'): ?>
                        <a href="monitor_projects.php?cancel_id=<?php echo $row['ProjectID']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Cancel this project?');">Cancel</a>
                    <?php else: ?>
                        <span style="color:#999; font-size:12px;">-</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php require_once '../../app/views/footer.php'; ?>
