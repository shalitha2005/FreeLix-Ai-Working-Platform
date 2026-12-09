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

// Handle Project Status Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_project_status'])) {
    $projectId = (int)$_POST['project_id'];
    $newStatus = trim($_POST['status']);

    if (!empty($projectId) && !empty($newStatus)) {
        $updateSql = "UPDATE Projects SET Status = ? WHERE ProjectID = ?";
        $updateStmt = sqlsrv_query($conn, $updateSql, array($newStatus, $projectId));
        
        if ($updateStmt) {
            $message = "Project status updated successfully!";
            $msg_type = "success";
        } else {
            $message = "Error updating project status.";
            $msg_type = "danger";
        }
    }
}

// Fetch all projects securely
$projectsSql = "SELECT p.ProjectID, p.Title, p.Status, p.CreatedAt, u.FullName AS ClientName 
                FROM Projects p 
                LEFT JOIN Users u ON p.ClientID = u.UserID 
                ORDER BY p.CreatedAt DESC";
$projectsStmt = sqlsrv_query($conn, $projectsSql);

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>Monitor Projects</h2>
<p style="color: #666; margin-bottom: 20px;">Oversee all active, pending, and completed projects on the platform.</p>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="content-grid">
    <div class="card" style="grid-column: 1 / -1;">
        <h3>All Projects</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Project ID</th>
                    <th>Title</th>
                    <th>Client Name</th>
                    <th>Status</th>
                    <th>Created Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if($projectsStmt): ?>
                    <?php while($row = sqlsrv_fetch_array($projectsStmt, SQLSRV_FETCH_ASSOC)): ?>
                    <tr>
                        <td>#<?php echo $row['ProjectID']; ?></td>
                        <td><?php echo htmlspecialchars($row['Title']); ?></td>
                        <td><?php echo htmlspecialchars($row['ClientName'] ?? 'Unknown'); ?></td>
                        <td>
                            <span class="badge badge-<?php echo strtolower($row['Status']); ?>">
                                <?php echo htmlspecialchars($row['Status']); ?>
                            </span>
                        </td>
                        <td>
                            <?php 
                            if ($row['CreatedAt'] instanceof DateTime) {
                                echo $row['CreatedAt']->format('Y-m-d');
                            } else {
                                echo date('Y-m-d', strtotime($row['CreatedAt']));
                            }
                            ?>
                        </td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="project_id" value="<?php echo $row['ProjectID']; ?>">
                                <select name="status" onchange="this.form.submit()" style="padding: 4px; border-radius: 4px;">
                                    <option value="Open" <?php echo $row['Status'] == 'Open' ? 'selected' : ''; ?>>Open</option>
                                    <option value="In Progress" <?php echo $row['Status'] == 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                                    <option value="Completed" <?php echo $row['Status'] == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="Cancelled" <?php echo $row['Status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                                <input type="hidden" name="update_project_status" value="1">
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6">No projects found or database error.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../../app/views/footer.php'; ?>
