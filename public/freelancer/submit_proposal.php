<?php
session_start();
require_once '../../app/config/db_connect.php';


if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'freelancer') {
    header("Location: ../login.php");
    exit();
}

$message = '';
$msg_type = '';
$freelancerID = $_SESSION['user_id'];

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: browse_projects.php");
    exit();
}

$projectID = (int)$_GET['id'];


$projSql = "SELECT p.*, u.FullName AS ClientName FROM Projects p JOIN Users u ON p.ClientID = u.UserID WHERE p.ProjectID = ? AND p.Status = 'Open'";
$projStmt = sqlsrv_query($conn, $projSql, array($projectID));

if (!sqlsrv_fetch_array($projStmt, SQLSRV_FETCH_ASSOC)) {
    $message = "Project not found or is no longer open.";
    $msg_type = "danger";
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && $msg_type != 'danger') {
    $bidAmount = trim($_POST['bidAmount']);
    $coverLetter = trim($_POST['coverLetter']);

    if (empty($bidAmount) || empty($coverLetter)) {
        $message = "Please fill all fields.";
        $msg_type = "danger";
    } else {
        $checkSql = "SELECT ProposalID FROM Proposals WHERE ProjectID = ? AND FreelancerID = ?";
        $checkStmt = sqlsrv_query($conn, $checkSql, array($projectID, $freelancerID));
        
        if (sqlsrv_fetch_array($checkStmt, SQLSRV_FETCH_ASSOC)) {
            $message = "You have already submitted a proposal for this project.";
            $msg_type = "danger";
        } else {
          
            $sql = "INSERT INTO Proposals (ProjectID, FreelancerID, CoverLetter, BidAmount, Status) VALUES (?, ?, ?, ?, 'Pending')";
            $params = array($projectID, $freelancerID, $coverLetter, $bidAmount);
            $stmt = sqlsrv_query($conn, $sql, $params);

            if ($stmt) {
                $message = "Proposal submitted successfully! You will be notified if the client accepts it.";
                $msg_type = "success";
            } else {
                $message = "Error submitting proposal.";
                $msg_type = "danger";
            }
        }
    }
}


$projStmt2 = sqlsrv_query($conn, $projSql, array($projectID));
$project = sqlsrv_fetch_array($projStmt2, SQLSRV_FETCH_ASSOC);

require_once '../../app/views/header.php';
require_once '../../app/views/sidebar.php';
?>

<h2>Submit a Proposal</h2>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $msg_type; ?>">
        <?php echo $message; ?>
        <?php if ($msg_type == 'success'): ?>
            <br><br><a href="browse_projects.php" class="btn btn-primary btn-sm" style="text-decoration:none;">Back to Projects</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php if ($project): ?>
<div class="content-grid">
    <!-- project details panel -->
    <div class="card">
        <h3>Project Details</h3>
        <p style="margin-bottom: 10px;"><strong>Title:</strong> <?php echo htmlspecialchars($project['Title']); ?></p>
        <p style="margin-bottom: 10px;"><strong>Client:</strong> <?php echo htmlspecialchars($project['ClientName']); ?></p>
        <p style="margin-bottom: 10px;"><strong>Budget:</strong> LKR <?php echo number_format($project['Budget'], 2); ?></p>
        <p style="margin-bottom: 20px;"><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($project['Description'])); ?></p>
    </div>

    <!-- proposal form box -->
    <div class="card">
        <h3>Your Proposal</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label>Your Bid Amount (LKR) *</label>
                <input type="number" name="bidAmount" step="0.01" placeholder="e.g. 45000" required>
            </div>
            <div class="form-group">
                <label>Cover Letter *</label>
                <textarea name="coverLetter" rows="6" placeholder="Explain why you are the best fit for this project..." required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; font-family:inherit;"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Send Proposal</button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php require_once '../../app/views/footer.php'; ?>