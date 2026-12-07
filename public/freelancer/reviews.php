<?php
session_start();
require_once '../../app/config/db_connect.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'freelancer') {
    header("Location: ../login.php");
    exit();
}

$freelancerID = $_SESSION['user_id'];
$message = '';
$msg_type = '';


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_review'])) {
    $assignmentID = (int)$_POST['assignmentID'];
    $revieweeID = (int)$_POST['revieweeID']; 
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);

    if ($rating >= 1 && $rating <= 5 && !empty($comment)) {
        $checkSql = "SELECT ReviewID FROM Reviews WHERE AssignmentID = ? AND ReviewerID = ?";
        $checkStmt = sqlsrv_query($conn, $checkSql, array($assignmentID, $freelancerID));

        if (!sqlsrv_fetch_array($checkStmt, SQLSRV_FETCH_ASSOC)) {
            $sql = "INSERT INTO Reviews (AssignmentID, ReviewerID, RevieweeID, Rating, Comment) VALUES (?, ?, ?, ?, ?)";
            sqlsrv_query($conn, $sql, array($assignmentID, $freelancerID, $revieweeID, $rating, $comment));
            $message = "Review submitted successfully!";
            $msg_type = "success";
        } else {
            $message = "You already reviewed this client for this project.";
            $msg_type = "danger";
        }
    }
}


$receivedSql = "SELECT r.*, u.FullName AS ReviewerName, p.Title AS ProjectTitle
                FROM Reviews r
                JOIN Users u ON r.ReviewerID = u.UserID
                JOIN ProjectAssignments pa ON r.AssignmentID = pa.AssignmentID
                JOIN Projects p ON pa.ProjectID = p.ProjectID
                WHERE r.RevieweeID = ? ORDER BY r.ReviewDate DESC";
$receivedStmt = sqlsrv_query($conn, $receivedSql, array($freelancerID));


$reviewSql = "SELECT pa.AssignmentID, p.ClientID, p.Title AS ProjectTitle, u.FullName AS ClientName,
               (SELECT Rating FROM Reviews WHERE AssignmentID = pa.AssignmentID AND ReviewerID = ?) AS MyRating
              FROM ProjectAssignments pa
              JOIN Projects p ON pa.ProjectID = p.ProjectID
              JOIN Users u ON p.ClientID = u.UserID
              WHERE pa.FreelancerID = ? AND p.Status = 'Completed'";
$reviewStmt = sqlsrv_query($conn, $reviewSql, array($freelancerID, $freelancerID));

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>Reviews & Ratings</h2>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card" style="margin-bottom: 30px;">
    <h3>Reviews Received</h3>
    <table class="data-table">
        <thead>
            <tr><th>Project</th><th>Client</th><th>Rating</th><th>Comment</th><th>Date</th></tr>
        </thead>
        <tbody>
            <?php 
            $hasReceived = false;
            while($row = sqlsrv_fetch_array($receivedStmt, SQLSRV_FETCH_ASSOC)): 
                $hasReceived = true;
            ?>
            <tr>
                <td><?php echo htmlspecialchars($row['ProjectTitle']); ?></td>
                <td><?php echo htmlspecialchars($row['ReviewerName']); ?></td>
                <td><strong><?php echo $row['Rating']; ?> / 5</strong> ⭐</td>
                <td><?php echo htmlspecialchars($row['Comment']); ?></td>
                <td><?php echo $row['ReviewDate']->format('Y-m-d'); ?></td>
            </tr>
            <?php endwhile; ?>
            <?php if (!$hasReceived): ?>
                <tr><td colspan="5" style="text-align: center; color: #999;">No reviews received yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


<div class="card">
    <h3>Rate Your Clients</h3>
    <table class="data-table">
        <thead>
            <tr><th>Project</th><th>Client</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php 
            $hasToReview = false;
            while($row = sqlsrv_fetch_array($reviewStmt, SQLSRV_FETCH_ASSOC)): 
                $hasToReview = true;
            ?>
            <tr>
                <td><?php echo htmlspecialchars($row['ProjectTitle']); ?></td>
                <td><?php echo htmlspecialchars($row['ClientName']); ?></td>
                <td>
                    <?php if ($row['MyRating']): ?>
                        <span class="badge badge-client">Reviewed (<?php echo $row['MyRating']; ?> Stars)</span>
                    <?php else: ?>
                        <span class="badge badge-admin">Pending</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (!$row['MyRating']): ?>
                        <form method="POST" action="" style="display:flex; gap:5px;">
                            <input type="hidden" name="assignmentID" value="<?php echo $row['AssignmentID']; ?>">
                            <input type="hidden" name="revieweeID" value="<?php echo $row['ClientID']; ?>">
                            <select name="rating" required style="padding:5px;">
                                <option value="5">5</option><option value="4">4</option>
                                <option value="3">3</option><option value="2">2</option><option value="1">1</option>
                            </select>
                            <input type="text" name="comment" placeholder="Comment..." required style="padding:5px;">
                            <button type="submit" name="submit_review" class="btn btn-primary btn-sm">Submit</button>
                        </form>
                    <?php else: ?>
                        <span style="color:#999; font-size:12px;">Done</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php if (!$hasToReview): ?>
                <tr><td colspan="4" style="text-align: center; color: #999;">No completed projects to review.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../../app/views/footer.php'; ?>