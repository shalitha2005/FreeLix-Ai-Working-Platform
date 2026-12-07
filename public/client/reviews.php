<?php
session_start();
require_once '../../app/config/db_connect.php';

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'client') {
    header("Location: ../login.php");
    exit();
}

$message = '';
$msg_type = '';
$clientID = $_SESSION['user_id'];


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_review'])) {
    $assignmentID = (int)$_POST['assignmentID'];
    $revieweeID = (int)$_POST['revieweeID'];
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);

    if ($rating < 1 || $rating > 5 || empty($comment)) {
        $message = "Please provide a valid rating (1-5) and a comment.";
        $msg_type = "danger";
    } else {
        // view available review
        $checkSql = "SELECT ReviewID FROM Reviews WHERE AssignmentID = ? AND ReviewerID = ?";
        $checkStmt = sqlsrv_query($conn, $checkSql, array($assignmentID, $clientID));

        if (sqlsrv_fetch_array($checkStmt, SQLSRV_FETCH_ASSOC)) {
            $message = "You have already reviewed this project.";
            $msg_type = "danger";
        } else {
            $sql = "INSERT INTO Reviews (AssignmentID, ReviewerID, RevieweeID, Rating, Comment) VALUES (?, ?, ?, ?, ?)";
            $stmt = sqlsrv_query($conn, $sql, array($assignmentID, $clientID, $revieweeID, $rating, $comment));

            if ($stmt) {
                $message = "Review submitted successfully! Thank you for your feedback.";
                $msg_type = "success";
            } else {
                $message = "Error submitting review.";
                $msg_type = "danger";
            }
        }
    }
}

$sql = "SELECT pa.AssignmentID, pa.FreelancerID, p.Title AS ProjectTitle, u.FullName AS FreelancerName,
               (SELECT Rating FROM Reviews WHERE AssignmentID = pa.AssignmentID AND ReviewerID = ?) AS MyRating
        FROM ProjectAssignments pa
        JOIN Projects p ON pa.ProjectID = p.ProjectID
        JOIN Users u ON pa.FreelancerID = u.UserID
        WHERE p.ClientID = ? AND p.Status = 'Completed'";
$stmt = sqlsrv_query($conn, $sql, array($clientID, $clientID));

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>Rate Freelancers</h2>
<p style="color: #666; margin-bottom: 20px;">Provide reviews for freelancers you have worked with on completed projects.</p>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $msg_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card">
    <h3>Completed Projects</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>Project</th>
                <th>Freelancer</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $hasCompleted = false;
            while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): 
                $hasCompleted = true;
            ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($row['ProjectTitle']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['FreelancerName']); ?></td>
                <td>
                    <?php if ($row['MyRating']): ?>
                        <span class="badge badge-client">Reviewed (<?php echo $row['MyRating']; ?> Stars)</span>
                    <?php else: ?>
                        <span class="badge badge-admin">Pending Review</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if (!$row['MyRating']): ?>
                        <form method="POST" action="" style="display:flex; flex-direction:column; gap:5px;">
                            <input type="hidden" name="assignmentID" value="<?php echo $row['AssignmentID']; ?>">
                            <input type="hidden" name="revieweeID" value="<?php echo $row['FreelancerID']; ?>">
                            
                            <select name="rating" required style="padding:5px; border-radius:4px;">
                                <option value="">-- Rating --</option>
                                <option value="5">5 - Excellent</option>
                                <option value="4">4 - Very Good</option>
                                <option value="3">3 - Good</option>
                                <option value="2">2 - Fair</option>
                                <option value="1">1 - Poor</option>
                            </select>
                            <input type="text" name="comment" placeholder="Leave a comment..." required style="padding:5px; border-radius:4px; border:1px solid #ccc;">
                            <button type="submit" name="submit_review" class="btn btn-primary btn-sm">Submit Review</button>
                        </form>
                    <?php else: ?>
                        <span style="color:#999; font-size:12px;">Already Reviewed</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>

            <?php if (!$hasCompleted): ?>
                <tr>
                    <td colspan="4" style="text-align: center; color: #999;">No completed projects available for review yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../../app/views/footer.php'; ?>
